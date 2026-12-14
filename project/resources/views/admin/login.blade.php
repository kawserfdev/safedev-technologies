@extends('admin.auth.layout')

@section('title', 'অ্যাডমিন লগইন')

@if(\App\Support\DemoMode::enabled())
@section('styles')
.demo{margin-top:20px;padding:14px;border:1px dashed #fbbf24;background:#fffbeb;border-radius:12px}
.demo b{display:block;font-size:13px;color:#92400e;margin-bottom:8px}
.demo div{display:flex;gap:8px;align-items:center;flex-wrap:wrap;font-size:13px;color:#78350f}
.demo code{background:#fff;border:1px solid #fde68a;border-radius:6px;padding:4px 8px}
.demo button{margin-left:auto;border:1px solid #d97706;background:#fff;color:#b45309;border-radius:8px;padding:5px 14px;font:inherit;font-weight:600;cursor:pointer}
@endsection
@endif

@section('content')
    {{-- Step 1: email + password --}}
    <div class="step active" id="stepLogin">
        <div class="card__icon"><i class="fa fa-user-circle"></i></div>
        <h2>স্বাগতম!</h2>
        <p class="lead">{{ $gs->title }} অ্যাডমিন প্যানেলে প্রবেশ করতে লগইন করুন।</p>

        <form id="loginForm" action="{{ route('admin.login') }}" novalidate>
            <div class="field">
                <label for="loginEmail">ইমেইল ঠিকানা</label>
                <div class="input">
                    <i class="fa fa-envelope-o"></i>
                    <input type="email" name="email" id="loginEmail" placeholder="admin@example.com" autocomplete="username" required>
                </div>
            </div>
            <div class="field">
                <label for="loginPassword">পাসওয়ার্ড</label>
                <div class="input">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" id="loginPassword" placeholder="••••••••" autocomplete="current-password" required>
                    <button type="button" class="eye" data-eye="loginPassword" aria-label="পাসওয়ার্ড দেখুন"><i class="fa fa-eye"></i></button>
                </div>
            </div>
            <div class="row">
                <label class="check"><input type="checkbox" name="remember" value="1"> মনে রাখুন</label>
                <a class="link" href="{{ route('admin.forgot') }}">পাসওয়ার্ড ভুলে গেছেন?</a>
            </div>
            <button type="submit" class="btn"><span class="spin"></span><span>লগইন করুন</span><i class="fa fa-arrow-right"></i></button>
        </form>

        @if(\App\Support\DemoMode::enabled())
            <div class="demo">
                <b>ডেমো অ্যাকাউন্ট</b>
                <div>
                    <code>{{ \App\Support\DemoMode::adminEmail() }}</code>
                    <code>{{ \App\Support\DemoMode::adminPassword() }}</code>
                    <button type="button" id="demoUse">ব্যবহার করুন</button>
                </div>
            </div>
        @endif
    </div>

    {{-- Step 2: e-mail OTP --}}
    <div class="step" id="stepOtp">
        <div class="card__icon"><i class="fa fa-envelope-open-o"></i></div>
        <h2>ইমেইল যাচাই</h2>
        <p class="lead">নিরাপত্তার জন্য আপনার ইমেইলে একটি ৬ ডিজিটের কোড পাঠানো হয়েছে। কোডটি ১০ মিনিট পর্যন্ত কার্যকর।</p>
        <div class="pill"><i class="fa fa-envelope"></i> <span id="otpEmail"></span></div>

        <form id="otpForm" action="{{ route('admin.login.otp') }}" novalidate>
            <div class="otp" id="otpBoxes">
                @for($i = 0; $i < 6; $i++)
                    <input type="text" inputmode="numeric" maxlength="1" autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}" aria-label="ডিজিট {{ $i + 1 }}">
                @endfor
            </div>
            <div class="otp-meta">
                <span>কোড পাননি?</span>
                <button type="button" id="otpResend" data-url="{{ route('admin.login.otp.resend') }}">আবার পাঠান</button>
            </div>
            <button type="submit" class="btn"><span class="spin"></span><span>যাচাই করে লগইন</span><i class="fa fa-check"></i></button>
        </form>
        <div class="foot"><button type="button" class="btn-ghost" id="otpBack"><i class="fa fa-arrow-left"></i> অন্য অ্যাকাউন্টে লগইন</button></div>
    </div>
@endsection

@section('scripts')
<script>
(function () {
    var loginForm = document.getElementById('loginForm');
    var otpForm = document.getElementById('otpForm');
    var resendBtn = document.getElementById('otpResend');
    var otp = Auth.otp(document.getElementById('otpBoxes'));

    loginForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var btn = loginForm.querySelector('.btn');
        Auth.alert();
        Auth.busy(btn, true);
        Auth.post(loginForm.action, new FormData(loginForm)).then(function (res) {
            Auth.busy(btn, false);
            if (!res.ok) return Auth.alert('err', res.message);
            if (res.redirect_url) { Auth.alert('ok', 'লগইন সফল! ড্যাশবোর্ডে নেওয়া হচ্ছে...'); return location.href = res.redirect_url; }
            if (res.otp_required) {
                document.getElementById('otpEmail').textContent = res.email;
                Auth.alert('ok', res.message);
                Auth.show('stepOtp');
                otp.clear();
                Auth.countdown(resendBtn, 'আবার পাঠান', res.resend_after || 60);
            }
        }, function () { Auth.busy(btn, false); });
    });

    function submitOtp() {
        var btn = otpForm.querySelector('.btn');
        var code = otp.value();
        if (code.length !== 6) return Auth.alert('err', '৬ ডিজিটের কোডটি সম্পূর্ণ দিন।');
        var data = new FormData();
        data.append('otp', code);
        Auth.alert();
        Auth.busy(btn, true);
        Auth.post(otpForm.action, data).then(function (res) {
            if (res.ok && res.redirect_url) { Auth.alert('ok', 'যাচাই সম্পন্ন! ড্যাশবোর্ডে নেওয়া হচ্ছে...'); return location.href = res.redirect_url; }
            Auth.busy(btn, false);
            Auth.alert('err', res.message);
            if (/আবার শুরু করুন/.test(res.message || '')) return setTimeout(function () { Auth.show('stepLogin'); }, 1500);
            otp.clear();
        }, function () { Auth.busy(btn, false); });
    }
    otpForm.addEventListener('submit', function (e) { e.preventDefault(); submitOtp(); });
    document.getElementById('otpBoxes').addEventListener('complete', submitOtp);

    resendBtn.addEventListener('click', function () {
        resendBtn.disabled = true;
        Auth.post(resendBtn.dataset.url, new FormData()).then(function (res) {
            Auth.alert(res.ok ? 'ok' : 'err', res.message);
            if (res.ok) { otp.clear(); Auth.countdown(resendBtn, 'আবার পাঠান', res.resend_after || 60); }
            else resendBtn.disabled = false;
        });
    });

    document.getElementById('otpBack').addEventListener('click', function () {
        Auth.alert();
        document.getElementById('loginPassword').value = '';
        Auth.show('stepLogin');
    });

    @if(\App\Support\DemoMode::enabled())
    document.getElementById('demoUse').addEventListener('click', function () {
        document.getElementById('loginEmail').value = @json(\App\Support\DemoMode::adminEmail());
        document.getElementById('loginPassword').value = @json(\App\Support\DemoMode::adminPassword());
    });
    @endif
})();
</script>
@endsection
