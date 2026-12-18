@php
    $saleP = $product->salePrice();
    $regP  = $product->regular_price;
    $isOnSale = $saleP && $regP && $saleP < $regP;
    $isBestseller = !empty($isBestsellerTab) || ($product->is_featured ?? false);
    $brandName = $product->brand->name ?? gs('site_name');
    $avgRating = round($product->reviews()->avg('rating') ?? 0, 1);
    $revCount  = $product->reviews()->count();

    $colorValues = collect();
    if ($product->relationLoaded('attributeValues') || $product->attributeValues) {
        $colorValues = $product->attributeValues->filter(function($val) {
            return $val->attribute && in_array($val->attribute->type, [2, 3, 'color', 'image']);
        })->unique('value');
    }

    $sizeValues = collect();
    if ($product->relationLoaded('attributeValues') || $product->attributeValues) {
        $sizeValues = $product->attributeValues->filter(function($val) {
            return $val->attribute && str_contains(strtolower($val->attribute->name ?? ''), 'size');
        })->unique('name');
    }
@endphp

<div class="faith-pcard">
    <div class="faith-pcard-media">
        <!-- Top-Left Badges (Bestseller / Sale) -->
        <div class="faith-pcard-badges">
            @if($isBestseller)
                <span class="faith-badge-bestseller">@lang('Bestseller')</span>
            @endif
            @if($isOnSale)
                <span class="faith-badge-sale">&#9672; @lang('Sale')</span>
            @endif
        </div>

        <!-- Top-Right Quick View Eye Button (Hover) -->
        <button type="button"
                class="faith-pcard-eye quickViewBtn"
                data-product="{{ $product->slug }}"
                title="@lang('Quick View')"
                aria-label="Quick View {{ $product->name }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        </button>

        <!-- Product Image -->
        <a href="{{ $product->link() }}" class="faith-pcard-img-link">
            <img src="{{ $product->mainImage() }}" alt="{{ $product->name }}" class="faith-pcard-img" loading="lazy">
        </a>

        <!-- Bottom Floating Size Selector Bar (Hover) -->
        <div class="faith-pcard-sizebar">
            <div class="faith-sizebar-top">
                @php
                    $firstSize = $sizeValues->isNotEmpty() ? $sizeValues->first()->name : 'M';
                @endphp
                <span class="faith-sizebar-label">Size: <strong class="faith-selected-size">{{ $firstSize }}</strong></span>
                <span class="faith-sizebar-brand">Brand: <strong>{{ Str::limit($brandName, 14) }}</strong></span>
            </div>
            <div class="faith-sizebar-pills">
                @if($sizeValues->isNotEmpty())
                    @foreach($sizeValues->take(5) as $sIdx => $sz)
                        <button type="button"
                                class="faith-size-pill {{ $sIdx === 0 ? 'is-active' : '' }}"
                                onclick="this.closest('.faith-pcard-sizebar').querySelectorAll('.faith-size-pill').forEach(b=>b.classList.remove('is-active')); this.classList.add('is-active'); this.closest('.faith-pcard-sizebar').querySelector('.faith-selected-size').textContent='{{ addslashes($sz->name) }}';">
                            {{ $sz->name }}
                        </button>
                    @endforeach
                @else
                    @foreach(['M', 'L', 'XL', 'XXL'] as $sIdx => $szLabel)
                        <button type="button"
                                class="faith-size-pill {{ $sIdx === 0 ? 'is-active' : '' }}"
                                onclick="this.closest('.faith-pcard-sizebar').querySelectorAll('.faith-size-pill').forEach(b=>b.classList.remove('is-active')); this.classList.add('is-active'); this.closest('.faith-pcard-sizebar').querySelector('.faith-selected-size').textContent='{{ $szLabel }}';">
                            {{ $szLabel }}
                        </button>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <!-- Swatches + Interactive Plus Button Row -->
    <div class="faith-rec-meta-row mt-3">
        <div class="faith-rec-swatches">
            @if($colorValues->isNotEmpty())
                @foreach($colorValues->take(5) as $cIdx => $colorVal)
                    @php
                        $isImage = ($colorVal->attribute && in_array($colorVal->attribute->type, [3, 'image']));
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
                    <span class="faith-swatch {{ $cIdx === 0 ? 'is-active' : '' }}"
                          style="{{ $bgStyle }}"
                          title="{{ $colorVal->name ?? $colorVal->value }}"
                          onclick="this.parentElement.querySelectorAll('.faith-swatch').forEach(s=>s.classList.remove('is-active')); this.classList.add('is-active');"></span>
                @endforeach
            @else
                <span class="faith-swatch is-active" style="background:#0B0D14;"></span>
                <span class="faith-swatch" style="background:#f5f5f4;"></span>
                <span class="faith-swatch" style="background:#6b7280;"></span>
            @endif
        </div>

        @if($product->product_type == 1)
            <button type="button"
                    class="faith-rec-plus-btn addToCart"
                    data-id="{{ $product->id }}"
                    data-product_type="{{ $product->product_type }}"
                    title="@lang('Add to Bag')"
                    aria-label="Add {{ $product->name }} to Bag">+</button>
        @else
            <button type="button"
                    class="faith-rec-plus-btn quickViewBtn"
                    data-product="{{ $product->slug }}"
                    title="@lang('Select Options')"
                    aria-label="Select Options for {{ $product->name }}">+</button>
        @endif
    </div>

    <!-- Title -->
    <a href="{{ $product->link() }}" class="faith-pcard-title">{{ Str::limit($product->name, 48) }}</a>

    <!-- Rating -->
    <div class="faith-rec-rating">
        <span class="faith-rec-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
        <span class="faith-rec-score">{{ number_format($avgRating > 0 ? $avgRating : 5, 1) }} <span class="faith-rec-count">({{ $revCount > 0 ? $revCount : 0 }})</span></span>
    </div>

    <!-- Price -->
    <div class="faith-rec-price-row">
        <span class="faith-rec-price">{{ showAmount($saleP) }}</span>
        @if($isOnSale)
            <span class="faith-rec-old-price">{{ showAmount($regP) }}</span>
        @endif
    </div>
</div>
