<?php
session_start();
include('./inc/function.php');

$conn = db_connection();

$email = $_POST['email'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$company = $_POST['company'];
$address = $_POST['address'];
$city = $_POST['city'];
$apartment = $_POST['apartment'];
$country = $_POST['country'];
$state = $_POST['state'];
$zip = $_POST['zip'];
$phone = $_POST['phone'];


$sql = "INSERT INTO shop (email, first_name, last_name, company, address, apartment, city, country, state, zip, phone)
        VALUES ('$email', '$first_name', '$last_name', '$company', '$address', '$apartment', '$city', '$country', '$state', '$zip',  '$phone')";


if ($conn->query($sql) === TRUE) {
    // echo "form sumbit successfully!";
    unset($_SESSION['cart']);
    header("Location: thank_you.php?order=$order_number");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
