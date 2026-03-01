<?php
session_start();
include("db.php");

// Only admin access
if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

// Get ID
$id = intval($_GET['id']);
$sql = "SELECT * FROM contact WHERE id=$id";
$result = $conn->query($sql);

if ($result->num_rows != 1) {
  echo "Invalid ID.";
  exit();
}

$row = $result->fetch_assoc();

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $message = $conn->real_escape_string($_POST['message']);

  $conn->query("UPDATE contact SET name='$name', email='$email', message='$message' WHERE id=$id");
  header("Location: admin_dashboard.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Inquiry | Shringar</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Playfair Display', serif;
      background: #f9f5f0;
      margin: 0;
    }
    header {
      background: rgb(4, 20, 36);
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
    header nav a {
      color: #fff;
      text-decoration: none;
      margin-left: 20px;
    }
    header nav a:hover {
      color: gold;
    }
    .main-content {
      max-width: 600px;
      background: #fff;
      margin: 50px auto;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    .main-content h2 {
      text-align: center;
      font-family: 'Cinzel', serif;
      margin-bottom: 30px;
      color: rgb(4, 20, 36);
    }
    label {
      display: block;
      margin: 15px 0 5px;
      font-weight: bold;
    }
    input, textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
    }
    textarea {
      height: 120px;
      resize: vertical;
    }
    button {
      background: gold;
      color: #000;
      border: none;
      padding: 12px 20px;
      border-radius: 30px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 20px;
      display: block;
      width: 100%;
    }
    button:hover {
      background: #ffd700;
    }
  </style>
</head>
<body>

  <header>
    <h1>Shringar Admin</h1>
    <nav>
      <a href="admin_dashboard.php">Dashboard</a>
      <a href="admin_login.php?logout=1">Logout</a>
    </nav>
  </header>

  <div class="main-content">
    <h2>Edit Inquiry #<?= $id ?></h2>
    <form method="post">
      <label>Name</label>
      <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>

      <label>Message</label>
      <textarea name="message" required><?= htmlspecialchars($row['message']) ?></textarea>

      <button type="submit">Save Changes</button>
    </form>
  </div>

</body>
</html>
