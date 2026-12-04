@php
    $headerOne = App\Models\Frontend::where('data_keys', 'header_one.content')->first()?->data_values;
@endphp
@if ($headerOne->status == 'on')

<div class="header-top d-none d-md-block" style="background: #cf9b49;">
    <div class="container">
        <div class="header-top-wrap d-flex flex-wrap justify-content-between align-items-center">

            @if (@$headerOne->links_position == 'left')
                @include('Template::partials.header_top_links')

                <div class="header-top-center text-center mx-3 fw-bold text-white" style="overflow:hidden; height:24px;">
                    <div class="slide-wrapper" style="display:inline-block;">
                        <span class="slide-text">Great Festive Sale! Upto 60% off + extra 12% off on orders above Rs. 1499</span>
                    </div>
                </div>

                @include('Template::partials.header_top_predefined_options')
            @else
                @include('Template::partials.header_top_predefined_options')

                <div class="header-top-center text-center mx-3 fw-bold text-white" style="overflow:hidden; height:24px;">
                    <div class="slide-wrapper" style="display:inline-block;">
                        <span class="slide-text">Great Festive Sale! Upto 60% off + extra 12% off on orders above Rs. 1499</span>
                    </div>
                </div>

                @include('Template::partials.header_top_links')
            @endif

        </div>
    </div>
</div>

<script>
    const texts = [
        "Great Festive Sale! Upto 60% off + extra 12% off on orders above Rs. 1499",
        "Get 10% off on your first purchase. Code: FIRST10"
    ];

    let index = 0;
    const slideText = document.querySelector('.slide-text');

    function slideNext() {
        slideText.style.transition = 'transform 0.5s ease';
        slideText.style.transform = 'translateX(-100%)';

        setTimeout(() => {
            index = (index + 1) % texts.length;
            slideText.textContent = texts[index];
            slideText.style.transition = 'none';
            slideText.style.transform = 'translateX(100%)';

            setTimeout(() => {
                slideText.style.transition = 'transform 0.5s ease';
                slideText.style.transform = 'translateX(0)';
            }, 50);
        }, 1000);
    }

    setInterval(slideNext, 6000);
</script>

<style>
    .slide-wrapper {
        display: inline-block;
    }

    .slide-text {
        display: inline-block;
        white-space: nowrap;
    }
</style>

@endif
