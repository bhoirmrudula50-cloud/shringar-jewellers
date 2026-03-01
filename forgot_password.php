<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Forgot Password | Shringar</title>
  <style>
    body { font-family: 'Playfair Display', serif; background: #f9f5f0; padding: 50px; }
    .box {
      max-width: 400px;
      margin: auto;
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin: 15px 0;
      font-size: 16px;
    }
    button {
      background: gold;
      border: none;
      padding: 12px 30px;
      border-radius: 30px;
      cursor: pointer;
      font-size: 16px;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>Forgot Password</h2>
    <p>Enter your email to reset your password</p>
    <form method="POST" action="forgot_password_process.php">
      <input type="email" name="email" placeholder="Your registered email" required>
      <button type="submit">Send Reset Link</button>
    </form>
  </div>
</body>
</html>
