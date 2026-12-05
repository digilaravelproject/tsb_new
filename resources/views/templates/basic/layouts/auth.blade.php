@extends('Template::layouts.app')
@section('app')
    @php
        $bgImage = getContent('auth_pages_bg.content', true);
    @endphp

    <div class="auth-section auth-section--light py-60" @if (@$bgImage->data_values->image) style="background-image: url('{{ frontendImage('auth_pages_bg', @$bgImage->data_values->image) }}');" @endif>
        @yield('content')
    </div>
@endsection

@push('style')
    <style>
        body {
            padding-bottom: 0 !important;
            background-color: #fdf6f7;
        }
        .auth-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: radial-gradient(circle at top, #fff9fa 0%, #fdf2f4 100%);
            padding: 2rem 0;
        }
        .auth-form {
            background: #ffffff;
            border: 1px solid #eedce0;
            border-radius: 18px;
            padding: 2.5rem 2.25rem;
            box-shadow: 0 24px 60px rgba(105, 6, 36, 0.08);
            max-width: 460px;
            margin: 0 auto;
        }
        .auth-form__head .logo {
            text-align: center;
        }
        .auth-form__head .logo img {
            max-height: 62px;
            width: auto;
            display: inline-block;
        }
        .auth-form__head h3,
        .auth-form__head h4,
        .auth-form__head h5,
        .auth-form .modal-title {
            font-family: var(--font-serif, 'Playfair Display', Georgia, serif);
            color: #1f1216;
            font-weight: 700;
        }
        .auth-form .form--label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #2d1a20;
            margin-bottom: 0.4rem;
        }
        .auth-form .form--control,
        .auth-form .form-control {
            border: 1px solid #e5d8db !important;
            border-radius: 10px !important;
            padding: 0.65rem 0.9rem !important;
            font-size: 0.9rem !important;
            color: #1f1216 !important;
            background-color: #fffbfc !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
        }
        .auth-form .form--control:focus,
        .auth-form .form-control:focus {
            border-color: #690624 !important;
            box-shadow: 0 0 0 3px rgba(105, 6, 36, 0.1) !important;
            background-color: #ffffff !important;
        }
        .auth-form .btn--base {
            background-color: #690624 !important;
            border-color: #690624 !important;
            color: #ffffff !important;
            border-radius: 999px !important;
            height: 46px;
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            transition: background-color 0.2s ease !important;
        }
        .auth-form .btn--base:hover {
            background-color: #4d041a !important;
            border-color: #4d041a !important;
            color: #ffffff !important;
        }
        .auth-form .text--base,
        .auth-form a.text--base {
            color: #690624 !important;
        }
        .auth-form .text--base:hover,
        .auth-form a.text--base:hover {
            color: #4d041a !important;
        }
        .auth-form .form-check-input:checked {
            background-color: #690624 !important;
            border-color: #690624 !important;
        }
    </style>
@endpush
