@extends('layouts.admin')

@section('styles')
<style>
.lc-shell{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:18px;align-items:start}
.lc-card{background:#fff;border:1px solid #e8eef5;border-radius:18px;box-shadow:0 10px 30px rgba(15,23,42,.05);overflow:hidden}
.lc-box{height:540px;overflow-y:auto;padding:18px;background:linear-gradient(180deg,#f8fafc 0%,#eef6ff 100%)}
.lc-row{display:flex;margin-bottom:18px;gap:10px;align-items:flex-end}
.lc-row.admin{flex-direction:row-reverse}
.lc-av{width:42px;height:42px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:.9rem;flex-shrink:0;overflow:hidden;background:#94a3b8;border:2px solid #fff;box-shadow:0 4px 12px rgba(15,23,42,.12)}
.lc-av.v{background:linear-gradient(135deg,#0d9488,#0f766e)}
.lc-av.a{background:linear-gradient(135deg,#3b82f6,#1d4ed8)}
.lc-av img{width:100%;height:100%;object-fit:cover;display:block}
.lc-msg-wrap{max-width:min(420px, 72%);display:flex;flex-direction:column;width:fit-content}
.lc-row.admin .lc-msg-wrap{align-items:flex-end;margin-left:auto}
.lc-row:not(.admin) .lc-msg-wrap{align-items:flex-start;margin-right:auto}
.lc-who{display:flex;align-items:center;gap:8px;margin:0 2px 6px;flex-wrap:wrap;width:fit-content;max-width:100%}
.lc-row.admin .lc-who{flex-direction:row-reverse}
.lc-name{font-size:.8rem;font-weight:700;color:#0f172a;line-height:1.2}
.lc-badge{
  display:inline-flex;align-items:center;padding:2px 9px;border-radius:999px;
  font-size:.65rem;font-weight:700;letter-spacing:.02em;
  background:linear-gradient(135deg,#eef2ff,#e0e7ff);color:#4338ca;border:1px solid #c7d2fe;
}
.lc-badge.customer{background:linear-gradient(135deg,#ecfdf5,#d1fae5);color:#047857;border-color:#a7f3d0}
.lc-bubble{
  padding:8px 12px;border-radius:16px;font-size:.88rem;line-height:1.45;
  white-space:pre-wrap;word-break:break-word;box-shadow:0 6px 16px rgba(15,23,42,.06);
  width:max-content;max-width:min(320px, 70vw);display:inline-block;
}
.lc-bubble.v{background:#fff;color:#334155;border:1px solid #e2e8f0;border-bottom-left-radius:6px}
.lc-bubble.a{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;border-bottom-right-radius:6px}
.lc-meta{font-size:.65rem;color:#94a3b8;margin-top:4px;padding:0 4px;width:max-content;max-width:100%}
.lc-row.admin .lc-meta{margin-left:auto;text-align:right}
.lc-img{display:block;max-width:min(240px,100%);border-radius:12px;margin:0 0 6px;cursor:zoom-in;border:1px solid rgba(15,23,42,.08)}
.lc-bubble.a .lc-img{border-color:rgba(255,255,255,.25);margin-bottom:0}
.lc-side{padding:18px}
.lc-side h5{font-size:.9rem;font-weight:700;margin-bottom:14px}
.lc-side p{font-size:.82rem;margin-bottom:8px;color:#475569}
.lc-reply{padding:14px;border-top:1px solid #eef2f7;background:#fff}
.lc-reply textarea{width:100%;min-height:84px;border:1px solid #e2e8f0;border-radius:12px;padding:12px;resize:vertical}
.lc-reply textarea:focus{outline:none;border-color:#93c5fd;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.lc-tools{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:10px;flex-wrap:wrap}
.lc-attach{
  display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:10px;
  background:#f8fafc;border:1px dashed #cbd5e1;color:#334155;cursor:pointer;font-size:.8rem;font-weight:600;
}
.lc-preview{display:none;margin-top:10px;align-items:center;gap:10px}
.lc-preview.on{display:flex}
.lc-preview img{width:64px;height:64px;object-fit:cover;border-radius:10px;border:1px solid #e2e8f0}
.lc-preview button{border:0;background:#fee2e2;color:#b91c1c;border-radius:8px;padding:6px 10px;font-size:.75rem;cursor:pointer}
.lc-sound{
  display:inline-flex;align-items:center;gap:8px;background:#eef2ff;color:#4f46e5;
  padding:6px 14px;border-radius:20px;font-weight:600;font-size:13px;cursor:pointer;
  border:1px solid #c7d2fe;user-select:none;
}
.lc-sound.muted{background:#fee2e2;color:#ef4444;border-color:#fecaca}
.lc-lightbox{display:none;position:fixed;inset:0;background:rgba(15,23,42,.82);z-index:100000;align-items:center;justify-content:center;padding:20px}
.lc-lightbox.on{display:flex}
.lc-lightbox img{max-width:min(920px,96vw);max-height:90vh;border-radius:12px;box-shadow:0 20px 60px rgba(0,0,0,.35)}
@media(max-width:992px){.lc-shell{grid-template-columns:1fr}}
</style>
@endsection

@section('content')
@php $lastId = $conversation->messages->last()->id ?? 0; @endphp
<div class="content-area adm-pro">
    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-comments',
        'title' => $conversation->displayName(),
        'subtitle' => 'Live Chat #' . $conversation->id,
        'breadcrumbs' => [
            ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
            ['label' => __('Live Chat'), 'url' => route('admin.live-chat.index')],
            ['label' => '#' . $conversation->id, 'url' => null],
        ],
    ])

    <div class="mb-3">
        <div class="lc-sound" id="lcSoundToggle" title="Click to mute/unmute">
            <i class="fas fa-volume-up" id="lcSoundIcon"></i>
            <span id="lcSoundText">Sound ON</span>
        </div>
    </div>

    <div class="lc-shell">
        <div class="lc-card">
            <div class="lc-box" id="lcAdminBox">
                @foreach($conversation->messages as $m)
                @php $payload = $m->toChatArray($conversation); $isAdmin = $m->sender === 'admin'; @endphp
                <div class="lc-row {{ $isAdmin ? 'admin' : '' }}" data-id="{{ $m->id }}">
                    <div class="lc-av {{ $isAdmin ? 'a' : 'v' }}">
                        @if($isAdmin && !empty($payload['avatar']))
                            <img src="{{ $payload['avatar'] }}" alt="{{ $payload['sender_name'] }}">
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                    <div class="lc-msg-wrap">
                        <div class="lc-who">
                            <span class="lc-name">{{ $payload['sender_name'] }}</span>
                            <span class="lc-badge {{ $isAdmin ? '' : 'customer' }}">{{ $payload['sender_title'] }}</span>
                        </div>
                        <div class="lc-bubble {{ $isAdmin ? 'a' : 'v' }}">
                            @if(!empty($payload['image']))
                                <img class="lc-img" src="{{ $payload['image'] }}" alt="chat image" onclick="window.lcZoom(this.src)">
                            @endif
                            @if(!empty($payload['message']))
                                {{ $payload['message'] }}
                            @endif
                        </div>
                        <div class="lc-meta">{{ optional($m->created_at)->format('d M, h:i A') }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            <form class="lc-reply" id="lcAdminForm" enctype="multipart/form-data">
                @csrf
                <textarea name="message" id="lcAdminInput" placeholder="রিপ্লাই লিখুন… (ইমেজ পেস্টও করা যাবে)" maxlength="2000" {{ $conversation->status === 'closed' ? 'disabled' : '' }}></textarea>
                <input type="file" id="lcAdminFile" accept="image/*" hidden {{ $conversation->status === 'closed' ? 'disabled' : '' }}>
                <div class="lc-preview" id="lcAdminPreview">
                    <img id="lcAdminPreviewImg" alt="preview">
                    <button type="button" id="lcAdminClearImg">ইমেজ সরান</button>
                </div>
                <div class="lc-tools">
                    <label class="lc-attach" for="lcAdminFile"><i class="fas fa-image"></i> ইমেজ আপলোড / পেস্ট</label>
                    <button type="submit" class="btn btn-primary" {{ $conversation->status === 'closed' ? 'disabled' : '' }}>
                        <i class="fas fa-paper-plane"></i> পাঠান
                    </button>
                </div>
            </form>
        </div>

        <aside class="lc-card lc-side">
            <h5><i class="fas fa-user"></i> ভিজিটর তথ্য</h5>
            <p><strong>নাম:</strong> {{ $conversation->visitor_name ?: '—' }}</p>
            <p><strong>ইমেইল:</strong> {{ $conversation->visitor_email ?: '—' }}</p>
            <p><strong>ফোন:</strong> {{ $conversation->visitor_phone ?: '—' }}</p>
            <p><strong>স্ট্যাটাস:</strong>
                @if($conversation->status === 'open')
                    <span class="badge badge-success">Open</span>
                @else
                    <span class="badge badge-secondary">Closed</span>
                @endif
            </p>
            <hr>
            @if($conversation->status === 'open')
                <a href="{{ route('admin.live-chat.close', $conversation->id) }}" class="btn btn-sm btn-warning btn-block mb-2"
                   onclick="return confirm('চ্যাট ক্লোজ করবেন?')">
                    <i class="fas fa-lock"></i> Close
                </a>
            @else
                <a href="{{ route('admin.live-chat.reopen', $conversation->id) }}" class="btn btn-sm btn-success btn-block mb-2">
                    <i class="fas fa-lock-open"></i> Reopen
                </a>
            @endif
            <a href="{{ route('admin.live-chat.destroy', $conversation->id) }}" class="btn btn-sm btn-danger btn-block mb-2"
               onclick="return confirm('চ্যাট ও সব ইমেজ মুছে ফেলবেন?')">
                <i class="fas fa-trash"></i> Delete
            </a>
            <a href="{{ route('admin.live-chat.index') }}" class="btn btn-sm btn-light btn-block">
                <i class="fas fa-arrow-left"></i> Inbox
            </a>
        </aside>
    </div>
</div>

<div class="lc-lightbox" id="lcLightbox" onclick="this.classList.remove('on')">
    <img src="" alt="preview">
</div>
@endsection

@section('scripts')
<script>
window.lcZoom = function(src){
    const box = document.getElementById('lcLightbox');
    box.querySelector('img').src = src;
    box.classList.add('on');
};
(function(){
    const box = document.getElementById('lcAdminBox');
    const form = document.getElementById('lcAdminForm');
    const input = document.getElementById('lcAdminInput');
    const fileInput = document.getElementById('lcAdminFile');
    const preview = document.getElementById('lcAdminPreview');
    const previewImg = document.getElementById('lcAdminPreviewImg');
    let pendingFile = null;
    let lastId = {{ (int) $lastId }};
    const pollUrl = @json(route('admin.live-chat.poll', $conversation->id));
    const replyUrl = @json(route('admin.live-chat.reply', $conversation->id));
    const csrf = @json(csrf_token());

    const notificationSound = new Audio(@json(asset_image('assets/images/ring.mp3')));
    notificationSound.loop = true;
    notificationSound.volume = 1.0;
    let isSoundEnabled = true;

    function stopRingtone() {
        if (!notificationSound.paused) {
            notificationSound.pause();
            notificationSound.currentTime = 0;
        }
    }
    function playRingtone() {
        if (!isSoundEnabled) return;
        notificationSound.play().catch(function () {});
    }

    document.getElementById('lcSoundToggle').addEventListener('click', function () {
        isSoundEnabled = !isSoundEnabled;
        const icon = document.getElementById('lcSoundIcon');
        const text = document.getElementById('lcSoundText');
        if (isSoundEnabled) {
            this.classList.remove('muted');
            icon.className = 'fas fa-volume-up';
            text.textContent = 'Sound ON';
        } else {
            this.classList.add('muted');
            icon.className = 'fas fa-volume-mute';
            text.textContent = 'Sound OFF';
            stopRingtone();
        }
    });

    input.addEventListener('focus', stopRingtone);
    input.addEventListener('click', stopRingtone);
    input.addEventListener('keydown', stopRingtone);

    function setPreview(file){
        pendingFile = file || null;
        if (!file) {
            preview.classList.remove('on');
            previewImg.src = '';
            fileInput.value = '';
            return;
        }
        previewImg.src = URL.createObjectURL(file);
        preview.classList.add('on');
    }
    fileInput.addEventListener('change', function(){
        if (this.files && this.files[0]) setPreview(this.files[0]);
    });
    document.getElementById('lcAdminClearImg').addEventListener('click', function(){ setPreview(null); });
    input.addEventListener('paste', function(e){
        const items = e.clipboardData && e.clipboardData.items;
        if (!items) return;
        for (let i = 0; i < items.length; i++) {
            if (items[i].type.indexOf('image') !== -1) {
                const file = items[i].getAsFile();
                if (file) {
                    e.preventDefault();
                    setPreview(file);
                }
            }
        }
    });

    function scrollBottom(){ box.scrollTop = box.scrollHeight; }
    scrollBottom();

    function escapeHtml(str){
        return String(str||'').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
    }

    function appendMsg(m, fromPoll){
        if (document.querySelector('[data-id="'+m.id+'"]')) return;
        const isAdmin = m.sender === 'admin';
        const name = m.sender_name || (isAdmin ? 'সাপোর্ট টিম' : 'কাস্টমার');
        const title = m.sender_title || (isAdmin ? 'অ্যাডমিন' : 'কাস্টমার');
        let avHtml = '<i class="fas fa-user"></i>';
        if (isAdmin && m.avatar) avHtml = '<img src="'+escapeHtml(m.avatar)+'" alt="'+escapeHtml(name)+'">';
        let bodyHtml = '';
        if (m.image) bodyHtml += '<img class="lc-img" src="'+escapeHtml(m.image)+'" alt="chat image" onclick="window.lcZoom(this.src)">';
        if (m.message) bodyHtml += escapeHtml(m.message);
        const row = document.createElement('div');
        row.className = 'lc-row' + (isAdmin ? ' admin' : '');
        row.setAttribute('data-id', m.id);
        row.innerHTML = '<div class="lc-av '+(isAdmin?'a':'v')+'">'+avHtml+'</div>'
            + '<div class="lc-msg-wrap">'
            + '<div class="lc-who"><span class="lc-name">'+escapeHtml(name)+'</span>'
            + '<span class="lc-badge '+(isAdmin?'':'customer')+'">'+escapeHtml(title)+'</span></div>'
            + '<div class="lc-bubble '+(isAdmin?'a':'v')+'">'+bodyHtml+'</div>'
            + '<div class="lc-meta">'+(m.created_at||'')+'</div></div>';
        box.appendChild(row);
        lastId = Math.max(lastId, m.id);
        scrollBottom();
        if (fromPoll && m.sender === 'visitor') playRingtone();
    }

    form.addEventListener('submit', async function(e){
        e.preventDefault();
        stopRingtone();
        const message = (input.value||'').trim();
        if(!message && !pendingFile) return;
        input.disabled = true;
        const fd = new FormData();
        fd.append('message', message);
        if (pendingFile) fd.append('image', pendingFile);
        try{
            const res = await fetch(replyUrl, {
                method:'POST',
                headers:{
                    'Accept':'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With':'XMLHttpRequest'
                },
                body: fd
            });
            const data = await res.json();
            if(data.ok && data.message){
                appendMsg(data.message, false);
                input.value = '';
                setPreview(null);
            } else {
                alert(data.message || 'পাঠানো যায়নি');
            }
        } finally {
            input.disabled = false;
            input.focus();
        }
    });

    setInterval(async function(){
        try{
            const res = await fetch(pollUrl + '?after_id=' + lastId, {headers:{'Accept':'application/json'}});
            const data = await res.json();
            (data.messages||[]).forEach(function (m) { appendMsg(m, true); });
        }catch(e){}
    }, 3000);

    document.addEventListener('click', function unlockOnce() {
        notificationSound.play().then(function () {
            notificationSound.pause();
            notificationSound.currentTime = 0;
        }).catch(function () {});
        document.removeEventListener('click', unlockOnce);
    });
})();
</script>
@endsection
