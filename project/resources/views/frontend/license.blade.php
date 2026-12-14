@extends('layouts.front')

@section('meta')
    <title>License Required - {{ $gs->title ?? 'safedev-technologies' }}</title>
    <meta name="robots" content="noindex, nofollow">
@endsection

@push('styles')
<style>
    .lcp-page .lcp-section { padding: 80px 0 100px; }
    .lcp-page .lcp-alert { display: flex; gap: 10px; align-items: flex-start; padding: 14px 18px; margin-bottom: 12px; border-radius: 15px; font-weight: 500; }
    .lcp-page .lcp-alert.error { background: #fde8e8; color: #c0392b; }
    .lcp-page .lcp-alert.success { background: #e6f7ee; color: #1a8a4c; }

    .lcp-page .lcp-intro .section-title-block .section-title h3.title { font-size: 40px; line-height: 52px; }
    .lcp-page .lcp-intro > p { color: var(--text-muted); margin-bottom: 26px; }
    .lcp-page .featured-icon-box { margin: 0 0 18px; padding: 22px 24px; transition: transform .4s ease, box-shadow .4s ease; }
    .lcp-page .featured-icon-box:hover { transform: translateY(-4px); box-shadow: 0 18px 40px rgba(30, 30, 30, .12); }
    .lcp-page .featured-icon-box .featured-icon { min-width: 56px; height: 56px; line-height: 56px; }
    .lcp-page .featured-icon-box .featured-icon i { font-size: 24px; line-height: 56px; color: var(--base-dark); display: inline-block; transition: .8s all; }
    .lcp-page .featured-icon-box:hover .featured-icon { background: var(--base-dark); }
    .lcp-page .featured-icon-box:hover .featured-icon i { color: var(--base-skin); transform: rotateY(360deg); }
    .lcp-page .featured-icon-box .featured-title h2 { -webkit-line-clamp: 2; font-size: 18px; line-height: 24px; margin-bottom: 4px; }
    .lcp-page .featured-icon-box .featured-dec p { margin: 0; font-size: 14px; line-height: 22px; }

    .lcp-page .lcp-card { padding: 40px; border-radius: 30px; background: #fff; box-shadow: 0 24px 60px rgba(30, 30, 30, .09); }
    .lcp-page .lcp-price { position: relative; overflow: hidden; isolation: isolate; padding: 30px; margin-bottom: 30px; border-radius: 20px; background: var(--base-dark); color: #fff; }
    .lcp-page .lcp-price::after { content: ""; position: absolute; right: -60px; top: -80px; z-index: -1; width: 200px; height: 200px; border-radius: 50%; border: 34px solid rgba(255, 255, 255, .05); }
    .lcp-page .lcp-price span { display: block; font-size: 13px; letter-spacing: .5px; text-transform: uppercase; color: rgba(255, 255, 255, .65); }
    .lcp-page .lcp-price strong { display: block; margin: 6px 0 8px; font-size: 50px; line-height: 1; font-weight: 700; font-family: var(--base-headingfont); color: #fff; }
    .lcp-page .lcp-price p { margin: 0; font-size: 15px; color: rgba(255, 255, 255, .8); }
    .lcp-page .lcp-price p i { color: var(--base-skin); margin-right: 6px; }

    .lcp-page .lcp-field { margin-bottom: 22px; }
    .lcp-page .lcp-field > label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; color: var(--base-dark); }
    .lcp-page .lcp-field > label i { color: var(--primary-ink, #946600); margin-right: 4px; }
    .lcp-page .lcp-field input { width: 100%; height: 52px; margin: 0; padding: 0 18px; border: 1px solid #e3e8f0; border-radius: 12px; background: #fff; color: var(--base-dark); font-size: 15px; outline: none; transition: border-color .2s, box-shadow .2s; }
    .lcp-page .lcp-field input:focus { border-color: var(--base-skin); box-shadow: 0 0 0 4px var(--accent-shadow-xs, rgba(254, 196, 24, .18)); }
    .lcp-page .lcp-field small { display: block; margin-top: 8px; font-size: 13px; color: var(--text-muted); }
    .lcp-page .lcp-domain { display: flex; align-items: center; gap: 12px; padding: 14px 18px; border-radius: 12px; background: var(--base-grey); border: 1px solid #e3e8f0; color: var(--base-dark); font-weight: 600; word-break: break-all; }
    .lcp-page .lcp-domain i { color: var(--primary-ink, #946600); font-size: 18px; }
    .lcp-page .lcp-card .prt-btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; cursor: pointer; }
    .lcp-page .lcp-card .prt-btn:disabled { opacity: .75; cursor: wait; }
    .lcp-page .lcp-secure { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px 18px; margin-top: 18px; font-size: 13px; color: var(--text-muted); }
    .lcp-page .lcp-secure i { color: var(--primary-ink, #946600); margin-right: 4px; }

    .lcp-page .lcp-state { text-align: center; }
    .lcp-page .lcp-state-icon { width: 84px; height: 84px; display: grid; place-items: center; margin: 0 auto 24px; border-radius: 20px; font-size: 36px; color: var(--base-dark); background: var(--base-skin); box-shadow: 0 0 0 8px var(--accent-shadow-xs, rgba(254, 196, 24, .18)); }
    .lcp-page .lcp-state-icon.success { background: #1a8a4c; color: #fff; box-shadow: 0 0 0 8px #e6f7ee; }
    .lcp-page .lcp-state-icon.warning { background: #d48806; color: #fff; box-shadow: 0 0 0 8px #fff4e0; }
    .lcp-page .lcp-state-icon.danger { background: #c0392b; color: #fff; box-shadow: 0 0 0 8px #fde8e8; }
    .lcp-page .lcp-state h3 { margin: 0 0 12px; font-size: 30px; line-height: 40px; font-weight: 500; color: var(--base-dark); }
    .lcp-page .lcp-state p { color: var(--text-muted); }
    .lcp-page .lcp-state .lcp-domain { justify-content: center; margin: 18px 0; }
    .lcp-page .lcp-lifetime { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 30px; background: var(--base-skin); color: var(--base-dark); font-size: 13px; font-weight: 600; }
    .lcp-page .lcp-key { padding: 14px 18px; border-radius: 12px; background: var(--base-dark); color: #a6e3a1; font-family: monospace; font-size: 14px; word-break: break-all; }

    .lcp-page .lcp-note { margin: 34px 0 0; text-align: center; font-size: 13px; color: var(--text-muted); }
    @media (max-width: 991px) { .lcp-page .lcp-intro { margin-bottom: 30px; } }
    @media (max-width: 767px) {
        .lcp-page .lcp-section { padding: 50px 0 60px; }
        .lcp-page .lcp-card { padding: 26px 18px; border-radius: 22px; }
        .lcp-page .lcp-price { padding: 24px 20px; }
        .lcp-page .lcp-price strong { font-size: 40px; }
        .lcp-page .lcp-intro .section-title-block .section-title h3.title { font-size: 26px !important; line-height: 34px !important; }
        .lcp-page .lcp-state h3 { font-size: 24px; line-height: 32px; }
    }
</style>
@endpush

@section('contents')
<div class="lcp-page">
@include('frontend.partials.page-banner', [
    'title' => $domain ? 'License [required]' : 'License [error]',
    'subtitle' => $domain
        ? 'A valid license key is required to run this software on your domain.'
        : 'This software is not authorised for this domain.',
    'crumb' => 'License',
])

<section class="prt-row lcp-section bg-base-grey clearfix">
    <div class="container">
        @if(session('error') || session('success') || $errors->any())
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    @if(session('error'))
                        <div class="lcp-alert error"><i class="fas fa-circle-exclamation mt-1"></i> <span>{{ session('error') }}</span></div>
                    @endif
                    @if(session('success'))
                        <div class="lcp-alert success"><i class="fas fa-circle-check mt-1"></i> <span>{{ session('success') }}</span></div>
                    @endif
                    @if($errors->any())
                        <div class="lcp-alert error"><i class="fas fa-circle-exclamation mt-1"></i> <span>{{ $errors->first() }}</span></div>
                    @endif
                </div>
            </div>
        @endif

        <div class="row justify-content-center align-items-center">

            {{-- Case 1: domain provided, no license yet -> purchase form --}}
            @if($domain && !$existingLicense)
                <div class="col-lg-6 pr-40 res-991-pr-15">
                    <div class="lcp-intro wow fadeInUp">
                        <div class="section-title-block">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Lifetime license</h2></div></div>
                            <div class="section-title"><h3 class="title">Activate your software <span>in minutes</span></h3></div>
                        </div>
                        <p>Activate this software on your domain with a single, one-time payment. Everything is set up for you automatically.</p>

                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="fas fa-key"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Automatic key setup</h2></div>
                                <div class="featured-dec"><p>License key and signature key are configured for you.</p></div>
                            </div>
                        </div>
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="fas fa-bolt"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Instant activation</h2></div>
                                <div class="featured-dec"><p>Your license is activated right after payment.</p></div>
                            </div>
                        </div>
                        <div class="featured-icon-box d-flex">
                            <div class="featured-icon"><i class="fas fa-infinity"></i></div>
                            <div class="featured-content">
                                <div class="featured-title"><h2>Valid for a lifetime</h2></div>
                                <div class="featured-dec"><p>One-time payment, secure checkout and friendly support.</p></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="lcp-card wow fadeInUp">
                        <div class="lcp-price">
                            <span>One-time payment</span>
                            <strong>৳{{ number_format($price, 0) }}</strong>
                            <p><i class="fas fa-check-circle"></i>Lifetime license &bull; keys set automatically</p>
                        </div>

                        <form action="{{ route('public.license.checkout') }}" method="POST" id="buyForm">
                            @csrf
                            <input type="hidden" name="domain" value="{{ $domain }}">

                            <div class="lcp-field">
                                <label><i class="fas fa-globe"></i> Your domain</label>
                                <div class="lcp-domain"><i class="fas fa-globe"></i> {{ $domain }}</div>
                            </div>

                            <div class="lcp-field">
                                <label for="lic-name"><i class="fas fa-user"></i> Your name</label>
                                <input type="text" id="lic-name" name="name" placeholder="e.g. John Smith" value="{{ old('name') }}" required>
                            </div>

                            <div class="lcp-field">
                                <label for="lic-email"><i class="fas fa-envelope"></i> Email address</label>
                                <input type="email" id="lic-email" name="email" placeholder="your@email.com" value="{{ old('email') }}" required>
                                <small>Your payment confirmation will be sent to this email.</small>
                            </div>

                            <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor w-100" id="payBtn">
                                <i class="fas fa-credit-card"></i>
                                Pay ৳{{ number_format($price, 0) }} &amp; get your license
                            </button>

                            <div class="lcp-secure">
                                <span><i class="fas fa-shield-halved"></i> Secure payment via UddoktaPay</span>
                                <span><i class="fas fa-bolt"></i> License activates instantly after payment</span>
                            </div>
                        </form>
                    </div>
                </div>

            {{-- Case 2: domain provided and a license exists -> show info --}}
            @elseif($domain && $existingLicense)
                <div class="col-xl-7 col-lg-8">
                    <div class="lcp-card lcp-state wow fadeInUp">
                        @if($existingLicense->status == 1 && ($existingLicense->expiry_date === null || \Carbon\Carbon::parse($existingLicense->expiry_date)->isFuture()))
                            <div class="lcp-state-icon success"><i class="fas fa-circle-check"></i></div>
                            <h3>This domain has an active license</h3>
                            <div class="lcp-domain"><i class="fas fa-globe"></i> {{ $domain }}</div>
                            <p class="mb-3">
                                Expires:
                                @if($existingLicense->expiry_date)
                                    <strong>{{ \Carbon\Carbon::parse($existingLicense->expiry_date)->format('d M, Y') }}</strong>
                                @else
                                    <span class="lcp-lifetime">Lifetime <i class="fas fa-infinity"></i></span>
                                @endif
                            </p>
                            <div class="lcp-key">{{ $existingLicense->license_key }}</div>
                            <p class="lcp-note mt-4">If you run into any problems, please contact the administrator.</p>
                        @else
                            <div class="lcp-state-icon warning"><i class="fas fa-triangle-exclamation"></i></div>
                            <h3>License expired or inactive</h3>
                            <div class="lcp-domain"><i class="fas fa-globe"></i> {{ $domain }}</div>
                            <p class="mb-4">Your license has expired or been deactivated. Please contact the administrator to renew it.</p>
                            <a href="{{ url('/contact') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                <i class="fas fa-headset"></i> Contact the administrator
                            </a>
                        @endif
                    </div>
                </div>

            {{-- Case 3: no domain -> generic error --}}
            @else
                <div class="col-xl-7 col-lg-8">
                    <div class="lcp-card lcp-state wow fadeInUp">
                        <div class="lcp-state-icon danger"><i class="fas fa-lock"></i></div>
                        <h3>Unauthorised domain</h3>
                        <p class="mb-4">This software is not authorised for your domain. Please contact us for more details.</p>
                        <a href="{{ url('/contact') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">
                            <i class="fas fa-headset"></i> Contact support
                        </a>
                    </div>
                </div>
            @endif

        </div>

        <p class="lcp-note">System protection by <strong>{{ $gs->title ?? 'safedev-technologies' }}</strong> &copy; {{ date('Y') }}</p>
    </div>
</section>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('buyForm') && document.getElementById('buyForm').addEventListener('submit', function() {
    var btn = document.getElementById('payBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Redirecting...';
});
</script>
@endpush
