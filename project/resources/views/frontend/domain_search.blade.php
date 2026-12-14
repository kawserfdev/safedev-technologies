@extends('layouts.front')

@php
    $metaDesc = 'Search and register your perfect domain name. Check availability instantly and see transparent registration, transfer and renewal prices.';
    $iq ??= app(\App\Services\InqordHomeContent::class);
    $ia ??= fn ($p) => url('assets/inqord/' . $p);
    $homeAbout = $iq->all()['about'];
@endphp

@section('meta')
    <title>Domain Search - {{ $gs->title }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="domain search, domain registration, buy domain, .com domain, domain price, {{ $gs->title }}">
    <meta name="author" content="{{ $gs->title }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="Domain Search - {{ $gs->title }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $gs->title }}" />
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Domain Search - {{ $gs->title }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
@endsection

@push('styles')
<style>
    .dms-page .dms-search-section { padding: 0 0 100px; }
    .dms-page .dms-search-card { position: relative; z-index: 3; margin-top: -64px; padding: 40px 44px; background: var(--base-white, #fff); border-radius: 30px; box-shadow: 0 30px 70px rgba(0, 23, 70, .14); }
    .dms-page .dms-search-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 26px; }
    .dms-page .dms-search-head .section-title-block .section-title { margin-bottom: 0; }
    .dms-page .dms-search-head .section-title-block .section-title h3.title { font-size: 34px; line-height: 44px; margin-bottom: 0; }
    .dms-page .dms-search-hint { display: inline-flex; align-items: center; gap: 8px; margin: 0; font-size: 14px; color: var(--text-muted); }
    .dms-page .dms-search-hint i { color: var(--base-skin); }

    .dms-page .dms-form { display: flex; align-items: stretch; gap: 12px; padding: 10px; border: 1px solid #e3e8f0; border-radius: 20px; background: var(--base-grey); }
    .dms-page .dms-input-wrap { position: relative; flex: 1; min-width: 0; }
    .dms-page .dms-input-wrap i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--primary-ink, #946600); font-size: 18px; pointer-events: none; }
    .dms-page .dms-form input[type="text"],
    .dms-page .dms-form select { width: 100%; height: 56px; margin: 0; border: 1px solid #e3e8f0; border-radius: 12px; background: #fff; color: var(--base-dark); font-size: 16px; outline: none; transition: border-color .2s, box-shadow .2s; }
    .dms-page .dms-form input[type="text"] { padding: 0 18px 0 48px; }
    .dms-page .dms-form select { width: auto; min-width: 120px; padding: 0 38px 0 18px; font-weight: 600; cursor: pointer; appearance: none; -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='none' stroke='%231e1e1e' stroke-width='2' d='M1 1l5 5 5-5'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 16px center; }
    .dms-page .dms-form input[type="text"]:focus,
    .dms-page .dms-form select:focus { border-color: var(--base-skin); box-shadow: 0 0 0 4px var(--accent-shadow-xs, rgba(254, 196, 24, .18)); }
    .dms-page .dms-form .prt-btn { height: 56px; min-width: 150px; padding: 0 28px; border-radius: 12px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 10px; }
    .dms-page .dms-form .prt-btn:disabled { opacity: .75; cursor: wait; }

    .dms-page .dms-chips { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 18px; }
    .dms-page .dms-chips > span { font-size: 14px; font-weight: 600; color: var(--base-dark); margin-right: 4px; }
    .dms-page .dms-chip { display: inline-flex; align-items: center; gap: 8px; padding: 7px 14px; border: 1px solid #e3e8f0; border-radius: 30px; background: #fff; color: var(--base-dark); font-size: 14px; font-weight: 600; cursor: pointer; transition: all .25s; }
    .dms-page .dms-chip small { color: var(--base-skin); font-weight: 600; font-size: 13px; }
    .dms-page .dms-chip:hover { border-color: var(--base-skin); background: var(--base-skin); color: #fff; }
    .dms-page .dms-chip:hover small { color: #fff; }

    .dms-page #resultArea { margin-top: 26px; }
    .dms-page .dms-result { display: flex; align-items: center; gap: 22px; padding: 26px 28px; border: 1px solid #e3e8f0; border-left: 5px solid var(--base-skin); border-radius: 20px; background: #fff; }
    .dms-page .dms-result.is-available { border-left-color: #1a8a4c; background: linear-gradient(90deg, #f1fbf5 0%, #fff 60%); }
    .dms-page .dms-result.is-taken { border-left-color: #c0392b; }
    .dms-page .dms-result.is-unknown { border-left-color: #b26a00; }
    .dms-page .dms-result-icon { flex: none; width: 60px; height: 60px; display: grid; place-items: center; border-radius: 15px; background: var(--base-skin); color: #fff; font-size: 26px; }
    .dms-page .is-available .dms-result-icon { background: #1a8a4c; }
    .dms-page .is-taken .dms-result-icon { background: #c0392b; }
    .dms-page .is-unknown .dms-result-icon { background: #b26a00; }
    .dms-page .dms-result-body { flex: 1; min-width: 0; }
    .dms-page .dms-result-body h4 { margin: 6px 0 4px; font-size: 24px; line-height: 1.3; font-weight: 600; color: var(--base-dark); word-break: break-all; }
    .dms-page .dms-result-body p { margin: 0; font-size: 15px; color: var(--text-muted); }
    .dms-page .dms-status { display: inline-block; font-size: 13px; font-weight: 600; letter-spacing: .5px; text-transform: uppercase; color: var(--base-skin); }
    .dms-page .is-available .dms-status { color: #1a8a4c; }
    .dms-page .is-taken .dms-status { color: #c0392b; }
    .dms-page .is-unknown .dms-status { color: #b26a00; }
    .dms-page .dm-meta { display: flex; flex-wrap: wrap; gap: 6px 18px; margin-top: 10px; font-size: 14px; color: var(--text-muted); }
    .dms-page .dm-meta i { color: var(--base-skin); margin-right: 6px; }
    .dms-page .dms-result-side { flex: none; text-align: right; }
    .dms-page .dms-result-price { font-size: 30px; line-height: 1; font-weight: 700; color: var(--base-dark); margin-bottom: 4px; font-family: var(--base-headingfont); }
    .dms-page .dms-result-price + small { display: block; margin-bottom: 12px; font-size: 13px; color: var(--text-muted); }

    .dms-page .dm-suggest { margin-top: 22px; border: 1px solid #e3e8f0; border-radius: 20px; overflow: hidden; background: #fff; }
    .dms-page .dm-suggest-head { display: flex; align-items: center; gap: 10px; padding: 16px 24px; background: var(--base-grey); font-weight: 600; color: var(--base-dark); }
    .dms-page .dm-suggest-head i { color: var(--base-skin); }
    .dms-page .dm-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 24px; border-top: 1px solid #eef1f6; transition: background .2s; }
    .dms-page .dm-row:first-child { border-top: 0; }
    .dms-page .dm-row:hover { background: #fafbfe; }
    .dms-page .dm-row-name { font-weight: 600; color: var(--base-dark); word-break: break-all; }
    .dms-page .dm-row-side { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }
    .dms-page .dm-row-price { font-weight: 700; color: var(--base-dark); }
    .dms-page .dm-row.is-taken .dm-row-name { color: var(--text-muted); text-decoration: line-through; }
    .dms-page .dm-tag { display: inline-block; padding: 5px 12px; border-radius: 30px; font-size: 13px; font-weight: 600; }
    .dms-page .dm-tag.taken { background: #fde8e8; color: #c0392b; }
    .dms-page .dm-tag.retry { background: #fff4e0; color: #b26a00; }
    .dms-page .dm-add { display: inline-flex; align-items: center; gap: 8px; padding: 8px 18px; border-radius: 30px; background: var(--base-skin); color: #fff !important; font-size: 14px; font-weight: 600; transition: background .25s; }
    .dms-page .dm-add:hover { background: var(--base-dark); }

    .dms-page .dms-features { margin-top: 50px; }
    .dms-page .featured-icon-box { height: calc(100% - 30px); margin: 15px 0; transition: transform .4s ease, box-shadow .4s ease; }
    .dms-page .featured-icon-box:hover { transform: translateY(-5px); box-shadow: 0 18px 40px rgba(0, 23, 70, .12); }
    .dms-page .featured-icon-box .featured-icon i { font-size: 26px; line-height: 60px; color: #fff; display: inline-block; transition: .8s all; }
    .dms-page .featured-icon-box:hover .featured-icon { background: var(--base-dark); }
    .dms-page .featured-icon-box:hover .featured-icon i { transform: rotateY(360deg); }
    .dms-page .featured-icon-box .featured-dec p { margin: 0; font-size: 15px; line-height: 24px; }

    .dms-page .dms-checks .about-featured-icon-box-inner .prt-icon-box { color: var(--base-skin); font-size: 26px; line-height: 26px; }
    .dms-page .dms-checks .about-featured-title h4 { font-size: 18px; line-height: 24px; margin-bottom: 4px; }
    .dms-page .dms-checks .about-featured-title p { margin: 0; font-size: 15px; line-height: 24px; }
    .dms-page .dms-callbox { margin-top: 34px; padding: 26px 28px; border-radius: 15px; background: #fff; box-shadow: 0 0 10px 2px rgba(0, 0, 0, .08); }
    .dms-page .dms-callbox .prt-subheading h3 { font-size: 16px; line-height: 26px; font-weight: 400; margin-bottom: 11px; color: var(--base-dark); }
    .dms-page .dms-callbox .prt-box-icon { width: 60px; height: 60px; display: grid; place-items: center; border-radius: 15px; background: var(--base-skin); color: #fff; font-size: 26px; transition: background .4s; }
    .dms-page .dms-callbox:hover .prt-box-icon { background: var(--base-dark); }
    .dms-page .dms-callbox .prt-contact-info a { font-size: 20px; line-height: 26px; font-weight: 500; color: var(--base-dark); font-family: var(--base-headingfont); }
    .dms-page .dms-callbox .prt-contact-info a:hover { color: var(--base-skin); }
    .dms-page .dms-callbox p { font-size: 14px; }

    .dms-page .dms-table-card { border: 1px solid #e3e8f0; border-radius: 20px; overflow: hidden; background: #fff; box-shadow: 0 20px 50px rgba(0, 23, 70, .06); }
    .dms-page .dms-table { width: 100%; margin: 0; border-collapse: collapse; }
    .dms-page .dms-table thead th { padding: 18px 20px; background: var(--base-dark); color: #fff; font-size: 13px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; text-align: center; border: 0; }
    .dms-page .dms-table thead th:first-child { text-align: left; padding-left: 30px; }
    .dms-page .dms-table tbody td { padding: 18px 20px; border-top: 1px solid #eef1f6; text-align: center; vertical-align: middle; color: var(--base-dark); }
    .dms-page .dms-table tbody td:first-child { text-align: left; padding-left: 30px; }
    .dms-page .dms-table tbody tr { transition: background .2s; }
    .dms-page .dms-table tbody tr:hover { background: #f7f9fd; }
    .dms-page .dms-ext { display: inline-flex; align-items: center; gap: 12px; font-size: 20px; font-weight: 700; font-family: var(--base-headingfont); color: var(--base-dark); }
    .dms-page .dms-ext i { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 12px; background: var(--base-grey); color: var(--base-skin); font-size: 16px; }
    .dms-page .dms-price { font-weight: 700; }
    .dms-page .dms-price.muted { font-weight: 500; color: var(--text-muted); }
    .dms-page .dms-table .prt-btn { padding: 10px 20px; font-size: 14px !important; line-height: 14px !important; cursor: pointer; }
    .dms-page .dms-empty { padding: 50px 20px !important; text-align: center !important; color: var(--text-muted) !important; }

    .dms-page .step-section .prt-step-thumbnail { width: 100px; height: 100px; display: grid; place-items: center; background: var(--base-skin); color: #fff; font-size: 36px; }
    .dms-page .step-section .prt-stepbox:hover .prt-step-thumbnail { background: var(--base-dark); }
    .dms-page .step-section .prt-stepbox-content { background: #fff; padding: 20px 26px 20px 20px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0, 23, 70, .06); }
    .dms-page .step-section .prt-step-desc p { margin: 0; font-size: 15px; line-height: 24px; }

    @media (max-width: 991px) {
        .dms-page .dms-search-card { padding: 30px 26px; }
        .dms-page .dms-table-col { margin-top: 40px; }
    }
    @media (max-width: 767px) {
        .dms-page .dms-search-section { padding-bottom: 60px; }
        .dms-page .dms-search-card { margin-top: -40px; padding: 24px 16px; border-radius: 22px; }
        .dms-page .dms-search-head .section-title-block .section-title h3.title { font-size: 26px !important; line-height: 34px !important; }
        .dms-page .dms-form { flex-wrap: wrap; padding: 8px; border-radius: 16px; }
        .dms-page .dms-input-wrap { flex: 1 1 100%; }
        .dms-page .dms-form select { flex: 0 0 auto; min-width: 104px; }
        .dms-page .dms-form .prt-btn { flex: 1; min-width: 0; }
        .dms-page .dms-result { flex-direction: column; align-items: flex-start; padding: 22px 20px; }
        .dms-page .dms-result-side { text-align: left; }
        .dms-page .dm-row { padding: 12px 16px; flex-wrap: wrap; }
        .dms-page .dms-features { margin-top: 30px; }
        .dms-page .dms-table thead { display: none; }
        .dms-page .dms-table, .dms-page .dms-table tbody, .dms-page .dms-table tr, .dms-page .dms-table td { display: block; width: 100%; }
        .dms-page .dms-table tbody tr { padding: 14px 18px; border-top: 1px solid #eef1f6; }
        .dms-page .dms-table tbody tr:first-child { border-top: 0; }
        .dms-page .dms-table tbody td { display: flex; justify-content: space-between; align-items: center; padding: 7px 0 !important; border: 0; text-align: right; }
        .dms-page .dms-table tbody td::before { content: attr(data-label); font-size: 13px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: .04em; }
        .dms-page .dms-table tbody td:first-child::before, .dms-page .dms-table tbody td.dms-empty::before { content: none; }
        .dms-page .dms-table tbody td:last-child .prt-btn { width: 100%; margin-top: 6px; }
        .dms-page .dms-table tbody td:last-child::before { content: none; }
        .dms-page .step-section .prt-stepbox-content { padding: 16px; }
        .dms-page .step-section .prt-step-thumbnail { width: 72px; height: 72px; font-size: 28px; }
    }
</style>
@endpush

@section('contents')
<div class="dms-page">
    @include('frontend.partials.page-banner', [
        'title' => 'Find your perfect [domain]',
        'subtitle' => 'Secure the best name for your brand today. Check availability instantly and register in minutes.',
        'crumb' => 'Domain',
        'crumbs' => [],
    ])

    <section class="prt-row dms-search-section bg-base-grey clearfix" id="dmsSearch">
        <div class="container">
            <div class="dms-search-card wow fadeInUp">
                <div class="dms-search-head">
                    <div class="section-title-block">
                        <div class="subtitle-wrapper"><div class="subtitle"><h2>Domain search</h2></div></div>
                        <div class="section-title"><h3 class="title">Check your domain <span>availability</span></h3></div>
                    </div>
                    <p class="dms-search-hint"><i class="fas fa-shield-alt"></i> Live results straight from the official registry WHOIS / RDAP database.</p>
                </div>

                <form id="domainForm" class="dms-form">
                    @csrf
                    <div class="dms-input-wrap">
                        <i class="fas fa-globe"></i>
                        <input type="text" name="domain_name" id="domainInput" placeholder="Enter a domain name only (e.g. mycompany)" required autocomplete="off" aria-label="Domain name">
                    </div>
                    <select name="extension" id="extSelect" aria-label="Domain extension">
                        @foreach($extensions as $ext)
                            <option value="{{ $ext->extension }}">{{ $ext->extension }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor" id="searchBtn">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>

                @if($extensions->count())
                    <div class="dms-chips">
                        <span>Popular:</span>
                        @foreach($extensions->take(6) as $ext)
                            <button type="button" class="dms-chip" onclick="quickSearch('{{ $ext->extension }}')">{{ $ext->extension }} <small>৳{{ $ext->registration_price }}</small></button>
                        @endforeach
                    </div>
                @endif

                <div id="resultArea" style="display: none;"></div>
                <div id="suggestArea" class="dm-suggest" style="display: none;">
                    <div class="dm-suggest-head"><i class="fas fa-layer-group"></i> <span>Other extensions for <b id="suggestName"></b></span></div>
                    <div id="suggestList"></div>
                </div>
            </div>

            <div class="row dms-features wow fadeInUp">
                <div class="col-lg-4 col-md-6">
                    <div class="featured-icon-box d-flex">
                        <div class="featured-icon"><i class="flaticon-check-box"></i></div>
                        <div class="featured-content">
                            <div class="featured-title"><h2>Instant activation</h2></div>
                            <div class="featured-dec"><p>Your domain is registered as soon as your payment is confirmed.</p></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="featured-icon-box d-flex">
                        <div class="featured-icon"><i class="ti-settings"></i></div>
                        <div class="featured-content">
                            <div class="featured-title"><h2>Full DNS control</h2></div>
                            <div class="featured-dec"><p>Manage nameservers and renewals from your client dashboard.</p></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="featured-icon-box d-flex">
                        <div class="featured-icon"><i class="ti-headphone-alt"></i></div>
                        <div class="featured-content">
                            <div class="featured-title"><h2>Friendly support</h2></div>
                            <div class="featured-dec"><p>Our team helps you choose, register and connect your domain.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="prt-row dms-pricing-section clearfix">
        <div class="container">
            <div class="row wow fadeInUp">
                <div class="col-lg-4">
                    <div class="section-title-block">
                        <div class="subtitle-wrapper"><div class="subtitle"><h2>Pricing</h2></div></div>
                        <div class="section-title"><h3 class="title">Popular domain <span>prices</span></h3></div>
                        <p>Transparent pricing for registration, transfer and renewal &mdash; no hidden fees.</p>
                    </div>
                    <div class="dms-checks about-featured-icon-box pt-10">
                        <div class="about-featured-icon-box-inner d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content">
                                <div class="about-featured-title">
                                    <h4>No hidden fees</h4>
                                    <p>The price you see is the price you pay.</p>
                                </div>
                            </div>
                        </div>
                        <div class="about-featured-icon-box-inner pt-20 d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content">
                                <div class="about-featured-title">
                                    <h4>Easy renewals</h4>
                                    <p>Renew for one, two or three years at a time.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if(trim($homeAbout['call_phone'] ?? '') !== '')
                        <div class="dms-callbox">
                            <div class="prt-subheading"><h3>{{ $homeAbout['call_title'] }}</h3></div>
                            <div class="d-flex align-items-center">
                                <div class="pr-20"><div class="prt-box-icon"><i class="flaticon-phone"></i></div></div>
                                <div>
                                    <div class="prt-contact-info"><a href="tel:{{ preg_replace('/[^\d+]/', '', $homeAbout['call_phone']) }}">{{ $homeAbout['call_phone'] }}</a></div>
                                    <p class="m-0">{{ $homeAbout['call_note'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-8 dms-table-col">
                    <div class="dms-table-card">
                        <table class="dms-table">
                            <thead>
                                <tr>
                                    <th>Domain</th>
                                    <th>Registration</th>
                                    <th>Transfer</th>
                                    <th>Renewal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($extensions as $ext)
                                    <tr>
                                        <td><span class="dms-ext"><i class="fas fa-globe"></i>{{ $ext->extension }}</span></td>
                                        <td data-label="Registration"><span class="dms-price">৳{{ $ext->registration_price }}</span></td>
                                        <td data-label="Transfer"><span class="dms-price muted">৳{{ $ext->transfer_price }}</span></td>
                                        <td data-label="Renewal"><span class="dms-price muted">৳{{ $ext->renewal_price }}</span></td>
                                        <td>
                                            <button type="button" onclick="quickSearch('{{ $ext->extension }}')" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Buy now</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="dms-empty">No domain extensions are available right now.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="prt-row step-section bg-base-grey clearfix">
        <div class="container">
            <div class="row wow fadeInUp">
                <div class="col-lg-6">
                    <div class="step-section-title">
                        <div class="section-title-block">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>How it works</h2></div></div>
                            <div class="section-title"><h3 class="title">Your domain online in <span>three steps</span></h3></div>
                            <div class="step-desc pb-15"><p>Search for a name, configure your order and pay securely online. Your new domain is ready to connect to hosting, email and your website.</p></div>
                            <div class="step-btn">
                                <a href="#dmsSearch" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Start your search</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 pl-95 res-991-pl-15 res-1199-pl-50 res-991-mt-50 m-auto mt-0 mb-0">
                    <div class="row">
                        @foreach([
                            ['icon' => 'fas fa-search', 'title' => 'Search', 'text' => 'Type the name you want and check it live against the registry.'],
                            ['icon' => 'fas fa-sliders-h', 'title' => 'Configure', 'text' => 'Choose the registration period and add your contact details.'],
                            ['icon' => 'fas fa-rocket', 'title' => 'Pay & go live', 'text' => 'Pay securely online and your domain is activated right away.'],
                        ] as $i => $step)
                            <div class="col-lg-12 col-md-12 col-sm-12 {{ $loop->last ? '' : 'res-991-mb-10' }}">
                                <div class="step-content-box">
                                    <div class="prt-stepbox {{ $i % 2 === 0 ? 'ml-120 res-1199-ml-50 res-991-ml-0' : '' }} {{ $loop->last ? '' : 'mb-50 res-991-mb-30' }} res-991-ml-20">
                                        <div class="prt-stepbox-content">
                                            <div class="prt-left-content-box pr-20">
                                                <div class="process-num"><span class="number"></span></div>
                                                <div class="prt-step-thumbnail"><i class="{{ $step['icon'] }}"></i></div>
                                            </div>
                                            <div class="prt-step-content-box">
                                                <div class="prt-box-title"><h2>{{ $step['title'] }}</h2></div>
                                                <div class="prt-step-desc"><p>{{ $step['text'] }}</p></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Domain input validation: strip anything other than English letters, digits and hyphens
    $('#domainInput').on('input', function() {
        var inputVal = $(this).val();
        var regex = /[^a-zA-Z0-9-]/g;

        if (regex.test(inputVal)) {
            $(this).val(inputVal.replace(regex, ''));

            Swal.fire({
                icon: 'warning',
                title: 'English characters only',
                text: 'Domain names must be written in English. Non-English or special characters are not allowed.',
                confirmButtonColor: getComputedStyle(document.documentElement).getPropertyValue('--base-skin').trim() || '#fec418',
                timer: 3000
            });
        }
    });

$(document).ready(function() {
    let currentPlanId = "{{ $plan_id ?? '' }}";
    let currentBillingPeriod = "{{ request('billing_period', 'yearly') }}";
    const brandColor = getComputedStyle(document.documentElement).getPropertyValue('--base-skin').trim() || '#fec418';
    const searchBtnHtml = '<i class="fas fa-search"></i> Search';

    $('#domainInput').on('input', function() {
        if ($(this).val().includes('.')) {
            $(this).val($(this).val().replace(/\./g, ''));
            Swal.fire({ icon: 'warning', text: 'Please don\'t type the extension. Use the dropdown instead.', confirmButtonColor: brandColor });
        }
    });

    const checkUrl = "{{ route('front.domain.check') }}";
    const configUrl = "{{ route('front.domain.config') }}";
    const csrf = $('#domainForm input[name="_token"]').val();
    const allExtensions = @json($extensions->pluck('extension')->values());
    let searchSeq = 0;

    function esc(v) {
        return $('<div>').text(v == null ? '' : String(v)).html();
    }

    function orderUrl(domain) {
        let url = configUrl + '?domain=' + encodeURIComponent(domain);
        if (currentPlanId) url += '&plan_id=' + encodeURIComponent(currentPlanId);
        if (currentBillingPeriod) url += '&billing_period=' + encodeURIComponent(currentBillingPeriod);
        return url;
    }

    function check(name, ext) {
        return $.ajax({ url: checkUrl, method: 'POST', data: { _token: csrf, domain_name: name, extension: ext } });
    }

    function renderMain(r) {
        const states = {
            available: { icon: 'fas fa-check', label: 'Available' },
            taken: { icon: 'fas fa-times', label: 'Not available' },
            unknown: { icon: 'fas fa-exclamation', label: 'Could not verify' }
        };
        const state = states[r.status] || states.unknown;
        const cls = states[r.status] ? r.status : 'unknown';
        let meta = '';
        if (r.status === 'taken' && (r.registrar || r.created || r.expires)) {
            meta = '<div class="dm-meta">'
                + (r.registrar ? `<span><i class="fas fa-building"></i>Registrar: ${esc(r.registrar)}</span>` : '')
                + (r.created ? `<span><i class="fas fa-calendar-plus"></i>Registered: ${esc(r.created)}</span>` : '')
                + (r.expires ? `<span><i class="fas fa-calendar-times"></i>Expires: ${esc(r.expires)}</span>` : '')
                + '</div>';
        }
        const side = r.status === 'available'
            ? `<div class="dms-result-side"><div class="dms-result-price">৳ ${esc(r.price)}</div><small>per year</small><a href="${orderUrl(r.domain)}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Register now <i class="fas fa-arrow-right ml-5"></i></a></div>`
            : '';
        return `<div class="dms-result is-${cls}"><div class="dms-result-icon"><i class="${state.icon}"></i></div><div class="dms-result-body"><span class="dms-status">${state.label}</span><h4>${esc(r.domain)}</h4><p>${esc(r.message)}</p>${meta}</div>${side}</div>`;
    }

    function renderRow(domain, r) {
        if (!r) {
            return `<div class="dm-row" data-domain="${esc(domain)}"><span class="dm-row-name">${esc(domain)}</span><span class="dm-row-side"><i class="fas fa-spinner fa-spin text-muted"></i></span></div>`;
        }
        let side;
        if (r.status === 'available') {
            side = `<span class="dm-row-price">৳ ${esc(r.price)}</span><a href="${orderUrl(r.domain)}" class="dm-add">Add <i class="fas fa-cart-plus"></i></a>`;
        } else if (r.status === 'taken') {
            side = '<span class="dm-tag taken">Taken</span>';
        } else {
            side = '<span class="dm-tag retry">Try again</span>';
        }
        return `<div class="dm-row ${r.status === 'taken' ? 'is-taken' : ''}" data-domain="${esc(domain)}"><span class="dm-row-name">${esc(domain)}</span><span class="dm-row-side">${side}</span></div>`;
    }

    $('#domainForm').on('submit', function(e) {
        e.preventDefault();
        const name = $.trim($('#domainInput').val()).toLowerCase();
        const ext = $('#extSelect').val();
        if (!name) return;

        const seq = ++searchSeq;
        const btn = $('#searchBtn');
        btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
        $('#resultArea').html(`<div class="dms-result"><div class="dms-result-icon"><i class="fas fa-spinner fa-spin"></i></div><div class="dms-result-body"><span class="dms-status">Checking WHOIS</span><h4>${esc(name + ext)}</h4><p>Looking up the official registry record&hellip;</p></div></div>`).show();

        check(name, ext).done(function(r) {
            if (seq === searchSeq) $('#resultArea').html(renderMain(r));
        }).fail(function(xhr) {
            if (seq !== searchSeq) return;
            const msg = xhr.responseJSON && (xhr.responseJSON.message || '') || 'Something went wrong on the server. Please try again.';
            $('#resultArea').hide();
            Swal.fire({ icon: 'error', text: msg, confirmButtonColor: brandColor });
        }).always(function() {
            if (seq === searchSeq) btn.html(searchBtnHtml).prop('disabled', false);
        });

        const others = allExtensions.filter(x => x !== ext);
        if (!others.length) { $('#suggestArea').hide(); return; }
        $('#suggestName').text(name);
        $('#suggestList').html(others.map(x => renderRow(name + x, null)).join(''));
        $('#suggestArea').show();
        others.forEach(function(x) {
            check(name, x).always(function(r) {
                if (seq !== searchSeq) return;
                const res = (r && r.status) ? r : { status: 'unknown' };
                $('#suggestList .dm-row').filter(function() { return $(this).attr('data-domain') === name + x; })
                    .replaceWith(renderRow(name + x, res));
            });
        });
    });
    const preset = (new URLSearchParams(window.location.search).get('domain') || '').toLowerCase().trim();
    if (preset) {
        const dot = preset.indexOf('.');
        const presetExt = dot > 0 ? preset.slice(dot) : '';
        $('#domainInput').val((dot > 0 ? preset.slice(0, dot) : preset).replace(/[^a-z0-9-]/g, ''));
        if (allExtensions.includes(presetExt)) $('#extSelect').val(presetExt);
        $('#domainForm').trigger('submit');
    }

    // "Buy now" buttons in the price table and popular extension chips
    window.quickSearch = function(ext) {
        let domain = $('#domainInput').val();
        if(!domain) {
            Swal.fire({ text: 'Please type a domain name in the search box first.', icon: 'info', confirmButtonColor: brandColor });
            $('#domainInput').focus();
            return;
        }
        $('#extSelect').val(ext);
        $('#domainForm').submit();
        document.getElementById('dmsSearch').scrollIntoView({ behavior: 'smooth' });
    }
});
</script>
@endpush
