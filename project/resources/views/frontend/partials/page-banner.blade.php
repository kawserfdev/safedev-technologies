@php
    $iq ??= app(\App\Services\InqordHomeContent::class);
    $crumbs = $crumbs ?? [];
@endphp
<section class="iq-page-banner">
  <div class="container">
    <div class="iq-page-banner-inner">
      <nav class="iq-crumb" aria-label="breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        @foreach ($crumbs as $label => $url)
          <i class="ti-angle-right"></i><a href="{{ $url }}">{{ $label }}</a>
        @endforeach
        <i class="ti-angle-right"></i><span>{{ $crumb ?? $iq->plain($title) }}</span>
      </nav>
      <h1>{!! $iq->hl($title) !!}</h1>
      @if (!empty($subtitle))
        <p>{{ $subtitle }}</p>
      @endif
    </div>
  </div>
</section>
