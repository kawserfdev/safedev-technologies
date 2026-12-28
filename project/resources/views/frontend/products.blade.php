@extends('layouts.front')

@php
    $metaDesc = 'Choose a modern, ready-to-launch digital product or web solution for your business — complete with installation and ongoing support.';
    $search = $search ?? trim((string) request('q', ''));
    $planFilter = $planFilter ?? strtolower(trim((string) request('plan', 'all')));
    $products = $products ?? \App\Models\Product::where('status', 1)->orderBy('id', 'desc')->paginate(9);
@endphp

@section('meta')
    <title>{{ __('Products') }} - {{ $gs->title ?: 'SafeDev Technologies' }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="SaaS templates, Laravel web applications, digital products, software solutions, SafeDev Technologies, Dhaka Bangladesh">
    <meta name="author" content="{{ $gs->title ?: 'SafeDev Technologies' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ __('Products') }} - {{ $gs->title ?: 'SafeDev Technologies' }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:image" content="{{ url('assets/inqord/uploads/safedev-logo.png') }}" />
    <meta property="og:image:width" content="512" />
    <meta property="og:image:height" content="512" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $gs->title ?: 'SafeDev Technologies' }}" />
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ __('Products') }} - {{ $gs->title ?: 'SafeDev Technologies' }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ url('assets/inqord/uploads/safedev-logo.png') }}">
@endsection

@push('styles')
<style>
.prd-page .prd-perks .featured-icon-box { height: calc(100% - 30px); }
.prd-page .prd-perks .featured-icon i { font-size: 28px; color: var(--base-dark); line-height: 60px; }
.prd-page .prd-perks .featured-dec p { margin: 0; }

.prd-page .prd-store-head { padding-bottom: 24px; }
.prd-page .prd-store-head .section-desc p { max-width: 640px; margin: 14px auto 0; }

.prd-page .prd-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    background: var(--base-grey, #f7f5ef);
    border: 1px solid rgba(30, 30, 30, 0.08);
    border-radius: 18px;
    padding: 16px 20px;
    margin-bottom: 32px;
}
.prd-page .prd-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.prd-page .prd-tab {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    padding: 8px 18px;
    border-radius: 50px;
    border: 1px solid rgba(30, 30, 30, 0.14);
    background: #ffffff;
    color: var(--base-dark, #1e1e1e);
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: background .2s ease, border-color .2s ease, color .2s ease;
}
.prd-page .prd-tab:hover {
    border-color: var(--base-dark, #1e1e1e);
    color: var(--base-dark, #1e1e1e);
}
.prd-page .prd-tab.is-active {
    background: var(--base-skin, #fec418);
    border-color: var(--base-skin, #fec418);
    color: var(--base-dark, #1e1e1e);
}
.prd-page .prd-search-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1 1 280px;
    max-width: 420px;
    margin: 0;
}
.prd-page .prd-search-input-wrap {
    position: relative;
    flex: 1 1 auto;
}
.prd-page .prd-search-input-wrap i {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted, #5c5952);
    font-size: 14px;
    pointer-events: none;
}
.prd-page .prd-search-input-wrap input {
    width: 100%;
    height: 44px;
    padding: 0 16px 0 40px;
    border: 1px solid rgba(30, 30, 30, 0.15);
    border-radius: 50px;
    background: #ffffff;
    color: var(--base-dark, #1e1e1e);
    font-size: 14px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease;
}
.prd-page .prd-search-input-wrap input:focus {
    border-color: var(--base-skin, #fec418);
    box-shadow: 0 0 0 4px rgba(254, 196, 24, 0.25);
}
.prd-page .prd-search-btn {
    height: 44px;
    padding: 0 20px;
    border-radius: 50px;
    border: 0;
    background: var(--base-dark, #1e1e1e);
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: background .2s ease, color .2s ease;
}
.prd-page .prd-search-btn:hover {
    background: var(--base-skin, #fec418);
    color: var(--base-dark, #1e1e1e);
}
.prd-page .prd-clear-link {
    font-size: 13px;
    font-weight: 600;
    color: var(--primary-ink, #946600);
    text-decoration: none;
    white-space: nowrap;
}
.prd-page .prd-clear-link:hover {
    color: var(--primary-ink-hover, #734f00);
    text-decoration: underline;
}

.prd-page .prd-card { height: calc(100% - 30px); align-items: stretch; gap: 18px; padding: 24px; }
.prd-page .prd-card:hover { margin: 15px 0; }
.prd-page .prd-card .prt-authorbox { justify-content: space-between; width: 100%; }
.prd-page .prd-card-badge { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 500; color: var(--base-dark); }
.prd-page .prd-card-badge i { width: 36px; height: 36px; border-radius: 10px; background: var(--base-grey); color: var(--primary-ink, #946600); display: inline-flex; align-items: center; justify-content: center; font-size: 17px; }
.prd-page .prd-card-price { background: var(--base-skin); color: var(--base-dark); font-weight: 700; font-size: 16px; padding: 6px 16px; border-radius: 30px; white-space: nowrap; }
.prd-page .prd-card .featured-thumbnail { width: 100%; aspect-ratio: 16 / 11; background: var(--base-grey); }
.prd-page .prd-card .featured-thumbnail img { width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; transition: transform .6s ease-in-out; }
.prd-page .prd-card:hover .featured-thumbnail img { transform: scale(1.06); }
.prd-page .prd-card .featured-content { padding-top: 0; display: flex; flex-direction: column; flex: 1 1 auto; width: 100%; }
.prd-page .prd-card .post-meta { align-self: flex-start; color: var(--base-dark); border-color: #dfe5ef; }
.prd-page .prd-card .post-title h3 a { -webkit-line-clamp: 2; line-height: 30px; font-size: 21px; }
.prd-page .prd-card-desc { color: var(--text-muted, #5c5952); font-size: 15px; line-height: 1.7; margin: 10px 0 20px; }
.prd-page .prd-card-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: auto; }
.prd-page .prd-card-actions form { margin: 0; }
.prd-page .prd-card-actions .prt-btn { padding: 12px 22px 13px; font-size: 15px; border-radius: 30px; }
.prd-page .prd-card-actions .prt-btn i { margin-left: 6px; font-size: 13px; }

.prd-page .prd-empty { background: var(--base-grey); border-radius: 20px; padding: 60px 30px; text-align: center; }
.prd-page .prd-empty i { font-size: 46px; color: var(--primary-ink, #946600); display: inline-block; margin-bottom: 18px; }
.prd-page .prd-empty h3 { color: var(--base-dark); font-size: 24px; margin-bottom: 8px; }
.prd-page .prd-empty p { margin: 0; color: var(--text-muted, #5c5952); }

.prd-page .prd-pagination { margin-top: 30px; display: flex; justify-content: center; }
.prd-page .prd-pagination nav { display: flex; justify-content: center; }
.prd-page .prd-pagination nav > div:first-child { display: none; }
.prd-page .prd-pagination svg { width: 20px; }

@media (max-width: 767px) {
    .prd-page .prd-card { padding: 18px; }
    .prd-page .prd-toolbar { padding: 14px; }
    .prd-page .prd-search-form { max-width: 100%; width: 100%; }
}
</style>
@endpush

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Our digital [products]',
        'subtitle' => 'Choose a modern, ready-to-launch digital product or web solution for your business.',
        'crumb' => 'Products',
    ])

    <div class="prd-page">
        <section class="prt-row prd-perks bg-base-grey clearfix pb-70 res-991-pb-40">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-4 col-md-6">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="flaticon-laptop"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Fully responsive</h2></div>
                                <div class="featured-dec"><p>Pixel-perfect on desktop, tablet and mobile out of the box.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="flaticon-computer-setting"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Free installation</h2></div>
                                <div class="featured-dec"><p>We set the product up on your domain so you can go live fast.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="flaticon-24-7"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Ongoing support</h2></div>
                                <div class="featured-dec"><p>Free updates and a dedicated team whenever you need help.</p></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="prt-row prd-store clearfix">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-12">
                        <div class="prd-store-head">
                            <div class="section-title-block text-center">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Product store</h2></div></div>
                                <div class="section-title"><h3 class="title">Ready-made solutions, <span>built to grow</span></h3></div>
                                <div class="section-desc"><p>Every product is responsive, fast and comes with free installation and ongoing support.</p></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="prd-toolbar wow fadeInUp">
                    <div class="prd-tabs" role="tablist" aria-label="Filter products by plan">
                        <a href="{{ route('frontend.products', array_filter(['q' => $search ?: null])) }}"
                           class="prd-tab {{ $planFilter === 'all' ? 'is-active' : '' }}">All</a>
                        <a href="{{ route('frontend.products', array_filter(['plan' => 'subscription', 'q' => $search ?: null])) }}"
                           class="prd-tab {{ $planFilter === 'subscription' ? 'is-active' : '' }}">Subscription</a>
                        <a href="{{ route('frontend.products', array_filter(['plan' => 'one_time', 'q' => $search ?: null])) }}"
                           class="prd-tab {{ $planFilter === 'one_time' ? 'is-active' : '' }}">One-time</a>
                    </div>

                    <form method="GET" action="{{ route('frontend.products') }}" class="prd-search-form">
                        @if($planFilter !== 'all')
                            <input type="hidden" name="plan" value="{{ $planFilter }}">
                        @endif
                        <div class="prd-search-input-wrap">
                            <i class="fas fa-search"></i>
                            <input type="search"
                                   name="q"
                                   value="{{ $search }}"
                                   placeholder="Search products..."
                                   aria-label="Search products">
                        </div>
                        <button type="submit" class="prd-search-btn">Search</button>
                        @if($search !== '' || $planFilter !== 'all')
                            <a href="{{ route('frontend.products') }}" class="prd-clear-link">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="row">
                    @forelse($products as $product)
                        <div class="col-lg-4 col-md-6 wow fadeInUp">
                            <div class="featured-imagebox featured-imagebox-post style3 prd-card">
                                <div class="prt-authorbox">
                                    <span class="prd-card-badge"><i class="flaticon-medal"></i> Premium product</span>
                                    <span class="prd-card-price">{{ $product->priceLabel(true) }}</span>
                                </div>
                                <div class="featured-thumbnail">
                                    <a href="{{ route('frontend.product.details', $product->slug) }}">
                                        <img src="{{ asset_image('assets/images/products/'.$product->photo) }}"
                                             alt="{{ $product->name }}"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ asset('assets/inqord/images/single-img-5.jpg') }}';">
                                    </a>
                                    <div class="prt-btn-waprre"><a href="{{ route('frontend.product.details', $product->slug) }}" aria-label="View {{ $product->name }}"></a></div>
                                </div>
                                <div class="featured-content">
                                    <div class="post-meta">
                                        <span class="prt-meta-line category"><a href="{{ route('frontend.product.details', $product->slug) }}">{{ $product->is_digital ? 'Instant delivery' : 'Web solution' }}</a></span>
                                    </div>
                                    <div class="post-title featured-title">
                                        <h3><a href="{{ route('frontend.product.details', $product->slug) }}">{{ $product->name }}</a></h3>
                                    </div>
                                    <p class="prd-card-desc">{{ Str::limit($product->description, 80) }}</p>

                                    <div class="prd-card-actions">
                                        <a href="{{ route('frontend.product.details', $product->slug) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Details</a>
                                        @if($product->is_digital && $product->isDeliverableDigital())
                                            @auth
                                                @if($product->hasSubscription())
                                                    <a href="{{ route('digital-product.checkout', $product) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Buy now <i class="ti-arrow-right"></i></a>
                                                @elseif($product->needsDomainAtCheckout())
                                                    <button type="button"
                                                            class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor js-product-buy"
                                                            data-checkout-url="{{ route('digital-product.checkout.submit', $product) }}"
                                                            data-product-name="{{ $product->name }} — ৳ {{ number_format($product->price, 0) }}">
                                                        Buy now <i class="ti-arrow-right"></i>
                                                    </button>
                                                @else
                                                    <form method="POST" action="{{ route('digital-product.checkout.submit', $product) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Buy now <i class="ti-arrow-right"></i></button>
                                                    </form>
                                                @endif
                                            @else
                                                <a href="{{ route('digital-product.checkout', $product) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Buy now <i class="ti-arrow-right"></i></a>
                                            @endauth
                                        @elseif($product->purchase_link)
                                            <a href="{{ $product->purchase_link }}" target="_blank" rel="noopener noreferrer" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Buy <i class="ti-arrow-right"></i></a>
                                        @else
                                            <a href="{{ url('/contact') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Order / Enquire <i class="ti-arrow-right"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="prd-empty">
                                <i class="flaticon-cube"></i>
                                <h3>No products available yet</h3>
                                <p>{{ $search !== '' || $planFilter !== 'all' ? 'Try clearing your search or filter to view all products.' : 'Please check back soon — new products are on the way.' }}</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="prd-pagination">
                    {{ $products->links() }}
                </div>
            </div>
        </section>
    </div>

    @auth
        @include('frontend.partials.product-buy-modal')
    @endauth
@endsection
