@extends('layouts.front')

@php
    $metaDesc = 'Learn how ' . $gs->title . ' collects, uses, and protects your personal information.';
    $sections = [
        'introduction' => 'Introduction',
        'information-we-collect' => 'Information We Collect',
        'how-we-use' => 'How We Use Your Information',
        'data-security' => 'Data Security',
        'cookies' => 'Cookies',
        'third-party-services' => 'Third-Party Services',
        'your-rights' => 'Your Rights',
        'facebook-chatbot-data' => 'Facebook Chatbot Data',
        'contact-us' => 'Contact Us',
        'changes' => 'Changes to This Policy',
    ];
@endphp

@section('meta')
    <title>Privacy Policy - {{ $gs->title }}</title>
    <meta name="description" content="Privacy Policy for {{ $gs->title }}. {{ $metaDesc }}">
    <meta name="keywords" content="privacy policy, data protection, personal information, privacy, {{ $gs->title }}">
    <meta name="author" content="{{ $gs->title }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="Privacy Policy - {{ $gs->title }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $gs->title }}" />
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Privacy Policy - {{ $gs->title }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
@endsection

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Privacy [Policy]',
        'subtitle' => 'Last updated: ' . now()->format('F d, Y'),
        'crumb' => 'Privacy Policy',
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
                            <h2 id="introduction">Introduction</h2>
                            <p>
                                Welcome to <strong>{{ $gs->title }}</strong>. We respect your privacy and are committed to protecting your personal data.
                                This Privacy Policy explains how we handle your personal data when you visit our website, describes your privacy rights,
                                and explains how the law protects you.
                            </p>

                            <h2 id="information-we-collect">Information We Collect</h2>
                            <p>We may collect, use, store, and transfer different kinds of personal data about you, including:</p>
                            <ul>
                                <li><strong>Identity data:</strong> name, username, and date of birth.</li>
                                <li><strong>Contact data:</strong> email address, phone number, and billing address.</li>
                                <li><strong>Technical data:</strong> IP address, browser type, and device information.</li>
                                <li><strong>Usage data:</strong> information about how you use our website and services.</li>
                                <li><strong>Marketing data:</strong> your preferences for receiving marketing communications.</li>
                            </ul>

                            <h2 id="how-we-use">How We Use Your Information</h2>
                            <p>We use your personal data for the following purposes:</p>
                            <ul>
                                <li>To register you as a new customer.</li>
                                <li>To process and deliver your orders.</li>
                                <li>To manage payments, fees, and charges.</li>
                                <li>To communicate with you about our services.</li>
                                <li>To provide customer support.</li>
                                <li>To improve our website and services.</li>
                                <li>To comply with our legal obligations.</li>
                            </ul>

                            <h2 id="data-security">Data Security</h2>
                            <p>
                                We have put appropriate security measures in place to prevent your personal data from being accidentally lost, used,
                                accessed, altered, or disclosed without authorization. Access to your personal data is limited to employees, agents,
                                contractors, and other third parties who have a legitimate business need to know.
                            </p>
                            <div class="iq-legal-note">
                                <i class="fas fa-lock"></i>
                                <div><strong>Security measures:</strong> SSL encryption, secure servers, regular security audits, and access controls.</div>
                            </div>

                            <h2 id="cookies">Cookies</h2>
                            <p>
                                Our website uses cookies to distinguish you from other users. This helps us give you a good experience and allows us
                                to improve our site. You can set your browser to refuse cookies, but doing so may affect your ability to use parts of our website.
                            </p>

                            <h2 id="third-party-services">Third-Party Services</h2>
                            <p>We may share your data with third-party service providers that perform services on our behalf, such as:</p>
                            <ul>
                                <li>Payment processors (SSLCommerz, bKash, and others).</li>
                                <li>Hosting providers.</li>
                                <li>Email service providers.</li>
                                <li>Analytics providers (Google Analytics).</li>
                                <li>Social media platforms (Facebook, for chatbot services).</li>
                            </ul>

                            <h2 id="your-rights">Your Rights</h2>
                            <p>Under applicable data protection laws, you have the following rights:</p>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="iq-legal-right">
                                        <h3>Right to access</h3>
                                        <p>Request copies of your personal data.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="iq-legal-right">
                                        <h3>Right to rectification</h3>
                                        <p>Request correction of inaccurate data.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="iq-legal-right">
                                        <h3>Right to erasure</h3>
                                        <p>Request deletion of your personal data.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="iq-legal-right">
                                        <h3>Right to object</h3>
                                        <p>Object to the processing of your data.</p>
                                    </div>
                                </div>
                            </div>

                            <h2 id="facebook-chatbot-data">Facebook Chatbot Data</h2>
                            <p>If you interact with our Facebook chatbot, we may collect:</p>
                            <ul>
                                <li>Your Facebook user ID and name.</li>
                                <li>The messages you send to our chatbot.</li>
                                <li>Your interactions and preferences.</li>
                            </ul>
                            <p>
                                This data is used solely to provide chatbot services and improve the user experience. We do not share it with
                                third parties except where required by law. To have this data removed, see our
                                <a href="{{ url('/data-deletion') }}">Data Deletion Instructions</a>.
                            </p>

                            <h2 id="contact-us">Contact Us</h2>
                            <p>If you have any questions about this Privacy Policy or wish to exercise your rights, please contact us using the details below.</p>

                            <h2 id="changes">Changes to This Policy</h2>
                            <p>
                                We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new policy
                                on this page and updating the "Last updated" date above.
                            </p>

                            <div class="iq-legal-note mb-0">
                                <i class="fas fa-circle-info"></i>
                                <div>By using our website, you consent to this Privacy Policy and agree to its terms.</div>
                            </div>
                        </div>
                    </div>

                    @include('pages.partials.legal-contact', [
                        'contactText' => 'Questions about your privacy or personal data? Our team is happy to help.',
                    ])
                </div>
            </div>
        </div>
    </section>
@endsection
