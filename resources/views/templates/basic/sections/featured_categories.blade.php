@php
    $topCategories = \App\Models\Category::featured()->orderBy('id', 'desc')->get();
    $content = getContent('featured_categories.content', true);
@endphp

<section class="my-60">
    <div class="container">
        @if (!blank($topCategories))
            <div class="section-header">
                <h5 class="title">{{ __(@$content->data_values->title) }}</h5>
            </div>

            <div class="row g-3 justify-content-center">
                @foreach ($topCategories->take(6) as $category)
                    <div class="col-6 col-sm-6 col-md-4 col-lg-2"> {{-- Changed to show 2 on mobile --}}
                        <div class="small-card-item text-center">
                            <x-dynamic-component :component="frontendComponent('category-card')" :category="$category" :lineLimitation="false" />
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@push('style')
<style>
/* Scroll Up Animation */
.scroll-up {
    opacity: 0;
    transform: translateY(50px);
    transition: transform 0.8s ease-out, opacity 0.8s ease-out;
}

/* Visible state triggers scroll-up animation */
.scroll-up.visible {
    opacity: 1;
    transform: translateY(0);
}

/* Continuous zoom for images inside cards */
.small-card-item img {
    display: block !important;
    width: 100% !important;
    height: auto !important;
    transition: transform 0.5s ease-in-out;
    animation: zoomInOut 4s ease-in-out infinite;
}

/* Keyframes for zoom in/out */
@keyframes zoomInOut {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

/* Mobile-specific styles for 2 items per row */
@media (max-width: 575.98px) {
    .col-6 {
        flex: 0 0 50% !important; /* Force 2 items per row */
        max-width: 50% !important;
    }
    
    .row.g-3 {
        margin-left: -8px;
        margin-right: -8px;
    }
    
    .col-6 {
        padding-left: 8px;
        padding-right: 8px;
    }
    
    .small-card-item {
        margin-bottom: 15px;
        padding: 10px;
    }
}

/* Tablet view - 3 items per row */
@media (min-width: 576px) and (max-width: 767.98px) {
    .col-sm-6 {
        flex: 0 0 33.333333% !important;
        max-width: 33.333333% !important;
    }
}

/* Small desktop - 4 items per row */
@media (min-width: 768px) and (max-width: 991.98px) {
    .col-md-4 {
        flex: 0 0 25% !important;
        max-width: 25% !important;
    }
}

/* Large desktop - 6 items per row */
@media (min-width: 992px) {
    .col-lg-2 {
        flex: 0 0 16.666667% !important;
        max-width: 16.666667% !important;
    }
}
</style>
@endpush