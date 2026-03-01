<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>About Us - Shringar Jewellers</title>
  <style>
    body {
      margin: 0;
      font-family: 'Georgia', serif;
      background: #fff8f0;
      color: #333;
    }
    
    section {
      padding: 60px 40px;
      max-width: 1200px;
      margin: auto;
    }
    h2 {
      font-size: 36px;
      text-align: center;
      margin-bottom: 20px;
    }
    p {
      font-size: 18px;
      line-height: 1.7;
      text-align: center;
      max-width: 800px;
      margin: 0 auto 40px;
    }
    .about-page {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 40px;
    }
    .about-page img {
      flex: 1;
      max-width: 500px;
      width: 100%;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .about-text {
      flex: 1;
      min-width: 300px;
    }
    footer {
      background: #2c2c2c;
      color: #fff;
      text-align: center;
      padding: 20px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <?php include("header.php"); ?>
    <!-- Page 1: Our Story -->
  <section>
    <h2>Our Story</h2>
    <div class="about-page">
      <div class="about-text">
        <p>
          Shringar Jewellers was born from a passion for timeless beauty and fine craftsmanship.
          For over two decades, we have been crafting jewellery that celebrates life’s special moments —
          from delicate everyday pieces to luxurious bridal collections.
        </p>
        <p>
          Our expert artisans combine heritage techniques with modern trends to bring you
          designs that are elegant, authentic, and truly unique.
        </p>
      </div>
      <img src="https://mir-s3-cdn-cf.behance.net/project_modules/fs/721fb286811751.5da54b39b5c68.jpg" alt="Jewellery Crafting">
    </div>
  </section>

  <!-- Page 2: Why Choose Shringar -->
  <section style="background: #fff;">
    <h2>Why Choose Shringar</h2>
    <div class="about-page">
      <img src="https://cdn.lovin.co/wp-content/uploads/sites/19/2023/05/26131514/Tanishq-002_FIV-scaled.jpg" alt="Shringar Quality">
      <div class="about-text">
        <p>
          Every Shringar piece comes with a promise of quality, authenticity and trust.
          We provide certified jewellery, lifetime buyback options, and a personalized shopping experience
          that makes every visit memorable.
        </p>
        <p>
          From gold and diamonds to precious gemstones — find your perfect match with Shringar.
          Celebrate your milestones with us, because every story deserves to shine.
        </p>
      </div>
    </div>
  </section>

  
   <?php include 'footer.php'; ?>
  
</body>
</html>
