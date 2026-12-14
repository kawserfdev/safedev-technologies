@extends('layouts.front')

@section('meta')
    <title>Payment {{ $type === 'success' ? 'Successful' : ($type === 'pending' ? 'Pending' : 'Failed') }} - {{ $gs->title ?? 'safedev-technologies' }}</title>
    <meta name="robots" content="noindex, nofollow">
@endsection

@push('styles')
<style>
    .lty-page .lty-section { padding: 80px 0 100px; }
    .lty-page .lty-card { border-radius: 30px; overflow: hidden; background: #fff; box-shadow: 0 24px 60px rgba(30, 30, 30, .09); }
    .lty-page .lty-head { position: relative; overflow: hidden; isolation: isolate; padding: 44px 40px 40px; text-align: center; background: var(--base-dark); }
    .lty-page .lty-head::after { content: ""; position: absolute; right: -80px; top: -110px; z-index: -1; width: 300px; height: 300px; border-radius: 50%; border: 48px solid rgba(255, 255, 255, .05); }
    .lty-page .lty-icon { width: 84px; height: 84px; display: grid; place-items: center; margin: 0 auto 20px; border-radius: 20px; font-size: 36px; color: #fff; box-shadow: 0 0 0 8px rgba(255, 255, 255, .08); }
    .lty-page .lty-icon.success { background: #1a8a4c; }
    .lty-page .lty-icon.pending { background: #d48806; }
    .lty-page .lty-icon.error { background: #c0392b; }
    .lty-page .lty-head .subtitle h2 { color: #fff !important; }
    .lty-page .lty-head .subtitle h2::before { color: #fff !important; }
    .lty-page .lty-head h3 { margin: 4px 0 8px; font-size: 34px; line-height: 44px; font-weight: 500; color: #fff !important; }
    .lty-page .lty-message { max-width: 560px; margin: 0 auto; font-size: 16px; color: rgba(255, 255, 255, .8); }
    .lty-page .lty-body { padding: 34px 40px 40px; text-align: center; }
    .lty-page .lty-body > p { color: var(--text-muted); }
    .lty-page .lty-body .prt-btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; cursor: pointer; }

    .lty-page .lty-info { margin-top: 26px; padding: 26px; border-radius: 20px; background: var(--base-grey); text-align: left; }
    .lty-page .lty-info-title { display: flex; align-items: center; gap: 12px; margin: 0 0 20px; }
    .lty-page .lty-info-title i { width: 44px; height: 44px; display: grid; place-items: center; border-radius: 12px; background: var(--base-skin); color: var(--base-dark); font-size: 18px; }
    .lty-page .lty-info-title h4 { margin: 0; font-size: 20px; line-height: 26px; font-weight: 500; color: var(--base-dark); }
    .lty-page .lic-row + .lic-row { margin-top: 16px; }
    .lty-page .lic-row label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--base-dark); }
    .lty-page .lic-copy-wrap { display: flex; align-items: stretch; gap: 8px; }
    .lty-page .lic-val { flex: 1; min-width: 0; padding: 12px 16px; border: 1px solid #e3e8f0; border-radius: 12px; background: #fff; color: var(--base-dark); font-family: monospace; font-size: 13px; word-break: break-all; }
    .lty-page .btn-copy { flex: none; display: inline-flex; align-items: center; gap: 8px; padding: 0 20px; border: 0; border-radius: 12px; background: var(--base-skin); color: var(--base-dark); font-size: 14px; font-weight: 600; cursor: pointer; transition: background .25s; }
    .lty-page .btn-copy:hover { background: var(--base-dark); color: #fff; }
    .lty-page .btn-copy.copied { background: #1a8a4c; color: #fff; }
    .lty-page .push-fail-note { display: flex; gap: 8px; align-items: flex-start; margin-top: 20px; padding: 12px 14px; border-radius: 12px; background: #fff4e0; color: #b26a00; font-size: 13px; }
    .lty-page .env-code { margin-top: 12px; padding: 16px 18px; border-radius: 12px; background: var(--base-dark); }
    .lty-page .env-code pre { margin: 0; color: #a6e3a1; font-size: 12px; line-height: 1.7; font-family: monospace; white-space: pre-wrap; word-break: break-all; }

    .lty-page .lty-help { margin-top: 30px; }
    .lty-page .lty-help .about-featured-icon-box-inner .prt-icon-box { color: var(--primary-ink, #946600); font-size: 26px; line-height: 26px; }
    .lty-page .lty-help .about-featured-title h4 { font-size: 17px; line-height: 22px; margin-bottom: 4px; }
    .lty-page .lty-help .about-featured-title p { margin: 0; font-size: 14px; line-height: 22px; }
    .lty-page .lty-footer { margin: 20px 0 0; text-align: center; font-size: 13px; color: var(--text-muted); }
    @media (max-width: 767px) {
        .lty-page .lty-section { padding: 50px 0 60px; }
        .lty-page .lty-card { border-radius: 22px; }
        .lty-page .lty-head { padding: 34px 20px 30px; }
        .lty-page .lty-head h3 { font-size: 26px; line-height: 34px; }
        .lty-page .lty-body { padding: 26px 18px 30px; }
        .lty-page .lty-info { padding: 20px 16px; }
        .lty-page .lic-copy-wrap { flex-direction: column; }
        .lty-page .btn-copy { justify-content: center; height: 44px; }
    }
</style>
@endpush

@section('contents')
<div class="lty-page">
@include('frontend.partials.page-banner', [
    'title' => $type === 'success' ? 'Payment [successful]' : ($type === 'pending' ? 'Payment [pending]' : 'Something [went wrong]'),
    'subtitle' => $type === 'success'
        ? 'Thank you for your purchase. Your license is ready.'
        : ($type === 'pending' ? 'We are verifying your payment.' : 'We could not complete your payment.'),
    'crumbs' => ['License' => route('public.license.show')],
    'crumb' => $type === 'success' ? 'Success' : ($type === 'pending' ? 'Pending' : 'Error'),
])

<section class="prt-row lty-section bg-base-grey clearfix">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-9">
                <div class="lty-card wow fadeInUp">

                    @if($type === 'success')
                        <div class="lty-head">
                            <div class="lty-icon success"><i class="fas fa-circle-check"></i></div>
                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>License purchase</h2></div></div>
                            </div>
                            <h3>Payment successful!</h3>
                            <p class="lty-message">{{ $message }}</p>
                        </div>
                        <div class="lty-body">
                            @if(!empty($licenseData))
                                @if($licenseData['push_success'] ?? false)
                                    <p>Your license key has been generated and <strong>automatically applied to your site</strong>. Please reload your site now.</p>
                                @else
                                    <p>Your license key has been generated. Please save the keys below.</p>
                                @endif

                                <div class="lty-info">
                                    <div class="lty-info-title"><i class="fas fa-key"></i><h4>Your license details</h4></div>

                                    <div class="lic-row">
                                        <label>Domain</label>
                                        <div class="lic-copy-wrap">
                                            <div class="lic-val">{{ $licenseData['domain'] }}</div>
                                        </div>
                                    </div>

                                    <div class="lic-row">
                                        <label>LICENSE_KEY</label>
                                        <div class="lic-copy-wrap">
                                            <div class="lic-val" id="lic-key">{{ $licenseData['license_key'] }}</div>
                                            <button type="button" class="btn-copy" onclick="copyText('lic-key', this)"><i class="fas fa-copy"></i> Copy</button>
                                        </div>
                                    </div>

                                    <div class="lic-row">
                                        <label>LICENSE_SIGNATURE</label>
                                        <div class="lic-copy-wrap">
                                            <div class="lic-val" id="lic-sig">{{ $licenseData['signature_key'] }}</div>
                                            <button type="button" class="btn-copy" onclick="copyText('lic-sig', this)"><i class="fas fa-copy"></i> Copy</button>
                                        </div>
                                    </div>

                                    @if(!($licenseData['push_success'] ?? false))
                                        <div class="push-fail-note">
                                            <i class="fas fa-triangle-exclamation mt-1"></i>
                                            <span>The keys could not be applied automatically. Add the following two lines to your site's <code>.env</code> file:</span>
                                        </div>
                                        <div class="env-code">
                                            <pre>LICENSE_KEY={{ $licenseData['license_key'] }}
LICENSE_SIGNATURE={{ $licenseData['signature_key'] }}</pre>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <p>Your license key has been generated and applied to your site.</p>
                            @endif

                            <a href="/" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor mt-30"><i class="fas fa-home"></i> Go to homepage</a>
                        </div>

                    @elseif($type === 'pending')
                        <div class="lty-head">
                            <div class="lty-icon pending"><i class="fas fa-clock"></i></div>
                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Verifying payment</h2></div></div>
                            </div>
                            <h3>Payment pending</h3>
                            <p class="lty-message">{{ $message }}</p>
                        </div>
                        <div class="lty-body">
                            <p>Your license will be activated automatically once your payment is verified. This usually takes just a few minutes.</p>
                            <a href="/" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor mt-10"><i class="fas fa-home"></i> Go to homepage</a>
                        </div>

                    @else
                        <div class="lty-head">
                            <div class="lty-icon error"><i class="fas fa-circle-xmark"></i></div>
                            <div class="section-title-block">
                                <div class="subtitle-wrapper"><div class="subtitle"><h2>Payment not completed</h2></div></div>
                            </div>
                            <h3>Something went wrong</h3>
                            <p class="lty-message">{{ $message }}</p>
                        </div>
                        <div class="lty-body">
                            <p>Please try again or contact our support team.</p>
                            <a href="{{ route('public.license.show') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor mt-10"><i class="fas fa-arrow-left"></i> Go back</a>
                        </div>
                    @endif

                </div>

                <div class="row lty-help wow fadeInUp">
                    <div class="col-md-4 mb-20">
                        <div class="about-featured-icon-box-inner d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content"><div class="about-featured-title"><h4>Keep your keys safe</h4><p>Store your license and signature keys securely.</p></div></div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-20">
                        <div class="about-featured-icon-box-inner d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content"><div class="about-featured-title"><h4>One domain, one license</h4><p>Each license is bound to a single domain.</p></div></div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-20">
                        <div class="about-featured-icon-box-inner d-flex">
                            <div class="prt-icon-box pr-15"><i class="flaticon-check-box"></i></div>
                            <div class="about-featured-content"><div class="about-featured-title"><h4>Need assistance?</h4><p>Our support team is happy to help.</p></div></div>
                        </div>
                    </div>
                </div>

                <p class="lty-footer">System protection by <strong>{{ $gs->title ?? 'safedev-technologies' }}</strong> &copy; {{ date('Y') }}</p>
            </div>
        </div>
    </div>
</section>
</div>
@endsection

@push('scripts')
<script>
function copyText(elId, btn) {
    var text = document.getElementById(elId).innerText.trim();
    navigator.clipboard.writeText(text).then(function() {
        var orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        btn.classList.add('copied');
        setTimeout(function() { btn.innerHTML = orig; btn.classList.remove('copied'); }, 2000);
    });
}
</script>
@endpush
