@extends('layouts.front')

@php
    $hero = \DB::table('about_section_contents')->where('id', 1)->first();
    $services = App\Models\Service::orderBy('id', 'asc')->get();
    $metaDesc = 'What SafeDev Technologies builds: custom software development, web applications, mobile apps, AI & automation solutions, SaaS products, and API & cloud solutions.';

    $iq ??= app(\App\Services\InqordHomeContent::class);
    $ia ??= fn ($p) => url('assets/inqord/' . $p);
    $home = $iq->all();
    $about = $home['about'];
    $process = $home['process'];
@endphp

@section('meta')
    <title>Our Services - {{ $gs->title ?: 'SafeDev Technologies' }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="custom software development, web application development, mobile app development, AI automation solutions, SaaS development, API integration, cloud solutions, SafeDev Technologies">
    <meta name="author" content="SafeDev Technologies">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="What We Build - SafeDev Technologies" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:image" content="{{ url('assets/inqord/uploads/safedev-logo.png') }}" />
    <meta property="og:image:width" content="512" />
    <meta property="og:image:height" content="512" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="SafeDev Technologies" />
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="What We Build - SafeDev Technologies">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ url('assets/inqord/uploads/safedev-logo.png') }}">
@endsection

@push('styles')
<style>
    .cds-page .service-icon-box { height: calc(100% - 30px); }
    .cds-page .service-icon-box .service-iconbox-inner {
        height: 100%; border: 1px solid transparent;
        transition: background-color .4s ease, box-shadow .4s ease, border-color .4s ease, transform .4s ease;
    }
    .cds-page .service-icon-box:hover .service-iconbox-inner {
        background-color: var(--base-white); border-color: #e6e0d4;
        box-shadow: 0 18px 40px rgba(30, 30, 30, .08); transform: translateY(-4px);
    }
    .cds-page .cds-icon {
        width: 70px; height: 70px; min-width: 70px; border-radius: 15px;
        display: flex; align-items: center; justify-content: center;
        background: var(--base-skin); color: var(--base-dark); font-size: 28px;
        transition: background-color .4s ease, color .4s ease;
    }
    .cds-page .service-icon-box:hover .cds-icon { background: var(--base-dark); color: var(--base-skin); }
    .cds-page .service-content-box .service-des p { -webkit-line-clamp: 4; }
    .cds-page .prt-bottom-buttonbox { margin-top: 18px; }
    .cds-page .cds-empty {
        padding: 50px 30px; border-radius: 15px; background: var(--base-grey); text-align: center;
    }
    .cds-page .cds-empty i { font-size: 40px; color: var(--base-skin-ink, #946600); }
    .cds-page .cds-about-img { position: relative; }
    .cds-page .cds-about-img img { width: 100%; object-fit: cover; }
    .cds-page .cds-about-badge {
        position: absolute; left: 30px; bottom: 30px; display: flex; align-items: center; gap: 14px;
        padding: 18px 22px; border-radius: 15px; background: var(--base-white);
        box-shadow: 0 18px 40px rgba(30, 30, 30, .14); max-width: calc(100% - 60px);
    }
    .cds-page .cds-about-badge i {
        width: 52px; height: 52px; min-width: 52px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        background: var(--base-skin); color: var(--base-dark); font-size: 22px;
    }
    .cds-page .cds-about-badge h4 { margin: 0; font-size: 18px; line-height: 24px; color: var(--base-dark); }
    .cds-page .cds-about-badge p { margin: 0; font-size: 14px; line-height: 20px; }
    .cds-page .about-featured-icon-box-inner h4 { font-size: 18px; margin-bottom: 4px; }
    @media (max-width: 767px) {
        .cds-page .service-icon-box .service-iconbox-inner { padding: 28px; }
        .cds-page .cds-about-badge { left: 15px; bottom: 15px; max-width: calc(100% - 30px); padding: 14px 16px; }
    }
    @media (max-width: 480px) {
        .cds-page .service-icon-box .service-iconbox-inner { flex-direction: column; gap: 18px; }
        .cds-page .service-content-box { padding-left: 0 !important; }
    }
</style>
@endpush

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'What we [build]',
        'subtitle' => 'Reliable software, web applications, mobile apps, AI automation, and cloud systems tailored to how your business actually operates.',
        'crumb' => 'Services',
    ])

    <div class="cds-page">
        <section class="prt-row service-section position-relative clearfix" id="our-services">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-12 m-auto">
                        <div class="service-section-title pb-20">
                            <div class="section-title-block text-center">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>What we build</h2></div></div>
                                <div class="section-title"><h3 class="title">Focus on growth. <span>Leave technology to us.</span></h3></div>
                                <div class="section-desc"><p class="m-0">Reliable engineering built for startup founders, CEOs, CTOs, and business owners—from first working MVP to ongoing iteration and maintenance.</p></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row pb-20 res-991-pb-30 res-575-p-0">
                    @forelse ($services as $service)
                        <div class="col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                            <div class="service-icon-box mb-30">
                                <div class="service-iconbox-inner">
                                    <div class="service-imagebox"><div class="cds-icon"><i class="{{ $service->icon }}"></i></div></div>
                                    <div class="service-content-box pl-30 res-991-pl-20">
                                        <div class="service-title"><h3><a href="{{ url('/freeconsultant') }}">{{ $service->title }}</a></h3></div>
                                        <div class="service-des"><p>{{ $service->description }}</p></div>
                                        <div class="prt-bottom-buttonbox"><a href="{{ url('/freeconsultant') }}" target="_self">Get a free quote</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="cds-empty">
                                <i class="flaticon-award"></i>
                                <p class="mt-15 mb-0">No services have been added yet.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                <div class="row wow fadeInUp">
                    <div class="col-lg-12">
                        <div class="prt-service-widget-title">
                            <h3 class="m-0">Not sure what you need? <a href="{{ url('/freeconsultant') }}">Book a free consultation</a> and we will recommend the right solution.</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="prt-row about-section clearfix bg-base-grey">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-4 col-md-6 res-991-mb-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="flaticon-award"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Clear scope first</h2></div>
                                <div class="featured-dec"><p>Clear scope before we start and honest timelines explained in plain language.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 res-991-mb-15 res-767-mt-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="ti-rocket"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Updates you don’t chase</h2></div>
                                <div class="featured-dec"><p>Regular progress updates and technology choices made for your business case.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 res-991-mt-15 res-991-mb-30">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="ti-headphone-alt"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Support after launch</h2></div>
                                <div class="featured-dec"><p>Ongoing maintenance, improvement, and technical support as you grow.</p></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row wow fadeInUp pt-30 res-991-pt-0">
                    <div class="col-xl-5 col-lg-5 m-auto mt-0 mb-0 pr-22 res-1199-pr-15">
                        <div class="prt-single-image-wrapper cds-about-img">
                            <img class="img-fluid border-rad_30" src="{{ $iq->img($about['image'] ?? '') }}" alt="Our team at work" width="526" height="550" loading="lazy">
                            <div class="cds-about-badge">
                                <i class="flaticon-check-box"></i>
                                <div>
                                    <h4>Results that matter</h4>
                                    <p>Built for growth, measured by impact.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-7 m-auto mt-0 mb-0 res-991-mt-40 pl-30 res-1199-pl-15">
                        <div class="about-content-wrap">
                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>How we work</h2></div></div>
                                <div class="section-title"><h3 class="title">Reliable engineering, <span>zero bloat</span></h3></div>
                                <div class="section-desc"><p class="m-0">We help startups and businesses build custom software, web apps, mobile products, and automation—and we tell you when a simpler solution is the better one.</p></div>
                            </div>
                            <div class="about-featured-section pt-50 res-991-pt-30">
                                <div class="row">
                                    <div class="col-xl-5 col-lg-6 col-md-5">
                                        <div class="about-featured-icon-box">
                                            <div class="about-featured-icon-box-inner d-flex">
                                                <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                                                <div class="about-featured-content"><div class="about-featured-title">
                                                    <h4>Built for your business case</h4>
                                                    <p>Practical architecture chosen for reliability, not novelty.</p>
                                                </div></div>
                                            </div>
                                            <div class="about-featured-icon-box-inner pt-20 d-flex">
                                                <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                                                <div class="about-featured-content"><div class="about-featured-title">
                                                    <h4>Startup MVP to scale</h4>
                                                    <p class="m-0">Ship your first version fast and iterate with confidence.</p>
                                                </div></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-7 col-lg-6 col-md-7 position-relative res-767-pt-30">
                                        @if (trim($about['call_phone'] ?? '') !== '')
                                        <div class="prt-featured-icon-box">
                                            <div class="prt-featured-icon-box-inner">
                                                <div class="prt-iconbox-wrapper">
                                                    <div class="prt-subheading"><h3>Have a project in mind?</h3></div>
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
                                        <div class="about-img-overly"><img src="{{ $ia('images/single-img-4.png') }}" alt=""></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if (($process['enabled'] ?? '0') === '1' && !empty($process['steps']))
        <section class="prt-row step-section clearfix">
            <div class="prt-step-overly"></div>
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-6">
                        <div class="step-section-title">
                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>{{ $process['subtitle'] }}</h2></div></div>
                                <div class="section-title"><h3 class="title">{!! $iq->hl($process['title']) !!}</h3></div>
                                <div class="step-desc pb-15"><p>{!! nl2br(e($process['text']), false) !!}</p></div>
                                <div class="step-btn">
                                    <a href="{{ url('/freeconsultant') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Start your project</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 pl-95 res-991-pl-15 res-1199-pl-50 res-991-mt-50 m-auto mt-0 mb-0">
                        <div class="row">
                            @foreach ($process['steps'] as $i => $step)
                            <div class="col-lg-12 col-md-6 col-sm-12 {{ $loop->last ? '' : 'res-991-mb-10' }}">
                                <div class="step-content-box">
                                    <div class="prt-stepbox {{ $i % 2 === 0 ? 'ml-120 res-1199-ml-50 res-991-ml-0' : '' }} {{ $loop->last ? '' : 'mb-50 res-991-mb-30' }} res-991-ml-20">
                                        <div class="prt-stepbox-content">
                                            <div class="prt-left-content-box pr-20">
                                                <div class="process-num"><span class="number"></span></div>
                                                <div class="prt-step-thumbnail"><img class="img-fluid" src="{{ $iq->img($step['image'] ?? '') }}" alt="{{ $step['title'] ?? '' }}"></div>
                                            </div>
                                            <div class="prt-step-content-box">
                                                <div class="prt-box-title"><h2>{{ $step['title'] ?? '' }}</h2></div>
                                                <div class="prt-step-desc"><p>{!! nl2br(e($step['text'] ?? ''), false) !!}</p></div>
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
        @endif


    </div>
@endsection
