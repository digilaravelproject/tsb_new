@foreach ($products as $product)
    @php
        $publishedVariants = $product->productVariants
            ? $product->productVariants->where('is_published', true)->values()
            : collect();
        $isVariable = $product->product_type == Status::PRODUCT_TYPE_VARIABLE && $publishedVariants->isNotEmpty();

        $variantPayload = $publishedVariants->map(function ($v) {
            $attrIds = is_array($v->attribute_value_ids)
                ? array_values(array_map('intval', $v->attribute_value_ids))
                : [];
            sort($attrIds);
            $vReg = (float) ($v->regular_price ?? 0);
            $vSale = ($v->sale_price !== null && (float) $v->sale_price > 0 && (float) $v->sale_price < $vReg)
                ? (float) $v->sale_price
                : null;
            $vImg = $v->image ? getImage(getFilePath('product') . '/' . $v->image) : null;
            $vInStock = !($v->track_inventory ?? false) || (int) ($v->in_stock ?? 0) > 0;

            return [
                'id' => $v->id,
                'attr_ids' => $attrIds,
                'regular_price' => $vReg,
                'sale_price' => $vSale,
                'regular_html' => showAmount($vReg),
                'sale_html' => $vSale !== null ? showAmount($vSale) : null,
                'in_stock' => $vInStock,
                'image' => $vImg,
            ];
        })->values();

        $activeVariant = $variantPayload->firstWhere('in_stock', true) ?? $variantPayload->first();
        $activeAttrIds = $activeVariant['attr_ids'] ?? [];

        if ($activeVariant) {
            $displaySaleP = $activeVariant['sale_price'];
            $displayRegP = $activeVariant['regular_price'];
        } else {
            $displaySaleP = $product->salePrice();
            $displayRegP = (float) $product->regular_price;
        }
        $isOnSale = $displaySaleP !== null && $displaySaleP > 0 && $displayRegP > 0 && $displaySaleP < $displayRegP;
        $isBestseller = (bool) ($product->is_featured ?? false);
        $avgRating = round($product->reviews_avg_rating ?? $product->reviews()->avg('rating') ?? 0, 1);
        $revCount  = $product->reviews_count ?? $product->reviews()->count();

        $mainImg = $activeVariant['image'] ?? $product->mainImage();
        $thumbs = collect([$product->mainImage()]);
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

        $groupedAttributes = collect();
        if ($product->attributeValues && $product->attributeValues->count()) {
            $groupedAttributes = $product->attributeValues
                ->filter(fn ($val) => $val->attribute !== null)
                ->groupBy(fn ($val) => $val->attribute->id)
                ->map(function ($vals) {
                    $attr = $vals->first()->attribute;
                    $isColor = in_array($attr->type, [Status::ATTRIBUTE_TYPE_COLOR, 2, 3, 'color', 'image']);
                    return [
                        'id' => $attr->id,
                        'name' => $attr->name,
                        'is_color' => $isColor,
                        'values' => $vals->unique('id')->values(),
                    ];
                })
                ->sortBy(fn ($g) => $g['is_color'] ? 0 : (str_contains(strtolower($g['name']), 'size') ? 1 : 2))
                ->values();
        }
        $isOutOfStockInitial = $activeVariant
            ? !$activeVariant['in_stock']
            : (($product->track_inventory ?? false) && (int) ($product->in_stock ?? 0) <= 0);
    @endphp
    <div class="faith-col-item">
        {{-- Grid View Card --}}
        <div class="faith-col-card-grid">
            @include('Template::partials.faith_product_card', ['product' => $product])
        </div>

        {{-- List View Row Card (Interactive Faith Demo .prow) --}}
        <article class="faith-prow"
                 data-product-id="{{ $product->id }}"
                 data-variants='@json($variantPayload)'>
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
                            <span class="faith-prow-price-now">{{ showAmount($displaySaleP) }}</span>
                            <span class="faith-prow-price-compare">{{ showAmount($displayRegP) }}</span>
                        @else
                            <span class="faith-prow-price-now">{{ showAmount($displayRegP) }}</span>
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
                    <span class="faith-prow-rating-text">&bull; {{ $revCount }} {{ Str::plural('review', $revCount) }}</span>
                </div>

                {{-- Interactive Attribute Pickers (Color, Size, Fabric, etc.) --}}
                @foreach ($groupedAttributes as $group)
                    @php
                        $selectedVal = $group['values']->first(fn ($v) => in_array((int) $v->id, $activeAttrIds))
                            ?? $group['values']->first();
                    @endphp
                    <div class="faith-prow-attr-group" data-attr-group="{{ $group['id'] }}">
                        <div class="faith-prow-attr-label">
                            <span>{{ __($group['name']) }}:</span>
                            <strong class="faith-prow-attr-selected">{{ __($selectedVal->name ?? '') }}</strong>
                        </div>
                        @if ($group['is_color'])
                            <div class="faith-prow-swatches">
                                @foreach ($group['values'] as $val)
                                    @php $isAct = $selectedVal && $selectedVal->id === $val->id; @endphp
                                    <button type="button"
                                            class="faith-prow-opt faith-prow-swatch {{ $isAct ? 'is-active' : '' }}"
                                            data-value-id="{{ $val->id }}"
                                            data-value-name="{{ __($val->name) }}"
                                            aria-pressed="{{ $isAct ? 'true' : 'false' }}"
                                            aria-label="{{ $group['name'] }}: {{ $val->name }}"
                                            title="{{ __($val->name) }}"
                                            style="background-color: #{{ ltrim($val->value, '#') }};"></button>
                                @endforeach
                            </div>
                        @else
                            <div class="faith-prow-sizes">
                                @foreach ($group['values'] as $val)
                                    @php $isAct = $selectedVal && $selectedVal->id === $val->id; @endphp
                                    <button type="button"
                                            class="faith-prow-opt faith-chip {{ $isAct ? 'is-active' : '' }}"
                                            data-value-id="{{ $val->id }}"
                                            data-value-name="{{ __($val->name) }}"
                                            aria-pressed="{{ $isAct ? 'true' : 'false' }}">
                                        {{ __($val->name) }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach

                <div class="faith-prow-actions">
                    <button type="button"
                            class="faith-prow-add-btn addToCart"
                            data-id="{{ $product->id }}"
                            data-product_type="{{ $product->product_type }}"
                            @if ($activeVariant) data-variant_id="{{ $activeVariant['id'] }}" @endif
                            data-attributes='@json($activeAttrIds)'
                            @disabled($isOutOfStockInitial)>
                        <span class="faith-prow-add-arrow" aria-hidden="true">&#8599;</span>
                        <span class="faith-prow-add-text">{{ $isOutOfStockInitial ? __('Out of stock') : __('Add to cart') }}</span>
                    </button>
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
