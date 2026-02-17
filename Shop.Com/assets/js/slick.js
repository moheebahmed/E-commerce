$(document).ready(function () {
    var slider = $('.slick-carousel').slick({
        vertical: true,
        verticalSwiping: true,
        slidesToShow: 3,
        autoplay: true,
        autoplaySpeed: 2000,
        infinite: true,
        draggable: true,
        arrows: false,
        dots: false
    });

    slider.on('wheel', e => {
        e.preventDefault();
        slider.slick(e.originalEvent.deltaY < 0 ? 'slickPrev' : 'slickNext');
    });
});

