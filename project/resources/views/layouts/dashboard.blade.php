@php
    $iq = app(\App\Services\InqordHomeContent::class);
    $g = $iq->all()['general'];
    $ia = fn ($path) => url('assets/inqord/' . $path);
    $authUser = Auth::user();
    $pageTitle = trim(strip_tags($__env->yieldContent('title'))) ?: 'Dashboard';
    $avatar = $authUser && $authUser->photo
        ? asset_image('assets/images/users/' . $authUser->photo)
        : 'https://ui-avatars.com/api/?background=fec418&color=1e1e1e&bold=true&name=' . urlencode($authUser->name ?? 'U');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#ffffff">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $g['site_title'] }}">
    <title>{{ $pageTitle }} - {{ $g['site_title'] }}</title>
    <link rel="shortcut icon" href="{{ $iq->img($g['favicon']) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap">
    <script>if (localStorage.getItem('dbCollapsed') === '1') document.documentElement.classList.add('db-collapsed');</script>
    <link rel="stylesheet" href="{{ $ia('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ $ia('css/dashboard.css') }}?v={{ @filemtime($iq->assetDir() . '/css/dashboard.css') ?: 1 }}">
    @yield('styles')
    @stack('styles')
</head>
<body class="db-body">
<div class="db-shell" id="dbShell">
    @include('user.partials.dashboard-sidebar', ['g' => $g, 'iq' => $iq, 'authUser' => $authUser, 'avatar' => $avatar])
    <div class="db-overlay" data-db-toggle></div>

    <div class="db-main">
        <header class="db-topbar">
            <button type="button" class="db-icon-btn d-lg-none" data-db-toggle aria-label="Open menu"><i class="fa-solid fa-bars"></i></button>
            @if (request()->routeIs('user.dashboard'))
                <button type="button" class="db-icon-btn db-appbar-back d-lg-none" data-db-palette aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
            @else
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('user.dashboard') }}" class="db-icon-btn db-appbar-back d-lg-none" aria-label="Back"><i class="fa-solid fa-chevron-left"></i></a>
            @endif
            <div class="db-topbar-title">
                <span class="db-topbar-kicker">{{ now()->format('l, d M Y') }}</span>
                <h1>{{ $pageTitle }}</h1>
            </div>
            <div class="db-topbar-actions">
                <button type="button" class="db-search-btn d-none d-xl-inline-flex" data-db-palette>
                    <i class="fa-solid fa-magnifying-glass"></i><span>Jump to…</span><kbd>Ctrl K</kbd>
                </button>
                <button type="button" class="db-icon-btn d-none d-lg-inline-flex d-xl-none" data-db-palette aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                <a href="{{ url('/') }}" class="db-icon-btn d-none d-sm-inline-flex" title="Visit website"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                <a href="{{ route('user.support') }}" class="db-icon-btn" title="Support"><i class="fa-solid fa-headset"></i></a>
                <div class="dropdown">
                    <button class="db-user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ $avatar }}" alt="{{ $authUser->name ?? '' }}">
                        <span class="d-none d-md-inline">{{ \Illuminate\Support\Str::limit($authUser->name ?? '', 18) }}</span>
                        <i class="fa-solid fa-chevron-down d-none d-md-inline"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end db-dropdown">
                        <li class="db-dropdown-head">
                            <strong>{{ $authUser->name ?? '' }}</strong>
                            <small>{{ $authUser->email ?? $authUser->phone ?? '' }}</small>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('user.profile') }}"><i class="fa-solid fa-user-gear"></i> Profile settings</a></li>
                        <li><a class="dropdown-item" href="{{ route('user.support') }}"><i class="fa-solid fa-headset"></i> Support tickets</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="{{ route('user.logout') }}"><i class="fa-solid fa-right-from-bracket"></i> Log out</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="db-content">
            @foreach (['success' => 'success', 'message' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $key => $type)
                @if (session($key) && !View::hasSection('no-flash'))
                    <div class="db-alert db-alert-{{ $type }}" role="alert">
                        <i class="fa-solid {{ $type === 'success' ? 'fa-circle-check' : ($type === 'danger' ? 'fa-circle-exclamation' : 'fa-circle-info') }}"></i>
                        <div>{{ session($key) }}</div>
                        <button type="button" class="db-alert-close" onclick="this.parentElement.remove()" aria-label="Close">&times;</button>
                    </div>
                @endif
            @endforeach

            @include('user.partials.subscription-due')

            @yield('contents')
        </main>

        <footer class="db-footer">
            <span>&copy; {{ date('Y') }} {{ $g['site_title'] }}. All rights reserved.</span>
            <span><a href="{{ url('/privacy-policy') }}">Privacy</a> &middot; <a href="{{ url('/terms-of-service') }}">Terms</a></span>
        </footer>
    </div>

    <nav class="db-tabbar d-lg-none" aria-label="Dashboard quick menu">
        <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'is-active' : '' }}"><i class="fa-solid fa-gauge-high"></i><span>Home</span></a>
        <a href="{{ route('user.digital-downloads.index') }}" class="{{ request()->routeIs('user.digital-downloads.*') ? 'is-active' : '' }}"><i class="fa-solid fa-download"></i><span>Downloads</span></a>
        <a href="{{ route('user.services.index') }}" class="{{ request()->routeIs('user.services.*') ? 'is-active' : '' }}"><i class="fa-solid fa-layer-group"></i><span>Services</span></a>
        <a href="{{ route('user.support') }}" class="{{ request()->routeIs('user.support*') ? 'is-active' : '' }}"><i class="fa-solid fa-headset"></i><span>Support</span></a>
        <button type="button" data-db-toggle><i class="fa-solid fa-grip"></i><span>Menu</span></button>
    </nav>
</div>

<div class="db-palette" id="dbPalette" role="dialog" aria-modal="true" aria-label="Quick navigation">
    <div class="db-palette-box">
        <div class="db-palette-input">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="dbPaletteInput" placeholder="Search pages… e.g. downloads, services, tickets" autocomplete="off">
            <kbd class="d-none d-md-inline">Esc</kbd>
        </div>
        <div class="db-palette-list" id="dbPaletteList"></div>
    </div>
</div>

<script src="{{ $ia('js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ $ia('js/bootstrap.bundle.min.js') }}"></script>
<script>
    (function () {
        var shell = document.getElementById('dbShell');
        document.querySelectorAll('[data-db-toggle]').forEach(function (el) {
            el.addEventListener('click', function () { shell.classList.toggle('db-nav-open'); });
        });
        document.querySelectorAll('[data-db-group]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (document.documentElement.classList.contains('db-collapsed') && window.innerWidth >= 992) {
                    document.documentElement.classList.remove('db-collapsed');
                    localStorage.setItem('dbCollapsed', '0');
                }
                btn.closest('.db-nav-group').classList.toggle('is-open');
            });
        });
        document.querySelectorAll('table.db-table').forEach(function (table) {
            var heads = Array.prototype.map.call(table.querySelectorAll('thead th'), function (th) { return th.textContent.trim(); });
            if (!heads.length) return;
            table.querySelectorAll('tbody tr').forEach(function (tr) {
                Array.prototype.forEach.call(tr.children, function (td, i) {
                    if (!td.hasAttribute('data-label') && heads[i]) td.setAttribute('data-label', heads[i]);
                });
            });
        });
        document.querySelectorAll('[data-db-collapse]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var on = document.documentElement.classList.toggle('db-collapsed');
                localStorage.setItem('dbCollapsed', on ? '1' : '0');
            });
        });

        var palette = document.getElementById('dbPalette');
        var input = document.getElementById('dbPaletteInput');
        var list = document.getElementById('dbPaletteList');
        var items = [];
        document.querySelectorAll('.db-sidebar a.db-nav-link').forEach(function (a) {
            var icon = a.querySelector('i');
            items.push({ href: a.getAttribute('href'), label: a.textContent.trim(), icon: icon ? icon.className : 'fa-solid fa-arrow-right' });
        });
        var focus = 0, shown = [];
        function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
        function render() {
            var q = input.value.trim().toLowerCase();
            shown = items.filter(function (it) { return !q || it.label.toLowerCase().indexOf(q) !== -1; });
            focus = Math.min(focus, Math.max(shown.length - 1, 0));
            list.innerHTML = shown.length ? shown.map(function (it, i) {
                return '<a href="' + esc(it.href) + '" class="' + (i === focus ? 'is-focus' : '') + '"><i class="' + esc(it.icon) + '"></i>' + esc(it.label) + '</a>';
            }).join('') : '<div class="db-palette-empty">No matching page</div>';
        }
        function openPalette() { palette.classList.add('is-open'); input.value = ''; focus = 0; render(); setTimeout(function () { input.focus(); }, 10); }
        function closePalette() { palette.classList.remove('is-open'); }
        document.querySelectorAll('[data-db-palette]').forEach(function (b) { b.addEventListener('click', openPalette); });
        palette.addEventListener('click', function (e) { if (e.target === palette) closePalette(); });
        input.addEventListener('input', function () { focus = 0; render(); });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') { focus = Math.min(focus + 1, shown.length - 1); render(); e.preventDefault(); }
            else if (e.key === 'ArrowUp') { focus = Math.max(focus - 1, 0); render(); e.preventDefault(); }
            else if (e.key === 'Enter' && shown[focus]) { window.location.href = shown[focus].href; }
        });
        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); palette.classList.contains('is-open') ? closePalette() : openPalette(); }
            else if (e.key === 'Escape') { closePalette(); }
        });
    })();
</script>
@yield('scripts')
@stack('scripts')
</body>
</html>
