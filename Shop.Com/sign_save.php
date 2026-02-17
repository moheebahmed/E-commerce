<?php
session_start();
include('./inc/function.php');

$conn = db_connection();

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO sign_up (name, email, password) VALUES ('$email', '$name', '$password')";

if ($conn->query($sql) === TRUE) {
    // echo "form sumbit successfully!";
    unset($_SESSION['cart']);
    header("Location: sign_up.php?order=$order_number");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
