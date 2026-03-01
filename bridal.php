<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shringar Bridal Collection</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #fff7f5;
      color: #333;
    }

    .bridal-header {
      background: linear-gradient(to right, #7e0049, #ff8da1);
      color: white;
      text-align: center;
      padding: 50px 20px;
    }

    .bridal-header h1 {
      font-size: 48px;
      margin: 0;
      font-weight: bold;
    }

    .bridal-header p {
      font-size: 20px;
      margin-top: 10px;
      font-style: italic;
    }

    .product-section {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      padding: 50px 20px;
    }

    .product-card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 280px;
      text-align: center;
      padding: 20px;
      transition: transform 0.3s;
    }

    .product-card:hover {
      transform: scale(1.05);
    }

    .product-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 8px;
    }

    .product-card h3 {
      margin: 15px 0 5px;
      font-size: 20px;
      color: #7e0049;
    }

    .product-card p {
      margin: 0 0 10px;
      font-size: 16px;
    }

    .order-btn {
      display: inline-block;
      padding: 10px 20px;
      background-color: #7e0049;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      margin-top: 10px;
    }

    .order-btn:hover {
      background-color: #a8005e;
    }
  </style>
</head>
<body>

  <div class="bridal-header">
    <h1>Bridal Jewellery Collection</h1>
    <p>"Where Every Bride's Dream Begins with Shringar"</p>
  </div>

  <div class="product-section">
    <div class="product-card">
      <img src="https://shaandaarevents.com/wp-content/uploads/2023/05/WhatsApp-Image-2023-02-02-at-15.15.541.jpeg" alt="Bridal Set">
      <h3>Royal Bridal Set</h3>
      <p><strong>₹75,999</strong></p>
      <p>Intricate gold and pearl combination perfect for your big day.</p>
      <a href="process_order.php?item=bridal-set1" class="order-btn">Order Now</a>
    </div>

    <div class="product-card">
      <img src="https://zevar.com/cdn/shop/products/zevar-jewelry-copy-of-traditional-indian-dulhan-bridal-jewellery-a-must-for-indian-weddings-set-by-zevar-38793605218537.jpg?v=1663228215&width=1445" alt="Bridal Necklace">
      <h3>Gold Bridal Necklace</h3>
      <p><strong>₹48,500</strong></p>
      <p>Classic and graceful design with elegant detailing.</p>
      <a href="process_order.php?item=bridal-necklace" class="order-btn">Order Now</a>
    </div>

    <div class="product-card">
      <img src="https://cdn.shopify.com/s/files/1/1071/5406/products/image_b8d2aac0-95d9-44da-bb64-0b106759f105.jpg?v=1616250166" alt="Bridal Earrings">
      <h3>Gold Bridal Earrings</h3>
      <p><strong>₹22,900</strong></p>
      <p>Statement earrings crafted with traditional beauty.</p>
      <a href="process_order.php?item=bridal-earrings" class="order-btn">Order Now</a>
    </div>

    <div class="product-card">
      <img src="https://cdn0.weddingwire.in/article/3359/original/1280/jpg/69533-gold-choker-necklace-aquamarine-jewellery-small-choker.jpeg" alt="Bridal Choker">
      <h3>Designer Choker</h3>
      <p><strong>₹36,750</strong></p>
      <p>Richly designed choker necklace with modern bridal elegance.</p>
      <a href="process_order.php?item=bridal-choker" class="order-btn">Order Now</a>
    </div>
  </div>

</body>
</html>
<?php include 'footer.php'; ?>
