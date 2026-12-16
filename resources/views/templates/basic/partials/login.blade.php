@php
    $content = getContent('login_page.content', true)->data_values;
    $idPrefix = isset($idPrefix) ? $idPrefix : '';
    $loginMode = gs('user_login_mode', 'otp_only');
    $otpChannel = \App\Models\Setting::getValue('otp_channel', 'email');
    if (! in_array($otpChannel, ['email', 'sms', 'both'], true)) {
        $otpChannel = 'email';
    }
    $showOtp = in_array($loginMode, ['otp_only', 'both'], true);
    $showPassword = in_array($loginMode, ['password_only', 'both'], true);
@endphp

<div class="tsb-auth-header text-center mb-4">
    <h4 class="tsb-auth-title mb-1">{{ @$content->heading ?: __('Welcome Back') }}</h4>
    <p class="tsb-auth-subtitle mb-0">
        @if ($loginMode === 'otp_only')
            @if ($otpChannel === 'email')
                @lang('Enter your email address to receive a 6-digit login OTP.')
            @elseif ($otpChannel === 'sms')
                @lang('Enter your mobile number to receive a 6-digit login OTP.')
            @else
                @lang('Enter your email or mobile number to receive a 6-digit login OTP.')
            @endif
        @else
            @lang('Sign in to access your wishlist, orders & discreet checkout.')
        @endif
    </p>
</div>

@if ($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-3 rounded-3">
        {{ $errors->first() }}
    </div>
@endif

<div class="login-wrapper tsb-auth-wrapper">
    @php $gkLoginService = app(\App\Services\GoKwikService::class); @endphp
    @if ($gkLoginService->isKwikPassEnabled())
        <div class="mb-3 space-y-2 text-center">
            <div id="kwikpass-sso-container" logo="{{ $gkLoginService->pdpBaseUrl() }}/kwikpass/assets/icons/kwik_pass_logo.svg" class="mb-2"></div>
            <button type="button" onclick="window.tsbOpenKwikPassLogin()"
                    class="btn w-100 fw-semibold text-white mb-2"
                    style="background: linear-gradient(135deg, #4A1525, #722138); border-radius: 8px; padding: 10px 14px;">
                @lang('Instant Login with KwikPass OTP')
            </button>
            <div class="text-center small text-muted mb-2">@lang('or continue below')</div>
        </div>
    @endif

    @if ($loginMode === 'both')
        <ul class="nav nav-pills nav-fill mb-3 p-1 rounded-pill" style="background:#fdf6f7;border:1px solid #eedce0;" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill py-1.5 small fw-semibold" id="{{$idPrefix}}modal-otp-tab" data-bs-toggle="pill" data-bs-target="#{{$idPrefix}}modal-otp-pane" type="button" role="tab">
                    @if ($otpChannel === 'email')
                        @lang('Email + OTP')
                    @elseif ($otpChannel === 'sms')
                        @lang('Mobile + OTP')
                    @else
                        @lang('Email / Mobile + OTP')
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill py-1.5 small fw-semibold" id="{{$idPrefix}}modal-pw-tab" data-bs-toggle="pill" data-bs-target="#{{$idPrefix}}modal-pw-pane" type="button" role="tab">@lang('Email / Password')</button>
            </li>
        </ul>
    @endif

    <div class="{{ $loginMode === 'both' ? 'tab-content' : '' }}">
        @if ($showOtp)
            <div class="{{ $loginMode === 'both' ? 'tab-pane fade show active' : '' }}" id="{{$idPrefix}}modal-otp-pane" role="tabpanel">
                <form method="POST" action="{{ route('user.sendOtp') }}" class="sign-in-form">
                    @csrf
                    @if ($otpChannel === 'email' || $otpChannel === 'both')
                        <div class="form-group mb-3">
                            <label class="form--label tsb-auth-label" for="{{$idPrefix}}login-email">@lang('Email Address')</label>
                            <input type="email" class="form--control tsb-auth-input" name="email" id="{{$idPrefix}}login-email" value="{{ old('email') }}" placeholder="@lang('Enter your email address')" @if($otpChannel === 'email') required @endif>
                        </div>
                    @endif

                    @if ($otpChannel === 'sms' || $otpChannel === 'both')
                        <div class="form-group mb-3">
                            <label class="form--label tsb-auth-label" for="{{$idPrefix}}login-mobile">@lang('Contact No')</label>
                            <input type="tel" class="form--control tsb-auth-input" name="mobile" id="{{$idPrefix}}login-mobile" value="{{ old('mobile', old('login')) }}" placeholder="@lang('Enter 10-digit mobile number')" @if($otpChannel === 'sms') required @endif>
                        </div>
                    @endif

                    @if ($otpChannel === 'both')
                        <p class="text-muted small mb-3">@lang('Enter your email, mobile number, or both to receive your OTP.')</p>
                    @endif

                    <button type="submit" class="btn tsb-auth-submit-btn w-100 mt-1">@lang('SEND OTP')</button>

                    <p class="create-accounts text-center mb-0 mt-3">
                        <span class="tsb-auth-footer-text">
                            @lang('Don\'t have an account?') <a href="{{ route('user.register') }}" class="tsb-auth-link fw-semibold">@lang('Create An Account')</a>
                        </span>
                    </p>
                </form>
            </div>
        @endif

        @if ($showPassword)
            <div class="{{ $loginMode === 'both' ? 'tab-pane fade' : '' }}" id="{{$idPrefix}}modal-pw-pane" role="tabpanel">
                <form method="POST" action="{{ route('user.login') }}" class="sign-in-form">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="form--label tsb-auth-label" for="{{$idPrefix}}login-username">@lang('Username or Email')</label>
                        <input type="text" class="form--control tsb-auth-input" name="username" id="{{$idPrefix}}login-username" value="{{ old('username') }}" placeholder="@lang('Enter your username or email')" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form--label tsb-auth-label" for="{{$idPrefix}}login-password">@lang('Password')</label>
                        <input type="password" class="form--control tsb-auth-input" name="password" id="{{$idPrefix}}login-password" placeholder="@lang('Enter your password')" required>
                    </div>

                    <div class="form-group mb-4">
                        <div class="d-flex gap-2 flex-wrap justify-content-between align-items-center">
                            <div class="form-check form--check d-flex gap-1 align-items-center mb-0">
                                <label class="form-check-label m-0 lh-1 d-flex align-items-center tsb-auth-remember">
                                    <input class="form-check-input me-2 tsb-auth-checkbox" type="checkbox" name="remember" id="{{$idPrefix}}remember-me">@lang('Remember Me')
                                </label>
                            </div>

                            <a href="{{ route('user.password.request') }}" class="tsb-auth-link">
                                @lang('Forgot Password?')
                            </a>
                        </div>
                    </div>

                    <x-captcha></x-captcha>

                    <button type="submit" class="btn tsb-auth-submit-btn w-100">@lang('SIGN IN')</button>

                    <p class="create-accounts text-center mb-0 mt-3">
                        <span class="tsb-auth-footer-text">
                            @lang('Don\'t have an account?') <a href="{{ route('user.register') }}" class="tsb-auth-link fw-semibold">@lang('Create An Account')</a>
                        </span>
                    </p>
                </form>
            </div>
        @endif
    </div>

    @include('Template::partials.social_login')
</div>

@push('style')
    <style>
        #loginModal .modal-content {
            border: 1px solid #e6dfe1;
            border-radius: 2px !important;
            box-shadow: 0 20px 50px rgba(45, 10, 22, 0.16);
            background-color: #ffffff;
        }
        #loginModal .modal-body {
            padding: 2.25rem 2rem 2rem;
        }
        #loginModal .modal-close-btn {
            color: #6b5b60;
            background: #fdf6f7;
            border-radius: 50%;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #f0e4e7;
            transition: all 0.2s ease;
        }
        #loginModal .modal-close-btn:hover {
            background: #690624;
            color: #ffffff;
            border-color: #690624;
        }
        .tsb-auth-title {
            font-family: var(--font-serif, 'Playfair Display', Georgia, serif);
            font-size: 1.65rem;
            font-weight: 700;
            color: #1f1216;
            letter-spacing: -0.01em;
        }
        .tsb-auth-subtitle {
            font-size: 0.875rem;
            color: #6b5b60;
        }
        .tsb-auth-label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #2d1a20;
            margin-bottom: 0.4rem;
        }
        .tsb-auth-input {
            border: 1px solid #d5cdd0 !important;
            border-radius: 2px !important;
            padding: 0.72rem 0.9rem !important;
            font-size: 0.92rem !important;
            color: #1a1214 !important;
            background-color: #ffffff !important;
            box-shadow: none !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
        }
        .tsb-auth-input:focus {
            border-color: #690624 !important;
            box-shadow: 0 0 0 3px rgba(105, 6, 36, 0.1) !important;
            background-color: #ffffff !important;
        }
        .tsb-auth-remember {
            font-size: 0.85rem;
            color: #4a3a3f;
            cursor: pointer;
        }
        .tsb-auth-checkbox:checked {
            background-color: #690624 !important;
            border-color: #690624 !important;
        }
        .tsb-auth-link {
            color: #690624 !important;
            font-size: 0.85rem;
            text-decoration: none;
            transition: opacity 0.2s ease;
        }
        .tsb-auth-link:hover {
            color: #4d041a !important;
            text-decoration: underline;
        }
        .tsb-auth-submit-btn {
            background-color: #690624 !important;
            border-color: #690624 !important;
            color: #ffffff !important;
            border-radius: 2px !important;
            height: 46px;
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            transition: background-color 0.2s ease, transform 0.15s ease !important;
        }
        .tsb-auth-submit-btn:hover {
            background-color: #4d041a !important;
            border-color: #4d041a !important;
            color: #ffffff !important;
        }
        .tsb-auth-footer-text {
            font-size: 0.875rem;
            color: #6b5b60;
        }
        .form--check .form-check-input {
            margin-top: 1px !important;
        }
    </style>
@endpush
