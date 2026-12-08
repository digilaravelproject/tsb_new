@extends('Template::layouts.app')
@section('app')
    @php
        $loginMode = gs('user_login_mode', 'otp_only');
        $showOtp = in_array($loginMode, ['otp_only', 'both'], true);
        $showPassword = in_array($loginMode, ['password_only', 'both'], true);
    @endphp

    <x-frontend.auth-split defaultBanner="assets/images/TSB-Banner1.jpg">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="d-flex justify-content-center w-100">
                <img src="{{ siteLogo('dark') }}" alt="{{ gs('site_name', 'The Secret Boutique') }}" class="tsb-split-logo">
            </a>
            <h1 class="tsb-split-title mt-3 mb-1">@lang('Sign In')</h1>
            <p class="tsb-split-subtitle mb-0">
                @if ($loginMode === 'otp_only')
                    @lang('Enter your mobile number to receive a 6-digit OTP.')
                @else
                    @lang('Sign in to access your wishlist, orders & discreet checkout.')
                @endif
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small mb-3 rounded-1">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger py-2 px-3 small mb-3 rounded-1">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success py-2 px-3 small mb-3 rounded-1">
                {{ session('success') }}
            </div>
        @endif

        @if (app(\App\Services\GoKwikService::class)->isKwikPassEnabled())
            <div id="kwikpass-sso-container" class="mb-3">
                <button type="button" onclick="window.tsbOpenKwikPassLogin()" class="btn btn--base w-100 rounded-1 mb-2">
                    <i class="las la-bolt"></i> @lang('Instant Login with KwikPass OTP')
                </button>
            </div>
        @endif

        @if ($loginMode === 'both')
            <ul class="nav nav-pills nav-fill mb-4 tsb-split-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="otp-login-tab" data-bs-toggle="pill" data-bs-target="#otp-login-pane" type="button" role="tab">
                        @lang('Mobile + OTP')
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="password-login-tab" data-bs-toggle="pill" data-bs-target="#password-login-pane" type="button" role="tab">
                        @lang('Email / Password')
                    </button>
                </li>
            </ul>
        @endif

        <div class="{{ $loginMode === 'both' ? 'tab-content' : '' }}">
            @if ($showOtp)
                <div class="{{ $loginMode === 'both' ? 'tab-pane fade show active' : '' }}" id="otp-login-pane" role="tabpanel">
                    <form method="POST" action="{{ route('user.sendOtp') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="tsb-split-label" for="login-mobile">@lang('Contact No')</label>
                            <input type="tel" id="login-mobile" name="mobile" class="form-control tsb-split-input"
                                   value="{{ old('mobile', old('login')) }}" placeholder="@lang('Enter 10-digit mobile number')" required autofocus>
                        </div>

                        <button type="submit" class="btn tsb-split-btn w-100">
                            @lang('Send OTP')
                        </button>
                    </form>
                </div>
            @endif

            @if ($showPassword)
                <div class="{{ $loginMode === 'both' ? 'tab-pane fade' : '' }}" id="password-login-pane" role="tabpanel">
                    <form method="POST" action="{{ route('user.login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="tsb-split-label" for="login-username">@lang('Username or Email')</label>
                            <input id="login-username" type="text" name="username" class="form-control tsb-split-input"
                                   value="{{ old('username') }}" placeholder="@lang('Email or mobile number')" required>
                        </div>

                        <div class="mb-3">
                            <label class="tsb-split-label" for="password">@lang('Password')</label>
                            <input id="password" type="password" name="password" class="form-control tsb-split-input"
                                   placeholder="@lang('Password')" required autocomplete="current-password">
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3 small">
                            <label class="d-inline-flex align-items-center gap-2 text-muted m-0" style="cursor:pointer;">
                                <input class="form-check-input m-0" type="checkbox" name="remember">
                                <span>@lang('Remember Me')</span>
                            </label>
                            <a href="{{ route('user.password.request') }}" class="tsb-split-link">@lang('Forgot Password?')</a>
                        </div>

                        <button type="submit" class="btn tsb-split-btn w-100">
                            @lang('Sign In')
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <p class="text-center mt-4 mb-0 small text-muted">
            @lang("Don't have an account?")
            <a href="{{ route('user.register') }}" class="tsb-split-link fw-semibold ms-1">@lang('Sign Up')</a>
        </p>
    </x-frontend.auth-split>
@endsection
