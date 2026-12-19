@foreach ($products as $product)
    @php
        $saleP = $product->salePrice();
        $regP  = $product->regular_price;
        $isOnSale = $saleP && $regP && $saleP < $regP;
        $isBestseller = (bool) ($product->is_featured ?? false);
        $avgRating = round($product->reviews_avg_rating ?? $product->reviews()->avg('rating') ?? 0, 1);
        $revCount  = $product->reviews_count ?? $product->reviews()->count();

        $mainImg = $product->mainImage();
        $thumbs = collect([$mainImg]);
        if ($product->galleryImages && $product->galleryImages->count()) {
            foreach ($product->galleryImages as $gImg) {
                if (!empty($gImg->path)) {
                    $url = getImage($gImg->path);
                    if ($url && !$thumbs->contains($url)) {
                        $thumbs->push($url);
                    }
                }
            }
        }
        $thumbs = $thumbs->take(4)->values();

        $colorValues = collect();
        $sizeValues = collect();
        if ($product->relationLoaded('attributeValues') || $product->attributeValues) {
            $colorValues = $product->attributeValues->filter(function ($val) {
                return $val->attribute && in_array($val->attribute->type, [2, 3, 'color', 'image']);
            })->unique('value');
            $sizeValues = $product->attributeValues->filter(function ($val) {
                return $val->attribute && str_contains(strtolower($val->attribute->name ?? ''), 'size');
            })->unique('name');
        }
        $hasVariants = $product->product_type == Status::PRODUCT_TYPE_VARIABLE;
        $summaryText = trim(strip_tags((string) ($product->summary ?? '')));
    @endphp
    <div class="faith-col-item">
        {{-- Grid View Card --}}
        <div class="faith-col-card-grid">
            @include('Template::partials.faith_product_card', ['product' => $product])
        </div>

        {{-- List View Row Card (Faith Demo .prow) --}}
        <article class="faith-prow" data-product-id="{{ $product->id }}">
            <div class="faith-prow-media">
                @if ($thumbs->count() > 1)
                    <div class="faith-prow-thumbs" role="tablist" aria-label="{{ $product->name }} images">
                        @foreach ($thumbs as $tIdx => $tUrl)
                            <button type="button"
                                    class="faith-prow-thumb {{ $tIdx === 0 ? 'is-active' : '' }}"
                                    aria-pressed="{{ $tIdx === 0 ? 'true' : 'false' }}"
                                    data-src="{{ $tUrl }}">
                                <img src="{{ $tUrl }}" alt="{{ $product->name }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
                <a href="{{ $product->link() }}" class="faith-prow-main-img-wrap">
                    <img src="{{ $mainImg }}" alt="{{ $product->name }}" class="faith-prow-main-img" loading="lazy">
                </a>
            </div>

            <div class="faith-prow-body">
                <div class="faith-prow-top">
                    <div class="faith-prow-price">
                        @if ($isOnSale)
                            <span class="faith-prow-price-now">{{ showAmount($saleP) }}</span>
                            <span class="faith-prow-price-compare">{{ showAmount($regP) }}</span>
                        @else
                            <span class="faith-prow-price-now">{{ showAmount($regP) }}</span>
                        @endif
                    </div>
                    <div class="faith-prow-badges">
                        @if ($isBestseller)
                            <span class="faith-badge-bestseller">@lang('Bestseller')</span>
                        @endif
                        @if ($isOnSale)
                            <span class="faith-badge-sale">&#9672; @lang('Sale')</span>
                        @endif
                    </div>
                </div>

                <h3 class="faith-prow-title">
                    <a href="{{ $product->link() }}">{{ __($product->name) }}</a>
                </h3>

                <div class="faith-prow-rating">
                    <span class="faith-stars" aria-label="{{ $avgRating }} out of 5">
                        @for ($s = 1; $s <= 5; $s++)
                            <span class="{{ $s <= round($avgRating) ? 'is-filled' : '' }}">&#9733;</span>
                        @endfor
                    </span>
                    <span class="faith-prow-rating-text">{{ number_format($avgRating ?: 5, 1) }} ({{ $revCount }})</span>
                </div>

                @if ($summaryText !== '')
                    <p class="faith-prow-summary">{{ Str::limit($summaryText, 140) }}</p>
                @endif

                @if ($colorValues->isNotEmpty())
                    <div class="faith-prow-swatches">
                        @foreach ($colorValues->take(6) as $cIdx => $cv)
                            <span class="faith-prow-swatch {{ $cIdx === 0 ? 'is-active' : '' }}"
                                  title="{{ $cv->name }}"
                                  style="background-color: #{{ ltrim($cv->value, '#') }};"></span>
                        @endforeach
                    </div>
                @endif

                @if ($sizeValues->isNotEmpty())
                    <div class="faith-prow-sizes">
                        @foreach ($sizeValues->take(6) as $sIdx => $sv)
                            <span class="faith-chip {{ $sIdx === 0 ? 'is-active' : '' }}">{{ $sv->name }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="faith-prow-actions">
                    @if ($hasVariants)
                        <button type="button"
                                class="faith-prow-add-btn quickViewBtn"
                                data-product="{{ $product->slug }}">
                            <span>@lang('Select options')</span>
                        </button>
                    @else
                        <button type="button"
                                class="faith-prow-add-btn addToCart"
                                data-id="{{ $product->id }}"
                                data-product_type="{{ $product->product_type }}">
                            <span>@lang('Add to cart')</span>
                        </button>
                    @endif
                    <button type="button"
                            class="faith-prow-qv-btn quickViewBtn"
                            data-product="{{ $product->slug }}"
                            aria-label="@lang('Quick View')"
                            title="@lang('Quick View')">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
        </article>
    </div>
@endforeach
