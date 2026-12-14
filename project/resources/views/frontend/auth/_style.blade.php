@push('styles')
<style>
    .auth-iq.prt-row { padding: 80px 0 100px; }
    .auth-iq-wrap { display: flex; max-width: 1140px; margin: 0 auto; background: #fff; border-radius: 30px; overflow: hidden; box-shadow: 0 30px 70px rgba(30, 30, 30, .10); }

    .auth-iq-brand { position: relative; isolation: isolate; overflow: hidden; flex: 0 0 42%; max-width: 42%; display: flex; flex-direction: column; padding: 56px 48px 48px; background: var(--base-dark); color: rgba(255, 255, 255, .76); }
    .auth-iq-brand::before { content: ""; position: absolute; inset: 0; z-index: -1; background-image: linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px); background-size: 48px 48px; -webkit-mask-image: linear-gradient(180deg, #000 0%, transparent 85%); mask-image: linear-gradient(180deg, #000 0%, transparent 85%); }
    .auth-iq-brand::after { content: ""; position: absolute; right: -120px; bottom: -140px; z-index: -1; width: 340px; height: 340px; border-radius: 50%; background: radial-gradient(circle, color-mix(in srgb, var(--base-skin) 55%, transparent) 0, transparent 70%); }
    .auth-iq-logo { display: inline-flex; align-items: center; gap: 12px; margin-bottom: 40px; text-decoration: none; }
    .auth-iq-logo img { height: 46px; width: auto; max-width: 220px; object-fit: contain; border-radius: 10px; }
    .auth-iq-logo span { color: #ffffff; font-weight: 700; font-size: 1.15rem; letter-spacing: -0.02em; }
    .auth-iq-brand .section-title-block .subtitle-wrapper .subtitle h2 { color: #fff; }
    .auth-iq-brand .section-title-block .subtitle-wrapper .subtitle h2::before { color: var(--hero-accent-color, #fec418); }
    .auth-iq-brand .section-title-block .section-title h3.title { color: #fff; font-size: clamp(28px, 2.6vw, 40px); line-height: 1.25; margin-bottom: 16px; }
    .auth-iq-brand .section-title-block .section-title h3.title span { border-color: #fff; }
    .auth-iq-brand .auth-iq-lead { color: rgba(255, 255, 255, .74); font-size: 16px; line-height: 1.7; margin-bottom: 30px; }
    .auth-iq-points .about-featured-icon-box-inner { align-items: flex-start; }
    .auth-iq-points .about-featured-icon-box-inner + .about-featured-icon-box-inner { margin-top: 18px; }
    .auth-iq-points .prt-icon-box { padding-right: 15px; }
    .auth-iq-points .prt-icon-box i { display: inline-block; font-size: 24px; line-height: 24px; color: var(--hero-accent-color, #fec418); transition: transform .8s; }
    .auth-iq-points .about-featured-icon-box-inner:hover .prt-icon-box i { transform: rotateY(360deg); }
    .auth-iq-points h4 { color: #fff; font-size: 17px; line-height: 1.35; font-weight: 600; margin: 0 0 4px; }
    .auth-iq-points p { color: rgba(255, 255, 255, .66); font-size: 14px; line-height: 1.6; margin: 0; }
    .auth-iq-help { margin-top: auto; padding-top: 34px; }
    .auth-iq-help-inner { display: flex; align-items: center; gap: 14px; padding: 16px 18px; border: 1px solid rgba(255, 255, 255, .12); border-radius: 16px; background: rgba(255, 255, 255, .04); }
    .auth-iq-help-icon { flex: none; width: 46px; height: 46px; display: grid; place-items: center; border-radius: 12px; background: var(--base-skin); color: var(--base-dark); font-size: 20px; }
    .auth-iq-help small { display: block; color: rgba(255, 255, 255, .6); font-size: 13px; }
    .auth-iq-help a { color: #fff; font-weight: 600; font-size: 15px; }
    .auth-iq-help a:hover { color: var(--hero-accent-color, #fec418); }

    .auth-iq-card { flex: 1 1 58%; max-width: 58%; padding: 56px 60px; }
    .auth-iq-head { margin-bottom: 28px; }
    .auth-iq-head .section-title-block .section-title { margin-bottom: 8px; }
    .auth-iq-head .section-title-block .section-title h3.title { font-size: clamp(26px, 2.4vw, 36px); line-height: 1.25; margin-bottom: 8px; }
    .auth-iq-head p { color: #5b6880; font-size: 15px; line-height: 1.7; margin: 0; }

    .auth-iq-flow { display: flex; align-items: center; gap: 10px; margin-bottom: 30px; padding: 0; list-style: none; }
    .auth-iq-flow li { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: #8a96ab; }
    .auth-iq-flow li span { width: 28px; height: 28px; display: grid; place-items: center; border-radius: 50%; background: var(--base-grey); color: #8a96ab; font-size: 13px; }
    .auth-iq-flow li.done span, .auth-iq-flow li.active span { background: var(--base-skin); color: var(--base-dark); }
    .auth-iq-flow li.active { color: var(--base-dark); }
    .auth-iq-flow li.done { color: var(--primary-ink, #946600); }
    .auth-iq-flow .sep { flex: 1; height: 1px; min-width: 14px; background: #e3e8f0; }

    .auth-iq-tabs { display: flex; gap: 6px; padding: 6px; margin-bottom: 30px; border-radius: 50px; background: var(--base-grey); }
    .auth-iq-tabs button { flex: 1; position: static; margin: 0; padding: 12px 18px; border: 0; border-radius: 50px; background: transparent; color: var(--base-dark); font-family: var(--base-headingfont); font-weight: 600; font-size: 15px; line-height: 1.4; cursor: pointer; transition: background .25s, color .25s, box-shadow .25s; }
    .auth-iq-tabs button:hover { color: var(--primary-ink, #946600); }
    .auth-iq-tabs button.active { background: var(--base-skin); color: var(--base-dark); box-shadow: 0 10px 22px color-mix(in srgb, var(--base-skin) 28%, transparent); }
    .auth-iq-pane { display: none; }
    .auth-iq-pane.active { display: block; animation: authIqFade .35s ease; }
    @keyframes authIqFade { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

    .auth-iq-alert { display: flex; gap: 12px; align-items: flex-start; padding: 14px 18px; margin-bottom: 22px; border-radius: 12px; font-size: 14px; line-height: 1.6; border: 1px solid; }
    .auth-iq-alert i { margin-top: 3px; }
    .auth-iq-alert ul { margin: 0; padding-left: 18px !important; }
    .auth-iq-alert.is-error { background: #fff4f4; border-color: #f6caca; color: #a12a2a; }
    .auth-iq-alert.is-success { background: #effaf3; border-color: #bfe8cf; color: #1a7a45; }
    .auth-iq-alert .auth-iq-alert-close { margin-left: auto; padding: 0 4px; border: 0; background: transparent; color: inherit; font-size: 18px; line-height: 1; cursor: pointer; opacity: .6; }
    .auth-iq-alert .auth-iq-alert-close:hover { opacity: 1; }

    .auth-iq-field { margin-bottom: 20px; }
    .auth-iq-field label { display: block; margin-bottom: 8px; color: var(--base-dark); font-size: 14px; font-weight: 600; }
    .auth-iq-field label .req { color: #d93a3a; }
    .auth-iq-control { position: relative; }
    .auth-iq-control > i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #8a96ab; font-size: 15px; pointer-events: none; transition: color .2s; }
    .auth-iq-control input { display: block; width: 100%; height: 52px; margin: 0; padding: 0 18px 0 46px; border: 1px solid #e3e8f0; border-radius: 12px; background: #fff; color: var(--base-dark); font-family: var(--base-bodyfont); font-size: 15px; line-height: normal; box-shadow: none; outline: none; transition: border-color .2s, box-shadow .2s; }
    .auth-iq-control input::placeholder { color: #a3adbf; }
    .auth-iq-control input:focus { border-color: var(--base-skin); box-shadow: 0 0 0 4px color-mix(in srgb, var(--base-skin) 14%, transparent); }
    .auth-iq-control:focus-within > i { color: var(--primary-ink, #946600); }
    .auth-iq-control.has-toggle input { padding-right: 52px; }
    .auth-iq-toggle { position: absolute; top: 0; right: 0; width: 52px; height: 52px; margin: 0; padding: 0; display: grid; place-items: center; border: 0; background: transparent; color: #8a96ab; cursor: pointer; }
    .auth-iq-toggle:hover { color: var(--primary-ink, #946600); }
    .auth-iq-field .is-invalid, .auth-iq-control input.is-invalid { border-color: #e06666; }
    .auth-iq-error { display: block; margin-top: 6px; color: #c03636; font-size: 13px; }
    .auth-iq-hint { display: block; margin: -8px 0 20px; color: #5b6880; font-size: 13px; line-height: 1.55; }

    .auth-iq-otp input { height: 64px; padding: 0 18px; text-align: center; letter-spacing: 14px; font-size: 26px; font-weight: 700; }

    .auth-iq-row { display: flex; justify-content: flex-end; margin: -6px 0 22px; }
    .auth-iq-row a, .auth-iq-switch a, .auth-iq-back a { color: var(--primary-ink, #946600); font-weight: 600; font-size: 14px; }
    .auth-iq-row a:hover, .auth-iq-switch a:hover, .auth-iq-back a:hover { color: var(--base-dark); }
    .auth-iq .auth-iq-submit { display: flex; width: 100%; align-items: center; justify-content: center; gap: 10px; margin: 6px 0 0; cursor: pointer; font-family: var(--base-headingfont); padding: 17px 24px !important; }
    .auth-iq .auth-iq-submit i { font-size: 14px; }
    .auth-iq-switch { margin: 26px 0 0; padding-top: 22px; border-top: 1px solid #e3e8f0; text-align: center; color: #5b6880; font-size: 14px; }
    .auth-iq-back { margin: 24px 0 0; text-align: center; font-size: 14px; color: #5b6880; }
    .auth-iq-back a i { margin-right: 6px; font-size: 12px; }
    .auth-iq-secure { display: flex; align-items: center; justify-content: center; gap: 8px; margin: 18px 0 0; color: #8a96ab; font-size: 13px; }

    @media (max-width: 1199px) {
        .auth-iq-brand { padding: 48px 36px 40px; }
        .auth-iq-card { padding: 48px 44px; }
    }
    @media (max-width: 991px) {
        .auth-iq.prt-row { padding: 50px 0 70px; }
        .auth-iq-wrap { flex-direction: column; }
        .auth-iq-brand, .auth-iq-card { flex: 0 0 auto; max-width: 100%; }
        .auth-iq-brand { order: 2; padding: 40px 36px; }
        .auth-iq-card { order: 1; padding: 44px 36px; }
        .auth-iq-logo { margin-bottom: 26px; }
    }
    @media (max-width: 575px) {
        .auth-iq.prt-row { padding: 30px 0 50px; }
        .auth-iq-wrap { border-radius: 20px; }
        .auth-iq-card { padding: 32px 20px; }
        .auth-iq-brand { padding: 32px 20px; }
        .auth-iq-tabs button { padding: 11px 10px; font-size: 14px; }
        .auth-iq-flow { gap: 6px; }
        .auth-iq-flow li em { display: none; }
        .auth-iq-otp input { letter-spacing: 8px; font-size: 22px; }
    }
</style>
@endpush
