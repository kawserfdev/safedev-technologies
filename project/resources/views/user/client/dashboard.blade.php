@extends('layouts.dashboard')
@section('title', 'Dashboard')

@php
    $dbUser = Auth::user();
    $dbFirstName = explode(' ', trim($dbUser->name ?? ''))[0] ?: 'there';

    $dbTypeBadges = [
        'license_renewal' => ['Subscription', 'info'],
        'digital_product' => ['Digital', 'warning'],
    ];
@endphp

@push('styles')
<style>
    .cd-dash .db-hero { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px; }
    .cd-dash .cd-hero-actions { display: flex; flex-wrap: wrap; gap: 10px; }
    .cd-dash .cd-hero-actions .db-btn.ghost { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.25); color: #fff !important; }
    .cd-dash .cd-hero-actions .db-btn.ghost:hover { background: rgba(255,255,255,.2); box-shadow: none; }
    .cd-dash .cd-order-id { font-weight: 700; color: var(--db-brand); }
    .cd-dash .cd-shortcuts { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .cd-dash .cd-shortcut { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; padding: 16px; border: 1px solid var(--db-line); border-radius: 12px; background: #fff; color: var(--db-text) !important; font-weight: 600; font-size: 14px; transition: border-color .18s, box-shadow .18s, transform .18s; }
    .cd-dash .cd-shortcut:hover { border-color: #c9d8f5; box-shadow: var(--db-shadow); transform: translateY(-2px); }
    .cd-dash .cd-shortcut .db-item-icon { width: 40px; height: 40px; font-size: 16px; }
    .cd-dash .cd-invoice-items { padding: 12px 14px; border-radius: 10px; background: #f7f9fc; border: 1px solid var(--db-line); font-family: ui-monospace, Consolas, monospace; font-size: 13px; white-space: pre-wrap; word-break: break-word; }
    .cd-dash .cd-invoice-meta small { display: block; color: var(--db-muted); font-size: 12px; text-transform: uppercase; letter-spacing: .04em; }
    .cd-dash .cd-invoice-meta h6 { margin: 2px 0 0; font-weight: 700; }
    @media (max-width: 575.98px) {
        .cd-dash .cd-shortcuts { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 767.98px) {
        .cd-dash .cd-orders-table thead { display: none; }
        .cd-dash .cd-orders-table, .cd-dash .cd-orders-table tbody, .cd-dash .cd-orders-table tr, .cd-dash .cd-orders-table td { display: block; width: 100%; }
        .cd-dash .cd-orders-table tr { padding: 14px 16px; border-bottom: 1px solid var(--db-line); }
        .cd-dash .cd-orders-table tbody td { padding: 4px 0; border: 0; display: flex; justify-content: space-between; align-items: center; gap: 12px; text-align: right !important; }
        .cd-dash .cd-orders-table tbody td::before { content: attr(data-label); color: var(--db-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; text-align: left; }
        .cd-dash .cd-orders-table tbody td.cd-empty-cell { display: block; text-align: center !important; }
        .cd-dash .cd-orders-table tbody td.cd-empty-cell::before { content: none; }
        .cd-dash .cd-orders-table tbody tr:hover td { background: transparent; }
    }
</style>
@endpush

@section('contents')
<div class="cd-dash">

    {{-- Welcome --}}
    <div class="db-hero">
        <div>
            <h2>Welcome back, {{ $dbFirstName }}!</h2>
            <p>Here is the latest on your orders, services and support requests. Everything you need is one click away.</p>
        </div>
        <div class="cd-hero-actions">
            <a href="{{ route('user.digital-downloads.index') }}" class="db-btn white"><i class="fa-solid fa-download"></i> Digital downloads</a>
            <a href="{{ route('user.services.index') }}" class="db-btn ghost"><i class="fa-solid fa-layer-group"></i> My services</a>
            <a href="{{ route('user.support') }}" class="db-btn ghost"><i class="fa-solid fa-headset"></i> Get support</a>
        </div>
    </div>

    {{-- Key figures --}}
    <div class="db-stats">
        <div class="db-stat">
            <div class="db-stat-icon"><i class="fa-solid fa-cart-shopping"></i></div>
            <div>
                <span class="db-stat-label">Total orders</span>
                <span class="db-stat-value">{{ $data['total_orders'] }}</span>
                <span class="db-stat-meta">All services &amp; products</span>
            </div>
        </div>
        <a href="{{ route('user.digital-downloads.index') }}" class="db-stat">
            <div class="db-stat-icon success"><i class="fa-solid fa-download"></i></div>
            <div>
                <span class="db-stat-label">Digital downloads</span>
                @if(isset($data['digital_downloads_count']))
                    <span class="db-stat-value">{{ $data['digital_downloads_count'] }}</span>
                @endif
                <span class="db-stat-meta">Your purchased files</span>
            </div>
        </a>
        <a href="{{ route('user.services.index') }}" class="db-stat">
            <div class="db-stat-icon info"><i class="fa-solid fa-calendar-check"></i></div>
            <div>
                <span class="db-stat-label">Subscriptions</span>
                <span class="db-stat-value">{{ $data['active_subscriptions'] ?? 0 }}</span>
                <span class="db-stat-meta">My services</span>
            </div>
        </a>
        <a href="{{ route('user.support') }}" class="db-stat">
            <div class="db-stat-icon warning"><i class="fa-solid fa-ticket"></i></div>
            <div>
                <span class="db-stat-label">Pending tickets</span>
                <span class="db-stat-value">{{ $data['pending_tickets'] }}</span>
                <span class="db-stat-meta">Awaiting a reply</span>
            </div>
        </a>
    </div>

    @if(!empty($data['subscriptions']) && $data['subscriptions']->count())
        <div class="db-card mb-4">
            <div class="db-card-head">
                <div>
                    <h3><i class="fa-solid fa-layer-group"></i> Your subscriptions</h3>
                    <p>Products &amp; website plans with billing period and renewal date.</p>
                </div>
                <a href="{{ route('user.services.index') }}" class="db-btn outline sm"><i class="fa-solid fa-arrow-right"></i> View all</a>
            </div>
            <div class="db-table-wrap">
                <table class="db-table">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Plan</th>
                            <th>Expires</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['subscriptions'] as $sub)
                            @php
                                $state = $sub->subscriptionState();
                                $cycle = \App\Models\License::CYCLES[$sub->billing_cycle] ?? null;
                                $badge = match ($state) {
                                    'payment_due' => ['danger', 'Payment due'],
                                    'due_soon' => ['warning', 'Due soon'],
                                    'active' => ['success', 'Active'],
                                    default => ['info', ucfirst((string) $state)],
                                };
                            @endphp
                            <tr>
                                <td>
                                    <span class="db-cell-title d-block">{{ $sub->product->name ?? 'Website subscription' }}</span>
                                    <span class="db-cell-sub">{{ $sub->domain_name }}</span>
                                </td>
                                <td>
                                    <strong>{{ $cycle['label'] ?? $sub->billing_cycle }}</strong>
                                    @if(!empty($cycle['years']))
                                        <span class="db-cell-sub d-block">{{ $cycle['years'] }} {{ \Illuminate\Support\Str::plural('year', $cycle['years']) }}</span>
                                    @endif
                                </td>
                                <td>{{ optional($sub->expiry_date)->format('d M, Y') ?? '—' }}</td>
                                <td><span class="db-badge {{ $badge[0] }}">{{ $badge[1] }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('user.services.show', $sub->id) }}" class="db-btn outline sm">Manage</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-xl-8">
            {{-- Transaction history --}}
            <div class="db-card">
                <div class="db-card-head">
                    <div>
                        <h3><i class="fa-solid fa-receipt"></i> Transaction history</h3>
                        <p>Your most recent orders, renewals and purchases.</p>
                    </div>
                    <a href="{{ route('user.digital-downloads.index') }}" class="db-btn outline sm"><i class="fa-solid fa-download"></i> Digital downloads</a>
                </div>

                <div class="db-table-wrap">
                    <table class="db-table cd-orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Payment method</th>
                                <th>Amount</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Invoice</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data['recent_orders'] as $order)
                            <tr>
                                <td data-label="Order ID">
                                    <span>
                                        <span class="cd-order-id">#{{ $order->order_number }}</span>
                                        @if (isset($dbTypeBadges[$order->type]))
                                            <span class="db-badge no-dot {{ $dbTypeBadges[$order->type][1] }} ms-1">{{ $dbTypeBadges[$order->type][0] }}</span>
                                        @endif
                                    </span>
                                </td>
                                <td data-label="Date">{{ \Carbon\Carbon::parse($order->created_at)->format('d M, Y') }}</td>
                                <td data-label="Payment method">
                                    <span><i class="fa-solid fa-wallet me-1 db-muted"></i> {{ $order->payment_method }}</span>
                                </td>
                                <td data-label="Amount" class="fw-bold">৳ {{ number_format($order->total_amount) }}</td>
                                <td data-label="Status" class="text-center">
                                    @if($order->type === 'license_renewal' || $order->type === 'digital_product')
                                        @if(($order->status ?? '') === 'paid')
                                            <span class="db-badge success">Paid</span>
                                        @elseif(($order->status ?? '') === 'cancelled' || ($order->status ?? '') === 'failed')
                                            <span class="db-badge">Cancelled</span>
                                        @else
                                            <span class="db-badge warning">Pending</span>
                                        @endif
                                    @else
                                        @if($order->due_amount <= 0)
                                            <span class="db-badge success">Paid</span>
                                        @else
                                            <span class="db-badge danger">Due</span>
                                        @endif
                                    @endif
                                </td>
                                <td data-label="Invoice" class="text-end">
                                    @if($order->type === 'license_renewal')
                                        <a href="{{ route('user.services.index') }}" class="db-btn outline sm">
                                            <i class="fa-solid fa-layer-group"></i> My services
                                        </a>
                                    @elseif($order->type === 'digital_product')
                                        @if(($order->status ?? '') === 'paid' && ($order->is_subscription ?? false))
                                            <a href="{{ route('digital-product.order.success', $order->download_token) }}" class="db-btn sm">
                                                <i class="fa-solid fa-user-shield"></i> Admin access
                                            </a>
                                        @elseif(($order->status ?? '') === 'paid' && ($order->can_download ?? false))
                                            <a href="{{ route('digital-product.download', $order->download_token) }}" class="db-btn success sm">
                                                <i class="fa-solid fa-download"></i> Download
                                            </a>
                                        @elseif(($order->status ?? '') === 'paid')
                                            <a href="{{ route('user.digital-downloads.index') }}" class="db-btn light sm">
                                                <i class="fa-solid fa-ban"></i> Limit reached
                                            </a>
                                        @else
                                            <span class="db-muted small"><i class="fa-solid fa-clock me-1"></i> Under review</span>
                                        @endif
                                    @else
                                        <button type="button" class="db-btn sm view-invoice-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#invoiceModal"
                                            data-order="{{ $order->order_number }}"
                                            data-date="{{ \Carbon\Carbon::parse($order->created_at)->format('d M, Y h:i A') }}"
                                            data-method="{{ $order->payment_method }}"
                                            data-total="{{ number_format($order->total_amount) }}"
                                            data-paid="{{ number_format($order->paid_amount ?? 0) }}"
                                            data-due="{{ number_format($order->due_amount ?? 0) }}"
                                            data-desc="{{ $order->description ?? '—' }}"
                                            data-link="{{ route('frontend.invoice.live', ['order_number' => $order->order_number, 'token' => $order->hash_token ?? '']) }}"
                                        >
                                            <i class="fa-solid fa-eye"></i> Details
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="cd-empty-cell">
                                    <div class="db-empty">
                                        <div class="db-empty-icon"><i class="fa-solid fa-folder-open"></i></div>
                                        <h4>No orders yet</h4>
                                        <p>Once you place an order or renew a service, it will appear here.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($data['recent_orders']->hasPages())
                    <div class="db-card-foot d-flex justify-content-center">
                        {{ $data['recent_orders']->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>

            {{-- Shortcuts --}}
            <div class="db-card">
                <div class="db-card-head">
                    <h3><i class="fa-solid fa-bolt"></i> Shortcuts</h3>
                </div>
                <div class="db-card-body">
                    <div class="cd-shortcuts">
                        <a href="{{ route('user.services.index') }}" class="cd-shortcut"><span class="db-item-icon"><i class="fa-solid fa-layer-group"></i></span> My services</a>
                        <a href="{{ route('user.digital-downloads.index') }}" class="cd-shortcut"><span class="db-item-icon"><i class="fa-solid fa-download"></i></span> Downloads</a>
                        <a href="{{ route('user.courses.index') }}" class="cd-shortcut"><span class="db-item-icon"><i class="fa-solid fa-graduation-cap"></i></span> My courses</a>
                        <a href="{{ route('user.support') }}" class="cd-shortcut"><span class="db-item-icon"><i class="fa-solid fa-headset"></i></span> Support</a>
                        <a href="{{ route('user.profile') }}" class="cd-shortcut"><span class="db-item-icon"><i class="fa-solid fa-user-gear"></i></span> Profile</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="db-card">
                <div class="db-card-head">
                    <div>
                        <h3><i class="fa-solid fa-layer-group"></i> Quick links</h3>
                        <p>Products, downloads, and support.</p>
                    </div>
                </div>
                <div class="db-card-body d-grid gap-2">
                    <a href="{{ route('user.services.index') }}" class="db-btn light sm"><i class="fa-solid fa-layer-group"></i> My services</a>
                    <a href="{{ route('user.digital-downloads.index') }}" class="db-btn light sm"><i class="fa-solid fa-download"></i> Digital downloads</a>
                    <a href="{{ route('frontend.products') }}" class="db-btn light sm"><i class="fa-solid fa-store"></i> Browse products</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Service order invoice modal --}}
    <div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="invoiceModalLabel"><i class="fa-solid fa-file-invoice me-2 text-primary"></i>Invoice details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row mb-3 cd-invoice-meta">
                        <div class="col-6">
                            <small>Order ID</small>
                            <h6 class="text-primary" id="modalOrderNo">#INV-0000</h6>
                        </div>
                        <div class="col-6 text-end">
                            <small>Date</small>
                            <h6 id="modalDate">---</h6>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="db-label">Order items</label>
                        <div class="cd-invoice-items" id="modalDesc">---</div>
                    </div>
                    <ul class="db-list">
                        <li><span>Payment method</span><strong id="modalMethod">---</strong></li>
                        <li><span>Total</span><strong>৳ <span id="modalTotal">0</span></strong></li>
                        <li><span>Paid</span><strong class="text-success">৳ <span id="modalPaid">0</span></strong></li>
                        <li><span>Due</span><strong class="text-danger">৳ <span id="modalDue">0</span></strong></li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="db-btn light" data-bs-dismiss="modal">Close</button>
                    <a href="#" id="modalPrintLink" target="_blank" class="db-btn">
                        <i class="fa-solid fa-print"></i> Print invoice
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.view-invoice-btn').click(function() {
            var $btn = $(this);
            $('#modalOrderNo').text('#' + $btn.data('order'));
            $('#modalDate').text($btn.data('date'));
            $('#modalTotal').text($btn.data('total'));
            $('#modalPaid').text($btn.data('paid'));
            $('#modalDue').text($btn.data('due'));
            $('#modalMethod').text($btn.data('method'));
            $('#modalDesc').text($btn.data('desc'));
            $('#modalPrintLink').attr('href', $btn.data('link'));
        });
    });
</script>
@endpush
