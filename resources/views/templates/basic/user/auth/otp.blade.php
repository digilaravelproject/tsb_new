@extends('Template::layouts.app')
@section('app')
    <x-frontend.auth-split defaultBanner="assets/images/TSB-Banner1.jpg">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="d-flex justify-content-center w-100">
                <img src="{{ siteLogo('dark') }}" alt="{{ gs('site_name', 'The Secret Boutique') }}" class="tsb-split-logo">
            </a>
            <h1 class="tsb-split-title mt-3 mb-1">@lang('Verify OTP')</h1>
            <p class="tsb-split-subtitle mb-0">
                @if (session('user_otp_email') && session('user_otp_mobile'))
                    @lang('Enter the 6-digit code sent to') {{ session('user_otp_email') }} &amp; {{ session('user_otp_mobile') }}.
                @elseif (session('user_otp_email'))
                    @lang('Enter the 6-digit code sent to') {{ session('user_otp_email') }}.
                @elseif (session('user_otp_mobile'))
                    @lang('Enter the 6-digit code sent to') {{ session('user_otp_mobile') }}.
                @else
                    @lang('Enter the 6-digit code sent to you.')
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

        <form action="{{ route('user.verifyOtp') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="tsb-split-label" for="otp-code">@lang('6-Digit OTP')</label>
                <input type="text" id="otp-code" name="otp" inputmode="numeric" maxlength="6"
                       class="form-control tsb-split-input text-center fw-bold fs-4"
                       style="letter-spacing: 0.45em;" placeholder="123456" required autofocus>
            </div>

            <button type="submit" class="btn tsb-split-btn w-100">
                @lang('Verify OTP')
            </button>
        </form>

        <p class="text-center mt-4 mb-0 small text-muted">
            @lang('Need to use a different account?')
            <a href="{{ route('user.login') }}" class="tsb-split-link fw-semibold ms-1">@lang('Back to Sign In')</a>
        </p>
    </x-frontend.auth-split>
@endsection
