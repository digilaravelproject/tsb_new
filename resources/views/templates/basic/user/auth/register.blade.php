@extends('Template::layouts.app')
@section('app')
    @php
        $loginMode = gs('user_login_mode', 'otp_only');
    @endphp

    <x-frontend.auth-split defaultBanner="assets/images/TSB-Banner2.jpg">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="d-flex justify-content-center w-100">
                <img src="{{ siteLogo('dark') }}" alt="{{ gs('site_name', 'The Secret Boutique') }}" class="tsb-split-logo">
            </a>
            <h1 class="tsb-split-title mt-3 mb-1">@lang('Sign Up')</h1>
            <p class="tsb-split-subtitle mb-0">@lang('Join The Secret Boutique for discreet luxury & seamless checkout.')</p>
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

        <form action="{{ route('user.register') }}" method="POST">
            @csrf
            <div class="row g-2 mb-3">
                <div class="col-12 col-sm-6">
                    <label class="tsb-split-label" for="firstname">@lang('First Name')</label>
                    <input id="firstname" type="text" class="form-control tsb-split-input" name="firstname"
                           value="{{ old('firstname') }}" placeholder="@lang('First name')" required>
                </div>
                <div class="col-12 col-sm-6">
                    <label class="tsb-split-label" for="lastname">@lang('Last Name')</label>
                    <input id="lastname" type="text" class="form-control tsb-split-input" name="lastname"
                           value="{{ old('lastname') }}" placeholder="@lang('Last name')" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="tsb-split-label" for="phone">@lang('Contact No')</label>
                <input id="phone" type="tel" class="form-control tsb-split-input" name="phone"
                       value="{{ old('phone') }}" placeholder="@lang('10-digit mobile number')" required>
            </div>

            <div class="mb-3">
                <label class="tsb-split-label" for="email">@lang('Email')</label>
                <input id="email" type="email" class="form-control tsb-split-input" name="email"
                       value="{{ old('email') }}" placeholder="@lang('Email address')" required>
            </div>

            @if ($loginMode !== 'otp_only')
                <div class="mb-3">
                    <label class="tsb-split-label" for="password">@lang('Password')</label>
                    <input id="password" type="password" class="form-control tsb-split-input" name="password"
                           placeholder="@lang('Password')" required autocomplete="new-password">
                </div>

                <div class="mb-3">
                    <label class="tsb-split-label" for="password-confirm">@lang('Confirm password')</label>
                    <input id="password-confirm" type="password" class="form-control tsb-split-input" name="password_confirmation"
                           placeholder="@lang('Confirm password')" required>
                </div>
            @endif

            <x-captcha />

            @php
                $policyPages = getContent('policy_pages.element', false, null, true);
            @endphp
            @if ($policyPages->count() > 0)
                <div class="mb-3">
                    <label class="d-flex align-items-center gap-2 small text-muted" style="cursor:pointer;">
                        <input class="form-check-input m-0" type="checkbox" id="agree" name="agree" @checked(old('agree')) required
                               style="width: 18px; height: 18px; min-width: 18px; border-radius: 2px; border: 1.5px solid #9e9396; cursor: pointer;">
                        <span>
                            @lang('I agree with')
                            @foreach ($policyPages as $policy)
                                <a href="{{ route('policy.pages', $policy->slug) }}" class="tsb-split-link" target="_blank">{{ __($policy->data_values->title) }}</a>@if (!$loop->last), @endif
                            @endforeach
                        </span>
                    </label>
                </div>
            @endif

            <button type="submit" class="btn tsb-split-btn w-100">
                {{ $loginMode === 'otp_only' ? __('Send OTP & Create Account') : __('Create account') }}
            </button>

            <p class="text-center mt-4 mb-0 small text-muted">
                @lang('Already have an account?')
                <a href="{{ route('user.login') }}" class="tsb-split-link fw-semibold ms-1">@lang('Login')</a>
            </p>
        </form>
    </x-frontend.auth-split>
@endsection
