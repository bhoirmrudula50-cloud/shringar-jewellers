<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Men's Jewellery Collection | Shringar Jewellers</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: #fffafc;
    }

    .men-heading {
      text-align: center;
      padding: 60px 20px 30px;
      background: linear-gradient(to right, #d8bfd8, #ffe6f0);
      color: #4b004b;
    }

    .men-heading h2 {
      font-size: 42px;
      margin-bottom: 10px;
      font-family: 'Playfair Display', serif;
    }

    .men-heading p {
      font-size: 18px;
      font-style: italic;
      color: #5c005c;
    }

    .product-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      padding: 40px 20px;
      max-width: 1200px;
      margin: auto;
    }

    .product-card {
      background: #ffffff;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      width: calc(25% - 30px);
      overflow: hidden;
      text-align: center;
      transition: transform 0.3s;
    }

    .product-card:hover {
      transform: scale(1.03);
    }

    .product-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }

    .product-card h3 {
      margin: 15px 0 5px;
      font-size: 20px;
      color: #3a003a;
    }

    .product-card p {
      color: #555;
      font-size: 16px;
      padding: 0 10px;
    }

    .order-btn {
      display: inline-block;
      margin: 15px 0 20px;
      padding: 10px 25px;
      background-color: #8b004b;
      color: #fff;
      border: none;
      border-radius: 25px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
      text-decoration: none;
    }

    .order-btn:hover {
      background-color: #5a0035;
    }
  </style>
</head>
<body>
<!-- Men Jewellery Heading -->
<section style="text-align: center; padding: 60px 20px; background-color: #f7f5f2;">
  <h2 style="font-size: 42px; font-weight: bold; color: #2d2d2d; font-family: 'Georgia', serif; margin-bottom: 10px;">
    Men’s Premium Collection
  </h2>
  <p style="font-size: 18px; color: #555; font-family: 'Arial', sans-serif; max-width: 600px; margin: 0 auto;">
    Bold. Timeless. Elegant. Discover jewellery that defines masculine sophistication with Shringar’s exclusive men’s range.
  </p>
</section>

  <div class="product-container">

    <div class="product-card">
      <img src="https://i.pinimg.com/736x/fe/ca/d0/fecad08f2d61e2e60b2fd3d52e035704--mens-signet-rings-mens-gold-rings.jpg" alt="Men's Ring">
      <h3>Gold Ring</h3>
      <p><strong>₹15,999</strong></p>
      <a href="process_order.php?item=men-ring" class="order-btn">Order Now</a>
    </div>

    <div class="product-card">
      <img src="https://5.imimg.com/data5/ECOM/Default/2023/12/369004198/PX/RV/GK/11885699/ch-003-3-1000x1000.jpg" alt="Men's Chain">
      <h3>Classic Gold Chain</h3>
      <p><strong>₹18,999</strong></p>
      <a href="process_order.php?item=men-chain" class="order-btn">Order Now</a>
    </div>

    <div class="product-card">
      <img src="https://i.etsystatic.com/9884258/r/il/8d581a/1652616563/il_fullxfull.1652616563_4tpk.jpg" alt="Men's Bracelet">
      <h3>Stylish Bracelet</h3>
      <p><strong>₹19,999</strong></p>
      <a href="process_order.php?item=men-bracelet" class="order-btn">Order Now</a>
    </div>

    <div class="product-card">
      <img src="https://i.pinimg.com/originals/3e/41/30/3e4130c9f91c22a0f02dd0807bc36731.jpg" alt="Men's Bracelet">
      <h3>Chain</h3>
      <p><strong>₹24,999</strong></p>
      <a href="process_order.php?item=men-bracelet" class="order-btn">Order Now</a>
    </div>

    <div class="product-card">
      <img src="https://i.pinimg.com/originals/73/80/8f/73808fa246378d2cdadaf1acd4ff098e.jpg" alt="Men's Bracelet">
      <h3>Ring</h3>
      <p><strong>₹10,999</strong></p>
      <a href="process_order.php?item=men-bracelet" class="order-btn">Order Now</a>
    </div>

    <div class="product-card">
      <img src="https://tse3.mm.bing.net/th/id/OIP.NwF28KLThvnaTvWdFrWYeQHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Men's Bracelet">
      <h3>Men Ring</h3>
      <p><strong>₹13,999</strong></p>
      <a href="process_order.php?item=men-bracelet" class="order-btn">Order Now</a>
    </div>

    <div class="product-card">
      <img src="https://www.totaram.com/media/catalog/product/cache/1/image/600x504/9df78eab33525d08d6e5fb8d27136e95/g/b/gbr3340.jpg" alt="Men's Bracelet">
      <h3>Stylish Bracelet</h3>
      <p><strong>₹12,999</strong></p>
      <a href="process_order.php?item=men-bracelet" class="order-btn">Order Now</a>
    </div>
    <div class="product-card">
      <img src="https://tse2.mm.bing.net/th/id/OIP.0mltcGQ5o5FBJyfTrqtiTgHaHa?w=1080&h=1080&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Men's Bracelet">
      <h3>Stylish Bracelet</h3>
      <p><strong>₹11,999</strong></p>
      <a href="process_order.php?item=men-bracelet" class="order-btn">Order Now</a>
    </div>
    <div class="product-card">
      <img src="https://tse3.mm.bing.net/th/id/OIP.NPWiA81H1SBGWCA3lp0IsgAAAA?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Men's Bracelet">
      <h3>Stylish Bracelet</h3>
      <p><strong>₹16,000</strong></p>
      <a href="process_order.php?item=men-bracelet" class="order-btn">Order Now</a>
    </div>

    <?php include 'footer.php'; ?>
  </div>
</body>
</html>
