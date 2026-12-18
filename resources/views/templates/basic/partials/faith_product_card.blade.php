@php
    $saleP = $product->salePrice();
    $regP  = $product->regular_price;
    $isOnSale = $saleP < $regP;
    $isBestseller = !empty($isBestsellerTab) || ($product->is_featured ?? false);
    $brandName = $product->brand->name ?? gs('site_name');
    $avgRating = round($product->reviews()->avg('rating') ?? 5, 1);
    $revCount  = $product->reviews()->count();
@endphp

<div class="faith-pcard">
    <div class="faith-pcard-media">
        <!-- Top-Left Badges (Bestseller / Sale) -->
        <div class="faith-pcard-badges">
            @if($isBestseller)
                <span class="faith-badge-bestseller">Bestseller</span>
            @endif
            @if($isOnSale)
                <span class="faith-badge-sale">&#9672; Sale</span>
            @endif
        </div>

        <!-- Top-Right Quick View Eye Button (Hover) -->
        <a href="{{ $product->link() }}" class="faith-pcard-eye" title="Quick View" aria-label="Quick View {{ $product->name }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        </a>

        <!-- Product Image -->
        <a href="{{ $product->link() }}" class="faith-pcard-img-link">
            <img src="{{ $product->mainImage() }}" alt="{{ $product->name }}" class="faith-pcard-img" loading="lazy">
        </a>

        <!-- Bottom Floating Size Selector Bar (Hover) -->
        <div class="faith-pcard-sizebar">
            <div class="faith-sizebar-top">
                <span class="faith-sizebar-label">Size: <strong class="faith-selected-size">M</strong></span>
                <span class="faith-sizebar-brand">Brand: <strong>{{ Str::limit($brandName, 14) }}</strong></span>
            </div>
            <div class="faith-sizebar-pills">
                <button type="button" class="faith-size-pill is-active" onclick="this.closest('.faith-pcard-sizebar').querySelectorAll('.faith-size-pill').forEach(b=>b.classList.remove('is-active')); this.classList.add('is-active'); this.closest('.faith-pcard-sizebar').querySelector('.faith-selected-size').textContent='M';">M</button>
                <button type="button" class="faith-size-pill" onclick="this.closest('.faith-pcard-sizebar').querySelectorAll('.faith-size-pill').forEach(b=>b.classList.remove('is-active')); this.classList.add('is-active'); this.closest('.faith-pcard-sizebar').querySelector('.faith-selected-size').textContent='L';">L</button>
                <button type="button" class="faith-size-pill" onclick="this.closest('.faith-pcard-sizebar').querySelectorAll('.faith-size-pill').forEach(b=>b.classList.remove('is-active')); this.classList.add('is-active'); this.closest('.faith-pcard-sizebar').querySelector('.faith-selected-size').textContent='XL';">XL</button>
                <button type="button" class="faith-size-pill" onclick="this.closest('.faith-pcard-sizebar').querySelectorAll('.faith-size-pill').forEach(b=>b.classList.remove('is-active')); this.classList.add('is-active'); this.closest('.faith-pcard-sizebar').querySelector('.faith-selected-size').textContent='XXL';">XXL</button>
            </div>
        </div>
    </div>

    <!-- Swatches + Plus Button Row -->
    <div class="faith-rec-meta-row mt-3">
        <div class="faith-rec-swatches">
            <span class="faith-swatch is-active" style="background:#0B0D14;"></span>
            <span class="faith-swatch" style="background:#f5f5f4;"></span>
            <span class="faith-swatch" style="background:#6b7280;"></span>
        </div>
        <a href="{{ $product->link() }}" class="faith-rec-plus-btn" title="Select Options" aria-label="View {{ $product->name }}">+</a>
    </div>

    <!-- Title -->
    <a href="{{ $product->link() }}" class="faith-pcard-title">{{ Str::limit($product->name, 48) }}</a>

    <!-- Rating -->
    <div class="faith-rec-rating">
        <span class="faith-rec-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
        <span class="faith-rec-score">{{ number_format($avgRating > 0 ? $avgRating : 5, 1) }} <span class="faith-rec-count">({{ $revCount > 0 ? $revCount : 3 }})</span></span>
    </div>

    <!-- Price -->
    <div class="faith-rec-price-row">
        <span class="faith-rec-price">{{ showAmount($saleP) }}</span>
        @if($isOnSale)
            <span class="faith-rec-old-price">{{ showAmount($regP) }}</span>
        @endif
    </div>
</div>
