<!DOCTYPE html>
<html>
<head>
  <title>Offers & Gift Cards - Shringar Jewellers</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #fdf8f5;
      color: #2e2e2e;
    }

    .page-container {
      max-width: 1200px;
      margin: 60px auto;
      padding: 20px;
      background-color: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    }

    .page-container h1 {
      text-align: center;
      font-size: 36px;
      color: #8B0000;
      margin-bottom: 10px;
    }

    .page-container p {
      text-align: center;
      font-size: 18px;
      color: #555;
      margin-bottom: 40px;
    }

    .offer-section {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .offer-card {
      background: linear-gradient(135deg, #fef4ec, #fff8f2);
      border: 1px solid #e2cfc3;
      border-radius: 12px;
      padding: 25px;
      width: 320px;
      text-align: center;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .offer-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .offer-card h3 {
      font-size: 24px;
      margin-bottom: 15px;
      color: #a93226;
    }

    .offer-card p {
      font-size: 16px;
      color: #333;
    }

    @media (max-width: 768px) {
      .offer-section {
        flex-direction: column;
        align-items: center;
      }

      .offer-card {
        width: 90%;
      }
    }
  </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="page-container">
  <h1>Offers & Gift Cards</h1>
  <p>Explore our exciting offers and exclusive gift cards, perfect for every celebration!</p>

  <section class="offer-section">
    <div class="offer-card">
      <h3>Festive Sale</h3>
      <p>Up to 25% off on making charges for gold jewellery. Limited period offer!</p>
    </div>
    <div class="offer-card">
      <h3>Gift Cards</h3>
      <p>Send love in the form of a Shringar Gift Card. Starting at ₹1,000. Redeemable online & in-store.</p>
    </div>
    <div class="offer-card">
      <h3>Wedding Special</h3>
      <p>Flat 20% off on diamond sets for wedding collections. Book your appointment today.</p>
    </div>
  </section>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
