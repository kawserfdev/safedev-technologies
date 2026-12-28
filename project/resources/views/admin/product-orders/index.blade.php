@extends('layouts.admin')

@section('content')
<div class="content-area adm-pro">

    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-receipt',
        'title' => __('Product Orders'),
        'subtitle' => __('Monitor digital product & subscription orders, grant Google Drive access, and reset downloads'),
        'breadcrumbs' => [
            ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
            ['label' => __('Products'), 'url' => route('admin.products.index')],
            ['label' => __('Product Orders'), 'url' => null],
        ],
        'action' => [
            'type' => 'link',
            'url' => route('admin.products.index'),
            'label' => __('All Products'),
            'icon' => 'fas fa-th-large',
        ],
    ])

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @if(!$driveConfigured)
        <div class="alert alert-warning d-flex align-items-center" role="alert" style="border-radius:12px;">
            <i class="fab fa-google-drive mr-2" style="font-size:1.2rem;"></i>
            <div>
                <strong>Google Drive is not configured yet.</strong> Set <code>GOOGLE_DRIVE_SERVICE_ACCOUNT_JSON</code> in Vercel Environment Variables (or place <code>storage/app/google-drive-service-account.json</code> locally) to enable automatic and manual Drive access grants.
            </div>
        </div>
    @endif

    {{-- Summary Stats --}}
    <div class="po-stats">
        <div class="po-stat">
            <span class="po-stat__label">{{ __('Total Orders') }}</span>
            <strong class="po-stat__val">{{ number_format($stats['total']) }}</strong>
        </div>
        <div class="po-stat po-stat--success">
            <span class="po-stat__label">{{ __('Paid') }}</span>
            <strong class="po-stat__val">{{ number_format($stats['paid']) }}</strong>
        </div>
        <div class="po-stat po-stat--warning">
            <span class="po-stat__label">{{ __('Pending') }}</span>
            <strong class="po-stat__val">{{ number_format($stats['pending']) }}</strong>
        </div>
        <div class="po-stat po-stat--info">
            <span class="po-stat__label">{{ __('Subscriptions') }}</span>
            <strong class="po-stat__val">{{ number_format($stats['subscriptions']) }}</strong>
        </div>
        <div class="po-stat po-stat--danger">
            <span class="po-stat__label">{{ __('Drive Pending') }}</span>
            <strong class="po-stat__val">{{ number_format($stats['drive_pending']) }}</strong>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__head po-head">
            <h3 class="adm-panel__title"><i class="fas fa-shopping-bag"></i> {{ __('All Product Orders') }}</h3>
            <form method="GET" action="{{ route('admin.product-orders.index') }}" class="po-filter-form">
                <select name="status" class="form-control form-control-sm">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Statuses</option>
                    <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <select name="type" class="form-control form-control-sm">
                    <option value="all" {{ $type === 'all' ? 'selected' : '' }}>All Types</option>
                    <option value="digital" {{ $type === 'digital' ? 'selected' : '' }}>One-time / Digital</option>
                    <option value="subscription" {{ $type === 'subscription' ? 'selected' : '' }}>Subscription</option>
                </select>
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search name, email, domain, invoice...">
                <button type="submit" class="btn btn-sm po-btn-primary"><i class="fas fa-filter mr-1"></i> Filter</button>
                @if($status !== 'all' || $type !== 'all' || $search !== '')
                    <a href="{{ route('admin.product-orders.index') }}" class="btn btn-sm btn-light">Reset</a>
                @endif
            </form>
        </div>

        <div class="adm-panel__body">
            <div class="table-responsive px-3 pb-3">
                <table class="table table-hover po-table mb-0">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Product</th>
                            <th>Customer</th>
                            <th>Plan / Domain</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Delivery / Drive</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            @php
                                $delivery = $order->deliveryProduct();
                                $isSub = $order->isSubscription();
                                $cycleLabel = $isSub ? (\App\Models\License::CYCLES[$order->billing_cycle]['label'] ?? $order->billing_cycle) : 'One-time';
                            @endphp
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark">#DP-{{ str_pad((string) $order->id, 6, '0', STR_PAD_LEFT) }}</div>
                                    <small class="text-muted d-block">{{ $order->created_at?->format('d M Y, h:i A') }}</small>
                                    @if($order->invoice_id)
                                        <small class="text-muted d-block">Inv: <code>{{ $order->invoice_id }}</code></small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center" style="gap:10px;min-width:180px;">
                                        @if($order->productPhotoUrl())
                                            <img src="{{ $order->productPhotoUrl() }}" alt="" class="po-thumb" onerror="this.style.display='none';">
                                        @endif
                                        <div>
                                            <div class="font-weight-bold text-dark">{{ $order->productDisplayName() }}</div>
                                            <small class="text-muted">{{ $isSub ? 'Subscription' : 'Digital Product' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $order->customer_name ?: ($order->user?->name ?: '—') }}</div>
                                    <small class="text-muted d-block">{{ $order->customer_email ?: ($order->user?->email ?: '—') }}</small>
                                    @if($order->customer_phone)
                                        <small class="text-muted d-block">{{ $order->customer_phone }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="po-pill {{ $isSub ? 'po-pill--info' : 'po-pill--neutral' }}">{{ $cycleLabel }}</span>
                                    @if($order->install_domain)
                                        <div class="small text-dark mt-1"><i class="fas fa-globe mr-1 text-muted"></i>{{ $order->install_domain }}</div>
                                    @endif
                                    @if($order->license)
                                        <div class="small text-muted mt-1" title="License Key">
                                            <i class="fas fa-key mr-1"></i><code>{{ \Illuminate\Support\Str::limit($order->license->license_key, 18) }}</code>
                                        </div>
                                    @endif
                                </td>
                                <td class="font-weight-bold text-dark" style="white-space:nowrap;">
                                    ৳ {{ number_format((float) $order->amount, 0) }}
                                    @if((float) $order->setup_fee > 0)
                                        <small class="d-block text-muted font-weight-normal">Setup: ৳{{ number_format((float) $order->setup_fee, 0) }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($order->status === 'paid')
                                        <span class="po-pill po-pill--success">Paid</span>
                                    @elseif($order->status === 'pending')
                                        <span class="po-pill po-pill--warning">Pending</span>
                                    @else
                                        <span class="po-pill po-pill--danger">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($isSub)
                                        <span class="po-pill po-pill--info">Managed Hosted</span>
                                    @else
                                        <div class="small text-dark font-weight-bold">
                                            Downloads: {{ (int) $order->download_count }} / {{ (int) $order->download_limit }}
                                        </div>
                                        @if($order->hasDriveAccess())
                                            <div class="small text-success mt-1">
                                                <i class="fab fa-google-drive mr-1"></i> Granted to {{ $order->drive_access_email ?: $order->customer_email }}
                                            </div>
                                        @elseif($delivery->hasDirectDownload() || $delivery->hasDriveFolderAccess())
                                            <div class="small text-warning mt-1">
                                                <i class="fab fa-google-drive mr-1"></i> Not granted yet
                                            </div>
                                        @else
                                            <div class="small text-muted mt-1">No Drive ID set</div>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-right" style="white-space:nowrap;">
                                    <div class="d-inline-flex flex-wrap justify-content-end" style="gap:6px;">
                                        @if($order->isPaid() && !$isSub && ($delivery->hasDirectDownload() || $delivery->hasDriveFolderAccess()))
                                            <form method="POST" action="{{ route('admin.product-orders.grant-drive', $order) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Grant Google Drive access to customer email">
                                                    <i class="fab fa-google-drive mr-1"></i> {{ $order->hasDriveAccess() ? 'Re-check Drive' : 'Grant Drive' }}
                                                </button>
                                            </form>
                                        @endif

                                        @if(!$isSub)
                                            <form method="POST" action="{{ route('admin.product-orders.reset-downloads', $order) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Reset download counter to 0">
                                                    <i class="fas fa-redo mr-1"></i> Reset DL
                                                </button>
                                            </form>
                                        @endif

                                        @if($order->status === 'pending' && \Illuminate\Support\Facades\Route::has('admin.payments.index'))
                                            <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-warning text-dark font-weight-bold">
                                                <i class="fas fa-money-check-alt mr-1"></i> Check Payment
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-receipt fa-2x mb-2 d-block" style="opacity:0.35;"></i>
                                    No product orders found matching your criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="px-3 pb-3 d-flex justify-content-center">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .po-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }
    .po-stat {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        box-shadow: 0 2px 8px rgba(30, 30, 30, 0.04);
    }
    .po-stat__label {
        display: block;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #5c5952;
        margin-bottom: 6px;
    }
    .po-stat__val {
        font-size: 1.45rem;
        font-weight: 800;
        color: #1e1e1e;
        line-height: 1.1;
    }
    .po-stat--success .po-stat__val { color: #15803d; }
    .po-stat--warning .po-stat__val { color: #b45309; }
    .po-stat--info .po-stat__val { color: #0e7090; }
    .po-stat--danger .po-stat__val { color: #dc2626; }

    .po-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .po-filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .po-filter-form .form-control {
        width: auto;
        min-width: 140px;
        border-radius: 8px;
    }
    .po-btn-primary {
        background: #fec418;
        color: #1e1e1e !important;
        border: 1px solid #fec418;
        font-weight: 700;
        border-radius: 8px;
    }
    .po-btn-primary:hover {
        background: #e5ab00;
        border-color: #e5ab00;
    }
    .po-thumb {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .po-table td {
        vertical-align: middle !important;
    }
    .po-pill {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .po-pill--success { background: #ecfdf3; color: #15803d; border: 1px solid #bbf7d0; }
    .po-pill--warning { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
    .po-pill--danger  { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .po-pill--info    { background: #ecfdff; color: #0e7090; border: 1px solid #a5f3fc; }
    .po-pill--neutral { background: #f7f5ef; color: #1e1e1e; border: 1px solid #e5e0d3; }

    @media (max-width: 1100px) {
        .po-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .po-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>
@endsection
