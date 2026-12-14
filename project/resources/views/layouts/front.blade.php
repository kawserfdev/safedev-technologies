@php
    $iq = app(\App\Services\InqordHomeContent::class);
    $c = $iq->all();
    $g = $c['general'];
    $ia = fn ($path) => url('assets/inqord/' . $path);
    $pageTitle = trim(strip_tags($__env->yieldContent('title')));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="RmBXIivmPeG5ymjxBj8ZiDEq399ypy5So2_XxKyiRtQ" />
    @hasSection('meta')
        @yield('meta')
    @else
        <title>{{ $pageTitle !== '' ? $pageTitle . ' - ' . $g['site_title'] : $g['site_title'] }}</title>
        <meta name="description" content="{{ $g['meta_description'] }}">
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    <link rel="shortcut icon" href="{{ $iq->img($g['favicon']) }}">
    @include('partial.front.theme')
    @include('frontend.partials.inqord-head')
    <link rel="stylesheet" href="{{ $ia('css/inner.css') }}?v={{ @filemtime($iq->assetDir() . '/css/inner.css') ?: 1 }}">
    <link rel="stylesheet" href="{{ $ia('css/iq.css') }}?v={{ @filemtime($iq->assetDir() . '/css/iq.css') ?: 1 }}">
    @stack('styles')
</head>
<body class="inner-page">
    @include('frontend.partials.inqord-popup')
    <div class="page">
      <div class="min-box">
        @include('frontend.partials.inqord-header')
      </div>

      <div class="site-main inner-main">
        @yield('contents')
      </div>

      @include('frontend.partials.inqord-footer')
    </div>

    @include('frontend.partials.inqord-foot')
    @yield('scripts')
    @stack('scripts')
</body>
</html>
