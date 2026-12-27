@extends('layouts.front')

@section('meta')
    <title>Configure Your Order - {{ $gs->title }}</title>
    <meta name="description" content="Choose your billing plan, enter your details and complete your domain and hosting order securely.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="{{ url()->current() }}">
@endsection

@push('styles')
<style>
    .dcf-page .dcf-section { padding: 80px 0 100px; }
    .dcf-page .dcf-steps { display: flex; justify-content: space-between; list-style: none; padding: 0 !important; margin: 0 auto 60px; max-width: 640px; position: relative; }
    .dcf-page .dcf-steps::before { content: ""; position: absolute; left: 30px; right: 30px; top: 29px; height: 2px; background: #d9e1ee; }
    .dcf-page .dcf-steps li { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: center; gap: 10px; }
    .dcf-page .dcf-step-dot { width: 60px; height: 60px; display: grid; place-items: center; border-radius: 15px; background: #fff; border: 1px solid #e6e0d4; color: var(--text-muted); font-size: 20px; font-weight: 600; box-shadow: 0 10px 24px rgba(30, 30, 30, .06); }
    .dcf-page .dcf-steps li.done .dcf-step-dot { background: var(--base-dark); border-color: var(--base-dark); color: #fff; }
    .dcf-page .dcf-steps li.active .dcf-step-dot { background: var(--base-skin); border-color: var(--base-skin); color: var(--base-dark); box-shadow: 0 0 0 6px var(--accent-shadow-xs, rgba(254, 196, 24, .22)); }
    .dcf-page .dcf-step-label { font-size: 15px; font-weight: 600; color: var(--base-dark); }
    .dcf-page .dcf-steps li:not(.done):not(.active) .dcf-step-label { color: var(--text-muted); }

    .dcf-page .dcf-alert { display: flex; gap: 10px; align-items: flex-start; padding: 14px 18px; margin-bottom: 24px; border-radius: 15px; background: #fde8e8; color: #c0392b; font-weight: 500; }
    .dcf-page .dcf-card { padding: 44px; border-radius: 30px; background: #fff; box-shadow: 0 20px 50px rgba(0, 23, 70, .07); }
    .dcf-page .dcf-card .section-title-block .section-title h3.title { font-size: 34px; line-height: 44px; margin-bottom: 8px; }
    .dcf-page .dcf-card .section-title-block p { margin: 0; color: var(--text-muted); }
    .dcf-page .dcf-group { padding-top: 30px; margin-top: 30px; border-top: 1px solid #eef1f6; }
    .dcf-page .dcf-group-title { display: flex; align-items: center; gap: 12px; margin: 0 0 18px; font-size: 20px; line-height: 26px; font-weight: 500; color: var(--base-dark); }
    .dcf-page .dcf-group-title i { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 12px; background: var(--base-grey); color: var(--base-skin); font-size: 16px; }

    .dcf-page .dcf-field { margin-bottom: 22px; }
    .dcf-page .dcf-field > label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; color: var(--base-dark); }
    .dcf-page .dcf-field input[type="text"],
    .dcf-page .dcf-field textarea { width: 100%; height: 52px; margin: 0; padding: 0 18px; border: 1px solid #e3e8f0; border-radius: 12px; background: #fff; color: var(--base-dark); font-size: 15px; outline: none; transition: border-color .2s, box-shadow .2s; }
    .dcf-page .dcf-field textarea { height: auto; min-height: 100px; padding: 14px 18px; resize: vertical; }
    .dcf-page .dcf-field input[type="text"]:focus,
    .dcf-page .dcf-field textarea:focus { border-color: var(--base-skin); box-shadow: 0 0 0 4px var(--accent-shadow-xs, rgba(254, 196, 24, .22)); }
    .dcf-page .dcf-hint { display: block; margin-top: 10px; color: var(--text-muted); font-size: 13px; }

    .dcf-page .billing-years-group, .dcf-page .billing-period-group { display: flex; gap: 12px; flex-wrap: wrap; }
    .dcf-page .billing-year-card, .dcf-page .billing-period-card { position: relative; flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 0; padding: 18px 12px; border: 1px solid #e3e8f0; border-radius: 15px; background: #fff; text-align: center; cursor: pointer; transition: all .25s; }
    .dcf-page .billing-year-card { min-width: 90px; }
    .dcf-page .billing-period-card { min-width: 140px; }
    .dcf-page .billing-year-card:hover, .dcf-page .billing-period-card:hover { border-color: var(--base-skin); }
    .dcf-page .billing-year-card input, .dcf-page .billing-period-card input { position: absolute; opacity: 0; width: 0; height: 0; }
    .dcf-page .billing-year-card.selected, .dcf-page .billing-period-card.selected { border-color: var(--base-skin); background: var(--base-skin); box-shadow: 0 12px 26px var(--accent-shadow-sm, rgba(254, 196, 24, .25)); }
    .dcf-page .billing-year-card .years-num { font-size: 28px; line-height: 1; font-weight: 700; color: var(--base-dark); font-family: var(--base-headingfont); }
    .dcf-page .billing-year-card .years-label { margin-top: 4px; font-size: 13px; font-weight: 500; color: var(--text-muted); }
    .dcf-page .billing-period-card .period-title { font-size: 16px; font-weight: 600; color: var(--base-dark); }
    .dcf-page .billing-period-card .period-price { margin-top: 4px; font-size: 14px; font-weight: 600; color: var(--base-skin-ink, #946600); }
    .dcf-page :is(.billing-year-card, .billing-period-card).selected :is(.years-num, .years-label, .period-title, .period-price) { color: var(--base-dark); }

    .dcf-page .payment-card { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; margin: 0; padding: 18px 22px; border: 1px solid var(--base-skin); border-radius: 15px; background: var(--base-grey); cursor: pointer; }
    .dcf-page .payment-card .pay-logo { width: 60px; height: 60px; display: grid; place-items: center; border-radius: 15px; background: var(--base-skin); color: var(--base-dark); font-size: 24px; }
    .dcf-page .payment-card .pay-text { flex: 1; min-width: 160px; }
    .dcf-page .payment-card .pay-text b { display: block; font-size: 17px; font-weight: 600; color: var(--base-dark); }
    .dcf-page .payment-card .pay-text small { font-size: 14px; color: var(--text-muted); }
    .dcf-page .payment-card .check-icon { color: var(--base-skin); font-size: 26px; }
    .dcf-page .dcf-submit { display: flex; justify-content: flex-end; margin-top: 36px; }
    .dcf-page .dcf-submit .prt-btn, .dcf-page .dcf-summary .prt-btn { cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 10px; }

    .dcf-page .dcf-trust { margin-top: 30px; }
    .dcf-page .dcf-trust .about-featured-icon-box-inner .prt-icon-box { color: var(--base-skin); font-size: 26px; line-height: 26px; }
    .dcf-page .dcf-trust .about-featured-title h4 { font-size: 17px; line-height: 22px; margin-bottom: 4px; }
    .dcf-page .dcf-trust .about-featured-title p { margin: 0; font-size: 14px; line-height: 22px; }

    .dcf-page .dcf-summary { border-radius: 30px; overflow: hidden; background: #fff; box-shadow: 0 20px 50px rgba(0, 23, 70, .08); }
    .dcf-page .dcf-summary-head { position: relative; overflow: hidden; padding: 28px 30px; background: var(--base-dark); }
    .dcf-page .dcf-summary-head::after { content: ""; position: absolute; right: -50px; top: -60px; width: 160px; height: 160px; border-radius: 50%; border: 26px solid rgba(255, 255, 255, .05); }
    .dcf-page .dcf-summary-head span { display: block; margin-bottom: 4px; font-size: 13px; letter-spacing: .5px; text-transform: uppercase; color: rgba(255, 255, 255, .65); }
    .dcf-page .dcf-summary-head h4 { margin: 0; font-size: 22px; font-weight: 500; color: #fff !important; }
    .dcf-page .dcf-summary-body { padding: 26px 30px 30px; }
    .dcf-page .dcf-item { display: flex; gap: 16px; padding-bottom: 20px; margin-bottom: 20px; border-bottom: 1px dashed #d9e1ee; }
    .dcf-page .dcf-item-icon { flex: none; width: 48px; height: 48px; display: grid; place-items: center; border-radius: 12px; background: var(--base-grey); color: var(--base-skin); font-size: 18px; }
    .dcf-page .dcf-item-body { flex: 1; min-width: 0; }
    .dcf-page .dcf-item-label { display: block; font-size: 12px; font-weight: 600; letter-spacing: .5px; text-transform: uppercase; color: var(--base-skin); }
    .dcf-page .dcf-item h5 { margin: 4px 0 2px; font-size: 18px; font-weight: 600; color: var(--base-dark); }
    .dcf-page .dcf-meta { display: block; color: var(--text-muted); font-size: 13px; }
    .dcf-page .dcf-line { display: flex; justify-content: space-between; gap: 10px; margin-top: 10px; font-size: 14px; color: var(--text-muted); }
    .dcf-page .dcf-line .text-dark { color: var(--base-dark) !important; }
    .dcf-page .dcf-line .text-success { color: #1a8a4c !important; }
    .dcf-page .dcf-total { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 18px 20px; margin-bottom: 18px; border-radius: 15px; background: var(--base-grey); }
    .dcf-page .dcf-total span { font-weight: 600; color: var(--base-dark); }
    .dcf-page .dcf-total strong { font-size: 26px; font-weight: 700; color: var(--base-skin); font-family: var(--base-headingfont); }
    .dcf-page .dcf-note { display: flex; gap: 10px; padding: 12px 16px; margin-bottom: 10px; border-radius: 12px; background: var(--base-grey); color: var(--text-muted); font-size: 13px; line-height: 1.6; }
    .dcf-page .dcf-note i { margin-top: 3px; color: var(--base-skin); }
    .dcf-page .dcf-note.success { background: #e6f7ee; color: #1a8a4c; }
    .dcf-page .dcf-note.success i { color: #1a8a4c; }
    .dcf-page .dcf-note.d-none { display: none !important; }
    @media (min-width: 992px) { .dcf-page .sticky-sidebar { position: sticky; top: 110px; z-index: 10; } }
    @media (max-width: 991px) { .dcf-page .dcf-card { padding: 34px 28px; } }
    @media (max-width: 767px) {
        .dcf-page .dcf-section { padding: 50px 0 60px; }
        .dcf-page .dcf-steps { margin-bottom: 36px; }
        .dcf-page .dcf-step-dot { width: 48px; height: 48px; font-size: 17px; }
        .dcf-page .dcf-steps::before { top: 23px; }
        .dcf-page .dcf-card { padding: 26px 18px; border-radius: 22px; }
        .dcf-page .dcf-card .section-title-block .section-title h3.title { font-size: 26px !important; line-height: 34px !important; }
        .dcf-page .dcf-summary { border-radius: 22px; }
        .dcf-page .dcf-summary-head, .dcf-page .dcf-summary-body { padding-left: 20px; padding-right: 20px; }
    }
</style>
@endpush

@section('contents')
@php
    $isOwnDomain = (isset($isExistingDomain) && $isExistingDomain) || request()->get('type') == 'existing' || request()->get('domain_type') == 'existing';
    $domainYearly = (float) ($pricingPreview['domain_price_yearly'] ?? 0);
    $hostingYearly = (float) ($pricingPreview['hosting_price_yearly'] ?? 0);
    $hostingMonthly = (float) ($pricingPreview['hosting_price_monthly'] ?? optional($hostingPlan)->price_monthly ?? 0);
    $freeFirstYear = (bool) ($pricingPreview['free_domain_first_year'] ?? false);
    $hasMonthlyPrice = $hostingPlan && $hostingMonthly > 0;
    $defaultPeriod = request('billing_period') === 'monthly' && $hasMonthlyPrice ? 'monthly' : 'yearly';
@endphp
<div class="dcf-page">
@include('frontend.partials.page-banner', [
    'title' => 'Configure your [order]',
    'subtitle' => 'Choose your billing plan, add your details and complete your order securely.',
    'crumb' => 'Configure',
    'crumbs' => ['Domain' => route('front.domain.search')],
])

<section class="prt-row dcf-section bg-base-grey clearfix">
    <div class="container">
        <ol class="dcf-steps wow fadeInUp">
            <li class="done"><span class="dcf-step-dot"><i class="fas fa-check"></i></span><span class="dcf-step-label">Search</span></li>
            <li class="active"><span class="dcf-step-dot">2</span><span class="dcf-step-label">Configure</span></li>
            <li><span class="dcf-step-dot">3</span><span class="dcf-step-label">Payment</span></li>
        </ol>

        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                @if(session('error'))
                    <div class="dcf-alert"><i class="fas fa-exclamation-circle mt-1"></i><span>{{ session('error') }}</span></div>
                @endif

                <div class="dcf-card wow fadeInUp">
                    <div class="section-title-block">
                        <div class="subtitle-wrapper"><div class="subtitle"><h2>Checkout</h2></div></div>
                        <div class="section-title"><h3 class="title">Customer details &amp; <span>payment</span></h3></div>
                        <p>Fill in your information to complete the order.</p>
                    </div>

                    <form action="{{ route('front.domain.order') }}" method="POST" id="orderForm">
                        @csrf
                        <input type="hidden" name="domain" value="{{ $domain }}">
                        @if($isOwnDomain)
                            <input type="hidden" name="domain_type" value="existing">
                        @endif
                        @if($hostingPlan)
                            <input type="hidden" name="plan_id" value="{{ $hostingPlan->id }}">
                        @endif

                        <div class="dcf-group">
                            <h4 class="dcf-group-title"><i class="fas fa-calendar-alt"></i> Billing plan</h4>

                            @if($hostingPlan)
                            <div class="dcf-field">
                                <label>Hosting billing cycle</label>
                                <div class="billing-period-group" id="billingPeriodGroup">
                                    @if($hasMonthlyPrice)
                                    <label class="billing-period-card {{ $defaultPeriod === 'monthly' ? 'selected' : '' }}" data-period="monthly">
                                        <input type="radio" name="billing_period" value="monthly" {{ $defaultPeriod === 'monthly' ? 'checked' : '' }}>
                                        <span class="period-title">Monthly</span>
                                        <span class="period-price">৳ {{ number_format($hostingMonthly, 0) }}/month</span>
                                    </label>
                                    @endif
                                    <label class="billing-period-card {{ $defaultPeriod === 'yearly' ? 'selected' : '' }}" data-period="yearly">
                                        <input type="radio" name="billing_period" value="yearly" {{ $defaultPeriod === 'yearly' ? 'checked' : '' }}>
                                        <span class="period-title">Yearly</span>
                                        <span class="period-price">৳ {{ number_format($hostingYearly, 0) }}/year</span>
                                    </label>
                                </div>
                            </div>
                            @else
                                <input type="hidden" name="billing_period" value="yearly">
                            @endif

                            <div class="dcf-field mb-0" id="billingYearsWrap">
                                <label id="billingYearsTitle"><i class="fas fa-calendar-alt me-1"></i> How many years would you like to buy?</label>
                                <div class="billing-years-group" id="billingYearsGroup">
                                    @foreach([1, 2, 3] as $y)
                                    <label class="billing-year-card {{ $y === 1 ? 'selected' : '' }}" data-years="{{ $y }}">
                                        <input type="radio" name="billing_years" value="{{ $y }}" {{ $y === 1 ? 'checked' : '' }}>
                                        <span class="years-num">{{ $y }}</span>
                                        <span class="years-label">{{ $y === 1 ? 'Year' : 'Years' }}</span>
                                    </label>
                                    @endforeach
                                </div>
                                <small class="dcf-hint" id="billingYearsHint">Both domain and hosting prices are calculated for the selected number of years.</small>
                            </div>
                        </div>

                        <div class="dcf-group">
                            <h4 class="dcf-group-title"><i class="fas fa-user"></i> Your details</h4>
                            <div class="row gx-md-4">
                                <div class="col-md-6 dcf-field">
                                    <label for="customerName">Full name</label>
                                    <input type="text" id="customerName" name="customer_name"
                                           value="{{ old('customer_name', optional($user)->name) }}" required placeholder="Enter your full name">
                                </div>
                                <div class="col-md-6 dcf-field">
                                    <label for="customerPhone">Phone number</label>
                                    <input type="text" id="customerPhone" name="customer_phone"
                                           value="{{ old('customer_phone', optional($user)->phone) }}" required placeholder="Enter your phone number">
                                </div>
                                <div class="col-12 dcf-field mb-0">
                                    <label for="customerAddress">Address</label>
                                    <textarea id="customerAddress" name="customer_address" rows="2"
                                              required placeholder="Enter your full address">{{ old('customer_address', optional($user)->address) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="dcf-group">
                            <h4 class="dcf-group-title"><i class="fas fa-wallet"></i> Payment method</h4>
                            <div class="payment-selection-wrapper">
                                <input type="radio" class="btn-check" name="payment_method" id="creativepay" value="CreativePay" checked required>
                                <label class="payment-card active-card" for="creativepay">
                                    <span class="pay-logo"><i class="fas fa-mobile-alt"></i></span>
                                    <span class="pay-text">
                                        <b>Surokkha Pay &mdash; online payment</b>
                                        <small>Pay with bKash, Nagad or Rocket</small>
                                    </span>
                                    <span class="check-icon"><i class="fas fa-check-circle"></i></span>
                                </label>
                            </div>
                        </div>

                        <div class="dcf-submit d-none d-lg-flex">
                            <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                Complete order <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="row dcf-trust wow fadeInUp">
                    <div class="col-md-4 mb-20">
                        <div class="about-featured-icon-box-inner d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content"><div class="about-featured-title"><h4>Secure checkout</h4><p>Payments are processed by a trusted gateway.</p></div></div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-20">
                        <div class="about-featured-icon-box-inner d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content"><div class="about-featured-title"><h4>Instant activation</h4><p>Services start as soon as payment succeeds.</p></div></div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-20">
                        <div class="about-featured-icon-box-inner d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content"><div class="about-featured-title"><h4>Expert support</h4><p>We are here to help at every step.</p></div></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="dcf-summary sticky-sidebar wow fadeInUp">
                    <div class="dcf-summary-head">
                        <span>Review</span>
                        <h4><i class="fas fa-receipt me-2"></i>Order summary</h4>
                    </div>
                    <div class="dcf-summary-body" id="orderSummary"
                         data-own-domain="{{ $isOwnDomain ? '1' : '0' }}"
                         data-domain-yearly="{{ $domainYearly }}"
                         data-hosting-yearly="{{ $hostingYearly }}"
                         data-hosting-monthly="{{ $hostingMonthly }}"
                         data-free-first-year="{{ $freeFirstYear ? '1' : '0' }}">

                        <div class="dcf-item">
                            <div class="dcf-item-icon"><i class="fas fa-globe"></i></div>
                            <div class="dcf-item-body">
                                <span class="dcf-item-label">{{ $isOwnDomain ? 'Hosting domain' : 'Selected domain' }}</span>
                                <h5 class="text-break">{{ $domain }}</h5>
                                <div class="dcf-line">
                                    <span id="domainPeriodLabel">Registration (1 year)</span>
                                    <span class="fw-bold text-dark small" id="domainPriceDisplay">৳ 0.00</span>
                                </div>
                            </div>
                        </div>

                        @if($hostingPlan)
                        <div class="dcf-item">
                            <div class="dcf-item-icon"><i class="fas fa-server"></i></div>
                            <div class="dcf-item-body">
                                <span class="dcf-item-label">Selected hosting</span>
                                <h5>{{ $hostingPlan->name }}</h5>
                                <small class="dcf-meta">Category: {{ $hostingPlan->category }}</small>
                                <div class="dcf-line">
                                    <span id="hostingPeriodLabel">Hosting (1 year)</span>
                                    <span class="fw-bold text-dark small" id="hostingPriceDisplay">৳ {{ number_format($hostingYearly, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="dcf-total">
                            <span>Grand total</span>
                            <strong id="grandTotalDisplay">৳ 0.00</strong>
                        </div>

                        <div class="dcf-note success d-none" id="freeDomainAlert">
                            <i class="fas fa-gift"></i> Your first year of domain registration is free &mdash; additional years are charged.
                        </div>

                        <div class="dcf-note" id="billingInfoAlert">
                            <i class="fas fa-shield-alt"></i> Once payment succeeds, your service period is set according to the selected plan.
                        </div>

                        <div class="d-lg-none mt-4">
                            <button type="submit" form="orderForm" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor w-100">
                                Place order &amp; pay <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const summary = document.getElementById('orderSummary');
    if (!summary) return;
    const isOwnDomain = summary.dataset.ownDomain === '1';
    const domainYearly = parseFloat(summary.dataset.domainYearly) || 0;
    const hostingYearly = parseFloat(summary.dataset.hostingYearly) || 0;
    const hostingMonthly = parseFloat(summary.dataset.hostingMonthly) || 0;
    const freeFirstYear = summary.dataset.freeFirstYear === '1';
    const hasHosting = hostingYearly > 0 || hostingMonthly > 0;
    const fmt = (n) => '\u09F3 ' + n.toLocaleString('en-BD', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const yearsText = (y) => y + (y === 1 ? ' year' : ' years');

    function getPeriod() {
        return document.querySelector('input[name="billing_period"]:checked')?.value || 'yearly';
    }

    function calcDomainTotal(years) {
        if (isOwnDomain) return 0;
        if (freeFirstYear) return domainYearly * Math.max(0, years - 1);
        return domainYearly * years;
    }

    function updatePeriodUI() {
        const period = getPeriod();
        document.querySelectorAll('.billing-period-card').forEach(card => {
            card.classList.toggle('selected', card.dataset.period === period);
        });
        const yearsWrap = document.getElementById('billingYearsWrap');
        const yearsTitle = document.getElementById('billingYearsTitle');
        const yearsHint = document.getElementById('billingYearsHint');
        if (!yearsWrap) return;

        if (period === 'monthly') {
            if (isOwnDomain) {
                yearsWrap.style.display = 'none';
            } else {
                yearsWrap.style.display = '';
                if (yearsTitle) yearsTitle.innerHTML = '<i class="fas fa-calendar-alt me-1"></i> How many years for the domain?';
                if (yearsHint) yearsHint.textContent = 'With monthly hosting, the domain is still purchased on a yearly basis.';
            }
        } else {
            yearsWrap.style.display = '';
            if (yearsTitle) yearsTitle.innerHTML = '<i class="fas fa-calendar-alt me-1"></i> How many years would you like to buy?';
            if (yearsHint) yearsHint.textContent = 'Both domain and hosting prices are calculated for the selected number of years.';
        }
    }

    function updateSummary() {
        const period = getPeriod();
        const years = parseInt(document.querySelector('input[name="billing_years"]:checked')?.value || '1', 10);
        const domainTotal = calcDomainTotal(years);
        const hostingTotal = !hasHosting ? 0 : (period === 'monthly' ? hostingMonthly : hostingYearly * years);
        const grand = domainTotal + hostingTotal;

        updatePeriodUI();

        document.querySelectorAll('.billing-year-card').forEach(card => {
            card.classList.toggle('selected', parseInt(card.dataset.years, 10) === years);
        });
        const domainLabel = document.getElementById('domainPeriodLabel');
        const domainPrice = document.getElementById('domainPriceDisplay');
        if (domainLabel && domainPrice) {
            if (isOwnDomain) {
                domainLabel.textContent = 'Existing domain';
                domainPrice.textContent = '\u09F3 0.00';
                domainPrice.className = 'fw-bold text-success small';
            } else {
                domainLabel.textContent = 'Registration (' + yearsText(years) + ')';
                if (freeFirstYear && domainTotal === 0) {
                    domainPrice.textContent = '\u09F3 0.00 (1st year free)';
                    domainPrice.className = 'fw-bold text-success small';
                } else {
                    domainPrice.textContent = fmt(domainTotal);
                    domainPrice.className = 'fw-bold text-dark small';
                }
            }
        }
        const hostingLabel = document.getElementById('hostingPeriodLabel');
        const hostingPrice = document.getElementById('hostingPriceDisplay');
        if (hostingLabel && hostingPrice) {
            hostingLabel.textContent = period === 'monthly'
                ? 'Hosting (1 month)'
                : 'Hosting (' + yearsText(years) + ')';
            hostingPrice.textContent = fmt(hostingTotal);
        }
        const grandEl = document.getElementById('grandTotalDisplay');
        if (grandEl) grandEl.textContent = fmt(grand);
        const freeAlert = document.getElementById('freeDomainAlert');
        if (freeAlert) freeAlert.classList.toggle('d-none', !(freeFirstYear && !isOwnDomain));
    }
    document.querySelectorAll('input[name="billing_years"]').forEach(r => r.addEventListener('change', updateSummary));
    document.querySelectorAll('input[name="billing_period"]').forEach(r => r.addEventListener('change', updateSummary));
    updateSummary();
})();
</script>
@endpush
