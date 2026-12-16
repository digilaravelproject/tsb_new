@extends('Template::layouts.app')
@section('app')
    @include('Template::partials.header')

    <main>
        @yield('content')
    </main>

    <style>
        #cart-sidebar-area.site-sidebar {
            width: 430px !important;
            max-width: 100vw !important;
            padding: 0 !important;
            background: #FFFAF8 !important;
        }
        #cart-sidebar-area:not(.active):not(.show) #tsbYouMightLikePanel {
            display: none !important;
        }
    </style>
    <div class="site-sidebar cart-sidebar-area" id="cart-sidebar-area">
        <div class="top-content d-flex align-items-center justify-content-between px-3 py-3" style="background: #5c0f1b; color: #ffffff;">
            <div class="d-flex align-items-baseline gap-2">
                <h5 class="cart-sidebar-area__title mb-0" style="font-size: 17px; font-weight: 600; color: #ffffff; font-family: inherit;">@lang('Shopping Cart')</h5>
            </div>
            <button type="button" class="sidebar-close-btn" aria-label="@lang('Close shopping cart')" style="position: static !important; width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.15); color: #ffffff; border: none; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; cursor: pointer;">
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

    @if (gs('product_wishlist'))
        <style>
            #wish-sidebar-area.site-sidebar {
                width: 430px !important;
                max-width: 100vw !important;
                padding: 0 !important;
                background: #FFFAF8 !important;
            }
        </style>
        <div class="site-sidebar cart-sidebar-area wishlist-sidebar" id="wish-sidebar-area">
            <div class="top-content d-flex align-items-center justify-content-between px-3 py-3" style="background: #5c0f1b; color: #ffffff;">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="cart-sidebar-area__title mb-0" style="font-size: 17px; font-weight: 600; color: #ffffff; font-family: inherit;">@lang('My Wishlist')</h5>
                    <a href="{{ route('wishlist.page') }}" style="font-size: 11px; color: #ffffff; background: rgba(255,255,255,0.16); padding: 3px 10px; border-radius: 999px; text-decoration: none; font-weight: 500;">@lang('View All')</a>
                </div>
                <button type="button" class="sidebar-close-btn" aria-label="@lang('Close shopping cart')" style="position: static !important; width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.15); color: #ffffff; border: none; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; cursor: pointer;">
                    <i class="las la-times"></i>
                </button>
            </div>
            <div class="cart-products wish--products p-3"></div>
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
        <div class="modal custom--modal fade" id="loginModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered tsb-split-login-dialog" role="document">
                <div class="modal-content tsb-split-login-content">
                    <div class="tsb-split-login-grid">
                        <div class="tsb-login-brand-pane">
                            <div class="tsb-login-brand-inner">
                                <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="tsb-login-brand-logo">
                                <h3 class="tsb-login-brand-headline">@lang('Login now to avail best offers!')</h3>
                                <p class="tsb-login-brand-sub">@lang('Discreet packaging, VIP member pricing & instant order tracking.')</p>
                            </div>
                        </div>
                        <div class="tsb-login-form-pane modal-body">
                            <button type="button" class="close modal-close-btn" data-bs-dismiss="modal" aria-label="Close">
                                <i class="las la-times"></i>
                            </button>

                            @include('Template::partials.login')
                        </div>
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
