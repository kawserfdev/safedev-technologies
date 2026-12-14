<?php
/**
 * Surokkha SMS — WHMCS Addon Module
 *
 * @version 1.0.0
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

require_once __DIR__ . '/lib.php';

use WHMCS\Database\Capsule;

function surokkhasms_config()
{
    $fields = [
        'apiKey' => [
            'FriendlyName' => 'API Key',
            'Type'         => 'password',
            'Size'         => '60',
            'Description'  => 'Surokkha IT প্যানেল → SMS service → API documentation',
        ],
        'apiUrl' => [
            'FriendlyName' => 'API URL',
            'Type'         => 'text',
            'Size'         => '60',
            'Default'      => '{{SMS_API_URL}}',
            'Description'  => 'সাধারণত বদলানোর দরকার নেই।',
        ],
        'adminNumbers' => [
            'FriendlyName' => 'এডমিন নম্বর',
            'Type'         => 'text',
            'Size'         => '60',
            'Description'  => 'নতুন অর্ডার/টিকেটের SMS যাবে (কমা দিয়ে একাধিক)',
        ],
    ];

    foreach (surokkhasms_events() as $key => $event) {
        $fields['on_' . $key] = [
            'FriendlyName' => $event[0],
            'Type'         => 'yesno',
            'Default'      => in_array($key, ['invoice_created', 'invoice_paid', 'service_created', 'admin_order'], true) ? 'on' : '',
            'Description'  => 'চালু করুন',
        ];
        $fields['tpl_' . $key] = [
            'FriendlyName' => '',
            'Type'         => 'textarea',
            'Rows'         => '2',
            'Cols'         => '70',
            'Default'      => $event[2],
        ];
    }

    return [
        'name'        => 'Surokkha SMS',
        'description' => 'ইনভয়েস, পেমেন্ট, সার্ভিস ও টিকেটের SMS নোটিফিকেশন — Surokkha SMS Gateway দিয়ে।',
        'version'     => '1.0.0',
        'author'      => 'Surokkha IT',
        'fields'      => $fields,
    ];
}

function surokkhasms_activate()
{
    try {
        if (!Capsule::schema()->hasTable('mod_surokkhasms_log')) {
            Capsule::schema()->create('mod_surokkhasms_log', function ($table) {
                $table->increments('id');
                $table->string('phone', 20);
                $table->text('message');
                $table->string('event', 40);
                $table->boolean('success')->default(false);
                $table->string('response', 255)->nullable();
                $table->dateTime('created_at');
            });
        }
        return ['status' => 'success', 'description' => 'Surokkha SMS চালু হয়েছে। Configure থেকে API Key দিন।'];
    } catch (\Throwable $e) {
        return ['status' => 'error', 'description' => 'টেবিল তৈরি করা যায়নি: ' . $e->getMessage()];
    }
}

function surokkhasms_deactivate()
{
    return ['status' => 'success', 'description' => 'Surokkha SMS বন্ধ করা হয়েছে। (লগ মুছে ফেলা হয়নি)'];
}

function surokkhasms_output($vars)
{
    $link   = $vars['modulelink'];
    $notice = '';

    if (($_POST['sms_action'] ?? '') === 'test') {
        check_token('WHMCS.admin.default');
        $res = surokkhasms_send((string) ($_POST['number'] ?? ''), (string) ($_POST['message'] ?? ''), 'test');
        $notice = '<div class="alert alert-' . ($res['success'] ? 'success' : 'danger') . '">'
            . ($res['success'] ? 'SMS পাঠানো হয়েছে। ' : 'ব্যর্থ: ') . htmlspecialchars($res['message']) . '</div>';
    }

    $balance = Capsule::table('tbladdonmodules')->where('module', 'surokkhasms')->where('setting', 'lastBalance')->value('value');
    $logs    = Capsule::table('mod_surokkhasms_log')->orderByDesc('id')->limit(100)->get();
    $token   = generate_token('plain');

    echo $notice;
    echo '<div class="row"><div class="col-md-5">';
    echo '<div class="panel panel-default"><div class="panel-heading"><strong>টেস্ট SMS</strong>'
        . ($balance !== null ? ' <span class="label label-success pull-right">ব্যালেন্স: ৳' . htmlspecialchars($balance) . '</span>' : '')
        . '</div><div class="panel-body">';
    echo '<form method="post" action="' . htmlspecialchars($link) . '">'
        . '<input type="hidden" name="token" value="' . $token . '">'
        . '<input type="hidden" name="sms_action" value="test">'
        . '<div class="form-group"><label>মোবাইল নম্বর</label><input type="text" name="number" class="form-control" placeholder="017XXXXXXXX" required></div>'
        . '<div class="form-group"><label>মেসেজ</label><textarea name="message" class="form-control" rows="3" required>Surokkha SMS test message</textarea></div>'
        . '<button class="btn btn-primary">SMS পাঠান</button></form>';
    echo '<hr><p class="text-muted small">টেমপ্লেট ও কোন SMS যাবে তা বদলাতে: System Settings → Addon Modules → Surokkha SMS → Configure।<br>'
        . 'ট্যাগ: {firstname} {lastname} {company} {invoiceid} {total} {duedate} {product} {domain} {ticketid} {subject} {orderid}<br>'
        . 'মেসেজে লিংক/ডোমেইন বা অফার/বোনাস জাতীয় শব্দ দেবেন না — গেটওয়ে ব্লক করে।</p>';
    echo '</div></div></div><div class="col-md-7">';
    echo '<div class="panel panel-default"><div class="panel-heading"><strong>SMS লগ (শেষ ১০০টা)</strong></div>'
        . '<div class="table-responsive"><table class="table table-striped table-condensed"><thead><tr><th>সময়</th><th>নম্বর</th><th>ইভেন্ট</th><th>মেসেজ</th><th>ফলাফল</th></tr></thead><tbody>';
    if (count($logs) === 0) {
        echo '<tr><td colspan="5" class="text-center text-muted">এখনো কোনো SMS পাঠানো হয়নি।</td></tr>';
    }
    foreach ($logs as $row) {
        echo '<tr><td>' . htmlspecialchars($row->created_at) . '</td><td>' . htmlspecialchars($row->phone) . '</td><td>'
            . htmlspecialchars($row->event) . '</td><td>' . htmlspecialchars($row->message) . '</td><td class="'
            . ($row->success ? 'text-success' : 'text-danger') . '">' . htmlspecialchars((string) $row->response) . '</td></tr>';
    }
    echo '</tbody></table></div></div></div></div>';
}
