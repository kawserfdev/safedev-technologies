<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | {{ $gs->title ?? 'safedev-technologies' }}</title>
    <link rel="shortcut icon" href="{{ $gs->favicon ? asset_image('assets/images/'.$gs->favicon) : asset_image('assets/images/safedev-favicon.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset_image('assets/frontend/login/assets/fonts/font-awesome/css/font-awesome.min.css') }}">
    <style>
        *,*::before,*::after{box-sizing:border-box}
        :root{--brand:#fec418;--brand-2:#e5ab00;--brand-ink:#946600;--ink:#1e1e1e;--muted:#5c5952;--line:#ebe7dc;--bg:#f7f5ef;--danger:#dc2626;--ok:#16a34a}
        html,body{margin:0;height:100%}
        body{font-family:'Hind Siliguri',system-ui,-apple-system,'Segoe UI',Arial,sans-serif;background:var(--bg);color:var(--ink);-webkit-font-smoothing:antialiased}
        .auth{min-height:100vh;display:grid;grid-template-columns:1.05fr 1fr}
        .auth__aside{position:relative;overflow:hidden;color:#fff;padding:56px;display:flex;flex-direction:column;justify-content:space-between;
            background:radial-gradient(1100px 550px at -10% -10%,rgba(254,196,24,.18) 0%,transparent 55%),radial-gradient(900px 500px at 110% 110%,rgba(254,196,24,.12) 0%,transparent 55%),linear-gradient(135deg,#141414,#1e1e1e)}
        .auth__aside::after{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.04) 1px,transparent 1px);background-size:44px 44px;mask-image:radial-gradient(ellipse at center,#000 30%,transparent 75%);pointer-events:none}
        .auth__aside>*{position:relative;z-index:1}
        .auth__brand{display:flex;align-items:center;gap:12px;font-size:20px;font-weight:700;color:#fff}
        .auth__brand img{max-height:44px;max-width:190px;border-radius:10px}
        .auth__hero h1{font-size:36px;line-height:1.3;margin:0 0 14px;font-weight:700}
        .auth__hero p{font-size:16px;line-height:1.8;opacity:.85;margin:0;max-width:440px}
        .auth__feats{display:grid;gap:14px;margin-top:34px;max-width:440px}
        .auth__feat{display:flex;gap:14px;align-items:flex-start;background:rgba(255,255,255,.06);border:1px solid rgba(254,196,24,.18);border-radius:14px;padding:14px 16px;backdrop-filter:blur(6px)}
        .auth__feat i{width:36px;height:36px;flex:0 0 36px;border-radius:10px;background:rgba(254,196,24,.16);color:#fec418;display:flex;align-items:center;justify-content:center;font-size:16px}
        .auth__feat b{display:block;font-size:15px}
        .auth__feat span{font-size:13px;opacity:.8}
        .auth__copy{font-size:13px;opacity:.65}
        .auth__main{display:flex;align-items:center;justify-content:center;padding:40px 22px}
        .card{width:100%;max-width:430px;background:#fff;border:1px solid var(--line);border-radius:22px;box-shadow:0 20px 50px -20px rgba(30,30,30,.18);padding:38px 34px}
        .card__logo{display:none;text-align:center;margin-bottom:18px}
        .card__logo img{max-height:46px;max-width:200px;border-radius:10px}
        .card__icon{width:54px;height:54px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:22px;color:var(--ink);background:linear-gradient(135deg,var(--brand),var(--brand-2));box-shadow:0 10px 24px -8px rgba(254,196,24,.55);margin-bottom:18px}
        .card h2{margin:0 0 6px;font-size:24px;font-weight:700}
        .card .lead{margin:0 0 24px;color:var(--muted);font-size:15px;line-height:1.7}
        .field{margin-bottom:16px}
        .field label{display:block;font-size:14px;font-weight:600;margin-bottom:7px}
        .input{position:relative}
        .input>i{position:absolute;left:15px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:15px}
        .input input{width:100%;height:50px;border:1.5px solid var(--line);border-radius:12px;padding:0 46px 0 42px;font:inherit;font-size:15px;color:var(--ink);background:#f8fafc;transition:.15s}
        .input input:focus{outline:0;border-color:var(--brand);background:#fff;box-shadow:0 0 0 4px rgba(79,70,229,.12)}
        .input .eye{position:absolute;right:8px;top:50%;transform:translateY(-50%);border:0;background:transparent;color:#94a3b8;width:36px;height:36px;border-radius:8px;cursor:pointer}
        .input .eye:hover{color:var(--ink);background:#f1f5f9}
        .row{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:4px 0 22px;font-size:14px}
        .check{display:flex;align-items:center;gap:8px;cursor:pointer;color:#334155}
        .check input{width:17px;height:17px;accent-color:var(--brand)}
        a.link{color:var(--brand-ink);text-decoration:none;font-weight:600}
        a.link:hover{text-decoration:underline}
        .btn{width:100%;height:50px;border:0;border-radius:12px;font:inherit;font-size:16px;font-weight:700;color:var(--ink);cursor:pointer;background:linear-gradient(135deg,var(--brand),var(--brand-2));box-shadow:0 12px 26px -12px rgba(254,196,24,.7);display:flex;align-items:center;justify-content:center;gap:10px;transition:.15s}
        .btn:hover{filter:brightness(1.03);transform:translateY(-1px)}
        .btn:disabled{opacity:.65;cursor:not-allowed;transform:none}
        .btn .spin{width:18px;height:18px;border:2.5px solid rgba(30,30,30,.28);border-top-color:var(--ink);border-radius:50%;animation:spin .7s linear infinite;display:none}
        .btn.is-loading .spin{display:inline-block}
        @keyframes spin{to{transform:rotate(360deg)}}
        .btn-ghost{background:none;border:0;color:var(--muted);font:inherit;font-size:14px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;padding:0}
        .btn-ghost:hover{color:var(--ink)}
        .alert{display:none;border-radius:12px;padding:12px 14px;font-size:14px;line-height:1.6;margin-bottom:18px}
        .alert.show{display:flex;gap:10px;align-items:flex-start}
        .alert.err{background:#fef2f2;color:#991b1b;border:1px solid #fecaca}
        .alert.ok{background:#f0fdf4;color:#166534;border:1px solid #bbf7d0}
        .step{display:none;animation:fade .25s ease}
        .step.active{display:block}
        @keyframes fade{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
        .otp{display:flex;gap:10px;justify-content:space-between;margin:6px 0 18px}
        .otp input{width:100%;max-width:54px;height:58px;text-align:center;font-size:24px;font-weight:700;border:1.5px solid var(--line);border-radius:12px;background:#f8fafc;color:var(--ink);font-family:Consolas,'Courier New',monospace}
        .otp input:focus{outline:0;border-color:var(--brand);background:#fff;box-shadow:0 0 0 4px rgba(79,70,229,.12)}
        .otp-meta{display:flex;justify-content:space-between;align-items:center;font-size:14px;color:var(--muted);margin:-4px 0 20px}
        .otp-meta button{background:none;border:0;color:var(--brand);font:inherit;font-weight:600;cursor:pointer;padding:0}
        .otp-meta button:disabled{color:#94a3b8;cursor:default}
        .pill{display:inline-flex;align-items:center;gap:8px;background:#eef2ff;color:#3730a3;border-radius:999px;padding:6px 12px;font-size:13px;font-weight:600;margin-bottom:18px;word-break:break-all}
        .strength{height:6px;border-radius:99px;background:#e2e8f0;overflow:hidden;margin-top:8px}
        .strength span{display:block;height:100%;width:0;transition:.2s}
        .hint{font-size:12.5px;color:var(--muted);margin-top:6px}
        .foot{text-align:center;margin-top:22px;font-size:14px;color:var(--muted)}
        .secure{display:flex;align-items:center;justify-content:center;gap:6px;margin-top:22px;font-size:12.5px;color:#94a3b8}
        .done{text-align:center}
        .done .ico{width:70px;height:70px;border-radius:50%;background:#dcfce7;color:var(--ok);font-size:30px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px}
        .auth__main{min-width:0}
        @media (max-width:960px){.auth{grid-template-columns:minmax(0,1fr)}.auth__aside{display:none}.card__logo{display:block}}
        @media (max-width:420px){.card{padding:28px 20px;border-radius:18px}.otp{gap:6px}.otp input{height:52px;font-size:21px}}
        @yield('styles')
    </style>
</head>
<body>
<div class="auth">
    <aside class="auth__aside">
        <div class="auth__brand">
            <img src="{{ $gs->logo ? asset_image('assets/images/logo/'.$gs->logo) : asset_image('assets/images/logo/safedev-logo.png') }}" alt="{{ $gs->title ?? 'safedev-technologies' }}">
            <span>{{ $gs->title ?: 'safedev-technologies' }}</span>
        </div>
        <div class="auth__hero">
            <h1>অ্যাডমিন কন্ট্রোল প্যানেল</h1>
            <p>আপনার ব্যবসার সব কিছু এক জায়গা থেকে পরিচালনা করুন — অর্ডার, পেমেন্ট, হোস্টিং, কাস্টমার ও আরও অনেক কিছু।</p>
            <div class="auth__feats">
                <div class="auth__feat"><i class="fa fa-shield"></i><div><b>সুরক্ষিত প্রবেশ</b><span>এনক্রিপ্টেড সেশন ও ইমেইল যাচাই কোড</span></div></div>
                <div class="auth__feat"><i class="fa fa-line-chart"></i><div><b>রিয়েল-টাইম রিপোর্ট</b><span>বিক্রি, পেমেন্ট ও সার্ভিসের লাইভ হিসাব</span></div></div>
                <div class="auth__feat"><i class="fa fa-cogs"></i><div><b>পূর্ণ নিয়ন্ত্রণ</b><span>সেটিংস, ইউজার ও সার্ভিস এক ড্যাশবোর্ডে</span></div></div>
            </div>
        </div>
        <div class="auth__copy">© {{ date('Y') }} {{ $gs->title ?: 'safedev-technologies' }}। সর্বস্বত্ব সংরক্ষিত।</div>
    </aside>

    <main class="auth__main">
        <div class="card">
            <div class="card__logo">
                <img src="{{ $gs->logo ? asset_image('assets/images/logo/'.$gs->logo) : asset_image('assets/images/logo/safedev-logo.png') }}" alt="{{ $gs->title ?? 'safedev-technologies' }}">
            </div>
            <div class="alert" id="alertBox" role="alert"><i class="fa"></i><span></span></div>
            @yield('content')
            <div class="secure"><i class="fa fa-lock"></i> নিরাপদ ও এনক্রিপ্টেড সংযোগ</div>
        </div>
    </main>
</div>

<script>
window.Auth = (function () {
    var token = document.querySelector('meta[name="csrf-token"]').content;
    var box = document.getElementById('alertBox');

    function alert(type, msg) {
        if (!msg) { box.className = 'alert'; return; }
        box.className = 'alert show ' + type;
        box.querySelector('i').className = 'fa ' + (type === 'ok' ? 'fa-check-circle' : 'fa-exclamation-circle');
        box.querySelector('span').textContent = msg;
    }

    function post(url, data) {
        return fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: data,
            credentials: 'same-origin'
        }).then(function (res) {
            if (res.status === 419) {
                alert('err', 'সেশনের মেয়াদ শেষ হয়েছে। পেজ রিলোড হচ্ছে...');
                setTimeout(function () { location.reload(); }, 1200);
                return Promise.reject('419');
            }
            return res.json().catch(function () { return {}; }).then(function (json) {
                if (res.status === 429) json.message = 'অনেকবার চেষ্টা করা হয়েছে। কিছুক্ষণ পর আবার চেষ্টা করুন।';
                if (!res.ok && json.errors && !json.ok) {
                    var first = Object.values(json.errors)[0];
                    json.message = Array.isArray(first) ? first[0] : first;
                }
                json.ok = res.ok && json.ok !== false;
                if (!json.ok && !json.message) json.message = 'কিছু একটা সমস্যা হয়েছে। আবার চেষ্টা করুন।';
                return json;
            });
        }, function () {
            return { ok: false, message: 'সার্ভারের সাথে সংযোগ করা যায়নি। ইন্টারনেট চেক করুন।' };
        });
    }

    function busy(btn, on) {
        btn.disabled = on;
        btn.classList.toggle('is-loading', on);
    }

    function show(stepId) {
        document.querySelectorAll('.step').forEach(function (s) { s.classList.toggle('active', s.id === stepId); });
        var first = document.querySelector('#' + stepId + ' input:not([type=hidden])');
        if (first) setTimeout(function () { first.focus(); }, 60);
    }

    function otp(container) {
        var boxes = Array.prototype.slice.call(container.querySelectorAll('input'));
        boxes.forEach(function (input, i) {
            input.addEventListener('input', function () {
                input.value = input.value.replace(/\D/g, '').slice(-1);
                if (input.value && boxes[i + 1]) boxes[i + 1].focus();
                if (value().length === boxes.length) container.dispatchEvent(new Event('complete'));
            });
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !input.value && boxes[i - 1]) boxes[i - 1].focus();
            });
            input.addEventListener('paste', function (e) {
                var digits = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, boxes.length);
                if (!digits) return;
                e.preventDefault();
                boxes.forEach(function (b, j) { b.value = digits[j] || ''; });
                (boxes[digits.length] || boxes[boxes.length - 1]).focus();
                if (digits.length === boxes.length) container.dispatchEvent(new Event('complete'));
            });
        });
        function value() { return boxes.map(function (b) { return b.value; }).join(''); }
        return {
            value: value,
            clear: function () { boxes.forEach(function (b) { b.value = ''; }); boxes[0].focus(); }
        };
    }

    function countdown(btn, label, seconds) {
        clearInterval(btn._timer);
        var left = seconds;
        function tick() {
            if (left <= 0) { clearInterval(btn._timer); btn.disabled = false; btn.textContent = label; return; }
            btn.disabled = true;
            btn.textContent = label + ' (' + left + ')';
            left--;
        }
        tick();
        btn._timer = setInterval(tick, 1000);
    }

    document.querySelectorAll('[data-eye]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.eye);
            var hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            btn.querySelector('i').className = 'fa ' + (hidden ? 'fa-eye-slash' : 'fa-eye');
        });
    });

    return { alert: alert, post: post, busy: busy, show: show, otp: otp, countdown: countdown };
})();
</script>
@yield('scripts')
</body>
</html>
