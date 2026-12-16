@php
    $items = $summary['items'] ?? collect();
    $count = (int) ($summary['count'] ?? 0);
    $subtotal = (float) ($summary['subtotal'] ?? 0);
    $discount = (float) ($summary['discount'] ?? 0);
    $bogoDiscount = (float) ($summary['bogo_discount'] ?? 0);
    $total = (float) ($summary['total'] ?? 0);
    $bogoEnabled = (bool) ($summary['bogo_enabled'] ?? false);
    $offerType = (string) ($summary['offerType'] ?? \App\Models\Setting::getValue('smart_cart_offer_type', 'bogo'));
    $buyQty = (int) ($summary['bogo_buy_qty'] ?? 3);
    $freeQty = (int) ($summary['bogo_free_qty'] ?? 1);
    $remaining = (int) ($summary['bogo_remaining'] ?? $buyQty);
    $offerBadge = (string) ($summary['offerBadge'] ?? \App\Models\Setting::getValue('smart_cart_offer_badge', "PICK ANY {$buyQty} · {$freeQty} FREE"));
    $promoCouponCode = trim((string) ($summary['couponCode'] ?? \App\Models\Setting::getValue('smart_cart_coupon_code', '')));
    $upsellEnabled = filter_var(\App\Models\Setting::getValue('smart_cart_upsell_enabled', true), FILTER_VALIDATE_BOOLEAN);
    $upsellTitle = (string) ($summary['upsellTitle'] ?? \App\Models\Setting::getValue('smart_cart_upsell_title', "Pick any {$buyQty} — the {$buyQty}rd one is FREE"));
    $freeShipThreshold = (float) ($summary['freeShippingThreshold'] ?? \App\Models\Setting::getValue('free_shipping_threshold', 1499));
    $showGoKwikInDrawer = app(\App\Services\GoKwikService::class)->showInCartDrawer();
@endphp

<div class="tsb-smart-cart d-flex flex-column h-100">
    @php
        $freeShipRemaining = max(0, $freeShipThreshold - $subtotal);
        $freeShipPct = min(100, $freeShipThreshold > 0 ? round(($subtotal / $freeShipThreshold) * 100) : 100);
    @endphp

    {{-- Subtle 1-Line Free Shipping Strip --}}
    <div class="px-3 py-2 border-bottom" style="background: #fdf2f4; font-size: 12px; color: #5c0f1b;">
        <div class="d-flex align-items-center justify-content-between mb-1">
            @if ($freeShipRemaining > 0)
                <span>@lang('Add') <strong>{{ showAmount($freeShipRemaining) }}</strong> @lang('more for FREE shipping')</span>
            @else
                <span class="fw-semibold"><i class="las la-check-circle me-1"></i>@lang('FREE Express Shipping Unlocked')</span>
            @endif
            <span class="fw-semibold">{{ $freeShipPct }}%</span>
        </div>
        <div style="height: 3px; background: rgba(92,15,27,0.12); border-radius: 999px; overflow: hidden;">
            <div style="width: {{ $freeShipPct }}%; height: 100%; background: #5c0f1b; border-radius: 999px; transition: width 0.3s ease;"></div>
        </div>
    </div>

    @if ($bogoEnabled)
        <div class="mx-3 mt-3 mb-2 p-2 px-3 rounded-2 text-white" style="background: linear-gradient(135deg, #5d0e28 0%, #3d081a 100%);">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div>
                    @if ($bogoDiscount > 0)
                        <div class="small opacity-75">Offer Unlocked!</div>
                        <div class="fw-bold">You saved {{ showAmount($bogoDiscount) }} (FREE item applied)</div>
                    @else
                        <div class="small opacity-75">Add any {{ $remaining }} more</div>
                        <div class="fw-bold">Buy {{ $buyQty }}, Get {{ $freeQty }} FREE</div>
                    @endif
                </div>
                @if ($offerBadge !== '')
                    <span class="badge bg-white text-dark fw-semibold px-2 py-1" style="font-size: 10px;">{{ $offerBadge }}</span>
                @endif
            </div>
            <div class="d-flex align-items-center gap-1">
                @for ($step = 1; $step <= $buyQty; $step++)
                    @php
                        $filled = $bogoDiscount > 0 || ($count % $buyQty === 0 && $count > 0) ? true : ($step <= ($count % $buyQty));
                        $isFreeStep = $step > ($buyQty - $freeQty);
                    @endphp
                    <div class="flex-fill text-center rounded-2 py-1 fw-semibold"
                         style="font-size: 11px; border: 1px dashed rgba(255,255,255,0.45); {{ $filled ? 'background: rgba(255,255,255,0.25);' : 'background: rgba(0,0,0,0.18);' }}">
                        @if ($isFreeStep)
                            FREE {{ $filled ? '✓' : '' }}
                        @else
                            {{ $step }} {{ $filled ? '✓' : '' }}
                        @endif
                    </div>
                @endfor
            </div>
        </div>
    @endif

    @if ($promoCouponCode !== '')
        <div class="mx-3 mt-2 mb-1 px-3 py-2 rounded-2 d-flex align-items-center justify-content-between gap-2"
             style="background: #fdf2f4; border: 1px dashed rgba(92, 15, 27, 0.35); font-size: 12px; color: #5c0f1b;">
            <div class="d-flex align-items-center gap-2 text-truncate">
                <i class="las la-tag"></i>
                <span>@lang('Use code:') <strong class="font-monospace">{{ $promoCouponCode }}</strong></span>
            </div>
            <button type="button"
                    class="btn btn-sm fw-semibold"
                    style="background: #5c0f1b; color: #fff; font-size: 11px; border-radius: 4px; min-height: 32px; padding: 4px 12px;"
                    onclick="(function(btn){navigator.clipboard?.writeText(@js($promoCouponCode)); const orig=btn.textContent; btn.textContent='Copied!'; setTimeout(()=>btn.textContent=orig, 1500);})(this)">
                @lang('Copy')
            </button>
        </div>
    @endif

    <div class="flex-grow-1 overflow-auto px-3" style="flex: 1 1 auto; min-height: 0;">
        @forelse ($items as $item)
            @php
                $product = $item->product;
                $variant = $item->productVariant ?? $item->variant ?? null;
                $thumb = ($variant && !empty($variant->image))
                    ? asset($variant->image)
                    : ($product ? $product->mainImage(true) : asset('assets/images/default.png'));
                $unitPrice = $item->lineTotal() / max(1, (int) $item->quantity);
            @endphp
            <div class="d-flex gap-3 py-3 border-bottom align-items-start tsb-cart-item" data-cart-id="{{ $item->id }}" style="overflow: hidden; max-width: 100%;">
                <img src="{{ $thumb }}" alt="{{ $product?->name }}" class="rounded-2 object-fit-cover" style="width: 64px; height: 80px; flex-shrink: 0;">
                <div class="flex-grow-1" style="min-width: 0; overflow: hidden;">
                    <div class="fw-semibold text-dark text-truncate" style="font-size: 13px; max-width: 100%;">{{ $product?->name ?? 'Product' }}</div>
                    @if ($item->variant)
                        <div class="text-muted" style="font-size: 11px;">{{ $item->variant->name }}</div>
                    @endif
                    <div class="fw-bold text-dark mt-1" style="font-size: 13px;">{{ showAmount($item->lineTotal()) }}</div>
                    <div class="d-flex align-items-center gap-3 mt-2">
                        <div class="d-inline-flex align-items-center border rounded-2">
                            <button type="button" class="btn btn-sm px-2 py-0 border-0 tsb-qty-btn" style="min-width: 34px; min-height: 36px;" data-id="{{ $item->id }}" data-qty="{{ max(1, $item->quantity - 1) }}" {{ $item->quantity <= 1 ? 'disabled' : '' }}>−</button>
                            <span class="px-2 small fw-semibold">{{ $item->quantity }}</span>
                            <button type="button" class="btn btn-sm px-2 py-0 border-0 tsb-qty-btn" style="min-width: 34px; min-height: 36px;" data-id="{{ $item->id }}" data-qty="{{ $item->quantity + 1 }}">+</button>
                        </div>
                        <button type="button" class="btn btn-sm text-white tsb-remove-btn ms-auto" data-id="{{ $item->id }}" title="Remove" style="background: #dc2626; border-radius: 6px; width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center; padding: 0;">
                            <i class="las la-trash-alt" style="font-size: 14px;"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="las la-shopping-bag fs-1 text-muted"></i>
                <p class="text-muted mt-2 mb-0">@lang('Your cart is empty')</p>
            </div>
        @endforelse

        @if ($upsellEnabled && isset($upsells) && $upsells->isNotEmpty())
            <div class="tsb-you-might-like-panel d-none d-lg-flex flex-column" id="tsbYouMightLikePanel" style="position: fixed; right: 430px; top: 64px; bottom: 0; width: 220px; background: #FFFAF8; border-right: 1px solid rgba(0,0,0,0.08); border-top-left-radius: 10px; box-shadow: -8px 0 24px rgba(0,0,0,0.08); z-index: 1045; padding: 16px 14px; overflow-y: auto;">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <span class="fw-semibold text-dark" style="font-size: 14px;">{{ $upsellTitle ?: __('You might like') }}</span>
                    <button type="button" onclick="document.getElementById('tsbYouMightLikePanel').style.display='none'" style="background: none; border: none; font-size: 16px; color: #52525b; cursor: pointer; padding: 0;">✕</button>
                </div>
                <div class="d-flex flex-column gap-3">
                    @foreach ($upsells->take(3) as $up)
                        <div class="text-center pb-3 border-bottom">
                            <img src="{{ $up->mainImage(true) }}" alt="{{ $up->name }}" class="w-100 rounded-2 object-fit-cover mb-2" style="height: 145px;">
                            <div class="text-truncate fw-medium text-dark mb-1" style="font-size: 12.5px;">{{ $up->name }}</div>
                            <div class="fw-bold text-dark mb-2" style="font-size: 12.5px;">{{ showAmount($up->sale_price ?? $up->regular_price) }}</div>
                            <button type="button"
                                    class="btn btn-sm w-100 text-white fw-semibold py-1 tsb-upsell-add"
                                    style="background: #5c0f1b; font-size: 12px; border-radius: 5px;"
                                    data-product-id="{{ $up->id }}"
                                    data-product-type="{{ $up->product_type === 'variable' ? 2 : 1 }}">
                                @lang('Add To Cart')
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    @if ($items->isNotEmpty())
        <div class="pt-3 px-3 pb-3 border-top mt-auto" style="background: #FFFAF8;">
            @if ($discount > 0)
                <div class="d-flex justify-content-between small text-success fw-semibold mb-1">
                    <span>Offer / Coupon Savings</span>
                    <span>−{{ showAmount($discount) }}</span>
                </div>
            @endif
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-semibold text-dark" style="font-size: 14px;">@lang('Subtotal') ({{ $count }})</span>
                <span class="fw-bold text-dark" style="font-size: 16px;">{{ showAmount($total) }}</span>
            </div>
            <div class="d-flex gap-2 mb-2">
                <a href="{{ route('cart.page') }}" class="btn flex-fill fw-semibold py-2 rounded-2" style="background: #f4f4f5; color: #18181b; border: 1px solid rgba(0,0,0,0.1); font-size: 13.5px;">
                    @lang('View Cart')
                </a>
                <a href="{{ route('checkout.index') }}" class="btn flex-fill text-white fw-semibold py-2 rounded-2" style="background: #5c0f1b; font-size: 13.5px;">
                    @lang('Secure Checkout')
                </a>
            </div>
            @if ($showGoKwikInDrawer)
                <button type="button" onclick="window.tsbLaunchGoKwikCheckout(this)" class="btn w-100 text-white fw-semibold py-2 rounded-2 mb-2" style="background: #18181b; font-size: 13px;">
                    @lang('Express Checkout via GoKwik')
                </button>
            @endif
            <div class="text-center text-muted mt-1" style="font-size: 10.5px;">
                UPI · Cards · COD Available · 100% Discreet Packaging
            </div>
        </div>
    @endif
</div>
