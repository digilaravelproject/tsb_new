<!-- ==========================================================================
     FAITH DEMO: FRESH ARRIVALS (2 VERTICAL OPPOSITE-SCROLLING PRODUCT COLUMNS)
     ========================================================================== -->
@php
    $faData = $homeFreshArrivals ?? [];
    $faHeadingSolid = trim((string) ($faData['heading_solid'] ?? 'Fresh'));
    $faHeadingStroke = trim((string) ($faData['heading_stroke'] ?? 'Arrivals'));
    $faSubtitle = trim((string) ($faData['subtitle'] ?? 'Two columns, always moving. Add anything to your bag without leaving the page.'));
    $faCtaText = trim((string) ($faData['cta_text'] ?? 'View all products'));
    $faCtaUrl = trim((string) ($faData['cta_url'] ?? route('product.all')));
    if ($faCtaUrl === '') {
        $faCtaUrl = route('product.all');
    }
    $faBgImageUrl = trim((string) ($faData['bg_image_url'] ?? asset('assets/templates/basic/images/fresh-arrivals-bg.jpg')));
    $faAriaLabel = trim($faHeadingSolid.' '.$faHeadingStroke) ?: 'Fresh Arrivals';

    $spAll = isset($faData['products']) ? collect($faData['products']->all()) : collect($newArrivals->all());
    if (! isset($faData['products']) && $spAll->count() < 8 && isset($bestSellers)) {
        $spAll = $spAll->concat($bestSellers->all())->unique('id')->values();
    }
    $spHalf = (int) ceil($spAll->count() / 2);
    $spCol1 = collect($spAll->slice(0, $spHalf)->all());
    $spCol2 = collect($spAll->slice($spHalf)->all());
    if ($spCol2->isEmpty()) {
        $spCol2 = collect($spCol1->reverse()->all());
    }
    if ($spCol1->isNotEmpty()) {
        $b1 = $spCol1->all();
        while ($spCol1->count() < 4) { $spCol1 = $spCol1->concat($b1); }
    }
    if ($spCol2->isNotEmpty()) {
        $b2 = $spCol2->all();
        while ($spCol2->count() < 4) { $spCol2 = $spCol2->concat($b2); }
    }
@endphp

@if($spAll->isNotEmpty())
<section class="faith-sp-section" aria-label="{{ $faAriaLabel }}">
    <div class="faith-sp-bg" aria-hidden="true">
        <img src="{{ $faBgImageUrl }}" alt="" loading="lazy">
    </div>

    <div class="faith-sp-inner">
        <!-- Left Sticky/Centered Content -->
        <div class="faith-sp-content">
            <h2 class="faith-sp-heading">
                @if($faHeadingSolid !== '')
                    <span class="faith-sp-solid">{{ $faHeadingSolid }}</span>
                @endif
                @if($faHeadingStroke !== '')
                    <span class="faith-sp-stroke">{{ $faHeadingStroke }}</span>
                @endif
            </h2>
            @if($faSubtitle !== '')
                <p class="faith-sp-subtitle">
                    {{ $faSubtitle }}
                </p>
            @endif
            <div>
                <a href="{{ $faCtaUrl }}" class="faith-sp-cta">
                    <span>&#8599;</span>
                    <span>{{ $faCtaText }}</span>
                </a>
            </div>
        </div>

        <!-- Right: 2 Opposite-Direction Scrolling Product Columns -->
        <div class="faith-sp-products">
            <!-- Column 1: Scrolls Down (Desktop) / Right (Mobile) -->
            <div class="faith-sp-col faith-sp-col-down">
                <div class="faith-sp-track faith-sp-track-down">
                    @for($t = 0; $t < 2; $t++)
                        <div class="faith-sp-list" @if($t === 1) aria-hidden="true" @endif>
                            @foreach($spCol1 as $product)
                                <div class="faith-sp-card">
                                    @include('Template::partials.faith_product_card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Column 2: Scrolls Up (Desktop) / Left (Mobile) -->
            <div class="faith-sp-col faith-sp-col-up">
                <div class="faith-sp-track faith-sp-track-up">
                    @for($t = 0; $t < 2; $t++)
                        <div class="faith-sp-list" @if($t === 1) aria-hidden="true" @endif>
                            @foreach($spCol2 as $product)
                                <div class="faith-sp-card">
                                    @include('Template::partials.faith_product_card', ['product' => $product, 'isBestsellerTab' => true])
                                </div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</section>
@endif

