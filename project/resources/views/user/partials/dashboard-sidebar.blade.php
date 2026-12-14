@php
    $iq ??= app(\App\Services\InqordHomeContent::class);
    $g ??= $iq->all()['general'];
    $authUser ??= Auth::user();
    $nav = function (string $route, string $icon, string $label, $active = null) {
        $isActive = request()->routeIs(...(array) ($active ?? $route));
        return '<a href="' . e(route($route)) . '" class="db-nav-link' . ($isActive ? ' is-active' : '') . '"><i class="' . e($icon) . '"></i><span>' . e($label) . '</span></a>';
    };
@endphp
<aside class="db-sidebar" aria-label="Dashboard navigation">
    <div class="db-sheet-grabber" data-db-toggle></div>
    <div class="db-brand">
        <a href="{{ url('/') }}" class="d-inline-flex align-items-center" style="gap: 10px;">
            <img src="{{ $iq->img($g['logo']) }}" alt="{{ $g['site_title'] }}">
            @if (str_contains((string) ($g['logo'] ?? ''), 'safedev'))
                <span class="db-brand-wordmark">{{ $g['site_title'] ?: 'safedev-technologies' }}</span>
            @endif
        </a>
        <button type="button" class="db-icon-btn db-collapse-btn d-none d-lg-inline-flex" data-db-collapse aria-label="Collapse menu" title="Collapse menu"><i class="fa-solid fa-angles-left"></i></button>
        <button type="button" class="db-icon-btn db-collapse-btn d-lg-none" data-db-toggle aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div class="db-sidebar-user">
        <img src="{{ $avatar }}" alt="">
        <div>
            <strong>{{ \Illuminate\Support\Str::limit($authUser->name ?? '', 22) }}</strong>
            <small><i class="fa-solid fa-circle-check"></i> Verified client</small>
        </div>
    </div>

    <nav class="db-nav">
        <div class="db-nav-label">Overview</div>
        {!! $nav('user.dashboard', 'fa-solid fa-gauge-high', 'Dashboard') !!}

        <div class="db-nav-label">Services</div>
        {!! $nav('user.services.index', 'fa-solid fa-layer-group', 'My services', 'user.services.*') !!}
        {!! $nav('user.digital-downloads.index', 'fa-solid fa-download', 'Digital downloads', 'user.digital-downloads.*') !!}
        {!! $nav('user.courses.index', 'fa-solid fa-graduation-cap', 'My courses', 'user.courses.*') !!}

        <div class="db-nav-label">Account</div>
        {!! $nav('user.support', 'fa-solid fa-headset', 'Support tickets', 'user.support*') !!}
        {!! $nav('user.profile', 'fa-solid fa-user-gear', 'Profile settings') !!}
        <a href="{{ route('user.logout') }}" class="db-nav-link db-nav-logout"><i class="fa-solid fa-right-from-bracket"></i><span>Log out</span></a>
    </nav>

    <div class="db-sidebar-foot">
        <img src="{{ $avatar }}" alt="">
        <div>
            <strong>{{ $authUser->name ?? '' }}</strong>
            <small>{{ $authUser->email ?? $authUser->phone ?? '' }}</small>
        </div>
    </div>
</aside>