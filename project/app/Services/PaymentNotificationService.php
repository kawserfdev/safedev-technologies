<?php

namespace App\Services;

use App\Models\ChatbotPackage;
use App\Models\HostingPlan;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\User;
use App\Models\WebviewApp;
use App\Support\CustomerMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PaymentNotificationService
{
    public function notifyPaid(PaymentTransaction $txn, string $source = 'auto'): void
    {
        $this->sendOnce($txn, 'paid', function () use ($txn, $source) {
            $this->deliver($txn, 'paid', $source);
        });
    }

    public function notifyPending(PaymentTransaction $txn, string $source = 'auto'): void
    {
        $this->sendOnce($txn, 'pending', function () use ($txn, $source) {
            $this->deliver($txn, 'pending', $source);
        });
    }

    public function notifyFailed(PaymentTransaction $txn, string $reason = ''): void
    {
        $this->sendOnce($txn, 'failed', function () use ($txn, $reason) {
            $this->deliver($txn, 'failed', $reason);
        });
    }

    public function notifyByInvoice(string $invoiceId, string $status, string $source = 'auto'): void
    {
        $txn = PaymentTransaction::where('invoice_id', $invoiceId)->first();
        if (!$txn) {
            return;
        }

        match ($status) {
            'paid', 'completed' => $this->notifyPaid($txn, $source),
            'pending'           => $this->notifyPending($txn, $source),
            'failed'            => $this->notifyFailed($txn, $source),
            default             => null,
        };
    }

    private function sendOnce(PaymentTransaction $txn, string $event, callable $sender): void
    {
        $key = 'payment_email:' . $txn->id . ':' . $event;
        if (!Cache::add($key, 1, now()->addDay())) {
            return;
        }

        try {
            $sender();
        } catch (\Throwable $e) {
            Cache::forget($key);
            Log::error('Payment email failed', [
                'txn'   => $txn->id,
                'event' => $event,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function deliver(PaymentTransaction $txn, string $status, string $source = ''): void
    {
        [$email, $user] = $this->resolveRecipient($txn);
        if (!$email) {
            return;
        }

        $meta = is_array($txn->metadata) ? $txn->metadata : [];
        $type = $this->resolveType($meta);

        // Paid digital products get their own mail (download links / site access) from DigitalProductOrderMailService.
        if ($status === 'paid' && $type === 'digital_product_purchase') {
            return;
        }

        $site = CustomerMail::brand()['name'];
        $d = $this->buildDetails($txn, $meta, $type, $status, $source);

        $subject = match ($status) {
            'paid'    => "পেমেন্ট সফল — {$d['title']} | {$site}",
            'pending' => "পেমেন্ট যাচাই হচ্ছে — {$d['title']} | {$site}",
            default   => "পেমেন্ট সম্পন্ন হয়নি — {$d['title']} | {$site}",
        };

        CustomerMail::send($email, $subject, [
            'tone'      => match ($status) { 'paid' => 'success', 'pending' => 'pending', default => 'danger' },
            'badge'     => match ($status) { 'paid' => 'পেমেন্ট সফল', 'pending' => 'যাচাই চলছে', default => 'পেমেন্ট ব্যর্থ' },
            'title'     => $d['headline'],
            'preheader' => $d['message'],
            'name'      => $this->customerName($txn, $user),
            'intro'     => [$d['message']],
            'rows'      => $d['rows'],
            'buttons'   => $d['cta'] ? [$d['cta'] + ['style' => 'primary']] : [],
            'notes'     => $d['notes'],
        ]);
    }

    /** @return array{0: ?string, 1: ?User} */
    private function resolveRecipient(PaymentTransaction $txn): array
    {
        $meta = is_array($txn->metadata) ? $txn->metadata : [];
        $user = !empty($meta['user_id']) ? User::find($meta['user_id']) : null;

        $email = trim((string) $txn->email);
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email = $user?->email && filter_var($user->email, FILTER_VALIDATE_EMAIL) ? $user->email : null;
        }

        return [$email, $user];
    }

    private function customerName(PaymentTransaction $txn, ?User $user): string
    {
        $name = trim((string) ($user->name ?? ''));
        if ($name === '') {
            $name = trim((string) $txn->full_name);
        }

        return ($name === '' || strcasecmp($name, 'Customer') === 0) ? 'গ্রাহক' : $name;
    }

    private function resolveType(array $meta): string
    {
        if (!empty($meta['type'])) {
            return (string) $meta['type'];
        }
        if (!empty($meta['domain']) && !empty($meta['plan_id'])) {
            return 'domain_hosting_purchase';
        }

        return 'general';
    }

    private function buildDetails(PaymentTransaction $txn, array $meta, string $type, string $status, string $source): array
    {
        $paid = $status === 'paid';
        $pending = $status === 'pending';

        $rows = [];
        $title = 'সার্ভিস পেমেন্ট';
        $item = null;
        $paidText = 'আপনার পেমেন্ট সফলভাবে গ্রহণ করা হয়েছে।';
        $pendingText = 'আপনার পেমেন্টের তথ্য পেয়েছি। যাচাই শেষ হলেই সার্ভিস চালু হবে এবং আপনাকে ইমেইলে জানানো হবে।';
        $cta = ['label' => 'ড্যাশবোর্ডে যান', 'url' => route('user.dashboard')];
        $notes = [];

        switch ($type) {
            case 'domain_hosting_purchase':
                $plan = !empty($meta['plan_id']) ? HostingPlan::find($meta['plan_id']) : null;
                $title = 'ডোমেইন ও হোস্টিং';
                $rows[] = ['label' => 'ডোমেইন', 'value' => $meta['domain'] ?? '—'];
                if ($plan) {
                    $rows[] = ['label' => 'হোস্টিং প্ল্যান', 'value' => $plan->name];
                }
                $paidText = 'আপনার ডোমেইন ও হোস্টিং অর্ডার কনফার্ম হয়েছে। হোস্টিং অ্যাকাউন্ট (cPanel) তৈরি হলে লগইনের তথ্য আলাদা ইমেইলে পাঠানো হবে।';
                $cta = ['label' => 'আমার ডোমেইন', 'url' => route('user.domains.index')];
                break;

            case 'domain_renewal':
                $title = 'ডোমেইন রিনিউ';
                $item = $this->domainName($meta);
                $paidText = 'আপনার ডোমেইন সফলভাবে রিনিউ হয়েছে। নতুন মেয়াদ ড্যাশবোর্ডে দেখতে পাবেন।';
                $cta = ['label' => 'আমার ডোমেইন', 'url' => route('user.domains.index')];
                break;

            case 'hosting_renewal':
                $title = 'হোস্টিং রিনিউ';
                $item = $this->hostingDomain($meta);
                $paidText = 'আপনার হোস্টিং সফলভাবে রিনিউ হয়েছে। সাসপেন্ড থাকলে অ্যাকাউন্ট আবার চালু করা হয়েছে।';
                $cta = ['label' => 'আমার হোস্টিং', 'url' => route('user.hostings.index')];
                break;

            case 'chatbot_package':
                $pkg = !empty($meta['package_id']) ? ChatbotPackage::find($meta['package_id']) : null;
                $title = 'চ্যাটবট প্যাকেজ';
                $item = $pkg->name ?? null;
                if ($pkg && $pkg->duration_days) {
                    $rows[] = ['label' => 'মেয়াদ', 'value' => $pkg->duration_days . ' দিন'];
                }
                $paidText = 'আপনার চ্যাটবট প্যাকেজ চালু হয়েছে। এখনই আপনার পেজ কানেক্ট করে অটো-রিপ্লাই শুরু করুন।';
                $cta = ['label' => 'চ্যাটবট ড্যাশবোর্ড', 'url' => route('user.chatbot.settings')];
                break;

            case 'digital_product_purchase':
                $order = !empty($meta['order_id']) ? ProductOrder::with('product')->find($meta['order_id']) : null;
                $product = $order?->product ?: (!empty($meta['product_id']) ? Product::find($meta['product_id']) : null);
                $title = 'থিম / ডিজিটাল প্রোডাক্ট';
                $item = $product->name ?? null;
                if ($order) {
                    $rows[] = ['label' => 'অর্ডার নং', 'value' => '#' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT)];
                }
                $pendingText = 'আপনার পেমেন্টের তথ্য পেয়েছি। যাচাই শেষ হলেই ডাউনলোড লিংক / অ্যাক্সেসের তথ্য ইমেইলে পাঠানো হবে।';
                $cta = ['label' => 'ডিজিটাল ডাউনলোড', 'url' => route('user.digital-downloads.index')];
                break;

            case 'license_generate':
            case 'license_generation':
            case 'public_license_purchase':
                $title = 'থিম লাইসেন্স';
                $rows[] = ['label' => 'ডোমেইন', 'value' => $meta['domain_name'] ?? ($meta['domain'] ?? '—')];
                $paidText = 'আপনার লাইসেন্স অর্ডার কনফার্ম হয়েছে। লাইসেন্সের বিস্তারিত ড্যাশবোর্ডে পাবেন।';
                $cta = ['label' => 'আমার লাইসেন্স', 'url' => route('user.licenses')];
                break;

            case 'license_renewal':
                $license = !empty($meta['license_id']) ? \App\Models\License::with('product')->find($meta['license_id']) : null;
                $title = $license && $license->isSubscription() ? 'সাবস্ক্রিপশন রিনিউ' : 'লাইসেন্স রিনিউ';
                $item = $license ? trim(($license->product->name ?? '') . ' — ' . $license->domain_name, ' —') : null;
                if ($license?->expiry_date) {
                    $rows[] = ['label' => 'নতুন মেয়াদ', 'value' => $license->expiry_date->format('d M Y') . ' পর্যন্ত'];
                }
                $paidText = 'আপনার সাবস্ক্রিপশন / লাইসেন্স সফলভাবে রিনিউ হয়েছে। সার্ভিস নিরবচ্ছিন্নভাবে চালু থাকবে।';
                $cta = ['label' => 'আমার সার্ভিস', 'url' => route('user.licenses')];
                break;

            case 'course_enrollment':
                $course = !empty($meta['course_id']) ? \App\Models\Course::find($meta['course_id']) : null;
                $title = 'অনলাইন কোর্স';
                $item = $course->title ?? null;
                $paidText = 'কোর্সে আপনার ভর্তি সম্পন্ন হয়েছে। এখনই লগইন করে ক্লাস শুরু করুন।';
                $pendingText = 'আপনার পেমেন্টের তথ্য পেয়েছি। যাচাই শেষ হলেই কোর্সটি আনলক হবে।';
                $cta = ['label' => 'আমার কোর্স', 'url' => route('user.courses.index')];
                break;

            case 'webview_app_build':
                $app = !empty($meta['webview_app_id']) ? WebviewApp::find($meta['webview_app_id']) : null;
                $title = 'মোবাইল অ্যাপ বিল্ডার';
                $item = $app->app_name ?? null;
                $paidText = 'আপনার অ্যাপ তৈরির কাজ শুরু হয়েছে। স্ট্যাটাস পেজ থেকে অগ্রগতি দেখতে পারবেন।';
                $pendingText = 'আপনার পেমেন্টের তথ্য পেয়েছি। যাচাই শেষ হলেই অ্যাপ তৈরির কাজ শুরু হবে।';
                $cta = $app
                    ? ['label' => 'অ্যাপ স্ট্যাটাস', 'url' => route('user.webview-apps.show', $app)]
                    : ['label' => 'আমার অ্যাপ', 'url' => route('user.webview-apps.index')];
                break;

            case 'sms_recharge':
                $title = 'SMS ওয়ালেট রিচার্জ';
                $paidText = 'আপনার SMS ওয়ালেট রিচার্জ সফল হয়েছে। ব্যালেন্স যোগ করা হয়েছে।';
                $pendingText = 'আপনার পেমেন্টের তথ্য পেয়েছি। যাচাই শেষ হলেই ব্যালেন্স যোগ হবে।';
                $cta = ['label' => 'SMS ড্যাশবোর্ড', 'url' => route('user.sms.panel')];
                break;

            case 'spay_subscription':
                $order = !empty($meta['spay_order_id']) ? \App\Models\PaySubscriptionOrder::find($meta['spay_order_id']) : null;
                $title = 'Surokkha Pay সাবস্ক্রিপশন';
                if ($order) {
                    $item = (\App\Models\PayMerchant::PLANS[$order->plan]['label'] ?? $order->plan) . ' প্ল্যান';
                }
                $paidText = 'আপনার Surokkha Pay সাবস্ক্রিপশন চালু হয়েছে। এখন API, পেমেন্ট মেথড ও প্লাগিন ব্যবহার করতে পারবেন।';
                $cta = ['label' => 'Surokkha Pay প্যানেল', 'url' => route('user.spay.index')];
                break;
        }

        if ($item) {
            array_unshift($rows, ['label' => 'সার্ভিস', 'value' => $item]);
        }

        $rows[] = ['label' => 'পরিমাণ', 'value' => '৳ ' . number_format((float) $txn->amount, 2)];
        $rows[] = ['label' => 'ইনভয়েস নং', 'value' => $txn->invoice_id, 'mono' => true];
        if ($txn->payment_method) {
            $rows[] = ['label' => 'পেমেন্ট মাধ্যম', 'value' => \App\Models\PayMethod::TYPES[$txn->payment_method]['label'] ?? ucfirst($txn->payment_method)];
        }
        if ($txn->transaction_id) {
            $rows[] = ['label' => 'ট্রানজেকশন আইডি', 'value' => $txn->transaction_id, 'mono' => true];
        }
        $rows[] = ['label' => 'তারিখ', 'value' => now()->format('d M Y, h:i A')];

        if ($paid) {
            $message = $paidText;
            $headline = $title . ' — পেমেন্ট সফল হয়েছে';
            if ($source === 'admin_approved') {
                $message = 'আপনার পেমেন্ট যাচাই করে অনুমোদন করা হয়েছে। ' . $message;
            }
        } elseif ($pending) {
            $message = $pendingText;
            $headline = $title . ' — পেমেন্ট যাচাই হচ্ছে';
            $notes[] = 'সাধারণত কয়েক মিনিটের মধ্যে যাচাই সম্পন্ন হয়। দেরি হলে সাপোর্টে যোগাযোগ করুন।';
        } else {
            $message = 'দুঃখিত, আপনার পেমেন্টটি সম্পন্ন হয়নি' . ($source !== '' && !in_array($source, ['auto', 'gateway'], true) ? ' (কারণ: ' . $source . ')' : '') . '। আবার চেষ্টা করুন অথবা সাপোর্টে যোগাযোগ করুন।';
            $headline = $title . ' — পেমেন্ট সম্পন্ন হয়নি';
            $notes[] = 'আপনার অ্যাকাউন্ট থেকে টাকা কেটে থাকলে ট্রানজেকশন আইডিসহ সাপোর্টে জানান।';
        }

        return compact('title', 'headline', 'message', 'rows', 'cta', 'notes');
    }

    private function domainName(array $meta): ?string
    {
        if (empty($meta['domain_id'])) {
            return $meta['domain'] ?? null;
        }
        $domain = \App\Models\UserDomain::find($meta['domain_id']);
        if (!$domain) {
            return null;
        }
        $ext = ltrim((string) $domain->extension, '.');

        return $ext !== '' && !str_ends_with(strtolower($domain->domain), '.' . strtolower($ext))
            ? $domain->domain . '.' . $ext
            : $domain->domain;
    }

    private function hostingDomain(array $meta): ?string
    {
        if (empty($meta['hosting_id'])) {
            return null;
        }

        return \App\Models\UserHosting::find($meta['hosting_id'])->domain ?? null;
    }
}
