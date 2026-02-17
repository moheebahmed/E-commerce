<?php

function admin_url()
{
    return __DIR__ . '/../';
}

// -------header in function ------- //
function loadHeader()
{
    include(admin_url() . 'layouts/header.php');
}

// -------footer in function ------- //
function footer()
{
    include(admin_url() . 'layouts/footer.php');
}

// -------db_connection------- //

function db_connection()
{
    $server = "localhost";
    $username = "root";
    $password = "";
    $dbname = "shop_e_commerce";

    $conn = mysqli_connect($server, $username, $password, $dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    return $conn;
}

// ------cart remove item------- //
function cartRemove()
{
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
    }

    if (isset($_GET['clear'])) {
        unset($_SESSION['cart']);
    }

    header("Location: product-cart.php");
    exit();
}

// ---destroy clear_item---- //
function clearCart()
{
    unset($_SESSION['cart']);
    session_destroy();
    header("Location: check_out.php");
    exit;
}


// banner code this code show in index.php for convert to function code //
function bannerCode($banners, $counters)
{
?>
    <section class="banner">
        <div class="container">
            <div class="owl-carousel owl-theme banner-slider">
                <?php foreach ($banners as $banner) { ?>
                    <div class="banner-text">
                        <h1><?= $banner['title']; ?></h1>
                        <p><?= $banner['description']; ?></p>
                        <a href="<?= $banner['link']; ?>" class="btn"><?= $banner['button_text']; ?></a>
                    </div>
                <?php } ?>
            </div>

            <div class="counters-main-box">
                <?php foreach ($counters as $counter) { ?>
                    <div class="counter-box">
                        <h3 data-target="<?= $counter['target']; ?>">0+</h3>
                        <p><?= $counter['label']; ?></p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
<?php
}

// marquee code this code show in index.php for convert to function code //
function renderMarqueeSection($marquee_items)
{
?>

    <?php foreach ($marquee_items as $item) { ?>
        <div class="item">
            <a href="<?= $item['link']; ?>">
                <img src="<?= $item['image']; ?>">
            </a>
        </div>
    <?php } ?>

<?php
}
// Arrivals function this code show in index.php for convert to function code //
function renderNewArrivalsSection($products)
{
?>

    <?php foreach ($products as $product) { ?>
        <div class="shirt-box">
            <a href="product-detail.php?id=<?= $product['id'] ?>">
                <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
            </a>
            <h5><?= $product['name'] ?></h5>
            <div class="rating">
                <?php
                for ($i = 1; $i <= 5; $i++) {
                    if ($i <= floor($product['rating'])) {
                        echo '<span class="fa fa-star checked"></span>';
                    } else {
                        echo '<span class="fa fa-star"></span>';
                    }
                }
                ?>
                <span><?= $product['rating'] ?>/5</span>
            </div>
            <h4>
                <?= $product['price'] ?>
                <?php if (isset($product['old_price'])) { ?>
                    <span class="line"><?= $product['old_price'] ?></span>
                    <span class="red"><?= $product['discount'] ?></span>
                <?php } ?>
            </h4>
        </div>
    <?php } ?>

<?php
}
// top_selling function this code show in index.php for convert to function code //
function renderTopSellingSection($top_selling)
{
?>

    <?php foreach ($top_selling as $item) { ?>
        <div class="shirt-box">
            <a href="product-detail.php?id=<?= $item['id'] ?>">
                <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>"></a>
            <h5><?= $item['name'] ?></h5>
            <div class="rating">
                <?php for ($i = 1; $i <= 5; $i++) {
                    if ($i <= floor($item['rating'])) {
                        echo '<span class="fa fa-star checked"></span>';
                    } else {
                        echo '<span class="fa fa-star"></span>';
                    }
                } ?>
                <span><?= $item['rating'] ?>/5</span>
            </div>
            <h4>
                <?= $item['price'] ?>
                <?php if (isset($item['old_price'])) { ?>
                    <span class="line"><?= $item['old_price'] ?></span>
                    <span class="red"><?= $item['discount'] ?></span>
                <?php } ?>
            </h4>
        </div>
    <?php } ?>

<?php
}

// gym function code this code show in index.php for convert to function code //
function renderDressStylesSection($dress_styles)
{
?>

    <?php foreach ($dress_styles as $style) { ?>
        <div class="item">
            <img src="<?= $style['image']; ?>" alt="<?= $style['title']; ?>">
            <span><?= $style['title']; ?></span>
        </div>
    <?php } ?>


<?php
}

// review slide code---this code show in index.php for convert to function code //
function renderReviewsSection($reviews)
{
?>
    <?php foreach ($reviews as $review) { ?>
        <div class="custom-box">
            <div class="rating">
                <?php for ($i = 0; $i < $review['rating']; $i++) { ?>
                    <span class="fa fa-star checked"></span>
                <?php } ?>
            </div>
            <div class="check">
                <h5><?= $review['name']; ?></h5><img src="<?= $review['image']; ?>">
            </div>
            <p><?= $review['text']; ?></p>
        </div>
    <?php } ?>
<?php
}




// -------head_links ------- //

function headLinks()
{
    echo '<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/font.css"><link rel="stylesheet" href="./assets/css/responsive.css">
    <link rel="icon" type="image/x-icon" href="./assets/images/12.png">
 <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
</head>';
}

// -------jquery_links------- //

function jqueryLink()
{
    echo '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="./assets/js/custom.js"></script>
    <script src="./assets/js/owl.js"></script>
    <script src="./assets/js/slick.js"></script>';
}
