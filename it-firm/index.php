<?php
require __DIR__ . '/inc/site.php';

$c = content();
$g = $c['general'];
$year = date('Y');
$flash = $_GET['sent'] ?? '';
$v = fn ($file) => is_file(__DIR__ . '/' . $file) ? filemtime(__DIR__ . '/' . $file) : 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($g['site_title']) ?></title>
    <meta name="description" content="<?= e($g['meta_description']) ?>">
    <meta property="og:title" content="<?= e($g['site_title']) ?>">
    <meta property="og:description" content="<?= e($g['meta_description']) ?>">
    <link rel="shortcut icon" href="<?= url_attr($g['favicon']) ?>">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/swiper-bundle.min.css">
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <link rel="stylesheet" type="text/css" href="css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/flaticon_inqord.css">
    <link rel="stylesheet" type="text/css" href="css/themify-icons.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">
    <link rel="stylesheet" type="text/css" href="css/fontello.css">
    <link rel="stylesheet" type="text/css" href="css/aos.css">
    <link rel="stylesheet" type="text/css" href="css/wow.css">
    <link rel="stylesheet" type="text/css" href="css/slick.css">
    <link rel="stylesheet" type="text/css" href="css/prettyPhoto.css">
    <link rel="stylesheet" type="text/css" href="css/shortcodes.css">
    <link rel="stylesheet" type="text/css" href="css/main.css">
    <link rel="stylesheet" type="text/css" href="css/megamenu.css">
    <link rel="stylesheet" type="text/css" href="css/responsive.css">
    <style>
      :root {
        --base-skin: <?= color($g['color_skin'], '#0054df') ?>;
        --base-dark: <?= color($g['color_dark'], '#001746') ?>;
        --base-headingfont-color: <?= color($g['color_dark'], '#001746') ?>;
        --base-grey: <?= color($g['color_grey'], '#eff3fa') ?>;
      }
      .hero-section .hero-slide { position: relative; }
      .hero-section .hero-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
      }
      .hero-banner.slick-dotted {
        margin-bottom: 0;
      }
      .hero-banner .slick-dots {
        position: absolute !important;
        left: 50% !important;
        right: auto !important;
        bottom: 105px !important;
        transform: translateX(-50%);
        float: none !important;
        width: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        z-index: 5;
        list-style: none;
      }
      .hero-banner .slick-dots li {
        width: auto;
        height: auto;
        margin: 0 6px;
      }
      .hero-banner .slick-dots li button {
        width: 11px;
        height: 11px;
        padding: 0;
        top: 0;
        left: 0;
        border: 2px solid #ffffff;
        border-radius: 50%;
        background-color: transparent;
        opacity: 1;
        font-size: 0;
        line-height: 0;
        cursor: pointer;
        box-shadow: 0 0 0 1px rgba(0, 23, 70, 0.25);
      }
      .hero-banner .slick-dots li.slick-active button {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        border-color: #ffffff;
        background-color: #ffffff;
        opacity: 1;
      }
      .prt-header-style-01 #site-header-menu,
      .prt-header-style-01 #site-header-menu .container-fluid,
      .prt-header-style-01 .prt-stickable-header.fixed-header {
        background-color: var(--base-dark) !important;
      }
      @media (min-width: 1200px) {
        .prt-header-style-01 nav.main-menu ul.menu > li > a {
          color: #ffffff !important;
        }
      }
      .prt-header-style-01 #site-header-menu .site-navigation ul.menu > li > a:before {
        background-color: #ffffff;
      }
      .prt-header-style-01 .menubar-inner,
      .prt-header-style-01 .menubar-inner:after,
      .prt-header-style-01 .menubar-inner:before {
        background-color: #ffffff;
      }
      .prt-header-style-01 .header_extra .header_btn a:hover {
        background-color: #ffffff;
        border-color: #ffffff;
        color: var(--base-dark);
      }
      .site-branding img#logo-img { max-height: 46px; width: auto; }
      .footer-logo img { max-height: 46px; width: auto; }
      .hero-caption {
        position: absolute; inset: 0; display: flex; align-items: center; z-index: 2; pointer-events: none;
      }
      .hero-caption .container { pointer-events: auto; }
      .hero-caption-inner { max-width: 620px; color: #fff; }
      .hero-caption-inner .hero-sub {
        display: inline-block; font-size: 15px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase;
        padding: 6px 16px; border-radius: 30px; background: rgba(255, 255, 255, .14); margin-bottom: 18px;
      }
      .hero-caption-inner h1 { color: #fff; font-size: clamp(30px, 4.4vw, 62px); line-height: 1.12; font-weight: 700; margin-bottom: 28px; }
      .hero-caption-inner h1 span { color: #8fb8ff; }
      .service-imagebox img { width: 60px; height: 60px; object-fit: contain; }
      .prt-step-thumbnail img { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; }
      .featured-thumbnail img.border-rad_30 { aspect-ratio: 4 / 3; object-fit: cover; width: 100%; }
      .blog-section .featured-thumbnail img { aspect-ratio: 708 / 400; object-fit: cover; width: 100%; }
      .testimonial-img img, .prt-authorbox img { object-fit: cover; aspect-ratio: 1; }
      .about-section .prt-single-image-wrapper img { aspect-ratio: 526 / 550; object-fit: cover; object-position: center 25%; }
      .site-flash { position: fixed; left: 50%; top: 20px; transform: translateX(-50%); z-index: 100000; background: #1f8f4e; color: #fff; padding: 14px 22px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,.2); font-weight: 600; max-width: calc(100% - 32px); }
      .site-flash.err { background: #c0392b; }
      .wa-float { position: fixed; right: 20px; bottom: 90px; width: 54px; height: 54px; border-radius: 50%; background: #25d366; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 28px; z-index: 999; box-shadow: 0 8px 20px rgba(0,0,0,.2); }
      .wa-float:hover { color: #fff; transform: scale(1.06); }
      @media (max-width: 1199px) { .wa-float { bottom: 86px; right: 14px; } }
      @media (max-width: 767px) {
        .hero-caption-inner h1 { margin-bottom: 16px; }
        .hero-caption-inner .hero-sub { font-size: 12px; margin-bottom: 10px; }
        .hero-caption-inner .prt-btn { padding: 10px 20px; font-size: 14px; }
      }
    </style>
    <link rel="stylesheet" href="css/mobile.css?v=<?= $v('css/mobile.css') ?>">
  </head>
  <body>
    <?php if ($flash === '1'): ?>
      <div class="site-flash" id="siteFlash"><?= e($c['quote']['success']) ?></div>
    <?php elseif ($flash === 'sub'): ?>
      <div class="site-flash" id="siteFlash">Thanks for subscribing!</div>
    <?php elseif ($flash === '0'): ?>
      <div class="site-flash err" id="siteFlash">Please fill in the required fields and try again.</div>
    <?php endif; ?>

    <!-- Popup Overlay -->
    <div class="quotation--popup-overly"></div>
    <div class="quotation--popup-extra-header" id="quotation--popup">
      <div class="modal-content">
        <div class="container">
          <div class="row">
            <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
              <div class="prt-newslettercontent">
                <h3 class="prt-pop-quotationform-title"><?= e($c['quote']['title']) ?></h3>
                <p class="prt-pop-quotationform-details"><?= nl2br(e($c['quote']['text'])) ?></p>
              </div>
            </div>
            <div class="col-md-8 col-lg-8 col-sm-12 col-xs-12">
              <div class="popup-right">
                <form id="quotationForm" method="post" action="quote.php">
                  <input type="hidden" name="type" value="quote">
                  <input type="text" name="website_url_hp" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
                  <div class="form-step active">
                    <div class="row">
                      <div class="col-lg-12">
                        <p><label for="firstName">Your name *</label>
                          <input type="text" id="firstName" name="name" placeholder="Your name" required maxlength="100"></p>
                      </div>
                      <div class="col-lg-6">
                        <p><label for="your-number">Phone / WhatsApp *</label>
                          <input type="tel" id="your-number" name="phone" placeholder="01XXXXXXXXX" required maxlength="20"></p>
                      </div>
                      <div class="col-lg-6">
                        <p><label for="email">Your email</label>
                          <input type="email" id="email" name="email" placeholder="Your email address" maxlength="120"></p>
                      </div>
                      <div class="col-lg-12">
                        <p><label for="companyName">Company name</label>
                          <input type="text" id="companyName" name="company" placeholder="Your company" maxlength="120"></p>
                      </div>
                    </div>
                    <p><button type="button" class="next-btn">Next</button></p>
                  </div>
                  <div class="form-step">
                    <div class="row">
                      <div class="col-lg-12">
                        <p><label for="WebsiteName">Current website URL (if any)</label>
                          <input type="text" id="WebsiteName" name="website" placeholder="www.example.com" maxlength="200"></p>
                      </div>
                      <div class="col-lg-6">
                        <p><label for="services-required">Service required</label>
                          <select id="services-required" name="service">
                            <?php foreach (lines($c['quote']['services']) as $opt): ?>
                              <option><?= e($opt) ?></option>
                            <?php endforeach; ?>
                          </select></p>
                      </div>
                      <div class="col-lg-6">
                        <p><label for="budget">What is your budget?</label>
                          <select id="budget" name="budget">
                            <?php foreach (lines($c['quote']['budgets']) as $opt): ?>
                              <option><?= e($opt) ?></option>
                            <?php endforeach; ?>
                          </select></p>
                      </div>
                      <div class="col-lg-12">
                        <p><label for="project-start-time">Project start time</label>
                          <select id="project-start-time" name="start">
                            <option>Immediately</option>
                            <option>Within 1 month</option>
                            <option>1–3 months</option>
                            <option>Later</option>
                          </select></p>
                      </div>
                    </div>
                    <p>
                      <button type="button" class="prev-btn">Previous</button>
                      <button type="button" class="next-btn ml-10">Next</button>
                    </p>
                  </div>
                  <div class="form-step">
                    <p><label for="your-message">Tell us about your project</label>
                      <textarea id="your-message" name="message" cols="50" rows="5" maxlength="2000" placeholder="What do you need? Any deadline?"></textarea></p>
                    <p>
                      <button type="button" class="prev-btn">Previous</button>
                      <button type="submit" class="ml-10">Submit</button>
                    </p>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <span class="close-btn" id="closePopup" style="position: absolute; top: 10px; right: 20px; font-size: 28px; cursor: pointer;">&times;</span>
      </div>
    </div>

    <div class="page">
      <div class="min-box">
        <header id="masthead" class="header prt-header-style-01">
          <?php if ($g['show_topbar'] === '1'): ?>
          <div class="top_bar prt-topbar-wrapper text-base-white clearfix">
            <div class="container-fluid">
              <div class="row">
                <div class="col-lg-12">
                  <div class="d-flex flex-row align-items-center justify-content-start top_bar_border">
                    <?php if ($g['email'] !== ''): ?>
                    <div class="top_bar_contact_item">
                      <div class="top_bar_icon"><i class="flaticon-mail"></i></div>
                      <a href="mailto:<?= e($g['email']) ?>"><?= e($g['email']) ?></a>
                    </div>
                    <?php endif; ?>
                    <?php if ($g['address_short'] !== ''): ?>
                    <div class="top_bar_contact_item">
                      <div class="top_bar_icon"><i class="ti-location-pin"></i></div>
                      <?= e($g['address_short']) ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($g['phone'] !== ''): ?>
                    <div class="top_bar_contact_item">
                      <div class="top_bar_icon"><i class="flaticon-phone-call"></i></div>
                      <a href="tel:<?= e(preg_replace('/[^\d+]/', '', $g['phone'])) ?>"><?= e($g['phone']) ?></a>
                    </div>
                    <?php endif; ?>
                    <div class="top_bar_contact_item top_bar_social ms-auto">
                      <ul class="social-icons">
                        <?php foreach (['facebook' => 'flaticon-facebook', 'instagram' => 'flaticon-instagram', 'twitter' => 'flaticon-twitter', 'linkedin' => 'flaticon-linkedin'] as $net => $icon): ?>
                          <?php if (trim($g[$net]) !== ''): ?>
                          <li><a href="<?= url_attr($g[$net]) ?>" target="_blank" rel="noopener" aria-label="<?= $net ?>"><i class="<?= $icon ?>"></i></a></li>
                          <?php endif; ?>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php endif; ?>
          <div id="site-header-menu" class="site-header-menu prt-bgcolor-white">
            <div class="site-header-menu-inner prt-stickable-header">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="site-navigation d-flex flex-row">
                      <div class="site-branding me-auto">
                        <a class="home-link" href="./" rel="home">
                          <img id="logo-img" class="img-center" src="<?= url_attr($g['logo']) ?>" alt="<?= e($g['site_title']) ?>">
                        </a>
                      </div>
                      <div class="btn-show-menu-mobile menubar menubar--squeeze">
                        <span class="menubar-box"><span class="menubar-inner"></span></span>
                      </div>
                      <nav class="main-menu menu-mobile" id="menu">
                        <ul class="menu">
                          <?php foreach ($c['menu']['items'] as $i => $item): ?>
                            <li class="mega-menu-item<?= $i === 0 ? ' active' : '' ?>"><a href="<?= url_attr($item['url'] ?? '#') ?>" class="mega-menu-link"><?= e($item['label'] ?? '') ?></a></li>
                          <?php endforeach; ?>
                        </ul>
                      </nav>
                      <div class="header_extra d-flex flex-row align-items-center justify-content-end">
                        <div class="header_btn">
                          <a class="prt-btn" href="#" id="openQuotation"><?= e($g['quote_button']) ?></a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </header>

        <?php $hero = $c['hero']; if ($hero['enabled'] === '1' && $hero['slides']): ?>
        <div class="hero-section overflow-hidden" id="app-home">
          <div class="overflow-hidden hero-banner">
            <?php foreach ($hero['slides'] as $i => $slide): ?>
            <div class="hero-slide slide-<?= $i + 1 ?>">
              <img src="<?= url_attr($slide['image'] ?? '') ?>" alt="<?= plain($slide['title'] ?? '') ?>">
              <?php if (trim($slide['title'] ?? '') !== '' || trim($slide['subtitle'] ?? '') !== ''): ?>
              <div class="hero-caption">
                <div class="container">
                  <div class="hero-caption-inner">
                    <?php if (trim($slide['subtitle'] ?? '') !== ''): ?><span class="hero-sub"><?= e($slide['subtitle']) ?></span><?php endif; ?>
                    <?php if (trim($slide['title'] ?? '') !== ''): ?><h1><?= hl($slide['title']) ?></h1><?php endif; ?>
                    <?php if (trim($slide['button_text'] ?? '') !== ''): ?>
                      <a href="<?= url_attr($slide['button_link'] ?? '#') ?>" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor"><?= e($slide['button_text']) ?></a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <div class="site-main">
        <?php $a = $c['about']; if ($a['enabled'] === '1'): ?>
        <section class="prt-row about-section clearfix bg-base-grey" id="app-about">
          <div class="container">
            <div class="row wow fadeInUp">
              <?php foreach (array_slice($a['features'], 0, 3) as $i => $f): ?>
              <div class="col-lg-4 col-md-6 <?= $i === 0 ? 'res-991-mb-15' : ($i === 1 ? 'res-991-mb-15 res-767-mt-15' : 'res-991-mt-15 res-991-mb-30') ?>">
                <div class="featured-icon-box d-flex">
                  <div class="featured-icon"><i class="<?= e($f['icon'] ?? '') ?>"></i></div>
                  <div class="featured-content">
                    <div class="featured-title"><h2><?= e($f['title'] ?? '') ?></h2></div>
                    <div class="featured-dec"><p><?= e($f['text'] ?? '') ?></p></div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
            <div class="row wow fadeInUp">
              <div class="col-xl-5 col-lg-5 m-auto mt-0 mb-0 pr-22 res-1199-pr-15 text-center">
                <div class="prt-single-image-wrapper">
                  <img class="img-fluid border-rad_30" src="<?= url_attr($a['image']) ?>" alt="<?= plain($a['title']) ?>" width="526" height="550">
                </div>
              </div>
              <div class="col-xl-7 col-lg-7 m-auto mt-0 mb-0 res-991-mt-40 pl-30 res-1199-pl-15">
                <div class="about-content-wrap">
                  <div class="section-title-block">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2><?= e($a['subtitle']) ?></h2></div></div>
                    <div class="section-title"><h3 class="title"><?= hl($a['title']) ?></h3></div>
                    <div class="section-desc"><p class="m-0"><?= nl2br(e($a['text'])) ?></p></div>
                  </div>
                  <div class="about-featured-section pt-50 res-991-pt-30">
                    <div class="row">
                      <div class="col-xl-5 col-lg-6 col-md-5">
                        <div class="about-featured-icon-box">
                          <?php foreach ($a['points'] as $i => $p): ?>
                          <div class="about-featured-icon-box-inner d-flex<?= $i ? ' pt-20' : '' ?>">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content">
                              <div class="about-featured-title">
                                <h4><?= e($p['title'] ?? '') ?></h4>
                                <p class="m-0"><?= e($p['text'] ?? '') ?></p>
                              </div>
                            </div>
                          </div>
                          <?php endforeach; ?>
                        </div>
                      </div>
                      <div class="col-xl-7 col-lg-6 col-md-7 position-relative res-767-pt-30">
                        <div class="prt-featured-icon-box">
                          <div class="prt-featured-icon-box-inner">
                            <div class="prt-iconbox-wrapper">
                              <div class="prt-subheading"><h3><?= e($a['call_title']) ?></h3></div>
                              <div class="prt-iconbox-inner d-flex pr-20 res-480-p-0">
                                <div class="prt-iconbox-icon pr-20 res-480-p-0">
                                  <div class="prt-box-icon"><i class="flaticon-phone"></i></div>
                                </div>
                                <div class="prt-iconbox-heading">
                                  <div class="prt-contact-info"><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $a['call_phone'])) ?>"><?= e($a['call_phone']) ?></a></div>
                                  <div class="prt-content-wrapper"><p class="m-0"><?= e($a['call_note']) ?></p></div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="about-img-overly"><img src="images/single-img-4.png" alt=""></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <?php endif; ?>

        <?php $s = $c['services']; if ($s['enabled'] === '1'): ?>
        <section class="prt-row service-section position-relative clearfix" id="app-services">
          <div class="container">
            <div class="row wow fadeInUp">
              <div class="col-lg-12 m-auto">
                <div class="service-section-title pb-20">
                  <div class="section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2><?= e($s['subtitle']) ?></h2></div></div>
                    <div class="section-title"><h3 class="title"><?= hl($s['title']) ?></h3></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row pb-20 res-991-pb-30 res-575-p-0">
              <?php foreach ($s['items'] as $item): ?>
              <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="service-icon-box mb-30">
                  <div class="service-iconbox-inner">
                    <div class="service-imagebox"><img class="img-fluid" src="<?= url_attr($item['image'] ?? '') ?>" alt=""></div>
                    <div class="service-content-box pl-30 res-991-pl-20">
                      <div class="service-title"><h3><a href="<?= url_attr($item['link'] ?? '#') ?>"><?= e($item['title'] ?? '') ?></a></h3></div>
                      <div class="service-des"><p><?= e($item['text'] ?? '') ?></p></div>
                      <div class="prt-bottom-buttonbox"><a href="<?= url_attr($item['link'] ?? '#') ?>">Read more</a></div>
                    </div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
            <?php if (trim($s['bottom_text']) !== ''): ?>
            <div class="row wow fadeInUp">
              <div class="col-lg-12">
                <div class="prt-service-widget-title">
                  <h3 class="m-0"><?= e($s['bottom_text']) ?> <a href="<?= url_attr($s['bottom_link']) ?>"><?= e($s['bottom_link_text']) ?></a></h3>
                </div>
              </div>
            </div>
            <?php endif; ?>
          </div>
        </section>
        <?php endif; ?>

        <?php $cl = $c['clients']; if ($cl['enabled'] === '1'): ?>
        <section class="prt-row client-section bg-base-white clearfix">
          <div class="prt-client-overly1"></div>
          <div class="container-fluid pl-100 pr-100 res-1199-pr-15 res-1199-pl-15">
            <div class="row wow fadeInUp">
              <div class="col-lg-9"></div>
              <div class="col-lg-3">
                <div class="client-reviewbox">
                  <div class="client-verify-logo mb-15"><img class="img-fluid" src="images/verify.png" alt=""></div>
                  <div class="client-rating-star mb-10"><img class="img-fluid" src="images/star.png" alt=""></div>
                  <div class="client-review-text"><h2 class="m-0"><?= e($cl['review_title']) ?></h2></div>
                  <div class="about-img-overly"><img src="images/single-img-4.png" alt=""></div>
                </div>
              </div>
            </div>
            <div class="client-section-wrapper spacing-1 wow fadeInUp position-relative">
              <div class="prt-client-overly"></div>
              <div class="row">
                <div class="col-xl-6 col-lg-12">
                  <div class="client-title-box d-flex">
                    <div class="prt-client-icon-box pr-15"><i class="flaticon-award"></i></div>
                    <div class="prt-client-content-box">
                      <div class="prt-section-title"><h2><?= e($cl['title']) ?></h2></div>
                      <div class="prt-client-desc"><p><?= nl2br(e($cl['text'])) ?></p></div>
                      <a href="<?= url_attr($cl['button_link']) ?>" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-transparentcolor"><?= e($cl['button_text']) ?></a>
                    </div>
                  </div>
                </div>
                <div class="col-xl-6 col-lg-12 res-1199-mt-30">
                  <div class="client-title"><h3><?= e($cl['brands_title']) ?></h3></div>
                  <div class="row mt-30">
                    <?php foreach ($cl['logos'] as $i => $logo): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mb-20">
                      <div class="client-box-main<?= $i === 0 ? ' style1' : '' ?>">
                        <div class="client-box">
                          <div class="client-thumbnail">
                            <a href="<?= url_attr($logo['link'] ?? '#') ?>"><img width="141" height="31" class="img-fluid" src="<?= url_attr($logo['image'] ?? '') ?>" alt="client logo"></a>
                          </div>
                        </div>
                      </div>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <?php endif; ?>

        <?php $p = $c['process']; if ($p['enabled'] === '1'): ?>
        <section class="prt-row step-section bg-base-grey clearfix">
          <div class="prt-step-overly"></div>
          <div class="container">
            <div class="row wow fadeInUp">
              <div class="col-lg-6">
                <div class="step-section-title">
                  <div class="section-title-block">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2><?= e($p['subtitle']) ?></h2></div></div>
                    <div class="section-title"><h3 class="title"><?= hl($p['title']) ?></h3></div>
                    <div class="step-desc pb-15"><p><?= nl2br(e($p['text'])) ?></p></div>
                    <div class="step-btn">
                      <a href="<?= url_attr($p['button_link']) ?>" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor"><?= e($p['button_text']) ?></a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 pl-95 res-991-pl-15 res-1199-pl-50 res-991-mt-50 m-auto mt-0 mb-0">
                <div class="row">
                  <?php $stepCount = count($p['steps']); foreach ($p['steps'] as $i => $step):
                      $offset = $i % 2 === 0 ? 'ml-120 res-1199-ml-50 res-991-ml-0 ' : '';
                      $spacing = $i < $stepCount - 1 ? 'mb-50 res-991-mb-30 ' : '';
                  ?>
                  <div class="col-lg-12 col-md-6 col-sm-12<?= $i < $stepCount - 1 ? ' res-991-mb-10' : '' ?>">
                    <div class="step-content-box">
                      <div class="prt-stepbox <?= $offset . $spacing ?>res-991-ml-20">
                        <div class="prt-stepbox-content">
                          <div class="prt-left-content-box pr-20">
                            <div class="process-num"><span class="number"></span></div>
                            <div class="prt-step-thumbnail"><img class="img-fluid" src="<?= url_attr($step['image'] ?? '') ?>" alt=""></div>
                          </div>
                          <div class="prt-step-content-box">
                            <div class="prt-box-title"><h2><?= e($step['title'] ?? '') ?></h2></div>
                            <div class="prt-step-desc"><p><?= nl2br(e($step['text'] ?? '')) ?></p></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </section>
        <?php endif; ?>

        <?php $marquee = lines($p['marquee']); if ($marquee): ?>
        <div class="prt-row padding_zero-section bg-base-skin overflow-hidden clearfix">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-12 p-0">
                <div class="marquee-block overflow-hidden">
                  <div class="marquee">
                    <div class="marquee-content">
                      <?php for ($r = 0; $r < 5; $r++): foreach ($marquee as $text): ?>
                        <div class="marquee-text"><?= e($text) ?></div>
                      <?php endforeach; endfor; ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <?php $pr = $c['projects']; if ($pr['enabled'] === '1' && $pr['items']): ?>
        <section class="prt-row portfolio-section bg-base-dark clearfix" id="app-work">
          <div class="container-fluid wow fadeInUp">
            <div class="row">
              <div class="col-lg-12 m-auto">
                <div class="portfolio-section-title pb-20 res-991-pb-15">
                  <div class="section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2 class="text-white"><?= e($pr['subtitle']) ?></h2></div></div>
                    <div class="section-title"><h3 class="title text-white"><?= str_replace('<span>', '<span class="text-white">', hl($pr['title'])) ?></h3></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row pl-100 pr-100 res-991-p-0 res-991-pl-15 res-991-pr-15 slick_slider mr_30 ml_30 res-991-ml_15 res-991-mr_15"
              data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows":false, "dots":false, "autoplay":true, "infinite":true, "responsive": [{"breakpoint":1199,"settings":{"slidesToShow": 2,"arrows":false,"autoplay":false}}, {"breakpoint":778,"settings":{"slidesToShow": 2,"arrows":false}}, {"breakpoint":611,"settings":{"slidesToShow": 1}}]}'>
              <?php foreach ($pr['items'] as $item): ?>
              <div class="prt-box-col-wrapper col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <div class="prt-featured-postbox style1">
                  <div class="prt-featured-post-item">
                    <div class="featured-thumbnail">
                      <a href="<?= url_attr($item['link'] ?? '#') ?>"><img class="img-fluid border-rad_30" src="<?= url_attr($item['image'] ?? '') ?>" alt="<?= plain($item['title'] ?? '') ?>" loading="lazy"></a>
                    </div>
                    <div class="prt-featured-overly">
                      <div class="prt-featured-content-box">
                        <div class="prt-featured-category"><p><?= e($item['category'] ?? '') ?></p></div>
                        <div class="prt-featured-title"><a href="<?= url_attr($item['link'] ?? '#') ?>"><h3><?= e($item['title'] ?? '') ?></h3></a></div>
                      </div>
                      <div class="prt-featured-readmore-btn">
                        <a href="<?= url_attr($item['link'] ?? '#') ?>"><i class="flaticon-right"></i>Read more</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <?php endif; ?>

        <?php $t = $c['testimonials']; if ($t['enabled'] === '1' && $t['items']): ?>
        <section class="prt-row testimonial-section clearfix" id="app-testimonial">
          <div class="container wow fadeInUp">
            <div class="row align-items-end">
              <div class="col-lg-7">
                <div class="testimonial-section-title">
                  <div class="section-title-block">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2><?= e($t['subtitle']) ?></h2></div></div>
                    <div class="section-title"><h3 class="title"><?= hl($t['title']) ?></h3></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="prt-section-desc pb-10"><p class="text-base-dark"><?= nl2br(e($t['text'])) ?></p></div>
              </div>
            </div>
            <div class="row pt-35 res-991-pt-0 align-items-center">
              <div class="col-lg-2">
                <div class="logo-icon"><img width="88" height="18" class="img-fluid" src="images/review-logo.png" alt=""></div>
                <div class="rating-img mt-5"><img width="78" height="13" class="img-fluid" src="images/rating.png" alt=""></div>
                <div class="title-text"><h2><?= e($t['score']) ?></h2></div>
              </div>
              <div class="col-lg-10">
                <div class="row slick_slider"
                  data-slick='{"slidesToShow": 2, "slidesToScroll": 1, "arrows":true, "autoplay":false, "infinite":true, "responsive": [{"breakpoint":992,"settings":{"slidesToShow": 2}}, {"breakpoint":575,"settings":{"slidesToShow": 1}}]}'>
                  <?php foreach ($t['items'] as $item): ?>
                  <div class="testimonials">
                    <div class="testimonials-inner-item">
                      <div class="testimonial-content">
                        <blockquote>“<?= e($item['quote'] ?? '') ?>”</blockquote>
                        <div class="testimonial-avatar">
                          <div class="testimonial-img pr-15"><img width="150" height="150" class="img-fluid" src="<?= url_attr($item['photo'] ?? '') ?>" alt="<?= e($item['name'] ?? '') ?>"></div>
                          <div class="testimonial-caption">
                            <h3><?= e($item['name'] ?? '') ?></h3>
                            <label><?= e($item['role'] ?? '') ?></label>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </section>
        <?php endif; ?>

        <?php $cta = $c['cta']; if ($cta['enabled'] === '1'): ?>
        <section class="prt-row cta-section bg-img1 clearfix">
          <div class="container wow fadeInUp">
            <div class="row">
              <div class="col-lg-12">
                <div class="section-big-title"><h2><?= hl($cta['title']) ?></h2></div>
                <div class="row pb-50 res-991-pb-30">
                  <?php foreach (array_slice($cta['features'], 0, 3) as $i => $f):
                      $cls = ['col-lg-4 col-md-6 col-sm-12 res-991-mb-20 pr-0 res-1199-pr-15', 'col-lg-4 col-md-6 col-sm-12 pl-0 ml_55 res-1199-m-0 res-1199-pl-15 res-767-mb-20 res-767-ml-0', 'col-lg-4 col-md-6 col-sm-12 res-767-mb-20'][$i];
                  ?>
                  <div class="<?= $cls ?>">
                    <div class="prt-featured-icon-box-wrap">
                      <div class="prt-featured-icon-box-icon">
                        <div class="prt-featured-icon"><i class="<?= e($f['icon'] ?? '') ?>"></i></div>
                        <div class="prt-featured-content"><div class="prt-featured-title"><h4><?= e($f['title'] ?? '') ?></h4></div></div>
                      </div>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
                <div class="cta-btn">
                  <?php if (trim($cta['button1_text']) !== ''): ?>
                  <a href="<?= url_attr($cta['button1_link']) ?>" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor mr-20"><?= e($cta['button1_text']) ?></a>
                  <?php endif; ?>
                  <?php if (trim($cta['button2_text']) !== ''): ?>
                  <a href="<?= url_attr($cta['button2_link']) ?>" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-transparentcolor"><?= e($cta['button2_text']) ?></a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </section>
        <?php endif; ?>

        <?php $b = $c['blog']; if ($b['enabled'] === '1' && $b['items']): ?>
        <section class="prt-row blog-section style1 bg-base-grey position-relative clearfix" id="app-blog">
          <div class="container wow fadeInUp">
            <div class="row">
              <div class="col-lg-12 m-auto">
                <div class="blog-section-title">
                  <div class="section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2><?= e($b['subtitle']) ?></h2></div></div>
                    <div class="section-title"><h3 class="title"><?= hl($b['title']) ?></h3></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row slick_slider"
              data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows":false, "dots":false, "autoplay":true, "infinite":true, "responsive": [{"breakpoint":1199,"settings":{"slidesToShow": 2,"arrows":false,"autoplay":false}}, {"breakpoint":778,"settings":{"slidesToShow": 2,"arrows":false}}, {"breakpoint":611,"settings":{"slidesToShow": 1}}]}'>
              <?php foreach ($b['items'] as $post): $cats = array_filter(array_map('trim', explode(',', $post['categories'] ?? ''))); ?>
              <div class="col-lg-4">
                <div class="featured-imagebox featured-imagebox-post style3">
                  <div class="prt-authorbox">
                    <img decoding="async" src="<?= url_attr($post['author_photo'] ?? '') ?>" width="100" height="100" alt="<?= e($post['author'] ?? '') ?>" class="avatar avatar-100 photo">
                    <div class="prt-user-name">
                      <span class="prt-user prt-user-name-box"> By <span class="prt-author"><?= e($post['author'] ?? '') ?></span></span>
                      <div class="post-time-ago"><?= e($post['time'] ?? '') ?></div>
                    </div>
                  </div>
                  <div class="featured-thumbnail">
                    <a href="<?= url_attr($post['link'] ?? '#') ?>"><img width="708" height="400" class="img-fluid border-rad_15" src="<?= url_attr($post['image'] ?? '') ?>" alt="" loading="lazy"></a>
                    <div class="prt-btn-waprre"><a href="<?= url_attr($post['link'] ?? '#') ?>" aria-label="Read"></a></div>
                  </div>
                  <div class="featured-content">
                    <div class="post-header">
                      <div class="post-meta">
                        <?php foreach ($cats as $ci => $cat): ?>
                        <span class="prt-meta-line category"><a href="<?= url_attr($post['link'] ?? '#') ?>"><?= e($cat) ?><?= $ci < count($cats) - 1 ? ',' : '' ?></a></span>
                        <?php endforeach; ?>
                      </div>
                      <div class="post-title featured-title"><h3><a href="<?= url_attr($post['link'] ?? '#') ?>"><?= e($post['title'] ?? '') ?></a></h3></div>
                    </div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <?php endif; ?>
      </div>

      <?php $f = $c['footer']; ?>
      <footer id="contact-us" class="footer widget-footer clearfix bg-base-grey">
        <div class="first-footer bg-base-dark">
          <div class="container">
            <div class="widget-footer-form-block bg-base-skin prt-textcolor-white">
              <div class="widget-footer-box-wrap row align-items-center">
                <div class="col-lg-6">
                  <div class="widget-footer-content">
                    <div class="widget-footer-content-inner">
                      <div class="widget-pre-title"><h2><?= e($f['newsletter_pre']) ?></h2></div>
                      <div class="widget-section-title"><h3><?= e($f['newsletter_title']) ?></h3></div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6 col-md-7 res-991-mt-20">
                  <div class="widget-form">
                    <form id="subscribe-form" class="newsletter-form" method="post" action="quote.php">
                      <input type="hidden" name="type" value="newsletter">
                      <input type="text" name="website_url_hp" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
                      <div class="mailchimp-inputbox clearfix" id="subscribe-content">
                        <input type="email" name="email" placeholder="Email address.." required maxlength="120">
                        <p class="form-submit">
                          <button class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill" type="submit"><?= e($f['newsletter_button']) ?></button>
                        </p>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="section-footer bg-base-dark">
          <div class="container">
            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3 widget-area">
                <div class="widget widget_text clearfix footer-widget-box">
                  <div class="footer-logo pb-15"><img src="<?= url_attr($g['footer_logo']) ?>" alt="<?= e($g['site_title']) ?>"></div>
                  <div class="textwidget widget-text footer-widget-box">
                    <?= nl2br(e($f['about'])) ?>
                    <div class="social-icons social-hover">
                      <ul class="list-inline mb-0">
                        <?php foreach (['facebook' => 'fa fa-facebook', 'instagram' => 'fa fa-instagram', 'twitter' => 'flaticon-twitter', 'linkedin' => 'fa fa-linkedin'] as $net => $icon): ?>
                          <?php if (trim($g[$net]) !== ''): ?>
                          <li class="social-<?= $net ?>"><a class="tooltip-top" target="_blank" rel="noopener" href="<?= url_attr($g[$net]) ?>" aria-label="<?= $net ?>"><i class="<?= $icon ?>" aria-hidden="true"></i></a></li>
                          <?php endif; ?>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3 widget-area">
                <div class="widget widget_nav_menu clearfix footer-widget-box">
                  <h3 class="widget-title"><?= e($f['col1_title']) ?></h3>
                  <ul class="menu-footer-link style1">
                    <?php foreach (links($f['col1_links']) as $l): ?><li><a href="<?= url_attr($l['url']) ?>"><?= e($l['label']) ?></a></li><?php endforeach; ?>
                  </ul>
                </div>
              </div>
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-2 widget-area">
                <div class="widget widget_nav_menu menu-footer-community-menu clearfix footer-widget-box">
                  <h3 class="widget-title"><?= e($f['col2_title']) ?></h3>
                  <ul class="menu-footer-link">
                    <?php foreach (links($f['col2_links']) as $l): ?><li><a href="<?= url_attr($l['url']) ?>"><?= e($l['label']) ?></a></li><?php endforeach; ?>
                  </ul>
                </div>
              </div>
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 widget-area footer-widget-box">
                <div class="footer-contactbox">
                  <div class="prt-about-footer mb-45">
                    <h3 class="widget-title"><?= e($f['address_title']) ?></h3>
                    <p class="m-0"><?= nl2br(e($f['address'])) ?></p>
                  </div>
                  <h3 class="widget-title"><?= e($f['hours_title']) ?></h3>
                  <ul class="prt-contact-widget-detail pl-0">
                    <?php foreach (links($f['hours']) as $h): ?>
                    <li><span class="prt-contact-title"><?= e($h['label']) ?></span><span><?= e($h['url'] === '#' ? '' : $h['url']) ?></span></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="bottom-footer prt-textcolor-white bg-base-skin">
          <div class="container">
            <div class="row">
              <div class="col-lg-12">
                <div class="copyright">
                  <div class="cpy-text"><p class="mb-0 res-320-pb-30"><?= e(str_replace('{year}', $year, $f['copyright'])) ?></p></div>
                  <ul class="prt-list footer-nav-menu">
                    <?php foreach (links($f['legal_links']) as $l): ?><li><a href="<?= url_attr($l['url']) ?>"><?= e($l['label']) ?></a></li><?php endforeach; ?>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </footer>

      <a id="totop" href="#top"><i class="ti-arrow-up"></i></a>
    </div>

    <?php if ($g['show_whatsapp'] === '1' && preg_replace('/\D/', '', $g['whatsapp']) !== ''): ?>
    <a class="wa-float" href="https://wa.me/<?= e(preg_replace('/\D/', '', $g['whatsapp'])) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa fa-whatsapp"></i></a>
    <?php endif; ?>

    <nav class="app-tabbar" aria-label="Mobile app menu">
      <a href="#app-home" class="is-active"><i class="ti-home"></i><span>Home</span></a>
      <a href="#app-about"><i class="ti-user"></i><span>About</span></a>
      <a href="#app-services"><i class="ti-settings"></i><span>Services</span></a>
      <a href="#app-work"><i class="ti-briefcase"></i><span>Work</span></a>
      <a href="#contact-us"><i class="ti-email"></i><span>Contact</span></a>
    </nav>
    <script>
      (function () {
        var bar = document.querySelector(".app-tabbar");
        if (bar) {
          bar.addEventListener("click", function (event) {
            var link = event.target.closest("a");
            if (!link) return;
            var links = bar.querySelectorAll("a");
            for (var i = 0; i < links.length; i++) links[i].classList.remove("is-active");
            link.classList.add("is-active");
          });
        }
        var flash = document.getElementById("siteFlash");
        if (flash) {
          setTimeout(function () { flash.style.display = "none"; }, 5000);
          if (window.history.replaceState) window.history.replaceState(null, "", window.location.pathname);
        }
      })();
    </script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/jquery-migrate-3.4.1.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/nouislider.min.js"></script>
    <script src="js/swiper-bundle.min.js"></script>
    <script src="js/Scrolltrigger.js"></script>
    <script src="js/Splittext.js"></script>
    <script src="js/cursor.js"></script>
    <script src="js/gsap.min.js"></script>
    <script src="js/jquery-validate.js"></script>
    <script src="js/jquery.prettyPhoto.js"></script>
    <script src="js/slick.min.js"></script>
    <script src="js/jquery-waypoints.js"></script>
    <script src="js/numinate.min.js"></script>
    <script src="js/smoothscroll.js"></script>
    <script src="js/imagesloaded.min.js"></script>
    <script src="js/jquery-isotope.js"></script>
    <script src="js/circle-progress.min.js"></script>
    <script src="js/main.js?v=2"></script>
    <script src="js/aos.js"></script>
    <script src="js/wow.min.js"></script>
    <script>
      new WOW().init();
      AOS.init({ offset: 0, duration: 400, delay: 0, once: true });
    </script>
  </body>
</html>
