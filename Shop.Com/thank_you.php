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
    <div class="tocontainer">
        <!-- <div class="main-thank_you">
        <p>Thank you for the chocolate for event or day.</p>
    </div> -->

        <div class="thank-you">
            <h1>Thank you for your orders</h1>
        </div>

        <div class="order-details">
            <div>
                <p>Order number:<br>123456</p>
            </div>
            <div>
                <p>Date:<br>2025-04-03</p>
            </div>
            <div>
                <p>Total:<br>$59.99</p>
            </div>
            <div>
                <p>Payment method:<br>Credit Card</p>
            </div>
        </div>

        <div class="last-para">
            <p>Pay with cash upon delivery.</p>
        </div>
    </div>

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