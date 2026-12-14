
{{-- Normal Admin Menu (Limited Access) --}}

<li>
    <a href="{{ route('admin.cron.index') }}" class="wave-effect">
        <i class="fas fa-clock"></i>
        <span>{{ __('Cron Jobs') }}</span>
    </a>
</li>

<li>
    <a href="{{ route('admin.payments.index') }}" class="wave-effect">
        <i class="fas fa-money-check-alt"></i>
        <span>{{ __('Payments') }}</span>
        @php
            $pending_payments = \App\Models\PaymentTransaction::platform()->where('status', 'pending')->count();
        @endphp
        @if($pending_payments > 0)
            <span class="badge badge-warning ml-2">{{ $pending_payments }}</span>
        @endif
    </a>
</li>

<li>
    <a href="{{ route('admin.live-chat.index') }}" class="wave-effect">
        <i class="fas fa-comments"></i>
        <span>{{ __('Live Chat') }}</span>
    </a>
</li>

<li>
    <a href="{{ route('admin.tickets.index') }}" class="wave-effect">
        <i class="fas fa-headset"></i>
        <span>{{ __('Support Tickets') }}</span>
    </a>
</li>