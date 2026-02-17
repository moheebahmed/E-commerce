$(document).ready(function () {
    $(".marquee-slider").owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 3000,
        smartSpeed: 800,
        responsive: {
            0: { items: 1 },
            600: { items: 3 },
            1000: { items: 5 }
        }
    });

    $(".Arrivals-slider").owlCarousel({
        items: 4,
        loop: true,
        margin: 20,
        dots: false,
         autoplay: true,
        autoplayTimeout: 3000,
        nav: false,
        smartSpeed: 800,
        autoplayHoverPause: true,
        responsive: {
            0: { items: 1 },
            600: { items: 2 },
            1000: { items: 4 }
        }
    });

    var happySlider = $(".happy-slider").owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        dots: false, autoplay: true,
        autoplayTimeout: 3000,
        smartSpeed: 800,
        autoplayHoverPause: true,
        responsive: {
            0: { items: 1 },
            600: { items: 2 },
            1000: { items: 3 }
        }
    });

    $(".prev-happy").click(function () {
        happySlider.trigger("prev.owl.carousel");
    });

    $(".next-happy").click(function () {
        happySlider.trigger("next.owl.carousel");
    });

    $(".banner-slider").owlCarousel({
        items: 1,
        loop: true,
        margin: 20,
        dots: false,
        nav: false,
        // autoplay: true,
        autoplayTimeout: 3000,
        smartSpeed: 600,
        autoplayHoverPause: true,
        responsive: {
            0: { items: 1 },
            600: { items: 2 },
            1000: { items: 1 }
        }
    });
});

