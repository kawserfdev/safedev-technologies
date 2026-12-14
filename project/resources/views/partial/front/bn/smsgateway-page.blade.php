@push('styles')
<style>
    .sms-iq .featured-icon > i { display: inline-block; color: #fff; font-size: 26px; line-height: 60px; transition: transform .8s; }
    .sms-iq .featured-icon-box:hover .featured-icon > i { transform: rotateY(360deg); }

    .sms-iq .sms-stats.prt-row { padding: 55px 0 40px; }
    .sms-iq .sms-stats .featured-icon-box { height: calc(100% - 30px); align-items: center; }
    .sms-iq .sms-stat-num { font-family: var(--base-headingfont); font-size: 32px; font-weight: 700; line-height: 1; color: var(--base-dark); margin-bottom: 6px; }
    .sms-iq .sms-stat-label { margin: 0; color: #5b6880; font-size: 15px; }

    .sms-iq .section-title-block .section-desc { border: 0; padding-bottom: 0; }
    .sms-iq .section-title-block .section-desc p { color: #5b6880; }
    .sms-iq .sms-head { margin-bottom: 40px; }
    .sms-iq .sms-head .section-desc { max-width: 660px; margin: 0 auto; }

    .sms-iq .sms-media { position: relative; padding: 0 0 34px 34px; }
    .sms-iq .sms-media img { width: 100%; border-radius: 30px; box-shadow: 0 30px 70px rgba(0, 23, 70, .14); }
    .sms-iq .sms-chip { position: absolute; left: 0; bottom: 0; display: flex; align-items: center; gap: 14px; padding: 16px 22px; background: #fff; border-radius: 18px; box-shadow: 0 18px 40px rgba(0, 23, 70, .14); }
    .sms-iq .sms-chip-icon { flex: none; width: 46px; height: 46px; display: grid; place-items: center; border-radius: 12px; background: var(--base-skin); color: #fff; font-size: 20px; }
    .sms-iq .sms-chip strong { display: block; color: var(--base-dark); font-size: 16px; line-height: 1.3; }
    .sms-iq .sms-chip small { color: #5b6880; font-size: 13px; }

    .sms-iq .sms-points .about-featured-icon-box-inner { align-items: flex-start; }
    .sms-iq .sms-points .about-featured-icon-box-inner + .about-featured-icon-box-inner { margin-top: 18px; }
    .sms-iq .sms-points .prt-icon-box { padding-right: 15px; }
    .sms-iq .sms-points .prt-icon-box i { display: inline-block; font-size: 26px; line-height: 26px; color: var(--primary-ink, #946600); transition: transform .8s; }
    .sms-iq .sms-points .about-featured-icon-box-inner:hover .prt-icon-box i { transform: rotateY(360deg); }
    .sms-iq .sms-points h4 { color: var(--base-dark); font-size: 18px; line-height: 1.35; font-weight: 600; margin: 0 0 3px; }
    .sms-iq .sms-points p { color: #5b6880; font-size: 15px; line-height: 1.6; margin: 0; }
    .sms-iq .bg-base-dark .sms-points h4 { color: #fff; }
    .sms-iq .bg-base-dark .sms-points p { color: rgba(255, 255, 255, .66); }
    .sms-iq .bg-base-dark .sms-points .prt-icon-box i { color: var(--hero-accent-color, #fec418); }
    .sms-iq .sms-btns { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 36px; }
    .sms-iq .sms-btns .prt-btn i { margin-right: 8px; }

    .sms-iq .sms-features .service-icon-box { height: calc(100% - 30px); }
    .sms-iq .sms-features .service-iconbox-inner { height: 100%; transition: background .35s, box-shadow .35s; }
    .sms-iq .sms-features .service-icon-box:hover .service-iconbox-inner { background: #fff; box-shadow: 0 20px 50px rgba(30, 30, 30, .10); }
    .sms-iq .sms-features .service-imagebox { flex: none; width: 64px; height: 64px; display: grid; place-items: center; border-radius: 16px; background: var(--base-skin); color: var(--base-dark); font-size: 28px; }
    .sms-iq .sms-features .service-imagebox i { line-height: 1; }
    .sms-iq .sms-features .service-des p { color: #5b6880; -webkit-line-clamp: 4; }

    .sms-iq .sms-api .section-title-block .section-desc p { color: rgba(255, 255, 255, .74); }
    .sms-iq .sms-code { background: #141414; border: 1px solid rgba(254, 196, 24, .18); border-radius: 24px; overflow: hidden; box-shadow: 0 30px 70px rgba(0, 0, 0, .3); }
    .sms-iq .sms-code-head { display: flex; align-items: center; gap: 8px; padding: 16px 22px; background: rgba(255, 255, 255, .05); border-bottom: 1px solid rgba(255, 255, 255, .06); }
    .sms-iq .sms-code-head span { width: 12px; height: 12px; border-radius: 50%; background: rgba(255, 255, 255, .22); }
    .sms-iq .sms-code-head span:nth-child(1) { background: #ff6159; }
    .sms-iq .sms-code-head span:nth-child(2) { background: #ffbd2e; }
    .sms-iq .sms-code-head span:nth-child(3) { background: #28c941; }
    .sms-iq .sms-code-head em { margin-left: auto; font-style: normal; color: rgba(255, 255, 255, .5); font-size: 13px; }
    .sms-iq .sms-code-body { padding: 28px; font-family: Consolas, 'Courier New', monospace; color: #e2e8f0; font-size: 14px; line-height: 1.85; overflow-x: auto; white-space: nowrap; }
    .sms-iq .sms-code-body .k { color: #fec418; }
    .sms-iq .sms-code-body .s { color: #9ee6b8; }
    .sms-iq .sms-code-body .c { color: rgba(255, 255, 255, .4); }

    .sms-iq .sms-plugins .service-icon-box { height: calc(100% - 30px); }
    .sms-iq .sms-plugins .service-iconbox-inner { height: 100%; background: #fff; box-shadow: 0 14px 40px rgba(30, 30, 30, .06); }
    .sms-iq .sms-plugins .service-imagebox { flex: none; width: 70px; height: 70px; display: grid; place-items: center; border-radius: 18px; background: var(--base-dark); color: #fff; font-size: 32px; }
    .sms-iq .sms-plugins .prt-btn { margin-top: 20px; padding: 12px 22px 13px; }
    .sms-iq .sms-plugins .prt-btn i { margin-right: 8px; }

    .sms-iq .sms-plan { position: relative; height: 100%; display: flex; flex-direction: column; padding: 40px 34px 34px; border: 1px solid #e3e8f0; border-radius: 26px; background: #fff; transition: transform .35s, box-shadow .35s; }
    .sms-iq .sms-plan:hover { transform: translateY(-6px); box-shadow: 0 26px 60px rgba(30, 30, 30, .12); }
    .sms-iq .sms-plan.is-featured { background: var(--base-dark); border-color: var(--base-dark); box-shadow: 0 26px 60px rgba(30, 30, 30, .22); }
    .sms-iq .sms-plan-badge { position: absolute; top: 22px; right: 22px; padding: 5px 14px; border-radius: 30px; background: var(--base-skin); color: var(--base-dark); font-size: 12px; font-weight: 600; letter-spacing: .3px; }
    .sms-iq .sms-plan-icon { width: 60px; height: 60px; display: grid; place-items: center; margin-bottom: 22px; border-radius: 15px; background: var(--base-grey); color: var(--primary-ink, #946600); font-size: 28px; }
    .sms-iq .sms-plan.is-featured .sms-plan-icon { background: rgba(255, 255, 255, .1); color: #fff; }
    .sms-iq .sms-plan h3 { margin: 0 0 6px; color: var(--base-dark); font-size: 24px; font-weight: 600; }
    .sms-iq .sms-plan .sms-plan-sub { margin: 0; color: #5b6880; font-size: 14px; }
    .sms-iq .sms-plan-price { margin: 22px 0 0; padding-bottom: 24px; border-bottom: 1px solid #e9edf4; font-family: var(--base-headingfont); font-size: 46px; font-weight: 700; line-height: 1; color: var(--base-dark); }
    .sms-iq .sms-plan-price small { font-size: 16px; font-weight: 500; color: #8a96ab; }
    .sms-iq .sms-plan ul { margin: 24px 0 30px; padding: 0 !important; list-style: none; }
    .sms-iq .sms-plan li { display: flex; align-items: center; gap: 12px; padding: 7px 0; color: #24324a; font-size: 15px; }
    .sms-iq .sms-plan li i { color: var(--primary-ink, #946600); font-size: 18px; line-height: 1; }
    .sms-iq .sms-plan.is-featured h3, .sms-iq .sms-plan.is-featured .sms-plan-price { color: #fff; }
    .sms-iq .sms-plan.is-featured .sms-plan-sub, .sms-iq .sms-plan.is-featured .sms-plan-price small { color: rgba(255, 255, 255, .6); }
    .sms-iq .sms-plan.is-featured .sms-plan-price { border-color: rgba(255, 255, 255, .12); }
    .sms-iq .sms-plan.is-featured li { color: rgba(255, 255, 255, .86); }
    .sms-iq .sms-plan.is-featured li i { color: var(--hero-accent-color, #fec418); }
    .sms-iq .sms-plan .prt-btn { margin-top: auto; display: block; width: 100%; }
    .sms-iq .sms-plan .prt-btn.prt-btn-color-darkcolor:hover { color: #fff; }

    .sms-iq .sms-uses .featured-imagebox-post.style3 { height: 100%; align-items: stretch; gap: 0; padding: 18px 18px 26px; border: 1px solid #e3e8f0; border-radius: 24px; box-shadow: 0 14px 40px rgba(30, 30, 30, .06); }
    .sms-iq .sms-uses .featured-imagebox-post.style3:hover { margin: 0; transform: translateY(-6px); }
    .sms-iq .sms-uses .featured-thumbnail { aspect-ratio: 16 / 10; background: var(--base-grey); }
    .sms-iq .sms-uses .featured-thumbnail img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .sms-iq .sms-uses .featured-content { padding: 22px 8px 0; }
    .sms-iq .sms-uses .featured-content .post-meta { color: var(--base-dark); border-color: #d6deeb; }
    .sms-iq .sms-uses .featured-content .post-title h3 { font-size: 22px; line-height: 1.4; font-weight: 500; color: var(--base-dark); }
    .sms-iq .sms-uses .featured-content p { margin: 8px 0 0; color: #5b6880; font-size: 15px; }

    .sms-iq .sms-faq .accordion-item { border: 1px solid #e3e8f0; border-radius: 16px !important; overflow: hidden; margin-bottom: 14px; background: #fff; }
    .sms-iq .sms-faq .accordion-button { padding: 22px 24px; background: #fff; color: var(--base-dark); font-family: var(--base-headingfont); font-size: 17px; font-weight: 600; box-shadow: none; }
    .sms-iq .sms-faq .accordion-button:not(.collapsed) { background: var(--base-grey); color: var(--base-dark); }
    .sms-iq .sms-faq .accordion-button:focus { box-shadow: 0 0 0 4px color-mix(in srgb, var(--base-skin) 14%, transparent); }
    .sms-iq .sms-faq .accordion-body { padding: 4px 24px 22px; background: var(--base-grey); color: #5b6880; line-height: 1.75; }

    @media (max-width: 991px) {
        .sms-iq .sms-media { margin-top: 40px; }
        .sms-iq .sms-code { margin-top: 40px; }
        .sms-iq .sms-head { margin-bottom: 30px; }
    }
    @media (max-width: 767px) {
        .sms-iq .sms-media { padding: 0 0 26px; }
        .sms-iq .sms-chip { left: 14px; }
        .sms-iq .sms-plan { padding: 34px 24px 28px; }
        .sms-iq .sms-plan-price { font-size: 40px; }
    }
    @media (max-width: 575px) {
        .sms-iq .sms-btns .prt-btn { width: 100%; }
        .sms-iq .sms-stat-num { font-size: 28px; }
        .sms-iq .sms-features .service-iconbox-inner, .sms-iq .sms-plugins .service-iconbox-inner { flex-direction: column; gap: 18px; }
        .sms-iq .sms-features .service-content-box, .sms-iq .sms-plugins .service-content-box { padding-left: 0 !important; }
    }
</style>
@endpush

<div class="sms-iq">
@include('frontend.partials.page-banner', [
    'title' => 'Enterprise [SMS gateway]',
    'subtitle' => 'Bulk SMS, OTP verification and marketing campaigns on one reliable platform, trusted by over 10,000 businesses.',
    'crumb' => 'SMS Gateway',
])

<section class="prt-row sms-stats bg-base-grey clearfix">
    <div class="container">
        <div class="row wow fadeInUp">
            @foreach ([
                ['icon' => 'flaticon-targeting', 'num' => '99.9%', 'label' => 'Delivery rate'],
                ['icon' => 'flaticon-happy', 'num' => '1000+', 'label' => 'Happy clients'],
                ['icon' => 'flaticon-user-groups', 'num' => '500+', 'label' => 'Active businesses'],
                ['icon' => 'flaticon-24-7', 'num' => '24/7', 'label' => 'Live support'],
            ] as $stat)
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="featured-icon-box d-flex">
                    <div class="featured-icon"><i class="{{ $stat['icon'] }}"></i></div>
                    <div class="featured-content">
                        <div class="sms-stat-num">{{ $stat['num'] }}</div>
                        <p class="sms-stat-label">{{ $stat['label'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="prt-row sms-intro clearfix">
    <div class="container">
        <div class="row align-items-center wow fadeInUp">
            <div class="col-lg-6 pr-30 res-991-pr-15">
                <div class="section-title-block">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>Bangladesh's #1 SMS gateway</h2></div></div>
                    <div class="section-title"><h3 class="title">A trusted gateway for <span>every message</span></h3></div>
                    <div class="section-desc"><p class="m-0">Reach your customers instantly with fast, reliable SMS delivery. Send bulk campaigns, OTPs and transactional alerts from a simple dashboard or through our API.</p></div>
                </div>
                <div class="sms-points pt-30">
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Branded sender IDs</h4><p>Send under your own brand name with high delivery rates.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>OTP in seconds</h4><p>Verification codes are delivered almost instantly.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Real-time reports</h4><p>Track delivery status and analytics as it happens.</p></div>
                    </div>
                </div>
                <div class="sms-btns">
                    <a href="{{ route('login') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Open a free account</a>
                    <a href="https://www.youtube.com/@official.creativedesign" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor" target="_blank" rel="noopener"><i class="fas fa-play-circle"></i>Watch video</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="sms-media">
                    <img src="{{ asset_image('assets/images/smsgateway.avif') }}" alt="SMS gateway dashboard">
                    <div class="sms-chip">
                        <div class="sms-chip-icon"><i class="flaticon-double-tick"></i></div>
                        <div>
                            <strong>SMS sent</strong>
                            <small>Delivered successfully</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="prt-row sms-features bg-base-grey clearfix">
    <div class="container">
        <div class="row wow fadeInUp">
            <div class="col-lg-12">
                <div class="sms-head section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>Our features</h2></div></div>
                    <div class="section-title"><h3 class="title">Why choose <span>our SMS gateway</span></h3></div>
                    <div class="section-desc"><p class="m-0">Everything you need to communicate with your customers quickly, securely and at scale.</p></div>
                </div>
            </div>
        </div>
        <div class="row wow fadeInUp">
            @foreach ([
                ['icon' => 'fas fa-paper-plane', 'title' => 'Bulk SMS', 'text' => 'Send fast, reliable messages to thousands of mobile numbers at once and boost your campaigns.'],
                ['icon' => 'fas fa-fingerprint', 'title' => 'Branded Sender ID', 'text' => "Send professional messages to your customers under your own brand name (for example 'GP' or 'Uber')."],
                ['icon' => 'fas fa-bolt', 'title' => 'Instant OTP', 'text' => 'Deliver OTPs within 1-2 seconds and keep logins and verifications secure.'],
                ['icon' => 'fas fa-code', 'title' => 'RESTful API', 'text' => 'Simple integration for developers, so you can send SMS instantly from any platform.'],
                ['icon' => 'fas fa-chart-line', 'title' => 'Detailed Reports', 'text' => 'Complete delivery reports, success and failure logs, and in-depth analytics.'],
                ['icon' => 'fas fa-calendar-check', 'title' => 'Scheduled SMS', 'text' => 'Send messages automatically on special days or at set times and run your marketing campaigns on autopilot.'],
            ] as $f)
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="service-icon-box mb-30">
                    <div class="service-iconbox-inner">
                        <div class="service-imagebox"><i class="{{ $f['icon'] }}"></i></div>
                        <div class="service-content-box pl-30 res-991-pl-20">
                            <div class="service-title"><h3>{{ $f['title'] }}</h3></div>
                            <div class="service-des"><p>{{ $f['text'] }}</p></div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="prt-row sms-api bg-base-dark clearfix">
    <div class="container">
        <div class="row align-items-center wow fadeInUp">
            <div class="col-lg-6 pr-30 res-991-pr-15">
                <div class="section-title-block">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2 class="text-white">Developer friendly</h2></div></div>
                    <div class="section-title"><h3 class="title text-white">Simple, powerful <span class="text-white">API integration</span></h3></div>
                    <div class="section-desc"><p class="m-0">Follow our straightforward documentation and integrate in minutes. Works with PHP, Laravel, Python, Node.js and more.</p></div>
                </div>
                <div class="sms-points pt-30">
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>REST API key</h4><p>Authenticate every request with your private key.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Webhook support</h4><p>Receive delivery updates straight to your server.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Live documentation</h4><p>Clear guides with copy-and-paste examples.</p></div>
                    </div>
                </div>
                <div class="sms-btns">
                    <a href="#" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">View documentation</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="sms-code">
                    <div class="sms-code-head"><span></span><span></span><span></span><em>send-sms.js</em></div>
                    <div class="sms-code-body">
                        <span class="c">// Send an SMS with a single request</span><br>
                        <span class="k">const</span> response = <span class="k">await</span> axios.post(<span class="s">'{{ url('/') }}/api/sms/send'</span>, {<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;api_key: <span class="s">'YOUR_SECRET_KEY'</span>,<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;message: <span class="s">'Hello Customer, Your OTP is 1234'</span><br>
                        });<br><br>
                        console.log(response.data);
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="prt-row sms-plugins bg-base-grey clearfix">
    <div class="container">
        <div class="row wow fadeInUp">
            <div class="col-lg-12">
                <div class="sms-head section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>Integrations</h2></div></div>
                    <div class="section-title"><h3 class="title">Download popular <span>plugins</span></h3></div>
                    <div class="section-desc"><p class="m-0">Connect your website or billing system to our SMS gateway in just a few clicks.</p></div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center wow fadeInUp">
            <div class="col-lg-5 col-md-6">
                <div class="service-icon-box mb-30">
                    <div class="service-iconbox-inner">
                        <div class="service-imagebox"><i class="fab fa-wordpress"></i></div>
                        <div class="service-content-box pl-30 res-991-pl-20">
                            <div class="service-title"><h3>WordPress Plugin</h3></div>
                            <div class="service-des"><p>WooCommerce SMS notifications &amp; OTP</p></div>
                            <a href="https://drive.google.com/file/d/1rUdQoXZWqE4CSpdKopq_NgIrb2AUqD84/view?usp=sharing" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor" target="_blank" rel="noopener"><i class="fas fa-download"></i>Download</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-6">
                <div class="service-icon-box mb-30">
                    <div class="service-iconbox-inner">
                        <div class="service-imagebox"><i class="fas fa-server"></i></div>
                        <div class="service-content-box pl-30 res-991-pl-20">
                            <div class="service-title"><h3>WHMCS Module</h3></div>
                            <div class="service-des"><p>Client notifications &amp; verification</p></div>
                            <a href="https://drive.google.com/file/d/1wPEdCh-qq8VqEuuOevW47-aOoviOW2HS/view?usp=sharing" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor" target="_blank" rel="noopener"><i class="fas fa-download"></i>Download</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="prt-row sms-pricing clearfix" id="pricing">
    <div class="container">
        <div class="row wow fadeInUp">
            <div class="col-lg-12">
                <div class="sms-head section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>Pricing plans</h2></div></div>
                    <div class="section-title"><h3 class="title">Send SMS at <span>affordable rates</span></h3></div>
                    <div class="section-desc"><p class="m-0">Simple per-SMS pricing with no hidden fees. Pick the plan that fits your volume.</p></div>
                </div>
            </div>
        </div>
        <div class="row g-4 align-items-stretch wow fadeInUp">
            <div class="col-lg-4 col-md-6">
                <div class="sms-plan">
                    <div class="sms-plan-icon"><i class="flaticon-text"></i></div>
                    <h3>Starter</h3>
                    <p class="sms-plan-sub">For small shops and new businesses</p>
                    <div class="sms-plan-price">৳0.55 <small>/ SMS</small></div>
                    <ul class="list-unstyled">
                        <li><i class="flaticon-check-box"></i>10,000 SMS per month</li>
                        <li><i class="flaticon-check-box"></i>Branded sender ID</li>
                        <li><i class="flaticon-check-box"></i>API access</li>
                        <li><i class="flaticon-check-box"></i>Basic support</li>
                    </ul>
                    <a href="{{ route('user.recharge.index') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Order Now</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="sms-plan is-featured">
                    <span class="sms-plan-badge">Most popular</span>
                    <div class="sms-plan-icon"><i class="flaticon-analysis"></i></div>
                    <h3>Business</h3>
                    <p class="sms-plan-sub">For growing teams and campaigns</p>
                    <div class="sms-plan-price">৳0.45 <small>/ SMS</small></div>
                    <ul class="list-unstyled">
                        <li><i class="flaticon-check-box"></i>50,000 SMS per month</li>
                        <li><i class="flaticon-check-box"></i>Dedicated sender ID</li>
                        <li><i class="flaticon-check-box"></i>Priority support</li>
                        <li><i class="flaticon-check-box"></i>Detailed reports</li>
                        <li><i class="flaticon-check-box"></i>Scheduled SMS</li>
                    </ul>
                    <a href="{{ route('user.recharge.index') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Get Started</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="sms-plan">
                    <div class="sms-plan-icon"><i class="flaticon-medal"></i></div>
                    <h3>Enterprise</h3>
                    <p class="sms-plan-sub">For high-volume senders</p>
                    <div class="sms-plan-price">৳0.35 <small>/ SMS</small></div>
                    <ul class="list-unstyled">
                        <li><i class="flaticon-check-box"></i>100,000 SMS</li>
                        <li><i class="flaticon-check-box"></i>Custom sender (brand name)</li>
                        <li><i class="flaticon-check-box"></i>24/7 dedicated support</li>
                        <li><i class="flaticon-check-box"></i>Dedicated account manager</li>
                    </ul>
                    <a href="{{ route('user.recharge.index') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Order Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="prt-row sms-uses bg-base-grey clearfix">
    <div class="container">
        <div class="row wow fadeInUp">
            <div class="col-lg-12">
                <div class="sms-head section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>Use cases</h2></div></div>
                    <div class="section-title"><h3 class="title">Where to use <span>our SMS gateway</span></h3></div>
                </div>
            </div>
        </div>
        <div class="row g-4 wow fadeInUp">
            @foreach ([
                ['img' => 'assets/images/ecommerce.webp', 'tag' => 'Retail', 'title' => 'E-commerce Notifications', 'text' => 'Order confirmations and delivery updates.'],
                ['img' => 'assets/images/school.avif', 'tag' => 'Education', 'title' => 'Educational Institutions', 'text' => 'Exam results and fee reminder messages.'],
                ['img' => 'assets/images/host.avif', 'tag' => 'Technology', 'title' => 'Hosting Companies', 'text' => 'Server notifications and payment reminders.'],
            ] as $use)
            <div class="col-lg-4 col-md-6">
                <div class="featured-imagebox featured-imagebox-post style3">
                    <div class="featured-thumbnail">
                        <img src="{{ asset_image($use['img']) }}" alt="{{ $use['title'] }}" loading="lazy">
                    </div>
                    <div class="featured-content">
                        <div class="post-header">
                            <div class="post-meta"><span class="prt-meta-line category">{{ $use['tag'] }}</span></div>
                            <div class="post-title featured-title"><h3>{{ $use['title'] }}</h3></div>
                        </div>
                        <p>{{ $use['text'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="prt-row sms-faq clearfix">
    <div class="container">
        <div class="row wow fadeInUp">
            <div class="col-lg-12">
                <div class="sms-head section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>FAQ</h2></div></div>
                    <div class="section-title"><h3 class="title">Frequently asked <span>questions</span></h3></div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center wow fadeInUp">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Can I send SMS to Bangladeshi numbers, including non-masked SMS?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. Our system supports Bangladeshi numbers and non-masked SMS. You can also send professional messages to your customers using your own brand name (for example, Bkash).
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Is API documentation available?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. You'll get detailed API documentation along with an integration guide and live examples.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</div>
