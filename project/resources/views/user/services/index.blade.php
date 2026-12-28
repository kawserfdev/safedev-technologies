@extends('layouts.dashboard')
@section('title', 'My Services')

@push('styles')
<style>
    .svc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 18px; }
    .svc-card { background: #fff; border: 1px solid var(--db-line); border-radius: 18px; overflow: hidden; display: flex; flex-direction: column; transition: box-shadow .2s, transform .2s; }
    .svc-card:hover { box-shadow: 0 14px 34px rgba(15, 23, 42, .08); transform: translateY(-2px); }
    .svc-card.is-due { border-color: #fecaca; }
    .svc-card.is-pending { border-color: #fde68a; border-style: dashed; }
    .svc-top { display: flex; gap: 14px; align-items: center; padding: 18px 18px 14px; }
    .svc-thumb { width: 56px; height: 56px; border-radius: 14px; object-fit: cover; object-position: top; border: 1px solid var(--db-line); background: #f7f9fc; flex-shrink: 0; }
    .svc-top h4 { font-size: 16px; font-weight: 700; margin: 0 0 3px; color: var(--db-ink, #0f172a); line-height: 1.3; }
    .svc-domain { display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; color: var(--db-muted); word-break: break-all; }
    .svc-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 1px; background: var(--db-line); border-top: 1px solid var(--db-line); border-bottom: 1px solid var(--db-line); }
    .svc-meta div { background: #fafbfd; padding: 12px 18px; }
    .svc-meta span { display: block; font-size: 11.5px; text-transform: uppercase; letter-spacing: .05em; color: var(--db-muted); font-weight: 600; margin-bottom: 2px; }
    .svc-meta strong { font-size: 14.5px; color: var(--db-ink, #0f172a); }
    .svc-meta small { display: block; font-size: 12px; color: var(--db-muted); font-weight: 500; }
    .svc-foot { display: flex; gap: 8px; padding: 14px 18px; margin-top: auto; flex-wrap: wrap; }
    .svc-foot .db-btn { flex: 1; justify-content: center; }
    @media (max-width: 575.98px) {
        .svc-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('contents')
<div class="svc-page">
    <div class="db-hero">
        <h2><i class="fa-solid fa-layer-group me-2"></i> My Services</h2>
        <p>Your subscription websites — plan, renewal date, payments and admin access in one place.</p>
    </div>

    <div class="db-stats">
        <div class="db-stat">
            <div class="db-stat-icon"><i class="fa-solid fa-layer-group"></i></div>
            <div>
                <span class="db-stat-label">Total services</span>
                <span class="db-stat-value">{{ $stats['total'] }}</span>
                @if($stats['pending'])
                    <span class="db-stat-meta text-warning">{{ $stats['pending'] }} pending</span>
                @endif
            </div>
        </div>
        <div class="db-stat">
            <div class="db-stat-icon success"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <span class="db-stat-label">Active</span>
                <span class="db-stat-value">{{ $stats['active'] }}</span>
            </div>
        </div>
        <div class="db-stat">
            <div class="db-stat-icon warning"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div>
                <span class="db-stat-label">Payment due</span>
                <span class="db-stat-value">{{ $stats['due'] }}</span>
            </div>
        </div>
        <div class="db-stat">
            <div class="db-stat-icon info"><i class="fa-solid fa-calendar-day"></i></div>
            <div>
                <span class="db-stat-label">Next renewal</span>
                <span class="db-stat-value" style="font-size:18px">{{ $stats['next'] ? $stats['next']->expiry_date->format('d M Y') : '—' }}</span>
            </div>
        </div>
    </div>

    @if($services->isNotEmpty() || $pendingOrders->isNotEmpty())
        <div class="svc-grid">
            @foreach($pendingOrders as $pending)
                <div class="svc-card is-pending">
                    <div class="svc-top">
                        @if($pending->product?->photo)
                            <img class="svc-thumb" src="{{ asset_image('assets/images/products/'.$pending->product->photo) }}" alt="">
                        @else
                            <div class="db-item-icon"><i class="fa-solid fa-globe"></i></div>
                        @endif
                        <div class="flex-grow-1 min-w-0">
                            <h4>{{ $pending->product->name ?? 'Website subscription' }}</h4>
                            <span class="svc-domain"><i class="fa-solid fa-globe"></i> {{ $pending->install_domain ?: '—' }}</span>
                        </div>
                        <span class="db-badge warning">Pending</span>
                    </div>
                    <div class="svc-meta">
                        <div>
                            <span>Plan</span>
                            <strong>{{ \App\Models\License::CYCLES[$pending->billing_cycle]['label'] }}</strong>
                            <small>Order #{{ str_pad($pending->id, 6, '0', STR_PAD_LEFT) }}</small>
                        </div>
                        <div>
                            <span>Amount</span>
                            <strong>৳{{ number_format((float) $pending->amount, 0) }}</strong>
                            <small>{{ (float) $pending->setup_fee > 0 ? 'incl. setup ৳' . number_format((float) $pending->setup_fee, 0) : $pending->created_at?->format('d M Y') }}</small>
                        </div>
                    </div>
                    <div class="svc-foot">
                        <span class="text-warning small fw-semibold"><i class="fa-solid fa-spinner fa-spin me-1"></i> Payment is being verified. Admin access will appear here once approved.</span>
                    </div>
                </div>
            @endforeach
            @foreach($services as $service)
                @php
                    $state = $service->subscriptionState();
                    $badge = ['active' => ['success', 'Active'], 'due_soon' => ['warning', 'Renewing soon'], 'payment_due' => ['danger', 'Payment due']][$state];
                @endphp
                <div class="svc-card {{ $state === 'payment_due' ? 'is-due' : '' }}">
                    <div class="svc-top">
                        @if($service->product?->photo)
                            <img class="svc-thumb" src="{{ asset_image('assets/images/products/'.$service->product->photo) }}" alt="">
                        @else
                            <div class="db-item-icon"><i class="fa-solid fa-globe"></i></div>
                        @endif
                        <div class="flex-grow-1 min-w-0">
                            <h4>{{ $service->product->name ?? 'Website subscription' }}</h4>
                            <span class="svc-domain"><i class="fa-solid fa-globe"></i> {{ $service->domain_name }}</span>
                        </div>
                        <span class="db-badge {{ $badge[0] }}">{{ $badge[1] }}</span>
                    </div>
                    <div class="svc-meta">
                        <div>
                            <span>Plan</span>
                            <strong>{{ $service->cycleLabel() }}</strong>
                            <small>
                                ৳{{ number_format((float) $service->renewal_price, 0) }}
                                / {{ \App\Models\License::CYCLES[$service->billing_cycle]['short'] ?? $service->billing_cycle }}
                                @if(!empty(\App\Models\License::CYCLES[$service->billing_cycle]['years']))
                                    · {{ \App\Models\License::CYCLES[$service->billing_cycle]['years'] }} yr plan
                                @endif
                            </small>
                        </div>
                        <div>
                            <span>{{ $state === 'payment_due' ? 'Expired' : 'Renews' }}</span>
                            <strong class="{{ $state === 'payment_due' ? 'text-danger' : '' }}">{{ optional($service->expiry_date)->format('d M Y') ?? '—' }}</strong>
                            <small>Next payment ৳{{ number_format($service->renewalAmount(), 0) }}{{ $service->renewalSetupFee() > 0 ? ' (incl. setup)' : '' }}</small>
                        </div>
                    </div>
                    <div class="svc-foot">
                        <a href="{{ route('user.services.show', $service) }}" class="db-btn outline sm"><i class="fa-solid fa-circle-info"></i> Details</a>
                        @if($service->canPaySubscription())
                            <a href="{{ route('user.license.renew', $service->id) }}" class="db-btn sm {{ $state === 'payment_due' ? 'danger' : '' }}">
                                <i class="fa-solid fa-credit-card"></i> Pay ৳{{ number_format($service->renewalAmount(), 0) }}
                            </a>
                        @elseif($service->paymentOpensAt())
                            <span class="db-btn light sm" style="pointer-events:none" title="Renewal payment opens {{ \App\Models\License::DUE_SOON_DAYS }} days before expiry">
                                <i class="fa-solid fa-circle-check text-success"></i> Paid till {{ $service->expiry_date->format('d M') }}
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="db-card">
            <div class="db-empty">
                <div class="db-empty-icon"><i class="fa-solid fa-layer-group"></i></div>
                <h4>No services yet</h4>
                <p>Subscribe to a website product and we'll host it for you — it will appear here with all its details.</p>
                <a href="{{ route('frontend.products') }}" class="db-btn"><i class="fa-solid fa-store"></i> Browse products</a>
            </div>
        </div>
    @endif
</div>
@endsection
