<?php
session_start();
include('./inc/function.php');
?>

<!DOCTYPE html>
<html lang="en">

<?php
headLinks()
?>

<body class="category page arrival">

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
        </div>
    </section>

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