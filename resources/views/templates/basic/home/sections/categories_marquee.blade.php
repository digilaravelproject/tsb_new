<!-- ==========================================================================
     FAITH DEMO: LIME-GREEN 3-ROW SCROLLABLE CATEGORIES SECTION
     ========================================================================== -->
@php
    $scCategories = App\Models\Category::whereNull('parent_id')
        ->whereHas('products', fn($q) => $q->published())
        ->withCount(['products' => fn($q) => $q->published()])
        ->orderBy('id', 'asc')
        ->get();

    if ($scCategories->isEmpty()) {
        $scCategories = App\Models\Category::whereHas('products', fn($q) => $q->published())
            ->withCount(['products' => fn($q) => $q->published()])
            ->orderBy('id', 'asc')
            ->get();
    }

    $scFallbackMap = [
        'bras'            => asset('assets/images/category/68ee17588d90d1760434008.png'),
        'active-wear'     => asset('assets/images/category/68ee1774180c41760434036.png'),
        'panties'         => asset('assets/images/category/68ee175f6a67b1760434015.png'),
        'swim-wear'       => asset('assets/images/category/68ee176dd31141760434029.png'),
        'iintimate-wear1' => asset('assets/images/category/68ee177a9a5181760434042.png'),
        'night-wear1'     => asset('assets/images/category/68ee177a9a5181760434042.png'),
        'prothesis'       => asset('assets/images/category/68ee174165d671760433985.png'),
        'shape-wear'      => asset('assets/images/category/68ee1766955f11760434022.png'),
    ];

    $scTotal = $scCategories->count();
    $scRow1Cats = collect($scTotal >= 4 ? $scCategories->slice(0, (int) ceil($scTotal / 2))->all() : $scCategories->all());
    $scRow2Cats = collect($scTotal >= 4 ? $scCategories->slice((int) ceil($scTotal / 2))->all() : $scCategories->reverse()->all());

    if ($scRow1Cats->isNotEmpty()) {
        $base1 = $scRow1Cats->all();
        while ($scRow1Cats->count() < 6) {
            $scRow1Cats = $scRow1Cats->concat($base1);
        }
    }
    if ($scRow2Cats->isNotEmpty()) {
        $base2 = $scRow2Cats->all();
        while ($scRow2Cats->count() < 6) {
            $scRow2Cats = $scRow2Cats->concat($base2);
        }
    }
@endphp

@php
    $mqEnabled = $homeMarquee['enabled'] ?? filter_var(\App\Models\Setting::getValue('home_marquee_enabled', '1'), FILTER_VALIDATE_BOOLEAN);
    $mqSolid = trim((string) ($homeMarquee['solid'] ?? \App\Models\Setting::getValue('home_marquee_solid_text', 'EVERYDAY ESSENTIALS')));
    $mqStroke = trim((string) ($homeMarquee['stroke'] ?? \App\Models\Setting::getValue('home_marquee_stroke_text', 'SEASONAL EDITS')));
@endphp

@if($scCategories->isNotEmpty())
<section class="faith-sc-section" aria-label="Shop by Categories">
    @if($mqEnabled && ($mqSolid !== '' || $mqStroke !== ''))
        <!-- Row 1: Text Marquee (Scrolls Right) -->
        <div class="faith-sc-row faith-sc-row-text">
            <div class="faith-sc-track faith-sc-track-right">
                @for($t = 0; $t < 2; $t++)
                    <div class="faith-sc-list" @if($t === 1) aria-hidden="true" @endif>
                        @for($r = 0; $r < 3; $r++)
                            @if($mqSolid !== '')
                                <span class="faith-sc-heading-solid">{{ $mqSolid }}</span>
                                <span class="faith-sc-star" aria-hidden="true">&#9734;</span>
                            @endif
                            @if($mqStroke !== '')
                                <span class="faith-sc-heading-stroke">{{ $mqStroke }}</span>
                                <span class="faith-sc-star" aria-hidden="true">&#9734;</span>
                            @endif
                        @endfor
                    </div>
                @endfor
            </div>
        </div>
    @endif

    <!-- Row 2: Category Pills (Scrolls Left) -->
    <div class="faith-sc-row faith-sc-row-cards">
        <div class="faith-sc-track faith-sc-track-left">
            @for($t = 0; $t < 2; $t++)
                <div class="faith-sc-list" @if($t === 1) aria-hidden="true" @endif>
                    @foreach($scRow1Cats as $cat)
                        @php
                            $cImg = (!empty($cat->image) && file_exists(public_path(getFilePath('category') . '/' . $cat->image)))
                                ? $cat->categoryImage()
                                : ($scFallbackMap[$cat->slug] ?? asset('assets/images/category/68ee17588d90d1760434008.png'));
                        @endphp
                        <a href="{{ $cat->shopLink() }}" class="faith-sc-card">
                            <span class="faith-sc-media">
                                <img src="{{ $cImg }}" alt="{{ $cat->name }}" loading="lazy">
                            </span>
                            <span class="faith-sc-text">
                                <span class="faith-sc-count">{{ $cat->products_count }} {{ Str::plural('item', $cat->products_count) }}</span>
                                <span class="faith-sc-title">{{ $cat->name }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <!-- Row 3: Category Pills (Scrolls Right) -->
    <div class="faith-sc-row faith-sc-row-cards">
        <div class="faith-sc-track faith-sc-track-right-slow">
            @for($t = 0; $t < 2; $t++)
                <div class="faith-sc-list" @if($t === 1) aria-hidden="true" @endif>
                    @foreach($scRow2Cats as $cat)
                        @php
                            $cImg = (!empty($cat->image) && file_exists(public_path(getFilePath('category') . '/' . $cat->image)))
                                ? $cat->categoryImage()
                                : ($scFallbackMap[$cat->slug] ?? asset('assets/images/category/68ee17588d90d1760434008.png'));
                        @endphp
                        <a href="{{ $cat->shopLink() }}" class="faith-sc-card">
                            <span class="faith-sc-media">
                                <img src="{{ $cImg }}" alt="{{ $cat->name }}" loading="lazy">
                            </span>
                            <span class="faith-sc-text">
                                <span class="faith-sc-count">{{ $cat->products_count }} {{ Str::plural('item', $cat->products_count) }}</span>
                                <span class="faith-sc-title">{{ $cat->name }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
</section>
@endif

