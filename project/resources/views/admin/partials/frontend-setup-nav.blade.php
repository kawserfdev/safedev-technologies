@php
    $currentRoute = Route::currentRouteName();
    $links = [
        ['route' => 'admin.inqord-home.edit', 'label' => 'হোমপেজ ডিজাইন', 'icon' => 'fas fa-home'],
        ['route' => 'admin.about.edit', 'label' => 'About ও Service পেজ', 'icon' => 'fas fa-address-card'],
        ['route' => 'admin.counter.index', 'label' => __('Counters'), 'icon' => 'fas fa-sort-numeric-up'],
        ['route' => 'admin.pricing.index', 'label' => __('Pricing'), 'icon' => 'fas fa-tags'],
        ['route' => 'social.link.index', 'label' => __('Social'), 'icon' => 'fas fa-share-alt'],
        ['route' => 'admin.frontend-theme.edit', 'label' => 'অন্যান্য পেজের রং', 'icon' => 'fas fa-palette'],
        ['route' => 'admin.route-guide.index', 'label' => 'রাউট ও পেজ গাইড', 'icon' => 'fas fa-route'],
    ];
@endphp
<nav class="fe-nav" aria-label="{{ __('Frontend Setup Navigation') }}">
    @foreach($links as $link)
        <a href="{{ route($link['route']) }}"
           class="{{ $currentRoute === $link['route'] ? 'is-active' : '' }}">
            <i class="{{ $link['icon'] }}"></i> {{ $link['label'] }}
        </a>
    @endforeach
</nav>
