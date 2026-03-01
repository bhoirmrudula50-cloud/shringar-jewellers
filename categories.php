<?php include 'header.php'; ?>

<section style="padding: 60px 40px; max-width: 1200px; margin: auto;">
  <h2 style="font-family: 'Cinzel', serif; font-size: 40px; text-align: center;">Discover Beauty in Every Form</h2>
<p style="text-align:center; color: #555; font-size: 18px; margin-top: -10px;">From little charms to bridal statements, we've got sparkle for every story.</p>

<!-- CATEGORY SHOWCASE (Place after Navbar) -->
<style>
  .top-categories {
    background: #fff8f4;
    padding: 30px 20px;
    overflow-x: auto;
    white-space: nowrap;
  }

  .top-categories h2 {
    font-size: 32px;
    color: #c68e17;
    text-align: center;
    margin-bottom: 25px;
    font-family: 'Georgia', serif;
  }

  .category-strip {
    display: flex;
    gap: 20px;
    scroll-snap-type: x mandatory;
    padding-bottom: 10px;
  }

  .category-card {
    flex: 0 0 auto;
    width: 280px;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    text-align: center;
    border: 2px solid #e0c7b3;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    scroll-snap-align: start;
    text-decoration: none;
    color: #000;
    transition: transform 0.3s ease;
  }

  .category-card:hover {
    transform: translateY(-5px);
  }

  .category-card img {
    width: 100%;
    height: 260px;
    object-fit: cover;
  }

  .category-title {
    padding: 15px;
    font-size: 20px;
    font-weight: bold;
    background: #fff3e7;
    border-top: 1px solid #f0d9c0;
  }

  /* Hide scroll bar */
  .top-categories::-webkit-scrollbar {
    display: none;
  }
</style>

<section class="top-categories">
  <h2>Explore Our Categories</h2>
  <div class="category-strip">
    <a href="kids.php" class="category-card">
      <img src="https://tse1.explicit.bing.net/th/id/OIP.qEyA7GenuVphPKV2tNz7jwAAAA?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Kids Jewellery">
      <div class="category-title">Kids Jewellery</div>
    </a>
    <a href="products.php" class="category-card">
      <img src="https://i.pinimg.com/originals/15/13/a6/1513a6b3f053b6f1f70337ddc14974f4.jpg" alt="Women Jewellery">
      <div class="category-title">Women Jewellery</div>
    </a>
    <a href="men.php" class="category-card">
      <img src="https://www.giva.co/cdn/shop/articles/0_18.jpg?v=1675833653" alt="Men Jewellery">
      <div class="category-title">Men Jewellery</div>
    </a>
    <a href="bridal.php" class="category-card">
      <img src="https://shaadiwish.com/blog/wp-content/uploads/2021/01/bridal-jewellery-sets-819x1024.jpg" alt="Bridal Jewellery">
      <div class="category-title">Bridal Jewellery</div>
    </a>
  </div>
</section>


<section style="padding: 60px 40px; max-width: 1200px; margin: auto;">
  <h2 style="font-family: 'Cinzel', serif; font-size: 40px; text-align: center;">Feminine Charm</h2>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 40px;">
    <div style="text-align: center;">
      <a href="#" onclick="showCategory('necklaces'); return false;" style="text-decoration: none; color: inherit;">
        <img src="https://i.pinimg.com/originals/0a/2c/a3/0a2ca39dcb2bd952566c358ee695e5d0.jpg" alt="Necklaces" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
        <h3>Necklaces</h3>
      </a>
    </div>
    <div style="text-align: center;">
      <a href="#" onclick="showCategory('rings'); return false;" style="text-decoration: none; color: inherit;">
        <img src="https://i5.walmartimages.com/asr/8b875d96-4d89-479c-ac33-c9a232c23f02_1.ffd60ffebbcf30ea68a4b17ec036d8b3.jpeg" alt="Rings" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
        <h3>Rings</h3>
      </a>
    </div>
    <div style="text-align: center;">
      <a href="#" onclick="showCategory('bangles'); return false;" style="text-decoration: none; color: inherit;">
        <img src="https://www.manekratna.com/webimage/product/Antique-Bangle-BG-1186Lct-169-MF.jpg" alt="Bangles" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
        <h3>Bangles</h3>
      </a>
    </div>
    <div style="text-align: center;">
      <a href="#" onclick="showCategory('earrings'); return false;" style="text-decoration: none; color: inherit;">
        <img src="https://rukminim2.flixcart.com/image/612/612/xif0q/earring/k/a/4/na-er450-gift-nest-original-imah3yf7eyhxchjg.jpeg?q=70" alt="Earrings" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
        <h3>Earrings</h3>
      </a>
    </div>
  </div>
</section>

<!-- PRODUCTS SECTIONS -->
<section id="products" style="padding: 60px 40px; max-width: 1200px; margin: auto;">
  <!-- Necklaces -->
  <div id="necklaces" class="product-category" style="display: none;">
    <h2 style="text-align: center;">Necklaces Collection</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
      <div style="text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;">
        <img src="https://img1.krishnajewellers.com/DealImages/12128/LargeImages/diamond_necklace_set.jpg" style="width: 100%; height: 420px; object-fit: cover; border-radius: 8px;">
        <h4>Elegant Gold Necklace</h4>
        <p>₹50,000</p>
        <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
      </div>
      <div style='text-align: center; border: 1px solid #ddd; border-radius: 1px; padding: 20px;'>
      <img src='https://img1.krishnajewellers.com/DealImages/22256/LargeImages/buy_diamond_emerald_long_haar.jpg' style='width: 100%; height: 420px; object-fit: cover; border-radius: 8px;'>
      <h4>Splendor Diamond & Emerald Necklace Set</h4>
      <p>₹55,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 1px; padding: 20px;'>
      <img src='https://ae01.alicdn.com/kf/HTB142u6eAfb_uJkHFrdq6x2IVXaq/Fashion-Rhinestone-Choker-Necklace-Elegant-Sparkling-Colorful-Crystal-Collar-Choker-Necklace-Bridal-Wedding-Party-For-Women.jpg' style='width: 100%; height: 420px; object-fit: cover; border-radius: 8px;'>
      <h4>Rhinestone Necklace</h4>
      <p>₹45,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
<div style='text-align: center; border: 1px solid #ddd; border-radius: 1px; padding: 20px;'>
      <img src='https://images.grownbrilliance.com/productimages/TXN07034/large/TXN07034-2000-model-M1.jpg' style='width: 100%; height: 420px; object-fit: cover; border-radius: 8px;'>
      <h4>Monaco Necklace</h4>
      <p>₹10,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
<div style='text-align: center; border: 1px solid #ddd; border-radius: 1px; padding: 20px;'>
      <img src='https://garrard.com/wp-content/uploads/2021/11/Garrard-Albemarle-High-Jewellery-Diamond-Collar-Necklace-In-18ct-White-Gold-2017323-earrings-2017324-on-model-1000x1000.jpg' style='width: 100%; height: 420px; object-fit: cover; border-radius: 8px;'>
      <h4>collar Necklace</h4>
      <p>₹15,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
  <div style='text-align: center; border: 1px solid #ddd; border-radius: 1px; padding: 20px;'>
      <img src='https://www.geneinehoney.com.au/cdn/shop/files/SapphirePearandRoundNecklace3-GeneineHoneyBespokeJewelleryLoveHateHandmadeBespokeCustomEngagementWeddingHeirloomJewelryRingsNecklacesEarringsBraceletsMelbourneDesign2_3000x.jpg?v=1700278086' style='width: 100%; height: 420px; object-fit: cover; border-radius: 8px;'>
      <h4>handmade Necklace</h4>
      <p>₹3,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 1px; padding: 20px;'>
      <img src='https://th.bing.com/th/id/R.356e5fef5edb41eff5cf7243756c9fd1?rik=Ms%2bHwUaDDEvekA&riu=http%3a%2f%2fsouthindiajewels.com%2fwp%2fwp-content%2fuploads%2f2015%2f10%2fDiamond-necklace-design-from-Nathella-jewellery.jpg&ehk=aaqcSisGWI6IrvXwCx%2bxAvwcWvvNkzJUa1Gwj6W%2b2ug%3d&risl=&pid=ImgRaw&r=0' style='width: 100%; height: 420px; object-fit: cover; border-radius: 8px;'>
      <h4>Necklace</h4>
      <p>₹6,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
<div style='text-align: center; border: 1px solid #ddd; border-radius: 1px; padding: 20px;'>
      <img src='https://thesilvercollective.com/cdn/shop/files/TennisNecklaceLuxe-Gold-7.jpg?v=1707187692' style='width: 100%; height: 420px; object-fit: cover; border-radius: 8px;'>
      <h4>women Necklace</h4>
      <p>₹5,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    </div>
  </div>

  <!-- Rings -->
  <div id="rings" class="product-category" style="display: none;">
    <h2 style="text-align: center;">Rings Collection</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
      <div style="text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;">
        <img src="https://www.weddingforward.com/wp-content/uploads/2020/12/simple-engagement-rings-round-diamond-ring-solitaire-ring-princessbridediamonds.jpg" style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;">
        <h4>Diamond Ring</h4>
        <p>₹45,000</p>
        <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
      </div>
      <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://raymondleejewelers.net/wp-content/uploads/2019/01/IMG_8493.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Diamond Ring</h4>
      <p>₹40,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://www.thepearlsource.com/images/catalog/490x490/valentina-ring-yg_1.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Pearl Ring</h4>
      <p>₹40,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://i.etsystatic.com/37512966/r/il/b0bdf1/4492208959/il_1080xN.4492208959_pg1i.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Engagement Ring</h4>
      <p>₹10,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://image.brilliantearth.com/blogprod/news/wp-content/uploads/2020/06/08171236/20200318-2-scaled.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Ring</h4>
      <p>₹5,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://image.brilliantearth.com/blogprod/news/wp-content/uploads/2020/06/08171236/20200318-2-scaled.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4> Ring</h4>
      <p>₹10,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://rukminim2.flixcart.com/image/612/612/l1fc0i80/precious-ring/e/v/7/si-14kt-lruk126-yellow-gold-21-lords-jewels-original-imagdyykhbvafb8r.jpeg?q=70' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Loards Ring</h4>
      <p>₹40,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://tse4.mm.bing.net/th/id/OIP.nBnedLlgWowkUhLx_5UHEAHaFj?rs=1&pid=ImgDetMain&o=7&rm=3' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4> Ring</h4>
      <p>₹20,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://rukminim2.flixcart.com/image/612/612/jzu60sw0/precious-ring/2/w/a/sjr-1091-18kt-gold-25-shipjewel-original-imaf7dst87uuujzj.jpeg?q=70' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Gold Ring</h4>
      <p>₹30,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://cdn0.weddingwire.in/articles/images/1/1/4/9/img_59411/gold-engagement-ring-design-for-couple-caratlane-lead-image.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Diamond Ring</h4>
      <p>₹50,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    </div>
  </div>

  <!-- Bangles -->
  <div id="bangles" class="product-category" style="display: none;">
    <h2 style="text-align: center;">Bangles Collection</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
      <div style="text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;">
        <img src="https://blog.southindiajewels.com/wp-content/uploads/2018/10/gold-plated-bangles-4.jpg" style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;">
        <h4>Gold Plated Bangles</h4>
        <p>₹30,000</p>
        <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
      </div>
        <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://www.violetandpurple.com/cdn/shop/files/9.0_155c8c42-9359-4309-974a-814f226f7da4.jpg?v=1722516150&width=533' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Gold bangles</h4>
      <p>₹10,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
     <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://www.k4fashion.com/wp-content/uploads/2022/10/Beaded-Bangles-karwa-chauth-1024x1024.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>bangles</h4>
      <p>₹6,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
     <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://www.indiatrendshop.com/cdn/shop/files/bn7083.jpg?v=1719920024&width=720' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Gold bangles</h4>
      <p>₹10,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
     <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://tse1.explicit.bing.net/th/id/OIP.t5-Asj5Ean9-4iIbNLnYUAHaHa?w=600&h=600&rs=1&pid=ImgDetMain&o=7&rm=3' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Gold bangles</h4>
      <p>₹40,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
     <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://madeforhers.in/wp-content/uploads/2024/03/MFH-60-Lc-11.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>murruku paterns bangles</h4>
      <p>₹20,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
     <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://5.imimg.com/data5/ECOM/Default/2024/3/403441853/BN/KI/DM/106639766/1-photoroom-1-4dfbf786-2f5f-49e1-83de-c030d69ddc25-500x500.png' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Rajwadi bangles</h4>
      <p>₹30,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
     <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://tse2.mm.bing.net/th/id/OIP.FRJYJI0WNRSqsfIFTSKo0AAAAA?rs=1&pid=ImgDetMain&o=7&rm=3' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>bangles</h4>
      <p>₹20,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
     <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://tse1.explicit.bing.net/th/id/OIP.L_6tbtWghRd2UywKOsuTxQHaLH?w=1500&h=2250&rs=1&pid=ImgDetMain&o=7&rm=3' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4> bangles</h4>
      <p>₹10,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
     <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://southindiajewels.com/wp/wp-content/uploads/2023/01/Bangle-5.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Diamond bangles</h4>
      <p>₹20,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://images-static.nykaa.com/media/catalog/product/tr:h-800,w-800,cm-pad_resize/0/2/023c055BG0122SJD1362P144G_1.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Gold bangles</h4>
      <p>₹30,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    </div>
  </div>

  <!-- Earrings -->
  <div id="earrings" class="product-category" style="display: none;">
    <h2 style="text-align: center;">Earrings Collection</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
      <div style="text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;">
        <img src="https://tse3.mm.bing.net/th/id/OIP.GDKazJZEBNp3f-5m1PHEsAHaHa?w=750&h=750&rs=1&pid=ImgDetMain" style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;">
        <h4>Diamond Earrings</h4>
        <p>₹15,000</p>
        <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
      </div>
      <div style="text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;">
        <img src="https://th.bing.com/th/id/R.7782cfcf6fc1fa4efaf8944b1e618d9b?rik=%2boSIu0KqTyveSA&riu=http%3a%2f%2ffabonlinepk.com%2fcdn%2fshop%2fcollections%2fimage00003.jpg%3fv%3d1703531841&ehk=XaA3S7mMiWENqplFhYMrJmhv%2bLaU%2fQI68QGBCQLaIJE%3d&risl=&pid=ImgRaw&r=0" style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;">
        <h4>Earrings</h4>
        <p>₹7,000</p>
        <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
      </div>
      <div style="text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;">
        <img src="https://rukminim2.flixcart.com/image/612/612/xif0q/earring/n/l/y/na-we007-vembley-original-imagmxb3c5abwjev.jpeg?q=70" style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;">
        <h4>Set Earrings</h4>
        <p>₹3,000</p>
        <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
      </div>
      <div style="text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;">
        <img src="https://i.etsystatic.com/27890310/c/800/800/0/0/il/946760/3105053662/il_600x600.3105053662_qkim.jpg" style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;">
        <h4>Climber Earrings</h4>
        <p>₹5,000</p>
        <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
      </div>
      <div style="text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;">
        <img src="https://i.etsystatic.com/5816390/r/il/3bd1c9/3724434319/il_600x600.3724434319_kh5q.jpg" style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;">
        <h4>Earrings</h4>
        <p>₹1,000</p>
        <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
      </div>
      <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://tse3.mm.bing.net/th/id/OIP.5MBRwmGYglUTF3-Xf_UajwHaJQ?w=1440&h=1799&rs=1&pid=ImgDetMain&o=7&rm=3' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4> Earring</h4>
      <p>₹5,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://images-static.nykaa.com/media/catalog/product/tr:h-800,w-800,cm-pad_resize/3/8/38bbdc4YCTJER-184KUNCIR-SL_1.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Silver Plated</h4>
      <p>₹8,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://rukminim2.flixcart.com/image/612/612/xif0q/earring/f/g/i/na-re54el402866-rubans-original-imagv4xmdguknw7r.jpeg?q=70' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Jhumka</h4>
      <p>₹8,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://kinclimg9.bluestone.com/f_webp,c_scale,w_515,b_rgb:f0f0f0/giproduct/BISJ0029S17-POSTER-6697.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Gold Earring</h4>
      <p>₹3,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    <div style='text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 20px;'>
      <img src='https://www.tanishq.co.in/on/demandware.static/-/Sites-Tanishq-product-catalog/default/dw83e5d602/images/hi-res/502015SBHABA02_1.jpg' style='width: 100%; height: 250px; object-fit: cover; border-radius: 8px;'>
      <h4>Stud Earring</h4>
      <p>₹4,000</p>
      <button style='background: gold; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>Order Now</button>
    </div>
    </div>
  </div>
</section>

<script>
function showCategory(category) {
  // Hide all product sections
  var sections = document.getElementsByClassName('product-category');
  for (var i = 0; i < sections.length; i++) {
    sections[i].style.display = 'none';
  }
  // Show selected
  document.getElementById(category).style.display = 'block';
  // Scroll to products
  document.getElementById(category).scrollIntoView({ behavior: 'smooth' });
}
</script>

<?php include 'footer.php'; ?>
