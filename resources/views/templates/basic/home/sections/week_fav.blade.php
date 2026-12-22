<!-- ==========================================================================
     14. FAITH DEMO: "THIS WEEK'S FAVOURITES" CAROUSEL SLIDER
     ========================================================================== -->
@php
    $wfData = $homeWeekFav ?? [];
    $wfHeading = trim((string) ($wfData['heading'] ?? "This Week's"));
    $wfHeadingAccent = trim((string) ($wfData['heading_accent'] ?? 'Favourites'));
    $wfAriaLabel = trim($wfHeading.' '.$wfHeadingAccent) ?: "This Week's Favourites";

    $weekFavProducts = isset($wfData['products'])
        ? collect($wfData['products']->all())
        : (($bestSellingProducts ?? null) && $bestSellingProducts->isNotEmpty()
            ? $bestSellingProducts
            : (($featuredProducts ?? null) && $featuredProducts->isNotEmpty()
                ? $featuredProducts
                : ($latestProducts ?? collect())));
@endphp
@if($weekFavProducts->isNotEmpty())
<section class="ola-section faith-fav-section" aria-label="{{ $wfAriaLabel }}">
    <div class="ola-container">
        <div class="faith-product-slider-wrap">
            <div class="faith-fav-header">
                <h2 class="faith-fav-title">
                    {{ $wfHeading }}
                    @if($wfHeadingAccent !== '')
                        <span>{{ $wfHeadingAccent }}</span>
                    @endif
                </h2>
                <div class="faith-fav-arrows">
                    <button type="button" class="faith-pslider-nav faith-pslider-prev faith-fav-arrow" aria-label="Previous">&#8598;</button>
                    <button type="button" class="faith-pslider-nav faith-pslider-next faith-fav-arrow" aria-label="Next">&#8599;</button>
                </div>
            </div>

            <div class="swiper faithProductSwiper">
                <div class="swiper-wrapper">
                    @foreach ($weekFavProducts as $product)
                        <div class="swiper-slide">
                            @include('Template::partials.faith_product_card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

