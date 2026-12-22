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
                    style="background: #0B0D14; border-radius: 10px; padding: 10px 14px;">
                @lang('Instant Login with KwikPass OTP')
            </button>
            <div class="text-center small text-muted mb-2">@lang('or continue below')</div>
        </div>
    @endif

    @if ($loginMode === 'both')
        <ul class="nav nav-pills nav-fill mb-3 p-1 rounded-pill" style="background:#F4F5F7;border:1px solid #E5E7EB;" role="tablist">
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
                            <label class="form--label tsb-auth-label" for="{{$idPrefix}}login-mobile">@lang('Mobile Number')</label>
                            <div class="tsb-phone-group">
                                <span class="tsb-phone-prefix">+91</span>
                                <input type="tel" inputmode="numeric" maxlength="10" class="form--control tsb-auth-input tsb-phone-input" name="mobile" id="{{$idPrefix}}login-mobile" value="{{ old('mobile', old('login')) }}" placeholder="@lang('Enter Mobile Number')" @if($otpChannel === 'sms') required @endif>
                            </div>
                        </div>
                    @endif

                    @if ($otpChannel === 'both')
                        <p class="text-muted small mb-3">@lang('Enter your email, mobile number, or both to receive your OTP.')</p>
                    @endif

                    <button type="submit" class="btn tsb-auth-submit-btn w-100 mt-1">@lang('SEND OTP')</button>

                    <div class="tsb-login-consent mt-3">
                        <label class="d-flex align-items-start gap-2 mb-0 text-muted" style="font-size: 12px; cursor: pointer;">
                            <input type="checkbox" class="form-check-input tsb-auth-checkbox mt-1" checked required>
                            <span>@lang('I agree to The Secret Boutique using my details for login & offers.') <a href="{{ route('policy.pages', 'privacy-policy') }}" class="tsb-auth-link" style="font-size: 12px;">@lang('Read details')</a></span>
                        </label>
                    </div>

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
        .tsb-split-login-dialog {
            max-width: 780px !important;
        }
        #loginModal .modal-content.tsb-split-login-content {
            border: none !important;
            border-radius: 18px !important;
            box-shadow: 0 24px 60px rgba(11, 13, 20, 0.30) !important;
            background-color: #FFFFFF !important;
            overflow: hidden !important;
            padding: 0 !important;
        }
        .tsb-split-login-grid {
            display: grid;
            grid-template-columns: 44% 56%;
            min-height: 360px;
        }
        .tsb-login-brand-pane {
            background: #0B0D14;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2.25rem 1.75rem;
            position: relative;
        }
        .tsb-login-brand-pane::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: #B8F227;
        }
        .tsb-login-brand-logo {
            max-height: 60px;
            max-width: 210px;
            width: auto;
            object-fit: contain;
            margin: 0 auto 1.25rem;
            display: block;
            background: #FFFFFF;
            padding: 8px 14px;
            border-radius: 12px;
        }
        .tsb-login-brand-headline {
            font-family: var(--font-serif, 'Poppins', Georgia, serif);
            font-size: 1.45rem;
            font-weight: 600;
            color: #FFFFFF;
            margin-bottom: 0.5rem;
            line-height: 1.25;
        }
        .tsb-login-brand-sub {
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.72);
            margin: 0;
            line-height: 1.5;
        }
        #loginModal .modal-body.tsb-login-form-pane {
            padding: 2.25rem 2rem 2rem !important;
            background-color: #FFFFFF !important;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        #loginModal .modal-close-btn {
            position: absolute;
            top: 14px;
            right: 14px;
            color: #0B0D14;
            background: #F4F5F7;
            border-radius: 50%;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #E5E7EB;
            transition: all 0.2s ease;
            z-index: 5;
        }
        #loginModal .modal-close-btn:hover {
            background: #0B0D14;
            color: #B8F227;
            border-color: #0B0D14;
        }
        .tsb-phone-group {
            display: flex;
            align-items: stretch;
            gap: 8px;
        }
        .tsb-phone-prefix {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 14px;
            background: #F4F5F7;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            color: #0B0D14;
            flex-shrink: 0;
        }
        .tsb-phone-input {
            flex: 1 1 auto;
            min-width: 0;
        }
        .tsb-auth-title {
            font-family: var(--font-serif, 'Poppins', Georgia, serif);
            font-size: 1.55rem;
            font-weight: 700;
            color: #0B0D14;
            letter-spacing: -0.01em;
        }
        .tsb-auth-subtitle {
            font-size: 0.84rem;
            color: #6B7280;
        }
        .tsb-auth-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #0B0D14;
            margin-bottom: 0.4rem;
        }
        .tsb-auth-input {
            border: 1px solid #D1D5DB !important;
            border-radius: 10px !important;
            padding: 0.72rem 0.9rem !important;
            font-size: 0.92rem !important;
            color: #0B0D14 !important;
            background-color: #FFFFFF !important;
            box-shadow: none !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
        }
        .tsb-auth-input:focus {
            border-color: #0B0D14 !important;
            box-shadow: 0 0 0 3px rgba(184, 242, 39, 0.35) !important;
            background-color: #FFFFFF !important;
        }
        .tsb-auth-remember {
            font-size: 0.85rem;
            color: #374151;
            cursor: pointer;
        }
        .tsb-auth-checkbox:checked {
            background-color: #0B0D14 !important;
            border-color: #0B0D14 !important;
        }
        .tsb-auth-link {
            color: #0B0D14 !important;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 2px;
            transition: opacity 0.2s ease;
        }
        .tsb-auth-link:hover {
            color: #0B0D14 !important;
            opacity: 0.72;
        }
        .tsb-auth-submit-btn {
            background-color: #B8F227 !important;
            border-color: #B8F227 !important;
            color: #0B0D14 !important;
            border-radius: 10px !important;
            height: 46px;
            font-size: 0.875rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            transition: background-color 0.2s ease, transform 0.15s ease !important;
        }
        .tsb-auth-submit-btn:hover {
            background-color: #a7df1c !important;
            border-color: #a7df1c !important;
            color: #0B0D14 !important;
        }
        .tsb-auth-footer-text {
            font-size: 0.85rem;
            color: #6B7280;
        }
        .form--check .form-check-input {
            margin-top: 1px !important;
        }
        @media (max-width: 767.98px) {
            .tsb-split-login-grid {
                grid-template-columns: 1fr;
            }
            .tsb-login-brand-pane {
                padding: 1.35rem 1.25rem;
            }
            .tsb-login-brand-logo {
                max-height: 44px;
                margin-bottom: 0.65rem;
            }
            .tsb-login-brand-headline {
                font-size: 1.2rem;
            }
            .tsb-login-brand-sub {
                display: none;
            }
            #loginModal .modal-body.tsb-login-form-pane {
                padding: 1.5rem 1.25rem !important;
            }
        }
    </style>
@endpush
