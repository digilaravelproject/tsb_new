<div class="cart-items-wrapper">
    @forelse ($cartItems as $cartItem)
        <x-dynamic-component :component="frontendComponent('cart-item')" :cartItem="$cartItem" :isCartPage="false" />
    @empty
        <div class="single-product-item no_data">
            <div class="no_data-thumb">
                <img src="{{ getImage('assets/images/empty_cart.png') }}" alt="img">
            </div>
            <h6>@lang('Your cart is empty')</h6>
        </div>
    @endforelse
</div>

@if ($subtotal > 0)
    <div class="cart-bottom">
        @include($activeTemplate . 'partials.cart_bottom')
        @if ($cartItems->count() > 0)
            @php $gkCartService = app(\App\Services\GoKwikService::class); @endphp
            <div class="btn-wrapper text-end d-flex flex-column gap-2 mt-3">
                @if ($gkCartService->showInCartDrawer())
                    <button type="button" onclick="window.tsbLaunchGoKwikCheckout(this)"
                            class="btn w-100 fw-semibold text-white"
                            style="background: linear-gradient(135deg, #4A1525, #722138); border-radius: 10px; padding: 11px 16px;">
                        <span>@lang('Express Checkout via GoKwik')</span>
                    </button>
                @endif

                @php
                    $route = cartManager()->checkPhysicalProductExistence()
                        ? route('checkout.shipping.info')
                        : route('checkout.payment.methods');
                @endphp

                @auth
                    <a class="btn btn--base w-100" href="{{ $route }}">@lang('Checkout')</a>
                @else
                    <button class="btn btn--base w-100 login-trigger" data-bs-toggle="modal" data-bs-target="@if(gs('guest_checkout'))#loginAndGuestModal @else #loginModal @endif">@lang('Checkout')</button>
                @endauth
            </div>
        @endif
    </div>
@endif
