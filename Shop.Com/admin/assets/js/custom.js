// dropdown----------jquery-
$(function () {
  $(".shop-dropdown").click(function (e) {
    e.stopPropagation();
    $(".dropdown").toggle();
    $(this).find("i").toggleClass("rotated");
  });

  $(document).click(function () {
    $(".dropdown").hide();
    $(".shop-dropdown i").removeClass("rotated");
  });
});

// product nav active jquey--------
$(".product-nav a").click(function (e) {
  e.preventDefault();
  $(this).addClass("active").siblings().removeClass("active");
});


// quantity-jquery-----
$(function () {
  const num = $(".num");
  num.val(localStorage.getItem("num") || "00");

  $(".plus, .minus").click(function () {
    let a = Math.max(0, +num.val() + ($(this).hasClass("plus") ? 1 : -1)); // 0 se neeche nahi jayegi
    a = a < 10 ? "0" + a : a; // Formatting "00", "01", "02"...
    localStorage.setItem("num", a);
    num.val(a);
  });
});



// counter-------jquery
$(".counter-box h3").each(function () {
  let $this = $(this), target = $this.data("target"), count = 0;
  let updateCounter = () => {
    count = Math.min(count + target / 1000, target);
    $this.text(Math.ceil(count) + "+");
    if (count < target) setTimeout(updateCounter, 150);
  };
  updateCounter();
});



// ----accordian jqurey--
$('.accordion .accordion__header').on('click', function () {
  var $currentAccordion = $(this).parent();
  var $content = $currentAccordion.find('.accordion__content');
  var $icon = $currentAccordion.find('#accordion-icon');
  var isOpen = $content.height() > 0;
  $('.accordion__content').height(0);
  $('.accordion #accordion-icon').removeClass('ri-subtract-fill').addClass('ri-add-line');
  if (!isOpen) {
    $content.height($content[0].scrollHeight);
    $icon.removeClass('ri-add-line').addClass('ri-subtract-fill');
  }
});



// ---------------tabs jqurey
$(document).ready(function () {
  $(".tab-link").click(function (e) {
    e.preventDefault();
    $(".tab-link").removeClass("active");
    $(this).addClass("active");

    $(".tab-content").each(function () {
      $(this).css({ opacity: "0", transform: "translateY(10px)" });
      let $this = $(this);
      setTimeout(function () {
        $this.css("display", "none");
      }, 500);
    });

    let target = $("#" + $(this).data("tab"));
    setTimeout(function () {
      target.css("display", "block");
      setTimeout(function () {
        target.css({ opacity: "1", transform: "translateY(0)" });
      }, 10);
    }, 500);
  });
});


// button size hover change-------
$(document).ready(function () {
  $(".size-btn").click(function (event) {
    event.preventDefault();

    $(".size-btn").removeClass("active");
    $(this).addClass("active");
  });
});

// $(document).ready(function () {
//   $(".thumbnail-list img").click(function () {
//     var newSrc = $(this).attr("src");

//     $(".main-image img").fadeOut(200, function () {
//       $(this).attr("src", newSrc).fadeIn(200);
//     });
//   });
// });



// Mobile menu toggle
$(document).ready(function () {
  $(".mobile-menu-toggle").click(function () {
    $(".nav-links").toggleClass("active");
    $(this).find("i").toggleClass("fa-bars fa-times");
  });

  // Close mobile menu when clicking outside
  $(document).click(function (e) {
    if (!$(e.target).closest(".header").length) {
      $(".nav-links").removeClass("active");
      $(".mobile-menu-toggle i").removeClass("fa-times").addClass("fa-bars");
    }
  });

  // Prevent closing when clicking inside nav
  $(".nav-links").click(function (e) {
    e.stopPropagation();
  });
});

// Close promo banner
$(document).ready(function () {
  $(".promo-close").click(function () {
    $(".promo-banner").fadeOut();
  });
});
