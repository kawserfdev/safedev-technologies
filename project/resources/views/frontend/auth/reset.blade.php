@extends('layouts.front')

@section('title', 'Set New Password')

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
                    <div class="subtitle-wrapper"><div class="subtitle"><h2 class="text-white">Almost done</h2></div></div>
                    <div class="section-title"><h3 class="title">Create a strong, <span>secure password</span></h3></div>
                </div>
                <p class="auth-iq-lead">Your identity has been verified. Choose a new password to finish securing your account.</p>
                <div class="auth-iq-points">
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>At least 6 characters</h4><p>Longer passwords are harder to guess.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Mix letters &amp; numbers</h4><p>Combine upper case, lower case, numbers and symbols.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Keep it unique</h4><p>Don't reuse a password from another website.</p></div>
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
                    <li class="done"><span><i class="fas fa-check"></i></span><em>Verify</em></li>
                    <li class="sep" aria-hidden="true"></li>
                    <li class="active"><span>3</span><em>New password</em></li>
                </ul>

                <div class="auth-iq-head">
                    <div class="section-title-block">
                        <div class="subtitle-wrapper"><div class="subtitle"><h2>New password</h2></div></div>
                        <div class="section-title"><h3 class="title">Set a new <span>password</span></h3></div>
                    </div>
                    <p>Choose a new password for your account.</p>
                </div>

                @if(session('error'))
                <div class="auth-iq-alert is-error" role="alert"><i class="fas fa-circle-exclamation"></i><div>{{ session('error') }}</div></div>
                @endif
                @if ($errors->any())
                <div class="auth-iq-alert is-error" role="alert">
                    <i class="fas fa-circle-exclamation"></i>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('user.password.update') }}" method="POST">
                    @csrf
                    <div class="auth-iq-field">
                        <label for="newPassword">New password</label>
                        <div class="auth-iq-control has-toggle">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" id="newPassword" placeholder="Enter a new password" required autocomplete="new-password">
                            <button type="button" class="auth-iq-toggle" onclick="authIqTogglePass('newPassword', this)" aria-label="Show password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>

                    <div class="auth-iq-field">
                        <label for="newPasswordConfirm">Confirm password</label>
                        <div class="auth-iq-control has-toggle">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password_confirmation" id="newPasswordConfirm" placeholder="Repeat the new password" required autocomplete="new-password">
                            <button type="button" class="auth-iq-toggle" onclick="authIqTogglePass('newPasswordConfirm', this)" aria-label="Show password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>

                    <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor auth-iq-submit">Change Password <i class="ti-arrow-right"></i></button>
                </form>

                <p class="auth-iq-back"><a href="/login"><i class="fas fa-arrow-left"></i>Back to login</a></p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function authIqTogglePass(id, btn) {
        var x = document.getElementById(id);
        var show = x.type === 'password';
        x.type = show ? 'text' : 'password';
        var icon = btn.querySelector('i');
        if (icon) { icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye'; }
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    }
</script>
@endpush
