@extends('layouts.dashboard')
@section('title', 'License Generation')
@section('no-flash', '1')

@push('styles')
<style>
    .ty-page { max-width: 620px; margin: 24px auto; }
    .ty-page .ty-card { padding: 44px 36px; text-align: center; }
    .ty-page .ty-icon { width: 88px; height: 88px; margin: 0 auto 22px; border-radius: 50%; display: grid; place-items: center; font-size: 36px; }
    .ty-page .ty-icon.success { background: var(--db-success-50); color: var(--db-success); }
    .ty-page .ty-icon.pending { background: var(--db-warning-50); color: var(--db-warning); }
    .ty-page .ty-icon.error { background: var(--db-danger-50); color: var(--db-danger); }
    .ty-page h2 { font-size: 24px; margin-bottom: 8px; }
    .ty-page .ty-lead { color: var(--db-muted); margin: 0 auto 6px; max-width: 460px; }
    .ty-page .ty-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 26px; }
    .ty-page .ty-key { margin-top: 22px; text-align: left; }
    .ty-page .ty-key .db-copy button { flex-shrink: 0; }
    .ty-page .ty-steps { margin-top: 26px; padding: 18px 20px; border-radius: 12px; background: #f7f9fc; text-align: left; }
    .ty-page .ty-steps h4 { font-size: 14px; margin-bottom: 12px; }
    .ty-page .ty-step { display: flex; gap: 12px; align-items: flex-start; margin-bottom: 10px; font-size: 14px; color: var(--db-muted); }
    .ty-page .ty-step:last-child { margin-bottom: 0; }
    .ty-page .ty-step span { flex-shrink: 0; width: 26px; height: 26px; border-radius: 50%; display: grid; place-items: center; background: var(--db-brand); color: #fff; font-size: 12px; font-weight: 700; }
    @media (max-width: 575.98px) {
        .ty-page { margin: 0 auto; }
        .ty-page .ty-card { padding: 32px 20px; }
        .ty-page .ty-actions .db-btn { flex: 1 1 100%; }
    }
</style>
@endpush

@section('contents')
<div class="ty-page">

    @if(session('success'))
    @php
        $latestLicense = \App\Models\License::where('user_id', Auth::id())->orderBy('id', 'desc')->first();
    @endphp
    <div class="db-card ty-card">
        <div class="ty-icon success"><i class="fa-solid fa-check"></i></div>
        <h2>License Created!</h2>
        <p class="ty-lead">{{ session('success') }}</p>
        <p class="ty-lead" style="font-size:13px;">You can see your license key and full details on the “My Licenses” page.</p>

        @if($latestLicense)
        <div class="ty-key">
            <label class="db-label">Your license key{{ $latestLicense->domain_name ? ' — ' . $latestLicense->domain_name : '' }}</label>
            <div class="db-copy">
                <span id="tyLicenseKey">{{ $latestLicense->license_key }}</span>
                <button type="button" class="db-btn sm" id="tyCopyBtn" onclick="copyLicenseKey()">
                    <i class="fa-regular fa-copy"></i> Copy
                </button>
            </div>
        </div>
        @endif

        <div class="ty-steps">
            <h4>Next steps</h4>
            <div class="ty-step"><span>1</span><div>Copy your license key and add it to your site's configuration.</div></div>
            <div class="ty-step"><span>2</span><div>If you provided a site path, <code>LICENSE_KEY</code> and <code>LICENSE_SIGNATURE</code> were saved to your <code>.env</code> automatically.</div></div>
            <div class="ty-step"><span>3</span><div>Manage the domain, status and renewal from “My Licenses”.</div></div>
        </div>

        <div class="ty-actions">
            <a href="{{ route('user.licenses') }}" class="db-btn lg">
                <i class="fa-solid fa-key"></i> View My Licenses
            </a>
            <a href="{{ route('user.license.generate.show') }}" class="db-btn light lg">
                <i class="fa-solid fa-plus"></i> Generate Another
            </a>
        </div>
    </div>

    @elseif(session('pending'))
    <div class="db-card ty-card">
        <div class="ty-icon pending"><i class="fa-solid fa-clock"></i></div>
        <h2>Payment Pending</h2>
        <p class="ty-lead">{{ session('pending') }}</p>

        <div class="ty-steps">
            <h4>Next steps</h4>
            <div class="ty-step"><span>1</span><div>Your payment will be verified by an administrator.</div></div>
            <div class="ty-step"><span>2</span><div>Once the invoice is marked as paid, your license will be created automatically.</div></div>
            <div class="ty-step"><span>3</span><div>You will then find your license on the “My Licenses” page.</div></div>
        </div>

        <div class="ty-actions">
            <a href="{{ route('user.licenses') }}" class="db-btn lg">
                <i class="fa-solid fa-key"></i> View My Licenses
            </a>
            <a href="{{ route('user.dashboard') }}" class="db-btn light lg">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>
        </div>
    </div>

    @else
    <div class="db-card ty-card">
        <div class="ty-icon error"><i class="fa-solid fa-xmark"></i></div>
        <h2>Something Went Wrong</h2>
        <p class="ty-lead">{{ session('error') ?? 'The payment could not be processed. Please try again.' }}</p>

        <div class="ty-actions">
            <a href="{{ route('user.license.generate.show') }}" class="db-btn lg">
                <i class="fa-solid fa-rotate-right"></i> Try Again
            </a>
            <a href="{{ route('user.licenses') }}" class="db-btn light lg">
                <i class="fa-solid fa-key"></i> My Licenses
            </a>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
function copyLicenseKey() {
    const keyEl = document.getElementById('tyLicenseKey');
    const btn = document.getElementById('tyCopyBtn');
    if (!keyEl || !btn) return;
    navigator.clipboard.writeText(keyEl.textContent.trim()).then(() => {
        btn.innerHTML = '<i class="fa-solid fa-check"></i> Copied';
        setTimeout(() => { btn.innerHTML = '<i class="fa-regular fa-copy"></i> Copy'; }, 2000);
    });
}
</script>
@endpush
