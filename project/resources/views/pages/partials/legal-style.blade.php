<style>
    .iq-legal-toc { position: sticky; top: 100px; padding: 28px 24px; }
    .iq-legal-toc h4 { font-size: 15px !important; text-transform: uppercase; letter-spacing: .08em; color: var(--base-skin); margin-bottom: 14px; }
    .iq-legal-toc ol { list-style: none; padding: 0 !important; margin: 0; counter-reset: toc; }
    .iq-legal-toc li { counter-increment: toc; }
    .iq-legal-toc a { display: flex; gap: 10px; padding: 8px 10px; border-radius: 10px; color: var(--base-dark); font-size: 15px; font-weight: 500; line-height: 1.4; text-decoration: none; transition: background .2s, color .2s; }
    .iq-legal-toc a::before { content: counter(toc, decimal-leading-zero); flex: none; color: var(--base-skin); font-weight: 700; font-size: 13px; padding-top: 1px; }
    .iq-legal-toc a:hover { background: var(--primary-bg); color: var(--base-skin); }
    .iq-legal-body { padding: 48px 52px; }
    .iq-legal-body .iq-prose > h2:first-child { margin-top: 0; }
    .iq-legal-body .iq-prose h2 { scroll-margin-top: 110px; }
    .iq-legal-note { display: flex; gap: 14px; align-items: flex-start; padding: 18px 22px; margin: 6px 0 22px; border-radius: 14px; background: var(--primary-bg); border-left: 4px solid var(--base-skin); color: var(--base-dark); font-size: 15px; line-height: 1.7; }
    .iq-legal-note i { color: var(--base-skin); font-size: 18px; padding-top: 3px; }
    .iq-legal-note.warning { background: #fff4e0; border-left-color: #e69500; }
    .iq-legal-note.warning i { color: #b26a00; }
    .iq-legal-right { height: 100%; padding: 20px 22px; border-radius: 14px; background: var(--base-grey); border: 1px solid #e6ebf3; }
    .iq-legal-right h3 { font-size: 17px !important; margin: 0 0 4px !important; }
    .iq-legal-right p { margin: 0; font-size: 15px; color: var(--text-muted); }
    .iq-legal-body .table { font-size: 15px; margin-bottom: 0; }
    .iq-legal-body .table-responsive { border: 1px solid #e6ebf3; border-radius: 14px; margin-bottom: 18px; }
    .iq-legal-body .table td, .iq-legal-body .table th { padding: 14px 16px; }
    .iq-legal-contact { margin-top: 24px; padding: 34px 36px; }
    .iq-legal-contact .iq-info + .iq-info { margin-top: 0; }
    @media (max-width: 991px) {
        .iq-legal-toc { position: static; }
    }
    @media (max-width: 767px) {
        .iq-legal-body { padding: 28px 22px; }
        .iq-legal-contact { padding: 26px 22px; }
    }
</style>
