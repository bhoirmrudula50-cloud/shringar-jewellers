<?php
session_start();
include("db.php");

// Check login
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit();
}

$email = $_SESSION['email'];

// Fetch user details
$sql = "SELECT * FROM sign_up WHERE email='$email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
$username = explode('@', $user['email'])[0]; // or use name column if you have
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My Account | Shringar</title>
  <style>
    body {
      font-family: 'Playfair Display', serif;
      background: #f9f5f0;
      margin: 0;
      padding: 0;
    }
    header {
      background: #2c2c2c;
      color: #fff;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 {
      margin: 0;
      font-family: 'Cinzel', serif;
    }
    .container {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      text-align: center;
    }
    .profile-pic {
      width: 100px;
      height: 100px;
      background: gold;
      border-radius: 50%;
      margin: 0 auto 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      color: #fff;
    }
    table {
      width: 100%;
      text-align: left;
      margin-top: 20px;
    }
    table th {
      text-align: left;
      padding: 10px 0;
    }
    table td {
      padding: 10px 0;
    }
    .actions {
      margin-top: 30px;
    }
    .actions a {
      background: gold;
      color: #000;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 30px;
      margin: 0 10px;
    }
    .actions a:hover {
      background: #ffd700;
    }
  </style>
</head>
<body>

<header>
  <h1>Shringar</h1>
  <nav>
    <a href="index.php" style="color: #fff; margin-left: 20px; text-decoration: none;">Home</a>
    <a href="logout.php" style="color: #fff; margin-left: 20px; text-decoration: none;">Logout</a>
  </nav>
</header>

<div class="container">
  <div class="profile-pic"><?= strtoupper(substr($username, 0, 1)) ?></div>
  <h2>My Account</h2>

  <table>
    <tr>
      <th>Username:</th>
      <td><?= htmlspecialchars($username) ?></td>
    </tr>
    <tr>
      <th>Email:</th>
      <td><?= htmlspecialchars($user['email']) ?></td>
    </tr>
    <tr>
      <th>Password:</th>
      <td>********</td>
    </tr>
  </table>

  <div class="actions">
    <a href="forgot_password.php">Forgot Password</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

</body>
</html>
