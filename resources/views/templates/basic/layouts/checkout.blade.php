@extends('Template::layouts.master')

@section('content')
    <div class="container py-60" style="max-width: 1320px;">
        @if (!empty($pageTitle))
            <div class="mb-4 pb-3 border-bottom d-flex flex-wrap align-items-baseline justify-content-between gap-2" style="border-color: #EAD8D4 !important;">
                <h1 class="mb-0" style="font-family: 'Cormorant', Georgia, serif; font-size: clamp(1.9rem, 2.8vw, 2.4rem); font-weight: 600; color: #23181C; letter-spacing: 0.01em;">
                    {{ __($pageTitle) }}
                </h1>
                @if (Route::is('cart.page'))
                    <a href="{{ route('product.all') }}" class="text-decoration-none fw-medium" style="color: #78051F; font-size: 0.9rem;">
                        <i class="las la-arrow-left me-1"></i>@lang('Continue Shopping')
                    </a>
                @endif
            </div>
        @endif

        @yield('blade')
    </div>
@endsection
