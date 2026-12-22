<!-- ==========================================================================
     16. FAITH DEMO: INSTAGRAM GALLERY (BETWEEN REVIEWS & FOOTER)
     ========================================================================== -->
@php
    $igConfig = $homeInstagramConfig ?? \App\Support\HomePageSettings::instagramConfig();
    $igEyebrow = trim((string) ($igConfig['eyebrow'] ?? "Tag us and we'll feature you here."));
    $igTitle = trim((string) ($igConfig['title'] ?? 'Instagram Gallery'));
    $igMode = $igConfig['mode'] ?? 'auto';
    $igManualItems = collect($igConfig['items'] ?? []);

    $igTiles = collect();
    if ($igMode === 'manual' && $igManualItems->isNotEmpty()) {
        $igTiles = $igManualItems->map(fn (array $row) => [
            'image' => $row['image_url'],
            'title' => $row['title'] ?? '',
            'price' => $row['price'] ?? '',
            'compare' => '',
            'link' => $row['link'] ?? route('product.all'),
        ]);
    } else {
        $igPool = collect(($newArrivals ?? collect())->all())
            ->concat(($bestSellers ?? collect())->all())
            ->concat(($featuredProducts ?? collect())->all())
            ->filter(fn ($p) => ! empty($p->main_image))
            ->unique('id')
            ->take(6)
            ->values();

        $igTiles = $igPool->map(function ($igProduct) {
            $igPrices = $igProduct->formattedPrice();
            $igRegular = $igPrices['regular_price'] ?? null;
            $igSale = $igPrices['offer_price'] ?? null;
            $igHasSale = $igSale && $igRegular && $igSale !== $igRegular;

            return [
                'image' => $igProduct->mainImage(true),
                'title' => \Illuminate\Support\Str::limit(__($igProduct->name), 36),
                'price' => $igHasSale ? 'From '.$igSale : ($igRegular ?? ''),
                'compare' => $igHasSale ? $igRegular : '',
                'link' => $igProduct->link(),
            ];
        });
    }
@endphp
@if($igTiles->isNotEmpty())
<section class="faith-gl-section" aria-label="{{ $igTitle ?: 'Instagram Gallery' }}">
    <div class="faith-gl-heading">
        @if($igEyebrow !== '')
            <p class="faith-gl-eyebrow">{{ $igEyebrow }}</p>
        @endif
        <h2 class="faith-gl-title">{{ $igTitle }}</h2>
    </div>

    <div class="faith-gl-body">
        <div class="swiper faithInstagramSwiper">
            <div class="swiper-wrapper">
                @foreach($igTiles as $tile)
                    <div class="swiper-slide">
                        <div class="faith-gl-tile">
                            <a href="{{ $tile['link'] }}" class="faith-gl-tile-link" aria-label="{{ $tile['title'] ?: 'Gallery item' }}"></a>
                            <div class="faith-gl-media">
                                <img src="{{ $tile['image'] }}" alt="{{ $tile['title'] ?: 'Gallery item' }}" loading="lazy">
                            </div>
                            <div class="faith-gl-card">
                                <div class="faith-gl-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                    </svg>
                                </div>
                                @if($tile['price'] !== '')
                                    <div class="faith-gl-price">
                                        <span class="faith-gl-price-sale">{{ $tile['price'] }}</span>
                                        @if($tile['compare'] !== '')
                                            <span class="faith-gl-price-compare">{{ $tile['compare'] }}</span>
                                        @endif
                                    </div>
                                @endif
                                @if($tile['title'] !== '')
                                    <h3 class="faith-gl-card-title">{{ $tile['title'] }}</h3>
                                @endif
                                <a href="{{ $tile['link'] }}" class="faith-gl-details-link">
                                    <span>View details</span>
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const igEl = document.querySelector('.faithInstagramSwiper');
            if (igEl && typeof Swiper !== 'undefined') {
                const igCount = igEl.querySelectorAll('.swiper-slide').length;
                new Swiper(igEl, {
                    slidesPerView: 1.5,
                    spaceBetween: 2,
                    loop: igCount >= 6,
                    rewind: igCount < 6,
                    speed: 650,
                    autoplay: igCount > 1 ? {
                        delay: 5000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true
                    } : false,
                    breakpoints: {
                        750: { slidesPerView: 3, spaceBetween: 2 },
                        990: { slidesPerView: 5, spaceBetween: 2 }
                    }
                });
            }
        });
    </script>
</section>
@endif
