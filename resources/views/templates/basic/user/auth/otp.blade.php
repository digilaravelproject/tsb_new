@extends('Template::layouts.auth')
@section('content')
    @php
        $loginContent = getContent('login_page.content', true);
    @endphp
    <div class="container">
        <div class="row g-4 gy-lg-0 @if ($loginContent->data_values->image) justify-content-between @else justify-content-center @endif flex-wrap-reverse align-items-center">
            @if ($loginContent->data_values->image)
                <div class="col-lg-6 col-xxl-7 d-none d-lg-block">
                    <div class="text-center pe-xl-5">
                        <img src="{{ frontendImage('login_page', @$loginContent->data_values->image, '600x840') }}" alt="image" class="img-fluid">
                    </div>
                </div>
            @endif

            <div class="@if ($loginContent->data_values->image) col-lg-6 col-xxl-5 @else col-xl-5 col-lg-7 col-md-9 @endif">
                <div class="auth-form">
                    <div class="auth-form__head text-center">
                        <div class="logo">
                            <a href="{{ route('home') }}"><img src="{{ siteLogo('dark') }}" alt="@lang('logo')"></a>
                        </div>

                    </div>
                    <div class="auth-form__body">
                        <form action="{{ route('user.verifyOtp') }}" method="POST" class="cmn-form">
                                @csrf
                            
                                <div class="form-group">
                                    <label>Enter OTP</label>
                                    <input type="text"
                                           name="otp"
                                           class="form-control"
                                           maxlength="6"
                                           required autofocus>
                                </div>
                            
                                <button type="submit" class="btn btn--md btn--base sm-text h-45 w-100">
                                    Verify & Login
                                </button>
                            </form>
                        @include('Template::partials.social_login')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
