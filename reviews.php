<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Shringar - Reviews</title>
  <style>
    body {
      margin: 0;
      font-family: 'Georgia', serif;
      background: #fff8f0;
      color: #333;
    }

    section {
      padding: 80px 20px;
      max-width: 1200px;
      margin: auto;
    }

    section h2 {
      font-size: 36px;
      margin-bottom: 50px;
      text-align: center;
      color: #2c2c2c;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .reviews-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .review {
      background: #fff;
      border: 1px solid #e0d7c6;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.6s forwards;
    }

    .review:nth-child(1) { animation-delay: 0s; }
    .review:nth-child(2) { animation-delay: 0.1s; }
    .review:nth-child(3) { animation-delay: 0.2s; }
    .review:nth-child(4) { animation-delay: 0.3s; }
    .review:nth-child(5) { animation-delay: 0.4s; }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .review-header {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }

    .review-header img {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 15px;
      border: 2px solid #d4af37;
    }

    .review-author {
      font-weight: bold;
      color: #2c2c2c;
      font-size: 16px;
    }

    .stars {
      color: #d4af37;
      margin: 5px 0;
      font-size: 18px;
    }

    .review p {
      line-height: 1.6;
      margin: 10px 0;
      font-size: 17px;
    }

    footer {
      background: #2c2c2c;
      color: #fff;
      text-align: center;
      padding: 20px;
      font-size: 14px;
      margin-top: 80px;
    }
  </style>
</head>
<body>
 <?php include("header.php"); ?>

  <section>
    <h2>What Our Clients Say</h2>
    <div class="reviews-grid">

      <div class="review">
        <div class="review-header">
          <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Priya S.">
          <div class="review-author">Priya S.</div>
        </div>
        <div class="stars">★★★★★</div>
        <p>“Absolutely stunning collection! The craftsmanship is top notch. I get compliments every time I wear my necklace.”</p>
      </div>

      <div class="review">
        <div class="review-header">
          <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Rajesh K.">
          <div class="review-author">Rajesh K.</div>
        </div>
        <div class="stars">★★★★★</div>
        <p>“My wedding jewellery came from Shringar and it was perfect! Beautiful pieces, delivered on time, great experience.”</p>
      </div>

      <div class="review">
        <div class="review-header">
          <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Sneha M.">
          <div class="review-author">Sneha M.</div>
        </div>
        <div class="stars">★★★★☆</div>
        <p>“Their designs are so unique and elegant. Found the perfect bangles for my sister’s engagement. Highly recommended!”</p>
      </div>

      <div class="review">
        <div class="review-header">
          <img src="https://randomuser.me/api/portraits/women/77.jpg" alt="Anjali T.">
          <div class="review-author">Anjali T.</div>
        </div>
        <div class="stars">★★★★★</div>
        <p>“Shringar Jewellers never disappoints. Amazing quality and lovely customer service. I’ll definitely shop again.”</p>
      </div>

      <div class="review">
        <div class="review-header">
          <img src="https://randomuser.me/api/portraits/women/23.jpg" alt="Kavita R.">
          <div class="review-author">Kavita R.</div>
        </div>
        <div class="stars">★★★★★</div>
        <p>“Ordered a custom necklace set — it turned out exactly as I dreamed. Thank you for making my day so special!”</p>
      </div>

    </div>
  </section>

  <?php include 'footer.php'; ?>
</body>
</html>
