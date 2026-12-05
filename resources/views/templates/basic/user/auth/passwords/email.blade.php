@extends('Template::layouts.auth')
@section('content')
    @php
        $content = getContent('forgot_password_page.content', true);
    @endphp


    <div class="container">
        <div class="row g-4 gy-lg-0  @if($content->data_values->image) justify-content-between @else justify-content-center @endif flex-wrap-reverse align-items-center">
            @if($content->data_values->image)
                <div class="col-lg-6 col-xxl-7 d-none d-lg-block">
                    <div class="text-center pe-xl-5">
                        <img src="{{ frontendImage('forgot_password_page', @$content->data_values->image, '600x840') }}" alt="image" class="img-fluid">
                    </div>
                </div>
            @endif

            <div class="@if($content->data_values->image) col-lg-6 col-xxl-5 @else col-xl-5 col-lg-7 col-md-9 @endif">
                <div class="auth-form">
                    <div class="auth-form__head text-center pb-0 mb-4">
                        <div class="logo mb-3">
                            <a href="{{ route('home') }}"><img src="{{ siteLogo('dark') }}" alt="@lang('logo')" style="max-height: 60px; margin: 0 auto; display: block;"></a>
                        </div>
                    </div>
                    <div class="auth-form__body">

                        <div class="text-center mb-4">
                            <h4 class="mb-2 lh-1 tsb-auth-title">{{ __(@$content->data_values->title ?: 'Reset Password') }}</h4>
                            <p class="short_desc text-muted small mb-0">{{ __(@$content->data_values->description ?: 'Enter your email or username to reset your password.') }}</p>
                        </div>

                        <form method="POST" action="{{ route('user.password.email') }}" class="verify-gcaptcha">
                            @csrf

                            @if ($errors->any())
                                <div class="alert alert-danger py-2 px-3 small mb-3 rounded-3">
                                    @foreach ($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger py-2 px-3 small mb-3 rounded-3">
                                    {{ session('error') }}
                                </div>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success py-2 px-3 small mb-3 rounded-3">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (session('status'))
                                <div class="alert alert-success py-2 px-3 small mb-3 rounded-3">
                                    {{ session('status') }}
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-12 form-group">
                                    <label for="account-identifier" class="form-label">@lang('Email or Username')</label>
                                    <input class="form-control form--control" type="text" name="value" value="{{ old('value') }}" autocomplete="email" id="account-identifier" placeholder="@lang('Enter your email or username')" required autofocus>
                                </div>

                                <div class="col-12">
                                    <x-captcha />
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn--base h-45 w-100">@lang('Submit')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
