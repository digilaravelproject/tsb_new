@if ($products->count())
    <div class="faith-col-grid" id="faithProductGrid">
        @include('Template::partials.products_filter_items', ['products' => $products])
    </div>

    @php
        $totalCount = $products->total();
        $shownCount = $products->lastItem() ?? $products->count();
        $progressRatio = $totalCount > 0 ? min(1, $shownCount / $totalCount) : 1;
    @endphp
    <div class="faith-load-more" id="faithLoadMoreWrap"
         data-total="{{ $totalCount }}"
         data-shown="{{ $shownCount }}"
         data-next-url="{{ $products->nextPageUrl() }}">
        <p class="faith-load-more-text">
            @lang('Showing') <span id="lmShownCount">{{ $shownCount }}</span> @lang('of') <span id="lmTotalCount">{{ $totalCount }}</span>
        </p>
        <div class="faith-load-more-bar" aria-hidden="true">
            <span id="lmProgressBar" style="transform: scaleX({{ number_format($progressRatio, 4, '.', '') }});"></span>
        </div>
        @if ($products->hasMorePages())
            <button type="button" class="faith-load-more-btn" id="faithLoadMoreBtn" data-next-url="{{ $products->nextPageUrl() }}">
                <span class="faith-lm-label">@lang('Load more')</span>
            </button>
        @endif
    </div>
@else
    <div class="faith-col-empty">
        <div class="faith-col-empty-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </div>
        <h4 class="faith-col-empty-title">@lang('No products match your filters')</h4>
        <p class="faith-col-empty-desc">
            @if (request()->has('search'))
                @lang('Your search ":keyword" did not return any results. Try checking your spelling or using different keywords.', ['keyword' => request()->search])
            @elseif (Route::is('product.by.category'))
                @lang('We could not find any products in this collection with the selected filters.')
            @else
                @lang('Try clearing some filters or expanding your search criteria to see more products.')
            @endif
        </p>
        <button type="button" class="faith-load-more-btn" onclick="window.resetFaithFilters()">
            <span class="faith-lm-label">@lang('Reset all filters')</span>
        </button>
    </div>
@endif
