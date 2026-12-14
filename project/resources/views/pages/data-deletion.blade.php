@extends('layouts.front')

@php
    $siteTitle = $gs->title ?? 'App';
    $metaDesc = 'How to request deletion of your data from the Facebook-integrated services of ' . $siteTitle . '.';
    $sections = [
        'overview' => 'Overview',
        'how-to-request' => 'How to Request Data Deletion',
        'what-we-delete' => 'What We Delete',
        'more-information' => 'More Information',
    ];
@endphp

@section('meta')
    <title>Data Deletion Instructions - {{ $siteTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="data deletion, delete my data, Facebook app data deletion, privacy, {{ $siteTitle }}">
    <meta name="author" content="{{ $siteTitle }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="Data Deletion Instructions - {{ $siteTitle }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $siteTitle }}" />
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Data Deletion Instructions - {{ $siteTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
@endsection

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Data Deletion [Instructions]',
        'subtitle' => 'Facebook App Data Deletion Policy',
        'crumb' => 'Data Deletion',
    ])

    @include('pages.partials.legal-style')

    <section class="iq-section iq-grey">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-xl-3">
                    @include('pages.partials.legal-toc', ['sections' => $sections])
                </div>

                <div class="col-lg-8 col-xl-9">
                    <div class="iq-card no-hover h-auto iq-legal-body">
                        <div class="iq-prose">
                            <h2 id="overview">Overview</h2>
                            <p>
                                If you have used our services (including the Facebook Page Chatbot and Page Connect) and want your data deleted,
                                please follow the steps below.
                            </p>

                            <h2 id="how-to-request">How to Request Data Deletion</h2>
                            <ol>
                                <li><strong>Log in</strong> to your account on our website.</li>
                                <li>Go to <strong>Profile / Account Settings</strong>.</li>
                                <li>Use the <strong>Delete my data</strong> or <strong>Disconnect Facebook Page</strong> option to remove your connected pages and related data.</li>
                                <li>Alternatively, <strong>contact us</strong> through our support or contact page using your registered email address or phone number. We will process your deletion request within 30 days.</li>
                            </ol>
                            <div class="iq-legal-note">
                                <i class="fas fa-clock"></i>
                                <div><strong>Processing time:</strong> deletion requests submitted to our support team are completed within 30 days.</div>
                            </div>

                            <h2 id="what-we-delete">What We Delete</h2>
                            <ul>
                                <li>Your connected Facebook Page information (Page ID, Page name, and access token).</li>
                                <li>Chatbot reply settings and automation rules linked to your account.</li>
                                <li>Comment automation data.</li>
                                <li>Any stored metadata related to your Facebook integration.</li>
                            </ul>

                            <h2 id="more-information">More Information</h2>
                            <p class="mb-4">
                                For more details, please read our <a href="{{ route('privacy.policy') }}">Privacy Policy</a>.
                                For support, visit our <a href="{{ route('contact.us') }}">Contact</a> page.
                            </p>
                            <a href="{{ route('contact.us') }}" class="iq-btn" style="text-decoration: none;">Request data deletion <i class="ti-arrow-right"></i></a>
                        </div>
                    </div>

                    @include('pages.partials.legal-contact', [
                        'contactText' => 'Prefer to request deletion directly? Contact us with your registered email address or phone number.',
                    ])
                </div>
            </div>
        </div>
    </section>
@endsection
