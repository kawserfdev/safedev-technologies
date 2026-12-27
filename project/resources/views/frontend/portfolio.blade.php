@extends('layouts.front')

@php
    $metaDesc = 'Explore SafeDev Technologies projects across custom software, web applications, mobile apps, AI automation, and SaaS systems.';
@endphp

@section('meta')
    <title>{{ __('Portfolio') }} - {{ $gs->title ?: 'SafeDev Technologies' }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="portfolio, software portfolio, web application projects, SaaS case studies, SafeDev Technologies">
    <meta name="author" content="{{ $gs->title ?: 'SafeDev Technologies' }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:title" content="{{ __('Portfolio') }} - {{ $gs->title ?: 'SafeDev Technologies' }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:image" content="{{ url('assets/inqord/uploads/safedev-logo.png') }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ __('Portfolio') }} - {{ $gs->title ?: 'SafeDev Technologies' }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ url('assets/inqord/uploads/safedev-logo.png') }}">
@endsection

@section('contents')

    @php
        $portfolio_categories = \DB::table('portfolio_categories')->orderBy('id')->get();
        $categoryCounts = \App\Models\Portfolio::selectRaw('category_id, COUNT(*) as total')->groupBy('category_id')->pluck('total', 'category_id');
        $totalProjects = $categoryCounts->sum();
        $activeSlug = (string) request('category', '');
        $activeCategory = $portfolio_categories->firstWhere('slug', $activeSlug);

        $portfolios = \App\Models\Portfolio::with('category')
            ->when($activeCategory, fn ($q) => $q->where('category_id', $activeCategory->id))
            ->orderBy('id', 'desc')
            ->paginate(9)
            ->withQueryString()
            ->fragment('portfolio');
    @endphp

    <div class="pf-page">
        <section id="portfolio" class="pf-hero">
            <div class="container">
                <div class="pf-head">
                    <span class="pf-eyebrow"><i class="fa-solid fa-layer-group"></i> Recent work</span>
                    <h1 class="pf-title">Projects we are <span>proud of</span></h1>
                    <p class="pf-lead">Browse by category to see the kind of work we deliver. Click any project to visit the live website.</p>
                </div>

                <nav class="pf-filter" aria-label="Portfolio categories">
                    <a href="{{ url('/portfolio') }}#portfolio" class="pf-chip {{ $activeCategory ? '' : 'is-active' }}">
                        All <span>{{ $totalProjects }}</span>
                    </a>
                    @foreach($portfolio_categories as $p_cat)
                        <a href="{{ url('/portfolio').'?category='.urlencode($p_cat->slug) }}#portfolio"
                           class="pf-chip {{ $activeCategory && $activeCategory->id == $p_cat->id ? 'is-active' : '' }}">
                            {{ $p_cat->name }} <span>{{ $categoryCounts[$p_cat->id] ?? 0 }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </section>

        <section class="pf-section">
            <div class="container">
                @if($portfolios->count())
                    <div class="pf-grid">
                        @foreach($portfolios as $portfolio)
                            @php
                                $host = parse_url($portfolio->url ?? '', PHP_URL_HOST);
                                $host = $host ? preg_replace('/^www\./', '', $host) : null;
                            @endphp
                            <article class="pf-card">
                                <a class="pf-thumb" href="{{ $portfolio->url }}" target="_blank" rel="noopener" aria-label="{{ $portfolio->title }}">
                                    <span class="pf-browser"><i></i><i></i><i></i>@if($host)<em>{{ $host }}</em>@endif</span>
                                    <span class="pf-shot">
                                        <span class="pf-fallback">{{ mb_strtoupper(mb_substr($portfolio->title, 0, 1)) }}</span>
                                        <img src="{{ asset_image('assets/images/portfolio/'.$portfolio->photo) }}" alt="{{ $portfolio->title }}" loading="lazy" onerror="this.remove()">
                                    </span>
                                    <span class="pf-view"><i class="fa-solid fa-arrow-up-right-from-square"></i> Live preview</span>
                                </a>
                                <div class="pf-body">
                                    <div class="pf-meta">
                                        @if($portfolio->category)
                                            <span class="pf-badge">{{ $portfolio->category->name }}</span>
                                        @endif
                                    </div>
                                    <h3 class="pf-name"><a href="{{ $portfolio->url }}" target="_blank" rel="noopener">{{ $portfolio->title }}</a></h3>
                                    <div class="pf-foot">
                                        <span class="pf-host"><i class="fa-solid fa-globe"></i> {{ $host ?: 'Project' }}</span>
                                        <a class="pf-go" href="{{ $portfolio->url }}" target="_blank" rel="noopener" aria-label="Visit {{ $portfolio->title }}">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($portfolios->hasPages())
                        <div class="pf-pagination">
                            {{ $portfolios->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @else
                    <div class="pf-empty">
                        <i class="fa-regular fa-folder-open"></i>
                        <h4>No projects here yet</h4>
                        <p>We are adding new work soon. Check another category in the meantime.</p>
                        @if($activeCategory)
                            <a href="{{ url('/portfolio') }}#portfolio" class="pf-chip is-active">View all projects</a>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    </div>

@endsection

@push('styles')
<style>
    .pf-page { --pf-bg: #061436; --pf-card: #0d1f4d; --pf-line: rgba(255,255,255,.10); --pf-muted: rgba(255,255,255,.66); --pf-accent: var(--base-skin, #1a5cff); }
    .pf-hero { position: relative; overflow: hidden; padding: 80px 0 64px; color: #fff;
        background: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px) 0 0 / 44px 44px,
                    linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px) 0 0 / 44px 44px,
                    linear-gradient(120deg, #0b2a8f 0%, #1a4fd8 55%, #5a3fd6 100%); }
    .pf-hero::after { content: ""; position: absolute; right: -120px; top: -120px; width: 380px; height: 380px; border-radius: 50%; border: 60px solid rgba(255,255,255,.06); pointer-events: none; }
    .pf-hero .container { position: relative; z-index: 1; }
    .pf-hero .pf-eyebrow { background: rgba(255,255,255,.14); border-color: rgba(255,255,255,.25); color: #fff; }
    .pf-hero .pf-title span { background: linear-gradient(90deg, #bcd6ff, #e2d3ff); -webkit-background-clip: text; background-clip: text; }
    .pf-hero .pf-lead { color: rgba(255,255,255,.82); }
    .pf-hero .pf-filter { margin-bottom: 0; }
    .pf-hero .pf-chip { border-color: rgba(255,255,255,.3); background: rgba(255,255,255,.08); }
    .pf-hero .pf-chip:hover { background: rgba(255,255,255,.18); border-color: rgba(255,255,255,.5); }
    .pf-hero .pf-chip.is-active { background: #fff; border-color: #fff; color: #1a3fb8 !important; box-shadow: 0 12px 28px -12px rgba(0,0,0,.5); }
    .pf-hero .pf-chip.is-active span { background: #1a4fd8; color: #fff; }
    .pf-section { background: transparent; padding: 60px 0 90px; }

    .pf-head { text-align: center; max-width: 680px; margin: 0 auto 34px; }
    .pf-eyebrow { display: inline-flex; align-items: center; gap: 8px; padding: 7px 16px; border-radius: 30px; background: rgba(255,255,255,.07); border: 1px solid var(--pf-line); font-size: 13px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: #cfdcff; }
    .pf-title { margin: 18px 0 12px; font-size: clamp(30px, 4.2vw, 50px); line-height: 1.12; font-weight: 700; color: #fff; }
    .pf-title span { background: linear-gradient(90deg, #6ea8ff, #a98bff); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .pf-lead { margin: 0; color: var(--pf-muted); font-size: 16px; line-height: 1.65; }

    .pf-filter { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin: 0 0 44px; }
    .pf-chip { display: inline-flex; align-items: center; gap: 8px; height: 44px; padding: 0 8px 0 20px; border-radius: 40px; border: 1px solid rgba(255,255,255,.18); background: rgba(255,255,255,.03); color: #fff !important; font-size: 15px; font-weight: 500; text-decoration: none; transition: all .25s ease; }
    .pf-chip span { min-width: 28px; height: 28px; padding: 0 8px; border-radius: 20px; display: inline-flex; align-items: center; justify-content: center; background: rgba(255,255,255,.10); font-size: 12px; font-weight: 700; }
    .pf-chip:hover { border-color: var(--pf-accent); background: rgba(26,92,255,.15); }
    .pf-chip.is-active { background: var(--pf-accent); border-color: var(--pf-accent); box-shadow: 0 10px 26px -10px var(--pf-accent); }
    .pf-chip.is-active span { background: rgba(255,255,255,.22); }

    .pf-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 28px; }
    .pf-card { display: flex; flex-direction: column; background: var(--pf-card); border: 1px solid var(--pf-line); border-radius: 22px; overflow: hidden; transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease; }
    .pf-card:hover { transform: translateY(-6px); border-color: rgba(110,168,255,.45); box-shadow: 0 26px 50px -24px rgba(0,0,0,.75); }

    .pf-thumb { position: relative; display: block; margin: 12px 12px 0; border-radius: 14px; overflow: hidden; background: #fff; text-decoration: none; }
    .pf-browser { display: flex; align-items: center; gap: 6px; height: 28px; padding: 0 12px; background: #eef2f9; border-bottom: 1px solid #e1e7f2; }
    .pf-browser i { width: 9px; height: 9px; border-radius: 50%; background: #ff5f57; }
    .pf-browser i:nth-child(2) { background: #febc2e; }
    .pf-browser i:nth-child(3) { background: #28c840; }
    .pf-browser em { margin-left: 10px; flex: 1; min-width: 0; height: 17px; line-height: 17px; padding: 0 10px; border-radius: 10px; background: #fff; color: #6b7894; font-size: 11px; font-style: normal; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .pf-shot { position: relative; display: block; aspect-ratio: 16 / 10; overflow: hidden; background: linear-gradient(135deg, #1a5cff, #7b5cff); }
    .pf-shot img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top center; transition: transform .6s ease; }
    .pf-fallback { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 64px; font-weight: 800; color: rgba(255,255,255,.9); }
    .pf-card:hover .pf-shot img { transform: scale(1.06); }
    .pf-view { position: absolute; left: 50%; bottom: 16px; transform: translate(-50%, 12px); display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; border-radius: 30px; background: rgba(6,20,54,.88); color: #fff; font-size: 13px; font-weight: 600; white-space: nowrap; opacity: 0; transition: all .3s ease; backdrop-filter: blur(6px); }
    .pf-card:hover .pf-view { opacity: 1; transform: translate(-50%, 0); }

    .pf-body { display: flex; flex-direction: column; flex: 1; padding: 18px 20px 20px; }
    .pf-meta { min-height: 26px; }
    .pf-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; background: rgba(110,168,255,.14); color: #9fc2ff; font-size: 12px; font-weight: 600; letter-spacing: .02em; }
    .pf-name { margin: 10px 0 16px; font-size: 21px; line-height: 1.3; font-weight: 700; }
    .pf-name a { color: #fff; text-decoration: none; }
    .pf-name a:hover { color: #9fc2ff; }
    .pf-foot { margin-top: auto; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-top: 16px; border-top: 1px solid var(--pf-line); }
    .pf-host { min-width: 0; color: var(--pf-muted); font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .pf-host i { margin-right: 6px; color: #6ea8ff; }
    .pf-go { flex: 0 0 auto; width: 42px; height: 42px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: var(--pf-accent); color: #fff !important; transition: transform .3s ease; }
    .pf-card:hover .pf-go { transform: rotate(-45deg); }

    .pf-pagination { display: flex; justify-content: center; margin-top: 46px; }
    .pf-pagination nav { display: flex; flex-direction: column; align-items: center; gap: 14px; width: 100%; }
    .pf-pagination nav > div { width: auto !important; flex-direction: column; align-items: center !important; gap: 14px; }
    .pf-pagination p.small { margin: 0; color: #5b6b8c; }
    .pf-pagination .pagination { flex-wrap: wrap; justify-content: center; gap: 8px; margin: 0; }
    .pf-pagination .page-link { min-width: 44px; height: 44px; padding: 0 14px; display: flex; align-items: center; justify-content: center; border-radius: 40px !important; border: 1px solid #d7deec; background: #fff; color: #0d1f4d; box-shadow: none !important; }
    .pf-pagination .page-item.active .page-link, .pf-pagination .page-link:hover { background: var(--pf-accent); border-color: var(--pf-accent); color: #fff; }
    .pf-pagination .page-item.disabled .page-link { opacity: .5; background: #fff; color: #0d1f4d; }

    .pf-empty { text-align: center; padding: 60px 20px; border: 1px dashed #c9d3e8; border-radius: 22px; background: #f6f8fc; }
    .pf-empty > i { font-size: 44px; color: var(--pf-accent); }
    .pf-empty h4 { margin: 16px 0 6px; color: #0d1f4d; }
    .pf-empty p { color: #5b6b8c; margin: 0 0 20px; }
    .pf-empty .pf-chip { padding: 0 22px; }
    @media (max-width: 1199px) { .pf-grid { gap: 22px; } }
    @media (max-width: 991px) {
        .pf-hero { padding: 60px 0 50px; }
        .pf-section { padding: 46px 0 64px; }
        .pf-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 575px) {
        .pf-hero { padding: 46px 0 36px; }
        .pf-hero::after { display: none; }
        .pf-section { padding: 32px 0 50px; }
        .pf-head { margin-bottom: 24px; }
        .pf-lead { font-size: 15px; }
        .pf-filter, .pf-hero .pf-filter { flex-wrap: nowrap; justify-content: flex-start; overflow-x: auto; margin: 0 -12px; padding: 2px 12px 6px; scrollbar-width: none; }
        .pf-filter::-webkit-scrollbar { display: none; }
        .pf-chip { flex: 0 0 auto; height: 40px; font-size: 14px; padding-left: 16px; }
        .pf-grid { grid-template-columns: 1fr; gap: 20px; }
        .pf-view { display: none; }
        .pf-name { font-size: 19px; }
    }
</style>
@endpush
