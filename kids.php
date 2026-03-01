<!-- kids.php -->
<?php include 'header.php'; ?>

<style>
.kids-jewellery-section {
  padding: 60px 20px;
  background: #f8f8f8;
  font-family: 'Segoe UI', sans-serif;
}
.kids-jewellery-section h2 {
  text-align: center;
  color: #b8860b;
  font-size: 36px;
  margin-bottom: 40px;
  text-transform: uppercase;
  letter-spacing: 1px;
}
.kids-jewellery-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
}
.jewellery-card {
  background: #fff;
  border-radius: 15px;
  overflow: hidden;
  width: 280px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}
.jewellery-card:hover {
  transform: translateY(-5px);
}
.jewellery-card img {
  width: 100%;
  height: 250px;
  object-fit: cover;
}
.jewellery-card .details {
  padding: 15px;
  text-align: center;
}
.jewellery-card h4 {
  font-size: 18px;
  margin: 10px 0;
  color: #333;
}
.jewellery-card .order-btn {
  background-color: #b8860b;
  color: #fff;
  padding: 10px 20px;
  border: none;
  border-radius: 25px;
  text-decoration: none;
  font-weight: bold;
  transition: background-color 0.3s;
  display: inline-block;
}
.jewellery-card .order-btn:hover {
  background-color: #a3750a;
}
</style>

<section class="kids-jewellery-section">
  <h2>Charming Kids Jewellery Collection</h2>
  <div class="kids-jewellery-grid">

    <div class="jewellery-card">
      <img src="https://cdn.augrav.com/online/jewels/2020/02/28113505/Cuddly-Animals-KIds-Gold-Bracelet1.jpg.jpg" alt="Kids Gold Bracelet">
      <div class="details">
        <h4>Gold Bracelet for Kids</h4>
        <a href="process_order.php" class="order-btn">Order Now</a>
      </div>
    </div>

    <div class="jewellery-card">
      <img src="https://tse4.mm.bing.net/th/id/OIP.4M9jNKbIs8vs3Qg8VPOa0AHaFD?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Kids Pendant Set">
      <div class="details">
        <h4>Gold bracelet</h4>
        <a href="process_order.php" class="order-btn">Order Now</a>
      </div>
    </div>

    <div class="jewellery-card">
      <img src="https://i.pinimg.com/originals/77/e6/71/77e6710218d2a7c0c97c7f8bc513ebf9.jpg" alt="Cute Kids Bracelet">
      <div class="details">
        <h4>Colorful Charm Bracelet</h4>
        <a href="process_order.php" class="order-btn">Order Now</a>
      </div>
    </div>

    <div class="jewellery-card">
      <img src="https://beadifulbaby.com/wp-content/uploads/2023/01/boys-gold-chain-necklace-closeup-600x600.jpeg" alt="Boys Chain">
      <div class="details">
        <h4>Gold Chain for Boys</h4>
        <a href="process_order.php" class="order-btn">Order Now</a>
      </div>
    </div>

  </div>
</section>

<?php include 'footer.php'; ?>
