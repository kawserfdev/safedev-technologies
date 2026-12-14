<?php

namespace App\Support;

use App\Models\Admin;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Cache-backed e-mail OTP for the Surokkha Admin mobile app (no browser session there).
 * The app gets an opaque challenge token; only a hash of the code is stored.
 */
class AdminAppOtp
{
    /** Sends a code; returns [challenge, null] or [null, error]. */
    public static function start(Admin $admin): array
    {
        $challenge = Str::random(48);
        $error = self::send($challenge, $admin);

        return $error ? [null, $error] : [$challenge, null];
    }

    public static function resend(string $challenge): ?string
    {
        $state = self::state($challenge);
        $admin = $state ? Admin::find($state['admin_id']) : null;
        if (!$admin) {
            return 'সেশনের মেয়াদ শেষ হয়ে গেছে। আবার লগইন করুন।';
        }
        $wait = AdminOtp::RESEND_AFTER - (time() - $state['sent_at']);
        if ($wait > 0) {
            return "নতুন কোড পেতে {$wait} সেকেন্ড অপেক্ষা করুন।";
        }

        return self::send($challenge, $admin);
    }

    /** @return array{0: ?Admin, 1: ?string} [admin, error] */
    public static function verify(string $challenge, string $code): array
    {
        $state = self::state($challenge);
        if (!$state || time() > $state['expires']) {
            self::clear($challenge);

            return [null, 'কোডের মেয়াদ শেষ হয়ে গেছে। আবার লগইন করুন।'];
        }

        if (!Hash::check($code, $state['hash'])) {
            $state['attempts']++;
            $left = AdminOtp::MAX_ATTEMPTS - $state['attempts'];
            if ($left <= 0) {
                self::clear($challenge);

                return [null, 'অনেকবার ভুল কোড দেওয়া হয়েছে। আবার লগইন করুন।'];
            }
            Cache::put(self::key($challenge), $state, $state['expires'] - time());

            return [null, "কোডটি সঠিক নয়। আর {$left} বার চেষ্টা করতে পারবেন।"];
        }

        self::clear($challenge);
        $admin = Admin::find($state['admin_id']);

        return $admin ? [$admin, null] : [null, 'অ্যাকাউন্ট পাওয়া যায়নি।'];
    }

    private static function send(string $challenge, Admin $admin): ?string
    {
        $code = (string) random_int(100000, 999999);
        if (!AdminOtp::mailCode($admin, $code, 'app')) {
            return 'ইমেইলে কোড পাঠানো যায়নি। মেইল (SMTP) সেটিংস চেক করুন অথবা কিছুক্ষণ পর আবার চেষ্টা করুন।';
        }

        Cache::put(self::key($challenge), [
            'admin_id' => $admin->id,
            'hash'     => Hash::make($code),
            'expires'  => time() + AdminOtp::TTL,
            'sent_at'  => time(),
            'attempts' => 0,
        ], AdminOtp::TTL);

        return null;
    }

    private static function state(string $challenge): ?array
    {
        $state = Cache::get(self::key($challenge));

        return is_array($state) ? $state : null;
    }

    private static function clear(string $challenge): void
    {
        Cache::forget(self::key($challenge));
    }

    private static function key(string $challenge): string
    {
        return 'admin_app_otp_' . hash('sha256', $challenge);
    }
}
