@extends('layouts.front')

@php
    $metaDesc = 'Read the terms and conditions for using the website and services of ' . $gs->title . '.';
    $sections = [
        'introduction' => 'Introduction',
        'definitions' => 'Definitions',
        'user-accounts' => 'User Accounts',
        'services-products' => 'Services & Products',
        'payment-terms' => 'Payment Terms',
        'refund-policy' => 'Refund Policy',
        'intellectual-property' => 'Intellectual Property',
        'user-conduct' => 'User Conduct',
        'facebook-chatbot-terms' => 'Facebook Chatbot Terms',
        'limitation-of-liability' => 'Limitation of Liability',
        'termination' => 'Termination',
        'changes' => 'Changes to These Terms',
        'governing-law' => 'Governing Law',
        'contact-us' => 'Contact Us',
    ];
@endphp

@section('meta')
    <title>Terms of Service - {{ $gs->title }}</title>
    <meta name="description" content="Terms of Service for {{ $gs->title }}. {{ $metaDesc }}">
    <meta name="keywords" content="terms of service, terms and conditions, user agreement, service terms, {{ $gs->title }}">
    <meta name="author" content="{{ $gs->title }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="Terms of Service - {{ $gs->title }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $gs->title }}" />
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Terms of Service - {{ $gs->title }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
@endsection

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Terms of [Service]',
        'subtitle' => 'Last updated: ' . now()->format('F d, Y'),
        'crumb' => 'Terms of Service',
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
                                Welcome to <strong>{{ $gs->title }}</strong>. These Terms of Service ("Terms") govern your use of our website
                                and services. By accessing or using our services, you agree to be bound by these Terms.
                            </p>
                            <div class="iq-legal-note warning">
                                <i class="fas fa-triangle-exclamation"></i>
                                <div><strong>Important:</strong> Please read these Terms carefully before using our services.</div>
                            </div>

                            <h2 id="definitions">Definitions</h2>
                            <ul>
                                <li><strong>"Service"</strong> means the website and all services provided by {{ $gs->title }}.</li>
                                <li><strong>"User"</strong> means anyone who accesses or uses the Service.</li>
                                <li><strong>"Content"</strong> means text, images, code, digital products, or other materials available on the Service.</li>
                                <li><strong>"Account"</strong> means your registered user account with us.</li>
                            </ul>

                            <h2 id="user-accounts">User Accounts</h2>
                            <p>When you create an account with us, you must:</p>
                            <ul>
                                <li>Provide accurate and complete information.</li>
                                <li>Keep your password secure and confidential.</li>
                                <li>Notify us immediately of any unauthorized access.</li>
                                <li>Accept responsibility for all activity under your account.</li>
                                <li>Not share your account with anyone else.</li>
                            </ul>
                            <p>We reserve the right to suspend or terminate accounts that violate these Terms.</p>

                            <h2 id="services-products">Services &amp; Products</h2>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="iq-legal-right">
                                        <h3><i class="fas fa-box-open text-primary me-2"></i>Digital products &amp; software</h3>
                                        <ul class="mb-0 mt-2">
                                            <li>Licensed for use on a single domain.</li>
                                            <li>Include 6 months of support.</li>
                                            <li>Free updates for 1 year.</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="iq-legal-right">
                                        <h3><i class="fas fa-server text-primary me-2"></i>Hosting services</h3>
                                        <ul class="mb-0 mt-2">
                                            <li>99.9% uptime guarantee.</li>
                                            <li>Daily backups included.</li>
                                            <li>24/7 technical support.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <h2 id="payment-terms">Payment Terms</h2>
                            <p>By purchasing our products or services, you acknowledge that:</p>
                            <ul>
                                <li>All prices are listed in Bangladeshi Taka (BDT).</li>
                                <li>Payment must be completed before a service is activated.</li>
                                <li>We accept bKash, Nagad, Rocket, and online payment gateways.</li>
                                <li>Invoices are sent to your registered email address.</li>
                                <li>Recurring services are billed automatically.</li>
                            </ul>
                            <div class="iq-legal-note">
                                <i class="fas fa-circle-info"></i>
                                <div><strong>Note:</strong> All sales are final. Please review your order carefully before purchasing.</div>
                            </div>

                            <h2 id="refund-policy">Refund Policy</h2>
                            <p>We offer refunds under the following conditions:</p>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Service type</th>
                                            <th>Refund period</th>
                                            <th>Conditions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Digital products &amp; software</td>
                                            <td>7 days</td>
                                            <td>Only if the product has not been downloaded or installed</td>
                                        </tr>
                                        <tr>
                                            <td>Hosting services</td>
                                            <td>30 days</td>
                                            <td>Money-back guarantee</td>
                                        </tr>
                                        <tr>
                                            <td>Domain registration</td>
                                            <td>No refund</td>
                                            <td>Non-refundable</td>
                                        </tr>
                                        <tr>
                                            <td>Custom development</td>
                                            <td>Case by case</td>
                                            <td>Based on project status</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h2 id="intellectual-property">Intellectual Property</h2>
                            <p>
                                All content on this website, including but not limited to text, graphics, logos, images, code, and software,
                                is the property of {{ $gs->title }} and is protected by copyright law.
                            </p>
                            <p class="mb-2"><strong>You may not:</strong></p>
                            <ul>
                                <li>Resell or redistribute our digital products without a license.</li>
                                <li>Remove copyright notices from our products.</li>
                                <li>Reverse engineer our software.</li>
                                <li>Use our content without permission.</li>
                            </ul>

                            <h2 id="user-conduct">User Conduct</h2>
                            <p>You agree not to:</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="mb-md-0">
                                        <li>Violate any laws or regulations.</li>
                                        <li>Infringe on the rights of others.</li>
                                        <li>Upload harmful content.</li>
                                        <li>Spam or harass others.</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul>
                                        <li>Attempt to hack or breach our systems.</li>
                                        <li>Interfere with the operation of the Service.</li>
                                        <li>Collect user data without consent.</li>
                                        <li>Impersonate any other person.</li>
                                    </ul>
                                </div>
                            </div>

                            <h2 id="facebook-chatbot-terms">Facebook Chatbot Terms</h2>
                            <p>When using our Facebook chatbot services:</p>
                            <ul>
                                <li>You must have permission to connect the Facebook Page you link.</li>
                                <li>You are responsible for the messages sent from your chatbot.</li>
                                <li>You must comply with Facebook's Platform Terms and Policies.</li>
                                <li>We are not liable for changes to, or downtime of, the Facebook API.</li>
                                <li>Message limits depend on your subscription plan.</li>
                            </ul>

                            <h2 id="limitation-of-liability">Limitation of Liability</h2>
                            <p>
                                To the maximum extent permitted by law, {{ $gs->title }} shall not be liable for any indirect, incidental,
                                special, consequential, or punitive damages, including but not limited to loss of profits, data, or business opportunities.
                            </p>
                            <div class="iq-legal-note warning">
                                <i class="fas fa-triangle-exclamation"></i>
                                <div><strong>Disclaimer:</strong> Our services are provided "as is", without warranties of any kind, express or implied.</div>
                            </div>

                            <h2 id="termination">Termination</h2>
                            <p>
                                We may terminate or suspend your account and access to our services immediately, without prior notice, for any
                                breach of these Terms. Upon termination, your right to use the Service ends immediately.
                            </p>

                            <h2 id="changes">Changes to These Terms</h2>
                            <p>
                                We reserve the right to modify these Terms at any time. We will notify users of any material changes by posting
                                the updated Terms on this page and updating the "Last updated" date above.
                            </p>

                            <h2 id="governing-law">Governing Law</h2>
                            <p>
                                These Terms are governed by and construed in accordance with the laws of Bangladesh. Any disputes shall be
                                resolved in the courts of Bangladesh.
                            </p>

                            <h2 id="contact-us">Contact Us</h2>
                            <p>If you have any questions about these Terms, please contact us using the details below.</p>

                            <div class="iq-legal-note mb-0">
                                <i class="fas fa-circle-check"></i>
                                <div><strong>By using our services, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service.</strong></div>
                            </div>
                        </div>
                    </div>

                    @include('pages.partials.legal-contact', [
                        'contactText' => 'Questions about these Terms, billing, or refunds? Get in touch with our team.',
                    ])
                </div>
            </div>
        </div>
    </section>
@endsection
