@extends('Template::layouts.master')

@section('content')
    <div class="shopify-product-details-page sinderella-product-page py-3 py-lg-4">
        <style>
            .sinderella-product-page .quantity-wrapper,
            .sinderella-product-page .qty-container,
            .sinderella-product-page .sinderella-qty-wrap,
            .sinderella-product-page .sinderella-qty-box,
            .sinderella-product-page .sinderella-btn-cart,
            .sinderella-product-page .sinderella-buy-now,
            .sinderella-product-page .gokwik-buy-now,
            .sinderella-product-page .btn-buy-now,
            .sinderella-product-page .cart-qty-box,
            .sinderella-product-page [class*="qty"],
            .sinderella-product-page [class*="buy"] {
                border-radius: 6px !important;
            }
            @media (min-width: 1200px) {
                .sinderella-product-page > .container {
                    max-width: 1200px !important;
                    padding-left: 28px !important;
                    padding-right: 28px !important;
                }
                .sinderella-product-page .quick-view-wrapper > .row,
                .sinderella-product-page .sinderella-qv-row {
                    --bs-gutter-x: 3.5rem !important;
                }
                .sinderella-product-page .quick-view-wrapper > .row > .col-lg-6:first-child,
                .sinderella-product-page .sinderella-qv-row > div:first-child {
                    flex: 0 0 56% !important;
                    max-width: 56% !important;
                }
                .sinderella-product-page .quick-view-wrapper > .row > .col-lg-6:last-child,
                .sinderella-product-page .sinderella-qv-row > div:last-child {
                    flex: 0 0 44% !important;
                    max-width: 44% !important;
                }
            }
        </style>
        <div class="container">
            {{-- Breadcrumbs --}}
            <nav aria-label="breadcrumb" class="sinderella-breadcrumb-nav mb-3 mb-lg-4">
                <ol class="sinderella-breadcrumb">
                    <li><a href="{{ route('home') }}"><i class="las la-home me-1"></i>@lang('Home')</a></li>
                    <li class="separator">/</li>
                    <li><a href="{{ route('product.all') }}">@lang('Shop')</a></li>
                    @if ($product->categories && $product->categories->count())
                        <li class="separator">/</li>
                        <li><a href="{{ $product->categories->first()->shopLink() }}">{{ __($product->categories->first()->name) }}</a></li>
                    @endif
                    <li class="separator">/</li>
                    <li class="current" aria-current="page">{{ Str::limit(__($product->name), 40) }}</li>
                </ol>
            </nav>

            {{-- Main Content (Gallery + Details Form) --}}
            <div class="row g-4 g-xl-5">
                <div class="col-12">
                    @include($activeTemplate . 'partials.quick_view')
                </div>

                {{-- 2. Full-Width Luxury Tabbed Section (Editorial Minimalist Underline Tabs) --}}
                <div class="col-12 mt-3 mt-md-5 pt-1 pt-md-3">
                    <div class="luxury-tabs-wrapper">
                        <ul class="nav luxury-editorial-tabs justify-content-start justify-content-md-center" id="productInfoTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-story-btn" data-bs-toggle="tab" data-bs-target="#tab-story" type="button" role="tab">
                                    <i class="las la-feather-alt me-1.5 fs-15"></i>@lang('Description & Details')
                                </button>
                            </li>
                            @if ($product->specification && $product->productType)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tab-specs-btn" data-bs-toggle="tab" data-bs-target="#tab-specs" type="button" role="tab">
                                        <i class="las la-list-alt me-1.5 fs-15"></i>@lang('Specifications')
                                    </button>
                                </li>
                            @endif

                        </ul>

                        <div class="tab-content luxury-tab-content-card" id="productInfoTabsContent">
                            {{-- Tab 1: Product Story & Description --}}
                            <div class="tab-pane fade show active" id="tab-story" role="tabpanel">
                                <div class="row g-4 align-items-center">
                                    <div class="col-lg-7">
                                        @if ($product->categories && $product->categories->count())
                                            <span class="text-uppercase fw-bold text-plum fs-11 letter-spacing-1 mb-2 d-block">{{ __($product->categories->first()->name) }}</span>
                                        @endif
                                        <h4 class="fw-bold mb-3 font-serif text-dark fs-22">{{ __($product->name) }}</h4>
                                        <div class="product-description-content fs-14 text-muted lh-lg">
                                            @php
                                                $desc = preg_replace('/<\/?br>/', '', $product->description, 1);
                                                echo $desc;
                                            @endphp
                                        </div>
                                        @if ($product->extra_descriptions)
                                            <div class="row g-2 mt-3">
                                                @foreach ($product->extra_descriptions as $extra)
                                                    <div class="col-sm-6">
                                                        <div class="p-2.5 rounded-2 bg-light border">
                                                            <strong class="d-block text-dark mb-0.5 fs-13">{{ __(@$extra['key']) }}</strong>
                                                            <div class="text-muted fs-12">@php echo @$extra['value']; @endphp</div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="atelier-summary-card">
                                            <div class="d-flex align-items-center gap-2 mb-3">
                                                <span class="atelier-dot"></span>
                                                <span class="text-uppercase fs-11 fw-bold letter-spacing-1 text-muted">@lang('The Secret Boutique Standard')</span>
                                            </div>
                                            <h6 class="font-serif fw-bold text-dark fs-17 mb-2">@lang('Designed For Flawless Comfort')</h6>
                                            <p class="text-muted fs-13 mb-3">@lang('Engineered to support, contour, and celebrate your natural silhouette with zero compromise on luxury.')</p>
                                            
                                            <div class="atelier-features-list">
                                                <div class="atelier-feature-item">
                                                    <i class="las la-lock"></i>
                                                    <span><strong>@lang('100% Discreet Delivery'):</strong> @lang('Shipped in completely plain, unmarked boxes for absolute privacy.')</span>
                                                </div>
                                                <div class="atelier-feature-item">
                                                    <i class="las la-feather"></i>
                                                    <span><strong>@lang('Seamless Fit Architecture'):</strong> @lang('Ultra-soft, breathable fabrics contoured for effortless all-day wear.')</span>
                                                </div>
                                                <div class="atelier-feature-item mb-0">
                                                    <i class="las la-check-circle"></i>
                                                    <span><strong>@lang('Hand-Inspected Quality'):</strong> @lang('Every piece passes thorough boutique inspection before dispatch.')</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Tab 2: Specifications --}}
                            @if ($product->specification && $product->productType)
                                <div class="tab-pane fade" id="tab-specs" role="tabpanel">
                                    <h4 class="fw-bold mb-3 font-serif text-dark fs-22">@lang('Detailed Specifications')</h4>
                                    @foreach ($product->productType->specifications as $specificationGroup)
                                        @if (collect($product->specification)->whereIn('key', $specificationGroup['attributes'])->whereNotNull('value')->count())
                                            <div class="spec-table-group mb-4">
                                                <h6 class="fw-bold mb-2 text-uppercase text-muted fs-12 letter-spacing-1">{{ __($specificationGroup['group_name']) }}</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered align-middle mb-0">
                                                        <tbody>
                                                            @foreach ($specificationGroup['attributes'] ?? [] as $attribute)
                                                                @php $spec = collect($product->specification)->firstWhere('key', $attribute); @endphp
                                                                @if (@$spec->value)
                                                                    <tr>
                                                                        <td class="text-muted fs-13 bg-light" style="width: 35%;">{{ __($attribute) }}</td>
                                                                        <td class="fw-medium text-dark fs-13">{{ @$spec->value }}</td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif


                        </div>
                    </div>
                </div>

                {{-- 3. Dedicated Full-Width Customer Reviews Section (Orion Elite Pro Style) --}}
                @if (gs('product_review'))
                    @php
                        $productReviews = $product->reviews()->with('user')->latest()->get();
                        $totalReviews = $productReviews->count();
                        $avgRating = $totalReviews > 0 ? round($productReviews->avg('rating'), 2) : 0;
                        $starCounts = [];
                        for ($s = 5; $s >= 1; $s--) {
                            $starCounts[$s] = $productReviews->where('rating', $s)->count();
                        }
                    @endphp
                    <div class="col-12 mt-4 mt-md-5 pt-2" id="reviewsSectionCol">
                        <style>
                            .tsb-pd-reviews-wrap {
                                padding: 28px 0 12px;
                            }
                            .tsb-pd-reviews-heading {
                                text-align: center;
                                font-size: clamp(24px, 2.6vw, 30px);
                                font-weight: 500;
                                color: #18181b;
                                margin-bottom: 28px;
                            }
                            .tsb-pd-summary-grid {
                                display: grid;
                                grid-template-columns: 1fr 1.4fr 1fr;
                                align-items: center;
                                gap: 28px;
                                padding-bottom: 28px;
                                border-bottom: 1px solid rgba(0, 0, 0, 0.07);
                                margin-bottom: 28px;
                            }
                            .tsb-pd-avg-box {
                                display: flex;
                                flex-direction: column;
                                align-items: flex-start;
                                gap: 4px;
                            }
                            .tsb-pd-avg-row {
                                display: flex;
                                align-items: center;
                                gap: 8px;
                                font-size: 15px;
                                color: #18181b;
                            }
                            .tsb-pd-stars {
                                color: #5c0f1b;
                                font-size: 15px;
                                display: inline-flex;
                                gap: 2px;
                            }
                            .tsb-pd-based {
                                font-size: 13px;
                                color: #52525b;
                            }
                            .tsb-pd-bars {
                                display: flex;
                                flex-direction: column;
                                gap: 6px;
                            }
                            .tsb-pd-bar-row {
                                display: flex;
                                align-items: center;
                                gap: 10px;
                                font-size: 12.5px;
                                color: #52525b;
                            }
                            .tsb-pd-bar-stars {
                                color: #5c0f1b;
                                font-size: 12px;
                                min-width: 72px;
                                display: inline-flex;
                                gap: 1px;
                            }
                            .tsb-pd-bar-track {
                                flex: 1;
                                height: 8px;
                                background: #e5e7eb;
                                border-radius: 4px;
                                overflow: hidden;
                            }
                            .tsb-pd-bar-fill {
                                height: 100%;
                                background: #5c0f1b;
                                border-radius: 4px;
                            }
                            .tsb-pd-bar-count {
                                min-width: 24px;
                                text-align: right;
                            }
                            .tsb-pd-write-wrap {
                                display: flex;
                                justify-content: flex-end;
                            }
                            .tsb-pd-write-btn {
                                background: #5c0f1b;
                                color: #ffffff !important;
                                border: none;
                                border-radius: 4px;
                                padding: 10px 28px;
                                font-size: 13.5px;
                                font-weight: 600;
                                cursor: pointer;
                                transition: background-color 0.2s ease;
                                text-decoration: none;
                                display: inline-block;
                            }
                            .tsb-pd-write-btn:hover {
                                background: #7a1c24;
                            }
                            .tsb-pd-cards-grid {
                                display: grid;
                                grid-template-columns: repeat(4, 1fr);
                                gap: 16px;
                            }
                            .tsb-pd-review-card {
                                background: #ffffff;
                                border: 1px solid rgba(0, 0, 0, 0.07);
                                border-radius: 10px;
                                padding: 18px;
                                display: flex;
                                flex-direction: column;
                                gap: 10px;
                            }
                            .tsb-pd-card-head {
                                display: flex;
                                align-items: center;
                                justify-content: space-between;
                                font-size: 12px;
                                color: #71717a;
                            }
                            .tsb-pd-card-user {
                                display: flex;
                                align-items: center;
                                gap: 8px;
                                font-size: 13.5px;
                                font-weight: 600;
                                color: #5c0f1b;
                            }
                            .tsb-pd-verified-tag {
                                background: #5c0f1b;
                                color: #ffffff;
                                font-size: 10px;
                                padding: 2px 6px;
                                border-radius: 3px;
                                font-weight: 500;
                            }
                            .tsb-pd-card-comment {
                                font-size: 13.5px;
                                line-height: 1.55;
                                color: #3f3f46;
                                margin: 0;
                            }
                            @media (max-width: 991px) {
                                .tsb-pd-summary-grid {
                                    grid-template-columns: 1fr;
                                    gap: 18px;
                                }
                                .tsb-pd-write-wrap {
                                    justify-content: flex-start;
                                }
                                .tsb-pd-cards-grid {
                                    grid-template-columns: repeat(2, 1fr);
                                }
                            }
                            @media (max-width: 575px) {
                                .tsb-pd-cards-grid {
                                    grid-template-columns: 1fr;
                                }
                            }
                        </style>

                        <div class="tsb-pd-reviews-wrap">
                            <h3 class="tsb-pd-reviews-heading">@lang('Customer Reviews')</h3>

                            <div class="tsb-pd-summary-grid">
                                <div class="tsb-pd-avg-box">
                                    <div class="tsb-pd-avg-row">
                                        <span class="tsb-pd-stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="{{ $i <= round($avgRating) ? 'las la-star' : 'lar la-star' }}"></i>
                                            @endfor
                                        </span>
                                        <strong>{{ $totalReviews > 0 ? number_format($avgRating, 2) : '0.00' }} @lang('out of 5')</strong>
                                    </div>
                                    <div class="tsb-pd-based">
                                        @lang('Based on') {{ $totalReviews }} {{ Str::plural('review', $totalReviews) }}
                                    </div>
                                </div>

                                <div class="tsb-pd-bars">
                                    @for ($s = 5; $s >= 1; $s--)
                                        @php
                                            $cnt = $starCounts[$s];
                                            $pct = $totalReviews > 0 ? round(($cnt / $totalReviews) * 100) : 0;
                                        @endphp
                                        <div class="tsb-pd-bar-row">
                                            <span class="tsb-pd-bar-stars">
                                                @for ($k = 1; $k <= 5; $k++)
                                                    <i class="{{ $k <= $s ? 'las la-star' : 'lar la-star' }}"></i>
                                                @endfor
                                            </span>
                                            <div class="tsb-pd-bar-track">
                                                <div class="tsb-pd-bar-fill" style="width: {{ $pct }}%;"></div>
                                            </div>
                                            <span class="tsb-pd-bar-count">{{ $cnt }}</span>
                                        </div>
                                    @endfor
                                </div>

                                <div class="tsb-pd-write-wrap">
                                    @auth
                                        <a href="{{ route('user.review.index') }}" class="tsb-pd-write-btn">@lang('Write a review')</a>
                                    @else
                                        <button type="button" class="tsb-pd-write-btn" data-bs-toggle="modal" data-bs-target="#loginModal">@lang('Write a review')</button>
                                    @endauth
                                </div>
                            </div>

                            @if ($totalReviews > 0)
                                <div class="tsb-pd-cards-grid">
                                    @foreach ($productReviews->take(8) as $rev)
                                        <div class="tsb-pd-review-card">
                                            <div class="tsb-pd-card-head">
                                                <span class="tsb-pd-stars">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i class="{{ $i <= $rev->rating ? 'las la-star' : 'lar la-star' }}"></i>
                                                    @endfor
                                                </span>
                                                <span>{{ $rev->created_at?->format('d/m/Y') }}</span>
                                            </div>
                                            <div class="tsb-pd-card-user">
                                                <span>{{ __($rev->user?->fullname ?: $rev->user?->username ?: 'Verified Customer') }}</span>
                                                <span class="tsb-pd-verified-tag">@lang('Verified')</span>
                                            </div>
                                            <p class="tsb-pd-card-comment">{{ __($rev->review) }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-center text-muted py-3 mb-0">@lang('No reviews yet. Be the first to review this product!')</p>
                            @endif
                        </div>

                        {{-- Live Database Reviews Container --}}
                        <div class="review-area"></div>
                    </div>
                @endif

                {{-- Related / Pair With These Section --}}
                @if ($otherProducts->count() > 0)
                    <div class="col-12 mt-3 mt-md-5 pt-0 pt-md-3" id="crossSellSectionCol">
                        <style>
                            #crossSellSectionCol .cross-sell-pretitle {
                                font-size: 13px !important;
                                letter-spacing: 0.16em !important;
                            }
                            #crossSellSectionCol .cross-sell-title {
                                font-size: clamp(28px, 3.2vw, 38px) !important;
                                margin-top: 6px !important;
                            }
                            #crossSellSectionCol .cross-sell-subtitle {
                                font-size: 15.5px !important;
                            }
                            .tsb-paired-slider-wrap {
                                position: relative;
                                margin-top: 24px;
                            }
                            .tsb-paired-track {
                                display: flex;
                                flex-wrap: nowrap;
                                gap: 16px;
                                overflow-x: auto;
                                scroll-behavior: smooth;
                                scrollbar-width: none;
                                -ms-overflow-style: none;
                                padding: 4px 2px 12px;
                            }
                            .tsb-paired-track::-webkit-scrollbar {
                                display: none;
                            }
                            .tsb-paired-slide {
                                flex: 0 0 calc(25% - 12px);
                                min-width: 240px;
                            }
                            .tsb-paired-nav-btn {
                                position: absolute;
                                top: 40%;
                                transform: translateY(-50%);
                                width: 40px;
                                height: 40px;
                                border-radius: 50%;
                                background: #ffffff;
                                border: 1px solid rgba(0, 0, 0, 0.1);
                                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
                                color: #18181b;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                cursor: pointer;
                                z-index: 5;
                                transition: background-color 0.2s ease, transform 0.2s ease;
                            }
                            .tsb-paired-nav-btn:hover {
                                background: #7a1c24;
                                color: #ffffff;
                                border-color: #7a1c24;
                            }
                            .tsb-paired-prev { left: -14px; }
                            .tsb-paired-next { right: -14px; }
                            @media (max-width: 991px) {
                                .tsb-paired-slide { flex: 0 0 calc(33.333% - 11px); }
                            }
                            @media (max-width: 767px) {
                                .tsb-paired-slide { flex: 0 0 calc(50% - 8px); min-width: 170px; }
                                .tsb-paired-prev { left: 4px; }
                                .tsb-paired-next { right: 4px; }
                            }
                        </style>
                        <div class="sinderella-cross-sell text-center">
                            <div class="cross-sell-pretitle">@lang('CURATED FOR YOU')</div>
                            <h2 class="cross-sell-title">@lang('Frequently Paired With')</h2>
                            <p class="cross-sell-subtitle">@lang('Handpicked styles crafted to complement your comfort and silhouette.')</p>

                            <div class="tsb-paired-slider-wrap">
                                <button type="button" class="tsb-paired-nav-btn tsb-paired-prev" aria-label="Previous" onclick="document.getElementById('tsbPairedTrack').scrollBy({ left: -320, behavior: 'smooth' })">
                                    <i class="las la-angle-left"></i>
                                </button>
                                <div class="tsb-paired-track text-start" id="tsbPairedTrack">
                                    @foreach ($otherProducts as $relatedProduct)
                                        <div class="tsb-paired-slide">
                                            <x-dynamic-component :component="frontendComponent('product-card')" :product="$relatedProduct" />
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="tsb-paired-nav-btn tsb-paired-next" aria-label="Next" onclick="document.getElementById('tsbPairedTrack').scrollBy({ left: 320, behavior: 'smooth' })">
                                    <i class="las la-angle-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Mobile Sticky Bottom Action Bar (Matching Desktop Sticky Bar) --}}
    <div class="mobile-sticky-cta d-lg-none" id="mobileStickyCta">
        <div class="mobile-sticky-cta-inner flex-column align-items-stretch gap-2">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="mobile-sticky-info">
                    <img src="{{ $images->first()?->full_url ?? asset('assets/images/default.png') }}" alt="{{ __($product->name) }}" class="sticky-cta-thumb">
                    <div class="mobile-sticky-meta">
                        <div class="sticky-cta-title text-truncate">{{ __($product->name) }}</div>
                    </div>
                </div>
                <div class="sticky-cta-price" id="mobileStickyPrice">@php echo $product->formattedPrice(); @endphp</div>
            </div>

            <div class="d-flex align-items-center gap-2 w-100">
                @if ($product->productVariants && $product->productVariants->count() > 0)
                    @php
                        $firstMobileVariant = $product->productVariants->first();
                        $firstMobilePrice = $firstMobileVariant->sale_price ?: ($firstMobileVariant->regular_price ?: $product->salePrice());
                    @endphp
                    <div class="tsb-custom-select tsb-mobile-sticky-select" id="tsbMobileStickyVariantDropdown">
                        <button type="button" class="tsb-custom-select-trigger" aria-haspopup="listbox" aria-expanded="false" onclick="tsbToggleMobileStickyDropdown(event)">
                            <span class="tsb-custom-select-label" id="tsbMobileStickySelectedLabel">
                                {{ __($firstMobileVariant->name) }} &middot; {{ gs('cur_sym') }}{{ showAmount($firstMobilePrice, currencyFormat: false) }}
                            </span>
                            <i class="las la-angle-up tsb-custom-select-arrow"></i>
                        </button>
                        <div class="tsb-custom-select-menu" role="listbox">
                            @foreach ($product->productVariants as $idx => $variant)
                                @php
                                    $vPrice = $variant->sale_price ?: ($variant->regular_price ?: $product->salePrice());
                                    $vPriceFormatted = gs('cur_sym') . showAmount($vPrice, currencyFormat: false);
                                @endphp
                                <button type="button"
                                        class="tsb-custom-option {{ $idx === 0 ? 'is-selected' : '' }}"
                                        role="option"
                                        aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                        data-value="{{ $variant->id }}"
                                        data-label="{{ __($variant->name) }} · {{ $vPriceFormatted }}"
                                        onclick="tsbSelectMobileStickyVariant(this)">
                                    <span>{{ __($variant->name) }}</span>
                                    <span class="tsb-custom-option-price">{{ $vPriceFormatted }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="tsb-sticky-qty flex-shrink-0">
                    <button type="button" onclick="tsbStickyQty(-1)" aria-label="@lang('Decrease quantity')">−</button>
                    <span id="tsbMobileStickyQtyVal">1</span>
                    <button type="button" onclick="tsbStickyQty(1)" aria-label="@lang('Increase quantity')">+</button>
                </div>
                <input type="hidden" name="quantity" id="mobileStickyQtyInput" value="1">
                <button type="button" id="mobileStickyAddBtn" class="btn sticky-add-btn addToCart flex-shrink-0" data-id="{{ $product->id }}" data-product_type="{{ $product->product_type }}" data-variant_id="{{ $firstMobileVariant->id ?? '' }}" @disabled(!$product->salePrice())>
                    @lang('Add to Cart')
                </button>
            </div>
        </div>
    </div>

    {{-- Desktop Sticky Bottom Action Bar --}}
    <style>
        .tsb-desktop-sticky-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 250, 248, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 -6px 24px rgba(0, 0, 0, 0.06);
            z-index: 990;
            padding: 10px 0;
            transform: translateY(100%);
            opacity: 0;
            transition: transform 0.28s ease, opacity 0.28s ease;
            pointer-events: none;
        }
        .tsb-desktop-sticky-bar.is-visible {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }
        .tsb-desktop-sticky-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .tsb-sticky-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }
        .tsb-sticky-thumb {
            width: 46px;
            height: 46px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid rgba(0, 0, 0, 0.08);
            flex-shrink: 0;
        }
        .tsb-sticky-name {
            font-size: 14.5px;
            font-weight: 500;
            color: #18181b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 420px;
        }
        .tsb-sticky-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .tsb-sticky-price-pill {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.12);
            border-radius: 6px;
            padding: 8px 14px;
            font-size: 13.5px;
            font-weight: 600;
            color: #18181b;
        }
        .tsb-custom-select {
            position: relative;
            min-width: 220px;
            max-width: 270px;
            user-select: none;
        }
        .tsb-custom-select-trigger {
            width: 100%;
            height: 38px;
            background: #ffffff;
            border: 1px solid rgba(92, 15, 27, 0.24);
            border-radius: 6px;
            padding: 0 12px;
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 13px;
            font-weight: 500;
            color: #18181b;
            cursor: pointer;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .tsb-custom-select-trigger:hover,
        .tsb-custom-select.is-open .tsb-custom-select-trigger {
            border-color: #5c0f1b;
            box-shadow: 0 0 0 3px rgba(92, 15, 27, 0.08);
        }
        .tsb-custom-select-label {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .tsb-custom-select-arrow {
            font-size: 13px;
            color: #5c0f1b;
            transition: transform 0.2s ease;
            flex-shrink: 0;
        }
        .tsb-custom-select.is-open .tsb-custom-select-arrow {
            transform: rotate(180deg);
        }
        .tsb-custom-select-menu {
            position: absolute;
            bottom: calc(100% + 10px);
            left: 0;
            min-width: 100%;
            width: max-content;
            max-width: 320px;
            max-height: 240px;
            overflow-y: auto;
            background: #ffffff;
            border: 1px solid rgba(92, 15, 27, 0.16);
            border-radius: 10px;
            box-shadow: 0 14px 34px rgba(24, 24, 27, 0.14), 0 4px 12px rgba(92, 15, 27, 0.08);
            padding: 6px;
            z-index: 1050;
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px);
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
        }
        .tsb-custom-select.is-open .tsb-custom-select-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .tsb-custom-option {
            width: 100%;
            background: transparent;
            border: none;
            border-radius: 7px;
            padding: 9px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
            font-weight: 500;
            color: #18181b;
            text-align: left;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .tsb-custom-option:hover {
            background: #fdf4f3;
            color: #5c0f1b;
        }
        .tsb-custom-option.is-selected {
            background: #5c0f1b;
            color: #ffffff;
            font-weight: 600;
        }
        .tsb-custom-option-price {
            font-size: 12.5px;
            opacity: 0.9;
            white-space: nowrap;
        }
        .tsb-sticky-qty {
            display: inline-flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.12);
            border-radius: 6px;
            height: 38px;
        }
        .tsb-sticky-qty button {
            background: transparent;
            border: none;
            width: 32px;
            height: 100%;
            font-size: 15px;
            color: #18181b;
            cursor: pointer;
        }
        .tsb-sticky-qty span {
            min-width: 26px;
            text-align: center;
            font-size: 13.5px;
            font-weight: 600;
        }
        .tsb-sticky-add-btn {
            background: #5c0f1b;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 0 24px;
            height: 38px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        .tsb-sticky-add-btn:hover {
            background: #7a1c24;
        }
    </style>

    <div class="tsb-desktop-sticky-bar d-none d-lg-block" id="tsbDesktopStickyBar">
        <div class="tsb-desktop-sticky-inner">
            <div class="tsb-sticky-left">
                <img src="{{ $images->first()?->full_url ?? asset('assets/images/default.png') }}" alt="{{ __($product->name) }}" class="tsb-sticky-thumb">
                <div class="tsb-sticky-name">{{ __($product->name) }}</div>
            </div>
            <div class="tsb-sticky-right">
                @if ($product->productVariants && $product->productVariants->count() > 0)
                    @php
                        $firstStickyVariant = $product->productVariants->first();
                        $firstStickyPrice = $firstStickyVariant->sale_price ?: ($firstStickyVariant->regular_price ?: $product->salePrice());
                    @endphp
                    <div class="tsb-custom-select" id="tsbStickyVariantDropdown">
                        <button type="button" class="tsb-custom-select-trigger" aria-haspopup="listbox" aria-expanded="false" onclick="tsbToggleStickyDropdown(event)">
                            <span class="tsb-custom-select-label" id="tsbStickySelectedLabel">
                                {{ __($firstStickyVariant->name) }} &middot; {{ gs('cur_sym') }}{{ showAmount($firstStickyPrice, currencyFormat: false) }}
                            </span>
                            <i class="las la-angle-up tsb-custom-select-arrow"></i>
                        </button>
                        <div class="tsb-custom-select-menu" role="listbox">
                            @foreach ($product->productVariants as $idx => $variant)
                                @php
                                    $vPrice = $variant->sale_price ?: ($variant->regular_price ?: $product->salePrice());
                                    $vPriceFormatted = gs('cur_sym') . showAmount($vPrice, currencyFormat: false);
                                @endphp
                                <button type="button"
                                        class="tsb-custom-option {{ $idx === 0 ? 'is-selected' : '' }}"
                                        role="option"
                                        aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                        data-value="{{ $variant->id }}"
                                        data-label="{{ __($variant->name) }} · {{ $vPriceFormatted }}"
                                        onclick="tsbSelectStickyVariant(this)">
                                    <span>{{ __($variant->name) }}</span>
                                    <span class="tsb-custom-option-price">{{ $vPriceFormatted }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="tsb-sticky-price-pill">@php echo $product->formattedPrice(); @endphp</div>
                @endif
                <div class="tsb-sticky-qty">
                    <button type="button" onclick="tsbStickyQty(-1)">−</button>
                    <span id="tsbStickyQtyVal">1</span>
                    <button type="button" onclick="tsbStickyQty(1)">+</button>
                </div>
                <input type="hidden" name="quantity" id="tsbStickyQtyInput" value="1">
                <button type="button" id="tsbStickyAddBtn" class="tsb-sticky-add-btn addToCart" data-id="{{ $product->id }}" data-product_type="{{ $product->product_type }}" data-variant_id="{{ $firstStickyVariant->id ?? '' }}" @disabled(!$product->salePrice())>
                    @lang('Add to Cart')
                </button>
            </div>
        </div>
    </div>

    <script>
        function tsbToggleStickyDropdown(e) {
            e.stopPropagation();
            const dd = document.getElementById('tsbStickyVariantDropdown');
            if (!dd) return;
            const isOpen = dd.classList.toggle('is-open');
            const trigger = dd.querySelector('.tsb-custom-select-trigger');
            if (trigger) trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
        function tsbToggleMobileStickyDropdown(e) {
            e.stopPropagation();
            const dd = document.getElementById('tsbMobileStickyVariantDropdown');
            if (!dd) return;
            const isOpen = dd.classList.toggle('is-open');
            const trigger = dd.querySelector('.tsb-custom-select-trigger');
            if (trigger) trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
        function tsbSelectMobileStickyVariant(btn) {
            const dd = document.getElementById('tsbMobileStickyVariantDropdown');
            const label = document.getElementById('tsbMobileStickySelectedLabel');
            if (!dd || !btn) return;
            dd.querySelectorAll('.tsb-custom-option').forEach(opt => {
                opt.classList.remove('is-selected');
                opt.setAttribute('aria-selected', 'false');
            });
            btn.classList.add('is-selected');
            btn.setAttribute('aria-selected', 'true');
            if (label) label.textContent = btn.getAttribute('data-label') || '';
            const selectedVal = btn.getAttribute('data-value') || '';
            const mainVariantInput = document.querySelector('input[name="variant_id"]');
            if (mainVariantInput) mainVariantInput.value = selectedVal;
            const mobileAddBtn = document.getElementById('mobileStickyAddBtn');
            if (mobileAddBtn) mobileAddBtn.setAttribute('data-variant_id', selectedVal);
            const stickyAddBtn = document.getElementById('tsbStickyAddBtn');
            if (stickyAddBtn) stickyAddBtn.setAttribute('data-variant_id', selectedVal);
            dd.classList.remove('is-open');
            const trigger = dd.querySelector('.tsb-custom-select-trigger');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        }
        function tsbSelectStickyVariant(btn) {
            const dd = document.getElementById('tsbStickyVariantDropdown');
            const label = document.getElementById('tsbStickySelectedLabel');
            if (!dd || !btn) return;
            dd.querySelectorAll('.tsb-custom-option').forEach(opt => {
                opt.classList.remove('is-selected');
                opt.setAttribute('aria-selected', 'false');
            });
            btn.classList.add('is-selected');
            btn.setAttribute('aria-selected', 'true');
            if (label) label.textContent = btn.getAttribute('data-label') || '';
            const selectedVal = btn.getAttribute('data-value') || '';
            const mainVariantInput = document.querySelector('input[name="variant_id"]');
            if (mainVariantInput) {
                mainVariantInput.value = selectedVal;
            }
            const stickyAddBtn = document.getElementById('tsbStickyAddBtn');
            if (stickyAddBtn) {
                stickyAddBtn.setAttribute('data-variant_id', selectedVal);
            }
            const mobileAddBtn = document.getElementById('mobileStickyAddBtn');
            const mobileBuyBtn = document.getElementById('mobileStickyBuyBtn');
            if (mobileAddBtn) mobileAddBtn.setAttribute('data-variant_id', selectedVal);
            if (mobileBuyBtn) mobileBuyBtn.setAttribute('data-variant_id', selectedVal);
            dd.classList.remove('is-open');
            const trigger = dd.querySelector('.tsb-custom-select-trigger');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        }
        document.addEventListener('click', function(e) {
            ['tsbStickyVariantDropdown', 'tsbMobileStickyVariantDropdown'].forEach(id => {
                const dd = document.getElementById(id);
                if (dd && !dd.contains(e.target)) {
                    dd.classList.remove('is-open');
                    const trigger = dd.querySelector('.tsb-custom-select-trigger');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                }
            });
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                ['tsbStickyVariantDropdown', 'tsbMobileStickyVariantDropdown'].forEach(id => {
                    const dd = document.getElementById(id);
                    if (dd) dd.classList.remove('is-open');
                });
            }
        });
        function tsbStickyQty(delta) {
            const mainQty = document.querySelector('.product-details input[name="quantity"]');
            const stickyQtyInput = document.getElementById('tsbStickyQtyInput');
            const mobileQtyInput = document.getElementById('mobileStickyQtyInput');
            const disp = document.getElementById('tsbStickyQtyVal');
            const mobileDisp = document.getElementById('tsbMobileStickyQtyVal');
            let current = parseInt((mainQty ? mainQty.value : (disp ? disp.textContent : (mobileDisp ? mobileDisp.textContent : '1'))) || '1', 10);
            if (isNaN(current)) current = 1;
            let val = Math.max(1, current + delta);
            if (disp) disp.textContent = val;
            if (mobileDisp) mobileDisp.textContent = val;
            if (stickyQtyInput) stickyQtyInput.value = val;
            if (mobileQtyInput) mobileQtyInput.value = val;
            if (mainQty) {
                mainQty.value = val;
                const qtyWrap = mainQty.closest('.quantity, .product-quantity-input, .quantity-input');
                const minusBtn = qtyWrap ? qtyWrap.querySelector('.minus') : null;
                if (minusBtn) minusBtn.disabled = val <= 1;
            }
        }
        function tsbSyncQtyFromMain() {
            const mainQty = document.querySelector('.product-details input[name="quantity"]');
            if (!mainQty) return;
            let val = parseInt(mainQty.value || '1', 10);
            if (isNaN(val) || val < 1) val = 1;
            const disp = document.getElementById('tsbStickyQtyVal');
            const mobileDisp = document.getElementById('tsbMobileStickyQtyVal');
            const stickyQtyInput = document.getElementById('tsbStickyQtyInput');
            const mobileStickyQtyInput = document.getElementById('mobileStickyQtyInput');
            if (disp) disp.textContent = val;
            if (mobileDisp) mobileDisp.textContent = val;
            if (stickyQtyInput) stickyQtyInput.value = val;
            if (mobileStickyQtyInput) mobileStickyQtyInput.value = val;
        }
        document.addEventListener('input', function(e) {
            if (e.target && e.target.matches('.product-details input[name="quantity"]')) {
                tsbSyncQtyFromMain();
            }
        });
        document.addEventListener('change', function(e) {
            if (e.target && e.target.matches('.product-details input[name="quantity"]')) {
                tsbSyncQtyFromMain();
            }
        });
        document.addEventListener('click', function(e) {
            if (e.target && e.target.closest('.product-details .qtyButton, .product-details .plus, .product-details .minus')) {
                setTimeout(tsbSyncQtyFromMain, 0);
            }
        });
        window.addEventListener('scroll', function() {
            const bar = document.getElementById('tsbDesktopStickyBar');
            if (!bar) return;
            if (window.scrollY > 480) {
                bar.classList.add('is-visible');
            } else {
                bar.classList.remove('is-visible');
            }
        }, { passive: true });
    </script>

    {{-- Modern Comprehensive Size Guide Modal --}}
    <div class="modal fade" id="sizeGuideModal" tabindex="-1" aria-labelledby="sizeGuideModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content sinderella-modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title type-h3 fw-semibold text-dark" id="sizeGuideModalLabel">
                        <i class="las la-ruler me-2 text-danger"></i>@lang('Size & Fit Guide')
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">@lang('Find your ideal fit below. If you fall between two sizes, we suggest choosing the larger size for a relaxed and comfortable fit.')</p>
                    
                    <ul class="nav nav-pills mb-3 size-guide-pills" id="sizeGuideTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="inches-tab" data-bs-toggle="pill" data-bs-target="#inches-pane" type="button" role="tab">@lang('Inches (in)')</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="cm-tab" data-bs-toggle="pill" data-bs-target="#cm-pane" type="button" role="tab">@lang('Centimeters (cm)')</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="sizeGuideTabsContent">
                        {{-- Inches Table --}}
                        <div class="tab-pane fade show active" id="inches-pane" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-bordered text-center align-middle sinderella-size-table">
                                    <thead>
                                        <tr>
                                            <th>@lang('Size')</th>
                                            <th>@lang('Bust (in)')</th>
                                            <th>@lang('Waist (in)')</th>
                                            <th>@lang('Hips (in)')</th>
                                            <th>@lang('Best For (Bra/Fit)')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td><strong>XS</strong></td><td>30" - 32"</td><td>24" - 26"</td><td>32" - 34"</td><td>30A / 30B / 32A</td></tr>
                                        <tr><td><strong>S</strong></td><td>32" - 34"</td><td>26" - 28"</td><td>34" - 36"</td><td>32B / 32C / 34A</td></tr>
                                        <tr><td><strong>M</strong></td><td>34" - 36"</td><td>28" - 30"</td><td>36" - 38"</td><td>34B / 34C / 36B</td></tr>
                                        <tr><td><strong>L</strong></td><td>36" - 38"</td><td>30" - 33"</td><td>38" - 41"</td><td>36C / 36D / 38B</td></tr>
                                        <tr><td><strong>XL</strong></td><td>38" - 41"</td><td>33" - 36"</td><td>41" - 44"</td><td>38C / 38D / 40C</td></tr>
                                        <tr><td><strong>XXL</strong></td><td>41" - 44"</td><td>36" - 40"</td><td>44" - 47"</td><td>40D / 42C / 42D</td></tr>
                                        <tr><td><strong>Free Size (Stretch)</strong></td><td>32" - 42"</td><td>26" - 38"</td><td>34" - 44"</td><td>Super-stretch fabric</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Centimeters Table --}}
                        <div class="tab-pane fade" id="cm-pane" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-bordered text-center align-middle sinderella-size-table">
                                    <thead>
                                        <tr>
                                            <th>@lang('Size')</th>
                                            <th>@lang('Bust (cm)')</th>
                                            <th>@lang('Waist (cm)')</th>
                                            <th>@lang('Hips (cm)')</th>
                                            <th>@lang('Height Suggestion')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td><strong>XS</strong></td><td>76 - 81 cm</td><td>61 - 66 cm</td><td>81 - 86 cm</td><td>150 - 160 cm</td></tr>
                                        <tr><td><strong>S</strong></td><td>81 - 86 cm</td><td>66 - 71 cm</td><td>86 - 91 cm</td><td>155 - 165 cm</td></tr>
                                        <tr><td><strong>M</strong></td><td>86 - 91 cm</td><td>71 - 76 cm</td><td>91 - 97 cm</td><td>160 - 170 cm</td></tr>
                                        <tr><td><strong>L</strong></td><td>91 - 97 cm</td><td>76 - 84 cm</td><td>97 - 104 cm</td><td>165 - 175 cm</td></tr>
                                        <tr><td><strong>XL</strong></td><td>97 - 104 cm</td><td>84 - 91 cm</td><td>104 - 112 cm</td><td>165 - 180 cm</td></tr>
                                        <tr><td><strong>XXL</strong></td><td>104 - 112 cm</td><td>91 - 102 cm</td><td>112 - 120 cm</td><td>165 - 180+ cm</td></tr>
                                        <tr><td><strong>Free Size (Stretch)</strong></td><td>81 - 107 cm</td><td>66 - 97 cm</td><td>86 - 112 cm</td><td>Adaptive stretch</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- How to Measure Guidelines --}}
                    <div class="how-to-measure-card mt-3 p-3 rounded-2 bg-light">
                        <div class="fw-semibold text-dark small mb-2"><i class="las la-info-circle me-1 text-danger"></i>@lang('How to Measure'):</div>
                        <div class="row g-2 text-muted small">
                            <div class="col-md-4">
                                <strong>@lang('1. Bust'):</strong> @lang('Measure under your arms, around the fullest part of your chest.')
                            </div>
                            <div class="col-md-4">
                                <strong>@lang('2. Waist'):</strong> @lang('Measure around your natural waistline, keeping the tape comfortably loose.')
                            </div>
                            <div class="col-md-4">
                                <strong>@lang('3. Hips'):</strong> @lang('Measure around the fullest part of your hips and rear.')
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-3 p-2 bg-light rounded text-muted small">
                        <i class="las la-shield-alt fs-5 text-success"></i>
                        <span>@lang('Still unsure about size? Contact our fit specialists anytime for confidential assistance.')</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style-lib')
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/xzoom/xzoom.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/xzoom/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/shopify-products.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/shopify-product-details.css') }}?v={{ time() }}">
@endpush

@push('script-lib')
    <script src="{{ asset($activeTemplateTrue . 'js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/owl-carousel.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/xzoom/xzoom.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/xzoom/magnific-popup.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/xzoom/setup.js') }}?v={{ time() }}"></script>
@endpush

@push('script')
    <script>
        "use strict";

        // 1. AJAX Reviews Loader Function
        function tsbLoadPdpReviews(url) {
            if (!url) return;
            $.ajax({
                url: url,
                method: 'GET',
                beforeSend: function() {
                    $('.review-area').html('<div class="text-center py-4"><span class="spinner-border spinner-border-sm text-secondary" role="status"></span></div>');
                },
                success: function(response) {
                    $('.review-area').html(response);
                    if (typeof lazyload === "function") {
                        lazyload();
                    }
                },
                error: function() {
                    $('.review-area').html('<p class="text-muted text-center py-4">@lang("No reviews yet for this product.")</p>');
                }
            });
        }

        @if (gs('product_review') && Route::has('product.reviews'))
            tsbLoadPdpReviews(`{{ route('product.reviews', $product->id) }}`);
        @endif

        // Load More Reviews pagination handler
        $(document).on('click', '#loadMoreBtn', function() {
            let url = $(this).data('url');
            let $btn = $(this);
            $btn.text('@lang("Loading...")').prop('disabled', true);
            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    $btn.remove();
                    $('.review-area').append(response);
                    if (typeof lazyload === "function") {
                        lazyload();
                    }
                }
            });
        });

        // 2. Magnific Popup for Review Gallery
        $('.review-rating-tab').on("click", function() {
            $('.review-gallery').each(function() {
                $(this).magnificPopup({
                    delegate: 'a',
                    type: 'image',
                    gallery: {
                        enabled: true
                    }
                });
            });
        });

        // 3. Pincode Check Simulation
        $(document).on('click', '#checkPincodeBtn', function() {
            let pin = $('#pincodeInput').val().trim();
            let $msg = $('#pincodeMessage');
            if (pin.length === 6 && /^\d+$/.test(pin)) {
                $msg.removeClass('d-none text-danger').addClass('text-success').html('<i class="las la-check-circle me-1"></i> @lang("Delivery available to") ' + pin + ' • @lang("Dispatches within 24 hours")');
            } else {
                $msg.removeClass('d-none text-success').addClass('text-danger').html('<i class="las la-exclamation-circle me-1"></i> @lang("Please enter a valid 6-digit pincode")');
            }
        });

        // 4. Mobile Sticky CTA Bar scroll detection
        function updateMobileStickyCta() {
            let $mainCta = $('.sinderella-btn-cart:visible').first();
            let $stickyCta = $('#mobileStickyCta');
            let $mobileDock = $('.sind-mobile-dock');
            if (!$stickyCta.length) return;
            let pastMainCta = $mainCta.length ? ($mainCta[0].getBoundingClientRect().bottom < 0) : false;
            if (window.scrollY > 420 || pastMainCta) {
                $stickyCta.addClass('show');
                $mobileDock.css({
                    transform: 'translateY(100%)',
                    opacity: '0',
                    pointerEvents: 'none'
                });
            } else {
                $stickyCta.removeClass('show');
                $mobileDock.css({
                    transform: '',
                    opacity: '',
                    pointerEvents: ''
                });
            }
        }
        $(window).on('scroll resize', updateMobileStickyCta);
        $(document).ready(updateMobileStickyCta);
    </script>
@endpush
