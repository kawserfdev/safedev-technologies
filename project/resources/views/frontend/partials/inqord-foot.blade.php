@php
    $iq ??= app(\App\Services\InqordHomeContent::class);
    $c ??= $iq->all();
    $g ??= $c['general'];
    $ia ??= fn ($path) => url('assets/inqord/' . $path);
@endphp
    @php $home = empty($isHome) ? url('/') : ''; @endphp
    <nav class="app-tabbar" aria-label="Mobile app menu">
      <a href="{{ $home }}#app-home" class="{{ empty($isHome) ? '' : 'is-active' }}"><i class="ti-home"></i><span>{{ $g['tab_home'] }}</span></a>
      <a href="{{ $home }}#app-about"><i class="ti-user"></i><span>{{ $g['tab_about'] }}</span></a>
      <a href="{{ $home }}#app-services"><i class="ti-settings"></i><span>{{ $g['tab_services'] }}</span></a>
      <a href="{{ $home }}#app-work"><i class="ti-briefcase"></i><span>{{ $g['tab_work'] }}</span></a>
      <a href="#contact-us"><i class="ti-email"></i><span>{{ $g['tab_contact'] }}</span></a>
    </nav>

    @if ($g['show_language'] === '1')<div id="google_translate_element" style="display:none;"></div>@endif
    @if ($g['show_live_chat'] === '1')
      @include('partial.front.live-chat-widget')
    @endif

    @foreach (['jquery-3.7.1.min', 'jquery-migrate-3.4.1.min', 'bootstrap.bundle.min', 'nouislider.min', 'swiper-bundle.min', 'Scrolltrigger', 'Splittext', 'cursor', 'gsap.min', 'jquery-validate', 'jquery.prettyPhoto', 'slick.min', 'jquery-waypoints', 'numinate.min', 'smoothscroll', 'imagesloaded.min', 'jquery-isotope', 'circle-progress.min', 'main', 'aos', 'wow.min'] as $js)
    <script src="{{ $ia('js/'.$js.'.js') }}"></script>
    @endforeach
    @include('frontend.partials.inqord-script', ['translate' => $g['show_language'] === '1'])
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TZTRCS4W" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
