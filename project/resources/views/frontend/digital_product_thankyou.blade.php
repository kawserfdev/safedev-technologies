@extends('layouts.front')

@section('meta')
    <title>{{ $type === 'pending' ? 'Payment pending' : 'Order not completed' }} - {{ $gs->title }}</title>
    <meta name="robots" content="noindex, nofollow">
@endsection

@push('styles')
<style>
.ty-page .ty-card { background: var(--base-white); border-radius: 20px; padding: 46px 40px 40px; box-shadow: 0 3px 15px 0 rgba(43, 52, 59, .10); border-top: 5px solid var(--base-skin); }
.ty-page .ty-card.is-error { border-top-color: #d63031; }
.ty-page .ty-head { text-align: center; margin-bottom: 28px; }
.ty-page .ty-icon { width: 84px; height: 84px; margin: 0 auto 22px; border-radius: 22px; font-size: 36px; display: flex; align-items: center; justify-content: center; }
.ty-page .ty-icon.pending { background: #fff4e0; color: #b26a00; }
.ty-page .ty-icon.error { background: #fdecec; color: #d63031; }
.ty-page .ty-head .section-title-block { margin-bottom: 10px; }
.ty-page .ty-head p { color: #5b6880; margin: 0; }
.ty-page .ty-alert { display: flex; gap: 12px; align-items: flex-start; border-radius: 12px; padding: 14px 18px; margin-bottom: 26px; font-size: 15px; background: #fff4e0; color: #8a5300; }
.ty-page .ty-alert i { margin-top: 3px; }
.ty-page .ty-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 30px; }
.ty-page .ty-item { background: var(--base-grey); border-radius: 12px; padding: 14px 16px; }
.ty-page .ty-item .label { font-size: 12px; color: #5b6880; margin-bottom: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; }
.ty-page .ty-item .value { font-size: 15px; color: var(--base-dark); font-weight: 600; word-break: break-word; }
.ty-page .ty-actions { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; }
.ty-page .ty-actions .prt-btn { border-radius: 30px; }
.ty-page .ty-actions .prt-btn i { margin-right: 8px; }
@media (max-width: 767px) {
    .ty-page .ty-card { padding: 34px 18px 26px; }
    .ty-page .ty-grid { grid-template-columns: 1fr; }
    .ty-page .ty-actions .prt-btn { flex: 1 1 100%; }
}
</style>
@endpush

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => $type === 'pending' ? 'Payment [pending]' : 'Order [not completed]',
        'subtitle' => $type === 'pending' ? 'We have received your payment and it is being verified.' : 'Something went wrong while processing your order.',
        'crumb' => 'Order status',
    ])

    <div class="ty-page">
        <section class="prt-row bg-base-grey clearfix">
            <div class="container">
                <div class="row justify-content-center wow fadeInUp">
                    <div class="col-lg-8 col-xl-7">
                        <div class="ty-card {{ $type === 'pending' ? '' : 'is-error' }}">
                            <div class="ty-head">
                                @if($type === 'pending')
                                    <div class="ty-icon pending"><i class="flaticon-clock"></i></div>
                                    <div class="section-title-block text-center">
                                        <div class="subtitle-wrapper"><div class="subtitle"><h2>Order status</h2></div></div>
                                        <div class="section-title"><h3 class="title">Payment <span>pending</span></h3></div>
                                    </div>
                                    <p>Your payment has been received and is being verified.</p>
                                @else
                                    <div class="ty-icon error"><i class="fas fa-times"></i></div>
                                    <div class="section-title-block text-center">
                                        <div class="subtitle-wrapper"><div class="subtitle"><h2>Order status</h2></div></div>
                                        <div class="section-title"><h3 class="title">Order <span>not completed</span></h3></div>
                                    </div>
                                    <p>{{ $message }}</p>
                                @endif
                            </div>

                            @if($type === 'pending')
                                <div class="ty-alert"><i class="fas fa-info-circle"></i><div>{{ $message }}</div></div>
                            @endif

                            @if(!empty($order))
                                <div class="ty-grid">
                                    <div class="ty-item">
                                        <div class="label">Order no.</div>
                                        <div class="value">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                    <div class="ty-item">
                                        <div class="label">Product</div>
                                        <div class="value">{{ $order->productDisplayName() }}</div>
                                    </div>
                                    <div class="ty-item">
                                        <div class="label">Amount</div>
                                        <div class="value">৳ {{ number_format($order->amount, 0) }}</div>
                                    </div>
                                    <div class="ty-item">
                                        <div class="label">Status</div>
                                        <div class="value text-capitalize">{{ $order->status === 'pending' ? 'Pending' : ucfirst($order->status) }}</div>
                                    </div>
                                    <div class="ty-item">
                                        <div class="label">Invoice ID</div>
                                        <div class="value">{{ $invoiceId ?: ($order->invoice_id ?: '—') }}</div>
                                    </div>
                                    <div class="ty-item">
                                        <div class="label">Email</div>
                                        <div class="value">{{ $order->customer_email }}</div>
                                    </div>
                                    <div class="ty-item">
                                        <div class="label">Date</div>
                                        <div class="value">{{ $order->created_at?->format('d M Y, h:i A') }}</div>
                                    </div>
                                    @if($order->isSubscription())
                                        <div class="ty-item">
                                            <div class="label">Domain</div>
                                            <div class="value">{{ $order->install_domain ?: '—' }}</div>
                                        </div>
                                        <div class="ty-item">
                                            <div class="label">Plan</div>
                                            <div class="value">{{ \App\Models\License::CYCLES[$order->billing_cycle]['label'] }}</div>
                                        </div>
                                    @else
                                        <div class="ty-item">
                                            <div class="label">Download limit</div>
                                            <div class="value">{{ $order->download_limit }} {{ (int) $order->download_limit === 1 ? 'time' : 'times' }}</div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="ty-actions">
                                @auth
                                    @if(!empty($order) && $order->isSubscription())
                                        <a href="{{ route('user.services.index') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                            <i class="fas fa-layer-group"></i> My services
                                        </a>
                                    @else
                                        <a href="{{ route('user.digital-downloads.index') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                            <i class="fas fa-download"></i> My downloads
                                        </a>
                                    @endif
                                    <a href="{{ route('user.dashboard') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">Log in</a>
                                @endauth
                                <a href="{{ route('frontend.products') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">Browse products</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
