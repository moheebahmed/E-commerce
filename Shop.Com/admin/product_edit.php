<?php
session_start();
include('./inc/function.php');

$conn = db_connection();

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<?php
headLinks()
?>

<body class="second">

    <!-- function code  -->
    <?php
    loadHeader()
    ?>
    <!-- ---------- -->

    <div class="main class">
        <form action="product_update.php" method="POST" enctype="multipart/form-data">
            <h2>Edit Product</h2>

            <input type="hidden" name="product_id" value="<?= $row['id']; ?>">

            <label>Product Name:</label>
            <input type="text" name="product_name" value="<?= $row['product_name']; ?>" required>

            <label>Product Image:</label>
            <input name="product_img" type="file">

            <label>Price:</label>
            <input type="text" name="price" value="<?= $row['price']; ?>" required>

            <button type="submit">Update</button>
        </form>
    </div>


    <?php footer() ?>

    <?php jqueryLink()  ?>
    <!-- ------- -->

    <!-- <a href="#" class="back-to-top" id="backToTopBtn" style="display: inline;">
    <span class="arrow">↑</span>
</a> -->

</body>

</html>