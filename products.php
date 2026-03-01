<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Our Products</title>
  <style>
    body {
      font-family: 'Cinzel', serif;
      background: #fff8f0;
    }

    .tabs {
      text-align: center;
      margin: 40px 0;
    }

    .tab {
      display: inline-block;
      padding: 12px 25px;
      margin: 5px;
      border-radius: 50px;
      background: #d4af37;
      color: white;
      cursor: pointer;
      transition: background 0.3s;
    }

    .tab:hover,
    .tab.active {
      background: #b38e2d;
    }

    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: auto;
      padding: 0 20px 60px;
    }

    .product-card {
      background: white;
      border: 1px solid #ddd;
      border-radius: 10px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .product-card:hover {
      transform: translateY(-5px);
    }

    .product-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }

    .product-card h4 {
      margin: 15px 0 5px;
    }

    .product-card p {
      margin: 0 0 15px;
    }

    .product-card form button {
      background: #d4af37;
      border: none;
      padding: 10px 20px;
      color: white;
      border-radius: 4px;
      cursor: pointer;
    }

    .hidden {
      display: none;
    }
  </style>
</head>
<body>

<!-- Explore Products Heading for Shringar Jewellers -->
<div class="shringar-heading">
  <h2>✨ Explore Shringar Treasures ✨</h2>
  <p class="shringar-slogan">"Where Timeless Elegance Meets Modern Glamour"</p>
</div>

<style>
.shringar-heading {
  text-align: center;
  padding: 60px 20px 40px;
  background: linear-gradient(135deg, #fff0f5 0%, #fde4ec 100%);
  border-radius: 16px;
  box-shadow: 0 8px 20px rgba(139, 0, 75, 0.1);
  margin: 40px auto;
  max-width: 900px;
}

.shringar-heading h2 {
  font-size: 48px;
  font-weight: 700;
  color: #8b004b;
  margin-bottom: 10px;
  font-family: 'Playfair Display', serif;
  letter-spacing: 1.5px;
  text-shadow: 1px 1px 2px #ffccda;
}

.shringar-heading .shringar-slogan {
  font-size: 20px;
  color: #5c0030;
  font-style: italic;
  font-weight: 500;
  font-family: 'Segoe UI', sans-serif;
}
</style>


  <div class="tabs">
    <span class="tab active" data-filter="all">All</span>
    <span class="tab" data-filter="rings">Rings</span>
    <span class="tab" data-filter="necklaces">Necklaces</span>
    <span class="tab" data-filter="bangles">Bangles</span>
    <span class="tab" data-filter="earrings">Earrings</span>
    <span class="tab" data-filter="anklets">Anklets</span>
  </div>

  <div class="products-grid">

    <!-- Example Ring -->
    <div class="product-card rings">
      <img src="https://cdn11.bigcommerce.com/s-9b8niz/images/stencil/1100w/products/3182/23488/alternating-black-white-diamond-engagement-wedding-ring-set-vintage__92635.1656291177.jpg?c=2" alt="Diamond Ring">
      <h4>Black Diamond Ring</h4>
      <p>₹55,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Ring">
        <button type="submit">Order Now</button>
      </form>
    </div>
     <div class="product-card rings">
      <img src="https://i5.walmartimages.com/seo/925-Silver-Multilayer-Round-Cut-White-Sapphire-Full-Diamond-Engagement-Rings-Set_044d7377-e87b-47b2-9246-12bd4bef6ab5.02cafd1542f0583f4f135123eeee6baa.jpeg" alt="Diamond Ring">
      <h4>Diamond Ring</h4>
      <p>₹8,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Ring">
        <button type="submit">Order Now</button>
      </form>
    </div>
     <div class="product-card rings">
      <img src="https://cdn11.bigcommerce.com/s-9b8niz/images/stencil/1100x1100/products/5581/21457/blue-and-white-diamond-engagement-ring-set__18685.1655692381.jpg?c=2" alt="Diamond Ring">
      <h4>Blue Diamond Ring</h4>
      <p>₹50,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Ring">
        <button type="submit">Order Now</button>
      </form>
    </div>
     <div class="product-card rings">
      <img src="https://tse1.explicit.bing.net/th/id/OIP.bZqsTOxHSce9DgefjOv-PwHaD3?w=1200&h=627&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Diamond Ring">
      <h4>Diamond Ring</h4>
      <p>₹7,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Ring">
        <button type="submit">Order Now</button>
      </form>
    </div>
     <div class="product-card rings">
      <img src="https://i.etsystatic.com/14828304/r/il/4554c7/2586650931/il_fullxfull.2586650931_lopc.jpg" alt="Diamond Ring">
      <h4>Diamond Ring</h4>
      <p>₹30,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Ring">
        <button type="submit">Order Now</button>
      </form>
    </div>
     <div class="product-card rings">
      <img src="https://www.weddingforward.com/wp-content/uploads/2020/12/simple-engagement-rings-round-diamond-ring-solitaire-ring-princessbridediamonds.jpg" alt="Diamond Ring">
      <h4>Diamond Ring</h4>
      <p>₹45,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Ring">
        <button type="submit">Order Now</button>
      </form>
    </div>
     <div class="product-card rings">
      <img src="https://tse1.explicit.bing.net/th/id/OIP.hsD9FQfDGJOcrzcOB0HJIAAAAA?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Diamond Ring">
      <h4>Diamond Ring</h4>
      <p>₹40,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Ring">
        <button type="submit">Order Now</button>
      </form>
    </div>
     <div class="product-card rings">
      <img src="https://tse1.explicit.bing.net/th/id/OIP.3steSUbJ9sQX62MPf2vYRAHaH2?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Diamond Ring">
      <h4>Diamond Ring</h4>
      <p>₹4,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Ring">
        <button type="submit">Order Now</button>
      </form>
    </div>
     <div class="product-card rings">
      <img src="https://www.pramukhimpex.com/cdn/shop/products/il_fullxfull.2351339922_m77y.jpg?v=1603809228" alt="Diamond Ring">
      <h4>Diamond Ring</h4>
      <p>₹40,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Ring">
        <button type="submit">Order Now</button>
      </form>
    </div>
     <div class="product-card rings">
      <img src="https://image.brilliantearth.com/blogprod/news/wp-content/uploads/2020/06/08171236/20200318-2-scaled.jpg" alt="Diamond Ring">
      <h4>Diamond Ring</h4>
      <p>₹5,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Ring">
        <button type="submit">Order Now</button>
      </form>
    </div>

    <!-- Example Necklace -->
    <div class="product-card necklaces">
      <img src="https://img1.krishnajewellers.com/DealImages/12128/LargeImages/diamond_necklace_set.jpg" alt="Gold Necklace">
      <h4>Gold Necklace</h4>
      <p>₹50,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Necklace">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card necklaces">
      <img src="https://i.etsystatic.com/10023393/r/il/31a455/1170581868/il_fullxfull.1170581868_q3ta.jpg" alt="Gold Necklace">
      <h4>Necklace</h4>
      <p>₹3,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Necklace">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card necklaces">
      <img src="https://rebeccalankforddesigns.com/cdn/shop/files/IMG_7901.jpg?v=1687368270&width=700" alt="Gold Necklace">
      <h4>Necklace</h4>
      <p>₹3,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Necklace">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card necklaces">
      <img src="https://tse3.mm.bing.net/th/id/OIP.qVlPYaclgrcgayLM9ETruQHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Gold Necklace">
      <h4>Gold Necklace</h4>
      <p>₹1,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Necklace">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card necklaces">
      <img src="https://i.pinimg.com/236x/2d/d1/6a/2dd16a87f631cd6927f03d904f9975f1.jpg" alt="Gold Necklace">
      <h4>Necklace</h4>
      <p>₹50,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Necklace">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card necklaces">
      <img src="https://i.etsystatic.com/19240649/r/il/88e49d/4191434253/il_340x270.4191434253_bjas.jpg" alt="Gold Necklace">
      <h4>Gold Necklace</h4>
      <p>₹5,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Necklace">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card necklaces">
      <img src="https://i.etsystatic.com/19240649/r/il/7fe5fd/3752556405/il_570xN.3752556405_jmkn.jpg" alt="Gold Necklace">
      <h4>Gold Necklace</h4>
      <p>₹13,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Necklace">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card necklaces">
      <img src="https://tse3.mm.bing.net/th/id/OIP.WpWgP_USs27ijtNXQ8qxbwHaIF?w=1877&h=2048&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Gold Necklace">
      <h4>Necklace</h4>
      <p>₹15,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Necklace">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card necklaces">
      <img src="https://th.bing.com/th/id/R.075f7b64efdcd9121e8c70e063f2e888?rik=ZdPcGtPy2Nf4dg&riu=http%3a%2f%2f2.bp.blogspot.com%2f-C5B-EAB36GI%2fUsbfUG__AvI%2fAAAAAAAAGAs%2f6fajUB26tEI%2fs1600%2fdiaomnd%2bnecklace.jpg&ehk=nYGptlZNCUmQogGxDTIhwxWtHXjCJxMEPsUZt%2fat%2fOg%3d&risl=&pid=ImgRaw&r=0" alt="Gold Necklace">
      <h4>Diamond Necklace</h4>
      <p>₹10,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Necklace">
        <button type="submit">Order Now</button>
      </form>
    </div>

    <!-- Example Bangle -->
    <div class="product-card bangles">
      <img src="https://tse2.mm.bing.net/th/id/OIP.Yw9PLioSefHN1Xe_n7gbpwHaHa?w=1500&h=1500&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Gold Bangles">
      <h4> Bangles</h4>
      <p>₹1,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Bangles">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card bangles">
      <img src="https://www.tarinika.com/cdn/shop/files/UntitledSession8389_1_2048x.jpg?v=1695312747" alt="Gold Bangles">
      <h4> Bangles</h4>
      <p>₹8,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Bangles">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card bangles">
      <img src="https://tse4.mm.bing.net/th/id/OIP.4jPgQRnYsQbUnPxJPQYtzQHaHa?w=1500&h=1500&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Gold Bangles">
      <h4> Bangles</h4>
      <p>₹5,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Bangles">
        <button type="submit">Order Now</button>
      </form>
    </div>
      <div class="product-card bangles">
      <img src="https://folkways.in/wp-content/uploads/2022/08/SB_SJ_BA_054-1-1024x1024.jpg" alt="Gold Bangles">
      <h4> Bangles</h4>
      <p>₹4,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Bangles">
        <button type="submit">Order Now</button>
      </form>
    </div>
        <div class="product-card bangles">
      <img src="https://tse1.explicit.bing.net/th/id/OIP.L1XW0L6feFIE5_2gipKuSgHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Gold Bangles">
      <h4> Bangles</h4>
      <p>₹5,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Bangles">
        <button type="submit">Order Now</button>
      </form>
    </div>
        <div class="product-card bangles">
      <img src="https://www.violetandpurple.com/cdn/shop/files/10.1_8b17334f-f57f-4f70-a673-c67c493dd664.jpg?v=1729594843" alt="Gold Bangles">
      <h4> Bangles</h4>
      <p>₹2,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Bangles">
        <button type="submit">Order Now</button>
      </form>
    </div>
        <div class="product-card bangles">
      <img src="https://www.indiatrendshop.com/cdn/shop/files/bn7021.jpg?v=1708685302&width=780" alt="Gold Bangles">
      <h4> Bangles</h4>
      <p>₹3,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Bangles">
        <button type="submit">Order Now</button>
      </form>
    </div>   
     <div class="product-card bangles">
      <img src="https://wallpapercave.com/wp/wp3872141.jpg" alt="Gold Bangles">
      <h4> Bangles</h4>
      <p>₹5,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Bangles">
        <button type="submit">Order Now</button>
      </form>
    </div>
        <div class="product-card bangles">
      <img src="https://th.bing.com/th/id/R.1d5fdb65167657805e80c8a022026502?rik=Fstu%2bVZ3wrH2Zg&riu=http%3a%2f%2fgehnashop.com%2fcdn%2fshop%2ffiles%2ftraditional-gold-plated-unique-golden-nakshi-bangles-for-women-by-gehna-shop-gehna-shop-golden-bangles-latest-design-shop-online-41753495109947.jpg%3fv%3d1687962065&ehk=MeE29F5w9UncgNGvnA0Km9%2bLa%2bT%2b0PFf%2fC7Thyj01fI%3d&risl=&pid=ImgRaw&r=0" alt="Gold Bangles">
      <h4> Bangles</h4>
      <p>₹35,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Gold Bangles">
        <button type="submit">Order Now</button>
      </form>
    </div>

    <!-- Example Earring -->
    <div class="product-card earrings">
      <img src="https://tse3.mm.bing.net/th/id/OIP.GDKazJZEBNp3f-5m1PHEsAHaHa?w=750&h=750&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Diamond Earring">
      <h4>Diamond Earring</h4>
      <p>₹12,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Earring">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card earrings">
      <img src="https://tse1.mm.bing.net/th/id/OIP.lqz7ecDEGmBm5gGiL3NulgHaGy?w=1188&h=1089&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Diamond Earring">
      <h4>Earring</h4>
      <p>₹15,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Earring">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card earrings">
      <img src="https://tse1.mm.bing.net/th/id/OIP.9wHCvkMEzuTxVcXlQn2zJAAAAA?w=400&h=400&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Diamond Earring">
      <h4>Earring</h4>
      <p>₹10,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Earring">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card earrings">
      <img src="https://images-static.nykaa.com/media/catalog/product/tr:h-800,w-800,cm-pad_resize/6/1/613ac6333013957_1.jpg" alt="Diamond Earring">
      <h4>Earring</h4>
      <p>₹11,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Earring">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card earrings">
      <img src="https://i.pinimg.com/originals/ec/64/07/ec6407340f34578f10022152446aa597.jpg" alt="Diamond Earring">
      <h4>Earring</h4>
      <p>₹9,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Earring">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card earrings">
      <img src="https://i.etsystatic.com/iap/cc4e5e/4913018235/iap_400x400.4913018235_q7m90l74.jpg?version=0" alt="Diamond Earring">
      <h4>Earring</h4>
      <p>₹5,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Diamond Earring">
        <button type="submit">Order Now</button>
      </form>
    </div>

    <!-- Example anklets -->
    <div class="product-card anklets">
      <img src="https://folkways.in/wp-content/uploads/2022/08/SA_SL_A_019-1.jpg" alt="anklets">
      <h4>Anklets</h4>
      <p>₹5,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="Anklets">
        <button type="submit">Order Now</button>
      </form>
    </div>
     <div class="product-card anklets">
      <img src="https://cdn.shopify.com/s/files/1/2202/3303/collections/RDP_8171_Copy1.jpg?v=1505652906" alt="Diamond Ring">
      <h4>Anklets</h4>
      <p>₹1,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="anklets">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card anklets">
      <img src="https://th.bing.com/th/id/R.9011206d52764ca657d4aae22ba351d6?rik=lsXrIOOAtaK3cg&riu=http%3a%2f%2fzeesy.pk%2fcdn%2fshop%2fcollections%2fanklets-smal.webp%3fcrop%3dcenter%26height%3d1200%26v%3d1670070077%26width%3d1200&ehk=z7HPCX0wQfEReKKmYalngf3MLo1BDR8P9iX97QpAoT0%3d&risl=&pid=ImgRaw&r=0" alt="Diamond Ring">
      <h4>Anklets</h4>
      <p>₹2,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="anklets">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card anklets">
      <img src="https://images.cbazaar.com/images/red-kundan-designer-anklets-ftjdmf033-l.jpg" alt="Diamond Ring">
      <h4>Anklets</h4>
      <p>₹3,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="anklets">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card anklets">
      <img src="https://images.cltstatic.com/media/product/350/AI00078-SS0000-huvu-anklets-in-dual-plated--silver-prd-1-model.jpg" alt="Diamond Ring">
      <h4>Anklets</h4>
      <p>₹1,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="anklets">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card anklets">
      <img src="https://5.imimg.com/data5/SELLER/Default/2021/12/HH/GM/TV/132135405/dulcett-heavy-one-anklets-1000x1000.jpeg" alt="Diamond Ring">
      <h4>Anklets</h4>
      <p>₹2,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="anklets">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card anklets">
      <img src="https://images.cltstatic.com/media/product/350/AI00081-SS0000-dampati-coin-anklets-in-dual-plated--silver-prd-1-model.jpg" alt="Diamond Ring">
      <h4>Silver Anklets</h4>
      <p>₹8,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="anklets">
        <button type="submit">Order Now</button>
      </form>
    </div>
    <div class="product-card anklets">
      <img src="https://i.etsystatic.com/33996652/r/il/d3d117/6461804329/il_800x800.6461804329_t9b7.jpg" alt="Diamond Ring">
      <h4>Indian Anklets</h4>
      <p>₹4,000</p>
      <form action="process_order.php" method="post">
        <input type="hidden" name="product" value="anklets">
        <button type="submit">Order Now</button>
      </form>
    </div>
  </div>

  <script>
    const tabs = document.querySelectorAll('.tab');
    const cards = document.querySelectorAll('.product-card');

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const filter = tab.dataset.filter;

        cards.forEach(card => {
          if (filter === 'all') {
            card.classList.remove('hidden');
          } else {
            if (card.classList.contains(filter)) {
              card.classList.remove('hidden');
            } else {
              card.classList.add('hidden');
            }
          }
        });
      });
    });
  </script>

<?php include 'footer.php'; ?>
</body>
</html>
