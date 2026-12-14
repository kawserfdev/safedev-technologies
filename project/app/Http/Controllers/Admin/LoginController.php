<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Support\AdminOtp;
use App\Support\DemoMode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:admin');
    }

    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [], ['email' => 'ইমেইল', 'password' => 'পাসওয়ার্ড']);

        $guard = Auth::guard('admin');
        $provider = $guard->getProvider();
        $admin = $provider->retrieveByCredentials(['email' => $request->email]);

        if (!$admin || !$provider->validateCredentials($admin, ['password' => $request->password])) {
            return $this->fail('ইমেইল বা পাসওয়ার্ড সঠিক নয়।');
        }
        if ((int) $admin->verify === 0) {
            return $this->fail('এই অ্যাকাউন্টের ইমেইল যাচাই করা হয়নি।');
        }
        if ((int) $admin->role_id !== 1) {
            return $this->fail('এই অ্যাকাউন্ট দিয়ে অ্যাডমিন প্যানেলে প্রবেশের অনুমতি নেই।');
        }

        if (!$this->otpRequired()) {
            return $this->completeLogin($request, $admin, $request->boolean('remember'));
        }

        if ($error = AdminOtp::issue('login', $admin, ['remember' => $request->boolean('remember')])) {
            return $this->fail($error);
        }

        return response()->json([
            'ok'           => true,
            'otp_required' => true,
            'email'        => AdminOtp::maskEmail($admin->email),
            'resend_after' => $this->resendWait('login'),
            'message'      => 'আপনার ইমেইলে ৬ ডিজিটের কোড পাঠানো হয়েছে।',
        ]);
    }

    public function loginOtp(Request $request): JsonResponse
    {
        $request->validate(['otp' => 'required|digits:6'], ['otp.digits' => '৬ ডিজিটের কোড দিন।']);

        [$ok, $message, $state] = AdminOtp::verify('login', $request->otp);
        if (!$ok) {
            return $this->fail($message);
        }

        AdminOtp::clear('login');
        $admin = Admin::find($state['admin_id']);
        if (!$admin || (int) $admin->role_id !== 1) {
            return $this->fail('অ্যাকাউন্ট পাওয়া যায়নি। আবার লগইন করুন।');
        }

        return $this->completeLogin($request, $admin, (bool) ($state['extra']['remember'] ?? false));
    }

    public function loginOtpResend(): JsonResponse
    {
        if ($error = AdminOtp::resend('login')) {
            return $this->fail($error);
        }

        return response()->json(['ok' => true, 'resend_after' => AdminOtp::RESEND_AFTER, 'message' => 'নতুন কোড পাঠানো হয়েছে।']);
    }

    public function showForgotForm()
    {
        return view('admin.forgot');
    }

    public function forgot(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email'], [], ['email' => 'ইমেইল']);

        AdminOtp::clear('reset');
        $admin = Admin::where('email', $request->email)->first();
        if ($admin && ($error = AdminOtp::issue('reset', $admin))) {
            return $this->fail($error);
        }

        return response()->json([
            'ok'           => true,
            'email'        => AdminOtp::maskEmail($request->email),
            'resend_after' => AdminOtp::RESEND_AFTER,
            'message'      => 'এই ইমেইলে অ্যাকাউন্ট থাকলে একটি ৬ ডিজিটের কোড পাঠানো হয়েছে।',
        ]);
    }

    public function forgotVerify(Request $request): JsonResponse
    {
        $request->validate(['otp' => 'required|digits:6'], ['otp.digits' => '৬ ডিজিটের কোড দিন।']);

        $issued = AdminOtp::state('reset') !== null;
        [$ok, $message] = AdminOtp::verify('reset', $request->otp);
        if (!$ok) {
            return $this->fail($issued ? $message : 'কোডটি সঠিক নয় অথবা মেয়াদ শেষ হয়ে গেছে।');
        }

        return response()->json(['ok' => true, 'message' => $message]);
    }

    public function forgotResend(): JsonResponse
    {
        if (!AdminOtp::state('reset')) {
            return response()->json(['ok' => true, 'resend_after' => AdminOtp::RESEND_AFTER, 'message' => 'নতুন কোড পাঠানো হয়েছে।']);
        }
        if ($error = AdminOtp::resend('reset')) {
            return $this->fail($error);
        }

        return response()->json(['ok' => true, 'resend_after' => AdminOtp::RESEND_AFTER, 'message' => 'নতুন কোড পাঠানো হয়েছে।']);
    }

    public function forgotReset(Request $request): JsonResponse
    {
        $state = AdminOtp::state('reset');
        if (!$state || empty($state['verified']) || AdminOtp::expired($state)) {
            AdminOtp::clear('reset');

            return $this->fail('সেশনের মেয়াদ শেষ হয়ে গেছে। আবার শুরু করুন।');
        }

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.min'       => 'পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।',
            'password.confirmed' => 'দুটি পাসওয়ার্ড মিলছে না।',
        ]);

        $admin = Admin::find($state['admin_id']);
        if (!$admin) {
            AdminOtp::clear('reset');

            return $this->fail('অ্যাকাউন্ট পাওয়া যায়নি।');
        }

        $admin->forceFill([
            'password'       => Hash::make($request->password),
            'remember_token' => null,
        ])->save();
        AdminOtp::clear('reset');

        return response()->json([
            'ok'           => true,
            'message'      => 'পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে। এখন নতুন পাসওয়ার্ড দিয়ে লগইন করুন।',
            'redirect_url' => route('admin.loginForm', [], false),
        ]);
    }

    private function completeLogin(Request $request, Admin $admin, bool $remember): JsonResponse
    {
        Auth::guard('admin')->login($admin, $remember);
        $request->session()->regenerate();

        return response()->json(['ok' => true, 'redirect_url' => route('admin.dashboard', [], false)]);
    }

    private function otpRequired(): bool
    {
        return !DemoMode::enabled()
            && (int) (DB::table('generalsettings')->value('admin_login_otp') ?? 0) === 1;
    }

    private function resendWait(string $purpose): int
    {
        $state = AdminOtp::state($purpose);

        return $state ? max(0, AdminOtp::RESEND_AFTER - (time() - $state['sent_at'])) : 0;
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['ok' => false, 'message' => $message], $status);
    }
}
