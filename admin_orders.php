<?php
session_start();
include("db.php");

// Check admin login
if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

// Handle delete (soft delete)
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("UPDATE orders SET status='deleted' WHERE order_id=$id");
  header("Location: admin_orders.php");
  exit();
}

// Handle restore
if (isset($_GET['restore'])) {
  $id = intval($_GET['restore']);
  $conn->query("UPDATE orders SET status='active' WHERE order_id=$id");
  header("Location: admin_orders.php");
  exit();
}

// Get all orders (including deleted for admin view)
$sql = "SELECT * FROM orders ORDER BY date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Orders Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 20px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
    }
    th {
      background: #333;
      color: white;
    }
    tr:hover {
      background: #f1f1f1;
    }
    .actions a {
      margin: 0 5px;
      text-decoration: none;
      padding: 4px 10px;
      border-radius: 5px;
      font-size: 13px;
    }
    .delete {
      background: #c0392b;
      color: white;
    }
    .restore {
      background: #27ae60;
      color: white;
    }
  </style>
</head>
<body>

<h2>Admin - Orders Dashboard</h2>

<table>
  <tr>
    <th>Order ID</th>
    <th>Product</th>
    <th>Price</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Payment</th>
    <th>Date</th>
    <th>Status</th>
    <th>Actions</th>
  </tr>

  <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['order_d'] ?></td>
      <td><?= $row['product'] ?></td>
      <td>₹<?= $row['price'] ?></td>
      <td><?= $row['name'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['phone'] ?></td>
      <td><?= $row['address'] ?></td>
      <td><?= strtoupper($row['payment']) ?></td>
      <td><?= $row['date'] ?></td>
      <td><?= ucfirst($row['status'] ?? 'active') ?></td>
      <td class="actions">
        <?php if ($row['status'] === 'deleted') { ?>
          <a href="?restore=<?= $row['order_id'] ?>" class="restore">Restore</a>
        <?php } else { ?>
          <a href="?delete=<?= $row['order_id'] ?>" class="delete" onclick="return confirm('Are you sure?')">Delete</a>
        <?php } ?>
      </td>
    </tr>
  <?php } ?>
</table>

</body>
</html>
