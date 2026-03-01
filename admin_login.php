<?php
include("header.php");
include("db.php");
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $conn->real_escape_string($_POST['username']);
  $password = $conn->real_escape_string($_POST['password']);

  $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
  $result = $conn->query($sql);

  if ($result && $result->num_rows == 1) {
    $user = $result->fetch_assoc();
    $_SESSION['admin'] = $user['username'];
    echo "<script>alert('Admin Login Successful!'); window.location.href='admin_dashboard.php';</script>";
  } else {
    echo "<script>alert('Invalid username or password!'); window.location.href='admin_login.php';</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Login | Shringar</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Playfair Display', serif;
      background: url('https://i.pinimg.com/originals/13/22/54/1322541e4da5be39be66c03d5bdbb2fb.jpg') no-repeat center center fixed;
      background-size: cover;
      position: relative;
    }

    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      backdrop-filter: blur(5px);
      background: rgba(0, 0, 0, 0.4);
      z-index: 0;
    }

    .main-content {
      position: relative;
      z-index: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 90vh;
    }

    .form-container {
      background: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 420px;
      border: 1px solid gold;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 30px;
      font-family: 'Cinzel', serif;
      color: #8a6f27;
      font-size: 28px;
    }

    label {
      font-weight: bold;
      color: #333;
      margin-bottom: 5px;
      display: block;
    }

    input {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      background-color: #f9f9f9;
    }

    button {
      background: linear-gradient(90deg, #b68d2e, gold);
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 30px;
      width: 100%;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    button:hover {
      background: linear-gradient(90deg, #a4811f, #ffcc00);
    }

    .form-links {
      text-align: center;
      margin-top: 15px;
    }

    .form-links a {
      color: #8a6f27;
      text-decoration: none;
      font-weight: bold;
    }

    .form-links a:hover {
      text-decoration: underline;
    }

    .forgot {
      text-align: right;
      font-size: 14px;
      margin-top: -10px;
      margin-bottom: 20px;
    }

    .forgot a {
      color: #b68d2e;
      text-decoration: none;
    }

    .forgot a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="main-content">
    <div class="form-container">
      <h2>Admin Login</h2>
      <form action="admin_login.php" method="post">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter admin username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <div class="forgot"><a href="forgot_password.php">Forgot Password?</a></div>

        <button type="submit">Login</button>
      </form>

      <div class="form-links">
        <p><a href="login.php">Back to User Login</a></p>
      </div>
    </div>
  </div>
</body>
</html>
