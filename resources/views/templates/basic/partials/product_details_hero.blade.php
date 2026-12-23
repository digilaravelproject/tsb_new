{{-- Dedicated PDP Hero Partial (Decoupled from Quick View modal) --}}
<div class="row g-4 g-xl-5 product-details-container product-details align-items-start">
    {{-- LEFT COLUMN: Compact Luxury Media Gallery --}}
    <div class="col-12 col-lg-5 col-xl-5 sticky-image-gallery" id="variantImages">
        @include($activeTemplate . 'partials.product_images')
    </div>

    {{-- RIGHT COLUMN: Luxury Purchase & Information Form --}}
    <div class="col-12 col-lg-7 col-xl-7">
        <div class="product-details-content ps-xl-2">

            {{-- 1. Category & SKU Tag --}}
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                @if ($product->categories && $product->categories->count())
                    <a href="{{ $product->categories->first()->shopLink() }}" class="product-category-badge text-decoration-none">
                        {{ __($product->categories->first()->name) }}
                    </a>
                @else
                    <span class="product-category-badge">@lang('Boutique Collection')</span>
                @endif
                <span class="product-sku-tag text-muted small">@lang('SKU'): <span id="productSku" class="fw-medium text-dark">{{ $product->sku ?? 'TSB-' . $product->id }}</span></span>
            </div>

            {{-- 2. Product Title --}}
            <h1 class="product-title product-id mb-2" data-pdi="{{ $product->id }}">{{ __($product->name) }}</h1>

            {{-- 3. Dynamic Rating & Reviews Summary --}}
            @php
                $avgRating = round($product->reviews_avg_rating ?? 5, 1);
                $reviewsCount = $product->reviews_count ?? 0;
            @endphp
            <div class="product-rating-row d-flex align-items-center flex-wrap gap-2 mb-3">
                <div class="star-rating d-inline-flex align-items-center text-warning">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= floor($avgRating))
                            <i class="las la-star"></i>
                        @elseif($i - 0.5 <= $avgRating)
                            <i class="las la-star-half-alt"></i>
                        @else
                            <i class="lar la-star text-muted"></i>
                        @endif
                    @endfor
                </div>
                <a href="#reviewsSectionCol" class="rating-count-link text-decoration-none" onclick="const el = document.getElementById('reviewsSectionCol'); if (el) { event.preventDefault(); el.scrollIntoView({ behavior: 'smooth', block: 'start' }); }">
                    <span class="fw-semibold text-dark">{{ $avgRating }}</span>
                    <span class="text-muted">({{ $reviewsCount }} {{ $reviewsCount == 1 ? __('review') : __('reviews') }})</span>
                </a>
                <span class="badge-social-verified ms-auto">
                    <i class="las la-check-circle text-success me-1"></i>@lang('Verified Quality')
                </span>
            </div>

            {{-- 4. Price & Discount Status (with SAVE Pill Badge) --}}
            @php
                $savingsAmount = 0;
                $savingsPercent = 0;
                $regPrice = $product->regular_price;
                $salePr = $product->salePrice();
                if ($regPrice && $salePr && $regPrice > $salePr) {
                    $savingsAmount = $regPrice - $salePr;
                    $savingsPercent = round(($savingsAmount / $regPrice) * 100);
                }
            @endphp
            <div class="product-price-section d-flex align-items-center flex-wrap gap-2 mb-1">
                <div class="product-price" id="productPrice">
                    @php echo $product->formattedPrice(); @endphp
                </div>
                <del id="productRegularPrice" class="text-muted fw-normal @if(!$savingsAmount) d-none @endif" style="font-size: 16px; color: #71717a;">
                    @if($savingsAmount) {{ showAmount($regPrice) }} @endif
                </del>
                <span id="saveBadge" class="badge-savings-pill @if(!$savingsAmount) d-none @endif">
                    @lang('SAVE') {{ $savingsPercent }}%
                </span>
                <span id="stockBadge"></span>
            </div>
            <div class="tax-shipping-note mb-2">
                <i class="las la-check text-success me-1"></i>@lang('Tax included') • <span class="text-success fw-medium">@lang('Free Express Shipping')</span>
            </div>

            {{-- 5. Product Summary / Short Description (3-line clamp + Read more) --}}
            @php
                $shortSummary = trim((string) ($product->summary ?: ($product->short_description ?? '')));
            @endphp
            @if ($shortSummary !== '')
                <div class="product-summary mb-3">
                    <div class="js-pdp-summary-text" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                        {{ __($shortSummary) }}
                    </div>
                    <button type="button" class="js-pdp-summary-toggle" style="display:none;background:none;border:0;padding:4px 0 0;font-size:13px;font-weight:600;color:#590018;cursor:pointer;text-decoration:underline;text-underline-offset:3px;">
                        @lang('Read more')
                    </button>
                </div>
                <script>
                    (function () {
                        var wrap = document.currentScript.previousElementSibling;
                        if (!wrap) return;
                        var textEl = wrap.querySelector('.js-pdp-summary-text');
                        var btn = wrap.querySelector('.js-pdp-summary-toggle');
                        if (!textEl || !btn) return;
                        if (textEl.scrollHeight > textEl.clientHeight + 2) {
                            btn.style.display = 'inline-block';
                        }
                        var expanded = false;
                        btn.addEventListener('click', function () {
                            expanded = !expanded;
                            if (expanded) {
                                textEl.style.display = 'block';
                                textEl.style.webkitLineClamp = 'unset';
                                textEl.style.overflow = 'visible';
                                btn.textContent = @json(__('Read less'));
                            } else {
                                textEl.style.display = '-webkit-box';
                                textEl.style.webkitLineClamp = '3';
                                textEl.style.overflow = 'hidden';
                                btn.textContent = @json(__('Read more'));
                            }
                        });
                    })();
                </script>
            @endif

            <hr class="product-divider my-3">

            {{-- 6. Variant Attribute Selection (Color, Size) --}}
            @if ($product->product_type == Status::PRODUCT_TYPE_VARIABLE && $product->attributes->count())
                <div class="product-attribute position-relative mb-3">
                    @foreach ($product->attributes as $attribute)
                        @php
                            $attributeValues = $product->attributeValues->where('attribute_id', $attribute->id);
                            $isSize = str_contains(strtolower($attribute->name), 'size') || str_contains(strtolower($attribute->name), 'cup');
                            $firstVal = $attributeValues->first();
                            $initialLabel = $attribute->type == Status::ATTRIBUTE_TYPE_COLOR
                                ? ($firstVal->name ?? $firstVal->value ?? '')
                                : ($firstVal->value ?? $firstVal->name ?? '');
                        @endphp

                        <div class="attribute-value-wrapper attributeValueArea mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="attribute-label-text">
                                    <span class="text-muted fw-normal">{{ __(@$attribute->name) }}:</span>
                                    <strong class="selected-attr-label text-dark fw-bold ms-1">{{ $initialLabel }}</strong>
                                </span>
                                @if ($isSize)
                                    <button type="button" class="sinderella-size-guide-btn" data-bs-toggle="modal" data-bs-target="#sizeGuideModal">
                                        <i class="las la-ruler-horizontal me-1"></i>@lang('Size Guide')
                                    </button>
                                @endif
                            </div>
                            <div class="d-flex flex-wrap gap-2">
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
                                    <button type="button" class="attribute-value attributeBtn sinderella-variant-btn p-0 @if($loop->first) active @endif" data-attribute='@json($data)' data-media_id="{{ $attributeValue->pivot?->product_image_id }}" data-label="{{ $displayVal }}" title="{{ $displayVal }}">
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
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- 7. High-Converting Purchase Action Block --}}
            @php
                $isOutOfStock = false;
                if ($product->track_inventory == Status::YES) {
                    $totalStock = $product->totalInStock();
                    $isOutOfStock = ($totalStock <= 0);
                }
                $disableButtons = !$product->salePrice() || $isOutOfStock;
            @endphp
            <div class="product-purchase-box p-0 mb-3">
                <div class="d-flex align-items-stretch gap-2 mb-2">
                    @if(!$product->is_downloadable)
                        <div class="sinderella-qty-wrapper @if($isOutOfStock) disabled @endif">
                            <x-frontend.quantity-input :isDigital="$product->is_downloadable" data-update="no" />
                        </div>
                    @endif
                    <button class="btn sinderella-btn-cart addToCart flex-grow-1" data-id="{{ $product->id }}" data-product_type="{{ $product->product_type }}" @disabled($disableButtons) type="button">
                        <i class="las la-shopping-bag me-2"></i> 
                        @if($isOutOfStock)
                            @lang('Out of Stock')
                        @else
                            @lang('Add to Cart')
                        @endif
                    </button>
                    @if (gs('product_wishlist'))
                        <button type="button" class="btn sinderella-btn-wishlist addToWishlist @if (checkWishList($product->id)) active @endif" data-id="{{ $product->id }}" title="@lang('Save to Wishlist')">
                            <i class="{{ checkWishList($product->id) ? 'las' : 'lar' }} la-heart"></i>
                        </button>
                    @endif
                </div>

                <button type="button" class="btn sinderella-btn-buynow w-100 buyNowBtn" data-id="{{ $product->id }}" data-product_type="{{ $product->product_type }}" @disabled($disableButtons)>
                    @if($isOutOfStock)
                        @lang('Out of Stock')
                    @else
                        @lang('Buy It Now')
                    @endif
                </button>
            </div>

            {{-- 8. Horizontal Micro-Trust Strip --}}
            <div class="luxury-trust-row my-4">
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div class="trust-badge-item">
                            <i class="las la-box-open trust-icon"></i>
                            <span class="trust-label">@lang('100% Discreet Box')</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="trust-badge-item">
                            <i class="las la-shipping-fast trust-icon"></i>
                            <span class="trust-label">@lang('Free Express Delivery')</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="trust-badge-item">
                            <i class="las la-undo-alt trust-icon"></i>
                            <span class="trust-label">@lang('7-Day Easy Returns')</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 9. Pincode & Delivery Availability Checker --}}
            <div class="luxury-delivery-card mb-4">
                <div class="delivery-card-header">
                    <span class="delivery-title">
                        <i class="las la-map-marker-alt text-plum me-1"></i>
                        @lang('Check Delivery & COD Availability')
                    </span>
                    <span class="dispatch-badge">
                        <i class="las la-bolt me-1"></i>@lang('Dispatches in 24h')
                    </span>
                </div>
                <div class="delivery-input-wrap">
                    <input type="text" id="pincodeInput" placeholder="@lang('Enter 6-digit Pincode')" maxlength="6" class="delivery-input">
                    <button type="button" id="checkPincodeBtn" class="delivery-btn">@lang('Check')</button>
                </div>
                <div id="pincodeMessage" class="delivery-status-msg d-none mt-2 small"></div>
            </div>

            {{-- 10. Social Sharing --}}
            <div class="product-share-bar d-flex align-items-center justify-content-between">
                <span class="text-muted fs-13 d-inline-flex align-items-center">
                    <i class="las la-share-alt me-2 fs-15"></i>@lang('Share this product'):
                </span>
                <div class="share-social-pills d-flex align-items-center gap-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="share-pill-btn" title="@lang('Share on Facebook')">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="http://pinterest.com/pin/create/button/?url={{ urlencode(url()->current()) }}&description={{ __($product->name) }}&media={{ $product->mainImage() }}" target="_blank" class="share-pill-btn" title="@lang('Share on Pinterest')">
                        <i class="fab fa-pinterest-p"></i>
                    </a>
                    <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ urlencode(url()->current()) }}&amp;title={{ $product->name }}&amp;summary={{ $product->summary }}" target="_blank" class="share-pill-btn" title="@lang('Share on LinkedIn')">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ __($product->name) }}%0A{{ url()->current() }}" target="_blank" class="share-pill-btn" title="@lang('Share on Twitter')">
                        <i class="fab fa-x-twitter"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

@push('script')
    <script src="{{ asset($activeTemplateTrue . 'js/product_details.js') }}?{{ time() }}"></script>

    @php
        $faithHeroVariants = $product->productVariants
            ->where('is_published', true)
            ->map(fn ($fv) => [
                'id' => $fv->id,
                'attribute_values' => array_values((array) $fv->attribute_value_ids),
                'manage_stock' => (bool) $fv->manage_stock,
                'in_stock' => (int) $fv->in_stock,
                'image' => $fv->image,
            ])
            ->values();
    @endphp

    <script>
        "use strict";

        $('.product-details-container').productDetails({
            productId: @json($product->id),
            totalAttributes: @json($product->attributes->count()),
            stockQuantity: @json($product->totalInStock()),
            trackInventory: @json($product->track_inventory == Status::YES),
            showStockQuantity: @json((bool) ($product->show_stock ?? false) && $product->track_inventory && $product->product_type == Status::PRODUCT_TYPE_SIMPLE),
            variantImageLoadUrl: "{{ route('product.variant.image', [':productId', ':attributeId']) }}",
            checkStockUrl: "{{ route('product.variant.stock', $product->slug) }}",
            addToCartUrl: "{{ route('cart.add', ['productId' => ':productId']) }}",
            csrfToken: "{{ csrf_token() }}",
            allVariants: @json($faithHeroVariants)
        });

        // High-Converting Buy Now Handler
        $(document).off('click.tsbBuyNow', '.buyNowBtn').on('click.tsbBuyNow', '.buyNowBtn', function(e) {
            e.preventDefault();
            let $btn = $(this);
            let productType = $btn.data('product_type');
            let productId = $btn.data('id');
            let $productScope = $btn.parents('.product-details').length ? $btn.parents('.product-details') : $('.product-details').first();
            let attributeValues = $productScope.find('.attributeBtn.active').map((i, element) => $(element).data('attribute').id).toArray();

            if (productType == 2 && attributeValues.length < 1) {
                notify('error', '@lang("Please select product options first")');
                return false;
            }

            let quantity = $productScope.find('[name=quantity]').val() || 1;
            let origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="las la-spinner la-spin me-1"></i> @lang("Processing...")');

            let addToCartUrl = "{{ route('cart.add', ':id') }}".replace(':id', productId);
            $.post(addToCartUrl, {
                _token: "{{ csrf_token() }}",
                attribute_values: attributeValues,
                quantity: quantity
            }).done(function(response) {
                if (response.status === 'success' || response.status === true) {
                    window.location.href = "{{ route('checkout.index') }}";
                } else {
                    notify('error', response.message);
                    $btn.prop('disabled', false).html(origHtml);
                }
            }).fail(function(xhr) {
                const msg = (xhr && xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : '@lang("Failed to process order. Please try again.")';
                notify('error', msg);
                $btn.prop('disabled', false).html(origHtml);
            });
        });

        // Swap main image cleanly when clicking PDP gallery thumbnails (prevents raw image navigation)
        $(document).off('click.faithPdpThumb', '.faith-pdp-hero .media-item-nav').on('click.faithPdpThumb', '.faith-pdp-hero .media-item-nav', function(e) {
            e.preventDefault();
            const $thumb = $(this);
            const src = $thumb.attr('href') || $thumb.find('img').attr('src');
            if (!src) return;
            const $gallery = $thumb.closest('.product-gallery, #variantImages');
            $gallery.find('.media-item-nav').removeClass('active');
            $thumb.addClass('active');
            const $main = $gallery.find('.main-zoom-image, #xzoom-magnific').first();
            if ($main.length) {
                $main.attr('src', src).attr('xoriginal', src);
            }
        });

        // Faith-style prev/next arrows on PDP gallery (cycle through thumbnails)
        $(document).on('click', '.faith-pdp-gal-arrow', function() {
            const $btn = $(this);
            const $gallery = $btn.closest('#variantImages, .product-gallery, .product-details');
            const $thumbs = $gallery.find('.media-item-nav');
            if (!$thumbs.length) return;
            const current = $thumbs.filter('.active');
            let idx = current.length ? current.index() : -1;
            if ($btn.hasClass('faith-pdp-gal-arrow--next')) {
                idx = (idx + 1) % $thumbs.length;
            } else {
                idx = (idx - 1 + $thumbs.length) % $thumbs.length;
            }
            const $target = $thumbs.eq(idx);
            if (!$target.length) return;
            // Reuse thumbnail click behavior (swaps main image + active state)
            $target.trigger('click');
        });

        (function($) {
            const recentlyViewedLimit = {{ (int) (gs('recently_viewed_items') ?? 0) }};

            @if (gs('recently_viewed_items') > 0)
                const product = {
                    pdi: $('.product-id').data('pdi'),
                    pna: $('.product-title').text().trim(),
                    plink: window.location.href,
                    pima: $('.product-gallery img').attr('src'),
                    date: Date.now()
                };

                let viewedProducts = JSON.parse(localStorage.getItem("recentlyViewed")) || [];
                viewedProducts = viewedProducts.filter(item => item.pdi !== product.pdi);
                viewedProducts.unshift(product);

                if (viewedProducts.length > recentlyViewedLimit) {
                    viewedProducts.pop();
                }

                localStorage.setItem("recentlyViewed", JSON.stringify(viewedProducts));
            @endif
        })(jQuery);
    </script>
@endpush
