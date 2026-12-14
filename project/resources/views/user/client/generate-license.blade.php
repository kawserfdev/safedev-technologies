@extends('layouts.dashboard')
@section('title', 'Generate License')

@push('styles')
<style>
    .gen-page .validity-group { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
    .gen-page .validity-card { position: relative; margin: 0; padding: 18px 12px; border: 2px solid var(--db-line); border-radius: 14px; background: #fff; text-align: center; cursor: pointer; transition: border-color .18s, background .18s, box-shadow .18s; }
    .gen-page .validity-card:hover { border-color: #9dbbf5; background: #fafcff; }
    .gen-page .validity-card input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
    .gen-page .validity-card.selected { border-color: var(--db-brand); background: var(--db-brand-50); box-shadow: 0 0 0 4px rgba(0, 84, 223, .08); }
    .gen-page .validity-card.selected::after { content: "\f00c"; font-family: "Font Awesome 6 Free"; font-weight: 900; position: absolute; top: 8px; right: 10px; font-size: 12px; color: var(--db-brand); }
    .gen-page .validity-card .years { font-size: 26px; font-weight: 800; color: var(--db-text); line-height: 1.1; }
    .gen-page .validity-card .label { font-size: 13px; color: var(--db-muted); margin-top: 2px; }
    .gen-page .validity-card .price { display: inline-block; margin-top: 8px; padding: 3px 10px; border-radius: 999px; background: var(--db-success-50); color: var(--db-success); font-size: 13px; font-weight: 700; }
    .gen-page .validity-card.lifetime-card .years { color: #7e22ce; }
    .gen-page .validity-card.lifetime-card .price { background: #f3e8ff; color: #7e22ce; }
    .gen-page .validity-card.lifetime-card.selected { border-color: #7e22ce; background: #faf5ff; box-shadow: 0 0 0 4px rgba(126, 34, 206, .08); }
    .gen-page .validity-card.lifetime-card.selected::after { color: #7e22ce; }
    .gen-page .site-path-input { font-family: ui-monospace, Consolas, monospace; font-size: 13px !important; border-style: dashed !important; }
    .gen-page .gen-total { text-align: center; padding: 18px; border: 1px dashed #c9d8f5; border-radius: 12px; background: var(--db-brand-50); }
    .gen-page .gen-total .amount { font-size: 30px; font-weight: 800; color: var(--db-brand); line-height: 1.2; }
    .gen-page .gen-total .label { font-size: 13px; color: var(--db-muted); }
    .gen-page .gen-steps { list-style: none; margin: 0; padding: 0; }
    .gen-page .gen-steps li { display: flex; gap: 12px; padding: 10px 0; font-size: 14px; color: var(--db-muted); }
    .gen-page .gen-steps li span { flex-shrink: 0; width: 26px; height: 26px; border-radius: 50%; display: grid; place-items: center; background: var(--db-brand-50); color: var(--db-brand); font-size: 12px; font-weight: 700; }
    @media (max-width: 575.98px) {
        .gen-page .validity-group { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('contents')
<div class="gen-page">

    <div class="db-page-head">
        <div>
            <nav class="db-breadcrumb">
                <a href="{{ route('user.licenses') }}">My Licenses</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>Generate</span>
            </nav>
            <h2>Generate a New License</h2>
            <p>Create a new license for your domain.</p>
        </div>
        <div class="db-page-actions">
            @if($isFree)
                <span class="db-badge success no-dot align-self-center"><i class="fa-solid fa-gift"></i> Free</span>
            @else
                <span class="db-badge warning no-dot align-self-center"><i class="fa-solid fa-credit-card"></i> Paid</span>
            @endif
            <a href="{{ route('user.licenses') }}" class="db-btn light">
                <i class="fa-solid fa-arrow-left"></i> Back to licenses
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="db-alert db-alert-danger" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="db-card">
                <div class="db-card-head">
                    <div>
                        <h3><i class="fa-solid fa-key"></i> License Details</h3>
                        <p>Enter your domain and choose a validity period.</p>
                    </div>
                </div>
                <div class="db-card-body">

                    @if($isFree)
                        <div class="db-alert db-alert-success">
                            <i class="fa-solid fa-circle-check"></i>
                            <div>
                                <strong>Free license generation is enabled</strong><br>
                                The administrator has allowed you to generate licenses for free. Submit the form and your license will be created instantly.
                            </div>
                        </div>
                    @else
                        <div class="db-alert db-alert-warning">
                            <i class="fa-solid fa-circle-info"></i>
                            <div>
                                <strong>Payment required</strong><br>
                                A payment via <strong>UddoktaPay</strong> is required to generate a license. Your license is created automatically once the payment succeeds. If the payment stays pending, the license will be created after an administrator marks it as paid.
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('user.license.generate.submit') }}" method="POST" id="licenseForm" class="db-form">
                        @csrf

                        <div class="mb-4">
                            <label for="domain_name"><i class="fa-solid fa-globe text-primary me-1"></i> Domain name</label>
                            <input type="text" id="domain_name" name="domain_name" class="form-control @error('domain_name') is-invalid @enderror"
                                placeholder="example.com (without http://)" value="{{ old('domain_name') }}" required>
                            @error('domain_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">For example: example.com or sub.example.com</div>
                        </div>

                        <div class="mb-4">
                            <label for="site_path">
                                <i class="fa-solid fa-folder-open text-warning me-1"></i> Site root path
                                <span class="db-muted fw-normal" style="font-size:12px;">(optional — used to auto-update .env)</span>
                            </label>
                            <input type="text" id="site_path" name="site_path" class="form-control site-path-input"
                                placeholder="e.g. C:\xampp\htdocs\mysite  or  /var/www/html/mysite"
                                value="{{ old('site_path') }}">
                            <div class="form-text">
                                <i class="fa-solid fa-circle-info text-info me-1"></i>
                                If the path is correct, <code>LICENSE_KEY</code> and <code>LICENSE_SIGNATURE</code> will be saved automatically to your site's <code>.env</code> file after the license is created.
                            </div>
                        </div>

                        <div class="db-divider"></div>

                        <div class="mb-4">
                            <label><i class="fa-solid fa-calendar text-primary me-1"></i> Choose validity</label>
                            <div class="validity-group" id="validityGroup">
                                <label class="validity-card selected" id="v1">
                                    <input type="radio" name="validity" value="1" checked onchange="updatePrice()">
                                    <div class="years">1</div>
                                    <div class="label">Year</div>
                                    @if(!$isFree)
                                        <div class="price">৳{{ number_format($price, 0) }}</div>
                                    @else
                                        <div class="price">Free</div>
                                    @endif
                                </label>
                                <label class="validity-card" id="v2">
                                    <input type="radio" name="validity" value="2" onchange="updatePrice()">
                                    <div class="years">2</div>
                                    <div class="label">Years</div>
                                    @if(!$isFree)
                                        <div class="price">৳{{ number_format($price * 2, 0) }}</div>
                                    @else
                                        <div class="price">Free</div>
                                    @endif
                                </label>
                                <label class="validity-card" id="v3">
                                    <input type="radio" name="validity" value="3" onchange="updatePrice()">
                                    <div class="years">3</div>
                                    <div class="label">Years</div>
                                    @if(!$isFree)
                                        <div class="price">৳{{ number_format($price * 3, 0) }}</div>
                                    @else
                                        <div class="price">Free</div>
                                    @endif
                                </label>
                                <label class="validity-card lifetime-card" id="v0">
                                    <input type="radio" name="validity" value="0" onchange="updatePrice()">
                                    <div class="years"><i class="fa-solid fa-infinity"></i></div>
                                    <div class="label fw-semibold">Lifetime</div>
                                    @if(!$isFree)
                                        <div class="price">৳{{ number_format($lifetimePrice, 0) }}</div>
                                    @else
                                        <div class="price">Free</div>
                                    @endif
                                </label>
                            </div>
                            @error('validity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @if(!$isFree)
                            <div class="gen-total mb-4" id="totalDisplay">
                                <div class="label mb-1">Total payable</div>
                                <div class="amount" id="totalAmount">৳{{ number_format($price, 0) }}</div>
                                <div class="label mt-1">Pay securely via UddoktaPay</div>
                            </div>
                        @endif

                        <button type="submit" class="db-btn lg block" id="submitBtn">
                            @if($isFree)
                                <i class="fa-solid fa-key"></i> Generate Free License
                            @else
                                <i class="fa-solid fa-lock"></i> Pay &amp; Generate License
                            @endif
                        </button>

                        <p class="text-center db-muted mt-3 mb-0" style="font-size:12.5px;">
                            <i class="fa-solid fa-shield-halved text-success me-1"></i>
                            All licenses are securely encrypted and stored on our servers.
                        </p>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="db-card">
                <div class="db-card-head">
                    <h3><i class="fa-solid fa-list-check"></i> How it works</h3>
                </div>
                <div class="db-card-body">
                    <ol class="gen-steps">
                        <li><span>1</span><div>Enter the domain where the license will be used.</div></li>
                        <li><span>2</span><div>Optionally add your site's root path to auto-update the <code>.env</code> file.</div></li>
                        <li><span>3</span><div>Choose a validity period{{ $isFree ? '' : ' and complete the payment' }}.</div></li>
                        <li><span>4</span><div>Copy your license key from the <a href="{{ route('user.licenses') }}">My Licenses</a> page.</div></li>
                    </ol>
                </div>
            </div>
            @if(!$isFree)
            <div class="db-card">
                <div class="db-card-body">
                    <ul class="db-list">
                        <li><span>Price per year</span><strong>৳{{ number_format($price, 0) }}</strong></li>
                        <li><span>Lifetime license</span><strong>৳{{ number_format($lifetimePrice, 0) }}</strong></li>
                        <li><span>Payment gateway</span><strong>UddoktaPay</strong></li>
                    </ul>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const pricePerYear   = {{ $price }};
const lifetimePrice  = {{ $lifetimePrice }};
const isFree = {{ $isFree ? 'true' : 'false' }};

function updatePrice() {
    const cards = document.querySelectorAll('.validity-card');
    cards.forEach(c => c.classList.remove('selected'));

    const selected = document.querySelector('input[name="validity"]:checked');
    if (!selected) return;

    const validity = parseInt(selected.value);
    const parentCard = selected.closest('.validity-card');
    if (parentCard) parentCard.classList.add('selected');

    if (!isFree) {
        const total = validity === 0 ? lifetimePrice : (pricePerYear * validity);
        const el = document.getElementById('totalAmount');
        if (el) {
            el.textContent = '৳' + total.toLocaleString('en-US');
            const lbl = el.nextElementSibling;
            if (lbl) lbl.textContent = validity === 0 ? 'Lifetime license — pay once, valid forever' : 'Pay securely via UddoktaPay';
        }
    }
}

document.querySelectorAll('.validity-card').forEach(card => {
    card.addEventListener('click', function () {
        const radio = this.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = true;
            updatePrice();
        }
    });
});

document.getElementById('licenseForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';
});
</script>
@endpush
