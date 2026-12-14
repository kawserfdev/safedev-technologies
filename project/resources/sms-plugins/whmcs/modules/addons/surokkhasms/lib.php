<?php

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Database\Capsule;

if (!function_exists('surokkhasms_events')) {

    /** key => [label, recipient (client|admin), default text] */
    function surokkhasms_events()
    {
        return [
            'client_add'       => ['নতুন ক্লায়েন্ট (স্বাগতম)', 'client', 'প্রিয় {firstname}, {company} এ আপনার অ্যাকাউন্ট তৈরি হয়েছে। ধন্যবাদ।'],
            'invoice_created'  => ['নতুন ইনভয়েস', 'client', 'প্রিয় {firstname}, আপনার ইনভয়েস #{invoiceid} তৈরি হয়েছে। পরিমাণ {total}, শেষ তারিখ {duedate}। - {company}'],
            'invoice_paid'     => ['ইনভয়েস পেইড', 'client', 'প্রিয় {firstname}, ইনভয়েস #{invoiceid} এর পেমেন্ট {total} পেয়েছি। ধন্যবাদ। - {company}'],
            'invoice_reminder' => ['পেমেন্ট রিমাইন্ডার', 'client', 'প্রিয় {firstname}, ইনভয়েস #{invoiceid} ({total}) এর পেমেন্ট বাকি, শেষ তারিখ {duedate}। - {company}'],
            'service_created'  => ['সার্ভিস চালু হয়েছে', 'client', 'প্রিয় {firstname}, আপনার {product} সার্ভিসটি চালু হয়েছে। - {company}'],
            'service_suspend'  => ['সার্ভিস সাসপেন্ড', 'client', 'প্রিয় {firstname}, আপনার {product} সার্ভিসটি সাসপেন্ড করা হয়েছে। বকেয়া পরিশোধ করুন। - {company}'],
            'ticket_reply'     => ['টিকেটে রিপ্লাই', 'client', 'প্রিয় {firstname}, আপনার টিকেট #{ticketid} এ নতুন রিপ্লাই এসেছে। - {company}'],
            'admin_order'      => ['নতুন অর্ডার (এডমিন)', 'admin', 'নতুন অর্ডার #{orderid}: {firstname} {lastname}, মোট {total}।'],
            'admin_ticket'     => ['নতুন টিকেট (এডমিন)', 'admin', 'নতুন টিকেট #{ticketid}: {firstname} {lastname} - {subject}'],
        ];
    }

    function surokkhasms_settings()
    {
        static $settings = null;
        if ($settings === null) {
            $settings = Capsule::table('tbladdonmodules')->where('module', 'surokkhasms')->pluck('value', 'setting');
            $settings = is_array($settings) ? $settings : $settings->toArray();
        }

        return $settings;
    }

    function surokkhasms_normalize($number)
    {
        $digits = preg_replace('/\D+/', '', (string) $number);
        if (strlen($digits) === 11 && strpos($digits, '01') === 0) {
            $digits = '88' . $digits;
        }

        return preg_match('/^8801[3-9]\d{8}$/', $digits) ? $digits : null;
    }

    /** @return array{success: bool, message: string} */
    function surokkhasms_send($number, $message, $event = 'manual')
    {
        $settings = surokkhasms_settings();
        $phone    = surokkhasms_normalize($number);
        $message  = trim(strip_tags((string) $message));
        $apiUrl   = trim($settings['apiUrl'] ?? '') ?: '{{SMS_API_URL}}';

        if (empty($settings['apiKey'])) {
            $result = ['success' => false, 'message' => 'API key সেট করা হয়নি'];
        } elseif (!$phone) {
            $result = ['success' => false, 'message' => 'নম্বর সঠিক নয়'];
        } elseif ($message === '') {
            $result = ['success' => false, 'message' => 'মেসেজ খালি'];
        } else {
            $ch = curl_init($apiUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => http_build_query([
                    'api_key' => $settings['apiKey'],
                    'type'    => 'text',
                    'number'  => $phone,
                    'message' => $message,
                ]),
                CURLOPT_HTTPHEADER     => ['Accept: application/json'],
                CURLOPT_TIMEOUT        => 20,
                CURLOPT_CONNECTTIMEOUT => 8,
            ]);
            $raw   = curl_exec($ch);
            $error = curl_error($ch);
            $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $data = json_decode((string) $raw, true);
            $ok   = is_array($data) && ($data['status'] ?? '') === 'success';
            $result = [
                'success' => $ok,
                'message' => is_array($data) && !empty($data['message']) ? $data['message'] : ($error ?: 'HTTP ' . $code),
            ];
            if ($ok && isset($data['balance'])) {
                Capsule::table('tbladdonmodules')->updateOrInsert(
                    ['module' => 'surokkhasms', 'setting' => 'lastBalance'],
                    ['value' => (string) $data['balance']]
                );
            }
        }

        try {
            Capsule::table('mod_surokkhasms_log')->insert([
                'phone'      => $phone ?: (string) $number,
                'message'    => mb_substr($message, 0, 500),
                'event'      => $event,
                'success'    => $result['success'] ? 1 : 0,
                'response'   => mb_substr($result['message'], 0, 255),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
        }

        return $result;
    }

    /** Sends the template for $event to the client (or the admin numbers) if enabled. */
    function surokkhasms_dispatch($event, $userId, array $vars = [])
    {
        $settings = surokkhasms_settings();
        $events   = surokkhasms_events();
        if (!isset($events[$event]) || ($settings['on_' . $event] ?? '') !== 'on') {
            return;
        }
        $template = trim($settings['tpl_' . $event] ?? '') ?: $events[$event][2];

        $client = $userId ? Capsule::table('tblclients')->where('id', $userId)->first() : null;
        $company = Capsule::table('tblconfiguration')->where('setting', 'CompanyName')->value('value');

        $message = strtr($template, array_merge([
            '{firstname}' => $client->firstname ?? '',
            '{lastname}'  => $client->lastname ?? '',
            '{company}'   => (string) $company,
        ], array_combine(
            array_map(function ($k) { return '{' . $k . '}'; }, array_keys($vars)),
            array_map('strval', array_values($vars))
        ) ?: []));

        if ($events[$event][1] === 'admin') {
            foreach (preg_split('/[\s,]+/', (string) ($settings['adminNumbers'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $number) {
                surokkhasms_send($number, $message, $event);
            }
            return;
        }

        if ($client && !empty($client->phonenumber)) {
            surokkhasms_send($client->phonenumber, $message, $event);
        }
    }

    function surokkhasms_invoice_vars($invoiceId)
    {
        $invoice = Capsule::table('tblinvoices')->where('id', $invoiceId)->first();
        if (!$invoice) {
            return [null, []];
        }
        $currency = Capsule::table('tblclients')
            ->join('tblcurrencies', 'tblcurrencies.id', '=', 'tblclients.currency')
            ->where('tblclients.id', $invoice->userid)
            ->value('tblcurrencies.prefix');

        return [$invoice->userid, [
            'invoiceid' => $invoice->invoicenum ?: $invoice->id,
            'total'     => trim(($currency ?: '') . number_format((float) $invoice->total, 2)),
            'duedate'   => date('d M Y', strtotime($invoice->duedate)),
        ]];
    }
}
