@php
    $elements = getContent('services.element', orderById: true);
@endphp

@if ($elements->count())
    <section class="py-60 service-section">
        <div class="container">
            <div class="services-wrapper">
                @foreach ($elements as $index => $element)
                    <div class="services-card scroll-up-element" style="transition-delay: {{ $index * 0.2 }}s;">
                        <div class="services-card__icon">
                            <img src="{{ getImage('assets/images/frontend/services/' . $element->data_values->image, '60x50') }}" alt="">
                        </div>
                        <div class="services-card__content">
                            <h5 class="services-card__text mb-1">{{ __($element->data_values->title) }}</h5>
                            <span class="sub-title">{{ __($element->data_values->subtitle) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
@push('style')
<link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/service-section.css')}}">

<style>
.scroll-up-element {
    opacity: 0;
    transform: translateY(50px);
    transition: transform 0.8s ease-out, opacity 0.8s ease-out;
}

.scroll-up-element.visible {
    opacity: 1;
    transform: translateY(0);
}
</style>
@endpush
@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const elements = document.querySelectorAll('.scroll-up-element');

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.classList.add('visible');
                observer.unobserve(entry.target); // animate once
            }
        });
    }, { threshold: 0.2 });

    elements.forEach(el => observer.observe(el));
});
</script>
@endpush
