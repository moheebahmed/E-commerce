<?php
session_start();
include('./inc/function.php');
?>

<?php
$subtotal = 0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $size = $_POST['size'];
    $color = $_POST['color'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id][''] += $quantity;
    } else {
        $_SESSION['cart'][$id] = [
            "id" => $id,
            "name" => $name,
            "price" => $price,
            "image" => $image,
            "color" => $color,
            "size" => $size,
            "quantity" => $quantity
        ];
    }
}

// -------- Cart Calculation -------- //

$cart_products = $_SESSION['cart'] ?? [];

$discount_percentage = 20;
$delivery_fee = 15;
$subtotal = 0;

if (!empty($cart_products)) {
    foreach ($cart_products as $row) {
        $price = (int)str_replace('$', '', $row['price']);
        $subtotal += ($price * $row['quantity']);
    }
    $discount_amount = ($subtotal * $discount_percentage) / 100;
    $total = ($subtotal - $discount_amount) + $delivery_fee;
} else {
    $discount_amount = 0;
    $total = 0;
}

// -------- Make Summary Array -------- //

$order_summary = [
    'subtotal' => $subtotal,
    'discount_percentage' => $discount_percentage,
    'discount_amount' => $discount_amount,
    'delivery_fee' => $delivery_fee,
    'total' => $total
];
?>

<!DOCTYPE html>
<html lang="en">

<?php
headLinks()
?>

<body class="last-cart">

    <!-- function code  -->
    <?php
    loadHeader()
    ?>
    <!-- -------- -->

    <section class="product-cart"> 
        <div class="container">
            <div class="product-nav">
                <a href="index.php">Home<i class="fa-solid fa-chevron-right"></i></a>
                <a href="#" class="active">Cart</a>
            </div>
            <h2>YOUR CART</h2>
            <div class="cart-main-box">
                <div class="cart-under-one">
                    <?php foreach ($cart_products as $row) { ?>
                        <div class="cart-under-box">
                            <img src="<?= $row['image'] ?>" class="unset">
                            <div class="cart-flex">
                                <div class="delete-main-box">
                                    <h5><?= $row['name'] ?></h5>
                                    <div class="delete-box">
                                        <a href="cart-remove.php?id=<?= $row['id'] ?>">
                                            <img src="./assets/images/sa.png">
                                        </a>
                                    </div>
                                </div>
                                <p>Size: <span><?= $row['size'] ?></span></p>
                                <p>Color: <span><?= $row['color'] ?></span></p>
                                <div class="quantity-flex-box">
                                    <h4><?= $row['price'] ?></h4>
                                    <div class="quantity-under">
                                        <div class="quantity">
                                            <button class="minus-two">-</button>
                                            <input type="number" class="num-two" value="<?= $row['quantity'] ?>" min="1" value="1" required>
                                            <button class="plus-two">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="product-quantity-box">
                    <table class="order-summary">
                        <tr>
                            <h4 class="title">Order Summary</h4>
                        </tr>
                        <tr>
                            <td>Subtotal</td>
                            <td class="amount">$<?= $order_summary['subtotal']; ?></td>
                        </tr>
                        <tr>
                            <td>Discount (-<?= $order_summary['discount_percentage']; ?>%)</td>
                            <td class="amount discount">-$<?= $order_summary['discount_amount']; ?></td>
                        </tr>
                        <tr>
                            <td>Delivery Fee</td>
                            <td class="amount">$<?= $order_summary['delivery_fee']; ?></td>
                        </tr>
                        <tr>
                            <td class="total">Total</td>
                            <td class="amount total">$<?= $order_summary['total']; ?></td>
                        </tr>
                    </table>

                    <div class="promo-box-code">
                        <form action="check_out.php">
                            <input type="text" placeholder="Add promo code">
                            <button type="submit">Apply</button>

                    </div>
                    <button class="checkout-btn" type="submit">Go to Checkout →</button>
                    </form>
                </div>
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
                            <img src="./assets/images/envlp.png">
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