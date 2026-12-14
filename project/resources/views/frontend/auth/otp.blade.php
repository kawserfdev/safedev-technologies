@extends('layouts.front')

@section('title', 'Verify OTP')

@section('contents')
@php
    $iq ??= app(\App\Services\InqordHomeContent::class);
    $g ??= $iq->all()['general'];
@endphp

@include('frontend.auth._style')

<section class="prt-row auth-iq bg-base-grey clearfix">
    <div class="container">
        <div class="auth-iq-wrap wow fadeInUp">
            <aside class="auth-iq-brand">
                <a href="{{ url('/') }}" class="auth-iq-logo"><img src="{{ $iq->img($g['logo']) }}" alt="{{ $gs->title ?? 'safedev-technologies' }}">@if (str_contains((string) ($g['logo'] ?? ''), 'safedev'))<span>{{ $g['site_title'] ?: 'safedev-technologies' }}</span>@endif</a>
                <div class="section-title-block">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2 class="text-white">Verification</h2></div></div>
                    <div class="section-title"><h3 class="title">Confirm it's <span>really you</span></h3></div>
                </div>
                <p class="auth-iq-lead">For your security, we need to confirm the code sent to your email before you can change your password.</p>
                <div class="auth-iq-points">
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Check your inbox</h4><p>The email usually arrives within a minute. Check the Spam folder too.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Keep the code private</h4><p>Our team will never ask you for this code.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Didn't get it?</h4><p>Request a new code with the link below the form.</p></div>
                    </div>
                </div>
                @if (trim($g['phone'] ?? '') !== '')
                <div class="auth-iq-help">
                    <div class="auth-iq-help-inner">
                        <div class="auth-iq-help-icon"><i class="flaticon-phone"></i></div>
                        <div>
                            <small>Need assistance?</small>
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $g['phone_link'] ?: $g['phone']) }}">{{ $g['phone'] }}</a>
                        </div>
                    </div>
                </div>
                @endif
            </aside>

            <div class="auth-iq-card">
                <ul class="auth-iq-flow list-unstyled">
                    <li class="done"><span><i class="fas fa-check"></i></span><em>Email</em></li>
                    <li class="sep" aria-hidden="true"></li>
                    <li class="active"><span>2</span><em>Verify</em></li>
                    <li class="sep" aria-hidden="true"></li>
                    <li><span>3</span><em>New password</em></li>
                </ul>

                <div class="auth-iq-head">
                    <div class="section-title-block">
                        <div class="subtitle-wrapper"><div class="subtitle"><h2>One-time code</h2></div></div>
                        <div class="section-title"><h3 class="title">Verify <span>OTP</span></h3></div>
                    </div>
                    <p>Enter the 6-digit code we sent to <strong>{{ $maskedEmail ?? 'your email' }}</strong>. The code expires in 10 minutes.</p>
                </div>

                @if(session('success'))
                <div class="auth-iq-alert is-success" role="alert"><i class="fas fa-circle-check"></i><div>{{ session('success') }}</div></div>
                @endif
                @if(session('error'))
                <div class="auth-iq-alert is-error" role="alert"><i class="fas fa-circle-exclamation"></i><div>{{ session('error') }}</div></div>
                @endif

                <form action="{{ route('user.otp.check') }}" method="POST">
                    @csrf
                    <div class="auth-iq-field">
                        <label for="otpCode">Verification code (OTP)</label>
                        <div class="auth-iq-control auth-iq-otp">
                            <input type="text" name="otp" id="otpCode" class="@error('otp') is-invalid @enderror" placeholder="••••••" maxlength="6" inputmode="numeric" autocomplete="one-time-code" required>
                        </div>
                        @error('otp')<span class="auth-iq-error">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor auth-iq-submit">Verify <i class="fas fa-check"></i></button>
                </form>

                <p class="auth-iq-back">Didn't receive a code? <a href="{{ route('user.forgot.password') }}">Request a new one</a></p>
                <p class="auth-iq-back mt-2"><a href="/login"><i class="fas fa-arrow-left"></i>Back to login</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
