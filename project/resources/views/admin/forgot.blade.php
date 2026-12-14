@extends('admin.auth.layout')

@section('title', 'পাসওয়ার্ড রিসেট')

@section('content')
    {{-- Step 1: email --}}
    <div class="step active" id="stepEmail">
        <div class="card__icon"><i class="fa fa-key"></i></div>
        <h2>পাসওয়ার্ড ভুলে গেছেন?</h2>
        <p class="lead">অ্যাডমিন অ্যাকাউন্টের ইমেইল দিন। আমরা সেখানে একটি যাচাই কোড পাঠাবো, এরপর নতুন পাসওয়ার্ড সেট করতে পারবেন।</p>

        <form id="emailForm" action="{{ route('admin.forgot.submit') }}" novalidate>
            <div class="field">
                <label for="resetEmail">ইমেইল ঠিকানা</label>
                <div class="input">
                    <i class="fa fa-envelope-o"></i>
                    <input type="email" name="email" id="resetEmail" placeholder="admin@example.com" autocomplete="username" required>
                </div>
            </div>
            <button type="submit" class="btn"><span class="spin"></span><span>কোড পাঠান</span><i class="fa fa-paper-plane"></i></button>
        </form>
    </div>

    {{-- Step 2: OTP --}}
    <div class="step" id="stepOtp">
        <div class="card__icon"><i class="fa fa-envelope-open-o"></i></div>
        <h2>কোড যাচাই করুন</h2>
        <p class="lead">ইমেইলে পাঠানো ৬ ডিজিটের কোডটি দিন। কোডটি ১০ মিনিট পর্যন্ত কার্যকর।</p>
        <div class="pill"><i class="fa fa-envelope"></i> <span id="otpEmail"></span></div>

        <form id="otpForm" action="{{ route('admin.forgot.verify') }}" novalidate>
            <div class="otp" id="otpBoxes">
                @for($i = 0; $i < 6; $i++)
                    <input type="text" inputmode="numeric" maxlength="1" autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}" aria-label="ডিজিট {{ $i + 1 }}">
                @endfor
            </div>
            <div class="otp-meta">
                <span>কোড পাননি?</span>
                <button type="button" id="otpResend" data-url="{{ route('admin.forgot.resend') }}">আবার পাঠান</button>
            </div>
            <button type="submit" class="btn"><span class="spin"></span><span>যাচাই করুন</span><i class="fa fa-check"></i></button>
        </form>
        <div class="foot"><button type="button" class="btn-ghost" data-back="stepEmail"><i class="fa fa-arrow-left"></i> ইমেইল পরিবর্তন করুন</button></div>
    </div>

    {{-- Step 3: new password --}}
    <div class="step" id="stepPassword">
        <div class="card__icon"><i class="fa fa-lock"></i></div>
        <h2>নতুন পাসওয়ার্ড</h2>
        <p class="lead">একটি শক্তিশালী পাসওয়ার্ড দিন — বড় হাতের, ছোট হাতের অক্ষর, সংখ্যা ও চিহ্ন মিলিয়ে।</p>

        <form id="passwordForm" action="{{ route('admin.forgot.reset') }}" novalidate>
            <div class="field">
                <label for="newPassword">নতুন পাসওয়ার্ড</label>
                <div class="input">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" id="newPassword" placeholder="কমপক্ষে ৮ অক্ষর" autocomplete="new-password" required>
                    <button type="button" class="eye" data-eye="newPassword" aria-label="পাসওয়ার্ড দেখুন"><i class="fa fa-eye"></i></button>
                </div>
                <div class="strength"><span id="strengthBar"></span></div>
                <div class="hint" id="strengthText">কমপক্ষে ৮ অক্ষর</div>
            </div>
            <div class="field">
                <label for="confirmPassword">পাসওয়ার্ড নিশ্চিত করুন</label>
                <div class="input">
                    <i class="fa fa-check-circle-o"></i>
                    <input type="password" name="password_confirmation" id="confirmPassword" placeholder="আবার লিখুন" autocomplete="new-password" required>
                    <button type="button" class="eye" data-eye="confirmPassword" aria-label="পাসওয়ার্ড দেখুন"><i class="fa fa-eye"></i></button>
                </div>
            </div>
            <button type="submit" class="btn"><span class="spin"></span><span>পাসওয়ার্ড সেভ করুন</span><i class="fa fa-save"></i></button>
        </form>
    </div>

    {{-- Step 4: done --}}
    <div class="step" id="stepDone">
        <div class="done">
            <div class="ico"><i class="fa fa-check"></i></div>
            <h2>পাসওয়ার্ড পরিবর্তন হয়েছে!</h2>
            <p class="lead">এখন নতুন পাসওয়ার্ড দিয়ে অ্যাডমিন প্যানেলে লগইন করুন।</p>
            <a href="{{ route('admin.loginForm') }}" class="btn" style="text-decoration:none"><span>লগইন পেজে যান</span><i class="fa fa-sign-in"></i></a>
        </div>
    </div>

    <div class="foot" id="backToLogin">মনে পড়েছে? <a class="link" href="{{ route('admin.loginForm') }}">লগইন করুন</a></div>
@endsection

@section('scripts')
<script>
(function () {
    var emailForm = document.getElementById('emailForm');
    var otpForm = document.getElementById('otpForm');
    var passwordForm = document.getElementById('passwordForm');
    var resendBtn = document.getElementById('otpResend');
    var otp = Auth.otp(document.getElementById('otpBoxes'));

    function restart(msg) {
        Auth.alert('err', msg);
        setTimeout(function () { Auth.show('stepEmail'); }, 1500);
    }

    emailForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var btn = emailForm.querySelector('.btn');
        Auth.alert();
        Auth.busy(btn, true);
        Auth.post(emailForm.action, new FormData(emailForm)).then(function (res) {
            Auth.busy(btn, false);
            if (!res.ok) return Auth.alert('err', res.message);
            document.getElementById('otpEmail').textContent = res.email;
            Auth.alert('ok', res.message);
            Auth.show('stepOtp');
            otp.clear();
            Auth.countdown(resendBtn, 'আবার পাঠান', res.resend_after || 60);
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
            Auth.busy(btn, false);
            if (res.ok) { Auth.alert('ok', res.message); return Auth.show('stepPassword'); }
            if (/আবার শুরু করুন/.test(res.message || '')) return restart(res.message);
            Auth.alert('err', res.message);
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

    var bar = document.getElementById('strengthBar');
    var text = document.getElementById('strengthText');
    document.getElementById('newPassword').addEventListener('input', function () {
        var v = this.value, score = 0;
        if (v.length >= 8) score++;
        if (v.length >= 12) score++;
        if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
        if (/\d/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;
        var levels = [['#e2e8f0', '0%', 'কমপক্ষে ৮ অক্ষর'], ['#dc2626', '25%', 'দুর্বল'], ['#f59e0b', '50%', 'মাঝারি'], ['#eab308', '70%', 'ভালো'], ['#16a34a', '85%', 'শক্তিশালী'], ['#15803d', '100%', 'খুব শক্তিশালী']];
        var l = v.length < 8 ? (v ? levels[1] : levels[0]) : levels[score];
        bar.style.background = l[0]; bar.style.width = l[1]; text.textContent = l[2];
    });

    passwordForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var btn = passwordForm.querySelector('.btn');
        var p = document.getElementById('newPassword').value;
        if (p.length < 8) return Auth.alert('err', 'পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।');
        if (p !== document.getElementById('confirmPassword').value) return Auth.alert('err', 'দুটি পাসওয়ার্ড মিলছে না।');
        Auth.alert();
        Auth.busy(btn, true);
        Auth.post(passwordForm.action, new FormData(passwordForm)).then(function (res) {
            Auth.busy(btn, false);
            if (res.ok) {
                Auth.alert();
                document.getElementById('backToLogin').style.display = 'none';
                return Auth.show('stepDone');
            }
            if (/আবার শুরু করুন/.test(res.message || '')) return restart(res.message);
            Auth.alert('err', res.message);
        }, function () { Auth.busy(btn, false); });
    });

    document.querySelectorAll('[data-back]').forEach(function (b) {
        b.addEventListener('click', function () { Auth.alert(); Auth.show(b.dataset.back); });
    });
})();
</script>
@endsection
