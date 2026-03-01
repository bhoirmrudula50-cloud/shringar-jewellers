<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = "SJ" . rand(100000, 999999);
    $product = $_POST['product'];
    $price = $_POST['price'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment = $_POST['payment'];
    $date = date("Y-m-d H:i:s");

    // 1. Save to MySQL
    $sql = "INSERT INTO orders (order_id, product, price, name, email, phone, address, payment, date)
            VALUES ('$order_id', '$product', '$price', '$name', '$email', '$phone', '$address', '$payment', '$date')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Thank you for your order!</h2>";
    } else {
        echo "Error: " . $conn->error;
    }

    // 2. Save to file as backup
    $data = "$order_id | $product | $price | $name | $email | $phone | $address | $payment | $date\n";
    file_put_contents("order.txt", $data, FILE_APPEND);
}
?>
