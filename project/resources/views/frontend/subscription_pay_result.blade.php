@php
    $icons = ['success' => 'fa-circle-check', 'pending' => 'fa-clock', 'cancelled' => 'fa-circle-xmark', 'error' => 'fa-triangle-exclamation'];
    $titles = ['success' => 'Payment successful', 'pending' => 'Payment pending', 'cancelled' => 'Payment cancelled', 'error' => 'Something went wrong'];
    $colors = ['success' => '#16a34a', 'pending' => '#d97706', 'cancelled' => '#64748b', 'error' => '#dc2626'];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $titles[$type] ?? 'Subscription' }} - {{ $gs->title ?? config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 20px; background: #f4f6fb; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #0f172a; }
        .card { width: min(440px, 100%); background: #fff; border-radius: 20px; padding: 36px 30px; text-align: center; box-shadow: 0 20px 60px rgba(15, 23, 42, .12); }
        .icon { width: 72px; height: 72px; margin: 0 auto 18px; border-radius: 50%; display: grid; place-items: center; font-size: 32px; color: #fff; background: {{ $colors[$type] ?? '#2563eb' }}; }
        h1 { margin: 0 0 10px; font-size: 22px; }
        p { margin: 0 0 24px; color: #475569; line-height: 1.6; font-size: 15px; }
        button { border: 0; border-radius: 12px; padding: 12px 22px; background: #2563eb; color: #fff; font-weight: 600; font-size: 15px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon"><i class="fa-solid {{ $icons[$type] ?? 'fa-circle-info' }}"></i></div>
        <h1>{{ $titles[$type] ?? 'Subscription' }}</h1>
        <p>{{ $message }}</p>
        <button type="button" onclick="window.close()">Close window</button>
    </div>
    <script>
        try { if (window.opener) window.opener.postMessage({ licensePayment: @json($type) }, '*'); } catch (e) {}
    </script>
</body>
</html>
