@extends('Template::layouts.auth')
@section('content')
    <div class="container">
        <div class="d-flex justify-content-center">
            <div class="verification-code-wrapper">
                <div class="verification-area">
                    <div class="auth-form__head text-center pb-0 mb-4">
                        <div class="logo mb-3">
                            <a href="{{ route('home') }}"><img src="{{ siteLogo('dark') }}" alt="@lang('logo')" style="max-height: 60px; margin: 0 auto; display: block;"></a>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <h5 class="mb-2 lh-1">@lang('Verify Email Address')</h5>
                        <p class="short_desc text-muted small mb-0">@lang('A 6 digit verification code sent to your email address') : {{ showEmailAddress($email) }}</p>
                    </div>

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

                    <form action="{{ route('user.password.verify.code') }}" method="POST" class="submit-form">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">

                        @include('Template::partials.verification_code')

                        <div class="form-group">
                            <button type="submit" class="btn btn--base h-45 w-100">@lang('Submit')</button>
                        </div>

                        <div class="form-group">
                            @lang('Please check including your Junk/Spam Folder. if not found, you can')
                            <a href="{{ route('user.password.request') }}" class="text--base">@lang('Try to send again')</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
