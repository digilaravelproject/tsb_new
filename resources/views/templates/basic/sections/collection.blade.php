@if ($data)
<div class="my-60">
    <div class="container">
        <div class="section-header left-style">
            <h5 class="title">{{ __($data->title) }}</h5>
        </div>

        <div class="offer-wrapper">

            {{-- Banner if exists --}}
            @if ($data->banner)
                <div class="offer-banner scroll-animation @if($data->banner_position == 'right') order-1 @endif">
                    <img class="w-100 rounded--5" src="{{ getImage(getFilePath('collection') . '/' . $data->banner, getFileSize('collection')) }}" alt="offer-banner">
                </div>

                <div class="product-slider-wrapper">
                    <div class="product-with-banner product-collection-carousel owl-carousel owl-theme">
                        @foreach ($data->products()->sortByDesc('id')->chunk(2) as $chunkIndex => $chunk)
                            <div class="offer-product scroll-animation" style="transition-delay: {{ $chunkIndex * 0.2 }}s;">
                                @foreach ($chunk as $product)
                                    <x-dynamic-component :component="frontendComponent('product-card')" :product="$product" :showRating="false" :showCartButton="false" />
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>

            @else
                {{-- Only products --}}
                <div class="product-wrapper">
                    @foreach ($data->products() as $index => $product)
                        <div class="scroll-animation" style="transition-delay: {{ $index * 0.1 }}s;">
                            <x-dynamic-component :component="frontendComponent('product-card')" :product="$product" />
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</div>
@endif

@push('script')
    <script>
    (function($){
        "use strict";
        $('.product-collection-carousel').owlCarousel({
            loop: false,
            margin: 0,
            responsiveClass: true,
            nav: false,
            dots: false,
            responsive: {
                0: {
                    items: 2,
                    slideBy: 2
                },
                600: {
                    items: 2,
                },
                1000: {
                    items: 3,
                    loop: false
                }
            }
        });
    })(jQuery);
</script>@endpush
