<div class="product-buy-modal" id="productBuyModal" aria-hidden="true">
    <div class="product-buy-backdrop" data-product-buy-close></div>
    <div class="product-buy-dialog" role="dialog" aria-modal="true" aria-labelledby="productBuyTitle">
        <button type="button" class="product-buy-close" data-product-buy-close aria-label="Close"><i class="ti-close"></i></button>

        <div class="product-buy-head d-flex">
            <div class="product-buy-icon"><i class="fas fa-globe"></i></div>
            <div class="product-buy-head-text">
                <div class="subtitle-wrapper"><div class="subtitle"><h2>License setup</h2></div></div>
                <h3 id="productBuyTitle">Which domain will you <span>install it on?</span></h3>
            </div>
        </div>
        <p id="productBuyProduct" class="product-buy-product"></p>

        <form method="POST" id="productBuyForm" class="product-buy-form">
            @csrf
            <label for="productInstallDomain">Domain name <span>*</span></label>
            <div class="product-buy-input">
                <i class="fas fa-link"></i>
                <input type="text"
                       id="productInstallDomain"
                       name="install_domain"
                       placeholder="example.com"
                       maxlength="255"
                       inputmode="url"
                       autocomplete="url"
                       required>
            </div>
            <div class="product-buy-note d-flex">
                <i class="flaticon-check-box"></i>
                <p>Enter your domain only. Once payment is successful, a license for this domain will be generated automatically.</p>
            </div>
            <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor product-buy-submit">
                Proceed to payment <i class="ti-arrow-right"></i>
            </button>
        </form>
    </div>
</div>

@push('styles')
<style>
.product-buy-modal { position: fixed; inset: 0; z-index: 100000; display: none; align-items: center; justify-content: center; padding: 18px; }
.product-buy-modal.open { display: flex; }
.product-buy-modal .product-buy-backdrop { position: absolute; inset: 0; background: color-mix(in srgb, var(--base-dark) 72%, transparent); backdrop-filter: blur(4px); }
.product-buy-modal .product-buy-dialog { position: relative; z-index: 1; width: min(500px, 100%); max-height: calc(100vh - 36px); overflow-y: auto; background: var(--base-white); border-radius: 20px; padding: 36px 34px 32px; box-shadow: 0 30px 80px rgba(0, 23, 70, .3); border-top: 5px solid var(--base-skin); }
.product-buy-modal .product-buy-close { position: absolute; right: 16px; top: 16px; width: 38px; height: 38px; padding: 0; border: 0; border-radius: 50%; background: var(--base-grey); color: var(--base-dark); font-size: 14px; line-height: 38px; text-align: center; cursor: pointer; transition: background .3s, color .3s; }
.product-buy-modal .product-buy-close:hover { background: var(--base-skin); color: var(--base-dark); }
.product-buy-modal .product-buy-head { gap: 16px; align-items: flex-start; padding-right: 36px; }
.product-buy-modal .product-buy-icon { flex: 0 0 60px; width: 60px; height: 60px; border-radius: 15px; background: var(--base-skin); color: var(--base-dark); font-size: 24px; display: flex; align-items: center; justify-content: center; }
.product-buy-modal .subtitle-wrapper { margin-bottom: 4px; }
.product-buy-modal .subtitle h2 { margin: 0; }
.product-buy-modal h3 { font-size: 22px; line-height: 30px; font-weight: 500; color: var(--base-dark); margin: 0; }
.product-buy-modal h3 span { color: var(--primary-ink, #946600); font-weight: 700; }
.product-buy-modal .product-buy-product { margin: 18px 0 20px; padding: 12px 16px; border-radius: 12px; background: var(--base-grey); color: var(--base-dark); font-weight: 500; }
.product-buy-modal .product-buy-product:empty { display: none; }
.product-buy-modal label { display: block; font-weight: 500; color: var(--base-dark); margin-bottom: 8px; }
.product-buy-modal label span { color: #d63031; }
.product-buy-modal .product-buy-input { position: relative; }
.product-buy-modal .product-buy-input i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #8a96ab; pointer-events: none; }
.product-buy-modal .product-buy-input input { width: 100%; height: 52px; padding: 0 18px 0 46px; border: 1px solid #e3e8f0; border-radius: 12px; background: var(--base-white); color: var(--base-dark); font-size: 15px; outline: none; transition: border-color .2s, box-shadow .2s; }
.product-buy-modal .product-buy-input input:focus { border-color: var(--base-skin); box-shadow: 0 0 0 4px rgba(254, 196, 24, 0.25); }
.product-buy-modal .product-buy-note { gap: 10px; margin: 14px 0 22px; }
.product-buy-modal .product-buy-note i { color: var(--primary-ink, #946600); font-size: 18px; line-height: 24px; }
.product-buy-modal .product-buy-note p { margin: 0; font-size: 14px; line-height: 1.6; color: var(--text-muted, #5c5952); }
.product-buy-modal .product-buy-submit { width: 100%; border-radius: 30px; }
.product-buy-modal .product-buy-submit i { margin-left: 8px; font-size: 13px; }
body.product-buy-locked { overflow: hidden; }
@media (max-width: 575px) {
    .product-buy-modal .product-buy-dialog { padding: 30px 20px 24px; }
    .product-buy-modal h3 { font-size: 19px; line-height: 27px; }
}
</style>
@endpush

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('productBuyModal');
    var form = document.getElementById('productBuyForm');
    var input = document.getElementById('productInstallDomain');
    var productName = document.getElementById('productBuyProduct');

    function closeModal() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('product-buy-locked');
    }

    document.querySelectorAll('.js-product-buy').forEach(function (button) {
        button.addEventListener('click', function () {
            form.action = button.getAttribute('data-checkout-url');
            productName.textContent = button.getAttribute('data-product-name') || '';
            input.value = '';
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('product-buy-locked');
            setTimeout(function () { input.focus(); }, 50);
        });
    });

    modal.querySelectorAll('[data-product-buy-close]').forEach(function (button) {
        button.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('open')) closeModal();
    });
});
</script>
