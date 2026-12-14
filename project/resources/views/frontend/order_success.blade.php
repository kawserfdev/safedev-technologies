@extends('layouts.front')

@section('meta')
    <title>Order Status - {{ $gs->title }}</title>
    <meta name="description" content="Your order and payment status.">
    <meta name="robots" content="noindex, nofollow">
@endsection

@push('styles')
<style>
    .ors-page .ors-section { padding: 80px 0 100px; }
    .ors-page .ors-card { border-radius: 30px; overflow: hidden; background: #fff; box-shadow: 0 24px 60px rgba(30, 30, 30, .09); }
    .ors-page .ors-head { position: relative; overflow: hidden; isolation: isolate; display: flex; align-items: center; gap: 24px; padding: 40px 44px; background: var(--base-dark); }
    .ors-page .ors-head::after { content: ""; position: absolute; right: -80px; top: -110px; z-index: -1; width: 300px; height: 300px; border-radius: 50%; border: 48px solid rgba(255, 255, 255, .05); }
    .ors-page .ors-status-icon { flex: none; width: 80px; height: 80px; display: grid; place-items: center; border-radius: 20px; font-size: 34px; color: var(--base-dark); background: var(--base-skin); box-shadow: 0 0 0 8px rgba(255, 255, 255, .08); }
    .ors-page .ors-success .ors-status-icon { background: #1a8a4c; color: #fff; }
    .ors-page .ors-warning .ors-status-icon { background: #d48806; color: #fff; }
    .ors-page .ors-danger .ors-status-icon { background: #c0392b; color: #fff; }
    .ors-page .ors-head-text { flex: 1; min-width: 0; }
    .ors-page .ors-head .subtitle h2 { color: #fff !important; margin-bottom: 4px; }
    .ors-page .ors-head .subtitle h2::before { color: #fff !important; }
    .ors-page .ors-head h3 { margin: 0 0 4px; font-size: 34px; line-height: 44px; font-weight: 500; color: #fff !important; }
    .ors-page .ors-head p { margin: 0; color: rgba(255, 255, 255, .78); font-size: 16px; }
    .ors-page .ors-invoice-no { flex: none; text-align: right; color: rgba(255, 255, 255, .7); font-size: 14px; }
    .ors-page .ors-invoice-no strong { display: block; color: #fff; font-size: 20px; font-family: var(--base-headingfont); font-weight: 600; }

    .ors-page .ors-body { padding: 40px 44px 44px; }
    .ors-page .ors-info { height: 100%; padding: 24px 26px; border-radius: 20px; background: var(--base-grey); }
    .ors-page .ors-info-title { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
    .ors-page .ors-info-title i { width: 44px; height: 44px; display: grid; place-items: center; border-radius: 12px; background: var(--base-skin); color: var(--base-dark); font-size: 18px; }
    .ors-page .ors-info-title h4 { margin: 0; font-size: 18px; line-height: 24px; font-weight: 500; color: var(--base-dark); }
    .ors-page .ors-info h5 { margin: 0 0 8px; font-size: 18px; font-weight: 600; color: var(--base-dark); }
    .ors-page .ors-info p { margin: 0 0 4px; font-size: 15px; line-height: 1.6; color: var(--text-muted); }
    .ors-page .ors-info p i { width: 20px; color: var(--primary-ink, #946600); }
    .ors-page .ors-kv { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 6px 0; font-size: 15px; }
    .ors-page .ors-kv > span:first-child { color: var(--text-muted); }
    .ors-page .ors-kv strong { color: var(--base-dark); font-weight: 600; }
    .ors-page .ors-pill { display: inline-block; padding: 4px 12px; border-radius: 30px; background: var(--base-dark); color: #fff; font-size: 13px; font-weight: 600; }
    .ors-page .ors-pill.skin { background: var(--base-skin); color: var(--base-dark); }
    .ors-page .ors-pill.soft { background: #fff; color: var(--base-dark); border: 1px solid #e3e8f0; }

    .ors-page .ors-items { margin: 34px 0 30px; border: 1px solid #e3e8f0; border-radius: 20px; overflow: hidden; }
    .ors-page .ors-items-head, .ors-page .ors-item { display: grid; grid-template-columns: 1fr 120px 160px; gap: 12px; align-items: center; padding: 16px 26px; }
    .ors-page .ors-items-head { background: var(--base-dark); color: #fff; font-size: 13px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; }
    .ors-page .ors-item { border-top: 1px solid #eef1f6; }
    .ors-page .ors-item:first-of-type { border-top: 0; }
    .ors-page .ors-items-head > :not(:first-child), .ors-page .ors-item > :not(:first-child) { text-align: right; }
    .ors-page .ors-item-title { font-weight: 600; color: var(--base-dark); word-break: break-word; }
    .ors-page .ors-item-sub { font-size: 13px; color: var(--text-muted); }
    .ors-page .ors-item-amount { font-weight: 700; color: var(--base-dark); }
    .ors-page .ors-free { color: #1a8a4c; font-weight: 600; }

    .ors-page .ors-totals { padding: 22px 26px; border-radius: 20px; background: var(--base-grey); }
    .ors-page .ors-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 7px 0; font-size: 15px; color: var(--text-muted); }
    .ors-page .ors-row strong { color: var(--base-dark); }
    .ors-page .ors-grand { margin-top: 6px; padding-top: 14px; border-top: 1px dashed #cfd8e6; }
    .ors-page .ors-grand span { font-weight: 600; color: var(--base-dark); font-size: 17px; }
    .ors-page .ors-grand strong { font-size: 24px; color: var(--base-skin); font-family: var(--base-headingfont); }
    .ors-page .ors-paid span, .ors-page .ors-paid strong { color: #1a8a4c; font-weight: 600; }
    .ors-page .ors-due span, .ors-page .ors-due strong { color: #c0392b; font-weight: 600; }
    .ors-page .ors-muted { font-size: 13px; }

    .ors-page .ors-actions { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-top: 40px; padding-top: 26px; border-top: 1px solid #eef1f6; }
    .ors-page .ors-link { display: inline-flex; align-items: center; gap: 8px; font-weight: 600; color: var(--base-skin); }
    .ors-page .ors-link:hover { color: var(--base-dark); }
    .ors-page .ors-actions .prt-btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; cursor: pointer; }
    .ors-page .ors-retry { margin-top: 18px; }

    .ors-page .ors-help { margin-top: 30px; }
    .ors-page .ors-help .about-featured-icon-box-inner .prt-icon-box { color: var(--base-skin); font-size: 26px; line-height: 26px; }
    .ors-page .ors-help .about-featured-title h4 { font-size: 17px; line-height: 22px; margin-bottom: 4px; }
    .ors-page .ors-help .about-featured-title p { margin: 0; font-size: 14px; line-height: 22px; }

    @media (max-width: 767px) {
        .ors-page .ors-section { padding: 50px 0 60px; }
        .ors-page .ors-card { border-radius: 22px; }
        .ors-page .ors-head { flex-direction: column; text-align: center; padding: 34px 20px; gap: 16px; }
        .ors-page .ors-head h3 { font-size: 26px; line-height: 34px; }
        .ors-page .ors-invoice-no { text-align: center; }
        .ors-page .ors-body { padding: 26px 18px; }
        .ors-page .ors-items-head { display: none; }
        .ors-page .ors-item { grid-template-columns: 1fr auto; padding: 16px 18px; }
        .ors-page .ors-item > :first-child { grid-column: 1 / -1; }
        .ors-page .ors-item > :nth-child(2) { text-align: left; }
        .ors-page .ors-actions { flex-direction: column; align-items: stretch; text-align: center; }
        .ors-page .ors-actions .ors-link { justify-content: center; }
        .ors-page .ors-actions .d-flex { flex-direction: column; }
    }
    @media print {
        .no-print, header, footer, .site-flash, .iq-page-banner, .prt-header-style-01, .ors-help { display: none !important; }
        body { background: #fff !important; }
        .ors-page .ors-section { padding: 0 !important; background: #fff !important; }
        .ors-page .ors-card { box-shadow: none !important; border: 1px solid #ddd !important; }
        .ors-page .ors-head { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .ors-page .wow { visibility: visible !important; animation: none !important; }
    }
</style>
@endpush

@section('contents')
@php
    $statusTone = $orderStatus == 'Active' ? 'success' : ($orderStatus == 'Pending' ? 'warning' : 'danger');
@endphp
<div class="ors-page">
@include('frontend.partials.page-banner', [
    'title' => $orderStatus == 'Active' ? 'Order [confirmed]' : ($orderStatus == 'Pending' ? 'Payment [pending]' : 'Payment [failed]'),
    'subtitle' => $orderStatus == 'Active'
        ? 'Thank you for your order. Your invoice and service details are below.'
        : ($orderStatus == 'Pending' ? 'Your payment is awaiting confirmation. We will activate your services once it is verified.' : 'The transaction could not be completed. You can review the details and try again.'),
    'crumb' => 'Order status',
    'crumbs' => ['Domain' => route('front.domain.search')],
])

<section class="prt-row ors-section bg-base-grey clearfix">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10">

                <div class="ors-card invoice-card wow fadeInUp">

                    <div class="ors-head ors-{{ $statusTone }}">
                        @if($orderStatus == 'Active')
                            <div class="ors-status-icon"><i class="fas fa-check"></i></div>
                            <div class="ors-head-text section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Order confirmed</h2></div></div>
                                <h3>Payment successful!</h3>
                                <p>Your order has been confirmed. Thank you for choosing us.</p>
                            </div>
                        @elseif($orderStatus == 'Pending')
                            <div class="ors-status-icon"><i class="fas fa-clock"></i></div>
                            <div class="ors-head-text section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Awaiting confirmation</h2></div></div>
                                <h3>Payment pending</h3>
                                <p>Your payment is waiting for admin confirmation.</p>
                            </div>
                        @else
                            <div class="ors-status-icon"><i class="fas fa-times"></i></div>
                            <div class="ors-head-text section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Transaction failed</h2></div></div>
                                <h3>Payment failed</h3>
                                <p>Sorry, the transaction could not be completed.</p>
                            </div>
                        @endif
                        <div class="ors-invoice-no">Invoice<strong>#{{ $order->order_number }}</strong></div>
                    </div>

                    <div class="ors-body">

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="ors-info">
                                    <div class="ors-info-title"><i class="fas fa-user"></i><h4>Customer details</h4></div>
                                    <h5>{{ $order->customer->name ?? 'Guest' }}</h5>
                                    <p><i class="fas fa-phone-alt"></i> {{ $order->customer->phone ?? 'N/A' }}</p>
                                    <p><i class="fas fa-map-marker-alt"></i> {{ $order->customer->address ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ors-info">
                                    <div class="ors-info-title"><i class="fas fa-file-invoice"></i><h4>Order details</h4></div>
                                    <div class="ors-kv"><span>Invoice</span><strong>#{{ $order->order_number }}</strong></div>
                                    <div class="ors-kv"><span>Date</span><strong>{{ $order->created_at->format('d M, Y') }}</strong></div>
                                    <div class="ors-kv"><span>Method</span><span class="ors-pill">{{ $order->payment_method }}</span></div>
                                </div>
                            </div>
                        </div>

                        <div class="ors-items">
                            <div class="ors-items-head">
                                <span>Description</span>
                                <span>Type</span>
                                <span>Amount (BDT)</span>
                            </div>

                            @if($hostingPlan)
                            @php
                                $userHosting = $userHosting ?? \App\Models\UserHosting::where('order_id', $order->id)->first();
                                $hostingCycle = optional($userHosting)->billing_cycle ?? 'Yearly';
                                $hostingAmount = (float) (optional($userHosting)->amount ?? (
                                    \App\Services\DomainHostingPricingService::isMonthlyCycle($hostingCycle)
                                        ? $hostingPlan->price_monthly
                                        : $hostingPlan->price_yearly
                                ));
                                $hostingCycleLabel = \App\Services\DomainHostingPricingService::isMonthlyCycle($hostingCycle)
                                    ? 'Monthly'
                                    : 'Yearly';
                            @endphp
                            <div class="ors-item">
                                <div>
                                    <div class="ors-item-title">{{ $hostingPlan->name }}</div>
                                    <div class="ors-item-sub">Hosting package ({{ $hostingCycleLabel }})</div>
                                </div>
                                <div><span class="ors-pill skin">Hosting</span></div>
                                <div class="ors-item-amount">৳ {{ number_format($hostingAmount, 2) }}</div>
                            </div>
                            @endif

                            <div class="ors-item">
                                <div>
                                    <div class="ors-item-title">{{ $order->description }}</div>
                                    <div class="ors-item-sub">
                                        @if(\Illuminate\Support\Str::contains($order->description, 'Hosting Order'))
                                            Linked / existing domain
                                        @else
                                            Domain registration
                                        @endif
                                    </div>
                                </div>
                                <div><span class="ors-pill soft">Domain</span></div>
                                <div class="ors-item-amount">
                                    @php
                                        $domainPrice = $order->total_amount - ($hostingAmount ?? 0);
                                    @endphp

                                    @if($domainPrice <= 0)
                                        <span class="ors-free">Free / included</span>
                                    @else
                                        ৳ {{ number_format($domainPrice, 2) }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-end">
                            <div class="col-md-7 col-lg-6">
                                <div class="ors-totals">
                                    <div class="ors-row"><span>Subtotal</span><strong>৳ {{ number_format($order->total_amount, 2) }}</strong></div>
                                    <div class="ors-row"><span>Discount</span><strong>৳ 0.00</strong></div>
                                    <div class="ors-row ors-grand"><span>Grand total</span><strong>৳ {{ number_format($order->total_amount, 2) }}</strong></div>
                                    <div class="ors-row ors-paid"><span><i class="fas fa-check-circle"></i> Paid</span><strong>৳ {{ number_format($order->paid_amount, 2) }}</strong></div>

                                    @if($order->due_amount > 0)
                                    <div class="ors-row ors-due"><span><i class="fas fa-exclamation-circle"></i> Due</span><strong>৳ {{ number_format($order->due_amount, 2) }}</strong></div>
                                    @else
                                    <div class="ors-row ors-muted"><span>Due</span><span>৳ 0.00</span></div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="ors-actions no-print">
                            <a href="{{ route('frontend.invoice.live', $order->order_number) }}?token={{ $order->hash_token }}" target="_blank" class="ors-link">
                                <i class="fas fa-external-link-alt"></i> View online copy
                            </a>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('user.dashboard') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">
                                    <i class="fas fa-th-large"></i> Dashboard
                                </a>
                                <button type="button" onclick="window.print()" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                    <i class="fas fa-print"></i> Print invoice
                                </button>
                            </div>
                        </div>

                        @if($orderStatus == 'Cancelled')
                        <div class="ors-retry no-print">
                            <a href="{{ route('front.domain.search') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor w-100">Payment failed? Try again</a>
                        </div>
                        @endif

                    </div>
                </div>

                <div class="row ors-help no-print wow fadeInUp">
                    <div class="col-md-4 mb-20">
                        <div class="about-featured-icon-box-inner d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content"><div class="about-featured-title"><h4>Manage your services</h4><p>Track domains and hosting from your dashboard.</p></div></div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-20">
                        <div class="about-featured-icon-box-inner d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content"><div class="about-featured-title"><h4>Keep your invoice</h4><p>Print or download a copy for your records.</p></div></div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-20">
                        <div class="about-featured-icon-box-inner d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content"><div class="about-featured-title"><h4>We are here to help</h4><p>Contact our team with any question about your order.</p></div></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
</div>
@endsection
