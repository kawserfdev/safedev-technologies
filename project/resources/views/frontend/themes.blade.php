@extends('layouts.front')

@php
    $metaDesc = 'Choose a modern, fully responsive website theme for your business — ready to launch with installation and support.';
@endphp

@section('meta')
    <title>{{ __('Product') }} - {{ $gs->title }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="Product,laravel theme,theme,price plan,price,portfolio,our portfolio,service,our service,about us,safedev-technologies,www.creativedesign.com.bd,creativedesign.com.bd,web designer in bd,web designer in bangladesh,web designer in lalmonirhat,web designer in rangpur,graphics design,graphics designer in bd,graphics designer in lalmonirhat,graphics designer in rangpur,seo expert in bd,seo expert in lalmonirhat,seo expert in rangpur,Laravel expert in bd,Laravel expert in lalmonirhat,Laravel expert in rangpur,news portal in lalmonirhat,news portal,laravel news portal in bd,news portal in bd,laravel bangla news portal,laravel ecommerce,laravel ecommerce in bd,ecommerce,bd ecommerce,woocommerce,wordpress ecommerce,ecommerce website,ecommerce website in bd,ecommerce website in lalmonirhat,wordpress news portal,news theme,laravel theme,laravel news portal theme,bd theme,themebazar,epaper theme,laravel epaper,it solution bd,itsolutionbd,shadhin it solution,shadhinitsolution.com,web designer in bhola,software developer in bhola,graphics designer in bhola">
    <meta name="author" content="{{ $gs->title }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ __('Product') }} - {{ $gs->title }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:image" content="https://www.creativedesign.com.bd/assets/images/logo/theme.jpg" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $gs->title }}" />
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ __('Product') }} - {{ $gs->title }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="https://www.creativedesign.com.bd/assets/images/logo/theme.jpg">
@endsection

@push('styles')
<style>
.thm-page .thm-perks .featured-icon-box { height: calc(100% - 30px); }
.thm-page .thm-perks .featured-icon i { font-size: 28px; color: var(--base-dark); line-height: 60px; }
.thm-page .thm-perks .featured-dec p { margin: 0; }

.thm-page .thm-store-head { padding-bottom: 30px; }
.thm-page .thm-store-head .section-desc p { max-width: 640px; margin: 14px auto 0; }

.thm-page .thm-card { height: calc(100% - 30px); align-items: stretch; gap: 18px; padding: 24px; }
.thm-page .thm-card:hover { margin: 15px 0; }
.thm-page .thm-card .prt-authorbox { justify-content: space-between; width: 100%; }
.thm-page .thm-card-badge { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 500; color: var(--base-dark); }
.thm-page .thm-card-badge i { width: 36px; height: 36px; border-radius: 10px; background: var(--base-grey); color: var(--primary-ink, #946600); display: inline-flex; align-items: center; justify-content: center; font-size: 17px; }
.thm-page .thm-card-price { background: var(--base-skin); color: var(--base-dark); font-weight: 700; font-size: 16px; padding: 6px 16px; border-radius: 30px; white-space: nowrap; }
.thm-page .thm-card .featured-thumbnail { width: 100%; aspect-ratio: 16 / 11; background: var(--base-grey); }
.thm-page .thm-card .featured-thumbnail img { width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; transition: transform .6s ease-in-out; }
.thm-page .thm-card:hover .featured-thumbnail img { transform: scale(1.06); }
.thm-page .thm-card .featured-content { padding-top: 0; display: flex; flex-direction: column; flex: 1 1 auto; width: 100%; }
.thm-page .thm-card .post-meta { align-self: flex-start; color: var(--base-dark); border-color: #dfe5ef; }
.thm-page .thm-card .post-title h3 a { -webkit-line-clamp: 2; line-height: 30px; font-size: 21px; }
.thm-page .thm-card-desc { color: #5b6880; font-size: 15px; line-height: 1.7; margin: 10px 0 20px; }
.thm-page .thm-card-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: auto; }
.thm-page .thm-card-actions form { margin: 0; }
.thm-page .thm-card-actions .prt-btn { padding: 12px 22px 13px; font-size: 15px; border-radius: 30px; }
.thm-page .thm-card-actions .prt-btn i { margin-left: 6px; font-size: 13px; }

.thm-page .thm-empty { background: var(--base-grey); border-radius: 20px; padding: 60px 30px; text-align: center; }
.thm-page .thm-empty i { font-size: 46px; color: var(--primary-ink, #946600); display: inline-block; margin-bottom: 18px; }
.thm-page .thm-empty h3 { color: var(--base-dark); font-size: 24px; margin-bottom: 8px; }
.thm-page .thm-empty p { margin: 0; color: #5b6880; }

.thm-page .thm-pagination { margin-top: 30px; display: flex; justify-content: center; }
.thm-page .thm-pagination nav { display: flex; justify-content: center; }
.thm-page .thm-pagination nav > div:first-child { display: none; }
.thm-page .thm-pagination svg { width: 20px; }

@media (max-width: 767px) {
    .thm-page .thm-card { padding: 18px; }
}
</style>
@endpush

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Our premium [themes]',
        'subtitle' => 'Choose a modern, fully responsive design for your business — ready to launch.',
        'crumb' => 'Themes',
    ])

    @php
        $products = \App\Models\Product::where('status', 1)->orderBy('id', 'desc')->paginate(9);
    @endphp

    <div class="thm-page">
        <section class="prt-row thm-perks bg-base-grey clearfix pb-70 res-991-pb-40">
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
                                <div class="featured-dec"><p>We set the theme up on your domain so you can go live fast.</p></div>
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

        <section class="prt-row thm-store clearfix">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-12">
                        <div class="thm-store-head">
                            <div class="section-title-block text-center">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Theme store</h2></div></div>
                                <div class="section-title"><h3 class="title">Ready-made websites, <span>built to grow</span></h3></div>
                                <div class="section-desc"><p>Every theme is responsive, fast and comes with free installation and ongoing support.</p></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    @forelse($products as $product)
                        <div class="col-lg-4 col-md-6 wow fadeInUp">
                            <div class="featured-imagebox featured-imagebox-post style3 thm-card">
                                <div class="prt-authorbox">
                                    <span class="thm-card-badge"><i class="flaticon-medal"></i> Premium theme</span>
                                    <span class="thm-card-price">{{ $product->priceLabel(true) }}</span>
                                </div>
                                <div class="featured-thumbnail">
                                    <a href="{{ route('frontend.product.details', $product->slug) }}">
                                        <img src="{{ asset_image('assets/images/products/'.$product->photo) }}"
                                             alt="{{ $product->name }}"
                                             loading="lazy">
                                    </a>
                                    <div class="prt-btn-waprre"><a href="{{ route('frontend.product.details', $product->slug) }}" aria-label="View {{ $product->name }}"></a></div>
                                </div>
                                <div class="featured-content">
                                    <div class="post-meta">
                                        <span class="prt-meta-line category"><a href="{{ route('frontend.product.details', $product->slug) }}">{{ $product->is_digital ? 'Instant delivery' : 'Website theme' }}</a></span>
                                    </div>
                                    <div class="post-title featured-title">
                                        <h3><a href="{{ route('frontend.product.details', $product->slug) }}">{{ $product->name }}</a></h3>
                                    </div>
                                    <p class="thm-card-desc">{{ Str::limit($product->description, 80) }}</p>

                                    <div class="thm-card-actions">
                                        <a href="{{ route('frontend.product.details', $product->slug) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Details</a>
                                        @if($product->is_digital && $product->isDeliverableDigital())
                                            @auth
                                                @if($product->hasSubscription())
                                                    <a href="{{ route('digital-product.checkout', $product) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Buy now <i class="ti-arrow-right"></i></a>
                                                @elseif($product->needsDomainAtCheckout())
                                                    <button type="button"
                                                            class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor js-theme-buy"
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
                                            <a href="{{ $product->purchase_link }}" target="_blank" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Buy <i class="ti-arrow-right"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="thm-empty">
                                <i class="flaticon-cube"></i>
                                <h3>No themes available yet</h3>
                                <p>Please check back soon — new themes are on the way.</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="thm-pagination">
                    {{ $products->links() }}
                </div>
            </div>
        </section>
    </div>

    @auth
        @include('frontend.partials.theme-buy-modal')
    @endauth
@endsection
