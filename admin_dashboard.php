<?php
session_start();
include("db.php");

// Check admin login
if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

// Handle delete
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("UPDATE contact SET status='deleted' WHERE id=$id");
  header("Location: admin_dashboard.php");
  exit();
}

// Handle restore
if (isset($_GET['restore'])) {
  $id = intval($_GET['restore']);
  $conn->query("UPDATE contact SET status='active' WHERE id=$id");
  header("Location: admin_dashboard.php");
  exit();
}

// Get all
$sql = "SELECT id, name, email, message, created_at, status FROM contact ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard | Shringar</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Playfair Display', serif; background: #fff8f0; margin: 0; }
    header { background: rgb(4, 20, 36); color: #fff; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
    header h1 { margin: 0; font-family: 'Cinzel', serif; }
    header nav a { color: #fff; text-decoration: none; margin-left: 20px; }
    header nav a:hover { color: gold; }
    h1.page-title { text-align: center; margin: 40px 0 20px; font-family: 'Cinzel', serif; color: rgb(4, 20, 36); }
    .container { max-width: 1100px; margin: auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(4, 20, 36, 0.1); }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 14px 16px; font-size: 15px; }
    thead { background: rgb(4, 20, 36); color: #fff; }
    tbody tr:nth-child(even) { background: #f2f2f2; }
    tbody tr:hover { background: #e8e8e8; }
    .btn { padding: 5px 10px; font-size: 13px; border: none; border-radius: 4px; text-decoration: none; cursor: pointer; }
    .btn-delete { background: #c0392b; color: #fff; }
    .btn-restore { background: #27ae60; color: #fff; }
    .btn-edit { background: #2980b9; color: #fff; }
    .logout { background: gold; color: #000; padding: 8px 16px; border-radius: 4px; text-decoration: none; }
    .logout:hover { background: #ffd700; }
  </style>
</head>
<body>

<header>
  <h1>Shringar Admin Panel</h1>
  <nav>
    <a href="admin_orders.php">View Order Inquiries</a>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_login.php?logout=1" class="logout">Logout</a>
  </nav>
</header>

<h1 class="page-title">Contact Inquiries</h1>

<div class="container">
  <?php if ($result && $result->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Message</th>
          <th>Submitted At</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td>
              <a href="edit_inquiry.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
              <?php if ($row['status'] == 'active'): ?>
                <a href="admin_dashboard.php?delete=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this inquiry?')">Delete</a>
              <?php else: ?>
                <a href="admin_dashboard.php?restore=<?= $row['id'] ?>" class="btn btn-restore" onclick="return confirm('Restore this inquiry?')">Restore</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p style="text-align:center;">No inquiries yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
