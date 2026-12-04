<div class="row g-3 g-md-4 zest-products-grid" id="grid-view">
    @forelse ($products as $product)
        <div class="col-6 col-md-4 col-lg-3 grid-control">
            <x-dynamic-component :component="frontendComponent('product-card')" :product="$product" />
        </div>
    @empty
        <div class="col-12">
            <div class="shopify-empty-state text-center my-4">
                <div class="shopify-empty-icon">
                    <i class="las la-shopping-bag"></i>
                </div>
                <h4 class="shopify-empty-title">@lang('No Products Match Your Filters')</h4>
                <p class="shopify-empty-desc">
                    @if (request()->has('search'))
                        @lang('Your search ":keyword" did not return any results. Try checking your spelling or using different keywords.', ['keyword' => request()->search])
                    @elseif (Route::is('product.by.category'))
                        @lang('We could not find any products in this collection with the selected filters.')
                    @else
                        @lang('Try clearing some filters or expanding your search criteria to see more products.')
                    @endif
                </p>
                <button type="button" class="btn btn-dark px-4 py-2" id="clearAllFiltersBtnEmpty" onclick="window.resetShopifyFilters()">
                    <i class="las la-redo-alt me-1"></i> @lang('Reset All Filters')
                </button>
            </div>
        </div>
    @endforelse
</div>

@if ($products->hasPages())
    <div class="mt-5 w-100 d-flex justify-content-center zest-pagination-wrapper">
        {{ paginateLinks($products) }}
    </div>
@endif
