<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Shringar - Where beauty meets Grace.</title>
   <link href="https://i.pinimg.com/originals/12/56/bf/1256bfbff4e9dd8823145013e140510f.jpg" rel="stylesheet">
   <style>
    body {
      margin: 0;
      font-family: 'Georgia', serif;
      color: #333;
      background: #fff8f0;
    }
    header {
      background:rgb(246, 225, 134);
      color: #fff;
      padding: 5px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 {
      font-family: 'Times New Roman', serif;
      font-weight: normal;
    }
    nav a {
      color:  #d4af37;
      text-decoration: none;
      margin-left: 20px;
      font-size: 16px;
    }
    nav a:hover {
  color: #fff8dc; /* light gold/ivory on hover */
  }
    /* Slider */
    .slider {
      position: relative;
      height: 700px;
      overflow: hidden;
    }
    .slide {
      position: absolute;
      width: 100%;
      height: 100%;
      background-size: cover;
      background-position: center;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }
    .slide.active {
      opacity: 1;
    }
    .slide-content {
      position: absolute;
      bottom: 40px;
      left: 40px;
      background: rgba(0,0,0,0.5);
      color: #fff;
      padding: 20px 30px;
      font-size: 32px;
      border-radius: 6px;
    }

    section {
      padding: 60px 40px;
      max-width: 1200px;
      margin: auto;
    }
    h3 {
      font-size: 32px;
      text-align: center;
      margin-bottom: 40px;
    }
    p {
      font-size: 18px;
      line-height: 1.6;
      text-align: center;
    }

    .products {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .product {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s;
    }
    .product:hover {
      transform: translateY(-5px);
    }
    .product img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .product h4 {
      margin: 15px 0 5px;
    }
    .product p {
      margin: 0 0 15px;
      font-size: 16px;
    }

    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
    }
    .gallery img {
      width: 100%;
      border-radius: 6px;
      height: 200px;
      object-fit: cover;
      transition: transform 0.3s;
    }
    .gallery img:hover {
      transform: scale(1.05);
    }

    .Reviews {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .Reviews {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      font-style: italic;
    }

    .contact-form {
      max-width: 600px;
      margin: auto;
    }
    .contact-form input, .contact-form textarea {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 16px;
    }
    .contact-form button {
      background: #2c2c2c;
      color: #fff;
      padding: 12px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
    }
    footer {
      background: #2c2c2c;
      color: #fff;
      text-align: center;
      padding: 20px;
      font-size: 14px;
    }
    .categories {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
}

.category {
  text-align: center;
}

.category img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-radius: 6px;
  box-shadow: 0 2px 6px rgba(181, 241, 85, 0.2);
  transition: transform 0.3s;
}

.category img:hover {
  transform: scale(1.05);
}

.category h4 {
  margin-top: 10px;
  font-size: 18px;
}

.trending {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-top: 20px;
}

.trend-item {
  text-align: center;
}

.trend-item img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-radius: 6px;
  box-shadow: 0 2px 6px rgba(121, 160, 47, 0.92);
  transition: transform 0.3s;
}

.trend-item img:hover {
  transform: scale(1.05);
}

.trend-item p {
  margin-top: 10px;
  font-size: 16px;
}
h2, h3 {
  font-family: 'Cinzel', serif; /* or Playfair Display */
  color: #a67c00;  /* gold */
  text-transform: uppercase;
  letter-spacing: 1px;
  position: relative;
  text-align: center; /* optional, if you want centered headings */
}

h2::after, h3::after {
  content: "";
  display: block;
  width: 60px;
  height: 3px;
  background: #a67c00;
  margin: 10px auto 0;
}

h2 {
  font-size: 42px;  /* larger for main heading */
}

h3 {
  font-size: 28px;  /* smaller for subheadings */
}

h2, h3 {
  text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}
.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
img:hover {
  transform: scale(1.05);
}
.product-card img:hover {
  transform: scale(1.05);
  filter: brightness(1.1);
}
.slider {
  position: relative;
  width: 100%;
  height: 90vh;
  overflow: hidden;
}

.slide {
  position: absolute;
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
  opacity: 0;
  transition: opacity 1s ease-in-out;
}

.slide.active {
  opacity: 1;
}

.slide-content {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  color: #fff;
  background: rgba(251, 247, 247, 0);
  padding: 40px;
  border-radius: 10px;
  z-index: 2; /* Make sure content is above slide image */
  pointer-events: auto; 
}

.slide-content h2 {
  font-size: 48px;
  margin-bottom: 20px;
  font-family: 'Cinzel', serif;
}

.slider-btn {
  display: inline-block;
  background: gold;
  color: #000;
  padding: 15px 40px;
  text-decoration: none;
  border-radius: 30px;
  font-weight: bold;
  transition: background 0.3s;
   pointer-events: auto;
}

.slider-btn:hover {
  background: #ffd700;
}

  </style>
</head>
<body>
<?php include('slider.php'); ?>
<section>
  <h2>Shringar Collections</h2>
  <!-- Trending Now -->
  <h3 style="font-size: 28px; margin-top: 60px;">Trending Now</h3>
  <p style="text-align: center; font-size: 20px; margin-bottom: 40px;">Find Your Perfect Match</p>
  <a href="trends.php" style="text-decoration: none; color: inherit;">
  <div class="trending">
    <div class="trend-item">
      <img src="https://us.abbottlyon.com/cdn/shop/files/abbott-lyon-carrie-name-necklace-gold-28649134030914.jpg?crop=center&height=600&v=1724169610&width=600" alt="Trending 1">
      <p>Signature Gold Necklace</p>
    </div>
    <div class="trend-item">
      <img src="https://tse1.explicit.bing.net/th/id/OIP.cA2lMLHginFsHvd-aikWJgHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Trending 2">
      <p>Diamond Engagement Ring</p>
    </div>
    <div class="trend-item">
      <img src="https://choodabazar.com/wp-content/uploads/2023/02/WhatsApp-Image-2023-02-02-at-15.15.542.jpeg" alt="Trending 3">
      <p>Bridal Set</p>
    </div>
    <div class="trend-item">
      <img src="https://mir-s3-cdn-cf.behance.net/project_modules/fs/2f73bb61658493.5a75732e670c8.jpg" alt="Trending 3">
      <p>Set</p>
    </div>
  </div>
</section>

  <section>
    <h3>Our Products</h3>
    <a href="products.php" style="text-decoration: none; color: inherit;">
    <div class="products" id="products">
      <div class="product">
        <img src="https://cdn1.jewelxy.com/live/img/business_product/N7R1b6C0gQ_20211031163738.jpg" alt="Gold Necklace">
        <h4>Gold Necklace</h4>
        <p>Elegant 22K gold necklace with intricate design.</p>
      </div>
      <div class="product">
        <img src="https://www.weddingforward.com/wp-content/uploads/2021/01/engagement-ring-insurance-bridal-sets-ringconcierge.jpg" alt="Diamond Ring">
        <h4>Diamond Ring</h4>
        <p>Brilliant-cut diamond ring for special occasions.</p>
      </div>
      <div class="product">
        <img src="https://n3.sdlcdn.com/imgs/a/o/v/Novelty-Belt-House-Designer-Earring-SDL073814970-1-6fb24.jpg" alt="Platinum Earrings">
        <h4>Platinum Earrings</h4>
        <p>Modern platinum earrings with timeless appeal.</p>
      </div>
      <div class="product">
        <img src="https://i.etsystatic.com/33996652/r/il/d3d117/6461804329/il_800x800.6461804329_t9b7.jpg" alt="Platinum Earrings">
        <h4>Anklets</h4>
        <p>Elegant Feet with Pearl Anklet.</p>
      </div>
    </div>
  </section>

  <section>
    <h3>Gallery</h3>
     <a href="gallary.php" style="text-decoration: none; color: inherit;">
    <div class="gallery" id="gallery">
      <img src="https://wallpaperbat.com/img/601167-image-result-for-gold-jewellery-wallpaper-hd-gold-jewelry-gold-jewelry-fashion-mens-gold-jewelry.jpg" alt="Jewellery 1">
      <img src="https://kalapuri.com/cdn/shop/files/24149-GPNLER_2_5786c333-55f6-4b69-96f4-e643db8dc88a_1024x1024_crop_center.jpg?v=1710481899" alt="Jewellery 2">
      <img src="https://img1.krishnajewellers.com/CategoryImagePath/49/ListImages/buy_diamond_necklace_set_at_krishna_jewellers.jpg" alt="Jewellery 3">
      <img src="https://apnajewellery.in/wp-content/uploads/2021/01/Pro-12.jpg" alt="Jewellery 4">
    </div>
  </section> 
<!-- Shringar Brand Message Section - Light and Elegant -->
<section class="shringar-brand-message-light">
  <div class="brand-light-overlay">
    <div class="brand-light-content">
      <h2 class="brand-light-heading">Shringar Jewellers</h2>
      <p class="brand-light-tagline">"Elegance in Every Detail, Trust in Every Piece"</p>
      <p class="brand-light-description">
        At Shringar, we believe jewellery is more than an accessory — it’s a timeless story of love,
        heritage, and celebration. From intricate bridal collections to elegant daily wear, every ornament
        is handcrafted with care and certified purity, earning generations of trust across families.
      </p>
    </div>
  </div>
</section>

<!-- CSS Styling -->
<style>
.shringar-brand-message-light {
  background: linear-gradient(to right, #fffaf0, #fdf6e3); /* Ivory to beige gradient */
  padding: 100px 30px;
  font-family: 'Playfair Display', serif;
  text-align: center;
  border-top: 2px solid #f7e1ae;
  border-bottom: 2px solid #f7e1ae;
  box-shadow: inset 0 0 10px rgba(255, 215, 0, 0.15);
}

.brand-light-overlay {
  background: rgba(255, 255, 255, 0.85);
  max-width: 1000px;
  margin: auto;
  padding: 60px 40px;
  border-radius: 16px;
  box-shadow: 0 0 20px rgba(222, 184, 135, 0.3);
}

.brand-light-heading {
  font-size: 42px;
  color: #b8860b; /* rich golden brown */
  margin-bottom: 15px;
  font-weight: bold;
}

.brand-light-tagline {
  font-size: 22px;
  color: #a0522d;
  font-style: italic;
  margin-bottom: 20px;
}

.brand-light-description {
  font-size: 18px;
  line-height: 1.8;
  color: #5a4635;
}
</style>

<script>
  let slides = document.querySelectorAll('.slide');
  let index = 0;
  setInterval(() => {
    slides[index].classList.remove('active');
    index = (index + 1) % slides.length;
    slides[index].classList.add('active');
  }, 4000);
</script>

<?php include 'footer.php'; ?>
</body>
</html>
