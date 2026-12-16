@extends($activeTemplate . 'layouts.checkout')
@section('blade')
    <style>
        .tsb-cart-shell {
            background: #FFFFFF;
            border: 1px solid #EAD8D4;
            border-radius: 18px;
            box-shadow: 0 12px 36px rgba(89, 0, 24, 0.06);
            padding: 24px 28px;
        }
        .tsb-cart-shell .cart-body {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .tsb-cart-shell .single-product-item.cartItem {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px;
            border: 1px solid #F0E3DF;
            border-radius: 14px;
            background: #FFFAF8;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .tsb-cart-shell .single-product-item.cartItem:hover {
            border-color: rgba(120, 5, 31, 0.28);
            box-shadow: 0 6px 20px rgba(89, 0, 24, 0.05);
        }
        .tsb-cart-shell .single-product-item .thumb {
            width: 96px;
            height: 112px;
            flex-shrink: 0;
            border-radius: 12px;
            overflow: hidden;
            background: #FFF5F3;
            border: 1px solid #EAD8D4;
        }
        .tsb-cart-shell .single-product-item .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .tsb-cart-shell .single-product-item .content {
            flex: 1;
            min-width: 0;
        }
        .tsb-cart-shell .single-product-item .content-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 14px;
        }
        .tsb-cart-shell .single-product-item .title {
            font-family: 'Cormorant', Georgia, serif;
            font-size: 1.28rem;
            font-weight: 600;
            color: #23181C;
            text-decoration: none;
            display: block;
            margin-bottom: 4px;
            line-height: 1.25;
        }
        .tsb-cart-shell .single-product-item .title:hover {
            color: #78051F;
        }
        .tsb-cart-shell .single-product-item .text-muted {
            color: #6E5A60 !important;
            font-size: 0.84rem;
        }
        .tsb-cart-shell .cart-item-action {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tsb-cart-shell .cart-item-action button {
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
        .tsb-cart-shell .cart-item-action button:hover {
            border-color: #78051F;
            color: #78051F !important;
            background: #FDF2F4;
        }
        .tsb-cart-shell .content-bottom {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-top: 12px;
            border-top: 1px dashed #EAD8D4;
        }
        .tsb-cart-shell .quantity-input,
        .tsb-cart-shell .quantity {
            border: 1px solid rgba(120, 5, 31, 0.22);
            border-radius: 999px;
            background: #FFFFFF;
            overflow: hidden;
        }
        .tsb-cart-shell .total-price-text {
            font-size: 1.08rem;
            font-weight: 700;
            color: #590018;
        }
        .tsb-cart-shell .cart-footer {
            margin-top: 24px;
            background: #FFF5F3;
            border: 1px solid #EAD8D4;
            border-radius: 14px;
            padding: 20px 24px;
        }
        .tsb-cart-shell .apply-coupon-code {
            display: flex;
            gap: 8px;
            max-width: 340px;
        }
        .tsb-cart-shell .apply-coupon-code input {
            border-radius: 999px;
            border: 1px solid #DEC8C3;
            padding: 9px 16px;
            font-size: 0.88rem;
            background: #FFFFFF;
        }
        .tsb-cart-shell .apply-coupon-code button {
            border-radius: 999px;
            background: #23181C;
            color: #FFFFFF;
            border: none;
            padding: 0 20px;
            font-size: 0.84rem;
            font-weight: 600;
            transition: background-color 0.2s ease;
        }
        .tsb-cart-shell .apply-coupon-code button:hover:not(:disabled) {
            background: #78051F;
        }
        .tsb-cart-shell .cart-total-wrapper {
            padding-top: 12px;
            border-top: 1px solid #EAD8D4;
            font-size: 1.15rem;
            color: #23181C;
        }
        .tsb-cart-shell .cart-total-wrapper .amount {
            color: #590018;
            font-weight: 700;
        }
        .tsb-checkout-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #78051F 0%, #590018 100%);
            color: #FFFFFF !important;
            border: none;
            border-radius: 999px;
            padding: 13px 30px;
            font-size: 0.94rem;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-decoration: none;
            box-shadow: 0 8px 22px rgba(120, 5, 31, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .tsb-checkout-cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(120, 5, 31, 0.36);
            color: #FFFFFF !important;
        }
        .tsb-continue-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: 1.5px solid #78051F;
            color: #78051F !important;
            background: #FFFFFF;
            border-radius: 999px;
            padding: 11px 24px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .tsb-continue-btn:hover {
            background: #FDF2F4;
        }
        .tsb-empty-cart-card {
            background: #FFFFFF;
            border: 1px solid #EAD8D4;
            border-radius: 18px;
            padding: 56px 24px;
            text-align: center;
            box-shadow: 0 12px 36px rgba(89, 0, 24, 0.05);
        }
        @media (max-width: 575px) {
            .tsb-cart-shell {
                padding: 16px;
            }
            .tsb-cart-shell .single-product-item.cartItem {
                flex-direction: column;
                align-items: flex-start;
            }
            .tsb-cart-shell .single-product-item .thumb {
                width: 84px;
                height: 98px;
            }
        }
    </style>

    <div class="cart-container {{ !blank($cartData) ? 'tsb-cart-shell' : '' }}">
        @if (!blank($cartData))
            <div class="cart">
                <div class="cart-body">
                    @foreach ($cartData as $cartItem)
                        <x-dynamic-component :component="frontendComponent('cart-item')" :cartItem="$cartItem" />
                    @endforeach
                </div>
                <div class="cart-footer">
                    @include($activeTemplate . 'partials.cart_bottom')
                </div>
            </div>
        @else
            <div class="tsb-empty-cart-card">
                <div class="mb-3" style="width: 72px; height: 72px; border-radius: 999px; background: #FFF5F3; border: 1px solid #EAD8D4; display: inline-flex; align-items: center; justify-content: center; color: #78051F; font-size: 30px;">
                    <i class="las la-shopping-bag"></i>
                </div>
                <h5 style="font-family: 'Cormorant', Georgia, serif; font-size: 1.7rem; font-weight: 600; color: #23181C;">@lang('Your shopping bag is empty')</h5>
                <p class="text-muted mb-4" style="font-size: 0.92rem;">@lang('Explore our curated silhouettes and add your favourites to continue.')</p>
                <a href="{{ route('product.all') }}" class="tsb-checkout-cta-btn">@lang('Browse Collection')</a>
            </div>
        @endif
    </div>

    @if (!blank($cartData))
        @php $gkCartPageService = app(\App\Services\GoKwikService::class); @endphp
        <div class="mt-4 d-flex flex-wrap justify-content-between align-items-center gap-3 cart-next-step">
            <a href="{{ route('product.all') }}" class="tsb-continue-btn">
                <i class="las la-angle-left"></i> @lang('Continue Shopping')
            </a>

            <div class="d-flex flex-wrap align-items-center gap-3">
                @if ($gkCartPageService->showInCartPage())
                    <button type="button" onclick="window.tsbLaunchGoKwikCheckout(this)"
                            class="btn h-45 fw-semibold text-white px-4"
                            style="background: linear-gradient(135deg, #4A1525, #722138); border-radius: 999px;">
                        <span>@lang('Express Checkout via GoKwik')</span>
                    </button>
                @endif

                <a href="{{ route('checkout.index') }}" class="tsb-checkout-cta-btn">
                    <i class="las la-lock"></i> @lang('Proceed to Checkout') <i class="las la-angle-right"></i>
                </a>
            </div>
        </div>
    @endif
@endsection
