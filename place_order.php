<?php
include 'db.php'; // your database connection

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$jewellery_type = $_POST['jewellery_type'];
$quantity = $_POST['quantity'];
$message = $_POST['message'];

$sql = "INSERT INTO orders (fullname, email, phone, jewellery_type, quantity, message) 
        VALUES ('$fullname', '$email', '$phone', '$jewellery_type', '$quantity', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "Order inquiry placed successfully!";
    // You can redirect to a thank you page
} else {
    echo "Error: " . $conn->error;
}
?>
