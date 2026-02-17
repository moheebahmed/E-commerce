<?php
    // <!--  session  -->
session_start();
include('./inc/function.php');
?>
<!DOCTYPE html>
<html lang="en">

    <!-- // header  -->
<?php
headLinks()
?>

<body>

    <!-- function code  -->
    <?php
    loadHeader()
    ?>

    <div class="main class">
        <form action="product_save.php" method="POST" enctype="multipart/form-data" class="myform">
            <h2>Product Form</h2>

            <label for="product_name">Product Name:</label>
            <input type="text" name="product_name" class="product" id="product_name" required>

            <label for="product_img">Product Image </label>
            <input name="product_img" type="file" class="product" id="product_img" required>

            <label for="price">Price:</label>
            <input type="text" name="price" class="product" id="price" required>

            <div class="colors">
                <label>Select Colors</label>
                <div class="change-color">
                    <label>
                        <input type="radio" name="color" value="Black" required>
                        <span class="color Black"></span>
                    </label>
                    <label>
                        <input type="radio" name="color" value="green" required>
                        <span class="color green"></span>
                    </label>
                    <label>
                        <input type="radio" name="color" value="navy" required>
                        <span class="color navy"></span>
                    </label>
                </div>
            </div>

            <label for="product_images[]">Gallery Images:</label>
            <input name="product_images[]" type="file" class="product" id="product_images[]" required>

            <input name="product_images[]" type="file" class="product" id="product_images[]" required>

            <input name="product_images[]" type="file" class="product" id="product_images[]" required>

            <input name="product_images[]" type="file" class="product" id="product_images[]" required>

            <button type="submit" value="Validate!">Submit</button>
        </form>
    </div>

    <!-- --footer----- -->
    <?php footer() ?>

    <!-- ---jqueryLink---- -->
    <?php jqueryLink() ?>
    <!-- ------- -->

</body>

</html>