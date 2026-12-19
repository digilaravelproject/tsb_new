@php
    $firstImage = $images->first();
    $faithDiscount = 0;
    if ($product->salePrice() && $product->regular_price > $product->salePrice()) {
        $faithDiscount = round((($product->regular_price - $product->salePrice()) / $product->regular_price) * 100);
    }
@endphp
<div class="faith-pdp-gallery">

    {{-- Main Viewer (0.8 ratio, hover 2x zoom, arrows, lightbox trigger) --}}
    <div class="faith-pdp-main position-relative">
        <div class="faith-pdp-main-wrap position-relative overflow-hidden">
            @forelse ($images as $image)
                <img class="faith-pdp-main-img" style="display:{{ $loop->first ? 'block' : 'none' }}" src="{{ $image->full_url }}" alt="{{ $product->name }} {{ $loop->iteration }}" data-img-idx="{{ $loop->index }}">
            @empty
                <img class="faith-pdp-main-img" style="display:block" src="{{ asset('assets/images/default.png') }}" alt="{{ $product->name }}" data-img-idx="0">
            @endforelse

            @if ($faithDiscount > 0)
                <span class="faith-pdp-badge faith-pdp-badge-sale">-{{ $faithDiscount }}% OFF</span>
            @endif
            @if ($product->is_featured)
                <span class="faith-pdp-badge faith-pdp-badge-featured">Bestseller</span>
            @endif

            @if ($images->count() > 1)
                <button type="button" class="faith-pdp-arrow faith-pdp-prev" aria-label="Previous image"><i class="las la-angle-left"></i></button>
                <button type="button" class="faith-pdp-arrow faith-pdp-next" aria-label="Next image"><i class="las la-angle-right"></i></button>
            @endif
            <button type="button" class="faith-pdp-zoom-btn" aria-label="Zoom image"><i class="las la-search-plus"></i></button>
        </div>

        {{-- Custom lightbox overlay (scoped per gallery instance) --}}
        <div class="faith-pdp-lightbox" aria-hidden="true">
            <button type="button" class="faith-pdp-lightbox-close" aria-label="Close"><i class="las la-times"></i></button>
            <img class="faith-pdp-lightbox-img" src="" alt="{{ $product->name }}">
        </div>
    </div>

    {{-- Thumbnails: vertical rail on desktop, horizontal strip on mobile --}}
    <div class="faith-pdp-thumbs">
        @foreach ($images as $image)
            <a href="{{ $image->full_url }}" class="media-item-nav faith-pdp-thumb @if($loop->first) active @endif" data-media_id="{{ $image->id }}" data-img-idx="{{ $loop->index }}">
                <img src="{{ $image->full_url }}" alt="thumbnail">
            </a>
        @endforeach
    </div>

</div>
