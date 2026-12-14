@php
    $iq = app(\App\Services\InqordHomeContent::class);
    $c = $iq->all();
    $g = $c['general'];
    $ia = fn ($path) => url('assets/inqord/' . $path);
    $hasCaptions = collect($c['hero']['slides'])->contains(fn ($s) => trim(($s['title'] ?? '') . ($s['subtitle'] ?? '') . ($s['text'] ?? '') . ($s['button_text'] ?? '')) !== '');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords" content="{{ $g['meta_keywords'] }}">
    <meta name="description" content="{{ $g['meta_description'] }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $g['site_title'] }}</title>
    <meta property="og:title" content="{{ $g['site_title'] }}">
    <meta property="og:description" content="{{ $g['meta_description'] }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="shortcut icon" href="{{ $iq->img($g['favicon']) }}">
    @include('frontend.partials.inqord-head')
</head>
<body>
    @include('frontend.partials.inqord-popup')
    <div class="page">
      <div class="min-box">
        @include('frontend.partials.inqord-header')

        @php $hero = $c['hero']; @endphp
        @if ($hero['enabled'] === '1' && $hero['slides'])
        <div class="hero-section overflow-hidden {{ $hasCaptions ? 'has-captions' : '' }}" id="app-home">
          <div class="overflow-hidden hero-banner">
            @foreach ($hero['slides'] as $i => $slide)
              @php $mobileImg = trim($slide['mobile_image'] ?? ''); @endphp
              <div class="hero-slide slide-{{ $i + 1 }} {{ $mobileImg !== '' ? 'has-mobile-img' : '' }}">
                <picture class="hero-picture">
                  @if ($mobileImg !== '')<source media="(max-width: 1199px)" srcset="{{ $iq->img($mobileImg) }}">@endif
                  <img src="{{ $iq->img($slide['image'] ?? '') }}" alt="{{ $iq->plain($slide['title'] ?? '') }}">
                </picture>
                @if (trim(($slide['title'] ?? '') . ($slide['subtitle'] ?? '') . ($slide['text'] ?? '') . ($slide['button_text'] ?? '')) !== '')
                  <div class="hero-caption">
                    <div class="container">
                      <div class="hero-caption-inner">
                        @if (trim($slide['subtitle'] ?? '') !== '')<span class="hero-sub">{{ $slide['subtitle'] }}</span>@endif
                        @if (trim($slide['title'] ?? '') !== '')
                          @if ($i === 0)<h1>{!! $iq->hl($slide['title']) !!}</h1>@else<h2>{!! $iq->hl($slide['title']) !!}</h2>@endif
                        @endif
                        @if (trim($slide['text'] ?? '') !== '')<p class="hero-text">{!! nl2br(e($slide['text']), false) !!}</p>@endif
                        @if (trim(($slide['button_text'] ?? '') . ($slide['button2_text'] ?? '')) !== '')
                          <div class="hero-btns">
                            @if (trim($slide['button_text'] ?? '') !== '')
                              <a href="{{ $iq->link($slide['button_link'] ?? '#') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">{{ $slide['button_text'] }}</a>
                            @endif
                            @if (trim($slide['button2_text'] ?? '') !== '')
                              <a href="{{ $iq->link($slide['button2_link'] ?? '#') }}" class="hero-btn-outline">{{ $slide['button2_text'] }}</a>
                            @endif
                          </div>
                        @endif
                      </div>
                    </div>
                  </div>
                @endif
              </div>
            @endforeach
          </div>
        </div>
        @endif
      </div>

      <div class="site-main">
        @php $a = $c['about']; @endphp
        @if ($a['enabled'] === '1')
        <section class="prt-row about-section clearfix bg-base-grey" id="app-about">
          <div class="container">
            <div class="row wow fadeInUp">
              @foreach (array_slice($a['features'], 0, 3) as $i => $f)
              <div class="col-lg-4 col-md-6 {{ ['res-991-mb-15', 'res-991-mb-15 res-767-mt-15', 'res-991-mt-15 res-991-mb-30'][$i] }}">
                <div class="featured-icon-box d-flex">
                  <div class="featured-icon"><i class="{{ $f['icon'] ?? '' }}"></i></div>
                  <div class="featured-content">
                    <div class="featured-title"><h2>{{ $f['title'] ?? '' }}</h2></div>
                    <div class="featured-dec"><p>{{ $f['text'] ?? '' }}</p></div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
            <div class="row wow fadeInUp">
              <div class="col-xl-5 col-lg-5 m-auto mt-0 mb-0 pr-22 res-1199-pr-15 text-center ">
                <div class="prt-single-image-wrapper">
                  <img class="img-fluid border-rad_30" src="{{ $iq->img($a['image']) }}" alt="img" width="526" height="550">
                </div>
              </div>
              <div class="col-xl-7 col-lg-7 m-auto mt-0 mb-0 res-991-mt-40 pl-30 res-1199-pl-15 res-991-mt-40">
                <div class="about-content-wrap">
                  <div class="section-title-block">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>{{ $a['subtitle'] }}</h2></div></div>
                    <div class="section-title"><h3 class="title">{!! $iq->hl($a['title']) !!}</h3></div>
                    <div class="section-desc"><p class="m-0">{!! nl2br(e($a['text']), false) !!}</p></div>
                  </div>
                  <div class="about-featured-section pt-50 res-991-pt-30">
                    <div class="row">
                      <div class="col-xl-5 col-lg-6 col-md-5">
                        <div class="about-featured-icon-box ">
                          @foreach ($a['points'] as $i => $p)
                          <div class="about-featured-icon-box-inner {{ $i ? 'pt-20' : '' }} d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content">
                              <div class="about-featured-title">
                                <h4>{{ $p['title'] ?? '' }}</h4>
                                <p class="{{ $loop->last ? 'm-0' : '' }}">{{ $p['text'] ?? '' }}</p>
                              </div>
                            </div>
                          </div>
                          @endforeach
                        </div>
                      </div>
                      <div class="col-xl-7 col-lg-6 col-md-7 position-relative res-767-pt-30">
                        <div class="prt-featured-icon-box ">
                          <div class="prt-featured-icon-box-inner">
                            <div class="prt-iconbox-wrapper">
                              <div class="prt-subheading"><h3>{{ $a['call_title'] }}</h3></div>
                              <div class="prt-iconbox-inner d-flex pr-20 res-480-p-0">
                                <div class="prt-iconbox-icon pr-20 res-480-p-0">
                                  <div class="prt-box-icon"><i class="flaticon-phone"></i></div>
                                </div>
                                <div class="prt-iconbox-heading">
                                  <div class="prt-contact-info"><a href="tel:{{ preg_replace('/[^\d+]/', '', $a['call_phone']) }}">{{ $a['call_phone'] }}</a></div>
                                  <div class="prt-content-wrapper"><p class="m-0">{{ $a['call_note'] }}</p></div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="about-img-overly"><img src="{{ $ia('images/single-img-4.png') }}" alt="single-img"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        @endif

        @php $s = $c['services']; @endphp
        @if ($s['enabled'] === '1')
        <section class="prt-row service-section position-relative clearfix" id="app-services">
          <div class="container">
            <div class="row wow fadeInUp">
              <div class="col-lg-12 m-auto">
                <div class="service-section-title pb-20">
                  <div class="section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>{{ $s['subtitle'] }}</h2></div></div>
                    <div class="section-title"><h3 class="title">{!! $iq->hl($s['title']) !!}</h3></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row pb-20 res-991-pb-30 res-575-p-0">
              @foreach ($s['items'] as $item)
              <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="service-icon-box mb-30">
                  <div class="service-iconbox-inner">
                    <div class="service-imagebox"><img class="img-fluid" src="{{ $iq->img($item['image'] ?? '') }}" alt="img"></div>
                    <div class="service-content-box pl-30 res-991-pl-20">
                      <div class="service-title"><h3><a href="{{ $iq->link($item['link'] ?? '#') }}">{{ $item['title'] ?? '' }}</a></h3></div>
                      <div class="service-des"><p>{{ $item['text'] ?? '' }}</p></div>
                      @if (trim($item['button'] ?? '') !== '')
                      <div class="prt-bottom-buttonbox"><a href="{{ $iq->link($item['link'] ?? '#') }}" target="_self">{{ $item['button'] }}</a></div>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
            @if (trim($s['bottom_text'] . $s['bottom_link_text'] . $s['bottom_after']) !== '')
            <div class="row wow fadeInUp">
              <div class="col-lg-12">
                <div class="prt-service-widget-title">
                  <h3 class="m-0">{{ $s['bottom_text'] }} <a href="{{ $iq->link($s['bottom_link']) }}">{{ $s['bottom_link_text'] }}</a> {{ $s['bottom_after'] }}</h3>
                </div>
              </div>
            </div>
            @endif
          </div>
        </section>
        @endif

        @php $cl = $c['clients']; @endphp
        @if ($cl['enabled'] === '1')
        <section class="prt-row client-section   bg-base-white clearfix ">
          <div class="prt-client-overly1"></div>
          <div class="container-fluid pl-100 pr-100 res-1199-pr-15 res-1199-pl-15">
            <div class="row wow fadeInUp">
              <div class="col-lg-9"></div>
              <div class="col-lg-3 ">
                <div class="client-reviewbox">
                  <div class="client-verify-logo mb-15"><img class="img-fluid" src="{{ $iq->img($cl['verify_image']) }}" alt="img"></div>
                  <div class="client-rating-star mb-10"><img class="img-fluid" src="{{ $iq->img($cl['star_image']) }}" alt="img"></div>
                  <div class="client-review-text"><h2 class="m-0">{{ $cl['review_title'] }}</h2></div>
                  <div class="about-img-overly"><img src="{{ $ia('images/single-img-4.png') }}" alt="single-img"></div>
                </div>
              </div>
            </div>
            <div class="client-section-wrapper spacing-1 wow fadeInUp position-relative">
              <div class="prt-client-overly"> </div>
              <div class="row  ">
                <div class="col-xl-6 col-lg-12">
                  <div class="client-title-box d-flex">
                    <div class="prt-client-icon-box pr-15"><i class="flaticon-award"></i></div>
                    <div class="prt-client-content-box">
                      <div class="prt-section-title"><h2>{{ $cl['title'] }}</h2></div>
                      <div class="prt-client-desc"><p>{!! nl2br(e($cl['text']), false) !!}</p></div>
                      @if (trim($cl['button_text']) !== '')
                      <a href="{{ $iq->link($cl['button_link']) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-transparentcolor">{{ $cl['button_text'] }}</a>
                      @endif
                    </div>
                  </div>
                </div>
                <div class="col-xl-6 col-lg-12 res-1199-mt-30">
                  <div class="client-title"><h3>{{ $cl['brands_title'] }}</h3></div>
                  <div class="row mt-30">
                    @foreach ($cl['logos'] as $i => $logo)
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mb-20">
                      <div class="client-box-main {{ $i === 0 ? 'style1' : '' }}">
                        <div class="client-box">
                          <div class="client-thumbnail">
                            <a href="{{ $iq->link($logo['link'] ?? '#') }}"> <img width="141" height="31" class="img-fluid" src="{{ $iq->img($logo['image'] ?? '') }}" alt="image"></a>
                          </div>
                        </div>
                      </div>
                    </div>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        @endif

        @php $p = $c['process']; @endphp
        @if ($p['enabled'] === '1')
        <section class="prt-row step-section bg-base-grey clearfix">
          <div class="prt-step-overly"></div>
          <div class="container">
            <div class="row wow fadeInUp">
              <div class="col-lg-6">
                <div class="step-section-title">
                  <div class="section-title-block">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>{{ $p['subtitle'] }}</h2></div></div>
                    <div class="section-title"><h3 class="title">{!! $iq->hl($p['title']) !!}</h3></div>
                    <div class="step-desc pb-15"><p>{!! nl2br(e($p['text']), false) !!}</p></div>
                    @if (trim($p['button_text']) !== '')
                    <div class="step-btn">
                      <a href="{{ $iq->link($p['button_link']) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">{{ $p['button_text'] }}</a>
                    </div>
                    @endif
                  </div>
                </div>
              </div>
              <div class="col-lg-6 pl-95 res-991-pl-15 res-1199-pl-50 res-991-mt-50 m-auto mt-0 mb-0">
                <div class="row">
                  @foreach ($p['steps'] as $i => $step)
                  <div class="col-lg-12 col-md-6 col-sm-12 {{ $loop->last ? '' : 'res-991-mb-10' }}">
                    <div class="step-content-box">
                      <div class="prt-stepbox {{ $i % 2 === 0 ? 'ml-120 res-1199-ml-50 res-991-ml-0' : '' }} {{ $loop->last ? '' : 'mb-50 res-991-mb-30' }} res-991-ml-20">
                        <div class="prt-stepbox-content">
                          <div class="prt-left-content-box pr-20">
                            <div class="process-num"><span class="number"></span></div>
                            <div class="prt-step-thumbnail"><img class="img-fluid" src="{{ $iq->img($step['image'] ?? '') }}" alt="img"></div>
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

        @php $marquee = $iq->lines($p['marquee']); @endphp
        @if ($marquee)
        <div class="prt-row padding_zero-section bg-base-skin overflow-hidden clearfix">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-12 p-0">
                <div class="marquee-block overflow-hidden">
                  <div class="marquee">
                    <div class="marquee-content">
                      @for ($r = 0; $r < 5; $r++)
                        @foreach ($marquee as $text)
                          <div class="marquee-text">{{ $text }}</div>
                        @endforeach
                      @endfor
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endif

        @php $pr = $c['projects']; @endphp
        @if ($pr['enabled'] === '1' && $pr['items'])
        <section class="prt-row portfolio-section bg-base-dark clearfix" id="app-work">
          <div class="container-fluid wow fadeInUp">
            <div class="row">
              <div class="col-lg-12 m-auto">
                <div class="portfolio-section-title pb-20 res-991-pb-15">
                  <div class="section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2 class="text-white">{{ $pr['subtitle'] }}</h2></div></div>
                    <div class="section-title"><h3 class="title text-white">{!! $iq->hl($pr['title'], ' class="text-white"') !!}</h3></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row pl-100 pr-100 res-991-p-0 res-991-pl-15 res-991-pr-15 slick_slider mr_30 ml_30 res-991-ml_15 res-991-mr_15"
              data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows":false, "dots":false, "autoplay":true, "infinite":true, "responsive": [{"breakpoint":1199,"settings":{"slidesToShow": 2,"arrows":false,"autoplay":false}}, {"breakpoint":778,"settings":{"slidesToShow": 2,"arrows":false}}, {"breakpoint":611,"settings":{"slidesToShow": 1}}]}'>
              @foreach ($pr['items'] as $item)
              <div class="prt-box-col-wrapper col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <div class="prt-featured-postbox style1">
                  <div class="prt-featured-post-item">
                    <div class="featured-thumbnail">
                      <a href="{{ $iq->link($item['link'] ?? '#') }}"><img class="img-fluid border-rad_30" src="{{ $iq->img($item['image'] ?? '') }}" alt="img"></a>
                    </div>
                    <div class="prt-featured-overly">
                      <div class="prt-featured-content-box">
                        <div class="prt-featured-category"><p>{{ $item['category'] ?? '' }}</p></div>
                        <div class="prt-featured-title"><a href="{{ $iq->link($item['link'] ?? '#') }}"><h3>{{ $item['title'] ?? '' }}</h3></a></div>
                      </div>
                      <div class="prt-featured-readmore-btn">
                        <a href="{{ $iq->link($item['link'] ?? '#') }}"><i class="flaticon-right"></i>{{ $pr['read_more'] }}</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </section>
        @endif

        @php $t = $c['testimonials']; @endphp
        @if ($t['enabled'] === '1' && $t['items'])
        <section class="prt-row testimonial-section clearfix " id="app-testimonial">
          <div class="container wow fadeInUp">
            <div class="row align-items-end">
              <div class="col-lg-7">
                <div class="testimonial-section-title">
                  <div class="section-title-block">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>{{ $t['subtitle'] }}</h2></div></div>
                    <div class="section-title "><h3 class="title">{!! $iq->hl($t['title']) !!}</h3></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="prt-section-desc pb-10"><p class="  text-base-dark">{!! nl2br(e($t['text']), false) !!}</p></div>
              </div>
            </div>
            <div class="row pt-35 res-991-pt-0 align-items-center">
              <div class="col-lg-2">
                <div class="logo-icon"><img width="88" height="18" class="img-fluid" src="{{ $iq->img($t['review_logo']) }}" alt="img"></div>
                <div class="rating-img mt-5"><img width="78" height="13" class="img-fluid" src="{{ $iq->img($t['rating_image']) }}" alt="img"></div>
                <div class="title-text"><h2>{{ $t['score'] }}</h2></div>
              </div>
              <div class="col-lg-10">
                <div class="row slick_slider"
                  data-slick='{"slidesToShow": 2, "slidesToScroll": 1, "arrows":true, "autoplay":false, "infinite":true, "responsive": [{"breakpoint":992,"settings":{"slidesToShow": 2}}, {"breakpoint":575,"settings":{"slidesToShow": 1}}]}'>
                  @foreach ($t['items'] as $item)
                  <div class="testimonials">
                    <div class="testimonials-inner-item">
                      <div class="testimonial-content">
                        <blockquote>{{ $item['quote'] ?? '' }}</blockquote>
                        <div class="testimonial-avatar">
                          <div class="testimonial-img pr-15"><img width="150" height="150" class="img-fluid" src="{{ $iq->img($item['photo'] ?? '') }}" alt="testimonial-img"></div>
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

        @php $cta = $c['cta']; @endphp
        @if ($cta['enabled'] === '1')
        <section class="prt-row cta-section bg-img1 clearfix">
          <div class="container wow fadeInUp">
            <div class="row">
              <div class="col-lg-12 ">
                <div class="section-big-title"><h2>{!! $iq->hl($cta['title']) !!}</h2></div>
                <div class="row pb-50 res-991-pb-30">
                  @foreach (array_slice($cta['features'], 0, 3) as $i => $f)
                  <div class="{{ ['col-lg-4 col-md-6 col-sm-12 res-991-mb-20 pr-0 res-1199-pr-15', 'col-lg-4 col-md-6 col-sm-12 pl-0 ml_55 res-1199-m-0 res-1199-pl-15 res-767-mb-20 res-767-ml-0', 'col-lg-4 col-md-6 col-sm-12 res-767-mb-20'][$i] }}">
                    <div class="prt-featured-icon-box-wrap ">
                      <div class="prt-featured-icon-box-icon">
                        <div class="prt-featured-icon"><i class="{{ $f['icon'] ?? '' }}"></i></div>
                        <div class="prt-featured-content"><div class="prt-featured-title"><h4>{{ $f['title'] ?? '' }}</h4></div></div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div>
                <div class="cta-btn">
                  @if (trim($cta['button1_text']) !== '')
                  <a href="{{ $iq->link($cta['button1_link']) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor mr-20">{{ $cta['button1_text'] }}</a>
                  @endif
                  @if (trim($cta['button2_text']) !== '')
                  <a href="{{ $iq->link($cta['button2_link']) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-transparentcolor">{{ $cta['button2_text'] }}</a>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </section>
        @endif

        @php
            $b = $c['blog'];
            $blogPosts = \Illuminate\Support\Facades\Schema::hasTable('blogs') ? \App\Models\Blog::published()->take(6)->get() : collect();
        @endphp
        @if ($b['enabled'] === '1' && ($blogPosts->count() || $b['items']))
        <section class="prt-row blog-section style1 bg-base-grey position-relative clearfix " id="app-blog">
          <div class="container wow fadeInUp">
            <div class="row">
              <div class="col-lg-12 m-auto">
                <div class="blog-section-title">
                  <div class="section-title-block text-center">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2>{{ $b['subtitle'] }}</h2></div></div>
                    <div class="section-title"><h3 class="title">{!! $iq->hl($b['title']) !!}</h3></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row slick_slider"
              data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows":false, "dots":false, "autoplay":true, "infinite":true, "responsive": [{"breakpoint":1199,"settings":{"slidesToShow": 2,"arrows":false,"autoplay":false}}, {"breakpoint":778,"settings":{"slidesToShow": 2,"arrows":false}}, {"breakpoint":611,"settings":{"slidesToShow": 1}}]}'>
              @foreach ($blogPosts as $post)
              <div class="col-lg-4">
                @include('frontend.blog._card', ['post' => $post, 'byText' => $b['by_text']])
              </div>
              @endforeach
              @if ($blogPosts->isEmpty())
              @foreach ($b['items'] as $post)
                @php $cats = array_values(array_filter(array_map('trim', explode(',', $post['categories'] ?? '')))); @endphp
              <div class="col-lg-4">
                <div class="featured-imagebox featured-imagebox-post style3">
                  <div class="prt-authorbox">
                    <img decoding="async" src="{{ $iq->img($post['author_photo'] ?? '') }}" width="100" height="100" alt="{{ $post['author'] ?? '' }}" class="avatar avatar-100 wp-user-avatar wp-user-avatar-100 alignnone photo">
                    <div class="prt-user-name">
                      <span class="prt-user prt-user-name-box"> {{ $b['by_text'] }} <span class="prt-author">{{ $post['author'] ?? '' }} </span> </span>
                      <div class="post-time-ago"> {{ $post['time'] ?? '' }}</div>
                    </div>
                  </div>
                  <div class="featured-thumbnail">
                    <a href="{{ $iq->link($post['link'] ?? '#') }}"><img width="708" height="400" class="img-fluid border-rad_15" src="{{ $iq->img($post['image'] ?? '') }}" alt="blog-image"></a>
                    <div class="prt-btn-waprre"><a href="{{ $iq->link($post['link'] ?? '#') }}"></a></div>
                  </div>
                  <div class="featured-content">
                    <div class="post-header">
                      <div class="post-meta">
                        @foreach ($cats as $ci => $cat)
                          <span class="prt-meta-line category"><a href="{{ $iq->link($post['link'] ?? '#') }}">{{ $cat }}{{ $ci < count($cats) - 1 ? ',' : '' }}</a></span>
                        @endforeach
                      </div>
                      <div class="post-title featured-title"><h3><a href="{{ $iq->link($post['link'] ?? '#') }}">{{ $post['title'] ?? '' }}</a></h3></div>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
              @endif
            </div>
            @if ($blogPosts->count())
            <div class="text-center pt-30">
              <a class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor" href="{{ route('front.blog.index') }}">View all articles</a>
            </div>
            @endif
          </div>
        </section>
        @endif
      </div>

      @include('frontend.partials.inqord-footer')
    </div>

    @include('frontend.partials.inqord-foot', ['isHome' => true])
</body>
</html>
