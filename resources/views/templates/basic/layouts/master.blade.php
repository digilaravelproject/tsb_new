@extends('Template::layouts.app')
@section('app')
    @include('Template::partials.header')

    <main>
        @yield('content')
    </main>

    @if (!Route::is('cart.page'))
        <style>
            @media (min-width: 768px) {
                #cart-sidebar-area.site-sidebar {
                    width: 430px !important;
                    max-width: 92vw !important;
                    padding: 0 !important;
                }
            }
            #cart-sidebar-area:not(.active):not(.show) #tsbYouMightLikePanel {
                display: none !important;
            }
        </style>
        <div class="site-sidebar cart-sidebar-area" id="cart-sidebar-area">
            <div class="top-content d-flex align-items-center justify-content-between px-3 py-3" style="background: #5c0f1b; color: #ffffff;">
                <div class="d-flex align-items-baseline gap-2">
                    <h5 class="cart-sidebar-area__title mb-0" style="font-size: 17px; font-weight: 600; color: #ffffff; font-family: inherit;">@lang('Shopping Cart')</h5>
                    <a href="{{ route('cart.page') }}" style="font-size: 12px; color: rgba(255,255,255,0.85); font-weight: 500; text-decoration: underline;">@lang('View Bag')</a>
                </div>
                <button type="button" class="sidebar-close-btn" style="position: static !important; width: 30px; height: 30px; border-radius: 50%; background: rgba(255,255,255,0.15); color: #ffffff; border: none; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; cursor: pointer;">
                    <i class="las la-times"></i>
                </button>
            </div>
            <div class="cart-products cart--products">
                @include('Template::partials.smart_cart_drawer', [
                    'summary' => app(\App\Services\CartService::class)->getSummary(),
                    'upsells' => \App\Models\Product::published()->where('product_type', 'simple')->latest('id')->limit(6)->get(),
                ])
            </div>
        </div>
    @endif

    @if (gs('product_wishlist'))
        <div class="site-sidebar cart-sidebar-area wishlist-sidebar" id="wish-sidebar-area">
            <button class="sidebar-close-btn"><i class="las la-times"></i></button>
            <div class="top-content d-flex gap-2">
                <h5 class="cart-sidebar-area__title">@lang('My Wishlist')</h5> <a href="{{ route('wishlist.page') }}" class="text-muted text-decoration-underline">@lang('Wishlist Page')</a>
            </div>
            <div class="cart-products wish--products"></div>
        </div>
    @endif

    @auth
        <div class="site-sidebar sidebar-nav" id="authSidebarMenu">
            <button type="button" class="sidebar-close-btn"><i class="las la-times"></i></button>

            <ul class="text--white login-user-menu">
                @include('Template::user.partials.sidebar')
            </ul>
        </div>
    @endauth

    <a class="scrollToTop" href="javascript:void(0)"><i class="las la-angle-up"></i></a>
    @php
        $cookie = App\Models\Frontend::where('data_keys', 'cookie.data')->first();
    @endphp

    @if ($cookie->data_values->status == Status::ENABLE && !\Cookie::get('gdpr_cookie'))
        <div class="cookies-card text-center hide">
            <div class="cookies-card__icon bg--base">
                <i class="las la-cookie-bite"></i>
            </div>
            <p class="mt-4 cookies-card__content">{{ $cookie->data_values->short_desc }} <a href="{{ route('cookie.policy') }}" target="_blank" class="text--base">@lang('Learn more')</a></p>
            <div class="cookies-card__btn mt-4">
                <a class="btn btn--base w-100 policy h-45" href="javascript:void(0)">@lang('Allow')</a>
            </div>
        </div>
    @endif

    @include('Template::partials.footer')

    @guest
        <div class="modal custom--modal fade" id="loginModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="close modal-close-btn" data-bs-dismiss="modal" aria-label="Close">
                            <i class="las la-times"></i>
                        </button>

                        @include('Template::partials.login')
                    </div>
                </div>
            </div>
        </div>
    @endguest

    @if (gs('guest_checkout'))
        @guest
            @include('Template::partials.guest_user_info')
        @endguest
    @endif
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";
            $(document).on('click', '.login-trigger', function() {
                $(".sidebar-close-btn").trigger('click');
            });

            $('.policy').on('click', function() {
                $.get("{{ route('cookie.accept') }}", function(response) {
                    $('.cookies-card').addClass('d-none');
                });
            });
        })(jQuery);
    </script>

    <x-frontend.visermart-script />
@endpush

@push('style-lib')
    <script src="{{ asset($activeTemplateTrue . 'js/lazyload.js') }}"></script>
@endpush
