<div class="xzoom-container product-gallery vertical-gallery-layout">
    
    <!-- 1. Main Large Image with Zoom & Badges + Faith-style Prev/Next Arrows -->
    <div class="main-zoom-image-wrapper position-relative">
        <img class="@if ($product->is_downloadable) downloadable_image @else xzoom5 @endif main-zoom-image" id="xzoom-magnific" src="{{ $images->first()?->full_url ?? asset('assets/images/default.png') }}" xoriginal="{{ $images->first()?->full_url }}" alt="{{ $product->name }}" />
        
        @if ($images->count() > 1)
            <button type="button" class="faith-pdp-gal-arrow faith-pdp-gal-arrow--prev" aria-label="Previous image">
                <i class="las la-chevron-left"></i>
            </button>
            <button type="button" class="faith-pdp-gal-arrow faith-pdp-gal-arrow--next" aria-label="Next image">
                <i class="las la-chevron-right"></i>
            </button>
        @endif
        
        <div class="gallery-badge-wrapper position-absolute top-0 start-0 m-3 d-flex flex-column gap-1">
            @if ($product->salePrice() && $product->price > $product->salePrice())
                @php
                    $discountPercent = round((($product->price - $product->salePrice()) / $product->price) * 100);
                @endphp
                <span class="badge bg-danger text-white rounded-pill px-2 py-1 shadow-sm fs-12 fw-semibold">
                    -{{ $discountPercent }}% OFF
                </span>
            @endif
        </div>
    </div>
    
    <div class="d-none">
        @foreach ($images as $image)
            <img class="zoom-image" src="{{ $image->full_url }}" data-zoom-image="{{ $image->full_url }}" alt="{{ $product->name }}">
        @endforeach
    </div>

    <!-- 2. Thumbnails (Vertical on desktop, horizontal scroll on mobile) -->
    <div class="xzoom-thumbs vertical-thumbnails">
        <div class="d-flex flex-row flex-lg-column gap-2 thumbnail-slider-track">
            @foreach ($images as $image)
                <a href="{{ $image->full_url }}" class="media-item-nav @if($loop->first) active @endif" data-media_id="{{ $image->id }}">
                    <img class="@if ($product->is_downloadable) downloadable_gallery @else xzoom-gallery5 @endif" src="{{ $image->full_url }}" xpreview="{{ $image->full_url }}" alt="thumbnail">
                </a>
            @endforeach
        </div>
    </div>

</div>