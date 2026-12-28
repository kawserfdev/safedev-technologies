@extends('layouts.front')

@section('meta')
    <title>Checkout - {{ $product->name }} - {{ $gs->title }}</title>
    <meta name="robots" content="noindex, nofollow">
@endsection

@push('styles')
<style>
.co-page .co-card { background: var(--base-white); border-radius: 20px; padding: 40px; box-shadow: 0 3px 15px 0 rgba(43, 52, 59, .10); }
.co-page .co-card .section-title-block { margin-bottom: 28px; }
.co-page .co-alert { display: flex; gap: 12px; align-items: flex-start; border-radius: 12px; padding: 14px 18px; margin-bottom: 22px; background: #fdecec; color: #a12a2a; font-size: 15px; }
.co-page .co-alert i { margin-top: 3px; }
.co-page .co-account { margin: 0 0 28px; box-shadow: none; background: var(--base-grey); padding: 22px 24px; }
.co-page .co-account .featured-icon i { color: var(--base-white); font-size: 26px; line-height: 60px; }
.co-page .co-account .featured-title h2 { margin-bottom: 4px; }
.co-page .co-account .co-account-label { font-size: 13px; text-transform: uppercase; letter-spacing: .06em; color: var(--base-skin); font-weight: 600; margin-bottom: 4px; }
.co-page .co-account p { margin: 0; color: #5b6880; font-size: 15px; line-height: 1.6; word-break: break-word; }

.co-page .co-field { margin-bottom: 24px; }
.co-page .co-field label { display: block; font-weight: 500; color: var(--base-dark); margin-bottom: 8px; }
.co-page .co-field label span { color: #d63031; }
.co-page .co-input { position: relative; }
.co-page .co-input i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #8a96ab; pointer-events: none; }
.co-page .co-input input { width: 100%; height: 52px; padding: 0 18px 0 46px; border: 1px solid #e3e8f0; border-radius: 12px; background: var(--base-white); color: var(--base-dark); font-size: 15px; outline: none; transition: border-color .2s, box-shadow .2s; }
.co-page .co-input input:focus { border-color: var(--base-skin); box-shadow: 0 0 0 4px color-mix(in srgb, var(--base-skin) 15%, transparent); }
.co-page .co-input input.is-invalid { border-color: #d63031; }
.co-page .co-field .invalid-feedback { color: #d63031; font-size: 14px; margin-top: 8px; }
.co-page .co-field small { display: block; margin-top: 8px; color: #5b6880; font-size: 14px; line-height: 1.6; }

.co-page .co-note { background: color-mix(in srgb, var(--base-skin) 7%, #fff); border: 1px solid color-mix(in srgb, var(--base-skin) 20%, #fff); border-radius: 15px; padding: 18px 20px; margin-bottom: 28px; }
.co-page .co-note .about-featured-icon-box-inner { align-items: flex-start; }
.co-page .co-note .prt-icon-box i { color: var(--base-skin); font-size: 22px; line-height: 26px; }
.co-page .co-note p { margin: 0; color: var(--base-dark); font-size: 15px; line-height: 1.65; }

.co-page .co-submit { width: 100%; border-radius: 30px; }
.co-page .co-submit i { margin-right: 8px; }
.co-page .co-back { text-align: center; }
.co-page .co-back .prt-bottom-buttonbox a { margin-top: 20px; }

.co-page .co-summary { position: sticky; top: 110px; }
.co-page .co-summary-card { background: var(--base-dark); border-radius: 20px; padding: 30px; color: rgba(255, 255, 255, .8); }
.co-page .co-summary-card h3 { color: var(--base-white); font-size: 22px; margin-bottom: 20px; }
.co-page .co-product { display: flex; gap: 16px; align-items: center; padding-bottom: 20px; border-bottom: 1px solid rgba(255, 255, 255, .12); }
.co-page .co-product img { width: 84px; height: 84px; object-fit: cover; object-position: top; border-radius: 12px; flex-shrink: 0; background: var(--base-white); }
.co-page .co-product h4 { color: var(--base-white); font-size: 17px; line-height: 1.4; font-weight: 500; margin: 0 0 4px; }
.co-page .co-product span { font-size: 14px; }
.co-page .co-lines { list-style: none; margin: 0; padding: 18px 0 0 !important; }
.co-page .co-lines li { display: flex; justify-content: space-between; gap: 12px; padding: 8px 0; font-size: 15px; }
.co-page .co-lines li.co-total { margin-top: 10px; padding-top: 16px; border-top: 1px solid rgba(255, 255, 255, .12); color: var(--base-white); font-weight: 600; font-size: 17px; }
.co-page .co-lines li.co-total strong { color: var(--base-skin); font-size: 26px; font-family: var(--base-headingfont); }
.co-page .co-trust { margin-top: 24px; }
.co-page .co-trust .featured-icon-box { margin: 0 0 16px; padding: 18px 20px; }
.co-page .co-trust .featured-icon { height: 48px; min-width: 48px; line-height: 48px; }
.co-page .co-trust .featured-icon i { color: var(--base-white); font-size: 22px; line-height: 48px; }
.co-page .co-trust .featured-title h2 { font-size: 17px; margin-bottom: 2px; }
.co-page .co-trust .featured-dec p { margin: 0; font-size: 14px; line-height: 1.55; }

.co-page .co-plans { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px; }
.co-page .co-plan { margin: 0; cursor: pointer; }
.co-page .co-plan input { position: absolute; opacity: 0; pointer-events: none; }
.co-page .co-plan-box { display: flex; flex-direction: column; gap: 4px; height: 100%; padding: 16px; border: 2px solid #e3e8f0; border-radius: 14px; background: var(--base-white); transition: border-color .2s, box-shadow .2s, background .2s; }
.co-page .co-plan:hover .co-plan-box { border-color: color-mix(in srgb, var(--base-skin) 45%, #e3e8f0); }
.co-page .co-plan input:checked + .co-plan-box { border-color: var(--base-skin); background: color-mix(in srgb, var(--base-skin) 6%, #fff); box-shadow: 0 0 0 4px color-mix(in srgb, var(--base-skin) 12%, transparent); }
.co-page .co-field label.co-plan span.co-plan-name { font-weight: 600; color: var(--base-dark); font-size: 15px; }
.co-page .co-field label.co-plan span.co-plan-price { font-family: var(--base-headingfont); font-weight: 700; font-size: 22px; color: var(--base-skin); line-height: 1.2; }
.co-page .co-field label.co-plan span.co-plan-term { font-size: 13px; color: #5b6880; font-weight: 400; }

@media (max-width: 991px) {
    .co-page .co-summary { position: static; margin-top: 30px; }
}
@media (max-width: 767px) {
    .co-page .co-card { padding: 26px 18px; }
    .co-page .co-account { padding: 18px; }
    .co-page .co-summary-card { padding: 24px 20px; }
}
</style>
@endpush

@section('contents')
    @include('frontend.partials.page-banner', [
        'title' => 'Secure [checkout]',
        'subtitle' => 'Complete your purchase of ' . $product->name . '.',
        'crumbs' => ['Products' => route('frontend.products'), $product->name => route('frontend.product.details', $product->slug)],
        'crumb' => 'Checkout',
    ])

    <div class="co-page">
        <section class="prt-row bg-base-grey clearfix">
            <div class="container">
                <div class="row wow fadeInUp">
                    <div class="col-lg-7">
                        <div class="co-card">
                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Buy digital product</h2></div></div>
                                <div class="section-title"><h3 class="title">Complete your <span>order</span></h3></div>
                            </div>

                            @if(session('error'))
                                <div class="co-alert"><i class="fas fa-exclamation-circle"></i><div>{{ session('error') }}</div></div>
                            @endif

                            <div class="featured-icon-box d-flex co-account">
                                <div class="featured-icon"><i class="flaticon-personal-information"></i></div>
                                <div class="featured-content">
                                    <div class="co-account-label">Signed in as</div>
                                    <div class="featured-title"><h2>{{ $user->name }}</h2></div>
                                    <p>{{ $user->email }}</p>
                                    @if($user->phone)
                                        <p>{{ $user->phone }}</p>
                                    @endif
                                </div>
                            </div>

                            @php
                                $plans = $product->purchasePlans();
                                $selectedPlan = old('plan', request('plan', isset($plans['monthly']) ? 'monthly' : array_key_first($plans)));
                                if (!isset($plans[$selectedPlan])) { $selectedPlan = array_key_first($plans); }
                                $selectedPrice = $plans[$selectedPlan]['price'] ?? $product->price;
                                $setupFee = $product->subscriptionSetupFee();
                                $selectedTotal = $selectedPrice + ($selectedPlan === 'lifetime' ? 0 : $setupFee);
                            @endphp
                            <form method="POST" action="{{ route('digital-product.checkout.submit', $product) }}" class="co-form" id="coForm">
                                @csrf
                                @if(count($plans) > 1)
                                    <div class="co-field">
                                        <label>Choose your plan <span>*</span></label>
                                        <div class="co-plans">
                                            @foreach($plans as $key => $plan)
                                                <label class="co-plan">
                                                    <input type="radio" name="plan" value="{{ $key }}" data-price="{{ $plan['price'] }}" data-label="{{ $plan['label'] }}" data-short="{{ $plan['short'] }}" {{ $selectedPlan === $key ? 'checked' : '' }}>
                                                    <span class="co-plan-box">
                                                        <span class="co-plan-name">{{ $plan['label'] }}</span>
                                                        <span class="co-plan-price">৳ {{ number_format($plan['price'], 0) }}</span>
                                                        <span class="co-plan-term">{{ $key === 'lifetime' ? 'One-time payment' : 'Billed every ' . $plan['short'] }}</span>
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('plan')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        @if($product->hasSubscription())
                                            <small>Subscription plans include updates and support. If a payment is missed your site keeps working and you'll be reminded to pay from your dashboard.
                                                @if($setupFee > 0)
                                                    A setup fee of <strong>৳ {{ number_format($setupFee, 0) }}</strong> is added to the first payment and to the renewal once every year.
                                                @endif
                                            </small>
                                        @endif
                                    </div>
                                @else
                                    <input type="hidden" name="plan" value="{{ $selectedPlan }}">
                                @endif
                                @if($product->needsDomainAtCheckout())
                                    <div class="co-field">
                                        <label for="install_domain">Which domain will you install it on? <span>*</span></label>
                                        <div class="co-input">
                                            <i class="fas fa-globe"></i>
                                            <input type="text"
                                                   id="install_domain"
                                                   name="install_domain"
                                                   value="{{ old('install_domain') }}"
                                                   class="@error('install_domain') is-invalid @enderror"
                                                   placeholder="example.com"
                                                   maxlength="255"
                                                   required
                                                   autofocus>
                                        </div>
                                        @error('install_domain')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        <small>Once payment is successful, a license for this domain will be generated automatically.</small>
                                    </div>
                                @endif

                                <div class="co-note about-featured-icon-box">
                                    <div class="about-featured-icon-box-inner d-flex">
                                        <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                                        <p>
                                            @if($product->hasSubscription())
                                                <span data-co-note="sub" @if($selectedPlan === 'lifetime') hidden @endif>
                                                    We host your site — after payment, point your domain to our nameservers and log in at <strong>yourdomain/admin</strong>. Your domain doesn't need to be active yet.
                                                </span>
                                                <span data-co-note="lifetime" @if($selectedPlan !== 'lifetime') hidden @endif>
                                                    After successful payment you will receive your license and a secure download page.
                                                </span>
                                            @elseif($product->needsDomainAtCheckout())
                                                After successful payment you will receive your license and a secure download page.
                                            @elseif($product->deliversViaDriveFolder())
                                                After successful payment, access to the Google Drive folder will be granted to your Gmail account.
                                            @else
                                                After successful payment you will receive a secure download page.
                                            @endif
                                            @if($product->hasDirectDownload() && !$product->deliversViaDriveFolder())
                                                <span @if($product->hasSubscription()) data-co-note="lifetime" @if($selectedPlan !== 'lifetime') hidden @endif @endif>
                                                    You can download the file up to <strong>{{ $product->download_limit ?: 3 }} times</strong>.
                                                </span>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor co-submit">
                                    <i class="fas fa-lock"></i> Pay ৳ <span data-co-total>{{ number_format($selectedTotal, 0) }}</span>
                                </button>
                                <div class="co-back">
                                    <div class="prt-bottom-buttonbox"><a href="{{ route('frontend.product.details', $product->slug) }}">Back to product</a></div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-5 pl-30 res-1199-pl-15">
                        <aside class="co-summary">
                            <div class="co-summary-card">
                                <h3>Order summary</h3>
                                <div class="co-product">
                                    @if($product->photo)
                                        <img src="{{ asset_image('assets/images/products/'.$product->photo) }}" alt="{{ $product->name }}">
                                    @endif
                                    <div>
                                        <h4>{{ $product->name }}</h4>
                                        <span>Digital product</span>
                                    </div>
                                </div>
                                <ul class="co-lines">
                                    <li><span>Plan</span><span data-co-plan>{{ $plans[$selectedPlan]['label'] ?? 'Lifetime' }}</span></li>
                                    <li><span>Price</span><span>৳ <span data-co-price>{{ number_format($selectedPrice, 0) }}</span></span></li>
                                    @if($setupFee > 0)
                                        <li data-co-setup @if($selectedPlan === 'lifetime') hidden @endif><span>Setup fee <small>(yearly)</small></span><span>৳ {{ number_format($setupFee, 0) }}</span></li>
                                    @endif
                                    <li><span>Installation &amp; support</span><span>Included</span></li>
                                    <li class="co-total"><span>Total</span><strong>৳ <span data-co-total>{{ number_format($selectedTotal, 0) }}</span></strong></li>
                                </ul>
                            </div>

                            <div class="co-trust">
                                <div class="featured-icon-box d-flex">
                                    <div class="featured-icon"><i class="fas fa-shield-alt"></i></div>
                                    <div class="featured-content">
                                        <div class="featured-title"><h2>Secure payment</h2></div>
                                        <div class="featured-dec"><p>Processed through an encrypted payment gateway.</p></div>
                                    </div>
                                </div>
                                <div class="featured-icon-box d-flex">
                                    <div class="featured-icon"><i class="flaticon-dowload"></i></div>
                                    <div class="featured-content">
                                        <div class="featured-title"><h2>Instant delivery</h2></div>
                                        <div class="featured-dec"><p>Access is unlocked as soon as payment is confirmed.</p></div>
                                    </div>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
    var coSetupFee = {{ (float) $setupFee }};
    var coMoney = function (v) { return Math.round(v).toLocaleString('en-US'); };
    document.querySelectorAll('#coForm input[name="plan"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var isSub = radio.value !== 'lifetime';
            var price = parseFloat(radio.dataset.price || 0);
            document.querySelectorAll('[data-co-price]').forEach(function (el) { el.textContent = coMoney(price); });
            document.querySelectorAll('[data-co-total]').forEach(function (el) { el.textContent = coMoney(price + (isSub ? coSetupFee : 0)); });
            document.querySelectorAll('[data-co-setup]').forEach(function (el) { el.hidden = !isSub; });
            document.querySelectorAll('[data-co-plan]').forEach(function (el) { el.textContent = radio.dataset.label; });
            document.querySelectorAll('[data-co-note="sub"]').forEach(function (el) { el.hidden = !isSub; });
            document.querySelectorAll('[data-co-note="lifetime"]').forEach(function (el) { el.hidden = isSub; });
        });
    });
    </script>
@endsection
