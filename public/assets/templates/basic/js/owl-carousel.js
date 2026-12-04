function initImgSlider() {

	$('.product-images').owlCarousel({
		loop: false,
		margin: 8,
		items: 1,
		dots: false,
	});

	const owl = $(document)
		.find('.quick-view-slider')
		.owlCarousel({
			loop: false,
			margin: 8,
			responsiveClass: true,
			items: 1,
			dots: false,
			nav: true,
			autoplay: false,
			responsive: {
				320: {
					items: 4,
				},
				400: {
					items: 5,
				},
				576: {
					items: 5,
				},
				768: {
					items: 4,
				},
				992: {
					items: 5,
				},
				1200: {
					items: 5,
				},
			}
		});

	return owl;
}

$(document).ready(function () {
	let slider = initImgSlider();

	$('.media-item-nav').on('click', function () {
		var targetIndex = $(this).data('media_id');
		slider.trigger('to.owl.carousel', [targetIndex, 300]);
	});
});

$('.product-images').owlCarousel({
    loop: false,
    margin: 20,
    nav: true,
    dots: false,
    items: 1,
    thumb: true,
    thumbPrerendered: true,
    thumbContainerClass: 'owl-thumbs',
    thumbItemClass: 'owl-thumb-item'
});

function toggleOwlCarousel() {
    $(".product-with-banner").owlCarousel({
        loop: false,
        margin: 10,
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
}
toggleOwlCarousel();
$(window).resize(toggleOwlCarousel);
