@props([
    'product' => $product,
    'wishlist' => null,
    'showRating' => true,
    'showTitle' => true,
    'showCartButton' => true,
])

@php
    $addedInCompareList = checkCompareList($product->id);
    $isLgbtq = (bool) ($product->is_lgbtq ?? false)
        || request()->is('lgbtq*')
        || (isset($lgbtqProductIds) && in_array($product->id, $lgbtqProductIds));
    $brandName = $product->brand ? $product->brand->name : 'The Secret Boutique';
    
    // Check discount percentage
    $discountPercent = 0;
    if ($product->regular_price && method_exists($product, 'salePrice')) {
        $salePrice = $product->salePrice();
        if ($salePrice && $product->regular_price > $salePrice) {
            $discountPercent = round((($product->regular_price - $salePrice) / $product->regular_price) * 100);
        }
    }

    $productImg = $product->mainImage();
    $fallbackImg = asset('assets/images/default.png');

    // Secondary gallery image for smooth hover flip (Shopify Impulse & Sinderella style)
    $secondaryImg = null;
    if ($product->galleryImages && $product->galleryImages->count()) {
        $firstGallery = $product->galleryImages->where('is_main', false)->first()
            ?? $product->galleryImages->skip(1)->first();
        if ($firstGallery && !empty($firstGallery->path)) {
            $secondaryImg = getImage($firstGallery->path);
        }
    }

    // Default variant attributes for direct 1-click Add to Cart
    $defaultVariantAttributes = [];
    if ($product->product_type == 2 && $product->productVariants && $product->productVariants->count()) {
        $firstVariant = $product->productVariants->first();
        if ($firstVariant && !empty($firstVariant->attribute_values)) {
            $defaultVariantAttributes = array_values((array)$firstVariant->attribute_values);
        }
    }
@endphp

<div class="product-card-wrapper shopify-card-wrapper {{ $isLgbtq ? 'lgbtq-border' : '' }}">
    <div class="product-card shopify-product-card ola-card">
        @if (Route::is('wishlist.page'))
            <button class="active removeWishlist wishlist-product-remove-btn" data-page="1" data-id="{{ $wishlist->id }}" data-pid="{{ $product->id }}" title="@lang('Remove')">
                <i class="las la-trash"></i>
            </button>
        @endif

        {{-- Product Thumbnail Container (Zest 3:4 Proportion + Quick Hover Action) --}}
        <div class="product-thumb shopify-card-thumb ola-card-thumb">
            {{-- Zest Theme Badges --}}
            <div class="shopify-badge-container zest-badge-container">
                @if ($product->is_featured ?? false)
                    <span class="zest-badge zest-badge-bestseller">@lang('Bestseller')</span>
                @elseif ($discountPercent > 0)
                    <div class="d-flex flex-column gap-1">
                        <span class="zest-badge zest-badge-new">@lang('New')</span>
                        <span class="zest-badge zest-badge-sale">@lang('Sale')</span>
                    </div>
                @elseif (isset($product->activeOffer) && $product->activeOffer)
                    <span class="zest-badge zest-badge-sale">@lang('Sale')</span>
                @else
                    <span class="zest-badge zest-badge-discreet">@lang('DISCREET')</span>
                @endif
            </div>

            {{-- Floating Actions (Wishlist & Compare) --}}
            <div class="shopify-floating-actions">
                @if (gs('product_wishlist') && !Route::is('wishlist.page'))
                    <button type="button" 
                            class="shopify-action-btn addToWishlist {{ checkWishList($product->id) ? 'active' : '' }}" 
                            data-id="{{ $product->id }}" 
                            title="@lang('Add to Wishlist')">
                        <i class="{{ checkWishList($product->id) ? 'las' : 'lar' }} la-heart"></i>
                    </button>
                @endif

                @if ($product->product_type_id && gs('product_compare'))
                    <button type="button" 
                            class="shopify-action-btn addToCompare {{ $addedInCompareList ? 'active' : '' }}" 
                            data-id="{{ $product->id }}" 
                            title="@lang('Compare')">
                        <i class="las la-exchange-alt"></i>
                    </button>
                @endif
            </div>

            {{-- Image Link with 100% full coverage, Fallback & Secondary Hover Flip --}}
            <a href="{{ $product->link() }}" class="card-img-link ola-thumb-link">
                <img src="{{ $productImg ?: $fallbackImg }}" 
                     class="lazyload front-img" 
                     data-src="{{ $productImg ?: $fallbackImg }}" 
                     alt="{{ __($product->name) }}"
                     onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
                     loading="lazy">
                @if ($secondaryImg)
                    <img src="{{ $secondaryImg }}" 
                         class="lazyload back-img" 
                         data-src="{{ $secondaryImg }}" 
                         alt="{{ __($product->name) }}"
                         loading="lazy">
                @endif
            </a>

            {{-- Zest Theme Hover Quick Button (CHOOSE OPTIONS / ADD TO CART) --}}
            <div class="zest-card-hover-action">
                @if ($product->product_type == 2)
                    <a href="{{ $product->link() }}" class="zest-choose-options-btn">
                        @lang('CHOOSE OPTIONS')
                    </a>
                @else
                    <button type="button" class="zest-choose-options-btn addToCart" data-id="{{ $product->id }}" data-product_type="{{ $product->product_type }}">
                        @lang('ADD TO CART')
                    </button>
                @endif
            </div>
        </div>

        {{-- Product Details / Info (Clean Sinderella Editorial Hierarchy) --}}
        <div class="product-content shopify-card-details ola-card-body">
            @if ($showTitle)
                <h6 class="shopify-card-title title ola-card-name">
                    <a data-src="{{ $productImg ?: $fallbackImg }}" href="{{ $product->link() }}" title="{{ __($product->name) }}">
                        {{ __($product->name) }}
                    </a>
                </h6>
            @endif

            @if ($showRating && gs('product_review'))
                <div class="shopify-card-rating ratings-area ola-card-rating">
                    <span class="stars ratings ola-stars">
                        @php echo displayRating($product->reviews_avg_rating) @endphp
                    </span>
                    <span class="count rating-count ola-rating-count">{{ $product->reviews_count ?? 0 }} {{ Str::plural('review', $product->reviews_count ?? 0) }}</span>
                </div>
            @endif

            <div class="shopify-card-price-row single_content__info ola-card-price d-flex align-items-center gap-2">
                <div class="shopify-price-current price ola-price-current">
                    @php echo $product->formattedPrice(); @endphp
                </div>
                @if ($product->regular_price && method_exists($product, 'salePrice') && $product->salePrice() && $product->regular_price > $product->salePrice())
                    <del class="zest-card-price-original">₹{{ getAmount($product->regular_price) }}</del>
                @endif
            </div>

            @php
                $colorValues = collect();
                if ($product->relationLoaded('attributeValues') || $product->attributeValues) {
                    $colorValues = $product->attributeValues->filter(function($val) {
                        return $val->attribute && in_array($val->attribute->type, [2, 3, 'color', 'image']);
                    })->unique('value');
                }
            @endphp
            @if ($colorValues->isNotEmpty())
                <div class="shopify-card-swatches" title="@lang('Available Colors')">
                    @foreach ($colorValues->take(5) as $colorVal)
                        @php
                            $isImage = ($colorVal->attribute && in_array($colorVal->attribute->type, [3, 'image']));
                            $bgStyle = '';
                            if ($isImage) {
                                $imgUrl = getImage(getFilePath('attribute') . '/' . $colorVal->value);
                                $bgStyle = "background-image: url('{$imgUrl}'); background-size: cover;";
                            } else {
                                $rawHex = trim($colorVal->value);
                                if (!str_starts_with($rawHex, '#') && preg_match('/^[0-9a-fA-F]{3,8}$/', $rawHex)) {
                                    $rawHex = '#' . $rawHex;
                                }
                                $bgStyle = "background-color: {$rawHex};";
                            }
                        @endphp
                        <a href="{{ $product->link() }}" 
                           class="shopify-swatch-dot" 
                           style="{{ $bgStyle }}" 
                           title="{{ __($colorVal->name ?? $colorVal->value) }}" 
                           aria-label="{{ __($colorVal->name ?? $colorVal->value) }}"></a>
                    @endforeach
                    @if ($colorValues->count() > 5)
                        <span class="shopify-swatch-more">+{{ $colorValues->count() - 5 }}</span>
                    @endif
                </div>
            @endif

            @if ($product->summary)
                <div class="single_content mt-2" style="display: none;">
                    <p class="text-muted small mb-0">{{ Str::limit(__($product->summary), 100) }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
