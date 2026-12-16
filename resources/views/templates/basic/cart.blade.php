@extends($activeTemplate . 'layouts.checkout')
@section('blade')
    <style>
        .tsb-cart-items-panel {
            background: #FFFFFF;
            border: 1px solid #EAD8D4;
            border-radius: 16px;
            overflow: hidden;
        }
        .tsb-cart-panel-head {
            padding: 16px 24px;
            background: #FFFAF8;
            border-bottom: 1px solid #EAD8D4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6E5A60;
        }
        .tsb-cart-items-panel .cart-body {
            display: flex;
            flex-direction: column;
        }
        .tsb-cart-items-panel .single-product-item.cartItem {
            display: flex;
            align-items: flex-start;
            gap: 22px;
            padding: 24px;
            background: transparent;
            border: none;
            border-bottom: 1px solid #F0E3DF;
            border-radius: 0;
            margin: 0;
            transition: background-color 0.2s ease;
        }
        .tsb-cart-items-panel .single-product-item.cartItem:last-child {
            border-bottom: none;
        }
        .tsb-cart-items-panel .single-product-item.cartItem:hover {
            background: #FFFCFB;
        }
        .tsb-cart-items-panel .single-product-item .thumb {
            width: 108px;
            height: 132px;
            flex-shrink: 0;
            border-radius: 12px;
            overflow: hidden;
            background: #FFF5F3;
            border: 1px solid #EAD8D4;
        }
        .tsb-cart-items-panel .single-product-item .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .tsb-cart-items-panel .single-product-item .content {
            flex: 1;
            min-width: 0;
        }
        .tsb-cart-items-panel .single-product-item .content-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 16px;
        }
        .tsb-cart-items-panel .single-product-item .title {
            font-family: 'Cormorant', Georgia, serif;
            font-size: 1.32rem;
            font-weight: 600;
            color: #23181C;
            text-decoration: none;
            display: block;
            margin-bottom: 6px;
            line-height: 1.25;
        }
        .tsb-cart-items-panel .single-product-item .title:hover {
            color: #78051F;
        }
        .tsb-cart-items-panel .single-product-item .text-muted {
            color: #6E5A60 !important;
            font-size: 0.85rem;
            line-height: 1.5;
        }
        .tsb-cart-items-panel .cart-item-action {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .tsb-cart-items-panel .cart-item-action button {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            border: 1px solid #EAD8D4;
            background: #FFFFFF;
            color: #6E5A60 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        .tsb-cart-items-panel .cart-item-action button:hover {
            border-color: #78051F;
            color: #78051F !important;
            background: #FDF2F4;
        }
        .tsb-cart-items-panel .content-bottom {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-top: 14px;
            border-top: 1px dashed #EFE2DE;
        }
        .tsb-cart-items-panel .quantity-input,
        .tsb-cart-items-panel .quantity {
            border: 1px solid rgba(120, 5, 31, 0.24);
            border-radius: 999px;
            background: #FFFFFF;
            overflow: hidden;
        }
        .tsb-cart-items-panel .total-price-text {
            font-size: 1.12rem;
            font-weight: 700;
            color: #590018;
        }

        /* Right Sticky Order Summary Card */
        .tsb-cart-summary-card {
            background: #FFFFFF;
            border: 1px solid #EAD8D4;
            border-radius: 16px;
            padding: 26px;
            position: sticky;
            top: 96px;
            box-shadow: 0 12px 34px rgba(89, 0, 24, 0.05);
        }
        .tsb-summary-title {
            font-family: 'Cormorant', Georgia, serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: #23181C;
            padding-bottom: 14px;
            margin-bottom: 18px;
            border-bottom: 1px solid #F0E3DF;
        }
        .tsb-cart-summary-card .coupon-content {
            padding: 0 0 16px !important;
            border-bottom: 1px solid #F0E3DF;
            margin-bottom: 16px;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 14px !important;
        }
        .tsb-cart-summary-card .apply-coupon-code {
            display: flex;
            gap: 8px;
            width: 100%;
        }
        .tsb-cart-summary-card .apply-coupon-code input {
            flex: 1;
            border-radius: 999px;
            border: 1px solid #DEC8C3;
            padding: 10px 16px;
            font-size: 0.88rem;
            background: #FFFAF8;
        }
        .tsb-cart-summary-card .apply-coupon-code button {
            border-radius: 999px;
            background: #23181C;
            color: #FFFFFF;
            border: none;
            padding: 0 20px;
            font-size: 0.84rem;
            font-weight: 600;
            transition: background-color 0.2s ease;
        }
        .tsb-cart-summary-card .apply-coupon-code button:hover:not(:disabled) {
            background: #78051F;
        }
        .tsb-cart-summary-card .subtotal-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            font-size: 0.95rem;
        }
        .tsb-cart-summary-card .coupon-inner {
            justify-content: space-between !important;
            font-size: 0.9rem;
        }
        .tsb-cart-summary-card .cart-total-wrapper {
            justify-content: space-between !important;
            align-items: center;
            padding-top: 14px;
            margin-top: 4px;
            border-top: 1px solid #EAD8D4;
            font-size: 1.15rem;
            font-weight: 600;
            color: #23181C;
        }
        .tsb-cart-summary-card .cart-total-wrapper .amount {
            color: #590018;
            font-size: 1.3rem;
            font-weight: 700;
        }
        .tsb-checkout-cta-btn {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #78051F 0%, #590018 100%);
            color: #FFFFFF !important;
            border: none;
            border-radius: 999px;
            padding: 14px 28px;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-decoration: none;
            box-shadow: 0 8px 22px rgba(120, 5, 31, 0.26);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .tsb-checkout-cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(120, 5, 31, 0.36);
            color: #FFFFFF !important;
        }
        .tsb-cart-trust-list {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px dashed #EAD8D4;
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 0.82rem;
            color: #6E5A60;
        }
        .tsb-cart-trust-list i {
            color: #78051F;
            font-size: 1rem;
        }
        .tsb-empty-cart-card {
            background: #FFFFFF;
            border: 1px solid #EAD8D4;
            border-radius: 18px;
            padding: 64px 24px;
            text-align: center;
            max-width: 620px;
            margin: 0 auto;
        }
        @media (max-width: 575px) {
            .tsb-cart-items-panel .single-product-item.cartItem {
                flex-direction: column;
                padding: 18px;
            }
            .tsb-cart-items-panel .single-product-item .thumb {
                width: 88px;
                height: 104px;
            }
        }
    </style>

    @if (!blank($cartData))
        @php $gkCartPageService = app(\App\Services\GoKwikService::class); @endphp
        <div class="row g-4 align-items-start cart-container">
            {{-- Left 8 Columns: Spacious Editorial Cart Items --}}
            <div class="col-lg-8">
                <div class="tsb-cart-items-panel">
                    <div class="tsb-cart-panel-head">
                        <span>@lang('Your Selected Pieces') ({{ count($cartData) }})</span>
                        <span>@lang('Discreet Packaging Included')</span>
                    </div>
                    <div class="cart-body">
                        @foreach ($cartData as $cartItem)
                            <x-dynamic-component :component="frontendComponent('cart-item')" :cartItem="$cartItem" />
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right 4 Columns: Sticky Order Summary --}}
            <div class="col-lg-4">
                <div class="tsb-cart-summary-card">
                    <h2 class="tsb-summary-title">@lang('Order Summary')</h2>

                    <div class="cart-footer">
                        @include($activeTemplate . 'partials.cart_bottom')
                    </div>

                    <div class="mt-4 d-grid gap-2.5">
                        <a href="{{ route('checkout.index') }}" class="tsb-checkout-cta-btn">
                            <i class="las la-lock"></i> @lang('Proceed to Checkout') <i class="las la-angle-right"></i>
                        </a>

                        @if ($gkCartPageService->showInCartPage())
                            <button type="button" onclick="window.tsbLaunchGoKwikCheckout(this)"
                                    class="btn h-45 fw-semibold text-white w-100"
                                    style="background: linear-gradient(135deg, #4A1525, #722138); border-radius: 999px;">
                                <span>@lang('Express Checkout via GoKwik')</span>
                            </button>
                        @endif
                    </div>

                    <div class="tsb-cart-trust-list">
                        <div class="d-flex align-items-center gap-2">
                            <i class="las la-box"></i>
                            <span>@lang('100% Plain, Unmarked Discreet Packaging')</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="las la-shield-alt"></i>
                            <span>@lang('256-Bit SSL Encrypted Razorpay & COD')</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="las la-shipping-fast"></i>
                            <span>@lang('Tracked Express Delivery via Shiprocket')</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="tsb-empty-cart-card">
            <div class="mb-3" style="width: 72px; height: 72px; border-radius: 999px; background: #FFF5F3; border: 1px solid #EAD8D4; display: inline-flex; align-items: center; justify-content: center; color: #78051F; font-size: 30px;">
                <i class="las la-shopping-bag"></i>
            </div>
            <h5 style="font-family: 'Cormorant', Georgia, serif; font-size: 1.8rem; font-weight: 600; color: #23181C;">@lang('Your shopping bag is empty')</h5>
            <p class="text-muted mb-4" style="font-size: 0.94rem;">@lang('Explore our curated silhouettes and add your favourites to continue.')</p>
            <a href="{{ route('product.all') }}" class="tsb-checkout-cta-btn" style="display: inline-flex; width: auto;">@lang('Browse Collection')</a>
        </div>
    @endif
@endsection
