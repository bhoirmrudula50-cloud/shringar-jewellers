<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order = [
        'Order ID' => $_POST['order_id'],
        'Product' => $_POST['product'],
        'Total Price' => $_POST['price'],
        'Name' => $_POST['name'],
        'Email' => $_POST['email'],
        'Phone' => $_POST['phone'],
        'Address' => $_POST['address'],
        'Payment' => $_POST['payment'],
        'Date' => date("Y-m-d H:i:s")
    ];

    $line = implode(" | ", $order) . "\n";
    file_put_contents("orders.txt", $line, FILE_APPEND);
}
?>

<?php
$orderid = isset($_GET['orderid']) ? htmlspecialchars($_GET['orderid']) : 'Unknown';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Thank You | Shringar</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Playfair Display', serif;
      background: linear-gradient(135deg, #fdfcfb, #e2d1c3);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      color: #333;
    }
    nav {
      background: #2c2c2c;
      padding: 20px;
      text-align: center;
    }
    nav a {
      color: #fff;
      text-decoration: none;
      margin: 0 15px;
      font-family: 'Cinzel', serif;
      font-size: 18px;
    }
    nav a:hover {
      text-decoration: underline;
    }
    .box {
      background: #fff;
      padding: 50px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      max-width: 500px;
      margin: 60px auto;
      text-align: center;
      animation: fadeIn 0.7s ease-in-out;
    }
    h1 {
      color: #28a745;
      margin-bottom: 10px;
    }
    p {
      margin: 10px 0;
      font-size: 18px;
    }
    .order-id {
      background: #fef7e0;
      border-left: 4px solid gold;
      display: inline-block;
      padding: 10px 20px;
      border-radius: 8px;
      margin: 20px 0;
    }
    a.button {
      display: inline-block;
      background: gold;
      color: #000;
      padding: 12px 25px;
      border-radius: 30px;
      text-decoration: none;
      transition: all 0.3s;
      font-weight: bold;
    }
    a.button:hover {
      background: #ffd700;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>

<nav>
  <a href="products.php">Home</a>
  <a href="products.php">Products</a>
  <a href="contact.php">Contact</a>
</nav>

<div class="box">
  <h1>Thank You!</h1>
  <p>Your order has been placed successfully.</p>
  <div class="order-id"><strong>Order ID:</strong> <?= $orderid ?></div>
  <p>We appreciate your trust in Shringar. Our team will reach out soon!</p>
  <a href="products.php" class="button">Continue Shopping</a>
</div>

</body>
</html>
