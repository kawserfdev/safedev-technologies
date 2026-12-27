@php
    $iq ??= app(\App\Services\InqordHomeContent::class);
    $c ??= $iq->all();
    $g ??= $c['general'];
    $ia ??= fn ($path) => url('assets/inqord/' . $path);
@endphp
    @foreach (['bootstrap.min', 'swiper-bundle.min', 'animate', 'all.min', 'flaticon_inqord', 'themify-icons', 'font-awesome', 'fontello', 'aos', 'wow', 'slick', 'prettyPhoto', 'shortcodes', 'main', 'megamenu', 'responsive'] as $css)
    <link rel="stylesheet" type="text/css" href="{{ $ia('css/'.$css.'.css') }}">
    @endforeach
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap">
    <style>
      :root {
        --base-bodyfont: "Inter Tight", "Hind Siliguri", sans-serif;
        --base-headingfont: "Inter Tight", "Hind Siliguri", sans-serif;
        --base-skin: {{ $iq->color($g['color_skin'], '#fec418') }};
        --base-skin-ink: #946600;
        --base-skin-ink-hover: #734f00;
        --base-dark: {{ $iq->color($g['color_dark'], '#1e1e1e') }};
        --base-headingfont-color: {{ $iq->color($g['color_dark'], '#1e1e1e') }};
        --base-grey: {{ $iq->color($g['color_grey'], '#f7f5ef') }};
        --primary-ink: #946600;
      }
      .hero-section .hero-slide img { width: 100%; height: 100%; object-fit: cover; display: block; }
      .hero-banner.slick-dotted { margin-bottom: 0; }
      .hero-banner .slick-dots {
        position: absolute !important; left: 50% !important; right: auto !important; bottom: 105px !important;
        transform: translateX(-50%); float: none !important; width: auto !important; margin: 0 !important; padding: 0 !important;
        border: 0 !important; background: transparent !important; box-shadow: none !important;
        display: flex !important; align-items: center; justify-content: center; z-index: 5; list-style: none;
      }
      .hero-banner .slick-dots li { width: auto; height: auto; margin: 0 6px; }
      .hero-banner .slick-dots li button {
        width: 11px; height: 11px; padding: 0; top: 0; left: 0; border: 2px solid #ffffff; border-radius: 50%;
        background-color: transparent; opacity: 1; font-size: 0; line-height: 0; cursor: pointer; box-shadow: 0 0 0 1px rgba(30, 30, 30, 0.35);
      }
      .hero-banner .slick-dots li.slick-active button { width: 11px; height: 11px; border-radius: 50%; border-color: #ffffff; background-color: #ffffff; opacity: 1; }
      .prt-header-style-01 #site-header-menu,
      .prt-header-style-01 #site-header-menu .container-fluid,
      .prt-header-style-01 .prt-stickable-header.fixed-header { background-color: var(--base-dark) !important; }
      @media (min-width: 1200px) {
        .prt-header-style-01 nav.main-menu ul.menu > li > a { color: #ffffff !important; }
      }
      .prt-header-style-01 #site-header-menu .site-navigation ul.menu > li > a:before { background-color: #ffffff; }
      .prt-header-style-01 .menubar-inner,
      .prt-header-style-01 .menubar-inner:after,
      .prt-header-style-01 .menubar-inner:before { background-color: #ffffff; }
      .prt-header-style-01 .header_extra .header_btn a { background-color: var(--base-skin); border-color: var(--base-skin); color: var(--base-dark); font-weight: 600; }
      .prt-header-style-01 .header_extra .header_btn a:hover { background-color: #ffffff; border-color: #ffffff; color: var(--base-dark); }
      .prt-header-style-01 .site-branding .brand-wordmark,
      .footer-logo .brand-wordmark { color: #ffffff; font-weight: 700; font-size: 1.15rem; letter-spacing: -0.02em; white-space: nowrap; }
      .prt-header-style-01 .site-branding #logo-img,
      .footer-logo img { border-radius: 10px; }

      /* Contrast & brand polish for SafeDev Technologies gold (#fec418) + charcoal (#1e1e1e) */
      .top_bar.prt-topbar-wrapper,
      .top_bar.prt-topbar-wrapper > .container-fluid { background-color: #141414 !important; background-image: none !important; color: #f5f5f5 !important; }
      .top_bar.prt-topbar-wrapper { border-bottom: 1px solid rgba(254, 196, 24, 0.22); }
      .top_bar.prt-topbar-wrapper .top_bar_border { border-color: rgba(255, 255, 255, 0.12) !important; }
      .top_bar.prt-topbar-wrapper .top_bar_contact_item,
      .top_bar.prt-topbar-wrapper .top_bar_contact_item a,
      .top_bar.prt-topbar-wrapper .lang-switch a,
      .top_bar.prt-topbar-wrapper .lang-switch span { color: #f5f5f5 !important; }
      .top_bar.prt-topbar-wrapper .top_bar_icon i { color: var(--base-skin) !important; }
      .top_bar.prt-topbar-wrapper .social-icons li a { color: #e5e7eb !important; }
      .top_bar.prt-topbar-wrapper .social-icons li a:hover,
      .top_bar.prt-topbar-wrapper .top_bar_contact_item a:hover,
      .top_bar.prt-topbar-wrapper .lang-switch a:hover { color: var(--base-skin) !important; }
      .prt-btn.prt-btn-style-fill.prt-btn-color-skincolor { color: var(--base-dark) !important; font-weight: 600; }
      .prt-btn.prt-btn-style-fill.prt-btn-color-skincolor:hover { background-color: var(--base-dark) !important; border-color: var(--base-dark) !important; color: #ffffff !important; }
      .prt-btn.prt-btn-style-fill.prt-btn-color-whitecolor { color: var(--base-dark) !important; }
      .bg-base-skin,
      .bg-base-skin.text-base-white,
      .bg-base-skin h1, .bg-base-skin h2, .bg-base-skin h3, .bg-base-skin h4, .bg-base-skin h5, .bg-base-skin h6,
      .bg-base-skin p, .bg-base-skin a:not(.prt-btn),
      .widget-footer-form-block .widget-section-title h3,
      .bg-base-skin .marquee-text { color: var(--base-dark) !important; }
      .padding_zero-section.bg-base-skin .marquee-text:before { background: var(--base-dark) !important; }
      .widget-footer-form-block .widget-pre-title h2 { color: rgba(30, 30, 30, 0.8) !important; }
      .widget-footer-form-block .mailchimp-inputbox .form-submit button { background-color: var(--base-dark) !important; border-color: var(--base-dark) !important; color: #ffffff !important; }
      .widget-footer-form-block .mailchimp-inputbox .form-submit button:hover { background-color: #111111 !important; color: var(--base-skin) !important; }
      .about-section .featured-icon-box .featured-icon i,
      .featured-icon-box:not(.style4) .featured-icon i { color: var(--base-dark) !important; }
      .about-section .featured-icon-box:hover .featured-icon i,
      .featured-icon-box:not(.style4):hover .featured-icon i { color: var(--base-skin) !important; }
      .section-title-block .subtitle-wrapper .subtitle :before { color: var(--base-skin-ink); }
      .prt-service-widget-title h3 a { color: var(--base-skin-ink) !important; font-weight: 600; }
      .prt-service-widget-title h3 a:hover,
      .prt-bottom-buttonbox a:hover,
      .service-title h3 a:hover { color: var(--base-dark) !important; }
      .client-section-wrapper { background-color: #1e1e1e; }
      .client-section-wrapper .prt-client-overly { background: linear-gradient(105deg, rgba(20, 20, 20, 0.96) 0%, rgba(30, 30, 30, 0.90) 58%, rgba(148, 102, 0, 0.88) 100%) !important; }
      #totop.top-visible i { color: var(--base-dark) !important; }
      .text-base-skin { color: var(--base-skin-ink); }
      ::selection { background: var(--base-skin); color: var(--base-dark); }
      .wow { visibility: visible !important; }
      .page:not(:has(.hero-section)) .about-section .featured-icon-box { margin-top: 0 !important; margin-bottom: 30px; }
      .footer .social-icons li > a i,
      .footer .social-icons li > a i.fa.fa-facebook,
      .footer .social-icons li > a i.fa.fa-instagram,
      .footer .social-icons li > a i.flaticon-twitter,
      .footer .social-icons li > a i.ti-pinterest {
        background: #2b2b2b !important;
        color: #ffffff !important;
        border: 1px solid rgba(254, 196, 24, 0.25);
        transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
      }
      .footer .social-icons li > a:hover i,
      .footer .social-icons li > a:hover i.fa.fa-facebook,
      .footer .social-icons li > a:hover i.fa.fa-instagram,
      .footer .social-icons li > a:hover i.flaticon-twitter,
      .footer .social-icons li > a:hover i.ti-pinterest {
        background: var(--base-skin) !important;
        color: var(--base-dark) !important;
        border-color: var(--base-skin);
      }

      .hero-section.has-captions .hero-slide { position: relative; }
      .hero-section.has-captions .hero-slide::after {
        content: ""; position: absolute; inset: 0; z-index: 1; pointer-events: none;
        background: linear-gradient(95deg, rgba(16, 16, 16, 0.88) 0%, rgba(24, 24, 24, 0.72) 52%, rgba(30, 30, 30, 0.35) 100%);
      }
      .hero-caption { position: absolute; inset: 0; display: flex; align-items: center; z-index: 2; padding: 120px 0 140px; }
      .hero-picture { display: contents; }
      .hero-caption > .container { width: 100%; }
      @media (min-width: 1200px) { .hero-caption > .container { max-width: none; padding: 0 100px; } }
      .hero-caption-inner { max-width: 660px; color: #fff; }
      .hero-caption-inner .hero-sub { display: inline-block; font-size: 14px; font-weight: 600; padding: 6px 16px; border-radius: 30px; background: rgba(254, 196, 24, 0.16); border: 1px solid rgba(254, 196, 24, 0.35); color: #fec418; margin-bottom: 18px; }
      .section-title h3 span { color: var(--base-skin-ink); }
      .portfolio-section .section-title h3 span { color: var(--base-skin); }
      .hero-caption-inner h1, .hero-caption-inner h2 { color: #fff; font-size: clamp(28px, 4vw, 58px); line-height: 1.15; font-weight: 700; margin-bottom: 26px; }
      .hero-caption-inner h1 span, .hero-caption-inner h2 span { color: var(--base-skin); }
      .hero-caption-inner h1:has(+ .hero-text), .hero-caption-inner h2:has(+ .hero-text) { margin-bottom: 16px; }
      .hero-caption-inner .hero-text { color: rgba(255,255,255,.85); font-size: 17px; line-height: 1.7; margin-bottom: 30px; max-width: 540px; }
      .hero-btns { display: flex; flex-wrap: wrap; gap: 14px; align-items: center; }
      .hero-btn-outline { display: inline-block; padding: 13px 30px; border: 2px solid rgba(255,255,255,.75); border-radius: 50px; color: #fff; font-weight: 600; font-size: 15px; transition: .25s; }
      .hero-btn-outline:hover { background: #fff; color: var(--base-dark); border-color: #fff; }
      .lang-switch { display: flex; align-items: center; gap: 6px; margin-right: 18px; }
      .lang-switch a { color: inherit; }
      .subscribe-msg { margin: 10px 0 0; font-weight: 600; min-height: 1em; }
      .site-flash { position: fixed; left: 50%; top: 20px; transform: translateX(-50%); z-index: 100000; background: #1f8f4e; color: #fff; padding: 14px 22px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,.2); font-weight: 600; max-width: calc(100% - 32px); }
      .site-flash.err { background: #c0392b; }
      iframe.goog-te-banner-frame, .goog-te-banner-frame, .skiptranslate, .goog-tooltip,
      iframe[id=":1.container"], .VIpgJd-ZVi9od-ORHb-OEVmcd, .VIpgJd-ZVi9od-aZ2wEe-wOHMyf, #goog-gt-tt, .VIpgJd-yAWNEb-L7lbkb { display: none !important; }
      .VIpgJd-yAWNEb-VIpgJd-fmcmS-sn54Q { background: none !important; box-shadow: none !important; }
      body { top: 0 !important; }
    </style>
    <link rel="stylesheet" href="{{ $ia('css/mobile.css') }}?v={{ @filemtime($iq->assetDir() . '/css/mobile.css') ?: 6 }}">
    @php $px = fn ($v, $d) => max(20, min(150, (int) $v ?: $d)); @endphp
    <style>
      .prt-header-style-01 .site-branding #logo-img { max-width: none !important; width: auto !important; height: {{ $px($g['logo_height'], 60) }}px !important; max-height: none !important; }
      .footer-logo img { max-width: 100%; width: auto; height: {{ $px($g['footer_logo_height'], 60) }}px; max-height: none; }
      @media (max-width: 1199px) {
        .prt-header-style-01 .site-branding #logo-img { height: {{ $px($g['logo_height_mobile'], 42) }}px !important; max-width: 46vw !important; object-fit: contain; object-position: left center; }
      }
    </style>
    @include('partial.front.tracking-head')
