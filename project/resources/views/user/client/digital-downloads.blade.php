@extends('layouts.dashboard')
@section('title', 'Digital Downloads')

@push('styles')
<style>
    .dl-page .product-cell { display: flex; align-items: center; gap: 14px; min-width: 220px; }
    .dl-page .product-thumb { width: 48px; height: 48px; border-radius: 12px; object-fit: cover; border: 1px solid var(--db-line); background: #f7f9fc; flex-shrink: 0; }
    .dl-page .progress-wrap { min-width: 130px; }
    .dl-page .progress-wrap .db-progress { margin-top: 6px; }
    .dl-page .dl-actions { display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end; }
    .dl-page .dl-tut-row td { background: #f8fafc; padding: 0 16px 16px; border-top: 0; }
    .dl-page .dl-tut-box {
        border: 1px solid var(--db-line, #e8ecf3); border-radius: 14px; background: #fff; overflow: hidden;
    }
    .dl-page .dl-tut-head {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        padding: 12px 14px; border-bottom: 1px solid var(--db-line, #e8ecf3);
        font-size: 13px; font-weight: 700; color: var(--db-text, #0f172a);
    }
    .dl-page .dl-tut-head span { color: var(--db-muted, #64748b); font-weight: 600; font-size: 12px; }
    .dl-page .dl-tut-list { list-style: none; margin: 0; padding: 0; }
    .dl-page .dl-tut-item {
        display: grid; grid-template-columns: 112px 1fr auto; gap: 12px; align-items: center;
        padding: 10px 14px; border-bottom: 1px solid var(--db-line, #e8ecf3);
    }
    .dl-page .dl-tut-item:last-child { border-bottom: 0; }
    .dl-page .dl-tut-thumb {
        position: relative; width: 112px; aspect-ratio: 16 / 9; border-radius: 8px; overflow: hidden;
        background: #0f172a; padding: 0; border: 0; cursor: pointer; display: block;
    }
    .dl-page .dl-tut-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .dl-page .dl-tut-play {
        position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
        background: rgba(15, 23, 42, .32); color: #fff;
    }
    .dl-page .dl-tut-play i {
        width: 28px; height: 28px; border-radius: 50%; background: var(--db-accent, #2563eb);
        display: inline-flex; align-items: center; justify-content: center; font-size: 11px; padding-left: 2px;
    }
    .dl-page .dl-tut-embed { width: 100%; aspect-ratio: 16 / 9; border-radius: 8px; overflow: hidden; background: #0f172a; }
    .dl-page .dl-tut-embed iframe { width: 100%; height: 100%; border: 0; display: block; }
    .dl-page .dl-tut-title { margin: 0; font-size: 14px; font-weight: 700; color: var(--db-text, #0f172a); line-height: 1.35; }
    .dl-page .dl-tut-meta { margin: 4px 0 0; font-size: 12px; color: var(--db-muted, #64748b); }

    @media (max-width: 991.98px) {
        .dl-page .dl-table thead { display: none; }
        .dl-page .dl-table tbody tr { display: block; padding: 16px; border-bottom: 1px solid var(--db-line); }
        .dl-page .dl-table tbody td { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 6px 0; border: 0; text-align: right; }
        .dl-page .dl-table tbody td::before { content: attr(data-label); flex-shrink: 0; color: var(--db-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; text-align: left; }
        .dl-page .dl-table tbody td:first-child { display: block; padding-bottom: 12px; margin-bottom: 6px; border-bottom: 1px dashed var(--db-line); text-align: left; }
        .dl-page .dl-table tbody td:first-child::before { display: none; }
        .dl-page .dl-table tbody tr:hover td { background: transparent; }
        .dl-page .product-cell { min-width: 0; }
        .dl-page .dl-tut-row { padding-top: 0 !important; border-bottom: 1px solid var(--db-line); }
        .dl-page .dl-tut-row td { display: block; text-align: left; padding: 0 0 16px; }
        .dl-page .dl-tut-row td::before { display: none; }
        .dl-page .dl-tut-item { grid-template-columns: 88px 1fr; }
        .dl-page .dl-tut-item .db-btn { grid-column: 1 / -1; justify-self: start; }
        .dl-page .dl-tut-thumb { width: 88px; }
    }
</style>
@endpush

@section('contents')
<div class="dl-page">

    <div class="db-hero">
        <h2><i class="fa-solid fa-cloud-arrow-down me-2"></i> Digital Download Center</h2>
        <p>All the themes and digital products you have purchased — manage and download them in one place.</p>
    </div>

    <div class="db-stats">
        <div class="db-stat">
            <div class="db-stat-icon"><i class="fa-solid fa-box"></i></div>
            <div>
                <span class="db-stat-label">Total orders</span>
                <span class="db-stat-value">{{ $orders->total() }}</span>
            </div>
        </div>
        <div class="db-stat">
            <div class="db-stat-icon success"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <span class="db-stat-label">Paid</span>
                <span class="db-stat-value">{{ $paidCount }}</span>
            </div>
        </div>
        <div class="db-stat">
            <div class="db-stat-icon warning"><i class="fa-solid fa-hourglass-half"></i></div>
            <div>
                <span class="db-stat-label">Pending</span>
                <span class="db-stat-value">{{ $pendingCount }}</span>
            </div>
        </div>
        <div class="db-stat">
            <div class="db-stat-icon info"><i class="fa-solid fa-download"></i></div>
            <div>
                <span class="db-stat-label">Downloads remaining</span>
                <span class="db-stat-value">{{ $availableDownloads }}</span>
            </div>
        </div>
    </div>

    <div class="db-card">
        <div class="db-card-head">
            <div>
                <h3><i class="fa-solid fa-receipt"></i> Your Orders</h3>
                <p>Browse folders and download files from your paid orders.</p>
            </div>
            <a href="{{ route('frontend.themes') }}" class="db-btn outline sm">
                <i class="fa-solid fa-store"></i> Buy New Themes
            </a>
        </div>

        @if($orders->count())
            <div class="db-table-wrap">
                <table class="db-table dl-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Order</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Downloads</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            @php
                                $used = $order->download_count;
                                $limit = max(1, $order->download_limit);
                                $pct = min(100, round(($used / $limit) * 100));
                                $delivery = $order->deliveryProduct();
                                $orderTutorials = collect($delivery->tutorials ?? [])
                                    ->filter(fn ($t) => trim((string) ($t['url'] ?? '')) !== '')
                                    ->values();
                                $hasTutorials = $order->isPaid() && $orderTutorials->isNotEmpty();
                            @endphp
                            <tr>
                                <td data-label="Product">
                                    <div class="product-cell">
                                        @if($order->productPhotoUrl())
                                            <img src="{{ $order->productPhotoUrl() }}" class="product-thumb" alt="">
                                        @else
                                            <div class="db-item-icon"><i class="fa-solid fa-palette"></i></div>
                                        @endif
                                        <div>
                                            <span class="db-cell-title">{{ $order->productDisplayName() }}</span>
                                            <span class="db-cell-sub">
                                                @if($order->isSubscription())
                                                    {{ $order->install_domain }} · {{ \App\Models\License::CYCLES[$order->billing_cycle]['label'] }}
                                                @else
                                                    {{ $delivery->digital_file_name ?: 'Secure file download' }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Order">
                                    <span class="fw-bold text-primary">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td data-label="Date">
                                    <div>
                                        <span>{{ $order->created_at?->format('d M Y') }}</span>
                                        <span class="db-cell-sub">{{ $order->created_at?->format('h:i A') }}</span>
                                    </div>
                                </td>
                                <td data-label="Amount" class="fw-bold">৳ {{ number_format($order->amount, 0) }}</td>
                                <td data-label="Status">
                                    @if($order->status === 'paid')
                                        <span class="db-badge success">Paid</span>
                                    @elseif($order->status === 'pending')
                                        <span class="db-badge warning">Pending</span>
                                    @else
                                        <span class="db-badge danger">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td data-label="Downloads">
                                    @if($order->isPaid())
                                        @if($order->isSubscription())
                                            <span class="db-badge success no-dot"><i class="fa-solid fa-globe"></i> Hosted site</span>
                                        @elseif($delivery->deliversViaDriveFolder())
                                            <span class="db-badge success no-dot"><i class="fa-solid fa-folder-tree"></i> File library</span>
                                        @else
                                        <div class="progress-wrap">
                                            <div class="small"><strong>{{ $order->downloadsRemaining() }}</strong> / {{ $order->download_limit }} remaining</div>
                                            <div class="db-progress"><span style="width:{{ $pct }}%"></span></div>
                                        </div>
                                        @endif
                                    @elseif($order->status === 'pending')
                                        <span class="text-warning small fw-semibold"><i class="fa-solid fa-spinner fa-spin me-1"></i> Awaiting admin verification</span>
                                    @else
                                        <span class="db-muted small">—</span>
                                    @endif
                                </td>
                                <td data-label="Actions" class="text-end">
                                    @if($order->isPaid())
                                        <div class="dl-actions">
                                            @if($order->isSubscription())
                                                <a href="{{ route('digital-product.order.success', $order->download_token) }}" class="db-btn sm">
                                                    <i class="fa-solid fa-user-shield"></i> Setup &amp; admin access
                                                </a>
                                            @else
                                                @if($delivery->hasDriveFolderAccess() || $delivery->hasDirectDownload())
                                                    <a href="{{ route('user.digital-downloads.browse', $order->id) }}" class="db-btn sm">
                                                        <i class="fa-solid fa-folder-open"></i> Browse files
                                                    </a>
                                                    @if($delivery->hasDirectDownload() && !$delivery->deliversViaDriveFolder() && $order->canDownload())
                                                        <a href="{{ route('digital-product.download', $order->download_token) }}" class="db-btn outline sm">
                                                            <i class="fa-solid fa-download"></i> Quick download
                                                        </a>
                                                    @endif
                                                @endif
                                                @if(!($delivery->hasDriveFolderAccess() || $delivery->hasDirectDownload()) && !$hasTutorials)
                                                    <a href="{{ route('digital-product.order.success', $order->download_token) }}" class="db-btn outline sm">
                                                        Details
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    @elseif($order->status === 'pending')
                                        <span class="db-muted small">Unlocks after approval</span>
                                    @endif
                                </td>
                            </tr>
                            @if($hasTutorials)
                                <tr class="dl-tut-row">
                                    <td colspan="7">
                                        <div class="dl-tut-box">
                                            <div class="dl-tut-head">
                                                <div><i class="fa-solid fa-circle-play me-1"></i> Video tutorials</div>
                                                <span>{{ $orderTutorials->count() }} {{ $orderTutorials->count() === 1 ? 'video' : 'videos' }}</span>
                                            </div>
                                            <ul class="dl-tut-list">
                                                @foreach($orderTutorials as $tutorial)
                                                    @php
                                                        $title = $tutorial['title'] ?? 'Tutorial';
                                                        $url = trim((string) ($tutorial['url'] ?? ''));
                                                        $videoId = $delivery->tutorialVideoId($url);
                                                        $embedUrl = $delivery->tutorialEmbedUrl($url);
                                                        $thumb = $delivery->tutorialThumbnailUrl($videoId);
                                                    @endphp
                                                    <li class="dl-tut-item">
                                                        @if($embedUrl && $thumb)
                                                            <button type="button"
                                                                    class="dl-tut-thumb js-dl-tut-play"
                                                                    data-embed="{{ $embedUrl }}"
                                                                    aria-label="Play {{ $title }}">
                                                                <img src="{{ $thumb }}" alt="{{ $title }}" loading="lazy">
                                                                <span class="dl-tut-play"><i class="fa-solid fa-play"></i></span>
                                                            </button>
                                                        @elseif($embedUrl)
                                                            <div class="dl-tut-embed">
                                                                <iframe src="{{ $embedUrl }}"
                                                                        title="{{ $title }}"
                                                                        loading="lazy"
                                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                                        allowfullscreen></iframe>
                                                            </div>
                                                        @else
                                                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="dl-tut-thumb">
                                                                <span class="dl-tut-play"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                                                            </a>
                                                        @endif
                                                        <div>
                                                            <h4 class="dl-tut-title">{{ $title }}</h4>
                                                            <p class="dl-tut-meta">Included with this purchase</p>
                                                        </div>
                                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="db-btn outline sm">
                                                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Open
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
                <div class="db-card-foot d-flex justify-content-center">{{ $orders->links() }}</div>
            @endif
        @else
            <div class="db-empty">
                <div class="db-empty-icon"><i class="fa-solid fa-folder-open"></i></div>
                <h4>No digital orders yet</h4>
                <p>When you buy a premium theme, its download link will appear here.</p>
                <a href="{{ route('frontend.themes') }}" class="db-btn">
                    <i class="fa-solid fa-bag-shopping"></i> Browse Themes
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-dl-tut-play').forEach(function (button) {
        button.addEventListener('click', function () {
            var embedUrl = button.getAttribute('data-embed');
            if (!embedUrl) return;
            var wrap = document.createElement('div');
            wrap.className = 'dl-tut-embed';
            wrap.style.gridColumn = '1 / -1';
            var iframe = document.createElement('iframe');
            iframe.src = embedUrl + (embedUrl.indexOf('?') >= 0 ? '&' : '?') + 'autoplay=1';
            iframe.title = button.getAttribute('aria-label') || 'Tutorial';
            iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
            iframe.allowFullscreen = true;
            wrap.appendChild(iframe);
            var item = button.closest('.dl-tut-item');
            if (item) {
                item.querySelectorAll('.dl-tut-thumb, .dl-tut-embed').forEach(function (el) { el.remove(); });
                item.insertBefore(wrap, item.firstChild);
                item.style.gridTemplateColumns = '1fr auto';
            } else {
                button.replaceWith(wrap);
            }
        });
    });
});
</script>
@endpush
