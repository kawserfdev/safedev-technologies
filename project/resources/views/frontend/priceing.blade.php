@extends('layouts.front')

@php
    $metaDesc = 'Choose the right package for your business. We deliver premium services at affordable prices.';

    $iq ??= app(\App\Services\InqordHomeContent::class);
    $ia ??= fn ($p) => url('assets/inqord/' . $p);
    $about = $iq->all()['about'];
@endphp

@section('meta')
    <title>{{ __('Price Plan') }} - {{ $gs->title ?: 'SafeDev Technologies' }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="pricing, software development packages, web application pricing, SaaS MVP packages, SafeDev Technologies, Dhaka Bangladesh">
    <meta name="author" content="{{ $gs->title ?: 'SafeDev Technologies' }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:title" content="{{ __('Price Plan') }} - {{ $gs->title ?: 'SafeDev Technologies' }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:image" content="{{ url('assets/inqord/uploads/safedev-logo.png') }}" />
    <meta property="og:image:width" content="512" />
    <meta property="og:image:height" content="512" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $gs->title ?: 'SafeDev Technologies' }}" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ __('Price Plan') }} - {{ $gs->title ?: 'SafeDev Technologies' }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ url('assets/inqord/uploads/safedev-logo.png') }}">
@endsection

@push('styles')
<style>
    .cdp-page .prt-pricing-tabel-col { padding: 0; margin-bottom: 30px; height: calc(100% - 30px); }
    .cdp-page .prt-pricing-plan { height: 100%; display: flex; flex-direction: column; padding: 40px 40px 45px; }
    .cdp-page .prt-pricing-plan:before { height: 215px; }
    .cdp-page .prt-p_table-head { min-height: 175px; display: flex; flex-direction: column; justify-content: center; }
    .cdp-page .prt-pricing-plan .prt-p_table-head .prt-p_table-title h5 {
        color: var(--base-white); font-size: 18px; font-weight: 600; letter-spacing: .02em; margin-bottom: 6px;
    }
    .cdp-page .prt-pricing-plan .prt-ptablebox-price div { display: flex; align-items: flex-start; justify-content: center; gap: 4px; }
    .cdp-page .prt-pricing-plan .prt-ptablebox-cur-symbol { font-size: 24px; line-height: 34px; }
    .cdp-page .prt-pricing-plan .prt-p_table-head .pac_frequency { color: rgba(255, 255, 255, .7); font-size: 14px; }
    .cdp-page .prt-p_table-body { padding-top: 35px; flex: 1; }
    .cdp-page .prt-p_table-body ul.prt-p_table-features { padding: 0 !important; margin: 0; }
    .cdp-page .prt-p_table-body ul.prt-p_table-features li i {
        position: absolute; left: 0; top: 6px; font-size: 14px; color: var(--base-skin); transition: color .4s ease;
    }
    .cdp-page .prt-pricing-tabel-col:hover .prt-p_table-features li i { color: var(--base-white); }
    .cdp-page .prt-p_table-footer { padding-top: 30px; }
    .cdp-page .prt-p_table-footer .prt-btn { width: 100%; text-align: center; justify-content: center; }
    .cdp-page .cdp-ribbon {
        position: absolute; top: 16px; right: 16px; z-index: 2; padding: 4px 12px; border-radius: 50px;
        background: var(--base-skin); color: var(--base-dark); font-size: 12px; font-weight: 700; line-height: 20px;
    }
    .cdp-page .cdp-featured .prt-pricing-plan:before { background-color: var(--base-skin); }
    .cdp-page .cdp-featured .cdp-ribbon { background: var(--base-dark); color: var(--base-skin); }
    .cdp-page .cdp-featured .prt-p_table-head .prt-p_table-title h5,
    .cdp-page .cdp-featured .prt-ptablebox-cur-symbol,
    .cdp-page .cdp-featured .prt-ptablebox-price-value,
    .cdp-page .cdp-featured .pac_frequency { color: var(--base-dark) !important; }
    .cdp-page .cdp-featured .prt-pricing-plan { box-shadow: 0 24px 50px rgba(30, 30, 30, .12); }
    .cdp-page .cdp-empty { padding: 50px 30px; border-radius: 15px; background: var(--base-grey); text-align: center; }
    .cdp-page .about-featured-icon-box-inner h4 { font-size: 18px; margin-bottom: 4px; }
    .cdp-page .cdp-call-wrap .prt-featured-icon-box-inner { margin-bottom: 30px; }
    @media (min-width: 992px) { .cdp-page .cdp-featured { transform: translateY(-12px); } }
    @media (max-width: 767px) {
        .cdp-page .prt-pricing-plan { padding: 34px 26px 36px; }
        .cdp-page .prt-pricing-plan:before { margin: 0 20px; }
    }
</style>
@endpush

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Our [pricing] plans',
        'subtitle' => 'Choose the right package for your business. Premium quality at a price that makes sense.',
        'crumb' => 'Pricing',
    ])

    <div class="cdp-page">
        <section class="prt-row pricing-section clearfix">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-12">
                        <div class="section-title-block text-center pb-30 res-991-pb-15">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Plans &amp; pricing</h2></div></div>
                            <div class="section-title"><h3 class="title">Simple, transparent <span>pricing</span></h3></div>
                            <div class="section-desc"><p class="m-0">No hidden fees. Pick the plan that fits your goals today and upgrade whenever you are ready.</p></div>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center align-items-stretch pt-15">
                    @forelse($pricings as $pricing)
                        <div class="col-lg-4 col-md-6 wow fadeInUp">
                            <div class="prt-pricing-tabel-col {{ $pricing->is_featured == 1 ? 'cdp-featured' : '' }}">
                                <div class="prt-pricing-plan">
                                    @if($pricing->is_featured == 1)
                                        <span class="cdp-ribbon">Best value</span>
                                    @endif
                                    <div class="prt-p_table-head">
                                        <div class="prt-p_table-title"><h5>{{ $pricing->title }}</h5></div>
                                        <div class="prt-ptablebox-price">
                                            <div><span class="prt-ptablebox-cur-symbol">{{ $pricing->currency }}</span><span class="prt-ptablebox-price-value">{{ $pricing->price }}</span></div>
                                        </div>
                                        <div class="pac_frequency">{{ $pricing->duration }}</div>
                                    </div>

                                    @php
                                        $feature_list = explode(',', $pricing->features);
                                    @endphp
                                    <div class="prt-p_table-body">
                                        <ul class="prt-p_table-features">
                                            @foreach($feature_list as $feature)
                                                @if(!empty(trim($feature)))
                                                    <li><i class="fa-solid fa-check"></i>{{ trim($feature) }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>

                                    <div class="prt-p_table-footer">
                                        <a href="{{ $pricing->order_link ?? route('login') }}" target="_blank"
                                           class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill {{ $pricing->is_featured == 1 ? 'prt-btn-color-darkcolor' : 'prt-btn-color-skincolor' }}">
                                            {{ $pricing->is_featured == 1 ? 'Buy now' : 'Order now' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="cdp-empty"><p class="m-0">No pricing plans are available at the moment.</p></div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="prt-row about-section clearfix bg-base-grey">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-4 col-md-6 res-991-mb-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="ti-shield"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>No hidden costs</h2></div>
                                <div class="featured-dec"><p>The price you see is the price you pay, with everything clearly listed.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 res-991-mb-15 res-767-mt-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="ti-time"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>On-time delivery</h2></div>
                                <div class="featured-dec"><p>Clear milestones and regular progress updates throughout your project.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 res-991-mt-15 res-991-mb-30">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="ti-headphone-alt"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Dedicated support</h2></div>
                                <div class="featured-dec"><p>A friendly team ready to help you long after your launch.</p></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row wow fadeInUp pt-50 res-991-pt-20">
                    <div class="col-lg-7">
                        <div class="section-title-block">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Every plan includes</h2></div></div>
                            <div class="section-title"><h3 class="title">Everything you need to <span>launch with confidence</span></h3></div>
                            <div class="section-desc"><p class="m-0">Whichever package you choose, you get the same professional standards, modern technology and care that our clients rely on.</p></div>
                        </div>
                        <div class="about-featured-section pt-40 res-991-pt-30">
                            <div class="row">
                                @foreach ([
                                    ['Mobile-first design', 'Looks perfect on phones, tablets and desktops.'],
                                    ['SEO-ready build', 'Clean code that search engines love.'],
                                    ['Secure & fast', 'Optimised for speed and protected by SSL.'],
                                    ['Easy to manage', 'Update your content without technical skills.'],
                                ] as $i => $point)
                                    <div class="col-md-6">
                                        <div class="about-featured-icon-box-inner d-flex {{ $i > 1 ? 'pt-20' : '' }} {{ $i === 1 ? 'res-767-pt-20' : '' }}">
                                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                                            <div class="about-featured-content"><div class="about-featured-title">
                                                <h4>{{ $point[0] }}</h4>
                                                <p class="m-0">{{ $point[1] }}</p>
                                            </div></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 position-relative res-991-mt-40 cdp-call-wrap">
                        @if (trim($about['call_phone'] ?? '') !== '')
                        <div class="prt-featured-icon-box">
                            <div class="prt-featured-icon-box-inner">
                                <div class="prt-iconbox-wrapper">
                                    <div class="prt-subheading"><h3>Questions about a plan? Talk to us</h3></div>
                                    <div class="prt-iconbox-inner d-flex pr-20 res-480-p-0">
                                        <div class="prt-iconbox-icon pr-20 res-480-p-0">
                                            <div class="prt-box-icon"><i class="flaticon-phone"></i></div>
                                        </div>
                                        <div class="prt-iconbox-heading">
                                            <div class="prt-contact-info"><a href="tel:{{ preg_replace('/[^\d+]/', '', $about['call_phone']) }}">{{ $about['call_phone'] }}</a></div>
                                            <div class="prt-content-wrapper"><p class="m-0">{{ $about['call_note'] ?? '' }}</p></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        <img class="img-fluid border-rad_30 w-100" src="{{ $ia('images/single-img-9.jpg') }}" alt="Pricing support" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection
