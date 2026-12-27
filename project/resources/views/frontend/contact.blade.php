@extends('layouts.front')

@php
    $metaDesc = 'Start a conversation with SafeDev Technologies (Dhaka, Bangladesh). Email hello@safedevtech.com for custom software, web applications, mobile apps, AI automation, and SaaS development.';
@endphp

@section('meta')
    <title>Start a Conversation - {{ $gs->title ?: 'SafeDev Technologies' }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="contact SafeDev Technologies, hello@safedevtech.com, software development company Dhaka Bangladesh, start a conversation">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="Contact Us - {{ $gs->title }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
@endsection

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Start a [conversation]',
        'subtitle' => 'If you are planning a product, modernising a system, or unsure what to build first, tell us where technology is holding your business back.',
        'crumb' => 'Contact',
    ])

    <div class="ct-page">
        <section class="prt-row about-section ct-info-section bg-base-grey clearfix">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-4 col-md-6 res-991-mb-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="flaticon-pin-map"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Our office</h2></div>
                                <div class="featured-dec"><p>{{ $gs->address }}</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 res-991-mb-15 res-767-mt-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="flaticon-phone-call"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Call us</h2></div>
                                <div class="featured-dec"><p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $gs->phone) }}">{{ $gs->phone }}</a></p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 res-991-mt-15">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="flaticon-mail"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Email us</h2></div>
                                <div class="featured-dec"><p><a href="mailto:{{ $gs->email }}">{{ $gs->email }}</a></p></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row pt-50 res-991-pt-30 wow fadeInUp">
                    <div class="col-lg-5">
                        <div class="section-title-block">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Start a conversation</h2></div></div>
                            <div class="section-title"><h3 class="title">Focus on growth. <span>Leave technology to us.</span></h3></div>
                            <div class="section-desc"><p class="m-0">Tell us where technology is holding your business back. We will respond with honest next steps &mdash; whether that ends up being a project with us or not.</p></div>
                        </div>
                        <div class="about-featured-icon-box pt-40 res-991-pt-30">
                            @foreach([
                                ['Honest next steps', 'Plain-language recommendations focused on your business case.'],
                                ['Clear scope & timelines', 'Predictable milestones with regular updates you never have to chase.'],
                                ['Simpler solutions first', 'If a smaller or simpler build fits better, we will tell you honestly.'],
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
                        <div class="position-relative pt-40 res-991-pt-30 res-991-mb-40">
                            <div class="prt-featured-icon-box">
                                <div class="prt-featured-icon-box-inner">
                                    <div class="prt-iconbox-wrapper">
                                        <div class="prt-subheading"><h3>Need help right now?</h3></div>
                                        <div class="prt-iconbox-inner d-flex pr-20 res-480-p-0">
                                            <div class="prt-iconbox-icon pr-20 res-480-p-0">
                                                <div class="prt-box-icon"><i class="flaticon-phone"></i></div>
                                            </div>
                                            <div class="prt-iconbox-heading">
                                                <div class="prt-contact-info"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $gs->phone) }}">{{ $gs->phone }}</a></div>
                                                <div class="prt-content-wrapper"><p class="m-0">Support available 24/7.</p></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7 pl-30 res-991-pl-15">
                        <div class="ct-form-card">
                            <h3>Have a question?</h3>
                            <p class="ct-form-intro">Fill in the form below and our support team will get back to you within 24 hours.</p>

                            @if(Session::has('success'))
                                <div class="ct-alert ct-alert-success">
                                    <i class="fas fa-check-circle"></i> Thank you! Your message has been sent successfully. We will get back to you shortly.
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="ct-alert ct-alert-danger">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('frontend.contact.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="ct-field">
                                            <label for="name">Your name *</label>
                                            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="John Doe" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="ct-field">
                                            <label for="email">Email address *</label>
                                            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="ct-field">
                                            <label for="subject">Subject</label>
                                            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" placeholder="How can we help?">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="ct-field">
                                            <label for="message">Message *</label>
                                            <textarea name="message" id="message" rows="6" placeholder="Tell us about your project or question..." required>{{ old('message') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor ct-submit">
                                            Send message <i class="fas fa-paper-plane ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="prt-row ct-map-section clearfix">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-12">
                        <div class="section-title-block text-center pb-20">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Find us</h2></div></div>
                            <div class="section-title"><h3 class="title">Visit our <span>office</span></h3></div>
                        </div>
                        <div class="ct-map">
                            <iframe src="https://www.google.com/maps?q=Dhaka,Bangladesh&output=embed" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" title="SafeDev Technologies - Dhaka, Bangladesh"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('styles')
<style>
    .ct-page .featured-dec a { color: inherit; word-break: break-word; }
    .ct-page .featured-dec a:hover { color: var(--base-skin-ink, #946600); }
    .ct-page .ct-form-card { padding: 45px; border-radius: 30px; background: var(--base-white); box-shadow: 0 25px 60px rgba(30, 30, 30, .08); }
    .ct-page .ct-form-card h3 { font-size: 30px; line-height: 1.25; margin-bottom: 8px; color: var(--base-dark); }
    .ct-page .ct-form-intro { margin-bottom: 28px; color: #5c5952; }
    .ct-page .ct-field { margin-bottom: 20px; }
    .ct-page .ct-field label { display: block; margin-bottom: 8px; font-size: 15px; font-weight: 600; color: var(--base-dark); }
    .ct-page .ct-field :is(input, textarea) { width: 100%; height: 52px; padding: 0 18px; border: 1px solid #e6e0d4; border-radius: 12px; background: var(--base-white); color: var(--base-dark); font-size: 15px; transition: border-color .2s, box-shadow .2s; }
    .ct-page .ct-field textarea { height: auto; min-height: 150px; padding: 14px 18px; resize: vertical; }
    .ct-page .ct-field :is(input, textarea):focus { outline: none; border-color: var(--base-skin); box-shadow: 0 0 0 4px rgba(254, 196, 24, .22); }
    .ct-page .ct-submit { border: 0; cursor: pointer; }
    .ct-page .ct-alert { display: flex; gap: 10px; align-items: flex-start; padding: 14px 18px; margin-bottom: 24px; border-radius: 12px; font-size: 15px; }
    .ct-page .ct-alert-success { background: #e8f7ee; color: #146c43; border: 1px solid #b7e4c7; }
    .ct-page .ct-alert-danger { background: #fdecec; color: #b42318; border: 1px solid #f5c2c0; }
    .ct-page .ct-map { border-radius: 30px; overflow: hidden; border: 1px solid #e6e0d4; box-shadow: 0 25px 60px rgba(30, 30, 30, .08); line-height: 0; }
    @media (max-width: 767px) {
        .ct-page .ct-form-card { padding: 30px 22px; border-radius: 22px; }
        .ct-page .ct-form-card h3 { font-size: 24px; }
        .ct-page .ct-map iframe { height: 320px; }
    }
</style>
@endpush
