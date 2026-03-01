<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - Shringar Jewellers</title>
  <style>
    body {
      margin: 0;
      font-family: 'Georgia', serif;
      background: #fff9f1;
      color: #333;
    }

    section.contact-section {
      padding: 80px 30px;
      max-width: 700px;
      margin: 50px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 35px rgba(0, 0, 0, 0.1);
      position: relative;
    }

    h2 {
      text-align: center;
      font-size: 36px;
      color: #b88a44;
      margin-bottom: 20px;
      letter-spacing: 1px;
    }

    .contact-form input,
    .contact-form textarea {
      width: 100%;
      margin: 12px 0;
      padding: 14px 20px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 16px;
      transition: 0.3s ease;
    }

    .contact-form input:focus,
    .contact-form textarea:focus {
      border-color: #b88a44;
      box-shadow: 0 0 8px rgba(184, 138, 68, 0.2);
      outline: none;
    }

    .contact-form textarea {
      resize: vertical;
    }

    .contact-form button {
      background: #b88a44;
      color: #fff;
      padding: 12px 0;
      border: none;
      border-radius: 6px;
      font-size: 17px;
      cursor: pointer;
      transition: background 0.3s;
      width: 100%;
      margin-top: 18px;
    }

    .contact-form button:hover {
      background: #a1702c;
    }

    .review-btn {
      display: flex;
      justify-content: flex-end;
      margin-top: 30px;
    }

    .review-btn a {
      background: #b88a44;
      color: white;
      padding: 10px 18px;
      border-radius: 30px;
      font-size: 15px;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .review-btn a:hover {
      background: #a76f28;
    }

    @media (max-width: 600px) {
      section.contact-section {
        padding: 50px 20px;
      }

      h2 {
        font-size: 28px;
      }

      .review-btn {
        justify-content: center;
      }
    }
  </style>
</head>
<body>

<section class="contact-section">
  <h2>Contact Us</h2>
  <form class="contact-form" method="POST" action="contact_insert.php">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
  </form>

  <div class="review-btn">
    <a href="reviews.php">Reviews</a>
  </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>
