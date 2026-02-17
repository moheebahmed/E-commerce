<?php

function admin_url()
{
    return __DIR__ . '/../';
}

// -------header_function------- //

function loadHeader()
{
    include(admin_url() . 'layouts/header.php');
}

// -------footer_function ------- //

function footer()
{
    include(admin_url() . 'layouts/footer.php');
}

// -------session_message------- //

function sessionMessage()
{
    if (isset($_SESSION["message"])) {
        echo $_SESSION["message"];
    };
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


// -------product_delete-------query //

function productDeleteQuery()
{
    $conn = db_connection();
    $product_id = $_GET['id'];

    $sql = "DELETE FROM products WHERE id = $product_id";

    if (mysqli_query($conn, $sql)) {

        $_SESSION["message"] = "<div class='red'>Product deleted successfully!</div>";
        header("Location: admin_table.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// -------product_update-------query //

function productUpdateQuery()
{
    $conn = db_connection();
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];

    // if ($_FILES['product_img']['name'] != '') {
    $target_dir = "uploads/";
    $product_img = basename($_FILES['product_img']['name']);
    $target_file = $target_dir . $product_img;

    if (move_uploaded_file($_FILES["product_img"]["tmp_name"], $target_file)) {
        $sql = "UPDATE products SET product_name = '$product_name', product_img = '$product_img', price = '$price' WHERE id = $product_id";
    }
    // } else {
    $sql = "UPDATE products SET product_name = '$product_name', price = '$price' WHERE id = $product_id";
    // }

    if (mysqli_query($conn, $sql)) {
        $_SESSION["message"] = "<div class='green'>Product updated successfully!</div>";
        header("Location: admin_table.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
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
    <link rel="stylesheet" href="./assets/css/font.css">
    <link rel="stylesheet" href="./assets/css/responsive.css">
    <link rel="icon" type="image/x-icon" href="./assets/images/12.png">
 <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
        <link rel="stylesheet" href="https://jqueryvalidation.org/files/demo/site-demos.css">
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
    <script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
    <!-- validate cdn  -->
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script> 
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
    <script src="./assets/js/custom.js"></script>
    <script src="./assets/js/owl.js"></script>
    <script src="./assets/js/slick.js"></script>
    <script src="./assets/js/validate.js"></script>';
}
