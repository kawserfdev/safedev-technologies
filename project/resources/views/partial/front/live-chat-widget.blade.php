{{-- Frontend Live Chat Widget --}}
@php
    $lcPrimary = '#fec418';
    $lcHover = '#e5ab00';
    $lcLight = '#ffd24c';
    $lcSoft = 'rgba(254,196,24,.14)';
    $lcShadow = 'rgba(30,30,30,.24)';
    $lcBgSoft = '#fffdf5';
    $lcRgb = '254, 196, 24';
@endphp
<style>
@import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap');
#lc-root{
  --lc-1: {{ $lcPrimary }};
  --lc-2: {{ $lcHover }};
  --lc-3: {{ $lcLight }};
  --lc-soft: {{ $lcSoft }};
  --lc-shadow: {{ $lcShadow }};
  --lc-bg: {{ $lcBgSoft }};
  --lc-rgb: {{ $lcRgb }};
  --lc-ink: #1e1e1e;
  --lc-muted: #5c5952;
  --lc-line: rgba(30, 30, 30, .12);
  position:fixed; right:20px; bottom:22px; z-index:99998;
  font-family:"Hind Siliguri",system-ui,sans-serif;
  display:flex; flex-direction:column; align-items:flex-end; gap:14px;
  box-sizing:border-box;
}
#lc-root *, #lc-root *::before, #lc-root *::after{ box-sizing:border-box; }
/* theme main.css gives every <button> position:absolute; left:75%; top:-61px */
#lc-root button{
  position:relative; left:auto; right:auto; top:auto; bottom:auto;
  line-height:1.2; letter-spacing:normal; text-transform:none; transition:transform .18s ease, background .18s ease;
}
#lc-launcher{
  display:flex; align-items:center; gap:12px; border:0 !important; background:transparent !important;
  cursor:pointer; padding:0 !important; margin:0 !important; max-width:min(460px, calc(100vw - 40px));
  box-shadow:none !important;
}
#lc-launcher-label{
  order:1;
  background:#fff; color:var(--lc-ink);
  border:1px solid var(--lc-line);
  box-shadow:0 12px 30px rgba(15,40,50,.14);
  border-radius:16px; padding:12px 16px; text-align:right;
  font-size:14px; font-weight:700; line-height:1.35;
  animation: lcPulse 2.4s ease-in-out infinite;
}
#lc-root.is-open #lc-launcher-label{ display:none !important; }
@media (max-width: 991px){ #lc-launcher-label{ display:none !important; } }
#lc-launcher-label small{
  display:block; font-size:11px; font-weight:500; color:var(--lc-muted); margin-top:2px;
}
#lc-toggle{
  order:2;
  width:74px; height:74px; border:0 !important; border-radius:50%;
  background:linear-gradient(145deg, var(--lc-3), var(--lc-1) 55%, var(--lc-2)) !important;
  color:#1e1e1e !important; box-shadow:0 14px 34px var(--lc-shadow), inset 0 1px 0 rgba(255,255,255,.35);
  cursor:pointer; font-size:30px;
  display:flex; align-items:center; justify-content:center;
  position:relative; flex-shrink:0;
  transition: transform .18s ease;
}
#lc-toggle:hover{ transform: scale(1.05); }
#lc-toggle::after{
  content:""; position:absolute; inset:-6px; border-radius:50%;
  border:2px solid rgba(var(--lc-rgb), .35); animation: lcRing 2s ease-out infinite; pointer-events:none;
}
@keyframes lcRing{
  0%{ transform:scale(.85); opacity:.8 }
  100%{ transform:scale(1.25); opacity:0 }
}
@keyframes lcPulse{
  0%,100%{ transform:translateY(0) }
  50%{ transform:translateY(-3px) }
}
#lc-badge{
  display:none; position:absolute; top:2px; right:2px; min-width:20px; height:20px; padding:0 6px;
  border-radius:999px; background:#ef4444; color:#fff; font-size:11px; font-weight:700;
  align-items:center; justify-content:center; border:2px solid #fff; z-index:2;
}
#lc-badge.on{ display:inline-flex; }
#lc-panel{
  display:none; flex-direction:column;
  width:min(390px, calc(100vw - 28px)); height:560px;
  background:#fff; border-radius:22px; overflow:hidden;
  box-shadow:0 24px 60px rgba(15,40,50,.28);
  border:1px solid var(--lc-line);
}
#lc-panel.open{ display:flex; animation:lcIn .22s ease; }
@keyframes lcIn{ from{ opacity:0; transform:translateY(12px) scale(.98) } to{ opacity:1; transform:none } }
#lc-root .lc-h{
  background:linear-gradient(135deg, #141414, #1e1e1e 60%, #2b2619) !important;
  color:#fff; padding:16px 18px; display:flex; justify-content:space-between; align-items:center; gap:10px;
  margin:0 !important;
}
#lc-root .lc-h__left{ display:flex; align-items:center; gap:12px; }
#lc-root .lc-h__av{
  width:44px; height:44px; border-radius:14px; background:rgba(254,196,24,.18); color:#fec418;
  display:flex; align-items:center; justify-content:center; font-size:18px;
  border:1px solid rgba(254,196,24,.35); flex-shrink:0;
}
#lc-root .lc-h strong{ display:block; font-size:16px; font-weight:700; color:#fff !important; margin:0; }
#lc-root .lc-online{
  display:inline-flex; align-items:center; gap:6px; margin-top:4px;
  font-size:11px; background:rgba(255,255,255,.16); padding:3px 8px; border-radius:999px; color:#fff;
}
#lc-root .lc-online i{ width:7px; height:7px; border-radius:50%; background:#4ade80; display:inline-block; }
#lc-root .lc-x{
  background:rgba(255,255,255,.14) !important; border:0 !important; color:#fff !important;
  width:34px; height:34px; border-radius:10px; font-size:20px; cursor:pointer; line-height:1;
  padding:0 !important; margin:0 !important; flex-shrink:0;
}
#lc-root .lc-b{
  flex:1; overflow-y:auto; padding:16px; min-height:0;
  background:
    radial-gradient(circle at top right, rgba(var(--lc-rgb), .10), transparent 42%),
    linear-gradient(180deg, #f8fafc, var(--lc-bg));
}
#lc-root .lc-row{
  display:flex; gap:8px; align-items:flex-end; margin-bottom:14px;
}
#lc-root .lc-row.user{ flex-direction:row-reverse; }
#lc-root .lc-av{
  width:36px; height:36px; border-radius:50%; overflow:hidden; flex-shrink:0;
  display:inline-flex; align-items:center; justify-content:center;
  background:var(--lc-1); color:#fff; font-size:13px;
  border:2px solid #fff; box-shadow:0 4px 10px rgba(15,23,42,.12);
}
#lc-root .lc-av.admin{ background:linear-gradient(135deg,#2b2b2b,#1e1e1e); color:#fec418; }
#lc-root .lc-av.bot{ background:#64748b; }
#lc-root .lc-av img{ width:100%; height:100%; object-fit:cover; display:block; }
#lc-root .lc-msg-wrap{ max-width:min(280px, 78%); display:flex; flex-direction:column; width:fit-content; }
#lc-root .lc-row.user .lc-msg-wrap{ align-items:flex-end; margin-left:auto; }
#lc-root .lc-row:not(.user) .lc-msg-wrap{ align-items:flex-start; margin-right:auto; }
#lc-root .lc-who{ display:flex; align-items:center; gap:6px; margin:0 2px 5px; flex-wrap:wrap; width:fit-content; max-width:100%; }
#lc-root .lc-row.user .lc-who{ flex-direction:row-reverse; }
#lc-root .lc-name{
  font-size:12px; font-weight:700; color:#0f172a; line-height:1.2;
}
#lc-root .lc-badge{
  display:inline-flex; align-items:center; padding:2px 8px; border-radius:999px;
  font-size:10px; font-weight:700;
  background:linear-gradient(135deg,#eef2ff,#e0e7ff); color:#4338ca; border:1px solid #c7d2fe;
}
#lc-root .lc-badge.customer{
  background:linear-gradient(135deg,#ecfdf5,#d1fae5); color:#047857; border-color:#a7f3d0;
}
#lc-root .lc-m{
  padding:8px 12px; border-radius:14px;
  font-size:13.5px; line-height:1.4; white-space:pre-wrap; word-break:break-word;
  box-shadow:0 6px 14px rgba(15,23,42,.06);
  width:max-content; max-width:min(240px, 72vw); display:inline-block;
}
#lc-root .lc-m.bot, #lc-root .lc-m.admin{
  background:#fff; color:var(--lc-ink); border:1px solid var(--lc-line); border-bottom-left-radius:5px;
}
#lc-root .lc-m.user{
  background:linear-gradient(135deg, var(--lc-3), var(--lc-1)); color:#1e1e1e;
  border-bottom-right-radius:5px;
}
#lc-root .lc-m .t{ display:none; }
#lc-root .lc-time{
  display:block; font-size:10px; color:#94a3b8; margin-top:3px; padding:0 2px; width:max-content;
}
#lc-root .lc-row.user .lc-time{ margin-left:auto; text-align:right; }
#lc-root .lc-chat-img{
  display:block; max-width:min(200px,65vw); border-radius:12px; margin:0 0 6px; cursor:zoom-in;
}
#lc-root .lc-sound-btn{
  border:0; background:rgba(255,255,255,.18); color:#fff; border-radius:999px;
  padding:4px 10px; font-size:11px; font-weight:700; cursor:pointer;
  display:inline-flex; align-items:center; gap:5px; margin-top:6px;
}
#lc-root .lc-sound-btn.muted{ background:rgba(239,68,68,.25); }

/* Start form — isolated from site CSS */
#lc-root .lc-start{
  padding:14px 16px 16px; background:#fff; border-top:1px solid #eef2f7; flex-shrink:0;
}
#lc-root .lc-start__title{
  font-size:14px; font-weight:700; color:#0f172a; margin:0 0 4px;
}
#lc-root .lc-start__sub{ font-size:12px; color:var(--lc-muted); margin:0 0 12px; line-height:1.45; }
#lc-root .lc-field{ margin:0 0 12px; width:100%; }
#lc-root .lc-field label{
  display:block; font-size:12px; font-weight:600; color:#334155; margin:0 0 6px !important;
  float:none !important; width:auto !important; position:static !important;
}
#lc-root .lc-field label span{ color:#ef4444; }
#lc-root .lc-input-wrap{
  position:relative; width:100%; display:block;
}
#lc-root .lc-input-wrap > i{
  position:absolute; left:14px; top:50%; transform:translateY(-50%);
  color:#94a3b8; font-size:13px; z-index:2; pointer-events:none; line-height:1;
}
#lc-root .lc-start input[type="text"],
#lc-root .lc-start input[type="tel"],
#lc-root .lc-f input[type="text"]{
  display:block !important;
  width:100% !important;
  max-width:100% !important;
  height:46px !important;
  min-height:46px !important;
  margin:0 !important;
  border:1px solid #e2e8f0 !important;
  border-radius:12px !important;
  padding:0 14px 0 40px !important;
  outline:0 !important;
  font-size:14px !important;
  line-height:46px !important;
  background:#f8fafc !important;
  font-family:inherit !important;
  color:#0f172a !important;
  box-shadow:none !important;
  float:none !important;
}
#lc-root .lc-start input[type="text"]:focus,
#lc-root .lc-start input[type="tel"]:focus,
#lc-root .lc-f input[type="text"]:focus{
  border-color:var(--lc-1) !important;
  background:#fff !important;
  box-shadow:0 0 0 3px rgba(var(--lc-rgb), .14) !important;
}
#lc-root input[type="file"]{
  position:absolute !important;
  width:1px !important;
  height:1px !important;
  padding:0 !important;
  margin:-1px !important;
  overflow:hidden !important;
  clip:rect(0,0,0,0) !important;
  border:0 !important;
  opacity:0 !important;
  pointer-events:none !important;
}
#lc-root .lc-err{
  display:none; background:#fef2f2; color:#b91c1c; border:1px solid #fecaca;
  border-radius:10px; padding:8px 10px; font-size:12px; margin:0 0 10px;
}
#lc-root .lc-err.on{ display:block; }
#lc-root .lc-start-btn{
  display:flex !important; align-items:center; justify-content:center; gap:8px;
  width:100% !important; border:0 !important; border-radius:12px !important;
  height:46px !important; cursor:pointer; font-weight:700; font-size:14px; font-family:inherit;
  background:linear-gradient(135deg, var(--lc-3), var(--lc-1)) !important;
  color:#1e1e1e !important; box-shadow:0 10px 22px var(--lc-shadow);
  margin:0 !important; padding:0 14px !important; float:none !important;
}
#lc-root .lc-f{
  display:none; flex-direction:column; gap:8px; padding:10px 12px 12px; border-top:1px solid #eef2f7; background:#fff;
  flex-shrink:0; margin:0 !important; position:relative;
}
#lc-root .lc-f.open{ display:flex !important; }
#lc-root .lc-f-row{
  display:flex !important; gap:8px; align-items:center; width:100%;
  position:relative;
}
#lc-root .lc-f .lc-input-wrap{
  flex:1 1 auto; min-width:0; position:relative; display:block !important;
}
#lc-root .lc-f input[type="text"]{
  padding:0 16px !important;
  border-radius:999px !important;
}
#lc-root .lc-f .lc-send,
#lc-root .lc-f .lc-attach-btn{
  border:0 !important;
  width:44px !important;
  height:44px !important;
  min-width:44px !important;
  max-width:44px !important;
  border-radius:50% !important;
  color:#fff !important;
  cursor:pointer;
  font-size:15px;
  flex:0 0 44px !important;
  display:inline-flex !important;
  align-items:center;
  justify-content:center;
  margin:0 !important;
  padding:0 !important;
  line-height:1 !important;
  float:none !important;
}
#lc-root .lc-f .lc-send{
  background:linear-gradient(135deg, var(--lc-3), var(--lc-1)) !important;
  color:#1e1e1e !important;
  box-shadow:0 8px 18px var(--lc-shadow);
}
#lc-root .lc-f .lc-attach-btn{
  background:#1e1e1e !important;
}
#lc-root .lc-img-preview{
  display:none; align-items:center; gap:8px; padding:6px 8px; background:#f8fafc; border-radius:10px; border:1px dashed #cbd5e1;
}
#lc-root .lc-img-preview.on{ display:flex !important; }
#lc-root .lc-img-preview img{ width:52px; height:52px; object-fit:cover; border-radius:8px; }
#lc-root .lc-img-preview button{
  border:0; background:#fee2e2; color:#b91c1c; border-radius:8px; padding:5px 8px; font-size:11px; cursor:pointer;
}
/* below 1200px the theme shows a fixed 62px bottom tab bar (.app-tabbar) */
@media (max-width:1199px){
  #lc-root{ bottom:calc(78px + env(safe-area-inset-bottom)); }
  #lc-panel{ height:min(calc(100vh - 190px), 580px); height:min(calc(100dvh - 190px), 580px); }
  #totop{ bottom:calc(166px + env(safe-area-inset-bottom)) !important; }
  #lc-root.is-open ~ #totop, body:has(#lc-root.is-open) #totop{ display:none !important; }
}
@media (max-width:560px){
  #lc-root{ right:12px; }
  #lc-launcher-label{ font-size:12.5px; padding:10px 12px; max-width:170px; }
  #lc-toggle{ width:60px; height:60px; font-size:24px; }
  #totop{ bottom:calc(156px + env(safe-area-inset-bottom)) !important; }
}
</style>

<div id="lc-root" aria-live="polite">
  <div id="lc-panel" role="dialog" aria-label="Live Chat">
    <div class="lc-h">
      <div class="lc-h__left">
        <div class="lc-h__av"><i class="fas fa-headset"></i></div>
        <div>
          <strong>Live Support</strong>
          <div class="lc-online"><i></i> Support team online</div>
          <button type="button" class="lc-sound-btn" id="lc-sound-btn" title="Sound on/off">
            <i class="fas fa-volume-up" id="lc-sound-icon"></i>
            <span id="lc-sound-text">Sound on</span>
          </button>
        </div>
      </div>
      <button type="button" class="lc-x" id="lc-close" aria-label="Close">&times;</button>
    </div>
    <div class="lc-b" id="lc-body"></div>
    <div class="lc-start" id="lc-start">
      <div class="lc-start__title">Start chat</div>
      <div class="lc-start__sub">Enter your name and mobile number to get support.</div>
      <div class="lc-err" id="lc-err"></div>
      <div class="lc-field">
        <label for="lc-name">Name <span>*</span></label>
        <div class="lc-input-wrap">
          <i class="fas fa-user"></i>
          <input type="text" id="lc-name" placeholder="Your full name" maxlength="120" autocomplete="name" required>
        </div>
      </div>
      <div class="lc-field">
        <label for="lc-phone">Mobile number <span>*</span></label>
        <div class="lc-input-wrap">
          <i class="fas fa-phone"></i>
          <input type="text" id="lc-phone" placeholder="01XXXXXXXXX" maxlength="20" inputmode="tel" autocomplete="tel" required>
        </div>
      </div>
      <button type="button" class="lc-start-btn" id="lc-start-btn"><i class="fas fa-comments"></i> Start chat</button>
    </div>
    <form class="lc-f" id="lc-form">
      <div class="lc-img-preview" id="lc-img-preview">
        <img id="lc-img-preview-el" alt="preview">
        <button type="button" id="lc-img-clear">Remove</button>
      </div>
      <div class="lc-f-row">
        <button type="button" class="lc-attach-btn" id="lc-attach-btn" title="Upload image">
          <i class="fas fa-image"></i>
        </button>
        <input type="file" id="lc-file" accept="image/*" tabindex="-1" aria-hidden="true">
        <div class="lc-input-wrap">
          <input type="text" id="lc-input" maxlength="2000" placeholder="Type a message…" autocomplete="off">
        </div>
        <button type="submit" class="lc-send" title="Send"><i class="fas fa-paper-plane"></i></button>
      </div>
    </form>
  </div>

  <button type="button" id="lc-launcher" title="Live Support" aria-label="Open live chat">
    <span id="lc-launcher-label">
      Click here for support
      <small>We reply live</small>
    </span>
    <span id="lc-toggle">
      <i class="fas fa-headset"></i>
      <span id="lc-badge">0</span>
    </span>
  </button>
</div>

<script>
(function(){
  const panel = document.getElementById('lc-panel');
  const body = document.getElementById('lc-body');
  const form = document.getElementById('lc-form');
  const startBox = document.getElementById('lc-start');
  const input = document.getElementById('lc-input');
  const badge = document.getElementById('lc-badge');
  const errBox = document.getElementById('lc-err');
  const nameEl = document.getElementById('lc-name');
  const phoneEl = document.getElementById('lc-phone');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const urls = {
    boot: @json(route('frontend.live-chat.bootstrap')),
    send: @json(route('frontend.live-chat.send')),
    poll: @json(route('frontend.live-chat.poll')),
  };
  let lastId = 0;
  let started = false;
  let unread = 0;
  let visitor = {name:'', phone:''};
  let pendingFile = null;

  // same ringtone as ticket chat
  const notificationSound = new Audio(@json(asset_image('assets/images/ring.mp3')));
  notificationSound.loop = true;
  notificationSound.volume = 1.0;
  let isSoundEnabled = true;

  const fileInput = document.getElementById('lc-file');
  const imgPreview = document.getElementById('lc-img-preview');
  const imgPreviewEl = document.getElementById('lc-img-preview-el');
  const soundBtn = document.getElementById('lc-sound-btn');
  const soundIcon = document.getElementById('lc-sound-icon');
  const soundText = document.getElementById('lc-sound-text');

  function setPreview(file){
    pendingFile = file || null;
    if (!file) {
      imgPreview.classList.remove('on');
      imgPreviewEl.src = '';
      fileInput.value = '';
      return;
    }
    imgPreviewEl.src = URL.createObjectURL(file);
    imgPreview.classList.add('on');
  }
  fileInput.addEventListener('change', function(){
    if (this.files && this.files[0]) setPreview(this.files[0]);
  });
  document.getElementById('lc-attach-btn').addEventListener('click', function(){
    fileInput.click();
  });
  document.getElementById('lc-img-clear').addEventListener('click', function(){ setPreview(null); });
  input.addEventListener('paste', function(e){
    const items = e.clipboardData && e.clipboardData.items;
    if (!items) return;
    for (let i = 0; i < items.length; i++) {
      if (items[i].type.indexOf('image') !== -1) {
        const file = items[i].getAsFile();
        if (file) { e.preventDefault(); setPreview(file); }
      }
    }
  });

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

  soundBtn.addEventListener('click', function(e){
    e.stopPropagation();
    isSoundEnabled = !isSoundEnabled;
    if (isSoundEnabled) {
      soundBtn.classList.remove('muted');
      soundIcon.className = 'fas fa-volume-up';
      soundText.textContent = 'Sound on';
    } else {
      soundBtn.classList.add('muted');
      soundIcon.className = 'fas fa-volume-mute';
      soundText.textContent = 'Sound off';
      stopRingtone();
    }
  });

  function showErr(msg){
    errBox.textContent = msg;
    errBox.classList.add('on');
  }
  function clearErr(){ errBox.classList.remove('on'); errBox.textContent = ''; }

  function normalizePhone(p){
    return String(p||'').replace(/[^\d+]/g,'').trim();
  }
  function validPhone(p){
    const d = normalizePhone(p).replace(/^\+88/, '');
    return /^(01\d{9}|8801\d{9})$/.test(d) || (/^\d{10,14}$/.test(d));
  }

  function addMsg(text, who, meta, opts){
    opts = opts || {};
    const name = opts.name || (who === 'user' ? (visitor.name || 'You') : (who === 'admin' ? 'Support' : 'Support'));
    const title = opts.title || (who === 'user' ? 'Customer' : (who === 'admin' ? 'Admin' : 'System'));
    const row = document.createElement('div');
    row.className = 'lc-row ' + (who === 'user' ? 'user' : 'other');

    let avInner = '<i class="fas fa-user"></i>';
    let avClass = 'lc-av';
    if (who === 'admin' && opts.avatar) {
      avInner = '<img src="'+opts.avatar+'" alt="">';
      avClass += ' admin';
    } else if (who === 'admin') {
      avClass += ' admin';
      avInner = '<i class="fas fa-headset"></i>';
    } else if (who === 'bot') {
      avClass += ' bot';
      avInner = '<i class="fas fa-robot"></i>';
    } else {
      avClass += ' user';
    }

    const bubble = document.createElement('div');
    bubble.className = 'lc-m ' + who;
    if (opts.image) {
      const img = document.createElement('img');
      img.className = 'lc-chat-img';
      img.src = opts.image;
      img.alt = 'chat image';
      img.onclick = function(){ window.open(opts.image, '_blank'); };
      bubble.appendChild(img);
    }
    if (text) {
      const span = document.createElement('span');
      span.textContent = text;
      bubble.appendChild(span);
    }

    const badgeClass = 'lc-badge' + (who === 'user' ? ' customer' : '');
    row.innerHTML = '<div class="'+avClass+'">'+avInner+'</div><div class="lc-msg-wrap"><div class="lc-who"><span class="lc-name"></span><span class="'+badgeClass+'"></span></div></div>';
    row.querySelector('.lc-name').textContent = name;
    row.querySelector('.lc-badge').textContent = title;
    const wrap = row.querySelector('.lc-msg-wrap');
    wrap.appendChild(bubble);
    if (meta) {
      const time = document.createElement('div');
      time.className = 'lc-time';
      time.textContent = meta;
      wrap.appendChild(time);
    }
    body.appendChild(row);
    body.scrollTop = body.scrollHeight;
  }

  function showChatUI(){
    startBox.style.display = 'none';
    form.classList.add('open');
    started = true;
  }

  function appendIncoming(m){
    if (!m || !m.id) return;
    if (m.id <= lastId) return;
    lastId = Math.max(lastId, m.id);
    const who = m.sender === 'admin' ? 'admin' : (m.sender === 'visitor' ? 'user' : 'bot');
    addMsg(m.message, who, m.created_at || '', {
      name: m.sender_name,
      title: m.sender_title,
      avatar: m.avatar || null,
      image: m.image || null
    });
    if (who === 'admin') {
      playRingtone();
      if (!panel.classList.contains('open')) {
        unread++;
        badge.textContent = String(unread);
        badge.classList.add('on');
      }
    }
  }

  async function boot(){
    try{
      const res = await fetch(urls.boot, {headers:{'Accept':'application/json'}, credentials:'same-origin'});
      const data = await res.json();
      body.innerHTML = '';
      if (data.welcome) addMsg(data.welcome, 'bot', '', {name: 'Support', title: 'System'});
      (data.messages||[]).forEach(function(m){
        lastId = Math.max(lastId, m.id||0);
        const who = m.sender === 'admin' ? 'admin' : 'user';
        addMsg(m.message, who, m.created_at||'', {
          name: m.sender_name,
          title: m.sender_title,
          avatar: m.avatar || null,
          image: m.image || null
        });
      });
      if (data.visitor_name) { nameEl.value = data.visitor_name; visitor.name = data.visitor_name; }
      if (data.visitor_phone) { phoneEl.value = data.visitor_phone; visitor.phone = data.visitor_phone; }
      if ((data.messages||[]).length && data.visitor_name && data.visitor_phone) {
        showChatUI();
      }
    }catch(e){}
  }

  const root = document.getElementById('lc-root');
  function setPanelOpen(open){
    if (open) {
      panel.classList.add('open');
      root.classList.add('is-open');
      unread = 0;
      badge.classList.remove('on');
      stopRingtone();
      if (started) input.focus();
      else nameEl.focus();
    } else {
      panel.classList.remove('open');
      root.classList.remove('is-open');
    }
  }
  function openPanel(){ setPanelOpen(true); }

  document.getElementById('lc-launcher').addEventListener('click', function(){
    if (panel.classList.contains('open')) setPanelOpen(false);
    else openPanel();
  });
  document.getElementById('lc-close').addEventListener('click', function(e){
    e.stopPropagation();
    setPanelOpen(false);
  });

  input.addEventListener('focus', stopRingtone);
  input.addEventListener('click', stopRingtone);
  input.addEventListener('keydown', stopRingtone);

  document.getElementById('lc-start-btn').addEventListener('click', function(){
    clearErr();
    const name = (nameEl.value||'').trim();
    const phone = (phoneEl.value||'').trim();
    if (!name) { showErr('Please enter your name.'); nameEl.focus(); return; }
    if (!phone) { showErr('Please enter your mobile number.'); phoneEl.focus(); return; }
    if (!validPhone(phone)) { showErr('Enter a valid mobile number (e.g. 01XXXXXXXXX).'); phoneEl.focus(); return; }
    visitor.name = name;
    visitor.phone = normalizePhone(phone);
    showChatUI();
    addMsg('Thank you, ' + name + '! Now type your question — our team will reply.', 'bot', '', {name: 'Support', title: 'System'});
    input.focus();
  });

  form.addEventListener('submit', async function(e){
    e.preventDefault();
    stopRingtone();
    if (!started) {
      showErr('Please start the chat with your name and mobile number first.');
      return;
    }
    const message = (input.value||'').trim();
    if (!message && !pendingFile) return;

    const localPreview = pendingFile ? URL.createObjectURL(pendingFile) : null;
    addMsg(message, 'user', '', {
      name: visitor.name || 'You',
      title: 'Customer',
      image: localPreview
    });
    input.value = '';
    const fileToSend = pendingFile;
    setPreview(null);

    try{
      const fd = new FormData();
      fd.append('message', message);
      fd.append('visitor_name', visitor.name);
      fd.append('visitor_phone', visitor.phone);
      if (fileToSend) fd.append('image', fileToSend);

      const res = await fetch(urls.send, {
        method:'POST',
        headers:{
          'Accept':'application/json',
          'X-CSRF-TOKEN': csrf
        },
        credentials:'same-origin',
        body: fd
      });
      const data = await res.json();
      if (!res.ok) {
        const msg = data.message || (data.errors && Object.values(data.errors)[0]?.[0]) || 'Message could not be sent.';
        addMsg(msg, 'bot', '', {name:'Support', title:'System'});
        return;
      }
      if (data.message && data.message.id) lastId = Math.max(lastId, data.message.id);
    }catch(err){
      addMsg('Message could not be sent. Please try again.', 'bot', '', {name:'Support', title:'System'});
    }
  });

  setInterval(async function(){
    if (!started) return;
    try{
      const res = await fetch(urls.poll + '?after_id=' + lastId, {
        headers:{'Accept':'application/json'},
        credentials:'same-origin'
      });
      const data = await res.json();
      (data.messages||[]).forEach(function(m){
        if (m.sender === 'visitor') {
          if (m.id > lastId) lastId = m.id;
          return;
        }
        appendIncoming(m);
      });
    }catch(e){}
  }, 3000);

  // unlock browser autoplay
  document.addEventListener('click', function unlockOnce() {
    notificationSound.play().then(function () {
      notificationSound.pause();
      notificationSound.currentTime = 0;
    }).catch(function () {});
    document.removeEventListener('click', unlockOnce);
  });

  boot();
})();
</script>
