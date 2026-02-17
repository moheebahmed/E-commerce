<?php
session_start();

include('./inc/function.php');

$cart_products = $_SESSION['cart'] ?? [];
$subtotal = 0;
$discount_percentage = 20;
$delivery_fee = 15;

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

    <section class="check-out">
        <div class="container">
            <div class="checkout-container">
                <form action="checkout_save.php" method="POST">
                    <div class="checkout-left">
                        <h3>Contact Information</h3>

                        <textarea name="product_details" style="display: none;"><?php echo $product_details; ?></textarea>
                        <input type="email" name="email" placeholder="Email" required>
                        <div class="top">
                            <h3>Shipping Address</h3>
                        </div>
                        <div class="name-fields">
                            <input type="text" name="first_name" placeholder="First Name" required>
                            <input type="text" name="last_name" placeholder="Last Name" required>
                        </div>
                        <input type="text" name="company" placeholder="Company (optional)">
                        <input type="text" name="address" placeholder="Address" required>
                        <input type="text" name="apartment" placeholder="Apartment, suite, etc. (optional)">
                        <input type="text" name="city" placeholder="City" required>

                        <div class="address-fields">
                            <select name="country" required>
                                <option value="Pakistan">Pakistan</option>
                                <option value="Germany">Germany</option>
                                <option value="UK">United Kingdom</option>
                                <option value="Canada">Canada</option>
                            </select>
                            <select name="state" required>
                                <option value="Sindh">Sindh</option>
                                <option value="Berlin">Berlin</option>
                                <option value="London">London</option>
                                <option value="Toronto">Toronto</option>
                            </select>
                            <input type="text" name="zip" placeholder="ZIP Code" required>
                        </div>
                        <input type="tel" name="phone" placeholder="Phone (optional)">
                        <div class="align">
                            <button class="continue-btn" type="submit">Check in</button>
                        </div>

                    </div>
                    <div class="checkout-right">
                        <table>
                            <thead>
                                <?php if (!empty($cart_products)): ?>
                                    <tr>
                                        <th style="color: #007bff;">Products</th>
                                        <th style="padding: 0 15px 0 20px;color: #28a745;">$Price</th>
                                        <th style="color: #17a2b8; padding: 0 10px;">Quantity</th>
                                        <th style="text-align: right; color: #ffc107;">Total</th>

                                    </tr>
                            </thead>
                            <tbody>

                                <?php foreach ($cart_products as $product): ?>
                                    <tr>
                                        <td>
                                            <img src="<?= $product['image'] ?>" class="product-image" alt="<?= $product['name'] ?>" />
                                        </td>
                                        <td style="padding: 0 25px;"><?= $product['price'] ?></td>
                                        <td style="padding: 0 37px;"><?= $product['quantity'] ?></td>
                                        <td style="text-align: right;">
                                            <?= '$' . ((int)str_replace('$', '', $product['price']) * $product['quantity']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <tr>
                                    <th style="color: #ffc107;">Subtotal</th>
                                    <td colspan="3" style="text-align: right;">$<?= $subtotal ?></td>
                                </tr>
                                <tr>
                                    <th>Discount (-<?= $discount_percentage ?>%)</th>
                                    <td colspan="3" style="color:red; text-align: right;">-$<?= $discount_amount ?></td>
                                </tr>
                                <tr>
                                    <th>Delivery Fee</th>
                                    <td colspan="3" style="text-align: right;">$<?= $delivery_fee ?></td>
                                </tr>
                                <tr>
                                    <th style="color: #ffc107;">Total</th>
                                    <td colspan="3" style="text-align: right;">$<?= $total ?></td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: red; padding: 012% 0 7%; font-size: 30px;">
                                        You cart is empty
                                    </td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                        <div class="one_front">
                            <a href="clear_cart.php" class="clear">Clear Cart</a>
                        </div>
                    </div>
                </form>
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

</body>

</html>