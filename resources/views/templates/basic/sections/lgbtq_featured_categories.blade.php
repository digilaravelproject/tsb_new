<section class="">
    <div class="container">
        @if (!blank($lgbtqSubcategories))
            <div class="category-card-wrapper">
                @foreach ($lgbtqSubcategories as $index => $category)
                    <div class="small-card-item text-center scroll-up" style="transition-delay: {{ $index * 0.15 }}s;">
                        <x-dynamic-component :component="frontendComponent('category-card')" :category="$category" :lineLimitation="false" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@push('style')
<style>
/* Scroll Up Animation with Stagger */
.scroll-up {
    opacity: 0;
    transform: translateY(50px);
    transition: transform 0.8s ease-out, opacity 0.8s ease-out;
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
    const items = document.querySelectorAll('.scroll-up');

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.classList.add('visible');
                observer.unobserve(entry.target); // animate only once
            }
        });
    }, { threshold: 0.2 });

    items.forEach(item => observer.observe(item));
});
</script>
@endpush
