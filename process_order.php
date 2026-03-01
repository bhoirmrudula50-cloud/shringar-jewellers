<?php
$product = isset($_GET['product']) ? htmlspecialchars($_GET['product']) : 'Gold Necklace Set';
$price = isset($_GET['price']) ? (float)$_GET['price'] : 35000;

// Calculations
$tax = round($price * 0.05); // 5% tax
$shipping = 300; // Flat shipping
$total = $price + $tax + $shipping;

$orderId = 'SJ' . rand(100000, 999999); // Random Order ID
$orderDate = date("d M Y");
$deliveryDate = date("d M Y", strtotime("+5 days"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Checkout | Shringar Jewellers</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Playfair Display', serif;
      background: #fff8f0;
      color: #333;
    }
    header {
      background:#2c2c2c;
      color: #fff;
      padding: 20px 40px;
      text-align: center;
      font-family: 'Cinzel', serif;
    }
    .order-container {
      max-width: 800px;
      background: #fff;
      padding: 40px;
      margin: 40px auto;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    h1 {
      text-align: center;
      margin-bottom: 10px;
      font-family: 'Cinzel', serif;
    }
    .secure {
      text-align: center;
      color: #008000;
      margin-bottom: 30px;
    }
    .order-summary {
      background: #fef7e0;
      border: 2px solid gold;
      padding: 20px;
      margin-bottom: 30px;
      border-radius: 8px;
    }
    .order-summary table {
      width: 100%;
      border-collapse: collapse;
    }
    .order-summary th, .order-summary td {
      text-align: left;
      padding: 12px;
    }
    .order-summary tr:nth-child(even) {
      background: #f9f9f9;
    }
    .order-summary tfoot td {
      font-weight: bold;
    }
    label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
    }
    input, select, textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 16px;
    }
    button {
      background: linear-gradient(90deg, gold, #f7c600);
      color: #000;
      border: none;
      padding: 15px 30px;
      font-size: 16px;
      border-radius: 30px;
      cursor: pointer;
      width: 100%;
      transition: all 0.3s;
    }
    button:hover {
      background: linear-gradient(90deg, #ffd700, gold);
      transform: scale(1.02);
    }
    .logo {
      display: block;
      margin: 0 auto 20px;
      width: 80px;
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="order-container">
  <h1>Secure Checkout</h1>
  <p class="secure">Your payment is 100% secure</p>

  <img src="https://static.vecteezy.com/system/resources/previews/011/144/540/original/jewelry-ring-abstract-logo-template-design-with-luxury-diamonds-or-gems-isolated-on-black-and-white-background-logo-can-be-for-jewelry-brands-and-signs-free-vector.jpg" alt="Shringar Logo" class="logo">

  

  <form action="thank_u.php" method="post">
    <input type="hidden" name="product" value="<?= $product ?>">
    <input type="hidden" name="price" value="<?= $total ?>">
    <input type="hidden" name="order_id" value="<?= $orderId ?>">

    <label for="name">Full Name</label>
    <input type="text" name="name" id="name" placeholder="Your Full Name" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" placeholder="your@email.com" required>

    <label for="phone">Phone Number</label>
    <input type="tel" name="phone" id="phone" placeholder="Your Mobile Number" required>

    <label for="address">Delivery Address</label>
    <textarea name="address" id="address" rows="4" placeholder="Complete Delivery Address" required></textarea>

    <label for="payment">Payment Method</label>
    <select name="payment" id="payment" required>
      <option value="">Select Payment Method</option>
      <option value="cod">Cash on Delivery</option>
      <option value="online">Online Payment</option>
    </select>

    <button type="submit">Place Secure Order</button>
  </form>
</div>

</body>
</html>
