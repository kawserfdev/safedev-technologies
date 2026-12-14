@extends('layouts.admin')

@section('styles')
@include('admin.partials.frontend-setup-styles')
<style>
.rg-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}

.rg-stat {
    background: var(--adm-card);
    border: 1px solid var(--adm-border);
    border-radius: 14px;
    padding: 14px 16px;
    box-shadow: var(--adm-shadow);
}

.rg-stat span {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--adm-muted);
    margin-bottom: 4px;
}

.rg-stat strong {
    font-size: 1.45rem;
    font-weight: 700;
    color: #1e1e1e;
}

.rg-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    background: var(--adm-card);
    border: 1px solid var(--adm-border);
    border-radius: 14px;
    box-shadow: var(--adm-shadow);
    margin-bottom: 20px;
}

.rg-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.rg-tab {
    border: 1px solid var(--adm-border);
    background: #fff;
    color: #334155;
    border-radius: 999px;
    padding: 7px 14px;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.15s, color 0.15s, border-color 0.15s;
}

.rg-tab:hover {
    background: #fef9e7;
    border-color: #f5d061;
    color: #1e1e1e;
}

.rg-tab.is-active {
    background: #fec418;
    border-color: #fec418;
    color: #1e1e1e;
}

.rg-search-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    width: 100%;
    padding-top: 10px;
    border-top: 1px solid #f1f5f9;
}

.rg-search {
    position: relative;
    flex: 1 1 280px;
    min-width: 220px;
}

.rg-search i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--adm-muted);
    font-size: 0.85rem;
    pointer-events: none;
    z-index: 2;
}

.rg-search input {
    width: 100% !important;
    height: 40px !important;
    padding: 0 14px 0 38px !important;
    border: 1px solid var(--adm-border) !important;
    border-radius: 10px !important;
    font-size: 0.84rem !important;
    color: #1e1e1e !important;
    background: #fff !important;
    margin: 0 !important;
}

.rg-search input:focus,
.rg-method-filter:focus {
    outline: none;
    border-color: #fec418 !important;
    box-shadow: 0 0 0 3px rgba(254, 196, 24, 0.22);
}

.rg-method-filter {
    width: auto !important;
    flex: 0 0 160px;
    height: 40px !important;
    padding: 0 12px !important;
    border: 1px solid var(--adm-border) !important;
    border-radius: 10px !important;
    font-size: 0.82rem !important;
    font-weight: 600 !important;
    color: #1e1e1e !important;
    background: #fff !important;
    margin: 0 !important;
}

.rg-section-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 14px;
    padding: 18px 20px;
}

.rg-sec-card {
    border: 1px solid var(--adm-border);
    border-radius: 12px;
    padding: 16px;
    background: #fff;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.rg-sec-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}

.rg-sec-head h4 {
    margin: 0;
    font-size: 0.92rem;
    font-weight: 700;
    color: #1e1e1e;
}

.rg-sec-meta {
    margin: 0;
    font-size: 0.8rem;
    color: var(--adm-muted);
    line-height: 1.5;
}

.rg-sec-where {
    margin: 0;
    font-size: 0.76rem;
    color: #946600;
    font-weight: 600;
}

.rg-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.rg-path-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 8px;
    background: #f7f5ef;
    border: 1px solid #ebe7dc;
    color: #1e1e1e;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 0.76rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s, border-color 0.15s;
}

.rg-path-chip:hover {
    background: #fef9e7;
    border-color: #fec418;
}

.rg-path-chip i {
    color: #946600;
    font-size: 0.72rem;
}

.rg-edit-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 8px;
    background: #1e1e1e;
    color: #fff !important;
    font-size: 0.74rem;
    font-weight: 700;
    text-decoration: none !important;
    white-space: nowrap;
}

.rg-edit-link:hover {
    background: #fec418;
    color: #1e1e1e !important;
}

.rg-table-wrap {
    overflow-x: auto;
}

.rg-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.82rem;
}

.rg-table thead th {
    padding: 12px 16px;
    text-align: left;
    font-size: 0.73rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--adm-muted);
    background: #faf9f5;
    border-bottom: 1px solid var(--adm-border);
    white-space: nowrap;
}

.rg-table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    color: #1e1e1e;
}

.rg-table tbody tr:hover td {
    background: #fffdf5;
}

.rg-method {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 700;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    background: #fef9e7;
    color: #946600;
    border: 1px solid #faecc0;
    white-space: nowrap;
}

.rg-method--post {
    background: #ecfdf3;
    color: #15803d;
    border-color: #bbf7d0;
}

.rg-method--put {
    background: #fffbeb;
    color: #b45309;
    border-color: #fde68a;
}

.rg-method--delete {
    background: #fef2f2;
    color: #dc2626;
    border-color: #fecaca;
}

.rg-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 0.79rem;
    font-weight: 600;
    color: #1e1e1e;
    word-break: break-all;
}

.rg-route-name {
    display: inline-block;
    margin-top: 3px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 0.72rem;
    color: #64748b;
}

.rg-group-badge {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 0.71rem;
    font-weight: 700;
    background: #f1f5f9;
    color: #334155;
    white-space: nowrap;
}

.rg-actions {
    display: inline-flex;
    gap: 6px;
    align-items: center;
}

.rg-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 8px;
    border: 1px solid var(--adm-border);
    background: #fff;
    color: #1e1e1e !important;
    font-size: 0.74rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none !important;
    white-space: nowrap;
}

.rg-btn:hover {
    border-color: #fec418;
    background: #fef9e7;
}

.rg-toast {
    position: fixed;
    right: 22px;
    bottom: 22px;
    z-index: 9999;
    background: #1e1e1e;
    color: #fec418;
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 700;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
    display: none;
}

.rg-empty {
    padding: 32px 20px;
    text-align: center;
    color: var(--adm-muted);
    font-size: 0.88rem;
    display: none;
}
</style>
@endsection

@section('content')
<div class="content-area adm-pro">
    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-route',
        'title' => 'রাউট, পেজ ও এন্ডপয়েন্ট গাইড',
        'subtitle' => 'হোমপেজ ডিজাইন, মেনু লিংক ও পেজ সেটআপে কোন URL পাথ বা এন্ডপয়েন্ট ব্যবহার করবেন তার সম্পূর্ণ তালিকা',
        'breadcrumbs' => [
            ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
            ['label' => 'রাউট ও পেজ গাইড', 'url' => null],
        ],
    ])

    @include('admin.partials.frontend-setup-nav')

    <div class="rg-stats">
        <div class="rg-stat">
            <span>মোট রাউট</span>
            <strong>{{ $counts['all'] }}</strong>
        </div>
        <div class="rg-stat">
            <span>ফ্রন্টএন্ড ও পাবলিক</span>
            <strong>{{ $counts['frontend'] }}</strong>
        </div>
        <div class="rg-stat">
            <span>ক্লায়েন্ট পোর্টাল (/user)</span>
            <strong>{{ $counts['user'] }}</strong>
        </div>
        <div class="rg-stat">
            <span>চেকআউট ও পেমেন্ট</span>
            <strong>{{ $counts['payment'] }}</strong>
        </div>
        <div class="rg-stat">
            <span>অ্যাডমিন প্যানেল (/admin)</span>
            <strong>{{ $counts['admin'] }}</strong>
        </div>
        <div class="rg-stat">
            <span>API এন্ডপয়েন্ট (/api)</span>
            <strong>{{ $counts['api'] }}</strong>
        </div>
    </div>

    <div class="rg-toolbar">
        <div class="rg-tabs" role="tablist" aria-label="Route Guide Tabs">
            <button type="button" class="rg-tab is-active" data-view="guide">হোমপেজ ও পেজ সেটআপ গাইড</button>
            <button type="button" class="rg-tab" data-view="routes" data-group="all">সব লাইভ রাউট ({{ $counts['all'] }})</button>
            <button type="button" class="rg-tab" data-view="routes" data-group="frontend">Frontend ({{ $counts['frontend'] }})</button>
            <button type="button" class="rg-tab" data-view="routes" data-group="user">Client Portal ({{ $counts['user'] }})</button>
            <button type="button" class="rg-tab" data-view="routes" data-group="payment">Payment ({{ $counts['payment'] }})</button>
            <button type="button" class="rg-tab" data-view="routes" data-group="admin">Admin ({{ $counts['admin'] }})</button>
            <button type="button" class="rg-tab" data-view="routes" data-group="api">API ({{ $counts['api'] }})</button>
        </div>

        <div class="rg-search-wrap">
            <div class="rg-search">
                <i class="fas fa-search"></i>
                <input type="text" id="rgSearchInput" placeholder="URL path, route name বা বিবরণ লিখুন... (যেমন /service, /pay)" aria-label="Search routes">
            </div>
            <select id="rgMethodFilter" class="rg-method-filter" aria-label="Filter by HTTP method">
                <option value="">All Methods</option>
                <option value="GET">GET</option>
                <option value="POST">POST</option>
                <option value="PUT">PUT</option>
                <option value="DELETE">DELETE</option>
            </select>
        </div>
    </div>

    {{-- View 1: Curated Homepage & Page Setup Guide --}}
    <div id="rgGuidePane">
        <div class="fe-card mb-4">
            <div class="fe-card__head">
                <h3 style="margin:0;font-size:1rem;font-weight:700;color:#1e1e1e;">
                    <i class="fas fa-home mr-2" style="color:#946600;"></i>
                    ১. হোমপেজ ডিজাইনের কোন সেকশনে কোন URL পাথ ব্যবহার করবেন
                </h3>
                <a href="{{ route('admin.inqord-home.edit') }}" class="rg-edit-link">
                    <i class="fas fa-pen"></i> হোমপেজ ডিজাইন খুলুন
                </a>
            </div>
            <div class="rg-section-grid">
                @foreach($homepageSections as $sec)
                    <div class="rg-sec-card js-rg-item" data-search="{{ strtolower($sec['title'] . ' ' . $sec['desc'] . ' ' . $sec['where'] . ' ' . implode(' ', $sec['paths'])) }}">
                        <div class="rg-sec-head">
                            <h4>{{ $sec['title'] }}</h4>
                            <a href="{{ route($sec['edit_route'], $sec['edit_param']) }}" class="rg-edit-link">
                                <i class="fas fa-pen"></i> এডিট
                            </a>
                        </div>
                        <p class="rg-sec-meta">{{ $sec['desc'] }}</p>
                        <div class="rg-chips">
                            @foreach($sec['paths'] as $p)
                                <button type="button" class="rg-path-chip js-copy-path" data-copy="{{ $p }}" title="Click to copy path">
                                    <span>{{ $p }}</span>
                                    <i class="far fa-copy"></i>
                                </button>
                            @endforeach
                        </div>
                        <p class="rg-sec-where"><i class="fas fa-map-pin mr-1"></i> {{ $sec['where'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        @foreach($pageUseCases as $block)
            <div class="fe-card mb-4 js-rg-block">
                <div class="fe-card__head">
                    <h3 style="margin:0;font-size:1rem;font-weight:700;color:#1e1e1e;">
                        <i class="fas fa-sitemap mr-2" style="color:#946600;"></i>
                        {{ $block['category'] }}
                    </h3>
                </div>
                <div class="rg-table-wrap">
                    <table class="rg-table">
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>URL Path / Endpoint</th>
                                <th>কী কাজে / কোন পেজে ব্যবহার করবেন</th>
                                <th>অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($block['items'] as $item)
                                @php
                                    $methodUpper = strtoupper($item['method']);
                                    $methodClass = str_contains($methodUpper, 'POST') && !str_contains($methodUpper, 'GET') ? 'rg-method--post' : '';
                                @endphp
                                <tr class="js-rg-item" data-method="{{ $methodUpper }}" data-search="{{ strtolower($item['path'] . ' ' . $item['name'] . ' ' . $item['desc']) }}">
                                    <td><span class="rg-method {{ $methodClass }}">{{ $item['method'] }}</span></td>
                                    <td>
                                        <span class="rg-code">{{ $item['path'] }}</span>
                                        @if($item['name'] && $item['name'] !== '—')
                                            <br><span class="rg-route-name">{{ $item['name'] }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $item['desc'] }}</td>
                                    <td>
                                        <div class="rg-actions">
                                            <button type="button" class="rg-btn js-copy-path" data-copy="{{ $item['path'] }}">
                                                <i class="far fa-copy"></i> Copy
                                            </button>
                                            @if(str_contains($methodUpper, 'GET') && !str_contains($item['path'], '{') && !str_starts_with($item['path'], '/api/'))
                                                <a href="{{ url($item['path']) }}" target="_blank" rel="noopener" class="rg-btn">
                                                    <i class="fas fa-external-link-alt"></i> Open
                                                </a>
                                            @endif
                                            @if(!empty($item['admin_route']) && Route::has($item['admin_route']))
                                                <a href="{{ route($item['admin_route']) }}" class="rg-edit-link">
                                                    <i class="fas fa-cog"></i> Manage
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>

    {{-- View 2: Live Registered Routes Table --}}
    <div id="rgRoutesPane" style="display:none;">
        <div class="fe-card">
            <div class="fe-card__head">
                <h3 style="margin:0;font-size:1rem;font-weight:700;color:#1e1e1e;">
                    <i class="fas fa-list-ul mr-2" style="color:#946600;"></i>
                    লাইভ রেজিস্টার্ড রাউট তালিকা (<span id="rgVisibleCount">{{ count($allRoutes) }}</span>)
                </h3>
                <span style="font-size:0.78rem;color:var(--adm-muted);">Laravel Route Collection থেকে স্বয়ংক্রিয়ভাবে সংগৃহীত</span>
            </div>
            <div class="rg-table-wrap">
                <table class="rg-table">
                    <thead>
                        <tr>
                            <th>Method</th>
                            <th>URL Path</th>
                            <th>ক্যাটাগরি</th>
                            <th>বর্ণনা ও Controller</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody id="rgRoutesBody">
                        @foreach($allRoutes as $r)
                            @php
                                $primaryMethod = $r['methods'][0] ?? 'GET';
                                $mClass = match ($primaryMethod) {
                                    'POST' => 'rg-method--post',
                                    'PUT', 'PATCH' => 'rg-method--put',
                                    'DELETE' => 'rg-method--delete',
                                    default => '',
                                };
                                $groupLabel = match ($r['group']) {
                                    'frontend' => 'Frontend',
                                    'user' => 'Client Portal',
                                    'payment' => 'Payment',
                                    'admin' => 'Admin',
                                    'api' => 'API',
                                    default => 'Other',
                                };
                            @endphp
                            <tr class="js-live-route"
                                data-group="{{ $r['group'] }}"
                                data-methods="{{ implode(',', $r['methods']) }}"
                                data-search="{{ strtolower($r['uri'] . ' ' . $r['name'] . ' ' . $r['description'] . ' ' . $r['action']) }}">
                                <td><span class="rg-method {{ $mClass }}">{{ implode('|', $r['methods']) }}</span></td>
                                <td>
                                    <span class="rg-code">{{ $r['uri'] }}</span>
                                    @if($r['name'] !== '')
                                        <br><span class="rg-route-name">{{ $r['name'] }}</span>
                                    @endif
                                </td>
                                <td><span class="rg-group-badge">{{ $groupLabel }}</span></td>
                                <td>
                                    <div>{{ $r['description'] }}</div>
                                    <span class="rg-route-name">{{ $r['action'] }}</span>
                                </td>
                                <td>
                                    <div class="rg-actions">
                                        <button type="button" class="rg-btn js-copy-path" data-copy="{{ $r['uri'] }}">
                                            <i class="far fa-copy"></i> Copy
                                        </button>
                                        @if($r['can_open'])
                                            <a href="{{ url($r['uri']) }}" target="_blank" rel="noopener" class="rg-btn">
                                                <i class="fas fa-external-link-alt"></i> Open
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="rg-empty" id="rgEmptyState">কোনো রাউট বা পাথ পাওয়া যায়নি।</div>
        </div>
    </div>
</div>

<div class="rg-toast" id="rgToast" role="status" aria-live="polite"></div>
@endsection

@section('scripts')
<script>
(function () {
    var tabs = document.querySelectorAll('.rg-tab');
    var guidePane = document.getElementById('rgGuidePane');
    var routesPane = document.getElementById('rgRoutesPane');
    var searchInput = document.getElementById('rgSearchInput');
    var methodSelect = document.getElementById('rgMethodFilter');
    var visibleCount = document.getElementById('rgVisibleCount');
    var emptyState = document.getElementById('rgEmptyState');
    var toast = document.getElementById('rgToast');
    var activeView = 'guide';
    var activeGroup = 'all';
    var toastTimer = null;

    function showToast(msg) {
        toast.textContent = msg;
        toast.style.display = 'block';
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toast.style.display = 'none';
        }, 1800);
    }

    function applyFilter() {
        var q = (searchInput.value || '').trim().toLowerCase();
        var method = (methodSelect.value || '').trim().toUpperCase();

        if (activeView === 'guide') {
            guidePane.style.display = '';
            routesPane.style.display = 'none';

            document.querySelectorAll('#rgGuidePane .js-rg-item').forEach(function (el) {
                var hay = el.getAttribute('data-search') || '';
                var elMethod = el.getAttribute('data-method') || '';
                var matchQ = q === '' || hay.indexOf(q) !== -1;
                var matchM = method === '' || elMethod === '' || elMethod.indexOf(method) !== -1;
                el.style.display = (matchQ && matchM) ? '' : 'none';
            });

            document.querySelectorAll('#rgGuidePane .js-rg-block').forEach(function (block) {
                var anyVisible = Array.prototype.some.call(block.querySelectorAll('.js-rg-item'), function (row) {
                    return row.style.display !== 'none';
                });
                block.style.display = anyVisible ? '' : 'none';
            });
        } else {
            guidePane.style.display = 'none';
            routesPane.style.display = '';

            var count = 0;
            document.querySelectorAll('.js-live-route').forEach(function (row) {
                var g = row.getAttribute('data-group');
                var ms = (row.getAttribute('data-methods') || '').split(',');
                var hay = row.getAttribute('data-search') || '';

                var matchG = activeGroup === 'all' || g === activeGroup;
                var matchQ = q === '' || hay.indexOf(q) !== -1;
                var matchM = method === '' || ms.indexOf(method) !== -1;

                var show = matchG && matchQ && matchM;
                row.style.display = show ? '' : 'none';
                if (show) count++;
            });

            visibleCount.textContent = count;
            emptyState.style.display = count === 0 ? 'block' : 'none';
        }
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) { t.classList.remove('is-active'); });
            tab.classList.add('is-active');
            activeView = tab.getAttribute('data-view');
            activeGroup = tab.getAttribute('data-group') || 'all';
            applyFilter();
        });
    });

    searchInput.addEventListener('input', applyFilter);
    methodSelect.addEventListener('change', applyFilter);

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.js-copy-path');
        if (!btn) return;
        var val = btn.getAttribute('data-copy') || '';
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(val).then(function () {
                showToast('Copied: ' + val);
            });
        } else {
            var ta = document.createElement('textarea');
            ta.value = val;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            showToast('Copied: ' + val);
        }
    });
})();
</script>
@endsection
