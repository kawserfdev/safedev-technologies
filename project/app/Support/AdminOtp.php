<?php

namespace App\Support;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

/**
 * Session-backed e-mail OTP for the admin panel ("login" and "reset" purposes).
 * Only a hash of the code is kept in the session.
 */
class AdminOtp
{
    public const TTL = 600;
    public const MAX_ATTEMPTS = 5;
    public const RESEND_AFTER = 60;

    /** Sends a fresh code; returns an error message or null on success. */
    public static function issue(string $purpose, Admin $admin, array $extra = []): ?string
    {
        $state = self::state($purpose);
        if ($state && (int) $state['admin_id'] === (int) $admin->id
            && !self::expired($state) && time() - $state['sent_at'] < self::RESEND_AFTER) {
            $state['extra'] = $extra + $state['extra'];
            session()->put(self::key($purpose), $state);

            return null;
        }

        return self::send($purpose, $admin, $extra);
    }

    public static function resend(string $purpose): ?string
    {
        $state = self::state($purpose);
        $admin = $state ? Admin::find($state['admin_id']) : null;
        if (!$admin) {
            return 'সেশনের মেয়াদ শেষ হয়ে গেছে। আবার শুরু করুন।';
        }
        $wait = self::RESEND_AFTER - (time() - $state['sent_at']);
        if ($wait > 0) {
            return "নতুন কোড পেতে {$wait} সেকেন্ড অপেক্ষা করুন।";
        }

        return self::send($purpose, $admin, $state['extra']);
    }

    /** @return array{0: bool, 1: string, 2: ?array} [ok, message, state] */
    public static function verify(string $purpose, string $code): array
    {
        $state = self::state($purpose);
        if (!$state) {
            return [false, 'সেশনের মেয়াদ শেষ হয়ে গেছে। আবার শুরু করুন।', null];
        }
        if (self::expired($state)) {
            self::clear($purpose);

            return [false, 'কোডের মেয়াদ শেষ হয়ে গেছে। আবার শুরু করুন।', null];
        }
        if ($state['attempts'] >= self::MAX_ATTEMPTS) {
            self::clear($purpose);

            return [false, 'অনেকবার ভুল কোড দেওয়া হয়েছে। আবার শুরু করুন।', null];
        }

        if (!Hash::check($code, $state['hash'])) {
            $state['attempts']++;
            session()->put(self::key($purpose), $state);
            $left = self::MAX_ATTEMPTS - $state['attempts'];

            return [false, $left > 0 ? "কোডটি সঠিক নয়। আর {$left} বার চেষ্টা করতে পারবেন।" : 'অনেকবার ভুল কোড দেওয়া হয়েছে। আবার শুরু করুন।', null];
        }

        $state['verified'] = true;
        session()->put(self::key($purpose), $state);

        return [true, 'কোড যাচাই সম্পন্ন হয়েছে।', $state];
    }

    public static function state(string $purpose): ?array
    {
        $state = session(self::key($purpose));

        return is_array($state) ? $state : null;
    }

    public static function expired(array $state): bool
    {
        return time() > $state['expires'];
    }

    public static function clear(string $purpose): void
    {
        session()->forget(self::key($purpose));
    }

    public static function maskEmail(string $email): string
    {
        [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');
        $visible = mb_substr($local, 0, min(2, max(1, mb_strlen($local) - 1)));

        return $visible . str_repeat('•', max(3, mb_strlen($local) - mb_strlen($visible))) . '@' . $domain;
    }

    private static function send(string $purpose, Admin $admin, array $extra): ?string
    {
        $code = (string) random_int(100000, 999999);

        if (!self::mailCode($admin, $code, $purpose)) {
            return 'ইমেইলে কোড পাঠানো যায়নি। মেইল (SMTP) সেটিংস চেক করুন অথবা কিছুক্ষণ পর আবার চেষ্টা করুন।';
        }

        session()->put(self::key($purpose), [
            'admin_id' => $admin->id,
            'email'    => $admin->email,
            'hash'     => Hash::make($code),
            'expires'  => time() + self::TTL,
            'sent_at'  => time(),
            'attempts' => 0,
            'verified' => false,
            'extra'    => $extra,
        ]);

        return null;
    }

    /** E-mails a verification code; $purpose is "login", "app" (mobile app login) or "reset". */
    public static function mailCode(Admin $admin, string $code, string $purpose): bool
    {
        $isLogin = $purpose !== 'reset';
        $site = CustomerMail::brand()['name'];
        $request = request();

        $isApp = $purpose === 'app';

        return CustomerMail::deliver($admin->email, ($isApp ? 'Surokkha Admin অ্যাপ লগইন কোড' : ($isLogin ? 'অ্যাডমিন লগইন কোড' : 'অ্যাডমিন পাসওয়ার্ড রিসেট কোড')) . ": {$code} | {$site}", [
            'tone'      => $isLogin ? 'info' : 'pending',
            'badge'     => $isApp ? 'অ্যাপ লগইন' : ($isLogin ? 'অ্যাডমিন লগইন' : 'পাসওয়ার্ড রিসেট'),
            'title'     => $isApp ? 'Surokkha Admin অ্যাপে লগইন যাচাই' : ($isLogin ? 'অ্যাডমিন প্যানেলে লগইন যাচাই' : 'অ্যাডমিন পাসওয়ার্ড রিসেট'),
            'preheader' => 'আপনার যাচাই কোড: ' . $code,
            'name'      => $admin->name ?: 'অ্যাডমিন',
            'intro'     => [$isApp
                ? 'Surokkha Admin মোবাইল অ্যাপে লগইনের অনুরোধ পাওয়া গেছে। অ্যাপে নিচের কোডটি দিন।'
                : ($isLogin
                    ? 'অ্যাডমিন প্যানেলে লগইনের অনুরোধ পাওয়া গেছে। লগইন সম্পন্ন করতে নিচের কোডটি দিন।'
                    : 'আপনার অ্যাডমিন অ্যাকাউন্টের পাসওয়ার্ড রিসেটের অনুরোধ পাওয়া গেছে। নতুন পাসওয়ার্ড সেট করতে নিচের কোডটি দিন।')],
            'code'      => $code,
            'rows'      => [
                ['label' => 'মেয়াদ', 'value' => (self::TTL / 60) . ' মিনিট'],
                ['label' => 'সময়', 'value' => now()->format('d M Y, h:i A')],
                ['label' => 'IP ঠিকানা', 'value' => $request->ip() ?: '—', 'mono' => true],
                ['label' => 'ডিভাইস', 'value' => \Illuminate\Support\Str::limit((string) $request->userAgent(), 90) ?: '—'],
            ],
            'notes'     => [
                'এই কোড কারো সাথে শেয়ার করবেন না — আমাদের টিম কখনো কোড চাইবে না।',
                $isLogin
                    ? 'আপনি লগইনের চেষ্টা না করে থাকলে কেউ আপনার পাসওয়ার্ড জানে — এখনই পাসওয়ার্ড পরিবর্তন করুন।'
                    : 'আপনি অনুরোধ না করে থাকলে এই ইমেইল উপেক্ষা করুন, পাসওয়ার্ড পরিবর্তন হবে না।',
            ],
        ]);
    }

    private static function key(string $purpose): string
    {
        return 'admin_otp_' . $purpose;
    }
}
