@extends('layouts.dashboard')
@section('title', $license->domain_name . ' — Service details')

@push('styles')
<style>
    .svd-head { display: flex; gap: 16px; align-items: center; flex-wrap: wrap; }
    .svd-thumb { width: 64px; height: 64px; border-radius: 16px; object-fit: cover; object-position: top; border: 1px solid var(--db-line); background: #f7f9fc; flex-shrink: 0; }
    .svd-head h3 { margin: 0 0 4px; font-size: 19px; font-weight: 700; }
    .svd-head .svd-domain { color: var(--db-muted); font-size: 14px; display: inline-flex; gap: 6px; align-items: center; word-break: break-all; }
    .svd-head .svd-actions { margin-left: auto; display: flex; gap: 8px; flex-wrap: wrap; }
    .svd-facts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .svd-fact { background: #fafbfd; border: 1px solid var(--db-line); border-radius: 14px; padding: 14px 16px; }
    .svd-fact span { display: block; font-size: 11.5px; text-transform: uppercase; letter-spacing: .05em; color: var(--db-muted); font-weight: 600; margin-bottom: 4px; }
    .svd-fact strong { font-size: 16px; color: var(--db-ink, #0f172a); }
    .svd-fact small { display: block; font-size: 12.5px; color: var(--db-muted); margin-top: 2px; }
    .svd-bill { list-style: none; padding: 0; margin: 0; }
    .svd-bill li { display: flex; justify-content: space-between; gap: 10px; padding: 10px 0; border-bottom: 1px dashed var(--db-line); font-size: 14px; }
    .svd-bill li:last-child { border-bottom: 0; font-weight: 700; font-size: 16px; }
    .svd-bill li span:first-child { color: var(--db-muted); }
    @media (max-width: 575.98px) {
        .svd-facts { grid-template-columns: 1fr; }
        .svd-head .svd-actions { margin-left: 0; width: 100%; }
        .svd-head .svd-actions .db-btn { flex: 1; justify-content: center; }
    }
</style>
@endpush

@section('contents')
@php
    $state = $license->subscriptionState();
    $badge = ['active' => ['success', 'Active'], 'due_soon' => ['warning', 'Renewing soon'], 'payment_due' => ['danger', 'Payment due']][$state];
    $short = \App\Models\License::CYCLES[$license->billing_cycle]['short'];
@endphp
<div class="svd-page">
    <div class="mb-3">
        <a href="{{ route('user.services.index') }}" class="db-btn light sm"><i class="fa-solid fa-arrow-left"></i> All services</a>
    </div>

    @if($state === 'payment_due')
        <div class="db-alert db-alert-danger mb-3">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>Your subscription expired on <strong>{{ optional($license->expiry_date)->format('d M Y') }}</strong>. Your site keeps running, but please pay to continue receiving updates and support.</div>
        </div>
    @endif

    <div class="db-card mb-4">
        <div class="db-card-body">
            <div class="svd-head">
                @if($license->product?->photo)
                    <img class="svd-thumb" src="{{ asset_image('assets/images/products/'.$license->product->photo) }}" alt="">
                @else
                    <div class="db-item-icon"><i class="fa-solid fa-globe"></i></div>
                @endif
                <div>
                    <h3>{{ $license->product->name ?? 'Website subscription' }} <span class="db-badge {{ $badge[0] }} ms-1">{{ $badge[1] }}</span></h3>
                    <span class="svd-domain"><i class="fa-solid fa-globe"></i> {{ $license->domain_name }}</span>
                </div>
                <div class="svd-actions">
                    <a href="https://{{ $license->domain_name }}" target="_blank" rel="noopener" class="db-btn outline sm"><i class="fa-solid fa-arrow-up-right-from-square"></i> Visit site</a>
                    @if($access)
                        <a href="{{ $access['admin_url'] }}" target="_blank" rel="noopener" class="db-btn outline sm"><i class="fa-solid fa-user-shield"></i> Admin panel</a>
                    @endif
                    @if($license->canPaySubscription())
                        <a href="{{ route('user.license.renew', $license->id) }}" class="db-btn sm {{ $state === 'payment_due' ? 'danger' : '' }}"><i class="fa-solid fa-credit-card"></i> Pay ৳{{ number_format($license->renewalAmount(), 0) }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="db-card mb-4">
                <div class="db-card-head">
                    <div>
                        <h3><i class="fa-solid fa-circle-info"></i> Service details</h3>
                        <p>Your plan and billing information.</p>
                    </div>
                </div>
                <div class="db-card-body">
                    <div class="svd-facts">
                        <div class="svd-fact">
                            <span>Plan</span>
                            <strong>{{ $license->cycleLabel() }}</strong>
                            <small>৳{{ number_format((float) $license->renewal_price, 0) }} / {{ $short }}</small>
                        </div>
                        <div class="svd-fact">
                            <span>Status</span>
                            <strong class="text-{{ $badge[0] }}">{{ $badge[1] }}</strong>
                            <small>{{ $license->status == 1 ? 'License active' : 'License inactive' }}</small>
                        </div>
                        <div class="svd-fact">
                            <span>Started</span>
                            <strong>{{ optional($firstOrder?->paid_at ?? $license->created_at)->format('d M Y') ?? '—' }}</strong>
                            <small>Order #{{ $firstOrder ? str_pad($firstOrder->id, 6, '0', STR_PAD_LEFT) : '—' }}</small>
                        </div>
                        <div class="svd-fact">
                            <span>{{ $state === 'payment_due' ? 'Expired on' : 'Next renewal' }}</span>
                            <strong class="{{ $state === 'payment_due' ? 'text-danger' : '' }}">{{ optional($license->expiry_date)->format('d M Y') ?? '—' }}</strong>
                            <small>{{ $license->expiry_date ? $license->expiry_date->diffForHumans() : '' }}</small>
                        </div>
                        <div class="svd-fact">
                            <span>Yearly setup fee</span>
                            <strong>{{ (float) $license->setup_fee > 0 ? '৳' . number_format((float) $license->setup_fee, 0) : 'None' }}</strong>
                            <small>{{ $license->setup_fee_due_at ? 'Next due ' . $license->setup_fee_due_at->format('d M Y') : '' }}</small>
                        </div>
                        <div class="svd-fact">
                            <span>License key</span>
                            <strong style="font-size:13px;word-break:break-all;font-family:Consolas,monospace">{{ $license->license_key }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="db-card mb-4">
                <div class="db-card-head">
                    <div>
                        <h3><i class="fa-solid fa-receipt"></i> Payment history</h3>
                        <p>All payments for this service.</p>
                    </div>
                </div>
                @if($payments->isNotEmpty())
                    <div class="db-table-wrap">
                        <table class="db-table">
                            <thead>
                                <tr><th>Date</th><th>Type</th><th>Amount</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                    <tr>
                                        <td>{{ optional($payment->date)->format('d M Y') }}</td>
                                        <td>
                                            {{ $payment->label }}
                                            @if($payment->invoice)<span class="db-cell-sub">{{ $payment->invoice }}</span>@endif
                                        </td>
                                        <td class="fw-bold">
                                            ৳{{ number_format($payment->amount, 0) }}
                                            @if($payment->setup_fee > 0)<span class="db-cell-sub fw-normal">incl. setup ৳{{ number_format($payment->setup_fee, 0) }}</span>@endif
                                        </td>
                                        <td><span class="db-badge {{ $payment->status === 'paid' ? 'success' : 'warning' }}">{{ ucfirst($payment->status) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="db-card-body db-muted">No payments recorded yet.</div>
                @endif
            </div>
        </div>

        <div class="col-xl-5">
            <div class="db-card mb-4">
                <div class="db-card-head">
                    <div>
                        <h3><i class="fa-solid fa-wallet"></i> Next payment</h3>
                        <p>Due {{ optional($license->expiry_date)->format('d M Y') ?? '—' }}</p>
                    </div>
                </div>
                <div class="db-card-body">
                    <ul class="svd-bill">
                        <li><span>{{ $license->cycleLabel() }} plan</span><span>৳{{ number_format((float) $license->renewal_price, 0) }}</span></li>
                        @if($license->renewalSetupFee() > 0)
                            <li><span>Yearly setup fee</span><span>৳{{ number_format($license->renewalSetupFee(), 0) }}</span></li>
                        @endif
                        <li><span>Total</span><span>৳{{ number_format($license->renewalAmount(), 0) }}</span></li>
                    </ul>
                    @if($license->canPaySubscription())
                        <a href="{{ route('user.license.renew', $license->id) }}" class="db-btn w-100 justify-content-center mt-3 {{ $state === 'payment_due' ? 'danger' : '' }}">
                            <i class="fa-solid fa-credit-card"></i> Pay now
                        </a>
                    @elseif($license->paymentOpensAt())
                        <div class="db-alert db-alert-success mt-3 mb-0">
                            <i class="fa-solid fa-circle-check"></i>
                            <div>Paid till <strong>{{ $license->expiry_date->format('d M Y') }}</strong>. The payment option will open on {{ $license->paymentOpensAt()->format('d M Y') }}.</div>
                        </div>
                    @endif
                </div>
            </div>

            @if($access)
                <div class="db-card mb-4">
                    <div class="db-card-head">
                        <div>
                            <h3><i class="fa-solid fa-user-shield"></i> Setup &amp; admin access</h3>
                            <p>Connect your domain and log in.</p>
                        </div>
                    </div>
                    <div class="db-card-body">
                        @include('frontend.partials.subscription-access-steps', ['access' => $access])
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
