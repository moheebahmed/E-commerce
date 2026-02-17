<?php
session_start();
include('./inc/function.php');
?>

<!DOCTYPE html>
<html lang="en">

<?php
headLinks()
?>

<body>

    <!-- function code  -->
    <?php
    loadHeader()
    ?>
    <!-- ---------- -->


    <?php
    // Banner data //

    $banners = [
        [
            // "span" => "moheeeb",
            "title" => "FIND CLOTHES THAT MATCHES YOUR STYLE",
            "description" => "Browse through our diverse range of meticulously crafted garments,
             designed to bring out your individuality and cater to your sense of style.",
            "button_text" => "Shop Now",
            "link" => "#",
        ],
        [
            // "span" => "moheeeb",
            "title" => "FIND CLOTHES THAT MATCHES YOUR STYLE",
            "description" => "Browse through our diverse range of meticulously crafted garments,
             designed to bring out your individuality and cater to your sense of style.",
            "button_text" => "Shop Now",
            "link" => "#",
        ],
        [
            // "span" => "moheeeb",
            "title" => "FIND CLOTHES THAT MATCHES YOUR STYLE",
            "description" => "Browse through our diverse range of meticulously crafted garments, 
            designed to bring out your individuality and cater to your sense of style.",
            "button_text" => "Shop Now",
            "link" => "#",
        ]
    ]; 
    
    // Counter data //

    $counters = [
        [
            "target" => 200,
            "label" => "International Brands"
        ],
        [
            "target" => 2000,
            "label" => "High-Quality Products"
        ],
        [
            "target" => 30000,
            "label" => "Happy Customers"
        ]
    ];
    ?>
    <!-- -----------banner slide------------  -->
    <?php bannerCode($banners, $counters) ?>


    <!-- // marquee data -->

    <?php
    $marquee_items = [
        [
            "image" => " ./assets/images/1-L.png",
            "link" => "https://www.google.com"
        ],
        [
            "image" => " ./assets/images/2-L.png",
            "link" => "https://www.google.com"
        ],
        [
            "image" => " ./assets/images/3-L.png",
            "link" => "https://www.gucci.com/us/en/"
        ],
        [
            "image" => " ./assets/images/out.png",
            "link" => "https://outfitters.com.pk/"
        ],
        [
            "image" => " ./assets/images/5-L.png",
            "link" => "https://www.calvinklein.us/en"
        ]
    ];
    ?>
    <!-- -----------marquee slide------------  -->

    <section class="marquee">
        <div class="owl-carousel owl-theme marquee-slider">
            <?php renderMarqueeSection($marquee_items) ?> </div>
    </section>

    <!-- product data -->

    <?php
    $products = [
        [
            "id" => 1,
            "image" => "./assets/images/1-shirt.png",
            "name" => "T-shirt With Tape Details",
            "rating" => 4.5,
            "price" => "$120"
        ],
        [
            "id" => 2,
            "image" => "./assets/images/2-shirt.png",
            "name" => "Skinny Fit Jeans",
            "rating" => 3.5,
            "price" => "$240",
            "old_price" => "$260",
            "discount" => "-20%"
        ],
        [
            "id" => 3,
            "image" => "./assets/images/3-shirt.png",
            "name" => "Checkered Shirt",
            "rating" => 4.5,
            "price" => "$180"
        ],
        [
            "id" => 4,
            "image" => "./assets/images/4-shirt.png",
            "name" => "Sleeve Striped T-Shirt",
            "rating" => 4.5,
            "price" => "$130",
            "old_price" => "$160",
            "discount" => "-30%"
        ]
    ];
    ?>

    <?php
    $top_selling = [
        [
            "id" => 5,
            "image" => "./assets/images/5-s.png",
            "name" => "Vertical Striped Shirt",
            "rating" => 5.0,
            "price" => "$212",
            "old_price" => "$232",
            "discount" => "-20%"
        ],
        [
            "id" => 6,
            "image" => "./assets/images/6-s.png",
            "name" => "Courage Graphic T-shirt",
            "rating" => 4.0,
            "price" => "$145"
        ],
        [
            "id" => 7,
            "image" => "./assets/images/7-s.png",
            "name" => "Loose Fit Bermuda Shorts",
            "rating" => 3.0,
            "price" => "$80"
        ],
        [
            "id" => 8,
            "image" => "./assets/images/8-s.png",
            "name" => "Black Skinny Jeans",
            "rating" => 4.5,
            "price" => "$210"
        ]
    ];
    ?>
    <!-- Arrivals slider data -->

    <section class="Arrivals">
        <div class="container">
            <div class="Arrivals-text">
                <h2>New Arrivals</h2>
            </div>
            <div class="owl-carousel Arrivals-slider">
                <?php renderNewArrivalsSection($products); ?>
            </div>
            <div class="Arrivals-button">
                <a href="#" class="btn">View All</a>
            </div>

            <div class="arriavals-two">
                <div class="Arrivals-text">
                    <h2>Top Selling</h2>
                </div>
                <div class="owl-carousel Arrivals-slider">
                    <?php renderTopSellingSection($top_selling); ?>
                </div>
                <div class="Arrivals-button">
                    <a href="#" class="btn">View All</a>
                </div>
            </div>

        </div>
    </section>

    <!-- gym data -->

    <?php
    $dress_styles = [
        ["image" => "./assets/images/1-gym.png", "title" => "Casual"],
        ["image" => "./assets/images/2-gym.png", "title" => "Formal"],
        ["image" => "./assets/images/3-gym.png", "title" => "Party"],
        ["image" => "./assets/images/4-gym.png", "title" => "Gym"],
    ];


    ?>
    <!-- gym section  -->

    <section class="gym">
        <div class="container">
            <h2>BROWSE BY DRESS STYLE</h2>
            <div class="grid">
                <?php renderDressStylesSection($dress_styles) ?>
            </div>
        </div>
    </section>

    <!-- happy data -->

    <?php
    $reviews = [
        [
            "name" => "Sarah M.",
            "rating" => 5,
            "text" => "\"I'm blown away by the quality and style of the clothes I received from Shop.co. 
            From casual wear to dresses, every piece I've bought exceeded my expectations. Catering to a variety of tastes and occasions.\"",
            "image" => "./assets/images/check.png"
        ],
        [
            "name" => "Alex K.",
            "rating" => 5,
            "text" => "\"Finding clothes that align with my personal style used to be a challenge until I discovered Shop.co. 
            The range of options they offer is truly remarkable, catering to a variety of tastes and occasions.\"",
            "image" => "./assets/images/check.png"
        ],
        [
            "name" => "James L.",
            "rating" => 5,
            "text" => "\"As someone who's always on the lookout for unique fashion pieces, I'm thrilled to have stumbled upon Shop.co.
             The selection of clothes is not only diverse but also on-point with the latest trends.\"",
            "image" => "./assets/images/check.png"
        ]
    ];
    ?>
    <!-- happy slider  -->

    <section class="Happy">
        <div class="container">
            <div class="flex">
                <div class="happy-text">
                    <h2>OUR HAPPY CUSTOMERS</h2>
                </div>
                <div class="happ-sliders-arrows">
                    <img src="./assets/images/left.png" class="prev-happy active">
                    <img src="./assets/images/right.png" class="next-happy">
                </div>
            </div>
            <div class="main-custom-slide owl-carousel happy-slider">
                <?php renderReviewsSection($reviews) ?>
            </div>
        </div>
    </section>

    <!-- -------------newsletter---------  -->

    <section class="Stayletter">
        <div class="container">
            <div class="flex">
                <div class="newsletter-text">
                    <h2>STAY UP TO DATE ABOUT OUR LATEST OFFERS</h2>
                </div>
                <div class="newsletter-input">
                    <form action="#" method="POST">
                        <div class="input-container">
                            <img src="./assets/images/envlp.png" alt="Envelope">
                            <input type="email" name="email" placeholder="Enter your email address" required>
                        </div>
                        <button type="submit">Subscribe to Newsletter</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- function code  -->

    <?php footer() ?>

    <?php jqueryLink()  ?>
    <!-- ------- -->

    <!-- <a href="#" class="back-to-top" id="backToTopBtn" style="display: inline;">
        <span class="arrow">↑</span>
    </a> -->

</body>

</html>