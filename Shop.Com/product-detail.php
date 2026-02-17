<?php
session_start();
include('./inc/function.php');
?>

<!DOCTYPE html>
<html lang="en">

<?php
headLinks()
?>

<body class="category page">

    <!-- function code  -->
    <?php
    loadHeader()
    ?>
    <!-- ---------- -->


    <?php
    $products = [
        [
            "id" => 1,
            "image" => "./assets/images/1-shirt.png",
            "name" => "T-shirt With Tape Details",
            "rating" => 4.5,
            "price" => "$120",
            "colors" => ["Black", "green", "navy"],
            "sizes" => ["Small", "Medium", "Large", "X-Large"],
            "gallery" => [

                "./assets/images/1-shirt.png",
                "./assets/images/1-shirt.png",
                "./assets/images/1-shirt.png",
                "./assets/images/1-shirt.png",
            ]

        ],
        [
            "id" => 2,
            "image" => "./assets/images/2-shirt.png",
            "name" => "Skinny Fit Jeans",
            "rating" => 3.5,
            "price" => "$240",
            "old_price" => "$260",
            "discount" => "-20%",
            "colors" => ["green", "navy", "navy"],
            "sizes" => ["Small", "Medium", "Large", "X-Large"],
            "gallery" => [
                "./assets/images/2-shirt.png",
                "./assets/images/2-shirt.png",
                "./assets/images/2-shirt.png",
                "./assets/images/2-shirt.png",
            ]
        ],
        [
            "id" => 3,
            "image" => "./assets/images/3-shirt.png",
            "name" => "Checkered Shirt",
            "rating" => 4.5,
            "price" => "$180",
            "colors" => ["green", "navy", "navy"],
            "sizes" => ["Small", "Medium", "Large", "X-Large"],
            "gallery" => [
                "./assets/images/3-shirt.png",
                "./assets/images/3-shirt.png",
                "./assets/images/3-shirt.png",
                "./assets/images/3-shirt.png",
            ]
        ],
        [
            "id" => 4,
            "image" => "./assets/images/4-shirt.png",
            "name" => "Sleeve Striped T-Shirt",
            "rating" => 4.5,
            "price" => "$130",
            "old_price" => "$160",
            "discount" => "-30%",
            "colors" => ["green", "gradinet", "navy"],
            "sizes" => ["Small", "Medium", "Large", "X-Large"],
            "gallery" => [
                "./assets/images/4-shirt.png",
                "./assets/images/4-shirt.png",
                "./assets/images/4-shirt.png",
                "./assets/images/4-shirt.png",
            ]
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
            "discount" => "-20%",
            "colors" => ["green", "navy", "navy"],
            "sizes" => ["Small", "Medium", "Large", "X-Large"],
            "gallery" => [
                "./assets/images/5-s.png",
                "./assets/images/5-s.png",
                "./assets/images/5-s.png",
                "./assets/images/5-s.png",
            ]
        ],
        [
            "id" => 6,
            "image" => "./assets/images/6-s.png",
            "name" => "Courage Graphic T-shirt",
            "rating" => 4.0,
            "price" => "$145",
            "colors" => ["orange", "navy", "navy"],
            "sizes" => ["Small", "Medium", "Large", "X-Large"],
            "gallery" => [
                "./assets/images/6-s.png",
                "./assets/images/6-s.png",
                "./assets/images/6-s.png",
                "./assets/images/6-s.png",
            ]
        ],
        [
            "id" => 7,
            "image" => "./assets/images/7-s.png",
            "name" => "Loose Fit Bermuda Shorts",
            "rating" => 3.0,
            "price" => "$80",
            "colors" => ["green", "navy", "navy"],
            "sizes" => ["Small", "Medium", "Large", "X-Large"],
            "gallery" => [
                "./assets/images/7-s.png",
                "./assets/images/7-s.png",
                "./assets/images/7-s.png",
                "./assets/images/7-s.png",
            ]
        ],
        [
            "id" => 8,
            "image" => "./assets/images/8-s.png",
            "name" => "Black Skinny Jeans",
            "rating" => 4.5,
            "price" => "$210",
            "colors" => ["Black", "green", "navy"],
            "sizes" => ["Small", "Medium", "Large", "X-Large"],
            "gallery" => [
                "./assets/images/8-s.png",
                "./assets/images/8-s.png",
                "./assets/images/8-s.png",
                "./assets/images/8-s.png",
            ]
        ],
    ];
    // db--
    $conn = db_connection();
    $slider_images = [];
    $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    // query 
    $image_slide_query = "SELECT product_images FROM slider_images WHERE product_id = $product_id";
    //  conn 
    $image_result = $conn->query($image_slide_query);

    if ($image_result->num_rows > 0) {
        $row = $image_result->fetch_assoc();
        $slider_images = json_decode($row['product_images']);
    }

    foreach (array_merge($products, $top_selling) as $product) {
        if ($product['id'] === $product_id) {
            $product = $product;
            break;
        }
    }
    ?>

    <section class="Category-product">
        <div class="container">
            <div class="product-nav">
                <a href="index.php">Home<i class="fa-solid fa-chevron-right"></i></a>
                <a href="shop.php">Shop<i class="fa-solid fa-chevron-right"></i></a>
                <a href="category.php">Men<i class="fa-solid fa-chevron-right"></i></a>
                <a href="#" class="active"><?= $product['name'] ?></a>
            </div>
            <div class="flex">
                <!-- -product buy bg------- -->
                <div class="product-gallery">
                    <div class="thumbnail-list slick-carousel">
                        <?php foreach ($product['gallery'] as $thumb) { ?>
                            <div class="thumbnail-item">
                                <img src="<?= $thumb ?>">
                            </div>
                        <?php } ?>
                    </div>

                    <div class="main-image">
                        <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                    </div>
                </div>
                <!-- product------details--- -->
                <div class="product-details">
                    <!-- product-details.php -->
                    <form action="product-cart.php" method="POST">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="name" value="<?= $product['name'] ?>">
                        <input type="hidden" name="price" value="<?= $product['price'] ?>">
                        <input type="hidden" name="image" value="<?= $product['image'] ?>">

                        <h2><?= $product['name'] ?></h2>

                        <div class="rating">
                            <?php for ($i = 1; $i <= 5; $i++) {
                                if ($i <= floor($product['rating'])) {
                                    echo '<span class="fa fa-star checked"></span>';
                                } else {
                                    echo '<span class="fa fa-star"></span>';
                                }
                            } ?>
                            <span><?= $product['rating'] ?>/5</span>
                        </div>

                        <h4><?= $product['price'] ?></h4>
                        <p>This graphic t-shirt which is perfect for any occasion. Crafted from a soft and breathable
                            fabric, it offers superior comfort and style.</p>
                        <div class="colors">
                            <p>Select Colors</p>
                            <div class="change-color">
                                <?php foreach ($product['colors'] as $color) { ?>
                                    <label>
                                        <input type="radio" name="color" value="<?= $color ?>" required>
                                        <span class="color <?= $color ?>"></span>
                                    </label>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="main-sizes-box">
                            <p>Choose Size</p>
                            <div class="sizes">
                                <?php foreach ($product['sizes'] as $size) { ?>
                                    <label>
                                        <input type="radio" name="size" value="<?= $size ?>" required> <?= $size ?>
                                    </label>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="cart-flex-box">
                            <div class="quantity">
                                <span class="minus">-</span>
                                <input type="number" name="quantity" class="num" value="1" min="1" required>
                                <span class="plus">+</span>
                            </div>
                            <button type="submit" class="add-to-cart">Add to Cart</button>
                        </div>
                    </form>


                </div>
            </div>
        </div>
    </section>

    <!-- categery-tabs section  -->

    <section class="Product-tab">
        <div class="container">
            <!-- ----tabs---- -->
            <div class="nav">
                <a href="#" class="tab-link " data-tab="product-details">Product Details</a>
                <a href="#" class="tab-link active" data-tab="reviews">Rating & Reviews</a>
                <a href="#" class="tab-link" data-tab="faqs">FAQs</a>
            </div>

            <!-- review-box---------  -->
            <div class="reviews-header">
                <h4>All Reviews <span>(415)</span></h4>
                <div class="buttons">
                    <img src="./assets/images/bar.png">
                    <a href="" class="filter-btn">Latest<i class="fas fa-chevron-down"></i></a>
                    <a href="" class="review-btn">Write a Review</a>
                </div>
            </div>

            <div id="product-details" class="tab-content ">
                <!-- ----------------------- -->
            </div>


            <?php
            // Reviews array
            $reviews = [
                [
                    "name" => "Samantha D.",
                    "image" => "./assets/images/check.png",
                    "rating" => 5,
                    "comment" => "I absolutely love this t-shirt! The design is unique and the fabric feels so comfortable. As a fellow designer, I appreciate the attention to detail. It's become my favorite go-to shirt.",
                    "date" => "August 14, 2023"
                ],
                [
                    "name" => "Alex M.",
                    "image" => "./assets/images/check.png",
                    "rating" => 4,
                    "comment" => "The t-shirt exceeded my expectations! The colors are vibrant and the print quality is top-notch. Being a UI/UX designer myself, I'm quite picky about aesthetics, and this t-shirt definitely gets a thumbs up from me.",
                    "date" => "August 15, 2023"
                ],
                [
                    "name" => "Ethan R.",
                    "image" => "./assets/images/check.png",
                    "rating" => 4,
                    "comment" => "This t-shirt is a must-have for anyone who appreciates good design. The minimalistic yet stylish pattern caught my eye, and the fit is perfect. I can see the designer's touch in every aspect of this shirt.",
                    "date" => "August 16, 2023"
                ],
                [
                    "name" => "Olivia P.",
                    "image" => "./assets/images/check.png",
                    "rating" => 4,
                    "comment" => "As a UI/UX enthusiast, I value simplicity and functionality. This t-shirt not only represents those principles but is also comfortable to wear. It's evident that the designer poured their creativity into making this t-shirt stand out.",
                    "date" => "August 17, 2023"
                ],
                [
                    "name" => "Liam K.",
                    "image" => "./assets/images/check.png",
                    "rating" => 4,
                    "comment" => "This t-shirt is a fusion of comfort and creativity. The fabric is soft, and the design speaks volumes about the designer's skill. It's like wearing a piece of art that reflects my passion for both design and fashion.",
                    "date" => "August 18, 2023"
                ],
                [
                    "name" => "Ava H.",
                    "image" => "./assets/images/check.png",
                    "rating" => 5,
                    "comment" => "I'm not just wearing a t-shirt; I'm wearing a piece of design philosophy. The intricate details and thoughtful layout of the design make this shirt a conversation starter.",
                    "date" => "August 14, 2023"
                ]
            ];
            ?>
            <div id="reviews" class="tab-content active">
                <div class="product-flex-boxes">
                    <?php foreach ($reviews as $review) { ?>
                        <div class="product-one-box">
                            <div class="rating">
                                <?php for ($i = 0; $i < $review['rating']; $i++) { ?>
                                    <span class="fa fa-star checked"></span>
                                <?php } ?>
                            </div>
                            <div class="check">
                                <h5><?= $review['name']; ?></h5>
                                <img src="<?= $review['image']; ?>">
                            </div>
                            <p>"<?= $review['comment']; ?>"</p>
                            <span class="pro-pan">Posted on <?= $review['date']; ?></span>
                        </div>
                    <?php } ?>
                </div>
            </div>


            <div id="faqs" class="tab-content">
                <?php
                // FAQs array
                $faqs = [
                    [
                        "question" => "What are the latest trends in womens fashion?",
                        "answer" => "Stay stylish with the latest trends in women's fashion, including oversized blazers, floral dresses, and chic crop tops. Check out our exclusive collection now!"
                    ],
                    [
                        "question" => "What fabrics are best for summer wear?",
                        "answer" => "For a cool and comfortable summer, opt for breathable fabrics like cotton, linen, and chiffon. Our summer collection features lightweight and stylish outfits perfect for warm weather."
                    ],
                    [
                        "question" => "How do I choose the right size when shopping online?",
                        "answer" => "Check our detailed size guide to find the perfect fit! We also offer a hassle-free return policy to ensure you get the right size for your body type."
                    ],
                    [
                        "question" => "Do you offer discounts on bulk purchases?",
                        "answer" => "Yes! We offer special discounts on bulk orders. Contact our support team to get exclusive offers and wholesale pricing."
                    ],
                    [
                        "question" => "What is your return and exchange policy?",
                        "answer" => "We offer a 30-day return and exchange policy for unused items with original tags. If you're not satisfied with your purchase, you can easily return or exchange it."
                    ]
                ];
                ?>

                <div class="accordion__wrapper">
                    <?php foreach ($faqs as $faq) { ?>
                        <div class="accordion">
                            <div class="accordion__header">
                                <h4><?= $faq['question']; ?></h4>
                                <span class="accordion__icon">
                                    <i class="ri-add-line"></i>
                                </span>
                            </div>
                            <div class="accordion__content">
                                <p><?= $faq['answer']; ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>

            </div> <!-- product_button---------- -->
            <div class="produt-button">
                <a href="#" class="btn">Load More Reviews</a>
            </div>
        </div>
        </div>
    </section>

    <?php
    // Arrivals products array //

    $arrivals = [
        [
            "image" => "./assets/images/8-shirt.png",
            "title" => "Polo with Contrast Trims",
            "rating" => 4.0,
            "price" => 212,
            "original_price" => 242,
            "discount" => "-20%",
            "link" => "#"
        ],
        [
            "image" => "./assets/images/9-shirt.png",
            "title" => "Gradient Graphic T-shirt",
            "rating" => 3.5,
            "price" => 145,
            "original_price" => null,
            "discount" => null,
            "link" => "#"
        ],
        [
            "image" => "./assets/images/10-shirt.png",
            "title" => "Polo with Tipping Details",
            "rating" => 4.5,
            "price" => 180,
            "original_price" => null,
            "discount" => null,
            "link" => "#"
        ],
        [
            "image" => "./assets/images/11-shirt.png",
            "title" => "Black Striped T-shirt",
            "rating" => 5.0,
            "price" => 120,
            "original_price" => 150,
            "discount" => "-30%",
            "link" => "#"
        ]
    ];
    ?>

    <section class="Arrivals">
        <div class="container">
            <div class="arriavals-two">
                <div class="Arrivals-text">
                    <h2>You might also like</h2>
                </div>

                <!-- Owl Carousel Section for Arrivals -->
                <div class="owl-carousel Arrivals-slider">
                    <?php foreach ($arrivals as $product) { ?>
                        <div class="shirt-box">
                            <a href="<?= $product['link']; ?>"><img src="<?= $product['image']; ?>"></a>
                            <h5><?= $product['title']; ?></h5>
                            <div class="rating">
                                <?php
                                $fullStars = floor($product['rating']);
                                for ($i = 0; $i < $fullStars; $i++) {
                                    echo '<span class="fa fa-star checked"></span>';
                                }
                                if ($product['rating'] - $fullStars > 0) {
                                    echo '<span class="fa fa-star-half-o checked"></span>';
                                }
                                ?>
                                <span><?= $product['rating']; ?>/5</span>
                            </div>
                            <h4>
                                $<?= $product['price']; ?>
                                <?php if ($product['original_price']) { ?>
                                    <span class="line">$<?= $product['original_price']; ?></span>
                                <?php } ?>
                                <?php if ($product['discount']) { ?>
                                    <span class="red"><?= $product['discount']; ?></span>
                                <?php } ?>
                            </h4>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ----newsletter----  -->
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

</body>

</html>