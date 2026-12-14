@extends('layouts.dashboard')
@section('title', 'License Renewal')
@section('no-flash', '1')

@push('styles')
<style>
    .ty-page { display: flex; justify-content: center; padding: 24px 0; }
    .ty-page .ty-card { width: 100%; max-width: 560px; text-align: center; }
    .ty-page .ty-card .db-card-body { padding: 44px 36px 36px; }
    .ty-page .ty-icon { width: 88px; height: 88px; margin: 0 auto 22px; border-radius: 50%; display: grid; place-items: center; font-size: 38px; }
    .ty-page .ty-icon.success { background: var(--db-success-50); color: var(--db-success); box-shadow: 0 0 0 10px rgba(22, 163, 74, .06); }
    .ty-page .ty-icon.info { background: var(--db-info-50); color: var(--db-info); box-shadow: 0 0 0 10px rgba(8, 145, 178, .06); }
    .ty-page .ty-icon.danger { background: var(--db-danger-50); color: var(--db-danger); box-shadow: 0 0 0 10px rgba(220, 38, 38, .06); }
    .ty-page h2 { font-size: 24px; margin-bottom: 10px; }
    .ty-page .ty-message { max-width: 420px; margin: 0 auto 26px; color: var(--db-muted); font-size: 15px; }
    .ty-page .ty-message.success { color: #116b33; }
    .ty-page .ty-message.info { color: #0e6278; }
    .ty-page .ty-message.danger { color: #9b1c1c; }
    .ty-page .ty-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; }
    @media (max-width: 575.98px) {
        .ty-page .ty-card .db-card-body { padding: 32px 20px 24px; }
        .ty-page .ty-actions .db-btn { flex: 1 1 100%; }
    }
</style>
@endpush

@section('contents')
@php
    if (session('success')) {
        $tyState = 'success'; $tyIcon = 'fa-circle-check'; $tyHeading = 'License renewed successfully';
    } elseif (session('info')) {
        $tyState = 'info'; $tyIcon = 'fa-hourglass-half'; $tyHeading = 'Payment pending';
    } elseif (session('error')) {
        $tyState = 'danger'; $tyIcon = 'fa-circle-xmark'; $tyHeading = 'Renewal not completed';
    } else {
        $tyState = 'success'; $tyIcon = 'fa-circle-check'; $tyHeading = 'License renewed successfully';
    }
@endphp
<div class="ty-page">
    <div class="db-card ty-card">
        <div class="db-card-body">
            <div class="ty-icon {{ $tyState }}"><i class="fa-solid {{ $tyIcon }}"></i></div>
            <h2>{{ $tyHeading }}</h2>

            @if(session('success'))
                <p class="ty-message success">{{ session('success') }}</p>
            @elseif(session('info'))
                <p class="ty-message info">{{ session('info') }}</p>
            @elseif(session('error'))
                <p class="ty-message danger">{{ session('error') }}</p>
            @else
                <p class="ty-message">Your license has been extended by 1 year. Log in to view your licenses.</p>
            @endif

            <div class="ty-actions">
                @auth
                    <a href="{{ route('user.services.index') }}" class="db-btn lg">
                        <i class="fa-solid fa-key"></i> View my licenses
                    </a>
                    <a href="{{ route('user.services.index') }}" class="db-btn outline lg">
                        <i class="fa-solid fa-layer-group"></i> My services
                    </a>
                    @if(session('error'))
                        <a href="{{ route('user.support') }}" class="db-btn outline lg">
                            <i class="fa-solid fa-headset"></i> Contact support
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="db-btn light lg">
                            <i class="fa-solid fa-gauge-high"></i> Go to dashboard
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="db-btn lg">
                        <i class="fa-solid fa-right-to-bracket"></i> Log in
                    </a>
                @endauth
            </div>

            @guest
                <p class="db-muted small mt-3 mb-0">After logging in you will be taken to your licenses automatically.</p>
            @endguest
        </div>
    </div>
</div>
@endsection
