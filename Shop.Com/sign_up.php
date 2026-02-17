<?php
session_start();
include('./inc/function.php');
?>

<!DOCTYPE html>
<html lang="en">

<?php
headLinks()
?>

<body class="head-top">

    <!-- function code  -->
    <?php
    loadHeader()
    ?>
    <!-- ---------- -->

        <div class="sign_form">
            <div class="form-bg"><a href="#"><img src="./assets/images/SHOP.CO.png"></a></div>
            <form action="sign_save.php" method="POST">
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" name="name" required>
                </div>
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="sign_up">Sign Up Now</button>
            </form>
        </div>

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