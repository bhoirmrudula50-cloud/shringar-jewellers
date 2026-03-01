<?php 
include("header.php");
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $conn->real_escape_string($_POST['email']);
  $password = $conn->real_escape_string($_POST['password']);

  $sql = "SELECT * FROM sign_up WHERE email='$email' AND password='$password'";
  $result = $conn->query($sql);

  if ($result && $result->num_rows == 1) {
    $user = $result->fetch_assoc();
    $_SESSION['email'] = $user['email'];
    echo "<script>alert('Successfully Logged In!');window.location.href='index.php';</script>";
  } else {
    echo "<script>alert('Invalid email or password!'); window.location.href='login.php';</script>";
  }
}
?>  

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login | Shringar</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Playfair Display', serif;
      margin: 0;
      background: url('https://i.pinimg.com/736x/18/25/a9/1825a948c6e5ff808552d6a6b7c06659.jpg') no-repeat center center/cover;
      height: 100vh;
    }

    .overlay {
      background: rgba(255, 255, 255, 0.85);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 50px 20px;
    }

    .form-container {
      background: #fff8ef;
      padding: 50px;
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
      max-width: 430px;
      width: 100%;
      border: 2px solid gold;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 30px;
      font-family: 'Cinzel', serif;
      color: #a8741a;
    }

    label {
      display: block;
      margin: 12px 0 5px;
      font-weight: bold;
      color: #333;
    }

    input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 15px;
      background: #fefefe;
    }

    button {
      background: linear-gradient(to right, #d4af37, #ffd700);
      color: #000;
      border: none;
      padding: 14px;
      border-radius: 30px;
      width: 100%;
      font-size: 16px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s ease;
    }

    button:hover {
      background: linear-gradient(to right, #c9a11f, #f9c922);
    }

    .form-links {
      text-align: center;
      margin-top: 20px;
    }

    .form-links a {
      color: #a8741a;
      text-decoration: none;
      font-weight: bold;
    }

    .form-links a:hover {
      text-decoration: underline;
    }

    .forgot-link {
      text-align: right;
      margin-top: -10px;
      margin-bottom: 20px;
    }

    .forgot-link a {
      font-size: 14px;
      color: #7b5e16;
    }

    @media screen and (max-width: 480px) {
      .form-container {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="overlay">
    <div class="form-container">
      <h2>Login to Shringar</h2>
      <form action="" method="POST">
        <label for="email">Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label for="password">Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <div class="forgot-link"><a href="forgot_password.php">Forgot Password?</a></div>

        <button type="submit">Login</button>
      </form>

      <div class="form-links">
        <p>Don't have an account? <a href="sign_up.php">Sign Up</a></p>
        <p><a href="admin_login.php">Admin Login</a></p>
      </div>
    </div>
  </div>

</body>
</html>
