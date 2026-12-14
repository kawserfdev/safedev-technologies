<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\UserHosting;
use App\Models\HostingServer;
use App\Models\HostingPlan;
use App\Models\User;
use App\Models\Order;
use App\Services\WhmService;
use App\Support\CustomerMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessHosting implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $hostingId;

    public function __construct($hostingId)
    {
        $this->hostingId = $hostingId;
    }

    public function handle()
    {
        // ব্যাকগ্রাউন্ড প্রসেসের জন্য সময়সীমা বাড়ানো হলো (২ মিনিট)
        set_time_limit(120);

        try {
            $hosting = UserHosting::find($this->hostingId);
            
            // হোস্টিং না পেলে বা অলরেডি একটিভ থাকলে প্রসেস বন্ধ
            if (!$hosting || $hosting->status == 'Active') return;

            $server = HostingServer::find($hosting->server_id);
            $plan = HostingPlan::find($hosting->plan_id);
            $user = User::find($hosting->user_id);

            // সার্ভার ডাটা মিসিং থাকলে লগ করে রিটার্ন
            if (!$server || !$plan || !$user) {
                Log::error("Job Failed: Missing Server/Plan/User for Hosting ID {$this->hostingId}");
                return;
            }

            // পাসওয়ার্ড ডিক্রিপ্ট করা (ফলব্যাক সহ)
            try {
                $password = decrypt($hosting->password);
            } catch (\Exception $e) {
                $password = Str::random(10) . 'A1!'; 
            }

            // প্যাকেজ নাম সেট করা
            $fullPackage = trim($server->username) . '_' . trim($plan->whm_package_name);

            // WHM API কল (WhmService এ টাইমআউট সেট করা আছে)
            $whmResult = WhmService::createAccount($server, [
                'username' => $hosting->username,
                'domain'   => $hosting->domain,
                'plan_name'=> $fullPackage,
                'email'    => $user->email,
                'password' => $password
            ]);

            // সফল হলে
            if (isset($whmResult['metadata']['result']) && $whmResult['metadata']['result'] == 1) {
                
                // ১. হোস্টিং স্ট্যাটাস Active করা
                $hosting->update([
                    'status' => 'Active',
                    'ip_address' => $whmResult['data']['ip'] ?? $server->hostname
                ]);

                // ২. এসএমএস পাঠানো
                $this->sendSms($user, $hosting->domain, $hosting->username, $password);

                // ৩. cPanel লগইন তথ্য ইমেইলে পাঠানো
                $this->sendCpanelEmail($user, $hosting, $server, $plan, $password, $whmResult['data']['ip'] ?? null);

                Log::info("Success: cPanel Created for {$hosting->domain}");
            } else {
                Log::error("WHM Failed for {$hosting->domain}: " . json_encode($whmResult));
            }

        } catch (\Exception $e) {
            Log::error("Job Critical Error: " . $e->getMessage());
        }
    }

    private function sendCpanelEmail($user, $hosting, $server, $plan, string $password, ?string $ip): void
    {
        $host = trim((string) $server->hostname);
        $panelHost = $host !== '' && !filter_var($host, FILTER_VALIDATE_IP) ? $host : $hosting->domain;
        $nameservers = array_values(array_filter([$server->ns1 ?? null, $server->ns2 ?? null]));

        $nsRows = [];
        foreach ($nameservers as $i => $ns) {
            $nsRows[] = ['label' => 'নেমসার্ভার ' . ($i + 1), 'value' => $ns, 'mono' => true];
        }
        if ($ip) {
            $nsRows[] = ['label' => 'সার্ভার IP', 'value' => $ip, 'mono' => true];
        }

        $site = CustomerMail::brand()['name'];

        CustomerMail::send((string) $user->email, "আপনার হোস্টিং চালু হয়েছে — {$hosting->domain} এর cPanel লগইন তথ্য | {$site}", [
            'tone'      => 'success',
            'badge'     => 'হোস্টিং চালু',
            'title'     => $hosting->domain . ' এর হোস্টিং প্রস্তুত',
            'preheader' => 'cPanel ইউজারনেম, পাসওয়ার্ড ও নেমসার্ভার',
            'name'      => $user->name ?: 'গ্রাহক',
            'intro'     => ['অভিনন্দন! আপনার হোস্টিং অ্যাকাউন্ট সফলভাবে তৈরি হয়েছে। নিচে cPanel এ লগইনের তথ্য দেওয়া হলো।'],
            'rows'      => array_values(array_filter([
                ['label' => 'ডোমেইন', 'value' => $hosting->domain],
                $plan ? ['label' => 'হোস্টিং প্ল্যান', 'value' => $plan->name] : null,
                $hosting->billing_cycle ? ['label' => 'বিলিং', 'value' => $hosting->billing_cycle] : null,
                $hosting->next_due_date ? ['label' => 'পরবর্তী রিনিউ', 'value' => \Carbon\Carbon::parse($hosting->next_due_date)->format('d M Y')] : null,
            ])),
            'sections'  => array_values(array_filter([
                [
                    'title' => 'cPanel লগইন তথ্য',
                    'box'   => true,
                    'rows'  => [
                        ['label' => 'cPanel লিংক', 'value' => 'https://' . $panelHost . ':2083', 'mono' => true],
                        ['label' => 'ইউজারনেম', 'value' => $hosting->username, 'mono' => true],
                        ['label' => 'পাসওয়ার্ড', 'value' => $password, 'mono' => true],
                        ['label' => 'Webmail লিংক', 'value' => 'https://' . $panelHost . ':2096', 'mono' => true],
                    ],
                ],
                $nsRows ? [
                    'title' => 'ডোমেইনের নেমসার্ভার',
                    'text'  => 'ডোমেইন অন্য কোথাও থেকে কেনা হলে রেজিস্ট্রারে নিচের নেমসার্ভার বসান:',
                    'rows'  => $nsRows,
                ] : null,
            ])),
            'buttons'   => [
                ['label' => 'cPanel এ লগইন করুন', 'url' => 'https://' . $panelHost . ':2083'],
                ['label' => 'আমার হোস্টিং', 'url' => route('user.hostings.index'), 'style' => 'dark'],
            ],
            'notes'     => [
                'নিরাপত্তার জন্য প্রথম লগইনের পর cPanel পাসওয়ার্ড পরিবর্তন করে নিন।',
                'নেমসার্ভার আপডেটের পর ডোমেইন চালু হতে ২৪–৪৮ ঘণ্টা লাগতে পারে।',
                'এই ইমেইলটি নিরাপদে সংরক্ষণ করুন এবং কারো সাথে শেয়ার করবেন না।',
            ],
        ]);
    }

    private function sendSms($user, $domain, $username, $password)
    {
        try {
            $gs = DB::table('generalsettings')->first();
            $message = "Congrats! Your hosting for $domain is active. User: $username, Pass: $password. Login: $domain/cpanel";

            if ($gs && $gs->sms_api_key) {
                // SSL বাইপাস ও টাইমআউট সেট করা হয়েছে
                Http::timeout(20)->withoutVerifying()->get("https://bulksmsbd.net/api/smsapi", [
                    'api_key'  => $gs->sms_api_key,
                    'type'     => 'text',
                    'number'   => $user->phone,
                    'senderid' => $gs->sms_sender_id,
                    'message'  => $message
                ]);
            }
        } catch (\Exception $e) {
            Log::error("SMS Sending Failed: " . $e->getMessage());
        }
    }
}