@php
    $iq ??= app(\App\Services\InqordHomeContent::class);
    $c ??= $iq->all();
    $g ??= $c['general'];
    $ia ??= fn ($path) => url('assets/inqord/' . $path);
@endphp
        <header id="masthead" class="header prt-header-style-01">
          @if ($g['show_topbar'] === '1')
          <div class="top_bar prt-topbar-wrapper text-base-white clearfix">
            <div class="container-fluid">
              <div class="row">
                <div class="col-lg-12">
                  <div class="d-flex flex-row align-items-center justify-content-start top_bar_border">
                    @if (trim($g['email']) !== '')
                    <div class="top_bar_contact_item">
                      <div class="top_bar_icon"><i class="flaticon-mail"></i></div>
                      <a href="mailto:{{ $g['email'] }}">{{ $g['email'] }}</a>
                    </div>
                    @endif
                    @if (trim($g['address_short']) !== '')
                    <div class="top_bar_contact_item">
                      <div class="top_bar_icon"><i class="ti-location-pin"></i></div>
                      {{ $g['address_short'] }}
                    </div>
                    @endif
                    @if (trim($g['phone']) !== '')
                    <div class="top_bar_contact_item">
                      <div class="top_bar_icon"><i class="flaticon-phone-call"></i></div>
                      <a href="tel:{{ preg_replace('/[^\d+]/', '', $g['phone_link'] ?: $g['phone']) }}">{{ $g['phone'] }}</a>
                    </div>
                    @endif
                    <div class="top_bar_contact_item top_bar_social ms-auto d-flex align-items-center">
                      @if ($g['show_language'] === '1')
                      <div class="lang-switch">
                        <a href="javascript:void(0)" onclick="changeLanguage('bn')">বাংলা</a><span>|</span><a href="javascript:void(0)" onclick="changeLanguage('en')">English</a>
                      </div>
                      @endif
                      <ul class="social-icons">
                        @foreach ($g['socials'] as $social)
                          <li><a href="{{ $iq->link($social['link'] ?? '#') }}" target="_blank" rel="noopener"><i class="{{ $social['icon'] ?? '' }}"></i></a></li>
                        @endforeach
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endif
          <div id="site-header-menu" class="site-header-menu prt-bgcolor-white">
            <div class="site-header-menu-inner prt-stickable-header">
              <div class="container-fluid ">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="site-navigation d-flex flex-row">
                      <div class="site-branding me-auto">
                        <a class="home-link d-inline-flex align-items-center" style="gap: 12px;" href="{{ url('/') }}" title="{{ $g['site_title'] }}" rel="home">
                          <img id="logo-img" class="img-center" src="{{ $iq->img($g['logo']) }}" alt="{{ $g['site_title'] }}">
                          @if (str_contains((string) ($g['logo'] ?? ''), 'safedev'))
                            <span class="brand-wordmark">{{ $g['site_title'] ?: 'safedev-technologies' }}</span>
                          @endif
                        </a>
                      </div>
                      <div class="btn-show-menu-mobile menubar menubar--squeeze">
                        <span class="menubar-box"><span class="menubar-inner"></span></span>
                      </div>
                      <nav class="main-menu menu-mobile" id="menu">
                        <ul class="menu">
                          @foreach ($c['menu']['items'] as $mi => $item)
                            @php
                                $sub = $iq->submenu($item['submenu'] ?? '');
                                $here = rtrim(url()->current(), '/');
                                $urls = collect([$item['url'] ?? ''])
                                    ->merge(collect($sub['items'])->flatMap(fn ($l) => array_merge([$l['url']], array_column($l['children'], 'url'))))
                                    ->merge(collect($sub['columns'])->flatMap(fn ($col) => array_column($col['items'], 'url')));
                                $on = $urls->contains(fn ($u) => trim($u) !== '' && ! str_starts_with(trim($u), '#') && rtrim($iq->link($u), '/') === $here);
                            @endphp
                            @if ($sub['columns'])
                              <li class="mega-menu-item megamenu-fw {{ $on ? 'active' : '' }}">
                                <a href="{{ $iq->link($item['url'] ?? '#') }}" class="mega-menu-link">{{ $item['label'] ?? '' }}</a>
                                <ul class="mega-submenu megamenu-content" role="menu">
                                  <li>
                                    <div class="row align-items-center">
                                      @foreach ($sub['columns'] as $col)
                                        <div class="col-menu col-xl-2 col-sm-6 mt-0 m-auto">
                                          <h6 class="title">{{ $col['title'] }}</h6>
                                          <div class="content">
                                            <ul class="menu-col">
                                              @foreach ($col['items'] as $link)
                                                <li><a href="{{ $iq->link($link['url']) }}">{{ $link['label'] }}</a></li>
                                              @endforeach
                                            </ul>
                                          </div>
                                        </div>
                                      @endforeach
                                      @if (trim($c['menu']['mega_image']) !== '')
                                      <div class="col-menu col-xl-4 col-sm-12 m-auto mt-0 mb-0">
                                        <div class="header-img">
                                          <div class="prt-single-image-wrapper">
                                            <img src="{{ $iq->img($c['menu']['mega_image']) }}" class="img-fluid" alt="">
                                          </div>
                                          <div class="contain-overly">
                                            <h4>{!! nl2br(e($c['menu']['mega_title']), false) !!}</h4>
                                            @if (trim($c['menu']['mega_button']) !== '')
                                              <a href="{{ $iq->link($c['menu']['mega_link']) }}" class="prt-btn header-btn-overly"><span> {{ $c['menu']['mega_button'] }} </span></a>
                                            @endif
                                          </div>
                                        </div>
                                      </div>
                                      @endif
                                    </div>
                                  </li>
                                </ul>
                              </li>
                            @elseif ($sub['items'])
                              <li class="mega-menu-item {{ $on ? 'has-submenu active' : '' }}">
                                <a class="mega-menu-link {{ $on ? 'active' : '' }}" href="{{ $iq->link($item['url'] ?? '#') }}">{{ $item['label'] ?? '' }}</a>
                                <ul class="mega-submenu {{ $on ? 'sub-menu active' : '' }}">
                                  @foreach ($sub['items'] as $link)
                                    @if ($link['children'])
                                      <li class="mega-menu-item has-submenu">
                                        <a href="{{ $iq->link($link['url']) }}" class="mega-menu-link">{{ $link['label'] }}</a>
                                        <ul class="mega-submenu sub-menu">
                                          @foreach ($link['children'] as $child)
                                            <li><a href="{{ $iq->link($child['url']) }}">{{ $child['label'] }}</a></li>
                                          @endforeach
                                        </ul>
                                      </li>
                                    @else
                                      <li><a href="{{ $iq->link($link['url']) }}">{{ $link['label'] }}</a></li>
                                    @endif
                                  @endforeach
                                </ul>
                              </li>
                            @else
                              <li class="{{ $on ? 'active' : '' }}"><a href="{{ $iq->link($item['url'] ?? '#') }}">{{ $item['label'] ?? '' }}</a></li>
                            @endif
                          @endforeach
                        </ul>
                      </nav>
                      <div class="header_extra d-flex flex-row align-items-center justify-content-end">
                        @if (($g['show_login'] ?? '1') === '1')
                          <div class="header_btn header_login">
                            @auth
                              <a class="prt-btn" href="{{ route('user.dashboard') }}"><i class="ti-user"></i> <span>{{ $g['dashboard_text'] }}</span></a>
                            @else
                              <a class="prt-btn" href="{{ route('login') }}"><i class="ti-user"></i> <span>{{ $g['login_text'] }}</span></a>
                            @endauth
                          </div>
                        @endif
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </header>
