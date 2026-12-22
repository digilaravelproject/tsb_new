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

<style>
    .tsb-smart-cart {
        background: #FFFFFF;
        color: #0B0D14;
    }
    .tsb-smart-cart .tsb-btn-lime {
        background: #B8F227;
        color: #0B0D14;
        border: 1px solid #B8F227;
        transition: background 0.18s ease, transform 0.12s ease;
    }
    .tsb-smart-cart .tsb-btn-lime:hover {
        background: #a7df1c;
        border-color: #a7df1c;
        color: #0B0D14;
    }
    .tsb-smart-cart .tsb-btn-dark {
        background: #0B0D14;
        color: #FFFFFF;
        border: 1px solid #0B0D14;
        transition: background 0.18s ease, color 0.18s ease;
    }
    .tsb-smart-cart .tsb-btn-dark:hover {
        background: #B8F227;
        border-color: #B8F227;
        color: #0B0D14;
    }
    .tsb-smart-cart .tsb-btn-outline {
        background: #FFFFFF;
        color: #0B0D14;
        border: 1.5px solid #0B0D14;
        transition: background 0.18s ease;
    }
    .tsb-smart-cart .tsb-btn-outline:hover {
        background: #F4F5F7;
        color: #0B0D14;
    }
    /* Desktop Floating Side Panel */
    #tsbYouMightLikePanel {
        position: fixed;
        right: 430px;
        top: 64px;
        bottom: 0;
        width: 244px;
        background: #FFFFFF;
        border-right: 1px solid #ECEEF2;
        border-top-left-radius: 14px;
        box-shadow: -10px 0 30px rgba(11, 13, 20, 0.10);
        z-index: 1045;
        padding: 16px 14px;
        overflow-y: auto;
    }
    #tsbYouMightLikePanel.is-dismissed {
        display: none !important;
    }
    .tsb-upsell-close {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #E5E7EB;
        background: #FFFFFF;
        color: #0B0D14;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        line-height: 1;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }
    .tsb-upsell-close:hover {
        background: #0B0D14;
        border-color: #0B0D14;
        color: #FFFFFF;
    }
    /* Mobile Horizontal Swipeable Carousel */
    .tsb-mobile-upsell-wrap {
        border-top: 1px solid #ECEEF2;
        background: #FFFFFF;
        padding: 14px 16px 12px;
    }
    .tsb-mobile-upsell-dots {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .tsb-mobile-upsell-dot {
        width: 6px;
        height: 6px;
        border-radius: 999px;
        background: #D1D5DB;
        border: 0;
        padding: 0;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .tsb-mobile-upsell-dot.is-active {
        width: 22px;
        background: #0B0D14;
    }
    .tsb-mu-nav-btn {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: 1px solid #E5E7EB;
        background: #FFFFFF;
        color: #0B0D14;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        line-height: 1;
        padding: 0;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.16s ease;
    }
    .tsb-mu-nav-btn:hover,
    .tsb-mu-nav-btn:active {
        background: #0B0D14;
        border-color: #0B0D14;
        color: #B8F227;
    }
    .tsb-mobile-upsell-track {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        gap: 0;
        padding-bottom: 4px;
        scrollbar-width: none;
        -ms-overflow-style: none;
        width: 100%;
    }
    .tsb-mobile-upsell-track::-webkit-scrollbar {
        display: none;
    }
    .tsb-mobile-upsell-card {
        flex: 0 0 100%;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
        scroll-snap-align: start;
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding-top: 10px;
        padding-right: 4px;
        overflow: hidden;
    }
    .tsb-mobile-upsell-thumb {
        width: 78px;
        height: 98px;
        border-radius: 10px;
        display: block;
        object-fit: cover !important;
        object-position: top center;
        flex-shrink: 0;
        background: #F4F5F7;
        border: 1px solid #ECEEF2;
    }
    .tsb-mu-swatch {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 1.5px solid #D1D5DB;
        padding: 0;
        cursor: pointer;
        background-clip: content-box;
        transition: transform 0.12s ease, border-color 0.12s ease;
    }
    .tsb-mu-swatch.is-selected {
        border: 2px solid #0B0D14;
        padding: 2px;
    }
    .tsb-mu-size {
        min-width: 28px;
        height: 26px;
        padding: 0 7px;
        border-radius: 6px;
        border: 1px solid #D1D5DB;
        background: #FFFFFF;
        color: #0B0D14;
        font-size: 11px;
        font-weight: 500;
        cursor: pointer;
    }
    .tsb-mu-size.is-selected {
        border-color: #0B0D14;
        background: #0B0D14;
        color: #FFFFFF;
        font-weight: 600;
    }
    .tsb-mu-quick-add {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #0B0D14;
        color: #FFFFFF;
        border: 0;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: background 0.18s ease, color 0.18s ease;
    }
    .tsb-mu-quick-add:hover {
        background: #B8F227;
        color: #0B0D14;
    }
</style>

<div class="tsb-smart-cart d-flex flex-column h-100">
    @php
        $freeShipRemaining = max(0, $freeShipThreshold - $subtotal);
        $freeShipPct = min(100, $freeShipThreshold > 0 ? round(($subtotal / $freeShipThreshold) * 100) : 100);
    @endphp

    {{-- 1-Line Free Shipping Strip (Home Theme) --}}
    <div class="px-3 py-2 border-bottom" style="background: #F4F6F0; font-size: 12px; color: #0B0D14;">
        <div class="d-flex align-items-center justify-content-between mb-1">
            @if ($freeShipRemaining > 0)
                <span>@lang('Add') <strong>{{ showAmount($freeShipRemaining) }}</strong> @lang('more for FREE shipping')</span>
            @else
                <span class="fw-semibold"><i class="las la-check-circle me-1" style="color: #4d7c0f;"></i>@lang('FREE Express Shipping Unlocked')</span>
            @endif
            <span class="fw-bold">{{ $freeShipPct }}%</span>
        </div>
        <div style="height: 4px; background: rgba(11,13,20,0.10); border-radius: 999px; overflow: hidden;">
            <div style="width: {{ $freeShipPct }}%; height: 100%; background: #B8F227; border-radius: 999px; transition: width 0.3s ease;"></div>
        </div>
    </div>

    @if ($bogoEnabled)
        <div class="mx-3 mt-3 mb-2 p-3 rounded-3 text-white" style="background: #0B0D14;">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div>
                    @if ($bogoDiscount > 0)
                        <div class="small" style="color: #B8F227; font-weight: 600;">Offer Unlocked!</div>
                        <div class="fw-bold" style="font-size: 14px;">You saved {{ showAmount($bogoDiscount) }} (FREE item applied)</div>
                    @else
                        <div class="small" style="color: rgba(255,255,255,0.72);">Add any {{ $remaining }} more</div>
                        <div class="fw-bold" style="font-size: 14px;">Buy {{ $buyQty }}, Get {{ $freeQty }} FREE</div>
                    @endif
                </div>
                @if ($offerBadge !== '')
                    <span class="badge fw-bold px-2 py-1" style="background: #B8F227; color: #0B0D14; font-size: 10px; border-radius: 6px;">{{ $offerBadge }}</span>
                @endif
            </div>
            <div class="d-flex align-items-center gap-1">
                @for ($step = 1; $step <= $buyQty; $step++)
                    @php
                        $filled = $bogoDiscount > 0 || ($count % $buyQty === 0 && $count > 0) ? true : ($step <= ($count % $buyQty));
                        $isFreeStep = $step > ($buyQty - $freeQty);
                    @endphp
                    <div class="flex-fill text-center rounded-2 py-1 fw-semibold"
                         style="font-size: 11px; {{ $filled ? 'background: #B8F227; color: #0B0D14; border: 1px solid #B8F227;' : 'background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.85); border: 1px dashed rgba(255,255,255,0.35);' }}">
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
             style="background: #F4F5F7; border: 1px dashed rgba(11, 13, 20, 0.35); font-size: 12px; color: #0B0D14;">
            <div class="d-flex align-items-center gap-2 text-truncate">
                <i class="las la-tag"></i>
                <span>@lang('Use code:') <strong class="font-monospace">{{ $promoCouponCode }}</strong></span>
            </div>
            <button type="button"
                    class="btn btn-sm fw-semibold tsb-btn-dark"
                    style="font-size: 11px; border-radius: 6px; min-height: 30px; padding: 3px 12px;"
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
            @endphp
            <div class="d-flex gap-3 py-3 border-bottom align-items-start tsb-cart-item" data-cart-id="{{ $item->id }}" style="overflow: hidden; max-width: 100%; border-color: #ECEEF2 !important;">
                <img src="{{ $thumb }}" alt="{{ $product?->name }}" class="rounded-2" style="width: 64px; height: 80px; flex-shrink: 0; display: block; object-fit: cover !important; object-position: top center; border: 1px solid #ECEEF2;">
                <div class="flex-grow-1" style="min-width: 0; overflow: hidden;">
                    <div class="fw-semibold text-truncate" style="font-size: 13px; color: #0B0D14; max-width: 100%;">{{ $product?->name ?? 'Product' }}</div>
                    @if ($item->variant)
                        <div class="text-muted" style="font-size: 11px;">{{ $item->variant->name }}</div>
                    @endif
                    <div class="fw-bold mt-1" style="font-size: 13.5px; color: #0B0D14;">{{ showAmount($item->lineTotal()) }}</div>
                    <div class="d-flex align-items-center gap-3 mt-2">
                        <div class="d-inline-flex align-items-center border rounded-2" style="border-color: #E5E7EB !important;">
                            <button type="button" class="btn btn-sm px-2 py-0 border-0 tsb-qty-btn" style="min-width: 34px; min-height: 34px; color: #0B0D14;" data-id="{{ $item->id }}" data-qty="{{ max(1, $item->quantity - 1) }}" {{ $item->quantity <= 1 ? 'disabled' : '' }}>−</button>
                            <span class="px-2 small fw-semibold" style="color: #0B0D14;">{{ $item->quantity }}</span>
                            <button type="button" class="btn btn-sm px-2 py-0 border-0 tsb-qty-btn" style="min-width: 34px; min-height: 34px; color: #0B0D14;" data-id="{{ $item->id }}" data-qty="{{ $item->quantity + 1 }}">+</button>
                        </div>
                        <button type="button" class="btn btn-sm tsb-remove-btn ms-auto" data-id="{{ $item->id }}" title="Remove" style="background: #F4F5F7; color: #dc2626; border: 1px solid #ECEEF2; border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; padding: 0;">
                            <i class="las la-trash-alt" style="font-size: 15px;"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="las la-shopping-bag fs-1" style="color: #9CA3AF;"></i>
                <p class="mt-2 mb-0" style="color: #6B7280; font-size: 14px;">@lang('Your cart is empty')</p>
            </div>
        @endforelse

        {{-- Desktop Side Upsell Panel (Close button fixed via .is-dismissed) --}}
        @if ($upsellEnabled && isset($upsells) && $upsells->isNotEmpty())
            <div class="tsb-you-might-like-panel d-none d-lg-flex flex-column" id="tsbYouMightLikePanel">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-3 pb-2 border-bottom" style="border-color: #ECEEF2 !important;">
                    <span class="fw-bold" style="font-size: 13.5px; color: #0B0D14; line-height: 1.3;">{{ $upsellTitle ?: __('You may also like') }}</span>
                    <button type="button" class="tsb-upsell-close" aria-label="@lang('Close suggestions')" title="@lang('Close')">&times;</button>
                </div>
                <div class="d-flex flex-column gap-3">
                    @foreach ($upsells->take(4) as $up)
                        @php
                            $upReg = (float) $up->regular_price;
                            $upEff = (float) $up->effectivePrice();
                            $upHasDiscount = $upReg > $upEff && $upEff > 0;
                        @endphp
                        <div class="text-center pb-3 border-bottom" style="border-color: #ECEEF2 !important;">
                            <a href="{{ $up->link() }}" class="d-block mb-2">
                                <img src="{{ $up->mainImage(true) }}" alt="{{ $up->name }}" class="w-100 rounded-2" style="width: 100%; height: 245px; display: block; object-fit: cover !important; object-position: top center; background: #F4F5F7; border: 1px solid #ECEEF2;">
                            </a>
                            <a href="{{ $up->link() }}" class="d-block text-decoration-none text-truncate fw-semibold mb-1" style="font-size: 12.5px; color: #0B0D14;">{{ $up->name }}</a>
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                <span class="fw-bold" style="font-size: 13px; color: #0B0D14;">{{ showAmount($upEff) }}</span>
                                @if ($upHasDiscount)
                                    <del style="font-size: 11.5px; color: #71717a;">{{ showAmount($upReg) }}</del>
                                @endif
                            </div>
                            <button type="button"
                                    class="btn btn-sm w-100 fw-semibold py-2 tsb-btn-dark tsb-upsell-add"
                                    style="font-size: 12px; border-radius: 8px;"
                                    data-product-id="{{ $up->id }}"
                                    data-product-type="{{ $up->product_type === 'variable' ? 2 : 1 }}"
                                    data-product-url="{{ $up->link() }}">
                                @lang('Add To Cart')
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Mobile Horizontal Swipeable "You may also like" Carousel (fills empty space cleanly above Subtotal) --}}
    @if ($upsellEnabled && isset($upsells) && $upsells->isNotEmpty())
        <div class="tsb-mobile-upsell-wrap d-lg-none" id="tsbMobileUpsellWrap">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold" style="font-size: 15px; color: #0B0D14;">@lang('You may also like')</h6>
                @if ($upsells->count() > 1)
                    <div class="d-inline-flex align-items-center gap-2">
                        <div class="tsb-mobile-upsell-dots" id="tsbMobileUpsellDots">
                            @foreach ($upsells as $dotIdx => $dotItem)
                                <button type="button"
                                        class="tsb-mobile-upsell-dot {{ $dotIdx === 0 ? 'is-active' : '' }}"
                                        data-slide-index="{{ $dotIdx }}"
                                        aria-label="@lang('Slide') {{ $dotIdx + 1 }}"></button>
                            @endforeach
                        </div>
                        <div class="d-inline-flex align-items-center gap-1">
                            <button type="button" class="tsb-mu-nav-btn" id="tsbMobileUpsellPrev" aria-label="@lang('Previous product')">
                                <i class="las la-angle-left"></i>
                            </button>
                            <button type="button" class="tsb-mu-nav-btn" id="tsbMobileUpsellNext" aria-label="@lang('Next product')">
                                <i class="las la-angle-right"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <div class="tsb-mobile-upsell-track" id="tsbMobileUpsellTrack">
                @foreach ($upsells as $up)
                    @php
                        $upReg = (float) $up->regular_price;
                        $upEff = (float) $up->effectivePrice();
                        $upHasDiscount = $upReg > $upEff && $upEff > 0;
                        $upRating = round((float) ($up->reviews_avg_rating ?? 5), 1);
                        $upReviews = (int) ($up->reviews_count ?? 0);
                        $upIsVariable = $up->product_type === 'variable' && $up->productVariants->isNotEmpty();
                        $upAttrValues = $up->attributeValues;
                        $upAttrs = $up->attributes;
                        if ($upIsVariable && $upAttrs->isEmpty() && $upAttrValues->isNotEmpty()) {
                            $upAttrs = \App\Models\Attribute::whereIn('id', $upAttrValues->pluck('attribute_id')->filter()->unique())->get();
                        }
                    @endphp
                    <div class="tsb-mobile-upsell-card" data-product-card="{{ $up->id }}">
                        <a href="{{ $up->link() }}" class="shrink-0">
                            <img src="{{ $up->mainImage(true) }}" alt="{{ $up->name }}" class="tsb-mobile-upsell-thumb">
                        </a>
                        <div class="flex-grow-1" style="min-width: 0; overflow: hidden;">
                            <div class="d-flex align-items-center gap-1 mb-1" style="font-size: 11px; color: #0B0D14;">
                                <span style="color: #F59E0B;">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <i class="{{ $s <= round($upRating) ? 'las la-star' : 'lar la-star' }}"></i>
                                    @endfor
                                </span>
                                <span class="fw-semibold">{{ number_format($upRating, 1) }}</span>
                                <span style="color: #6B7280;">({{ $upReviews }})</span>
                            </div>

                            <a href="{{ $up->link() }}" class="d-block text-decoration-none fw-semibold text-truncate mb-1" style="font-size: 13px; color: #0B0D14;">
                                {{ $up->name }}
                            </a>

                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fw-bold" style="font-size: 13px; color: #0B0D14;">{{ showAmount($upEff) }}</span>
                                @if ($upHasDiscount)
                                    <del style="font-size: 12px; color: #71717a;">{{ showAmount($upReg) }}</del>
                                @endif
                            </div>

                            @if ($upIsVariable && $upAttrs->isNotEmpty())
                                <div class="d-flex flex-column gap-1 mb-2">
                                    @foreach ($upAttrs->take(2) as $uAttr)
                                        @php
                                            $uVals = $upAttrValues->where('attribute_id', $uAttr->id)->take(5);
                                        @endphp
                                        @if ($uVals->isNotEmpty())
                                            <div class="d-flex flex-wrap align-items-center gap-1 tsb-mu-attr-group" data-attr-id="{{ $uAttr->id }}">
                                                @foreach ($uVals as $uVal)
                                                    @if ($uAttr->type === \App\Constants\Status::ATTRIBUTE_TYPE_COLOR)
                                                        <button type="button"
                                                                class="tsb-mu-swatch {{ $loop->first ? 'is-selected' : '' }}"
                                                                style="background-color: #{{ ltrim((string) $uVal->value, '#') }};"
                                                                data-attr-value-id="{{ $uVal->id }}"
                                                                title="{{ $uVal->name ?? $uVal->value }}"
                                                                aria-label="{{ $uVal->name ?? $uVal->value }}"></button>
                                                    @else
                                                        <button type="button"
                                                                class="tsb-mu-size {{ $loop->first ? 'is-selected' : '' }}"
                                                                data-attr-value-id="{{ $uVal->id }}">{{ $uVal->value ?? $uVal->name }}</button>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            <div class="d-flex justify-content-end">
                                <button type="button"
                                        class="tsb-mu-quick-add tsb-upsell-add"
                                        data-product-id="{{ $up->id }}"
                                        data-product-type="{{ $upIsVariable ? 2 : 1 }}"
                                        data-product-url="{{ $up->link() }}">
                                    <i class="las la-shopping-bag" style="font-size: 14px;"></i>
                                    <span>@lang('Quick add')</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($items->isNotEmpty())
        <div class="pt-3 px-3 pb-3 border-top mt-auto" style="background: #FFFFFF; border-color: #ECEEF2 !important;">
            @if ($discount > 0)
                <div class="d-flex justify-content-between small fw-semibold mb-1" style="color: #15803d;">
                    <span>Offer / Coupon Savings</span>
                    <span>−{{ showAmount($discount) }}</span>
                </div>
            @endif
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-semibold" style="font-size: 14px; color: #0B0D14;">@lang('Subtotal') ({{ $count }})</span>
                <span class="fw-bold" style="font-size: 16px; color: #0B0D14;">{{ showAmount($total) }}</span>
            </div>
            <div class="d-flex gap-2 mb-2">
                <a href="{{ route('cart.page') }}" class="btn flex-fill fw-semibold py-2 rounded-2 tsb-btn-outline" style="font-size: 13.5px;">
                    @lang('View Cart')
                </a>
                <a href="{{ route('checkout.index') }}" class="btn flex-fill fw-bold py-2 rounded-2 tsb-btn-lime" style="font-size: 13.5px;">
                    @lang('Secure Checkout')
                </a>
            </div>
            @if ($showGoKwikInDrawer)
                <button type="button" onclick="window.tsbLaunchGoKwikCheckout(this)" class="btn w-100 fw-semibold py-2 rounded-2 mb-2 tsb-btn-dark" style="font-size: 13px;">
                    @lang('Express Checkout via GoKwik')
                </button>
            @endif
            <div class="text-center mt-1" style="font-size: 10.5px; color: #6B7280;">
                UPI · Cards · COD Available · 100% Discreet Packaging
            </div>
        </div>
    @endif
</div>
