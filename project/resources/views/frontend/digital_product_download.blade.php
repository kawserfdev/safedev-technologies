@extends('layouts.front')

@section('meta')
    <title>Download - {{ $order->productDisplayName() }} - {{ $gs->title }}</title>
    <meta name="robots" content="noindex, nofollow">
@endsection

@push('styles')
<style>
.dl-page .dl-card { background: var(--base-white); border-radius: 20px; padding: 46px 40px 40px; box-shadow: 0 3px 15px 0 rgba(43, 52, 59, .10); text-align: center; border-top: 5px solid var(--base-skin); }
.dl-page .dl-icon { width: 84px; height: 84px; margin: 0 auto 22px; border-radius: 22px; background: var(--base-skin); color: var(--base-white); font-size: 36px; display: flex; align-items: center; justify-content: center; }
.dl-page .section-title-block { margin-bottom: 8px; }
.dl-page .dl-lead { color: #5b6880; margin-bottom: 26px; }
.dl-page .dl-meter { display: inline-flex; align-items: center; gap: 10px; background: var(--base-grey); border-radius: 30px; padding: 10px 20px; color: var(--base-dark); font-weight: 500; margin-bottom: 26px; }
.dl-page .dl-meter i { color: var(--base-skin); }
.dl-page .dl-card .prt-btn { border-radius: 30px; }
.dl-page .dl-card .prt-btn i { margin-right: 8px; }
.dl-page .dl-alert { display: flex; gap: 12px; align-items: flex-start; text-align: left; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; font-size: 15px; }
.dl-page .dl-alert i { margin-top: 3px; }
.dl-page .dl-alert.success { background: #e7f7ee; color: #146c3b; }
.dl-page .dl-alert.warning { background: #fff4e0; color: #8a5300; }
.dl-page .dl-foot { margin-top: 30px; padding-top: 22px; border-top: 1px solid #e6ebf3; }
.dl-page .dl-foot .about-featured-icon-box-inner { justify-content: center; align-items: center; }
.dl-page .dl-foot i { color: var(--base-skin); font-size: 20px; }
.dl-page .dl-foot p { margin: 0; color: #5b6880; font-size: 14px; }
@media (max-width: 767px) {
    .dl-page .dl-card { padding: 34px 20px 28px; }
}
</style>
@endpush

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Your secure [download]',
        'subtitle' => 'Payment verified — your file is ready to download.',
        'crumb' => 'Download',
    ])

    <div class="dl-page">
        <section class="prt-row bg-base-grey clearfix">
            <div class="container">
                <div class="row justify-content-center wow fadeInUp">
                    <div class="col-lg-7 col-md-10">
                        <div class="dl-card">
                            @if(session('success'))
                                <div class="dl-alert success"><i class="fas fa-check-circle"></i><div>{{ session('success') }}</div></div>
                            @endif

                            <div class="dl-icon"><i class="flaticon-dowload"></i></div>
                            <div class="section-title-block text-center">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Payment verified</h2></div></div>
                                <div class="section-title"><h3 class="title">{{ $order->productDisplayName() }}</h3></div>
                            </div>
                            <p class="dl-lead">Your secure download is ready.</p>

                            @if($order->canDownload())
                                <div class="dl-meter"><i class="fas fa-cloud-download-alt"></i> Downloads remaining: {{ $order->downloadsRemaining() }} / {{ $order->download_limit }}</div>
                                <div>
                                    <a href="{{ route('digital-product.download', $order->download_token) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                        <i class="fas fa-download"></i> Download file
                                    </a>
                                </div>
                            @elseif($order->isPaid())
                                <div class="dl-alert warning"><i class="fas fa-exclamation-triangle"></i><div>Your download limit has been reached. Please contact support.</div></div>
                            @else
                                <div class="dl-alert warning"><i class="fas fa-clock"></i><div>Your payment has not been confirmed yet. Please refresh this page in a little while.</div></div>
                            @endif

                            <div class="dl-foot about-featured-icon-box">
                                <div class="about-featured-icon-box-inner d-flex">
                                    <div class="prt-icon-box pr-10"><i class="flaticon-check-box"></i></div>
                                    <p>Bookmark this page — you can come back and download again until your limit is reached.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
