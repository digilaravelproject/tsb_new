$(window).on('scroll', function () {
    if ($(this).scrollTop() > 180) {
        $('body').css('padding-top', $('.header-area').height() + 'px');
    } else {
        $('body').css('padding-top', '0');
    }
});