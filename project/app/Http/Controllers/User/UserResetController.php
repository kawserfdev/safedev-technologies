<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\CustomerMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

/**
 * Customer "forgot password": a 6-digit code is emailed to the account's address,
 * then the customer verifies it and sets a new password.
 */
class UserResetController extends Controller
{
    private const OTP_TTL_MINUTES = 10;
    private const MAX_ATTEMPTS = 5;
    private const RESEND_SECONDS = 60;

    public function showPhoneForm()
    {
        return view('frontend.auth.phone');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:150',
        ], [
            'email.required' => 'ইমেইল ঠিকানা দিন।',
            'email.email'    => 'সঠিক ইমেইল ঠিকানা দিন।',
        ]);

        $email = strtolower(trim($request->email));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$user) {
            return back()->withInput()->with('error', 'এই ইমেইল দিয়ে কোনো অ্যাকাউন্ট পাওয়া যায়নি।');
        }

        $sentAt = (int) Session::get('user_reset_sent_at', 0);
        if (Session::get('user_reset_user') === $user->id && time() - $sentAt < self::RESEND_SECONDS) {
            return redirect()->route('user.otp.verify')
                ->with('error', 'কোড ইতিমধ্যে পাঠানো হয়েছে। নতুন কোড চাইতে ' . (self::RESEND_SECONDS - (time() - $sentAt)) . ' সেকেন্ড অপেক্ষা করুন।');
        }

        $otp = (string) random_int(100000, 999999);

        Session::forget('user_otp_verified');
        Session::put([
            'user_reset_user'     => $user->id,
            'user_reset_email'    => $user->email,
            'user_reset_otp'      => Hash::make($otp),
            'user_reset_expires'  => time() + self::OTP_TTL_MINUTES * 60,
            'user_reset_attempts' => 0,
            'user_reset_sent_at'  => time(),
        ]);

        $this->sendOtpMail($user, $otp);

        return redirect()->route('user.otp.verify')
            ->with('success', $this->maskEmail($user->email) . ' ঠিকানায় ৬ সংখ্যার কোড পাঠানো হয়েছে। ইনবক্সে না পেলে Spam ফোল্ডার দেখুন।');
    }

    public function showOtpForm()
    {
        if (!Session::has('user_reset_user')) {
            return redirect()->route('user.forgot.password');
        }

        return view('frontend.auth.otp', ['maskedEmail' => $this->maskEmail((string) Session::get('user_reset_email'))]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        if (!Session::has('user_reset_user')) {
            return redirect()->route('user.forgot.password');
        }

        if (time() > (int) Session::get('user_reset_expires', 0)) {
            $this->clearReset();
            return redirect()->route('user.forgot.password')->with('error', 'কোডের মেয়াদ শেষ হয়ে গেছে। নতুন কোড নিন।');
        }

        $attempts = (int) Session::get('user_reset_attempts', 0) + 1;
        Session::put('user_reset_attempts', $attempts);
        if ($attempts > self::MAX_ATTEMPTS) {
            $this->clearReset();
            return redirect()->route('user.forgot.password')->with('error', 'অনেকবার ভুল কোড দেওয়া হয়েছে। নতুন কোড নিন।');
        }

        if (!Hash::check($request->otp, (string) Session::get('user_reset_otp'))) {
            return back()->with('error', 'ভুল কোড! আবার চেষ্টা করুন। (বাকি ' . (self::MAX_ATTEMPTS - $attempts) . ' বার)');
        }

        Session::forget('user_reset_otp');
        Session::put('user_otp_verified', true);

        return redirect()->route('user.password.reset');
    }

    public function showResetForm()
    {
        if (!Session::get('user_otp_verified')) {
            return redirect()->route('user.forgot.password');
        }

        return view('frontend.auth.reset');
    }

    public function updatePassword(Request $request)
    {
        if (!Session::get('user_otp_verified')) {
            return redirect()->route('user.forgot.password');
        }

        $request->validate([
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::find(Session::get('user_reset_user'));
        if (!$user) {
            $this->clearReset();
            return redirect()->route('user.forgot.password')->with('error', 'কোনো সমস্যা হয়েছে, আবার চেষ্টা করুন।');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        $this->clearReset();

        return redirect()->route('login')->with('success', 'পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে। এখন নতুন পাসওয়ার্ড দিয়ে লগইন করুন।');
    }

    private function clearReset(): void
    {
        Session::forget([
            'user_reset_user', 'user_reset_email', 'user_reset_otp', 'user_reset_expires',
            'user_reset_attempts', 'user_reset_sent_at', 'user_otp_verified',
        ]);
    }

    private function maskEmail(string $email): string
    {
        [$name, $domain] = array_pad(explode('@', $email, 2), 2, '');
        $visible = mb_substr($name, 0, min(2, mb_strlen($name)));

        return $visible . str_repeat('*', max(3, mb_strlen($name) - 2)) . '@' . $domain;
    }

    private function sendOtpMail(User $user, string $otp): void
    {
        $site = CustomerMail::brand()['name'];

        CustomerMail::send((string) $user->email, "{$otp} — পাসওয়ার্ড রিসেট কোড | {$site}", [
            'tone'      => 'info',
            'badge'     => 'অ্যাকাউন্ট নিরাপত্তা',
            'title'     => 'পাসওয়ার্ড রিসেট কোড',
            'preheader' => 'আপনার পাসওয়ার্ড রিসেট কোড: ' . $otp,
            'name'      => $user->name ?: 'গ্রাহক',
            'intro'     => ['আপনার অ্যাকাউন্টের পাসওয়ার্ড রিসেট করার অনুরোধ পেয়েছি। নিচের কোডটি রিসেট পেজে বসান:'],
            'code'      => $otp,
            'notes'     => [
                'কোডটি ' . self::OTP_TTL_MINUTES . ' মিনিট পর্যন্ত কাজ করবে। কাউকে এই কোড দেবেন না — আমাদের টিম কখনো কোড চাইবে না।',
                'আপনি রিসেট চাননি? তাহলে এই ইমেইলটি এড়িয়ে যান — আপনার পাসওয়ার্ড বদলাবে না।',
            ],
        ]);
    }
}
