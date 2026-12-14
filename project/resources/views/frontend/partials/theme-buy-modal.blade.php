<div class="theme-buy-modal" id="themeBuyModal" aria-hidden="true">
    <div class="theme-buy-backdrop" data-theme-buy-close></div>
    <div class="theme-buy-dialog" role="dialog" aria-modal="true" aria-labelledby="themeBuyTitle">
        <button type="button" class="theme-buy-close" data-theme-buy-close aria-label="Close"><i class="ti-close"></i></button>

        <div class="theme-buy-head d-flex">
            <div class="theme-buy-icon"><i class="fas fa-globe"></i></div>
            <div class="theme-buy-head-text">
                <div class="subtitle-wrapper"><div class="subtitle"><h2>License setup</h2></div></div>
                <h3 id="themeBuyTitle">Which domain will you <span>install it on?</span></h3>
            </div>
        </div>
        <p id="themeBuyProduct" class="theme-buy-product"></p>

        <form method="POST" id="themeBuyForm" class="theme-buy-form">
            @csrf
            <label for="themeInstallDomain">Domain name <span>*</span></label>
            <div class="theme-buy-input">
                <i class="fas fa-link"></i>
                <input type="text"
                       id="themeInstallDomain"
                       name="install_domain"
                       placeholder="example.com"
                       maxlength="255"
                       inputmode="url"
                       autocomplete="url"
                       required>
            </div>
            <div class="theme-buy-note d-flex">
                <i class="flaticon-check-box"></i>
                <p>Enter your domain only. Once payment is successful, a license for this domain will be generated automatically.</p>
            </div>
            <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor theme-buy-submit">
                Proceed to payment <i class="ti-arrow-right"></i>
            </button>
        </form>
    </div>
</div>

@push('styles')
<style>
.theme-buy-modal { position: fixed; inset: 0; z-index: 100000; display: none; align-items: center; justify-content: center; padding: 18px; }
.theme-buy-modal.open { display: flex; }
.theme-buy-modal .theme-buy-backdrop { position: absolute; inset: 0; background: color-mix(in srgb, var(--base-dark) 72%, transparent); backdrop-filter: blur(4px); }
.theme-buy-modal .theme-buy-dialog { position: relative; z-index: 1; width: min(500px, 100%); max-height: calc(100vh - 36px); overflow-y: auto; background: var(--base-white); border-radius: 20px; padding: 36px 34px 32px; box-shadow: 0 30px 80px rgba(0, 23, 70, .3); border-top: 5px solid var(--base-skin); }
.theme-buy-modal .theme-buy-close { position: absolute; right: 16px; top: 16px; width: 38px; height: 38px; padding: 0; border: 0; border-radius: 50%; background: var(--base-grey); color: var(--base-dark); font-size: 14px; line-height: 38px; text-align: center; cursor: pointer; transition: background .3s, color .3s; }
.theme-buy-modal .theme-buy-close:hover { background: var(--base-skin); color: var(--base-white); }
.theme-buy-modal .theme-buy-head { gap: 16px; align-items: flex-start; padding-right: 36px; }
.theme-buy-modal .theme-buy-icon { flex: 0 0 60px; width: 60px; height: 60px; border-radius: 15px; background: var(--base-skin); color: var(--base-white); font-size: 24px; display: flex; align-items: center; justify-content: center; }
.theme-buy-modal .subtitle-wrapper { margin-bottom: 4px; }
.theme-buy-modal .subtitle h2 { margin: 0; }
.theme-buy-modal h3 { font-size: 22px; line-height: 30px; font-weight: 500; color: var(--base-dark); margin: 0; }
.theme-buy-modal h3 span { color: var(--base-skin); font-weight: 700; }
.theme-buy-modal .theme-buy-product { margin: 18px 0 20px; padding: 12px 16px; border-radius: 12px; background: var(--base-grey); color: var(--base-dark); font-weight: 500; }
.theme-buy-modal .theme-buy-product:empty { display: none; }
.theme-buy-modal label { display: block; font-weight: 500; color: var(--base-dark); margin-bottom: 8px; }
.theme-buy-modal label span { color: #d63031; }
.theme-buy-modal .theme-buy-input { position: relative; }
.theme-buy-modal .theme-buy-input i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #8a96ab; pointer-events: none; }
.theme-buy-modal .theme-buy-input input { width: 100%; height: 52px; padding: 0 18px 0 46px; border: 1px solid #e3e8f0; border-radius: 12px; background: var(--base-white); color: var(--base-dark); font-size: 15px; outline: none; transition: border-color .2s, box-shadow .2s; }
.theme-buy-modal .theme-buy-input input:focus { border-color: var(--base-skin); box-shadow: 0 0 0 4px color-mix(in srgb, var(--base-skin) 15%, transparent); }
.theme-buy-modal .theme-buy-note { gap: 10px; margin: 14px 0 22px; }
.theme-buy-modal .theme-buy-note i { color: var(--base-skin); font-size: 18px; line-height: 24px; }
.theme-buy-modal .theme-buy-note p { margin: 0; font-size: 14px; line-height: 1.6; color: #5b6880; }
.theme-buy-modal .theme-buy-submit { width: 100%; border-radius: 30px; }
.theme-buy-modal .theme-buy-submit i { margin-left: 8px; font-size: 13px; }
body.theme-buy-locked { overflow: hidden; }
@media (max-width: 575px) {
    .theme-buy-modal .theme-buy-dialog { padding: 30px 20px 24px; }
    .theme-buy-modal h3 { font-size: 19px; line-height: 27px; }
}
</style>
@endpush

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('themeBuyModal');
    var form = document.getElementById('themeBuyForm');
    var input = document.getElementById('themeInstallDomain');
    var productName = document.getElementById('themeBuyProduct');

    function closeModal() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('theme-buy-locked');
    }

    document.querySelectorAll('.js-theme-buy').forEach(function (button) {
        button.addEventListener('click', function () {
            form.action = button.getAttribute('data-checkout-url');
            productName.textContent = button.getAttribute('data-product-name') || '';
            input.value = '';
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('theme-buy-locked');
            setTimeout(function () { input.focus(); }, 50);
        });
    });

    modal.querySelectorAll('[data-theme-buy-close]').forEach(function (button) {
        button.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('open')) closeModal();
    });
});
</script>
