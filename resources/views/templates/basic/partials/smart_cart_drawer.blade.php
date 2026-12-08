@php
    $items = $summary['items'] ?? collect();
    $count = (int) ($summary['count'] ?? 0);
    $subtotal = (float) ($summary['subtotal'] ?? 0);
    $discount = (float) ($summary['discount'] ?? 0);
    $bogoDiscount = (float) ($summary['bogo_discount'] ?? 0);
    $total = (float) ($summary['total'] ?? 0);
    $bogoEnabled = (bool) ($summary['bogo_enabled'] ?? false);
    $buyQty = (int) ($summary['bogo_buy_qty'] ?? 3);
    $freeQty = (int) ($summary['bogo_free_qty'] ?? 1);
    $remaining = (int) ($summary['bogo_remaining'] ?? $buyQty);
    $offerBadge = \App\Models\Setting::getValue('smart_cart_offer_badge', "PICK ANY {$buyQty} · {$freeQty} FREE");
    $upsellEnabled = filter_var(\App\Models\Setting::getValue('smart_cart_upsell_enabled', true), FILTER_VALIDATE_BOOLEAN);
    $upsellTitle = \App\Models\Setting::getValue('smart_cart_upsell_title', "Pick any {$buyQty} — the {$buyQty}rd one is FREE");
    $gokwikEnabled = app(\App\Services\GoKwikService::class)->isEnabled();
@endphp

<div class="tsb-smart-cart d-flex flex-column h-100">
    @if ($bogoEnabled)
        <div class="p-3 rounded-3 mb-3 text-white" style="background: linear-gradient(135deg, #5d0e28 0%, #3d081a 100%);">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div>
                    @if ($bogoDiscount > 0)
                        <div class="small opacity-75">Offer Unlocked!</div>
                        <div class="fw-bold">You saved {{ showAmount($bogoDiscount) }} (FREE item applied)</div>
                    @else
                        <div class="small opacity-75">Add any {{ $remaining }} more</div>
                        <div class="fw-bold">Your {{ $buyQty }}rd piece is FREE</div>
                    @endif
                </div>
                <span class="badge bg-white text-dark fw-semibold px-2 py-1" style="font-size: 10px;">{{ $offerBadge }}</span>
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

    <div class="flex-grow-1 overflow-auto pe-1" style="min-height: 0; max-height: calc(100vh - 280px);">
        @forelse ($items as $item)
            @php
                $product = $item->product;
                $thumb = $product ? $product->mainImage(true) : asset('assets/images/default.png');
                $unitPrice = $item->lineTotal() / max(1, (int) $item->quantity);
            @endphp
            <div class="d-flex gap-3 py-3 border-bottom align-items-start tsb-cart-item" data-cart-id="{{ $item->id }}">
                <img src="{{ $thumb }}" alt="{{ $product?->name }}" class="rounded-2 object-fit-cover" style="width: 68px; height: 84px; flex-shrink: 0;">
                <div class="flex-grow-1 min-w-0">
                    <div class="fw-semibold text-dark text-truncate" style="font-size: 13px;">{{ $product?->name ?? 'Product' }}</div>
                    @if ($item->variant)
                        <div class="text-muted" style="font-size: 11px;">{{ $item->variant->name }}</div>
                    @endif
                    <div class="fw-bold text-dark mt-1" style="font-size: 13px;">{{ showAmount($item->lineTotal()) }}</div>
                    <div class="d-flex align-items-center gap-3 mt-2">
                        <div class="d-inline-flex align-items-center border rounded-2">
                            <button type="button" class="btn btn-sm px-2 py-0 border-0 tsb-qty-btn" data-id="{{ $item->id }}" data-qty="{{ max(1, $item->quantity - 1) }}" {{ $item->quantity <= 1 ? 'disabled' : '' }}>−</button>
                            <span class="px-2 small fw-semibold">{{ $item->quantity }}</span>
                            <button type="button" class="btn btn-sm px-2 py-0 border-0 tsb-qty-btn" data-id="{{ $item->id }}" data-qty="{{ $item->quantity + 1 }}">+</button>
                        </div>
                        <button type="button" class="btn btn-link btn-sm p-0 text-muted text-decoration-underline tsb-remove-btn" data-id="{{ $item->id }}" style="font-size: 12px;">Remove</button>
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
            <div class="mt-3 pt-2">
                <div class="fw-semibold text-dark mb-2" style="font-size: 12px;">{{ $upsellTitle }}</div>
                <div class="d-flex gap-2 overflow-auto pb-2">
                    @foreach ($upsells as $up)
                        <div class="border rounded-3 p-2 bg-white flex-shrink-0" style="width: 132px;">
                            <img src="{{ $up->mainImage(true) }}" alt="{{ $up->name }}" class="w-100 rounded-2 object-fit-cover mb-1" style="height: 96px;">
                            <div class="text-truncate fw-medium text-dark" style="font-size: 11px;">{{ $up->name }}</div>
                            <div class="fw-bold text-dark mb-1" style="font-size: 11px;">{{ showAmount($up->sale_price ?? $up->regular_price) }}</div>
                            <button type="button"
                                    class="btn btn-sm w-100 text-white fw-semibold py-1 tsb-upsell-add"
                                    style="background: #5d0e28; font-size: 11px;"
                                    data-product-id="{{ $up->id }}"
                                    data-product-type="{{ $up->product_type === 'variable' ? 2 : 1 }}">
                                + Add
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    @if ($items->isNotEmpty())
        <div class="pt-3 border-top mt-2 bg-white">
            @if ($discount > 0)
                <div class="d-flex justify-content-between small text-success fw-semibold mb-1">
                    <span>Offer / Coupon Savings</span>
                    <span>−{{ showAmount($discount) }}</span>
                </div>
            @endif
            <div class="text-center text-muted mb-2" style="font-size: 11px;">
                Plain packaging · 7-day returns · Fast delivery
            </div>
            @if ($gokwikEnabled)
                <button type="button" onclick="window.tsbLaunchGoKwikCheckout(this)" class="btn w-100 text-white fw-bold py-2 rounded-3" style="background: #5d0e28;">
                    Checkout securely · {{ showAmount($total) }}
                </button>
            @else
                <a href="{{ url('/checkout') }}" class="btn w-100 text-white fw-bold py-2 rounded-3" style="background: #5d0e28;">
                    Checkout securely · {{ showAmount($total) }}
                </a>
            @endif
            <div class="text-center text-muted mt-1" style="font-size: 10px;">
                UPI · Cards · COD Available · Plain Packaging
            </div>
        </div>
    @endif
</div>
