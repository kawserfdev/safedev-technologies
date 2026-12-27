@extends('layouts.front')

@php
    $metaDesc = 'Meet the experienced software engineers and product team behind SafeDev Technologies in Dhaka, Bangladesh.';

    $iq ??= app(\App\Services\InqordHomeContent::class);
    $ia ??= fn ($p) => url('assets/inqord/' . $p);
    $home = $iq->all();
    $about = $home['about'];
    $testimonials = $home['testimonials'];
@endphp

@section('meta')
    <title>{{ __('Our Team') }} - {{ $gs->title ?: 'SafeDev Technologies' }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="our team, software engineers, SafeDev Technologies, Dhaka Bangladesh">
    <meta name="author" content="{{ $gs->title ?: 'SafeDev Technologies' }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:title" content="{{ __('Our Team') }} - {{ $gs->title ?: 'SafeDev Technologies' }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:image" content="{{ url('assets/inqord/uploads/safedev-logo.png') }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ __('Our Team') }} - {{ $gs->title ?: 'SafeDev Technologies' }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ url('assets/inqord/uploads/safedev-logo.png') }}">
@endsection

@push('styles')
<style>
    .cdt-page .featured-imagebox-team.style1 { display: block; width: 100%; margin-bottom: 40px; }
    .cdt-page .featured-imagebox-team.style1 .featured-thumbnail { aspect-ratio: 4 / 4.6; background: var(--base-grey); }
    .cdt-page .featured-imagebox-team.style1 .featured-thumbnail img { width: 100%; height: 100%; object-fit: cover; object-position: top center; }
    .cdt-page .featured-imagebox-team.style1:hover .featured-thumbnail img { transform: scale(1.05); }
    .cdt-page .featured-imagebox-team.style1 .featured-content { margin: -50px 20px 0; z-index: 2; }
    .cdt-page .featured-imagebox-team.style1 .featured-content-box-inner { gap: 12px; }
    .cdt-page .featured-imagebox-team.style1 .featured-title h3 { color: var(--base-dark); font-size: 19px; line-height: 26px; }
    .cdt-page .featured-imagebox-team.style1 .featured-position p { font-size: 14px; line-height: 22px; }

    .cdt-page .cdt-share { position: relative; flex: 0 0 auto; }
    .cdt-page .cdt-share-btn {
        width: 46px; height: 46px; border: 0; border-radius: 50%; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        background: var(--base-skin); color: var(--base-dark); font-size: 16px; transition: background-color .3s ease, color .3s ease;
    }
    .cdt-page .cdt-share:hover .cdt-share-btn,
    .cdt-page .cdt-share:focus-within .cdt-share-btn { background: var(--base-dark); color: var(--base-skin); }
    .cdt-page .cdt-social {
        position: absolute; left: 50%; bottom: calc(100% + 10px); transform: translate(-50%, 10px);
        display: flex; flex-direction: column; gap: 8px; list-style: none; margin: 0; padding: 0 !important;
        opacity: 0; visibility: hidden; transition: all .35s ease;
    }
    .cdt-page .cdt-share:hover .cdt-social,
    .cdt-page .cdt-share:focus-within .cdt-social { opacity: 1; visibility: visible; transform: translate(-50%, 0); }
    .cdt-page .cdt-social a {
        width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        background: var(--base-white); color: var(--base-dark); font-size: 14px;
        box-shadow: 0 8px 20px rgba(30, 30, 30, .15); transition: all .3s ease;
    }
    .cdt-page .cdt-social a:hover { background: var(--base-skin); color: var(--base-dark); }
    .cdt-page .cdt-empty { padding: 50px 30px; border-radius: 15px; background: var(--base-grey); text-align: center; }

    .cdt-page .cdt-about-img img { width: 100%; object-fit: cover; }
    .cdt-page .about-featured-icon-box-inner h4 { font-size: 18px; margin-bottom: 4px; }
    @media (hover: none) {
        .cdt-page .cdt-social { position: static; flex-direction: row; transform: none; opacity: 1; visibility: visible; }
        .cdt-page .cdt-share-btn { display: none; }
        .cdt-page .featured-imagebox-team.style1 .featured-content-box-inner { flex-direction: column; align-items: flex-start; }
    }
    @media (max-width: 575px) {
        .cdt-page .featured-imagebox-team.style1 .featured-content { margin: -45px 15px 0; }
    }
</style>
@endpush

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Meet our [team]',
        'subtitle' => 'Experienced designers, developers and marketing specialists committed to making your project a success.',
        'crumb' => 'Team',
    ])

    <div class="cdt-page">
        <section class="prt-row team-section clearfix">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-12">
                        <div class="section-title-block text-center pb-30 res-991-pb-15">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Our people</h2></div></div>
                            <div class="section-title"><h3 class="title">The experts behind <span>your success</span></h3></div>
                            <div class="section-desc"><p class="m-0">A passionate team that combines creativity, technology and strategy to deliver real results.</p></div>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center pt-15">
                    @forelse($teams as $team)
                        <div class="col-xl-3 col-lg-4 col-sm-6 wow fadeInUp">
                            <div class="featured-imagebox-team style1">
                                <div class="featured-thumbnail">
                                    <img src="{{ asset_image('assets/images/team/'.$team->photo) }}" alt="{{ $team->name }}" loading="lazy">
                                </div>
                                <div class="featured-content">
                                    <div class="featured-content-box-inner">
                                        <div>
                                            <div class="featured-title"><h3>{{ $team->name }}</h3></div>
                                            <div class="featured-position"><p>{{ $team->designation }}</p></div>
                                        </div>
                                        @if($team->facebook || $team->twitter || $team->linkedin)
                                            <div class="cdt-share">
                                                <button type="button" class="cdt-share-btn" aria-label="Social profiles of {{ $team->name }}"><i class="fa-solid fa-share-nodes"></i></button>
                                                <ul class="cdt-social">
                                                    @if($team->facebook)
                                                        <li><a href="{{ $team->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                                                    @endif
                                                    @if($team->twitter)
                                                        <li><a href="{{ $team->twitter }}" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a></li>
                                                    @endif
                                                    @if($team->linkedin)
                                                        <li><a href="{{ $team->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="cdt-empty"><p class="m-0">No team members have been added yet.</p></div>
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
                            <div class="featured-icon"><i class="ti-palette"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Creative designers</h2></div>
                                <div class="featured-dec"><p>Modern, conversion-focused designs that make your brand stand out.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 res-991-mb-15 res-767-mt-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="fa-solid fa-code"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Skilled developers</h2></div>
                                <div class="featured-dec"><p>Robust websites and software built with clean, scalable code.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 res-991-mt-15 res-991-mb-30">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="ti-stats-up"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Marketing experts</h2></div>
                                <div class="featured-dec"><p>Data-driven campaigns that bring the right customers to you.</p></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row wow fadeInUp pt-30 res-991-pt-0">
                    <div class="col-xl-5 col-lg-5 m-auto mt-0 mb-0 pr-22 res-1199-pr-15">
                        <div class="prt-single-image-wrapper cdt-about-img">
                            <img class="img-fluid border-rad_30" src="{{ $ia('images/single-img-9.jpg') }}" alt="Our team collaborating" width="526" height="550" loading="lazy">
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-7 m-auto mt-0 mb-0 res-991-mt-40 pl-30 res-1199-pl-15">
                        <div class="about-content-wrap">
                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>How we work</h2></div></div>
                                <div class="section-title"><h3 class="title">A team that treats your project <span>like its own</span></h3></div>
                                <div class="section-desc"><p class="m-0">Every project gets a dedicated team that listens first, communicates clearly and stays focused on the results that matter to your business.</p></div>
                            </div>
                            <div class="about-featured-section pt-50 res-991-pt-30">
                                <div class="row">
                                    <div class="col-xl-5 col-lg-6 col-md-5">
                                        <div class="about-featured-icon-box">
                                            <div class="about-featured-icon-box-inner d-flex">
                                                <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                                                <div class="about-featured-content"><div class="about-featured-title">
                                                    <h4>Clear communication</h4>
                                                    <p>Regular updates at every stage.</p>
                                                </div></div>
                                            </div>
                                            <div class="about-featured-icon-box-inner pt-20 d-flex">
                                                <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                                                <div class="about-featured-content"><div class="about-featured-title">
                                                    <h4>Quality first</h4>
                                                    <p class="m-0">Tested, polished and ready to perform.</p>
                                                </div></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-7 col-lg-6 col-md-7 position-relative res-767-pt-30">
                                        @if (trim($about['call_phone'] ?? '') !== '')
                                        <div class="prt-featured-icon-box">
                                            <div class="prt-featured-icon-box-inner">
                                                <div class="prt-iconbox-wrapper">
                                                    <div class="prt-subheading"><h3>Talk to our team today</h3></div>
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

        @if (($testimonials['enabled'] ?? '0') === '1' && !empty($testimonials['items']))
        <section class="prt-row testimonial-section clearfix">
            <div class="container wow fadeInUp">
                <div class="row align-items-end">
                    <div class="col-lg-7">
                        <div class="testimonial-section-title">
                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>{{ $testimonials['subtitle'] }}</h2></div></div>
                                <div class="section-title"><h3 class="title">{!! $iq->hl($testimonials['title']) !!}</h3></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="prt-section-desc pb-10"><p class="text-base-dark">{!! nl2br(e($testimonials['text']), false) !!}</p></div>
                    </div>
                </div>
                <div class="row pt-35 res-991-pt-0 align-items-center">
                    <div class="col-lg-2">
                        <div class="logo-icon"><img width="88" height="18" class="img-fluid" src="{{ $iq->img($testimonials['review_logo']) }}" alt="Reviews"></div>
                        <div class="rating-img mt-5"><img width="78" height="13" class="img-fluid" src="{{ $iq->img($testimonials['rating_image']) }}" alt="Rating"></div>
                        <div class="title-text"><h2>{{ $testimonials['score'] }}</h2></div>
                    </div>
                    <div class="col-lg-10">
                        <div class="row slick_slider"
                            data-slick='{"slidesToShow": 2, "slidesToScroll": 1, "arrows":true, "autoplay":false, "infinite":true, "responsive": [{"breakpoint":992,"settings":{"slidesToShow": 2}}, {"breakpoint":575,"settings":{"slidesToShow": 1}}]}'>
                            @foreach ($testimonials['items'] as $item)
                            <div class="testimonials">
                                <div class="testimonials-inner-item">
                                    <div class="testimonial-content">
                                        <blockquote>{{ $item['quote'] ?? '' }}</blockquote>
                                        <div class="testimonial-avatar">
                                            <div class="testimonial-img pr-15"><img width="150" height="150" class="img-fluid" src="{{ $iq->img($item['photo'] ?? '') }}" alt="{{ $item['name'] ?? '' }}"></div>
                                            <div class="testimonial-caption">
                                                <h3>{{ $item['name'] ?? '' }}</h3>
                                                <label>{{ $item['role'] ?? '' }}</label>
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
