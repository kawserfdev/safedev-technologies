@extends('layouts.front')

@section('title', 'Reset Password')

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
                    <div class="subtitle-wrapper"><div class="subtitle"><h2 class="text-white">Account recovery</h2></div></div>
                    <div class="section-title"><h3 class="title">Back into your account <span>in minutes</span></h3></div>
                </div>
                <p class="auth-iq-lead">Reset your password securely with a one-time code sent to the email address linked to your account.</p>
                <div class="auth-iq-points">
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Enter your email</h4><p>Use the email address registered on your account.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Verify the 6-digit code</h4><p>We email you a one-time code that works for 10 minutes.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Choose a new password</h4><p>Set a strong password and sign in again.</p></div>
                    </div>
                </div>
                @if (trim($g['phone'] ?? '') !== '')
                <div class="auth-iq-help">
                    <div class="auth-iq-help-inner">
                        <div class="auth-iq-help-icon"><i class="flaticon-phone"></i></div>
                        <div>
                            <small>Still having trouble?</small>
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $g['phone_link'] ?: $g['phone']) }}">{{ $g['phone'] }}</a>
                        </div>
                    </div>
                </div>
                @endif
            </aside>

            <div class="auth-iq-card">
                <ul class="auth-iq-flow list-unstyled">
                    <li class="active"><span>1</span><em>Email</em></li>
                    <li class="sep" aria-hidden="true"></li>
                    <li><span>2</span><em>Verify</em></li>
                    <li class="sep" aria-hidden="true"></li>
                    <li><span>3</span><em>New password</em></li>
                </ul>

                <div class="auth-iq-head">
                    <div class="section-title-block">
                        <div class="subtitle-wrapper"><div class="subtitle"><h2>Forgot password</h2></div></div>
                        <div class="section-title"><h3 class="title">Reset your <span>password</span></h3></div>
                    </div>
                    <p>Enter the email address linked to your account and we'll email you a verification code.</p>
                </div>

                @if(session('error'))
                <div class="auth-iq-alert is-error" role="alert"><i class="fas fa-circle-exclamation"></i><div>{{ session('error') }}</div></div>
                @endif

                <form action="{{ route('user.forgot.send') }}" method="POST">
                    @csrf
                    <div class="auth-iq-field">
                        <label for="resetEmail">Email address</label>
                        <div class="auth-iq-control">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" id="resetEmail" class="@error('email') is-invalid @enderror" placeholder="you@example.com" value="{{ old('email') }}" required autocomplete="email">
                        </div>
                        @error('email')<span class="auth-iq-error">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor auth-iq-submit">Send code <i class="ti-arrow-right"></i></button>
                </form>

                <p class="auth-iq-back"><a href="/login"><i class="fas fa-arrow-left"></i>Back to login</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
