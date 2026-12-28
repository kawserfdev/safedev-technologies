@extends('layouts.front')
@section('meta')
    <title>{{ $product->name }} - {{ $gs->title }}</title>
    <meta name="description" content="{{ $product->meta_description}}">
    <meta name="keywords" content="{{ $product->meta_keyword }}">
    <meta name="author" content="{{ $gs->title }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $product->name }} - {{ $gs->title }}" />
    <meta property="og:description" content="{{ $product->meta_description}}" />
    <meta property="og:image" content="{{ asset_image('assets/images/products/'.$product->photo) }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $product->name }} - {{ $gs->title }}" />
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $product->name }} - {{ $gs->title }}">
    <meta name="twitter:description" content="{{ $product->meta_description}}">
    <meta name="twitter:image" content="{{ asset_image('assets/images/products/'.$product->photo) }}">
@endsection

@push('styles')
<style>
.pd-page .pd-hero { position: relative; }
.pd-page .pd-gallery { background: var(--base-white); border-radius: 30px; padding: 14px; box-shadow: 0 0 10px 2px rgba(0, 0, 0, .08); line-height: 0; overflow: hidden; }
.pd-page .pd-gallery .main-product-img { display: block; width: 100%; max-height: 520px; object-fit: contain; border-radius: 20px; transition: transform .6s ease; }
.pd-page .pd-gallery:hover .main-product-img { transform: scale(1.02); }
.pd-page .pd-summary .section-title h3.title { margin-bottom: 0; }
.pd-page .pd-price-row { display: flex; align-items: center; flex-wrap: wrap; gap: 14px; margin: 22px 0 18px; }
.pd-page .pd-price { font-family: var(--base-headingfont); font-size: 38px; line-height: 1; font-weight: 700; color: var(--base-skin); }
.pd-page .pd-price-old { font-size: 20px; color: #8a96ab; }
.pd-page .pd-price-tag { background: var(--base-dark); color: var(--base-white); border-radius: 30px; padding: 6px 14px; font-size: 13px; font-weight: 500; }
.pd-page .pd-price-tag.is-sub { background: var(--base-skin); }
.pd-page .pd-sub-badge {
    display: inline-flex; align-items: center; gap: 8px; margin: 0 0 12px;
    padding: 8px 14px 8px 10px; border-radius: 999px;
    background: color-mix(in srgb, var(--base-skin) 12%, #fff);
    border: 1px solid color-mix(in srgb, var(--base-skin) 35%, #fff);
    color: var(--base-dark); font-size: 13px; font-weight: 700; line-height: 1;
}
.pd-page .pd-sub-badge i {
    width: 26px; height: 26px; border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    background: var(--base-skin); color: #fff; font-size: 12px;
}
.pd-page .pd-sub-badge em { font-style: normal; color: var(--base-skin); font-weight: 800; }
.pd-page .pd-desc { margin-bottom: 26px; }
.pd-page .pd-sub-note { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 6px; margin: -4px 0 14px; padding: 10px 16px; border-radius: 12px; background: color-mix(in srgb, var(--base-skin) 8%, #fff); color: var(--base-dark); font-size: 15px; }
.pd-page .pd-sub-note i { color: var(--base-skin); }
.pd-page .pd-sub-note span { color: #5b6880; font-size: 14px; }
.pd-page .pd-points { background: var(--base-white); border-radius: 15px; padding: 24px 26px 22px; box-shadow: 0 0 10px 2px rgba(0, 0, 0, .06); margin-bottom: 30px; }
.pd-page .pd-points .about-featured-icon-box-inner { align-items: center; }
.pd-page .pd-points .prt-icon-box i { color: var(--base-skin); font-size: 24px; line-height: 24px; }
.pd-page .pd-points .about-featured-title h4 { margin: 0; font-size: 17px; line-height: 24px; }
.pd-page .pd-actions { display: flex; flex-wrap: wrap; gap: 12px; }
.pd-page .pd-actions form { margin: 0; }
.pd-page .pd-actions .prt-btn { border-radius: 30px; }
.pd-page .pd-actions .prt-btn i { margin-right: 8px; font-size: 15px; }
.pd-page .pd-alert { display: flex; gap: 12px; align-items: flex-start; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; background: #fdecec; color: #a12a2a; font-size: 15px; }
.pd-page .pd-alert i { margin-top: 3px; }

.pd-page .pd-details-head { padding-bottom: 30px; }
.pd-page .pd-content-card { background: var(--base-white); border-radius: 20px; padding: 40px; box-shadow: 0 3px 15px 0 rgba(43, 52, 59, .10); }
.pd-page .product-demo-links { border-bottom: 1px solid #e6ebf3; margin-bottom: 30px; padding-bottom: 26px; }
.pd-page .product-demo-links h4 { color: var(--base-dark); font-size: 20px; margin-bottom: 16px; }
.pd-page .product-demo-links h4 i { color: var(--base-skin); margin-right: 8px; }
.pd-page .product-demo-links .d-flex { gap: 10px; }
.pd-page .product-demo-links .prt-btn { border-radius: 30px; padding: 12px 22px 13px; font-size: 15px; }
.pd-page .product-demo-links .prt-btn i { margin-right: 8px; font-size: 13px; }
.pd-page .custom-html-content { font-size: 16px; line-height: 1.85; color: #3d4a5c; overflow-wrap: anywhere; }
.pd-page .custom-html-content img { max-width: 100%; height: auto !important; border-radius: 14px; margin: 15px 0; }
.pd-page .custom-html-content table { max-width: 100%; }
.pd-page .custom-html-content iframe { max-width: 100%; }

.pd-page .pd-side { position: sticky; top: 110px; }
.pd-page .pd-glance { background: var(--base-dark); border-radius: 20px; padding: 32px 30px; color: rgba(255, 255, 255, .8); margin-bottom: 30px; }
.pd-page .pd-glance h3 { color: var(--base-white); font-size: 22px; margin-bottom: 18px; }
.pd-page .pd-glance ul { list-style: none; margin: 0; padding: 0 !important; }
.pd-page .pd-glance li { display: flex; justify-content: space-between; gap: 12px; padding: 13px 0; border-bottom: 1px solid rgba(255, 255, 255, .12); font-size: 15px; }
.pd-page .pd-glance li:last-child { border-bottom: 0; padding-bottom: 0; }
.pd-page .pd-glance li span:first-child { display: inline-flex; align-items: center; gap: 10px; }
.pd-page .pd-glance li span:first-child i { color: var(--base-skin); }
.pd-page .pd-glance li strong { color: var(--base-white); font-weight: 500; text-align: right; }
.pd-page .pd-side .prt-featured-icon-box-inner { padding: 26px 24px; }
.pd-page .pd-side .prt-contact-info a { color: var(--base-dark); font-size: 20px; font-weight: 600; }
.pd-page .pd-side .prt-contact-info a:hover { color: var(--base-skin); }

.pd-page .tutorial-head { padding-bottom: 30px; }
.pd-page .tutorial-count { display: inline-block; background: var(--base-skin); color: var(--base-white); border-radius: 30px; padding: 6px 16px; font-weight: 500; font-size: 14px; }
.pd-page .tutorial-card { background: var(--base-white); border-radius: 15px; overflow: hidden; height: 100%; box-shadow: 0 3px 15px 0 rgba(43, 52, 59, .10); transition: transform .4s ease, box-shadow .4s ease; }
.pd-page .tutorial-card:hover { transform: translateY(-5px); box-shadow: 0 18px 40px rgba(0, 23, 70, .12); }
.pd-page .tutorial-thumb { position: relative; width: 100%; padding: 0; border: 0; background: var(--base-dark); display: block; cursor: pointer; aspect-ratio: 16 / 9; overflow: hidden; }
.pd-page .tutorial-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .4s ease; }
.pd-page .tutorial-thumb:hover img { transform: scale(1.05); }
.pd-page .tutorial-play { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: color-mix(in srgb, var(--base-dark) 30%, transparent); color: var(--base-white); transition: background .3s ease; }
.pd-page .tutorial-thumb:hover .tutorial-play { background: color-mix(in srgb, var(--base-dark) 45%, transparent); }
.pd-page .tutorial-play i { width: 52px; height: 52px; border-radius: 50%; background: var(--base-skin); display: inline-flex; align-items: center; justify-content: center; font-size: 18px; padding-left: 3px; box-shadow: 0 8px 20px rgba(0, 0, 0, .25); }
.pd-page .tutorial-video { position: relative; width: 100%; padding-top: 56.25%; background: var(--base-dark); }
.pd-page .tutorial-video iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
.pd-page .tutorial-link-cover { min-height: 140px; aspect-ratio: 16 / 9; display: flex; align-items: center; justify-content: center; color: var(--base-white); background: var(--base-dark); font-size: 2.4rem; }
.pd-page .tutorial-link-cover:hover { color: var(--base-skin); }
.pd-page .tutorial-body { padding: 18px 20px 20px; }
.pd-page .tutorial-title { color: var(--base-dark); font-size: 16px; font-weight: 500; line-height: 1.45; margin-bottom: 4px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.pd-page .tutorial-body .prt-bottom-buttonbox a { margin-top: 8px; font-size: 14px; }

@media (max-width: 991px) {
    .pd-page .pd-side { position: static; margin-top: 30px; }
}
@media (max-width: 767px) {
    .pd-page .pd-content-card { padding: 24px 18px; }
    .pd-page .pd-price { font-size: 32px; }
    .pd-page .pd-actions .prt-btn { flex: 1 1 auto; }
}
</style>
@endpush

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => $product->name,
        'crumbs' => ['Products' => route('frontend.products')],
        'crumb' => $product->name,
    ])

    @php
        $iq ??= app(\App\Services\InqordHomeContent::class);
        $callBox = $iq->all()['about'] ?? [];
        $demoButtons = $product->demoButtons();
        $multipleDemos = count($demoButtons) > 1;
        $singleDemo = count($demoButtons) === 1 ? $demoButtons[0] : null;
        if ($product->is_digital) {
            $deliveryLabel = $product->deliversViaDriveFolder() ? 'Google Drive access' : ($product->hasDirectDownload() ? 'Secure download' : 'Digital delivery');
        } else {
            $deliveryLabel = 'Installed for you';
        }
    @endphp

    <div class="pd-page">
        <section class="prt-row about-section pd-hero bg-base-grey clearfix product-details-area">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-6">
                        <div class="pd-gallery">
                            <img src="{{ asset_image('assets/images/products/'.$product->photo) }}"
                                 class="main-product-img"
                                 alt="{{ $product->name }}"
                                 onerror="this.onerror=null;this.src='{{ asset('assets/inqord/images/single-img-5.jpg') }}';">
                        </div>
                    </div>

                    <div class="col-lg-6 pl-30 res-1199-pl-15 res-991-mt-40">
                        <div class="pd-summary">
                            @if(session('error'))
                                <div class="pd-alert"><i class="fas fa-exclamation-circle"></i><div>{{ session('error') }}</div></div>
                            @endif

                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Premium website</h2></div></div>
                                <div class="section-title"><h3 class="title">{{ $product->name }}</h3></div>
                            </div>

                            @if($product->hasSubscription())
                                @php
                                    $yearLabels = collect($product->purchasePlans())
                                        ->pluck('label')
                                        ->filter()
                                        ->values();
                                @endphp
                                <div class="pd-sub-badge" title="Subscription product">
                                    <i class="fas fa-sync-alt"></i>
                                    <span>Subscription <em>· {{ $yearLabels->implode(' / ') }}</em></span>
                                </div>
                            @endif

                            <div class="pd-price-row">
                                <div class="pd-price product-price">{{ $product->priceLabel() }}</div>
                                @if($product->hasSubscription())
                                    <span class="pd-price-tag is-sub"><i class="fas fa-calendar-alt me-1"></i> Subscription</span>
                                @else
                                    @if($product->previous_price)
                                        <del class="pd-price-old">৳ {{ $product->previous_price }}</del>
                                    @endif
                                    <span class="pd-price-tag">One-time payment</span>
                                @endif
                            </div>
                            @if($product->hasSubscription())
                                <div class="pd-sub-note">
                                    <i class="fas fa-sync-alt"></i>
                                    Subscription available —
                                    {{ collect($product->purchasePlans())->map(fn ($plan) => $plan['label'] . ' ৳' . number_format($plan['price'], 0))->implode(' · ') }}
                                    @if($product->subscriptionSetupFee() > 0)
                                        <span>+ setup fee ৳{{ number_format($product->subscriptionSetupFee(), 0) }} (first payment, then once a year)</span>
                                    @endif
                                </div>
                            @endif

                            <div class="section-desc pd-desc"><p class="m-0">{{ $product->description }}</p></div>

                            <div class="pd-points about-featured-icon-box">
                                <div class="row g-3">
                                    @foreach (['Responsive design', 'Free installation', 'Lifetime support', 'Free updates'] as $point)
                                        <div class="col-sm-6">
                                            <div class="about-featured-icon-box-inner d-flex">
                                                <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                                                <div class="about-featured-content"><div class="about-featured-title"><h4>{{ $point }}</h4></div></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="pd-actions">
                                @if($product->is_digital && $product->isDeliverableDigital())
                                    @auth
                                        @if($product->hasSubscription())
                                            <a href="{{ route('digital-product.checkout', $product) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                                <i class="fas fa-shopping-cart"></i> Choose plan &amp; buy
                                            </a>
                                        @elseif($product->needsDomainAtCheckout())
                                            <button type="button"
                                                    class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor js-product-buy"
                                                    data-checkout-url="{{ route('digital-product.checkout.submit', $product) }}"
                                                    data-product-name="{{ $product->name }} — ৳ {{ number_format($product->price, 0) }}">
                                                <i class="fas fa-shopping-cart"></i> Buy now
                                            </button>
                                        @else
                                            <form method="POST" action="{{ route('digital-product.checkout.submit', $product) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                                    <i class="fas fa-shopping-cart"></i> Buy now
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <a href="{{ route('digital-product.checkout', $product) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                            <i class="fas fa-shopping-cart"></i> Buy now
                                        </a>
                                    @endauth
                                @elseif($product->purchase_link)
                                    <a href="{{ $product->purchase_link }}" target="_blank" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                        <i class="fas fa-shopping-cart"></i> Buy now
                                    </a>
                                @endif
                                @if(!$multipleDemos && $singleDemo)
                                    <a href="{{ $singleDemo['url'] }}" target="_blank" rel="noopener noreferrer" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">
                                        <i class="fas fa-eye"></i> {{ $singleDemo['label'] }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="prt-row about-section pd-details clearfix">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-12">
                        <div class="pd-details-head">
                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Overview</h2></div></div>
                                <div class="section-title"><h3 class="title">Detailed <span>description</span></h3></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="pd-content-card wow fadeInUp">
                            <div class="details-content custom-html-content">
                                @if($multipleDemos)
                                    <div class="product-demo-links">
                                        <h4><i class="fas fa-desktop"></i> Live demos</h4>
                                        <div class="d-flex flex-wrap">
                                            @foreach($demoButtons as $demo)
                                                <a href="{{ $demo['url'] }}" target="_blank" rel="noopener noreferrer" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">
                                                    <i class="fas fa-external-link-alt"></i>{{ $demo['label'] }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                {!! $product->details !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <aside class="pd-side wow fadeInUp">
                            <div class="pd-glance">
                                <h3>At a glance</h3>
                                <ul>
                                    <li><span><i class="flaticon-price"></i> Price</span><strong>{{ $product->priceLabel() }}</strong></li>
                                    @if($product->hasSubscription())
                                        <li><span><i class="fas fa-calendar-alt"></i> Subscription</span><strong>{{ collect($product->purchasePlans())->pluck('label')->implode(', ') }}</strong></li>
                                    @endif
                                    @if($product->subscriptionSetupFee() > 0)
                                        <li><span><i class="fas fa-tools"></i> Setup fee</span><strong>৳ {{ number_format($product->subscriptionSetupFee(), 0) }} / year</strong></li>
                                    @endif
                                    <li><span><i class="flaticon-dowload"></i> Delivery</span><strong>{{ $deliveryLabel }}</strong></li>
                                    @if($product->is_digital && $product->needsDomainAtCheckout())
                                        <li><span><i class="fas fa-key"></i> License</span><strong>Single domain</strong></li>
                                    @endif
                                    @if(count($demoButtons))
                                        <li><span><i class="fas fa-desktop"></i> Live demo</span><strong>{{ count($demoButtons) }} {{ count($demoButtons) === 1 ? 'demo' : 'demos' }}</strong></li>
                                    @endif
                                    <li><span><i class="flaticon-24-7"></i> Support</span><strong>Lifetime</strong></li>
                                    <li><span><i class="flaticon-update"></i> Updates</span><strong>Free</strong></li>
                                </ul>
                            </div>

                            @if(trim($callBox['call_phone'] ?? '') !== '')
                                <div class="prt-featured-icon-box">
                                    <div class="prt-featured-icon-box-inner">
                                        <div class="prt-iconbox-wrapper">
                                            <div class="prt-subheading"><h3>Have questions before you buy?</h3></div>
                                            <div class="prt-iconbox-inner d-flex">
                                                <div class="prt-iconbox-icon pr-20">
                                                    <div class="prt-box-icon"><i class="flaticon-phone"></i></div>
                                                </div>
                                                <div class="prt-iconbox-heading">
                                                    <div class="prt-contact-info"><a href="tel:{{ preg_replace('/[^\d+]/', '', $callBox['call_phone']) }}">{{ $callBox['call_phone'] }}</a></div>
                                                    <div class="prt-content-wrapper"><p class="m-0">{{ $callBox['call_note'] ?? '' }}</p></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </aside>
                    </div>
                </div>
            </div>
        </section>

        @php
            $publicTutorialCount = collect($product->tutorials ?? [])
                ->filter(fn ($t) => trim((string) ($t['url'] ?? '')) !== '')
                ->count();
        @endphp
        @if($publicTutorialCount > 0)
            <section class="prt-row tutorial-section bg-base-grey clearfix">
                <div class="container">
                    <div class="row wow fadeInUp">
                        <div class="col-lg-10 mx-auto">
                            <div class="section-title-block text-center pb-20">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Learn</h2></div></div>
                                <div class="section-title"><h3 class="title">Video <span>tutorials</span> included</h3></div>
                                <div class="section-desc">
                                    <p class="m-0">
                                        {{ $publicTutorialCount }} setup {{ $publicTutorialCount === 1 ? 'video' : 'videos' }} unlock in your
                                        <strong>Digital downloads</strong> dashboard after purchase — not shown publicly.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>

    @if($product->needsDomainAtCheckout())
    @auth
        @include('frontend.partials.product-buy-modal')
    @endauth
    @endif
@endsection
