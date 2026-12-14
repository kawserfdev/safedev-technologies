@php
    $dueSubs = auth()->check() && \Illuminate\Support\Facades\Schema::hasColumn('licenses', 'billing_cycle')
        ? \App\Models\License::where('user_id', auth()->id())->subscriptionDue()->orderBy('expiry_date')->get()
        : collect();
@endphp
@if ($dueSubs->isNotEmpty())
    @php $overdue = $dueSubs->contains(fn ($l) => $l->subscriptionState() === 'payment_due'); @endphp
    <div class="db-sub-due {{ $overdue ? 'is-overdue' : '' }}">
        <div class="db-sub-due-icon"><i class="fa-solid {{ $overdue ? 'fa-circle-exclamation' : 'fa-clock' }}"></i></div>
        <div class="db-sub-due-body">
            <strong>{{ $overdue ? 'Subscription payment due' : 'Subscription renewing soon' }}</strong>
            <p>Your service keeps working, but please pay to continue receiving updates and support.</p>
            <ul>
                @foreach ($dueSubs as $sub)
                    <li>
                        <a href="{{ route('user.services.show', $sub) }}" class="db-sub-due-domain"><i class="fa-solid fa-globe"></i> {{ $sub->domain_name }}</a>
                        <span class="db-sub-due-meta">
                            {{ $sub->cycleLabel() }} &middot;
                            {{ $sub->subscriptionState() === 'payment_due' ? 'expired' : 'renews' }} {{ optional($sub->expiry_date)->format('d M Y') }}
                            @if ($sub->renewalSetupFee() > 0)
                                &middot; incl. yearly setup fee ৳{{ number_format($sub->renewalSetupFee(), 0) }}
                            @endif
                        </span>
                        @if ((float) $sub->renewal_price > 0)
                            <a href="{{ route('user.license.renew', $sub->id) }}" class="db-btn sm {{ $sub->subscriptionState() === 'payment_due' ? 'danger' : '' }}">
                                <i class="fa-solid fa-credit-card"></i> Pay ৳{{ number_format($sub->renewalAmount(), 0) }}
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
