@extends($activeTemplate . 'layouts.checkout')
@section('blade')
    <style>
        #tsbCartPage .tsb-cart-items-panel {
            background: #FFFAF8 !important;
            border: 1px solid #EAD8D4 !important;
            border-radius: 16px !important;
            overflow: hidden !important;
            box-shadow: 0 10px 30px rgba(89, 0, 24, 0.05) !important;
        }
        #tsbCartPage .tsb-cart-panel-head {
            padding: 15px 24px !important;
            background: linear-gradient(135deg, #78051F 0%, #590018 100%) !important;
            color: #FFFFFF !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            align-items: center !important;
            justify-content: space-between !important;
            font-size: 0.78rem !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.08em !important;
        }
        #tsbCartPage .cart-body {
            display: flex !important;
            flex-direction: column !important;
            padding: 0 !important;
            margin: 0 !important;
            background: #FFFAF8 !important;
        }
        #tsbCartPage .cart-body .single-product-item.cartItem {
            display: flex !important;
            align-items: center !important;
            gap: 20px !important;
            padding: 22px 24px !important;
            margin: 0 !important;
            background: #FFFAF8 !important;
            border: none !important;
            border-bottom: 1px solid #F0E3DF !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            transition: background-color 0.2s ease !important;
        }
        #tsbCartPage .cart-body .single-product-item.cartItem:last-child {
            border-bottom: none !important;
        }
        #tsbCartPage .cart-body .single-product-item.cartItem:hover {
            background: #FFF2EE !important;
        }
        #tsbCartPage .cart-body .single-product-item .thumb {
            width: 100px !important;
            height: 120px !important;
            flex-shrink: 0 !important;
            border-radius: 12px !important;
            overflow: hidden !important;
            background: #FFF5F3 !important;
            border: 1px solid #EAD8D4 !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        #tsbCartPage .cart-body .single-product-item .thumb img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block !important;
        }
        #tsbCartPage .cart-body .content {
            flex: 1 !important;
            min-width: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 12px !important;
            padding: 0 !important;
        }
        #tsbCartPage .cart-body .content-top {
            display: flex !important;
            justify-content: space-between !important;
            align-items: flex-start !important;
            gap: 16px !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        #tsbCartPage .cart-body .content-top-left {
            flex: 1 !important;
            min-width: 0 !important;
        }
        #tsbCartPage .cart-body .single-product-item .title {
            font-family: 'Cormorant', Georgia, serif !important;
            font-size: 1.32rem !important;
            font-weight: 600 !important;
            color: #23181C !important;
            text-decoration: none !important;
            display: block !important;
            margin-bottom: 4px !important;
            line-height: 1.25 !important;
        }
        #tsbCartPage .cart-body .single-product-item .title:hover {
            color: #78051F !important;
        }
        #tsbCartPage .cart-body .single-product-item .text-muted {
            color: #6E5A60 !important;
            font-size: 0.84rem !important;
            line-height: 1.45 !important;
        }
        #tsbCartPage .cart-body .cart-item-action {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            flex-shrink: 0 !important;
            position: static !important;
        }
        #tsbCartPage .cart-body .cart-item-action button {
            width: 40px !important;
            height: 40px !important;
            border-radius: 999px !important;
            border: 1px solid #EAD8D4 !important;
            background: #FFF5F3 !important;
            color: #78051F !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.2s ease !important;
        }
        #tsbCartPage .cart-body .cart-item-action button:hover {
            border-color: #78051F !important;
            background: #78051F !important;
            color: #FFFFFF !important;
        }
        #tsbCartPage .cart-body .content-bottom {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 16px !important;
            width: 100% !important;
            padding: 10px 0 0 !important;
            margin: 0 !important;
            border-top: 1px solid #F5EAE7 !important;
        }
        #tsbCartPage .cart-body .quantity-input,
        #tsbCartPage .cart-body .quantity {
            display: inline-flex !important;
            align-items: center !important;
            height: 44px !important;
            padding: 0 6px !important;
            gap: 4px !important;
            border: 1px solid rgba(120, 5, 31, 0.24) !important;
            border-radius: 999px !important;
            background: #FFF5F3 !important;
            overflow: hidden !important;
        }
        #tsbCartPage .cart-body .quantity-input button,
        #tsbCartPage .cart-body .quantity button,
        #tsbCartPage .cart-body .qtyButton {
            width: 32px !important;
            height: 32px !important;
            border-radius: 999px !important;
            border: none !important;
            background: #FFFAF8 !important;
            color: #590018 !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            margin: 0 !important;
            transition: background-color 0.18s ease, color 0.18s ease !important;
        }
        #tsbCartPage .cart-body .quantity-input button:hover:not(:disabled),
        #tsbCartPage .cart-body .quantity button:hover:not(:disabled),
        #tsbCartPage .cart-body .qtyButton:hover:not(:disabled) {
            background: #78051F !important;
            color: #FFFFFF !important;
        }
        #tsbCartPage .cart-body .quantity-input input,
        #tsbCartPage .cart-body .quantity input,
        #tsbCartPage .cart-body .quantity-field {
            width: 40px !important;
            height: 100% !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent !important;
            text-align: center !important;
            font-size: 0.95rem !important;
            font-weight: 600 !important;
            color: #23181C !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        #tsbCartPage .cart-body .total-price-text {
            font-size: 1.12rem !important;
            font-weight: 700 !important;
            color: #590018 !important;
        }

        /* Right Order Summary Card */
        #tsbCartPage .tsb-cart-summary-card {
            background: #FFFAF8 !important;
            border: 1px solid #EAD8D4 !important;
            border-radius: 16px !important;
            padding: 24px !important;
            box-shadow: 0 10px 30px rgba(89, 0, 24, 0.05) !important;
        }
        @media (min-width: 992px) {
            #tsbCartPage .tsb-cart-summary-card {
                position: sticky !important;
                top: 96px !important;
            }
        }
        #tsbCartPage .tsb-summary-title {
            font-family: 'Cormorant', Georgia, serif !important;
            font-size: 1.55rem !important;
            font-weight: 600 !important;
            color: #590018 !important;
            padding-bottom: 12px !important;
            margin: 0 0 18px !important;
            border-bottom: 1px solid #F0E3DF !important;
        }
        #tsbCartPage .tsb-cart-summary-card .coupon-content {
            padding: 0 0 16px !important;
            margin: 0 0 16px !important;
            border-bottom: 1px solid #F0E3DF !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 14px !important;
        }
        #tsbCartPage .tsb-cart-summary-card .apply-coupon-code {
            display: flex !important;
            gap: 8px !important;
            width: 100% !important;
        }
        #tsbCartPage .tsb-cart-summary-card .apply-coupon-code input {
            flex: 1 !important;
            min-width: 0 !important;
            border-radius: 999px !important;
            border: 1px solid #DEC8C3 !important;
            padding: 10px 16px !important;
            font-size: 0.88rem !important;
            background: #FFFAF8 !important;
            color: #23181C !important;
        }
        #tsbCartPage .tsb-cart-summary-card .apply-coupon-code button {
            min-height: 44px !important;
            border-radius: 999px !important;
            background: #78051F !important;
            color: #FFFFFF !important;
            border: none !important;
            padding: 0 20px !important;
            font-size: 0.84rem !important;
            font-weight: 600 !important;
            transition: background-color 0.2s ease !important;
        }
        #tsbCartPage .tsb-cart-summary-card .apply-coupon-code button:hover:not(:disabled) {
            background: #590018 !important;
        }
        #tsbCartPage .tsb-cart-summary-card .subtotal-wrapper {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            font-size: 0.95rem !important;
        }
        #tsbCartPage .tsb-cart-summary-card .coupon-inner {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            width: 100% !important;
            font-size: 0.9rem !important;
        }
        #tsbCartPage .tsb-cart-summary-card .cart-total-wrapper {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            width: 100% !important;
            padding: 14px 0 0 !important;
            margin: 4px 0 0 !important;
            border-top: 1px solid #EAD8D4 !important;
            font-size: 1.12rem !important;
            font-weight: 600 !important;
            color: #23181C !important;
        }
        #tsbCartPage .tsb-cart-summary-card .cart-total-wrapper .amount {
            color: #590018 !important;
            font-size: 1.32rem !important;
            font-weight: 700 !important;
        }
        #tsbCartPage .tsb-checkout-cta-btn {
            display: flex !important;
            width: 100% !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            background: linear-gradient(135deg, #78051F 0%, #590018 100%) !important;
            color: #FFFFFF !important;
            border: none !important;
            border-radius: 999px !important;
            padding: 14px 28px !important;
            font-size: 0.95rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.03em !important;
            text-decoration: none !important;
            box-shadow: 0 8px 22px rgba(120, 5, 31, 0.26) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease !important;
        }
        #tsbCartPage .tsb-checkout-cta-btn:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 12px 28px rgba(120, 5, 31, 0.36) !important;
            color: #FFFFFF !important;
        }
        #tsbCartPage .tsb-gokwik-btn {
            display: flex !important;
            width: 100% !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            background: linear-gradient(135deg, #4A1525 0%, #722138 100%) !important;
            color: #FFFFFF !important;
            border: 1px solid rgba(114, 33, 56, 0.35) !important;
            border-radius: 999px !important;
            padding: 13px 24px !important;
            font-size: 0.92rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.02em !important;
            cursor: pointer !important;
            box-shadow: 0 6px 18px rgba(74, 21, 37, 0.2) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease !important;
        }
        #tsbCartPage .tsb-gokwik-btn:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 10px 24px rgba(74, 21, 37, 0.28) !important;
            color: #FFFFFF !important;
        }
        #tsbCartPage .tsb-cart-trust-list {
            margin-top: 18px !important;
            padding: 14px 16px !important;
            border-radius: 12px !important;
            background: #FFF5F3 !important;
            border: 1px solid #F0E3DF !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
            font-size: 0.82rem !important;
            color: #590018 !important;
        }
        #tsbCartPage .tsb-cart-trust-list i {
            color: #78051F !important;
            font-size: 1rem !important;
        }
        #tsbCartPage .tsb-empty-cart-card {
            background: #FFFAF8 !important;
            border: 1px solid #EAD8D4 !important;
            border-radius: 18px !important;
            padding: 64px 24px !important;
            text-align: center !important;
            max-width: 620px !important;
            margin: 0 auto !important;
        }
        @media (max-width: 575px) {
            #tsbCartPage .cart-body .single-product-item.cartItem {
                flex-direction: column !important;
                align-items: flex-start !important;
                padding: 18px !important;
            }
            #tsbCartPage .cart-body .single-product-item .thumb {
                width: 88px !important;
                height: 104px !important;
            }
        }
    </style>

    <div id="tsbCartPage">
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
                                <button type="button" onclick="window.tsbLaunchGoKwikCheckout(this)" class="tsb-gokwik-btn">
                                    <i class="las la-bolt"></i>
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
    </div>
@endsection
