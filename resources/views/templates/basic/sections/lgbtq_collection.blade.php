@if ($data)
    <div class="my-5">
        <div class="container">
            @if (!empty($data->title))
                <div class="section-header left-style scroll-up mb-4">
                    <h5 class="title">{{ __($data->title) }}</h5>
                </div>
            @endif

            @if ($data->banner)
                <div class="offer-wrapper scroll-up">
                    <div class="offer-banner scroll-up @if($data->banner && $data->banner_position == 'right') order-1 @endif">
                        <img class="w-100 rounded--5" 
                             src="{{ str_starts_with((string) $data->banner, 'assets/') ? getImage($data->banner) : getImage(getFilePath('collection') . '/' . $data->banner, getFileSize('collection')) }}" 
                             alt="offer-banner">
                    </div>

                    <div class="product-slider-wrapper scroll-up">
                        <div class="product-with-banner owl-carousel owl-theme">
                            @foreach ($data->products()->sortByDesc('id')->chunk(2) as $chunk)
                                <div class="offer-product">
                                    @foreach ($chunk as $product)
                                        <div class="scroll-up">
                                            <x-dynamic-component 
                                                :component="frontendComponent('product-card')" 
                                                :product="$product" 
                                                :showRating="false" 
                                                :showCartButton="false" />
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-4 scroll-up">
                    @foreach ($data->products() as $product)
                        <div class="col">
                            <x-dynamic-component 
                                :component="frontendComponent('product-card')" 
                                :product="$product" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endif

@push('style')
<style>
/* Bottom-to-top scroll animation */
.scroll-up {
    opacity: 0;
    transform: translateY(60px);
    transition: transform 0.9s ease-out, opacity 0.9s ease-out;
}

.scroll-up.visible {
    opacity: 1;
    transform: translateY(0);
}
</style>
@endpush

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const elements = document.querySelectorAll('.scroll-up');

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.classList.add('visible');
                observer.unobserve(entry.target); // Only animate once
            }
        });
    }, { threshold: 0.2 });

    elements.forEach(el => observer.observe(el));
});
</script>
@endpush
