@php
    $showRegister = old('name') !== null || old('phone') !== null || old('password_confirmation') !== null;
    $iq ??= app(\App\Services\InqordHomeContent::class);
    $g ??= $iq->all()['general'];
@endphp

@include('frontend.auth._style')

<section class="prt-row auth-iq bg-base-grey clearfix">
    <div class="container">
        <div class="auth-iq-wrap wow fadeInUp">
            <aside class="auth-iq-brand">
                <a href="{{ url('/') }}" class="auth-iq-logo"><img src="{{ $iq->img($g['logo']) }}" alt="{{ $gs->title ?? 'SafeDev Technologies' }}">@if (str_contains((string) ($g['logo'] ?? ''), 'safedev'))<span>{{ $g['site_title'] ?: 'SafeDev Technologies' }}</span>@endif</a>
                <div class="section-title-block">
                    <div class="subtitle-wrapper"><div class="subtitle"><h2 class="text-white">Secure client area</h2></div></div>
                    <div class="section-title"><h3 class="title">Everything you need, <span>in one dashboard</span></h3></div>
                </div>
                <p class="auth-iq-lead">Sign in to manage all of your services from a single, easy-to-use control panel.</p>
                <div class="auth-iq-points">
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Products &amp; digital downloads</h4><p>Manage every purchase you own from one place.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Invoices &amp; balance</h4><p>View invoices and recharge your balance instantly.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Digital products &amp; courses</h4><p>Access your purchases and learning anytime.</p></div>
                    </div>
                    <div class="about-featured-icon-box-inner d-flex">
                        <div class="prt-icon-box"><i class="flaticon-check-box"></i></div>
                        <div class="about-featured-content"><h4>Friendly expert support</h4><p>Real people ready to help whenever you need it.</p></div>
                    </div>
                </div>
                @if (trim($g['phone'] ?? '') !== '')
                <div class="auth-iq-help">
                    <div class="auth-iq-help-inner">
                        <div class="auth-iq-help-icon"><i class="flaticon-phone"></i></div>
                        <div>
                            <small>Need help signing in?</small>
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $g['phone_link'] ?: $g['phone']) }}">{{ $g['phone'] }}</a>
                        </div>
                    </div>
                </div>
                @endif
            </aside>

            <div class="auth-iq-card">
                <div class="auth-iq-tabs" role="tablist">
                    <button type="button" class="{{ $showRegister ? '' : 'active' }}" data-auth-tab="login" role="tab">Sign In</button>
                    <button type="button" class="{{ $showRegister ? 'active' : '' }}" data-auth-tab="register" role="tab">Register</button>
                </div>

                @if(Session::has('error'))
                <div class="auth-iq-alert is-error" role="alert">
                    <i class="fas fa-circle-exclamation"></i>
                    <div>{{ Session::get('error') }}</div>
                    <button type="button" class="auth-iq-alert-close" onclick="this.parentNode.remove()" aria-label="Close">&times;</button>
                </div>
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

                <div class="auth-iq-pane {{ $showRegister ? '' : 'active' }}" id="authLogin" data-auth-pane="login">
                    <div class="auth-iq-head">
                        <div class="section-title-block">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Welcome back</h2></div></div>
                            <div class="section-title"><h3 class="title">Sign in to your <span>account</span></h3></div>
                        </div>
                        <p>Use your email address or mobile number to access your dashboard.</p>
                    </div>

                    <form action="{{ route('front.login') }}" method="POST">
                        @csrf
                        <div class="auth-iq-field">
                            <label for="loginEmail">Email or mobile number</label>
                            <div class="auth-iq-control">
                                <i class="far fa-user"></i>
                                <input type="text" name="email" id="loginEmail" placeholder="017xxxxxxxx or example@gmail.com" required autocomplete="username">
                            </div>
                        </div>

                        <div class="auth-iq-field">
                            <label for="loginPass">Password</label>
                            <div class="auth-iq-control has-toggle">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" id="loginPass" placeholder="Enter your password" required autocomplete="current-password">
                                <button type="button" class="auth-iq-toggle" onclick="togglePass('loginPass', this)" aria-label="Show password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="auth-iq-row">
                            <a href="{{ route('user.forgot.password') }}">Forgot your password?</a>
                        </div>

                        <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor auth-iq-submit">Sign In <i class="ti-arrow-right"></i></button>
                    </form>

                    <p class="auth-iq-switch">Don't have an account? <a href="#" data-auth-tab="register">Create one for free</a></p>
                </div>

                <div class="auth-iq-pane {{ $showRegister ? 'active' : '' }}" id="authRegister" data-auth-pane="register">
                    <div class="auth-iq-head">
                        <div class="section-title-block">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Get started</h2></div></div>
                            <div class="section-title"><h3 class="title">Create your <span>account</span></h3></div>
                        </div>
                        <p>Fill in your details below. It takes less than a minute.</p>
                    </div>

                    <form action="{{ route('front.register') }}" method="POST">
                        @csrf
                        <div class="auth-iq-field">
                            <label for="regName">Full name <span class="req">*</span></label>
                            <div class="auth-iq-control">
                                <i class="far fa-user"></i>
                                <input type="text" name="name" id="regName" placeholder="Your full name" value="{{ old('name') }}" required autocomplete="name">
                            </div>
                        </div>
                        <div class="row gx-3">
                            <div class="col-md-6">
                                <div class="auth-iq-field">
                                    <label for="regPhone">Mobile number <span class="req">*</span></label>
                                    <div class="auth-iq-control">
                                        <i class="fas fa-mobile-screen"></i>
                                        <input type="text" name="phone" id="regPhone" placeholder="017xxxxxxxx" value="{{ old('phone') }}" required autocomplete="tel">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="auth-iq-field">
                                    <label for="regEmail">Email <span class="req">*</span></label>
                                    <div class="auth-iq-control">
                                        <i class="far fa-envelope"></i>
                                        <input type="email" name="email" id="regEmail" placeholder="example@gmail.com" value="{{ old('email') }}" required autocomplete="email">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <small class="auth-iq-hint">An email address is required to create an account. It is used for Drive access and for delivering digital products.</small>
                        <div class="row gx-3">
                            <div class="col-md-6">
                                <div class="auth-iq-field">
                                    <label for="regPass">Password <span class="req">*</span></label>
                                    <div class="auth-iq-control has-toggle">
                                        <i class="fas fa-lock"></i>
                                        <input type="password" name="password" id="regPass" placeholder="Create a password" required autocomplete="new-password">
                                        <button type="button" class="auth-iq-toggle" onclick="togglePass('regPass', this)" aria-label="Show password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="auth-iq-field">
                                    <label for="regPassConfirm">Confirm password <span class="req">*</span></label>
                                    <div class="auth-iq-control">
                                        <i class="fas fa-lock"></i>
                                        <input type="password" name="password_confirmation" id="regPassConfirm" placeholder="Repeat password" required autocomplete="new-password">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor auth-iq-submit">Create Account <i class="ti-arrow-right"></i></button>
                    </form>

                    <p class="auth-iq-switch">Already have an account? <a href="#" data-auth-tab="login">Sign in</a></p>
                </div>

                <p class="auth-iq-secure"><i class="fas fa-shield-halved"></i> Your data is encrypted and protected.</p>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    function togglePass(id, btn) {
        var x = document.getElementById(id);
        var show = x.type === "password";
        x.type = show ? "text" : "password";
        if (btn) {
            var icon = btn.querySelector('i');
            if (icon) { icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye'; }
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        }
    }

    (function () {
        function showAuthTab(name) {
            document.querySelectorAll('.auth-iq-tabs [data-auth-tab]').forEach(function (b) {
                b.classList.toggle('active', b.getAttribute('data-auth-tab') === name);
            });
            document.querySelectorAll('[data-auth-pane]').forEach(function (p) {
                p.classList.toggle('active', p.getAttribute('data-auth-pane') === name);
            });
        }
        document.querySelectorAll('[data-auth-tab]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                showAuthTab(el.getAttribute('data-auth-tab'));
            });
        });
        if (window.location.hash === '#register') { showAuthTab('register'); }
    })();
</script>
@endpush
