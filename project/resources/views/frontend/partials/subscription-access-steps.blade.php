@once
<style>
.sac { --sac-accent: #ff6600; --sac-dark: #0f172a; --sac-muted: #5b6880; --sac-line: #e6ebf3; }
.sac-step { background: #f5f7fb; border-radius: 15px; padding: 20px; margin-bottom: 14px; text-align: left; }
.sac-step-head { display: flex; gap: 14px; align-items: center; margin-bottom: 14px; }
.sac-num { width: 40px; height: 40px; flex: 0 0 40px; border-radius: 12px; background: var(--sac-accent); color: #fff; font-size: 17px; font-weight: 700; display: flex; align-items: center; justify-content: center; }
.sac-step-head h4 { font-size: 17px; line-height: 1.35; font-weight: 600; color: var(--sac-dark); margin: 0; }
.sac-step-head span { display: block; font-size: 13.5px; color: var(--sac-muted); }
.sac-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; background: #fff; border: 1px solid var(--sac-line); border-radius: 12px; padding: 10px 10px 10px 14px; margin-bottom: 8px; }
.sac-row .sac-label { font-size: 11.5px; color: var(--sac-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .05em; }
.sac-row .sac-value { font-size: 15px; color: var(--sac-dark); font-weight: 700; word-break: break-all; font-family: Consolas, Menlo, monospace; }
.sac-row .sac-value a { color: inherit; text-decoration: none; }
.sac-copy { border: 1px solid #d5dce8; background: #fff; color: var(--sac-dark); border-radius: 30px; padding: 6px 14px; font-size: 12.5px; font-weight: 600; flex-shrink: 0; cursor: pointer; }
.sac-copy.done { background: #e7f7ee; border-color: #b6e6cb; color: #146c3b; }
.sac-note { font-size: 13.5px; color: var(--sac-muted); line-height: 1.65; margin: 10px 0 0; }
.sac-warn { background: #fff4e0; color: #8a5300; border-radius: 12px; padding: 10px 14px; font-size: 13.5px; margin-top: 10px; }
@media (max-width: 575px) {
    .sac-row { flex-direction: column; align-items: stretch; text-align: center; }
}
</style>
<script>
document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-sac-copy]');
    if (!btn) return;
    var text = btn.getAttribute('data-sac-copy');
    var done = function () {
        var old = btn.textContent;
        btn.classList.add('done');
        btn.textContent = 'Copied';
        setTimeout(function () { btn.classList.remove('done'); btn.textContent = old; }, 1500);
    };
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(done);
    } else {
        var ta = document.createElement('textarea');
        ta.value = text; document.body.appendChild(ta); ta.select();
        try { document.execCommand('copy'); done(); } catch (err) {}
        ta.remove();
    }
});
</script>
@endonce

<div class="sac">
    <div class="sac-step">
        <div class="sac-step-head">
            <div class="sac-num">1</div>
            <div>
                <h4>Connect your domain</h4>
                <span>Set these nameservers for <strong>{{ $access['domain'] }}</strong> at your domain registrar.</span>
            </div>
        </div>
        @forelse($access['nameservers'] as $i => $ns)
            <div class="sac-row">
                <div>
                    <div class="sac-label">Nameserver {{ $i + 1 }}</div>
                    <div class="sac-value">{{ $ns }}</div>
                </div>
                <button type="button" class="sac-copy" data-sac-copy="{{ $ns }}">Copy</button>
            </div>
        @empty
            <div class="sac-warn"><i class="fas fa-info-circle"></i> Our nameservers will be shared with you shortly. Please contact support if you need them now.</div>
        @endforelse
        <p class="sac-note">Your domain does not need to be active yet. Once the nameservers are updated, it can take up to 24–48 hours for your site to go live.</p>
    </div>

    <div class="sac-step">
        <div class="sac-step-head">
            <div class="sac-num">2</div>
            <div>
                <h4>Log in to your admin panel</h4>
                <span>Use these details once your domain is connected.</span>
            </div>
        </div>
        <div class="sac-row">
            <div>
                <div class="sac-label">Admin link</div>
                <div class="sac-value"><a href="{{ $access['admin_url'] }}" target="_blank" rel="noopener">{{ $access['admin_url'] }}</a></div>
            </div>
            <button type="button" class="sac-copy" data-sac-copy="{{ $access['admin_url'] }}">Copy</button>
        </div>
        <div class="sac-row">
            <div>
                <div class="sac-label">Username</div>
                <div class="sac-value">{{ $access['username'] }}</div>
            </div>
            <button type="button" class="sac-copy" data-sac-copy="{{ $access['username'] }}">Copy</button>
        </div>
        <div class="sac-row">
            <div>
                <div class="sac-label">Password</div>
                <div class="sac-value">{{ $access['password'] }}</div>
            </div>
            <button type="button" class="sac-copy" data-sac-copy="{{ $access['password'] }}">Copy</button>
        </div>
        <div class="sac-warn"><i class="fas fa-shield-halved"></i> For security, please change this password after your first login.</div>
    </div>
</div>
