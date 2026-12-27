@extends('layouts.front')

@php
    $metaDesc = 'Start a conversation with SafeDev Technologies — clear scope, honest timelines, and technical guidance for custom software, web apps, mobile apps, AI automation and SaaS.';
@endphp

@section('meta')
    <title>Free Consultation - {{ $gs->title ?: 'SafeDev Technologies' }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="free consultation, software architecture consultation, MVP consultation, SafeDev Technologies, Dhaka Bangladesh">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="Free Consultation - {{ $gs->title }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
@endsection

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Book a free [consultation]',
        'subtitle' => 'Tell us where technology is holding your business back. Focus on growth. Leave technology to us.',
        'crumb' => 'Free Consultation',
    ])

    <div class="fc-page">
        <section class="prt-row about-section bg-base-grey clearfix">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-4 col-md-6 res-991-mb-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="flaticon-optimization"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Faster growth</h2></div>
                                <div class="featured-dec"><p>Increase your sales by using the right technology for your business.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 res-991-mb-15 res-767-mt-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="flaticon-targeting"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Marketing strategy</h2></div>
                                <div class="featured-dec"><p>A clear plan to reach and convert your target customers.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 res-991-mt-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="flaticon-24-7"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>24/7 support</h2></div>
                                <div class="featured-dec"><p>We are always by your side for any technical need.</p></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row pt-50 res-991-pt-30 wow fadeInUp">
                    <div class="col-lg-5">
                        <div class="section-title-block">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Why talk to us</h2></div></div>
                            <div class="section-title"><h3 class="title">How can we <span>help you?</span></h3></div>
                            <div class="section-desc"><p class="m-0">Our experts analyse where your business stands today and recommend the right digital solution for it.</p></div>
                        </div>
                        <div class="about-featured-icon-box pt-40 res-991-pt-30">
                            @foreach([
                                ['100% free, no obligation', 'Honest advice with no pressure to buy anything.'],
                                ['Tailored recommendations', 'A plan that fits your goals, timeline and budget.'],
                                ['Clear next steps', 'Walk away knowing exactly what to do next.'],
                            ] as $i => $point)
                                <div class="about-featured-icon-box-inner {{ $i ? 'pt-20' : '' }} d-flex">
                                    <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                                    <div class="about-featured-content">
                                        <div class="about-featured-title">
                                            <h4>{{ $point[0] }}</h4>
                                            <p class="{{ $loop->last ? 'm-0' : '' }}">{{ $point[1] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if(!empty($gs->phone))
                            <div class="position-relative pt-40 res-991-pt-30 res-991-mb-40">
                                <div class="prt-featured-icon-box">
                                    <div class="prt-featured-icon-box-inner">
                                        <div class="prt-iconbox-wrapper">
                                            <div class="prt-subheading"><h3>Prefer to call?</h3></div>
                                            <div class="prt-iconbox-inner d-flex pr-20 res-480-p-0">
                                                <div class="prt-iconbox-icon pr-20 res-480-p-0">
                                                    <div class="prt-box-icon"><i class="flaticon-phone"></i></div>
                                                </div>
                                                <div class="prt-iconbox-heading">
                                                    <div class="prt-contact-info"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $gs->phone) }}">{{ $gs->phone }}</a></div>
                                                    <div class="prt-content-wrapper"><p class="m-0">Speak with a consultant today.</p></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-7 pl-30 res-991-pl-15">
                        <div class="fc-form-card">
                            <span class="fc-badge"><i class="fas fa-gift"></i> 100% free, no obligation</span>
                            <h3>Request your consultation</h3>
                            <p class="fc-form-intro">Share a few details and we will call you back to schedule a session.</p>

                            @if(Session::has('success'))
                                <div class="fc-alert fc-alert-success">
                                    <i class="fas fa-check-circle"></i> Thank you! Your request has been received. We will contact you shortly.
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="fc-alert fc-alert-danger">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('frontend.consultancy.store') }}" method="POST">
                                @csrf
                                <div class="fc-field">
                                    <label for="fc-name">Your name *</label>
                                    <input type="text" name="name" id="fc-name" value="{{ old('name') }}" placeholder="Enter your full name" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="fc-field">
                                            <label for="fc-phone">Phone number *</label>
                                            <input type="text" name="phone" id="fc-phone" value="{{ old('phone') }}" placeholder="Your phone number" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="fc-field">
                                            <label for="fc-email">Email (optional)</label>
                                            <input type="email" name="email" id="fc-email" value="{{ old('email') }}" placeholder="Your email address">
                                        </div>
                                    </div>
                                </div>

                                <div class="fc-field">
                                    <label for="fc-message">Message (tell us what you need)</label>
                                    <textarea name="message" id="fc-message" rows="5" placeholder="e.g. a new website, digital marketing...">{{ old('message') }}</textarea>
                                </div>

                                <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor fc-submit">
                                    Submit request <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="prt-row step-section fc-step-section clearfix">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-5">
                        <div class="section-title-block">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>How it works</h2></div></div>
                            <div class="section-title"><h3 class="title">Your free session in <span>three steps</span></h3></div>
                            <div class="step-desc pb-15"><p>From your first message to a practical plan for your business, the process is simple and takes only a few days.</p></div>
                        </div>
                    </div>
                    <div class="col-lg-7 pl-60 res-991-pl-15 res-991-mt-40">
                        <div class="row">
                            @foreach([
                                ['flaticon-text-box', 'Share your needs', 'Fill in the form with a few details about your business and goals.'],
                                ['flaticon-call-center', 'We call you back', 'A consultant contacts you to schedule a convenient session.'],
                                ['flaticon-analysis', 'Get your action plan', 'Receive clear recommendations and a no-obligation proposal.'],
                            ] as $i => $step)
                                <div class="col-lg-12 col-md-12 {{ $loop->last ? '' : 'res-991-mb-10' }}">
                                    <div class="step-content-box">
                                        <div class="prt-stepbox {{ $i % 2 === 0 ? 'ml-50 res-1199-ml-30 res-991-ml-0' : '' }} {{ $loop->last ? '' : 'mb-40 res-991-mb-30' }} res-991-ml-20">
                                            <div class="prt-stepbox-content">
                                                <div class="prt-left-content-box pr-20">
                                                    <div class="process-num"><span class="number"></span></div>
                                                    <div class="prt-step-thumbnail fc-step-icon"><i class="{{ $step[0] }}"></i></div>
                                                </div>
                                                <div class="prt-step-content-box">
                                                    <div class="prt-box-title"><h2>{{ $step[1] }}</h2></div>
                                                    <div class="prt-step-desc"><p class="m-0">{{ $step[2] }}</p></div>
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

@push('styles')
<style>
    .fc-page .fc-form-card { padding: 45px; border-radius: 30px; background: var(--base-white); box-shadow: 0 25px 60px rgba(30, 30, 30, .08); }
    .fc-page .fc-badge { display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px; margin-bottom: 16px; border-radius: 30px; background: rgba(254, 196, 24, .18); color: var(--base-skin-ink, #946600); font-size: 14px; font-weight: 600; }
    .fc-page .fc-form-card h3 { font-size: 30px; line-height: 1.25; margin-bottom: 8px; color: var(--base-dark); }
    .fc-page .fc-form-intro { margin-bottom: 28px; color: #5c5952; }
    .fc-page .fc-field { margin-bottom: 20px; }
    .fc-page .fc-field label { display: block; margin-bottom: 8px; font-size: 15px; font-weight: 600; color: var(--base-dark); }
    .fc-page .fc-field :is(input, textarea) { width: 100%; height: 52px; padding: 0 18px; border: 1px solid #e6e0d4; border-radius: 12px; background: var(--base-white); color: var(--base-dark); font-size: 15px; transition: border-color .2s, box-shadow .2s; }
    .fc-page .fc-field textarea { height: auto; min-height: 140px; padding: 14px 18px; resize: vertical; }
    .fc-page .fc-field :is(input, textarea):focus { outline: none; border-color: var(--base-skin); box-shadow: 0 0 0 4px rgba(254, 196, 24, .22); }
    .fc-page .fc-submit { width: 100%; border: 0; cursor: pointer; justify-content: center; }
    .fc-page .fc-alert { display: flex; gap: 10px; align-items: flex-start; padding: 14px 18px; margin-bottom: 24px; border-radius: 12px; font-size: 15px; }
    .fc-page .fc-alert-success { background: #e8f7ee; color: #146c43; border: 1px solid #b7e4c7; }
    .fc-page .fc-alert-danger { background: #fdecec; color: #b42318; border: 1px solid #f5c2c0; }
    .fc-page .fc-step-section { padding: 100px 0; }
    .fc-page .fc-step-icon { width: 100px; height: 100px; display: flex; align-items: center; justify-content: center; background: var(--base-grey); transition: background .4s; }
    .fc-page .fc-step-icon i { font-size: 44px; line-height: 1; color: var(--base-skin-ink, #946600); transition: color .4s; }
    .fc-page .prt-stepbox:hover .fc-step-icon { background: var(--base-skin); }
    .fc-page .prt-stepbox:hover .fc-step-icon i { color: var(--base-dark); }
    .fc-page .prt-stepbox-content { display: flex; }
    @media (max-width: 991px) { .fc-page .fc-step-section { padding: 70px 0; } }
    @media (max-width: 767px) {
        .fc-page .fc-form-card { padding: 30px 22px; border-radius: 22px; }
        .fc-page .fc-form-card h3 { font-size: 24px; }
        .fc-page .fc-step-icon { width: 80px; height: 80px; }
        .fc-page .fc-step-icon i { font-size: 34px; }
    }
</style>
@endpush
