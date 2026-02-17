<?php
session_start();
include('./inc/function.php');

$conn = db_connection();

$product_name = $_POST['product_name'];
$price = $_POST['price'];

$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$product_img = basename($_FILES['product_img']['name']);
$target_file = $target_dir . $product_img;

if (move_uploaded_file($_FILES["product_img"]["tmp_name"], $target_file)) {
}

// first query //
$sql = "INSERT INTO products (product_name, product_img, price) 
    VALUES ('$product_name', '$product_img', '$price')";


$slider_images = [];

if (!empty($_FILES['product_images']['name'][0])) {
    foreach ($_FILES['product_images']['name'] as $key => $name) {
        $tmpFilePath = $_FILES['product_images']['tmp_name'][$key];
        $newFilePath = $target_dir . basename($name);

        if (move_uploaded_file($tmpFilePath, $newFilePath)) {
            $slider_images[] = $newFilePath;
        }
    }
}

// THIS SIDE CONDITIONAL OF ALL IMAGE INPUT //

$slider_images_dt = json_encode($slider_images);

if (mysqli_query($conn, $sql)) {
    $product_id = mysqli_insert_id($conn);

    $sql_product_images = "INSERT INTO slider_images (product_id, product_images) 
        VALUES ('$product_id', '$slider_images_dt')";

    mysqli_query($conn, $sql_product_images);

    $_SESSION["message"] = "<div class='green'>Product added successfully!</div>";
    header("Location: admin_table.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}


mysqli_close($conn);
