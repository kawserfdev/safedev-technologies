@php
    $iq ??= app(\App\Services\InqordHomeContent::class);
    $c ??= $iq->all();
    $g ??= $c['general'];
    $ia ??= fn ($path) => url('assets/inqord/' . $path);
@endphp
      @php $f = $c['footer']; @endphp
      <footer id="contact-us" class="footer widget-footer clearfix bg-base-grey">
        <div class="first-footer bg-base-dark">
          <div class="container">
            <div class="widget-footer-form-block bg-base-skin prt-textcolor-white">
              <div class="widget-footer-box-wrap row align-items-center">
                <div class="col-lg-6">
                  <div class="widget-footer-content">
                    <div class="widget-footer-content-inner">
                      <div class="widget-pre-title"><h2>{{ $f['newsletter_pre'] }}</h2></div>
                      <div class="widget-section-title"><h3>{{ $f['newsletter_title'] }}</h3></div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6 col-md-7 res-991-mt-20">
                  <div class="widget-form ">
                    <form id="subscribe-form" class="newsletter-form" method="post" action="{{ route('front.subscribers.store') }}">
                      @csrf
                      <div class="mailchimp-inputbox clearfix" id="subscribe-content">
                        <input type="email" name="email" placeholder="{{ $f['newsletter_placeholder'] }}" required maxlength="120">
                        <p class="form-submit">
                          <button class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill " type="submit">{{ $f['newsletter_button'] }}</button>
                        </p>
                      </div>
                      <p class="subscribe-msg" id="subscribeMsg"></p>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="section-footer bg-base-dark">
          <div class="container">
            <div class="row ">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3 widget-area">
                <div class="widget widget_text clearfix footer-widget-box">
                  <div class="footer-logo pb-15">
                    <a class="d-inline-flex align-items-center" style="gap: 12px;" href="{{ url('/') }}" title="{{ $g['site_title'] }}">
                      <img src="{{ $iq->img($g['footer_logo']) }}" alt="{{ $g['site_title'] }}">
                      @if (str_contains((string) ($g['footer_logo'] ?? ''), 'safedev'))
                        <span class="brand-wordmark">{{ $g['site_title'] ?: 'safedev-technologies' }}</span>
                      @endif
                    </a>
                  </div>
                  <div class="textwidget widget-text footer-widget-box">
                    {!! nl2br(e($f['about']), false) !!}
                    <div class="social-icons social-hover">
                      <ul class="list-inline mb-0">
                        @foreach ($g['socials'] as $social)
                          <li><a class="tooltip-top" target="_blank" rel="noopener" href="{{ $iq->link($social['link'] ?? '#') }}"> <i class="{{ $social['footer_icon'] ?: ($social['icon'] ?? '') }}" aria-hidden="true"></i></a></li>
                        @endforeach
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3 widget-area">
                <div class="widget widget_nav_menu clearfix footer-widget-box">
                  <h3 class="widget-title">{{ $f['col1_title'] }}</h3>
                  <ul class="menu-footer-link style1">
                    @foreach ($iq->links($f['col1_links']) as $l)<li><a href="{{ $iq->link($l['url']) }}">{{ $l['label'] }}</a></li>@endforeach
                  </ul>
                </div>
              </div>
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-2 widget-area">
                <div class="widget widget_nav_menu menu-footer-community-menu clearfix footer-widget-box">
                  <h3 class="widget-title">{{ $f['col2_title'] }}</h3>
                  <ul class="menu-footer-link">
                    @foreach ($iq->links($f['col2_links']) as $l)<li><a href="{{ $iq->link($l['url']) }}">{{ $l['label'] }}</a></li>@endforeach
                  </ul>
                </div>
              </div>
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 widget-area footer-widget-box">
                <div class="footer-contactbox">
                  <div class="prt-about-footer mb-45">
                    <h3 class="widget-title">{{ $f['address_title'] }}</h3>
                    <p class="m-0">{!! nl2br(e($f['address']), false) !!}</p>
                  </div>
                  <h3 class="widget-title">{{ $f['hours_title'] }}</h3>
                  <ul class="prt-contact-widget-detail pl-0">
                    @foreach ($iq->links($f['hours']) as $h)
                      <li><span class="prt-contact-title">{{ $h['label'] }}</span><span>{{ $h['url'] }}</span></li>
                    @endforeach
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="bottom-footer prt-textcolor-white bg-base-skin ">
          <div class="container">
            <div class="row">
              <div class="col-lg-12">
                <div class="copyright ">
                  <div class="cpy-text">
                    <p class="mb-0 res-320-pb-30">
                      {{ str_replace('{year}', date('Y'), $f['copyright_before']) }}  <a target="_blank" href="{{ $iq->link($f['copyright_link']) }}">{{ $f['copyright_name'] }}</a> {{ $f['copyright_after'] }}
                    </p>
                  </div>
                  <ul class="prt-list footer-nav-menu">
                    @foreach ($iq->links($f['legal_links']) as $l)<li><a href="{{ $iq->link($l['url']) }}">{{ $l['label'] }}</a></li>@endforeach
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </footer>
      <a id="totop" href="#top"><i class="ti-arrow-up"></i></a>
