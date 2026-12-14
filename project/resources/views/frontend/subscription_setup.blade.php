@extends('layouts.front')

@section('meta')
    <title>Site setup - {{ $order->product->name ?? 'Subscription' }} - {{ $gs->title ?? '' }}</title>
    <meta name="robots" content="noindex, nofollow">
@endsection

@push('styles')
<style>
.sst-page .sst-card { background: var(--base-white); border-radius: 20px; padding: 40px; box-shadow: 0 3px 15px 0 rgba(43, 52, 59, .10); border-top: 5px solid var(--base-skin); }
.sst-page .sst-alert { display: flex; gap: 12px; align-items: flex-start; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; font-size: 15px; background: #e7f7ee; color: #146c3b; }
.sst-page .sst-alert i { margin-top: 3px; }
.sst-page .sst-product { display: flex; gap: 20px; align-items: center; background: var(--base-grey); border-radius: 15px; padding: 18px; margin-bottom: 24px; }
.sst-page .sst-product img { width: 96px; height: 96px; object-fit: cover; object-position: top; border-radius: 12px; flex-shrink: 0; background: var(--base-white); }
.sst-page .sst-badge { display: inline-flex; align-items: center; gap: 6px; background: #e7f7ee; color: #146c3b; border-radius: 30px; padding: 4px 12px; font-size: 13px; font-weight: 600; margin-bottom: 8px; }
.sst-page .sst-product h4 { color: var(--base-dark); font-size: 20px; line-height: 1.35; font-weight: 500; margin: 0 0 4px; }
.sst-page .sst-meta { color: #5b6880; font-size: 14px; }
.sst-page .sst-actions { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; margin-top: 24px; }
.sst-page .sst-actions .prt-btn { border-radius: 30px; }
.sst-page .sst-actions .prt-btn i { margin-right: 8px; }
@media (max-width: 767px) {
    .sst-page .sst-card { padding: 28px 18px; }
    .sst-page .sst-product { flex-direction: column; text-align: center; }
}
</style>
@endpush

@section('contents')
@include('frontend.partials.page-banner', [
    'title' => 'Your site is [ready]',
    'subtitle' => 'Connect your domain and log in to your admin panel.',
    'crumb' => 'Site setup',
])

<div class="sst-page">
    <section class="prt-row bg-base-grey clearfix">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 col-xl-8">
                    <div class="sst-card">
                        @if(session('success'))
                            <div class="sst-alert"><i class="fas fa-check-circle"></i><div>{{ session('success') }}</div></div>
                        @endif

                        <div class="sst-product">
                            @if($order->product?->photo)
                                <img src="{{ asset_image('assets/images/products/'.$order->product->photo) }}" alt="{{ $order->product->name }}">
                            @endif
                            <div>
                                <span class="sst-badge"><i class="fas fa-check-circle"></i> Subscription active</span>
                                <h4>{{ $order->product->name ?? 'Subscription' }}</h4>
                                <div class="sst-meta">
                                    {{ \App\Models\License::CYCLES[$order->billing_cycle]['label'] ?? '' }} plan
                                    · Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                    @if($order->license?->expiry_date)
                                        · Renews {{ \Carbon\Carbon::parse($order->license->expiry_date)->format('d M Y') }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        @include('frontend.partials.subscription-access-steps', ['access' => $access])

                        <div class="sst-actions">
                            @auth
                                <a href="{{ $order->license_id ? route('user.services.show', $order->license_id) : route('user.services.index') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                    <i class="fas fa-layer-group"></i> My services
                                </a>
                            @endauth
                            <a href="{{ $access['admin_url'] }}" target="_blank" rel="noopener" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">
                                <i class="fas fa-arrow-up-right-from-square"></i> Open admin panel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
