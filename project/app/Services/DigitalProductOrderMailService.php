<?php

namespace App\Services;

use App\Classes\GeniusMailer;
use App\Models\GeneralSettings;
use App\Models\ProductOrder;
use App\Support\AppLogger;
use App\Support\CustomerMail;
use Illuminate\Support\Facades\Cache;

class DigitalProductOrderMailService
{
    public function sendPaidDownloadEmail(ProductOrder $order): void
    {
        $order->loadMissing(['product', 'license']);

        if ($order->deliveryProduct()->isDeliverableDigital() && !$order->hasDriveAccess()) {
            app(DigitalProductDriveAccessService::class)->grantForOrder($order);
            $order->refresh();
            $order->loadMissing(['product', 'license']);
        }

        $email = trim((string) $order->customer_email);
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $cacheKey = 'digital_product_paid_email:' . $order->id;
        if (!Cache::add($cacheKey, 1, now()->addDays(7))) {
            return;
        }

        try {
            $gs = GeneralSettings::first();
            $site = $gs->title ?? config('app.name', 'safedev-technologies');
            $productName = $order->productDisplayName();

            $access = $order->managedAccess();
            if ($access) {
                $subject = "সাবস্ক্রিপশন চালু হয়েছে — {$access['domain']} এর অ্যাডমিন লগইন তথ্য | {$site}";
                $body = $this->buildSubscriptionHtml($order, $access, $site, $productName);
            } else {
                $subject = "পেমেন্ট সফল — {$productName} ডাউনলোড লিংক | {$site}";
                $body = $this->buildHtml($order, $site, $productName);
            }

            (new GeniusMailer())->sendCustomMail([
                'to'      => $email,
                'subject' => $subject,
                'body'    => $body,
            ]);
        } catch (\Throwable $e) {
            Cache::forget($cacheKey);
            AppLogger::payment('error', 'Digital product download email failed', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    private function buildSubscriptionHtml(ProductOrder $order, array $access, string $site, string $productName): string
    {
        $nsRows = [];
        foreach ($access['nameservers'] as $i => $ns) {
            $nsRows[] = ['label' => 'নেমসার্ভার ' . ($i + 1), 'value' => $ns, 'mono' => true];
        }

        $cycle = \App\Models\License::CYCLES[$order->billing_cycle]['label'] ?? '';

        return CustomerMail::render([
            'tone'      => 'success',
            'badge'     => 'পেমেন্ট সফল',
            'title'     => 'আপনার সাইট প্রস্তুত — ' . $productName,
            'preheader' => $access['domain'] . ' এর অ্যাডমিন লগইনের তথ্য ও নেমসার্ভার',
            'name'      => $order->customer_name ?: 'গ্রাহক',
            'intro'     => [$productName . ($cycle ? ' (' . $cycle . ')' : '') . ' সাবস্ক্রিপশন চালু হয়েছে। নিচের দুইটি ধাপ সম্পন্ন করলেই আপনার সাইট চালু হয়ে যাবে।'],
            'rows'      => [
                ['label' => 'অর্ডার নং', 'value' => '#' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT)],
                ['label' => 'পরিমাণ', 'value' => '৳ ' . number_format((float) $order->amount, 2)],
                ['label' => 'ইনভয়েস নং', 'value' => (string) $order->invoice_id, 'mono' => true],
            ],
            'sections'  => [
                [
                    'title' => 'ধাপ ১ — ডোমেইন কানেক্ট করুন',
                    'text'  => $nsRows
                        ? 'আপনার ডোমেইন রেজিস্ট্রারে ' . $access['domain'] . ' এর নেমসার্ভার নিচেরগুলো দিয়ে পরিবর্তন করুন:'
                        : 'নেমসার্ভার শীঘ্রই জানানো হবে — প্রয়োজনে সাপোর্টে যোগাযোগ করুন।',
                    'rows'  => $nsRows,
                ],
                [
                    'title' => 'ধাপ ২ — অ্যাডমিন প্যানেলে লগইন করুন',
                    'box'   => true,
                    'rows'  => [
                        ['label' => 'অ্যাডমিন লিংক', 'value' => $access['admin_url'], 'mono' => true],
                        ['label' => 'ইউজারনেম', 'value' => $access['username'], 'mono' => true],
                        ['label' => 'পাসওয়ার্ড', 'value' => $access['password'], 'mono' => true],
                    ],
                ],
            ],
            'buttons'   => [
                ['label' => 'অ্যাডমিন প্যানেল খুলুন', 'url' => $access['admin_url']],
                ['label' => 'সেটআপ পেজ', 'url' => route('digital-product.order.success', ['token' => $order->download_token]), 'style' => 'dark'],
            ],
            'notes'     => [
                'প্রথম লগইনের পর অবশ্যই পাসওয়ার্ড পরিবর্তন করে নিন।',
                'নেমসার্ভার আপডেটের পর সাইট চালু হতে ২৪–৪৮ ঘণ্টা লাগতে পারে।',
                'এই ইমেইলটি নিরাপদে সংরক্ষণ করুন এবং কারো সাথে শেয়ার করবেন না।',
            ],
        ]);
    }

    private function buildHtml(ProductOrder $order, string $site, string $productName): string
    {
        $product = $order->deliveryProduct();
        $driveFolderDelivery = (bool) $product->deliversViaDriveFolder();
        $successUrl = $driveFolderDelivery ? null : route('digital-product.order.success', ['token' => $order->download_token]);
        $downloadUrl = (!$driveFolderDelivery && $product->hasDirectDownload() && $order->canDownload())
            ? route('digital-product.download', ['token' => $order->download_token])
            : null;
        $driveLinks = $driveFolderDelivery
            ? array_values(array_filter($order->driveShareLinks(), fn ($l) => str_contains($l['label'], 'ফোল্ডার')))
            : $order->driveShareLinks();

        $rows = [
            ['label' => 'অর্ডার নং', 'value' => '#' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT)],
            ['label' => 'প্রোডাক্ট', 'value' => $productName ?: $order->productDisplayName()],
            ['label' => 'পরিমাণ', 'value' => '৳ ' . number_format((float) $order->amount, 0)],
        ];

        if ($order->invoice_id) {
            $rows[] = ['label' => 'ইনভয়েস নং', 'value' => $order->invoice_id, 'mono' => true];
        }

        if ($product->hasDirectDownload()) {
            $rows[] = [
                'label' => 'ডাউনলোড লিমিট',
                'value' => $order->downloadsRemaining() . ' / ' . $order->download_limit,
            ];
        }

        $buttons = [];
        if ($downloadUrl) {
            $buttons[] = ['label' => 'এখনই ডাউনলোড করুন', 'url' => $downloadUrl];
        }
        if ($successUrl) {
            $buttons[] = ['label' => 'ডাউনলোড পেজ খুলুন', 'url' => $successUrl, 'style' => 'dark'];
        } elseif ($driveFolderDelivery) {
            $buttons[] = ['label' => 'আমার ডিজিটাল ডাউনলোড', 'url' => route('user.digital-downloads.index'), 'style' => 'dark'];
        }
        foreach ($driveLinks as $driveLink) {
            $buttons[] = ['label' => $driveLink['label'] . ' খুলুন', 'url' => $driveLink['url'], 'style' => 'dark'];
        }

        $notes = ['এই ইমেইলটি সংরক্ষণ করে রাখুন — পরে আবার ডাউনলোড করতে লিংকগুলো কাজে লাগবে।'];
        if ($order->hasDriveAccess() && $driveLinks !== []) {
            $notes[] = ($order->drive_access_email ?: $order->customer_email) . ' এই Gmail-এ Google Drive অ্যাক্সেস দেওয়া হয়েছে। Gmail ইনবক্স বা Google Drive এর "Shared with me" দেখুন।';
        } elseif ($driveLinks !== []) {
            $notes[] = 'Google Drive অ্যাক্সেস দেওয়ার কাজ চলছে — কিছুক্ষণ পর আবার চেষ্টা করুন।';
        }

        $sections = [];
        if ($order->license) {
            $sections[] = [
                'title' => 'আপনার লাইসেন্স',
                'box'   => true,
                'rows'  => [
                    ['label' => 'ডোমেইন', 'value' => $order->license->domain_name, 'mono' => true],
                    ['label' => 'লাইসেন্স কী', 'value' => $order->license->license_key, 'mono' => true],
                ],
            ];
        }

        return CustomerMail::render([
            'tone'      => 'success',
            'badge'     => 'পেমেন্ট সফল',
            'title'     => 'আপনার ' . $productName . ' প্রস্তুত',
            'preheader' => $productName . ' ডাউনলোড করার লিংক',
            'name'      => $order->customer_name ?: 'গ্রাহক',
            'intro'     => ['আপনার পেমেন্ট সফলভাবে যাচাই হয়েছে। ' . $productName . ' ডাউনলোড করতে নিচের বাটন ব্যবহার করুন।'],
            'rows'      => $rows,
            'sections'  => $sections,
            'buttons'   => $buttons,
            'notes'     => $notes,
        ]);
    }
}
