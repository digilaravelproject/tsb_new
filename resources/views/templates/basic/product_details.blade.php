@extends('Template::layouts.master')

@section('content')
<div class="faith-pdp-page">
    <div class="faith-pdp-wrap">

        {{-- 1. Product Detail Hero (Decoupled from Quick View modal) --}}
        <div class="faith-pdp-hero">
            @include($activeTemplate . 'partials.product_details_hero')
        </div>

        {{-- 2. Faith Product Tabs (Description / Information / Shipping & Return / Review) --}}
        <div class="faith-pdp-tabs" id="faithPdpTabs">
            <div class="faith-pdp-tabs__bar" role="tablist">
                <span class="faith-pdp-tabs__indicator" aria-hidden="true"></span>
                <button type="button" class="faith-pdp-tab-btn is-active" data-tab="description">
                    <i class="las la-feather-alt"></i><span>@lang('Description')</span>
                </button>
                @php
                    $faithSpecs = collect($product->specifications ?? [])->filter(fn ($s) => filled(data_get($s, 'key')) && filled(data_get($s, 'value')))->values();
                @endphp
                @if ($faithSpecs->count())
                    <button type="button" class="faith-pdp-tab-btn" data-tab="info">
                        <i class="las la-list-alt"></i><span>@lang('Information')</span>
                    </button>
                @endif
                <button type="button" class="faith-pdp-tab-btn" data-tab="shipping">
                    <i class="las la-truck"></i><span>@lang('Shipping &amp; Return')</span>
                </button>
                @if (gs('product_review'))
                    <button type="button" class="faith-pdp-tab-btn" data-tab="review">
                        <i class="las la-star"></i><span>@lang('Review') ({{ $product->reviews_count ?? 0 }})</span>
                    </button>
                @endif
            </div>

            <div class="faith-pdp-tabs__panels">
                {{-- Description --}}
                <div class="faith-pdp-tab-panel is-active" data-panel="description">
                    <div class="faith-pdp-desc-grid">
                        <div class="faith-pdp-desc-main">
                            @if ($product->categories && $product->categories->count())
                                <span class="faith-pdp-eyebrow">{{ __($product->categories->first()->name) }}</span>
                            @endif
                            <h3 class="faith-pdp-panel-title">{{ __($product->name) }}</h3>
                            <div class="faith-pdp-desc-text">
                                @php
                                    $desc = preg_replace('/<\/?br>/', '', $product->description, 1);
                                    echo $desc;
                                @endphp
                            </div>
                            @if ($product->extra_descriptions)
                                <div class="faith-pdp-extra-grid">
                                    @foreach ($product->extra_descriptions as $extra)
                                        <div class="faith-pdp-extra-item">
                                            <strong>{{ __(@$extra['key']) }}</strong>
                                            <span>@php echo @$extra['value']; @endphp</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="faith-pdp-desc-side">
                            <div class="faith-pdp-standard-card">
                                <div class="faith-pdp-standard-head">
                                    <span class="faith-pdp-dot"></span>
                                    <span>@lang('The Secret Boutique Standard')</span>
                                </div>
                                <h4 class="faith-pdp-standard-title">@lang('Designed For Flawless Comfort')</h4>
                                <p>@lang('Engineered to support, contour, and celebrate your natural silhouette with zero compromise on luxury.')</p>
                                <ul class="faith-pdp-features">
                                    <li><i class="las la-lock"></i><span><strong>@lang('100% Discreet Delivery'):</strong> @lang('Shipped in completely plain, unmarked boxes for absolute privacy.')</span></li>
                                    <li><i class="las la-feather"></i><span><strong>@lang('Seamless Fit Architecture'):</strong> @lang('Ultra-soft, breathable fabrics contoured for effortless all-day wear.')</span></li>
                                    <li class="mb-0"><i class="las la-check-circle"></i><span><strong>@lang('Hand-Inspected Quality'):</strong> @lang('Every piece passes thorough boutique inspection before dispatch.')</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Information / Specifications --}}
                @if ($faithSpecs->count())
                    <div class="faith-pdp-tab-panel" data-panel="info">
                        <h3 class="faith-pdp-panel-title">@lang('Detailed Specifications')</h3>
                        <div class="faith-pdp-spec-group mb-4">
                            <div class="faith-pdp-spec-list">
                                @foreach ($faithSpecs as $spec)
                                    <div class="faith-pdp-spec-row">
                                        <span class="faith-pdp-spec-key">{{ __(data_get($spec, 'key')) }}</span>
                                        <span class="faith-pdp-spec-val">{{ data_get($spec, 'value') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Shipping & Return --}}
                <div class="faith-pdp-tab-panel" data-panel="shipping">
                    <h3 class="faith-pdp-panel-title">@lang('Shipping &amp; Return Policy')</h3>
                    <div class="faith-pdp-shipping-list">
                        <div class="faith-pdp-shipping-item">
                            <i class="las la-shipping-fast"></i>
                            <div>
                                <strong>@lang('Fast &amp; Discreet Shipping')</strong>
                                <p>@lang('All orders dispatch within 24 hours in plain, unmarked packaging. Free express shipping on all orders.')</p>
                            </div>
                        </div>
                        <div class="faith-pdp-shipping-item">
                            <i class="las la-undo-alt"></i>
                            <div>
                                <strong>@lang('7-Day Easy Returns')</strong>
                                <p>@lang('Changed your mind? Return within 7 days of delivery for a full refund — no questions asked.')</p>
                            </div>
                        </div>
                        <div class="faith-pdp-shipping-item">
                            <i class="las la-shield-alt"></i>
                            <div>
                                <strong>@lang('Refund Guarantee')</strong>
                                <p>@lang('Damaged or defective items are replaced or refunded immediately. Track your order in real time.')</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Reviews --}}
                @if (gs('product_review'))
                    <div class="faith-pdp-tab-panel" data-panel="review" id="reviewsSectionCol">
                        @php
                            $productReviews = $product->reviews->sortByDesc('created_at')->values();
                            $totalReviews = $productReviews->count();
                            $reviewAvg = $totalReviews > 0 ? round($productReviews->avg('rating'), 2) : 0;
                            $starCounts = [];
                            for ($s = 5; $s >= 1; $s--) {
                                $starCounts[$s] = $productReviews->where('rating', $s)->count();
                            }
                        @endphp

                        <div class="faith-pdp-review-summary">
                            <div class="faith-pdp-review-avg">
                                <div class="faith-pdp-review-avg-score">{{ $totalReviews > 0 ? number_format($reviewAvg, 1) : '0.0' }}</div>
                                <div class="faith-pdp-review-avg-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="{{ $i <= round($reviewAvg) ? 'las la-star' : 'lar la-star' }}"></i>
                                    @endfor
                                </div>
                                <div class="faith-pdp-review-avg-count">@lang('Based on') {{ $totalReviews }} {{ Str::plural('review', $totalReviews) }}</div>
                            </div>

                            <div class="faith-pdp-review-bars">
                                @for ($s = 5; $s >= 1; $s--)
                                    @php $pct = $totalReviews > 0 ? round(($starCounts[$s] / $totalReviews) * 100) : 0; @endphp
                                    <div class="faith-pdp-review-bar-row">
                                        <span>{{ $s }}&#9733;</span>
                                        <div class="faith-pdp-review-bar-track"><div class="faith-pdp-review-bar-fill" style="width: {{ $pct }}%;"></div></div>
                                        <span class="faith-pdp-review-bar-count">{{ $starCounts[$s] }}</span>
                                    </div>
                                @endfor
                            </div>

                            <div class="faith-pdp-review-write">
                                @auth
                                    @if (Route::has('user.review.index'))
                                        <a href="{{ route('user.review.index') }}" class="faith-pdp-write-btn">@lang('Write a review')</a>
                                    @endif
                                @else
                                    <button type="button" class="faith-pdp-write-btn" data-bs-toggle="modal" data-bs-target="#loginModal">@lang('Write a review')</button>
                                @endauth
                            </div>
                        </div>

                        @if ($totalReviews > 0)
                            <div class="faith-pdp-review-grid">
                                @foreach ($productReviews->take(8) as $rev)
                                    <div class="faith-pdp-review-card">
                                        <div class="faith-pdp-review-card-head">
                                            <span class="faith-pdp-review-card-stars">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="{{ $i <= $rev->rating ? 'las la-star' : 'lar la-star' }}"></i>
                                                @endfor
                                            </span>
                                            <span class="faith-pdp-review-card-date">{{ $rev->created_at?->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="faith-pdp-review-card-user">
                                            <span>{{ __($rev->user?->fullname ?: $rev->user?->username ?: 'Verified Customer') }}</span>
                                            <span class="faith-pdp-verified-tag">@lang('Verified')</span>
                                        </div>
                                        <p class="faith-pdp-review-card-text">{{ __($rev->review) }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="faith-pdp-review-empty">@lang('No reviews yet. Be the first to review this product!')</p>
                        @endif

                        {{-- Live Database Reviews Container --}}
                        <div class="review-area"></div>
                    </div>
                @endif
            </div>
        </div>

        {{-- 3. FAQ Accordions --}}
        <div class="faith-pdp-faqs">
            <details class="faith-pdp-faq">
                <summary>
                    <span class="faith-pdp-faq-icon"><i class="las la-box"></i></span>
                    <span class="faith-pdp-faq-title">@lang('How long does shipping take for online orders?')</span>
                    <i class="las la-plus faith-pdp-faq-toggle"></i>
                </summary>
                <div class="faith-pdp-faq-body">
                    <p>@lang('Orders dispatch within 24 hours in discreet, unmarked packaging. Most domestic deliveries arrive in 2–4 business days; international orders take 5–9 business days. You will receive live tracking the moment your parcel ships.')</p>
                </div>
            </details>
            <details class="faith-pdp-faq">
                <summary>
                    <span class="faith-pdp-faq-icon"><i class="las la-undo-alt"></i></span>
                    <span class="faith-pdp-faq-title">@lang('What is your return and refund policy?')</span>
                    <i class="las la-plus faith-pdp-faq-toggle"></i>
                </summary>
                <div class="faith-pdp-faq-body">
                    <p>@lang('Return within 7 days of delivery for a full refund — no questions asked. Damaged or defective items are replaced or refunded immediately. Refunds are processed to your original payment method within 5–7 business days of receiving the return.')</p>
                </div>
            </details>
        </div>

        {{-- 4. Related Products ("You may also like") --}}
        @if ($otherProducts->count() > 0)
            <div class="faith-pdp-related">
                <div class="faith-pdp-related-head">
                    <h2 class="faith-pdp-related-title">You may also <span class="faith-pdp-highlight">like</span></h2>
                    <div class="faith-pdp-related-nav">
                        <button type="button" class="faith-pdp-rel-btn faith-pdp-rel-prev" aria-label="Previous"><i class="las la-angle-left"></i></button>
                        <button type="button" class="faith-pdp-rel-btn faith-pdp-rel-next" aria-label="Next"><i class="las la-angle-right"></i></button>
                    </div>
                </div>
                <div class="faith-pdp-rel-swiper swiper">
                    <div class="swiper-wrapper">
                        @foreach ($otherProducts as $relatedProduct)
                            <div class="swiper-slide faith-pdp-rel-slide">
                                @include($activeTemplate . 'partials.faith_product_card', ['product' => $relatedProduct])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

{{-- Mobile Sticky Bottom Action Bar --}}
<div class="faith-pdp-mobile-sticky d-lg-none" id="faithMobileStickyBar">
    @if ($product->product_type == Status::PRODUCT_TYPE_VARIABLE && $product->attributes->count())
        {{-- Variant Pills Row (Mobile) --}}
        <div class="faith-pdp-mstick-variants">
            @foreach ($product->attributes as $attribute)
                @php
                    $attributeValues = $product->attributeValues->where('attribute_id', $attribute->id);
                @endphp
                <div class="faith-pdp-mvar-group" data-attribute-id="{{ $attribute->id }}">
                    @foreach ($attributeValues as $attributeValue)
                        @php
                            $data = [
                                'id' => $attributeValue->id,
                                'type' => $attribute->type,
                                'attribute_id' => $attribute->id,
                            ];
                            $displayVal = $attribute->type == Status::ATTRIBUTE_TYPE_COLOR
                                ? ($attributeValue->name ?? $attributeValue->value)
                                : ($attributeValue->value ?? $attributeValue->name);
                        @endphp
                        <button type="button" class="faith-sticky-variant-btn @if($loop->first) active @endif" data-attribute='@json($data)' data-attr-id="{{ $attributeValue->id }}" data-label="{{ $displayVal }}" data-media_id="{{ $attributeValue->pivot?->product_image_id }}" title="{{ $displayVal }}">
                            @if ($attribute->type == Status::ATTRIBUTE_TYPE_TEXT)
                                <span class="text-attribute">{{ $attributeValue->value }}</span>
                            @elseif($attribute->type == Status::ATTRIBUTE_TYPE_COLOR)
                                <span class="color-attribute" style="background:#{{ $attributeValue->value }}"></span>
                            @else
                                <span class="color-attribute bg--img" data-media_id="{{ $attributeValue->pivot?->product_image_id }}" data-background="{{ getImage(getFilePath('attribute') . '/' . $attributeValue->value) }}"></span>
                            @endif
                        </button>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endif
    
    <div class="faith-pdp-mstick-inner">
        <div class="faith-pdp-qty-control" aria-label="Quantity">
            <button type="button" onclick="tsbStickyQty(-1)" aria-label="@lang('Decrease quantity')">&minus;</button>
            <span id="faithMobileStickyQtyVal">1</span>
            <button type="button" onclick="tsbStickyQty(1)" aria-label="@lang('Increase quantity')">+</button>
        </div>
        <input type="hidden" name="quantity" id="mobileStickyQtyInput" value="1">
        <button type="button" id="mobileStickyAddBtn" class="faith-pdp-mstick-add addToCart" data-id="{{ $product->id }}" data-product_type="{{ $product->product_type }}" data-variant_id="">
            <i class="las la-shopping-bag me-2"></i>@lang('Add to Cart')
        </button>
    </div>
</div>

{{-- Desktop Sticky Bottom Action Bar --}}
<div class="faith-pdp-desktop-sticky d-none d-lg-block" id="faithDesktopStickyBar">
    <div class="faith-pdp-dstick-inner">
        <div class="faith-pdp-dstick-left">
            <img src="{{ $images->first()?->full_url ?? asset('assets/images/default.png') }}" alt="{{ __($product->name) }}" class="faith-pdp-dstick-thumb">
            <div class="faith-pdp-dstick-meta">
                <div class="faith-pdp-dstick-title text-truncate">{{ __($product->name) }}</div>
                <div class="faith-pdp-dstick-price" id="faithDstickPrice">@php echo $product->formattedPrice(); @endphp</div>
            </div>
        </div>
        
        @if ($product->product_type == Status::PRODUCT_TYPE_VARIABLE && $product->attributes->count())
            {{-- Variant Pills (Desktop) --}}
            <div class="faith-pdp-dstick-variants">
                @foreach ($product->attributes as $attribute)
                    @php
                        $attributeValues = $product->attributeValues->where('attribute_id', $attribute->id);
                    @endphp
                    <div class="faith-pdp-dvar-group" data-attribute-id="{{ $attribute->id }}">
                        @if ($attribute->type == Status::ATTRIBUTE_TYPE_TEXT)
                            @php
                                $firstAttrVal = $attributeValues->first();
                                $firstDisplayVal = $firstAttrVal ? ($firstAttrVal->value ?? $firstAttrVal->name) : __('Select');
                            @endphp
                            <div class="faith-sticky-dd" data-attribute-id="{{ $attribute->id }}" style="position:relative;display:inline-block;">
                                <button type="button" class="faith-sticky-dd-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="{{ __($attribute->name) }}" style="height:38px;min-width:128px;max-width:180px;padding:0 14px;border:1px solid #e4dade;border-radius:999px;background:#fff;color:#23181c;font-size:13px;font-weight:600;display:inline-flex;align-items:center;justify-content:space-between;gap:10px;cursor:pointer;box-shadow:0 1px 2px rgba(24,16,20,0.05);transition:border-color .2s,box-shadow .2s;">
                                    <span class="faith-sticky-dd-label text-truncate">{{ $firstDisplayVal }}</span>
                                    <i class="las la-angle-up faith-sticky-dd-caret" style="font-size:12px;color:#590018;transition:transform .2s ease;"></i>
                                </button>
                                <div class="faith-sticky-dd-menu" role="listbox" style="display:none;position:absolute;bottom:calc(100% + 10px);left:0;min-width:155px;max-height:240px;overflow-y:auto;background:#fff;border:1px solid #e4dade;border-radius:14px;padding:6px;box-shadow:0 12px 32px rgba(24,16,20,0.14);z-index:1060;">
                                    @foreach ($attributeValues as $attributeValue)
                                        @php
                                            $displayVal = $attributeValue->value ?? $attributeValue->name;
                                        @endphp
                                        <button type="button" role="option" class="faith-sticky-dd-item @if($loop->first) active @endif" data-attr-id="{{ $attributeValue->id }}" data-label="{{ $displayVal }}" style="width:100%;text-align:left;border:0;border-radius:9px;padding:8px 12px;font-size:13px;font-weight:500;display:flex;align-items:center;justify-content:space-between;gap:8px;cursor:pointer;transition:background .15s,color .15s;background:{{ $loop->first ? '#1a1216' : 'transparent' }};color:{{ $loop->first ? '#fff' : '#23181c' }};">
                                            <span class="text-truncate">{{ $displayVal }}</span>
                                            @if($loop->first)
                                                <i class="las la-check faith-dd-check" style="font-size:12px;"></i>
                                            @else
                                                <i class="las la-check faith-dd-check" style="font-size:12px;opacity:0;"></i>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            @foreach ($attributeValues as $attributeValue)
                                @php
                                    $data = [
                                        'id' => $attributeValue->id,
                                        'type' => $attribute->type,
                                        'attribute_id' => $attribute->id,
                                    ];
                                    $displayVal = $attribute->type == Status::ATTRIBUTE_TYPE_COLOR
                                        ? ($attributeValue->name ?? $attributeValue->value)
                                        : ($attributeValue->value ?? $attributeValue->name);
                                @endphp
                                <button type="button" class="faith-sticky-variant-btn @if($loop->first) active @endif" data-attribute='@json($data)' data-attr-id="{{ $attributeValue->id }}" data-label="{{ $displayVal }}" data-media_id="{{ $attributeValue->pivot?->product_image_id }}" title="{{ $displayVal }}">
                                    @if($attribute->type == Status::ATTRIBUTE_TYPE_COLOR)
                                        <span class="color-attribute" style="background:#{{ $attributeValue->value }}"></span>
                                    @else
                                        <span class="color-attribute bg--img" data-media_id="{{ $attributeValue->pivot?->product_image_id }}" data-background="{{ getImage(getFilePath('attribute') . '/' . $attributeValue->value) }}"></span>
                                    @endif
                                </button>
                            @endforeach
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
        
        <div class="faith-pdp-dstick-right">
            <div class="faith-pdp-dstick-qty">
                <button type="button" onclick="tsbStickyQty(-1)" aria-label="@lang('Decrease quantity')">&minus;</button>
                <span id="tsbStickyQtyVal">1</span>
                <button type="button" onclick="tsbStickyQty(1)" aria-label="@lang('Increase quantity')">+</button>
            </div>
            <input type="hidden" name="quantity" id="tsbStickyQtyInput" value="1">
            <button type="button" id="tsbStickyAddBtn" class="faith-pdp-dstick-add addToCart" data-id="{{ $product->id }}" data-product_type="{{ $product->product_type }}" data-variant_id="">
                <i class="las la-shopping-bag me-2"></i>@lang('Add to Cart')
            </button>
        </div>
    </div>
</div>

{{-- Size Guide Modal --}}
<div class="modal fade" id="sizeGuideModal" tabindex="-1" aria-labelledby="sizeGuideModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl faith-pdp-modal-wide">
        <div class="modal-content faith-pdp-modal-content">
            <button type="button" class="faith-pdp-modal-close" data-bs-dismiss="modal" aria-label="@lang('Close')">&#10005;</button>
            <div class="faith-pdp-modal-head">
                <h2 class="faith-pdp-modal-title" id="sizeGuideModalLabel">@lang('Size Guide')</h2>
            </div>
            <div class="faith-pdp-modal-body">
                <p class="faith-pdp-modal-note">@lang('Measurements are taken over everyday wear. Bust: around the fullest part of the bust. Waist: at the narrowest point of the waist. Hips: around the widest part of the hips.') @lang('If you are between two sizes, we suggest choosing the larger size for a relaxed and comfortable fit.') </p>

                <ul class="nav faith-pdp-sgpills mb-3" id="sizeGuideTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="inches-tab" data-bs-toggle="pill" data-bs-target="#inches-pane" type="button" role="tab">@lang('Inches (in)')</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="cm-tab" data-bs-toggle="pill" data-bs-target="#cm-pane" type="button" role="tab">@lang('Centimeters (cm)')</button>
                    </li>
                </ul>

                <div class="tab-content" id="sizeGuideTabsContent">
                    <div class="tab-pane fade show active" id="inches-pane" role="tabpanel">
                        <div class="faith-pdp-size-chart-scroll">
                            <table class="table faith-pdp-size-table align-middle">
                                <thead>
                                    <tr>
                                        <th>@lang('Size')</th><th>@lang('Bust (in)')</th><th>@lang('Waist (in)')</th><th>@lang('Hips (in)')</th><th>@lang('Best For')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td><strong>XS</strong></td><td>30" - 32"</td><td>24" - 26"</td><td>32" - 34"</td><td>30A / 30B / 32A</td></tr>
                                    <tr><td><strong>S</strong></td><td>32" - 34"</td><td>26" - 28"</td><td>34" - 36"</td><td>32B / 32C / 34A</td></tr>
                                    <tr><td><strong>M</strong></td><td>34" - 36"</td><td>28" - 30"</td><td>36" - 38"</td><td>34B / 34C / 36B</td></tr>
                                    <tr><td><strong>L</strong></td><td>36" - 38"</td><td>30" - 33"</td><td>38" - 41"</td><td>36C / 36D / 38B</td></tr>
                                    <tr><td><strong>XL</strong></td><td>38" - 41"</td><td>33" - 36"</td><td>41" - 44"</td><td>38C / 38D / 40C</td></tr>
                                    <tr><td><strong>XXL</strong></td><td>41" - 44"</td><td>36" - 40"</td><td>44" - 47"</td><td>40D / 42C / 42D</td></tr>
                                    <tr><td><strong>Free Size</strong></td><td>32" - 42"</td><td>26" - 38"</td><td>34" - 44"</td><td>Super-stretch fabric</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="cm-pane" role="tabpanel">
                        <div class="faith-pdp-size-chart-scroll">
                            <table class="table faith-pdp-size-table align-middle">
                                <thead>
                                    <tr>
                                        <th>@lang('Size')</th><th>@lang('Bust (cm)')</th><th>@lang('Waist (cm)')</th><th>@lang('Hips (cm)')</th><th>@lang('Height')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td><strong>XS</strong></td><td>76 - 81 cm</td><td>61 - 66 cm</td><td>81 - 86 cm</td><td>150 - 160 cm</td></tr>
                                    <tr><td><strong>S</strong></td><td>81 - 86 cm</td><td>66 - 71 cm</td><td>86 - 91 cm</td><td>155 - 165 cm</td></tr>
                                    <tr><td><strong>M</strong></td><td>86 - 91 cm</td><td>71 - 76 cm</td><td>91 - 97 cm</td><td>160 - 170 cm</td></tr>
                                    <tr><td><strong>L</strong></td><td>91 - 97 cm</td><td>76 - 84 cm</td><td>97 - 104 cm</td><td>165 - 175 cm</td></tr>
                                    <tr><td><strong>XL</strong></td><td>97 - 104 cm</td><td>84 - 91 cm</td><td>104 - 112 cm</td><td>165 - 180 cm</td></tr>
                                    <tr><td><strong>XXL</strong></td><td>104 - 112 cm</td><td>91 - 102 cm</td><td>112 - 120 cm</td><td>165 - 180+ cm</td></tr>
                                    <tr><td><strong>Free Size</strong></td><td>81 - 107 cm</td><td>66 - 97 cm</td><td>86 - 112 cm</td><td>Adaptive stretch</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script>
        "use strict";

        /* ------------------------------------------------------------------
         * Faith PDP: Tabs with sliding indicator + panel height animation
         * ------------------------------------------------------------------ */
        (function () {
            const tabsWrap = document.getElementById('faithPdpTabs');
            if (!tabsWrap) return;

            const btns = Array.from(tabsWrap.querySelectorAll('.faith-pdp-tab-btn'));
            const indicator = tabsWrap.querySelector('.faith-pdp-tabs__indicator');
            const panelsWrap = tabsWrap.querySelector('.faith-pdp-tabs__panels');
            const panels = Array.from(tabsWrap.querySelectorAll('.faith-pdp-tab-panel'));

            function positionIndicator(btn, animate) {
                if (!indicator || !btn) return;
                indicator.style.transition = animate === false ? 'none' : '';
                indicator.style.left = btn.offsetLeft + 'px';
                indicator.style.width = btn.offsetWidth + 'px';
            }

            function activate(btn) {
                const key = btn.dataset.tab;

                btns.forEach(b => b.classList.toggle('is-active', b === btn));
                positionIndicator(btn);

                // close all panels
                panels.forEach(p => {
                    if (p.classList.contains('is-active')) {
                        p.style.height = p.scrollHeight + 'px';
                        requestAnimationFrame(() => {
                            p.classList.remove('is-active');
                            p.style.height = '';
                        });
                    }
                });

                const target = panels.find(p => p.dataset.panel === key);
                if (!target) return;
                target.classList.add('is-active');
                const h = target.scrollHeight;
                target.style.height = '0px';
                requestAnimationFrame(() => {
                    target.style.height = h + 'px';
                    target.addEventListener('transitionend', function te() {
                        target.style.height = '';
                        target.removeEventListener('transitionend', te);
                    });
                });

                // staggered content reveal
                target.querySelectorAll('.faith-pdp-reveal-item, .faith-pdp-review-card, .faith-pdp-faq, .faith-pdp-desc-grid, .faith-pdp-shipping-item, .faith-pdp-spec-group').forEach((el, i) => {
                    el.classList.remove('is-in');
                    el.style.setProperty('--i', i);
                    requestAnimationFrame(() => el.classList.add('is-in'));
                });

                btns.forEach(b => b.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' }));
                window.scrollTo({ top: tabsWrap.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });
            }

            btns.forEach(btn => {
                btn.addEventListener('click', () => activate(btn));
            });

            positionIndicator(btns[0], false);
            window.addEventListener('resize', () => {
                const activeBtn = btns.find(b => b.classList.contains('is-active'));
                positionIndicator(activeBtn, false);
            });
        })();

        /* ------------------------------------------------------------------
         * Faith PDP: Related products Swiper (4-col desktop, mobile swipe)
         * ------------------------------------------------------------------ */
        (function () {
            const el = document.querySelector('.faith-pdp-rel-swiper');
            if (!el || typeof Swiper === 'undefined') return;

            new Swiper(el, {
                slidesPerView: 1.35,
                spaceBetween: 12,
                speed: 650,
                rewind: true,
                breakpoints: {
                    768: { slidesPerView: 2, spaceBetween: 14 },
                    992: { slidesPerView: 3, spaceBetween: 16 },
                    1200: { slidesPerView: 4, spaceBetween: 16 }
                }
            });

            const prev = document.querySelector('.faith-pdp-rel-prev');
            const next = document.querySelector('.faith-pdp-rel-next');
            if (prev) prev.addEventListener('click', () => el.swiper.slidePrev());
            if (next) next.addEventListener('click', () => el.swiper.slideNext());
        })();

        /* ------------------------------------------------------------------
         * Faith PDP: Sticky Add-to-Cart bars (slide up when main ATC out of view)
         * ------------------------------------------------------------------ */
        window.tsbStickyQty = function (delta) {
            const mainQty = document.querySelector('.product-details input[name="quantity"]');
            const desktopDisp = document.getElementById('tsbStickyQtyVal');
            const mobileDisp = document.getElementById('faithMobileStickyQtyVal');
            const desktopInput = document.getElementById('tsbStickyQtyInput');
            const mobileInput = document.getElementById('mobileStickyQtyInput');

            let current = parseInt((mainQty ? mainQty.value : (desktopDisp ? desktopDisp.textContent : '1')) || '1', 10);
            if (isNaN(current)) current = 1;
            let val = Math.max(1, current + delta);

            if (desktopDisp) desktopDisp.textContent = val;
            if (mobileDisp) mobileDisp.textContent = val;
            if (desktopInput) desktopInput.value = val;
            if (mobileInput) mobileInput.value = val;
            if (mainQty) {
                mainQty.value = val;
                const qtyWrap = mainQty.closest('.product-quantity-input, .quantity');
                const minusBtn = qtyWrap ? qtyWrap.querySelector('.minus') : null;
                if (minusBtn) minusBtn.disabled = val <= 1;
                mainQty.dispatchEvent(new Event('change', { bubbles: true }));
            }
        };

        function tsbSyncQtyFromMain() {
            const mainQty = document.querySelector('.product-details input[name="quantity"]');
            if (!mainQty) return;
            let val = parseInt(mainQty.value || '1', 10);
            if (isNaN(val) || val < 1) val = 1;
            const desktopDisp = document.getElementById('tsbStickyQtyVal');
            const mobileDisp = document.getElementById('faithMobileStickyQtyVal');
            const desktopInput = document.getElementById('tsbStickyQtyInput');
            const mobileInput = document.getElementById('mobileStickyQtyInput');
            if (desktopDisp) desktopDisp.textContent = val;
            if (mobileDisp) mobileDisp.textContent = val;
            if (desktopInput) desktopInput.value = val;
            if (mobileInput) mobileInput.value = val;
        }
        window.tsbSyncQtyFromMain = tsbSyncQtyFromMain;

        document.addEventListener('input', function (e) {
            if (e.target && e.target.matches('.product-details input[name="quantity"]')) tsbSyncQtyFromMain();
        });
        document.addEventListener('change', function (e) {
            if (e.target && e.target.matches('.product-details input[name="quantity"]')) tsbSyncQtyFromMain();
        });
        document.addEventListener('click', function (e) {
            if (e.target && e.target.closest('.product-details .qtyButton')) setTimeout(tsbSyncQtyFromMain, 0);
        });

        function updateFaithStickyBars() {
            const mainBtn = document.querySelector('.faith-pdp-hero .sinderella-btn-cart.addToCart');
            const desktopBar = document.getElementById('faithDesktopStickyBar');
            const mobileBar = document.getElementById('faithMobileStickyBar');
            if (!desktopBar && !mobileBar) return;

            let pastMain = mainBtn ? (mainBtn.getBoundingClientRect().bottom < 0) : false;
            const show = window.scrollY > 480 || pastMain;

            if (desktopBar) desktopBar.classList.toggle('is-visible', show);
            if (mobileBar) mobileBar.classList.toggle('is-visible', show);
        }
        window.addEventListener('scroll', updateFaithStickyBars, { passive: true });
        $(document).ready(updateFaithStickyBars);

        /* ------------------------------------------------------------------
         * 2-WAY VARIANT SYNC: Top Hero ⇄ Bottom Sticky Bars
         * Mirrors active + disabled/unavailable state both ways
         * ------------------------------------------------------------------ */
        function tsbSyncStickyVariantStates() {
            const $topBtns = $('.faith-pdp-hero .attributeBtn');
            if (!$topBtns.length) return;

            $topBtns.each(function() {
                const $topBtn = $(this);
                const attrData = $topBtn.data('attribute');
                const attrId = attrData && attrData.id !== undefined ? String(attrData.id) : null;
                if (!attrId) return;

                const isActive = $topBtn.hasClass('active');
                const isDisabled = $topBtn.hasClass('disabled') || $topBtn.hasClass('unavailable') || $topBtn.prop('disabled');

                $(`.faith-sticky-variant-btn[data-attr-id="${attrId}"]`)
                    .toggleClass('active', isActive)
                    .toggleClass('disabled unavailable', isDisabled)
                    .prop('disabled', isDisabled);

                const $ddItem = $(`.faith-sticky-dd-item[data-attr-id="${attrId}"]`);
                if ($ddItem.length) {
                    $ddItem
                        .toggleClass('active', isActive)
                        .toggleClass('disabled unavailable', isDisabled)
                        .prop('disabled', isDisabled)
                        .css({
                            background: isActive ? '#1a1216' : 'transparent',
                            color: isActive ? '#fff' : (isDisabled ? '#a89ca1' : '#23181c'),
                            textDecoration: isDisabled ? 'line-through' : 'none',
                            opacity: isDisabled ? 0.55 : 1,
                            cursor: isDisabled ? 'not-allowed' : 'pointer'
                        });
                    $ddItem.find('.faith-dd-check').css('opacity', isActive ? 1 : 0);
                    if (isActive) {
                        $ddItem.closest('.faith-sticky-dd').find('.faith-sticky-dd-label').text($ddItem.attr('data-label'));
                    }
                }
            });
        }
        window.tsbSyncStickyVariantStates = tsbSyncStickyVariantStates;

        function tsbSync2WayVariants() {
            // Initial sync after product_details.js runs updateInitialAvailability()
            $(function() {
                tsbSyncStickyVariantStates();
                setTimeout(tsbSyncStickyVariantStates, 50);

                // Keep sticky pills synced whenever hero attribute button classes/disabled change
                const attrContainer = document.querySelector('.faith-pdp-hero .product-attribute');
                if (attrContainer && window.MutationObserver) {
                    const observer = new MutationObserver(tsbSyncStickyVariantStates);
                    observer.observe(attrContainer, {
                        subtree: true,
                        attributes: true,
                        attributeFilter: ['class', 'disabled']
                    });
                }
            });

            // Top → Sticky fallback on click
            $(document).on('click', '.faith-pdp-hero .attributeBtn', function() {
                setTimeout(tsbSyncStickyVariantStates, 0);
            });

            // Custom Sticky Dropdown toggle & outside click close
            $(document).on('click', '.faith-sticky-dd-trigger', function(e) {
                e.stopPropagation();
                const $dd = $(this).closest('.faith-sticky-dd');
                const $menu = $dd.find('.faith-sticky-dd-menu');
                const isOpen = $menu.is(':visible');
                $('.faith-sticky-dd-menu').hide();
                $('.faith-sticky-dd-trigger').attr('aria-expanded', 'false').find('.faith-sticky-dd-caret').css('transform', 'rotate(0deg)');
                if (!isOpen) {
                    $menu.show();
                    $(this).attr('aria-expanded', 'true').find('.faith-sticky-dd-caret').css('transform', 'rotate(180deg)');
                }
            });

            $(document).on('click', function() {
                $('.faith-sticky-dd-menu').hide();
                $('.faith-sticky-dd-trigger').attr('aria-expanded', 'false').find('.faith-sticky-dd-caret').css('transform', 'rotate(0deg)');
            });

            $(document).on('click', '.faith-sticky-dd-menu', function(e) {
                e.stopPropagation();
            });

            // Sticky Dropdown → Top: trigger matching hero button
            $(document).on('click', '.faith-sticky-dd-item', function() {
                const $item = $(this);
                if ($item.hasClass('disabled') || $item.hasClass('unavailable') || $item.prop('disabled')) return;
                const attrId = $item.attr('data-attr-id');
                if (!attrId) return;

                const $topBtn = $('.faith-pdp-hero .attributeBtn').filter(function() {
                    const d = $(this).data('attribute');
                    return d && String(d.id) === String(attrId);
                }).first();

                if ($topBtn.length && !$topBtn.hasClass('disabled') && !$topBtn.prop('disabled')) {
                    $topBtn.trigger('click');
                }
                $('.faith-sticky-dd-menu').hide();
                $('.faith-sticky-dd-trigger').attr('aria-expanded', 'false').find('.faith-sticky-dd-caret').css('transform', 'rotate(0deg)');
            });

            // Sticky → Top: trigger matching hero button (respects disabled/unavailable state)
            $(document).on('click', '.faith-sticky-variant-btn', function() {
                const $stickyBtn = $(this);
                if ($stickyBtn.hasClass('disabled') || $stickyBtn.hasClass('unavailable') || $stickyBtn.prop('disabled')) {
                    return;
                }
                const attrId = $stickyBtn.attr('data-attr-id');
                if (!attrId) return;

                const $topBtn = $('.faith-pdp-hero .attributeBtn').filter(function() {
                    const d = $(this).data('attribute');
                    return d && String(d.id) === String(attrId);
                }).first();

                if (!$topBtn.length || $topBtn.hasClass('disabled') || $topBtn.prop('disabled')) return;
                $topBtn.trigger('click');
            });
        }
        tsbSync2WayVariants();

        /* ------------------------------------------------------------------
         * AJAX Reviews loader (kept functional inside Review tab)
         * ------------------------------------------------------------------ */
        function tsbLoadPdpReviews(url) {
            if (!url) return;
            $.ajax({
                url: url,
                method: 'GET',
                beforeSend: function () {
                    $('.review-area').html('<div class="text-center py-4"><span class="spinner-border spinner-border-sm text-secondary" role="status"></span></div>');
                },
                success: function (response) {
                    $('.review-area').html(response);
                    if (typeof lazyload === 'function') lazyload();
                },
                error: function () {
                    $('.review-area').html('<p class="text-muted text-center py-4">@lang("No reviews yet for this product.")</p>');
                }
            });
        }

        @if (gs('product_review') && Route::has('product.review.page'))
            tsbLoadPdpReviews(`{{ route('product.review.page', $product->id) }}`);
        @endif

        $(document).on('click', '#loadMoreBtn', function () {
            let url = $(this).data('url');
            let $btn = $(this);
            $btn.text('@lang("Loading...")').prop('disabled', true);
            $.ajax({
                url: url,
                method: 'GET',
                success: function (response) {
                    $btn.remove();
                    $('.review-area').append(response);
                    if (typeof lazyload === 'function') lazyload();
                }
            });
        });

        /* Pincode Check Simulation */
        $(document).on('click', '#checkPincodeBtn', function () {
            let pin = $('#pincodeInput').val().trim();
            let $msg = $('#pincodeMessage');
            if (pin.length === 6 && /^\d+$/.test(pin)) {
                $msg.removeClass('d-none text-danger').addClass('text-success').html('<i class="las la-check-circle me-1"></i> @lang("Delivery available to") ' + pin + ' • @lang("Dispatches within 24 hours")');
            } else {
                $msg.removeClass('d-none text-success').addClass('text-danger').html('<i class="las la-exclamation-circle me-1"></i> @lang("Please enter a valid 6-digit pincode")');
            }
        });

        /* Scroll reveal */
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.faith-pdp-reveal').forEach(el => revealObserver.observe(el));
    </script>
@endpush
