<?php include 'header.php'; ?>
<style>
  .page-section {
    max-width: 1100px;
    margin: 60px auto;
    padding: 40px 30px;
    background-color: #fff8f4;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    font-family: 'Segoe UI', sans-serif;
    text-align: center;
  }

  .page-section h2 {
    font-size: 36px;
    color: #a52a2a;
    margin-bottom: 25px;
  }

  .page-section p {
    font-size: 18px;
    color: #333;
    line-height: 1.8;
    margin-bottom: 20px;
  }

  .highlight {
    color: #8B0000;
    font-weight: bold;
  }

  .faq-box {
    text-align: left;
    margin-top: 30px;
  }

  .faq-box p {
    background: #fff;
    padding: 12px 18px;
    border-left: 4px solid #a52a2a;
    border-radius: 8px;
    margin-bottom: 15px;
  }

  /* Form Styles */
  .query-form {
    margin-top: 40px;
    text-align: left;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  }

  .query-form h3 {
    font-size: 24px;
    color: #8B0000;
    margin-bottom: 15px;
    text-align: center;
  }

  .query-form input,
  .query-form textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 16px;
  }

  .query-form button {
    background: #a52a2a;
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    transition: 0.3s;
  }

  .query-form button:hover {
    background: #8B0000;
  }

  @media (max-width: 768px) {
    .page-section {
      padding: 30px 15px;
    }

    .page-section h2 {
      font-size: 28px;
    }

    .page-section p {
      font-size: 16px;
    }
  }
</style>

<div class="page-section">
  <h2>Help & FAQs</h2>
  <p>We’re here to assist you with all queries.</p>

  <!-- Static FAQs -->
  <div class="faq-box">
    <p><strong>Q:</strong> How do I track my order?<br><strong>A:</strong> Use the tracking ID sent to your email after shipping.</p>
    <p><strong>Q:</strong> What if my payment fails?<br><strong>A:</strong> Retry after checking internet or switch payment methods.</p>
    <p><strong>Q:</strong> How do I cancel an order?<br><strong>A:</strong> Contact support within 24 hours of placing the order.</p>
  </div>

  <!-- Query Form -->
  <div class="query-form">
    <h3>Ask Your Question</h3>
    <form method="post" action="">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="question" rows="4" placeholder="Write your question here..." required></textarea>
      <button type="submit" name="submit">Submit Question</button>
    </form>
  </div>

  <?php
  if (isset($_POST['submit'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $question = htmlspecialchars($_POST['question']);

    echo "<p style='margin-top:20px; color:green; font-weight:bold;'>Thank you, $name! Your question has been submitted. We’ll get back to you soon.</p>";
    
    // 🔹 Later you can save this into database:
    // $conn = new mysqli("localhost","root","","shringar");
    // $sql = "INSERT INTO user_queries (name, email, question) VALUES ('$name','$email','$question')";
    // $conn->query($sql);
  }
  ?>
</div>

<?php include 'footer.php'; ?>
