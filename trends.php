<?php include 'header.php'; ?>
<style>
.special-offer-banner {
  background: linear-gradient(135deg, #7b2cbf, #c77dff); /* Royal purple gradient */
  color: #fff;
  text-align: center;
  padding: 50px 1px;
  border-radius: 10px;
  margin-bottom: 50px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
  animation: pulse 3s infinite;
}

.special-offer-banner h2 {
  font-size: 40px;
  margin-bottom: 15px;
  font-family: 'Cinzel', serif;
}

.special-offer-banner p {
  font-size: 20px;
  margin-bottom: 25px;
}

.offer-btn {
  display: inline-block;
  background: #fff;
  color: #7b2cbf;
  text-decoration: none;
  padding: 15px 35px;
  border-radius: 30px;
  font-weight: bold;
  transition: all 0.3s ease;
}

.offer-btn:hover {
  background: #000;
  color: #fff;
}

@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.02); }
  100% { transform: scale(1); }
}

</style>
<!-- Special Offer Banner -->
<div class="special-offer-banner">
  <h2>💎 Special Festive Offer! 💎</h2>
  <p>Get up to <strong>30% OFF</strong> on selected jewellery. Limited time only!</p>
  <a href="products.php" class="offer-btn">Shop Special Offers</a>
</div>

<section style="padding: 60px 40px; max-width: 1200px; margin: auto;">
  <h2 style="font-family: 'Cinzel', serif; font-size: 40px; text-align: center; margin-bottom: 40px;">Trending Now</h2>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">

    <!-- Product 1 -->
    <div style="border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://www.weddingforward.com/wp-content/uploads/2020/12/simple-engagement-rings-round-diamond-ring-solitaire-ring-princessbridediamonds.jpg" alt="Diamond Ring" style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px; text-align: center;">
        <h4 style="font-size: 20px; margin: 10px 0;">Diamond Ring</h4>
        <p style="color: #777;">₹45,000</p>
        <form action="process_order.php" method="post">
          <input type="hidden" name="product" value="Diamond Ring">
          <button style="background: gold; border: none; padding: 10px 20px; border-radius: 30px; cursor: pointer;">Order Now</button>
        </form>
      </div>
    </div>

    <!-- Product 2 -->
    <div style="border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://img1.krishnajewellers.com/DealImages/12128/LargeImages/diamond_necklace_set.jpg" alt="Diamond Necklace" style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px; text-align: center;">
        <h4 style="font-size: 20px; margin: 10px 0;">Diamond Necklace</h4>
        <p style="color: #777;">₹55,000</p>
        <form action="process_order.php" method="post">
          <input type="hidden" name="product" value="Diamond Necklace">
          <button style="background: gold; border: none; padding: 10px 20px; border-radius: 30px; cursor: pointer;">Order Now</button>
        </form>
      </div>
    </div>

    <!-- Product 3 -->
    <div style="border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://tse1.explicit.bing.net/th/id/OIP.Yw9PLioSefHN1Xe_n7gbpwHaHa?w=1500&h=1500&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Bangles" style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px; text-align: center;">
        <h4 style="font-size: 20px; margin: 10px 0;">Designer Bangles</h4>
        <p style="color: #777;">₹8,000</p>
        <form action="process_order.php" method="post">
          <input type="hidden" name="product" value="Designer Bangles">
          <button style="background: gold; border: none; padding: 10px 20px; border-radius: 30px; cursor: pointer;">Order Now</button>
        </form>
      </div>
    </div>

    <!-- Product 4 -->
    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://us.abbottlyon.com/cdn/shop/files/abbott-lyon-carrie-name-necklace-gold-28649134030914.jpg?crop=center&height=600&v=1724169610&width=600"
      alt="Signature Gold Necklace"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;">Signature Gold Necklace</h4>
        <p>₹42,000</p>
        <a href="order.php?product=Signature%20Gold%20Necklace&price=42000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <!-- Product 5 -->
    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://tse1.explicit.bing.net/th/id/OIP.cA2lMLHginFsHvd-aikWJgHaHa?rs=1&pid=ImgDetMain&o=7&rm=3"
      alt="Diamond Engagement Ring"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;">Diamond Engagement Ring</h4>
        <p>₹55,000</p>
        <a href="order.php?product=Diamond%20Engagement%20Ring&price=55000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <!-- Product 6 -->
    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://tse2.mm.bing.net/th/id/OIP.ouLHDTjvefVmHt2R915vXQHaLH?w=1200&h=1800&rs=1&pid=ImgDetMain&o=7&rm=3"
      alt="Bridal Earrings Set"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;">Bridal Earrings Set</h4>
        <p>₹25,000</p>
        <a href="order.php?product=Bridal%20Earrings%20Set&price=25000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://img1.krishnajewellers.com/CategoryImagePath/49/ListImages/51.jpg"
      alt="Bridal Earrings Set"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;">Set</h4>
        <p>₹30,000</p>
        <a href="order.php?product=Bridal%20Earrings%20Set&price=25000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://img1.krishnajewellers.com/DealImages/11666/LargeImages/shop_polki_choker_set_for_wedding1.jpg"
      alt="Bridal Earrings Set"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;"> Set</h4>
        <p>₹40,000</p>
        <a href="order.php?product=Bridal%20Earrings%20Set&price=25000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://nakodapayals.com/cdn/shop/files/IMG-20240428_195913_787.jpg?v=1714390996"
      alt="Earring"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;">Set</h4>
        <p>₹18,000</p>
        <a href="order.php?product=Bridal%20Earrings%20Set&price=25000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://images.lifestyleasia.com/wp-content/uploads/sites/7/2024/01/13000128/13-12-2321362-1-1-340x560.jpg?tr=w-800"
      alt="Bangles Set"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;">Set</h4>
        <p>₹15,000</p>
        <a href="order.php?product=Bridal%20Earrings%20Set&price=25000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://priyaasi.com/cdn/shop/products/BA-PR-40237.CR.jpg?v=1625472288&width=900"
      alt="Bangles"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;">Set</h4>
        <p>₹7,000</p>
        <a href="order.php?product=Bridal%20Earrings%20Set&price=25000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://www.caratlane.com/blog/wp-content/uploads/2024/12/bestseller-trending-jewellery-designs.jpg"
      alt="Bangles"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;">Set</h4>
        <p>₹25,000</p>
        <a href="order.php?product=Bridal%20Earrings%20Set&price=25000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://tse2.mm.bing.net/th/id/OIP.srf-p7UrI5VggBNQaT4xjAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3"
      alt="Set"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;">Set</h4>
        <p>₹10,000</p>
        <a href="order.php?product=Bridal%20Earrings%20Set&price=25000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <div style="text-align: center; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s;">
      <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEj-7GLSTMedDcBr6KnxHqypgqIegojcbUT3k2XIcu_R3NKbkA0FTBfZGqrunL8yEsbeo3jRQ9gSeTJeD5aRL5_5PiL95aYT2nb8wWTiu1OnSwNbojfmuVG_WHQagFPtJ6NdtKBr1pVPiUtsMI1qiXQ_a30ZiEurzoxUIACNIA9QoP60GKy6gGbQ2I7OWxM/s1504/IMG-20240707-WA0131.jpg"
      alt="Set"
      style="width: 100%; height: 250px; object-fit: cover;">
      <div style="padding: 20px;">
        <h4 style="font-family: 'Playfair Display', serif;">Set</h4>
        <p>₹5,000</p>
        <a href="order.php?product=Bridal%20Earrings%20Set&price=25000"
           style="display: inline-block; background: gold; color: #000; text-decoration: none; padding: 10px 20px; border-radius: 30px;">Order Now</a>
      </div>
    </div>

    <!-- Add more products here if needed -->

  </div>
</section>

<?php include 'footer.php'; ?>
