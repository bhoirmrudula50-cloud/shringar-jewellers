<?php
include("db.php");

// For demo: assuming email is hardcoded
$userEmail = 'namrata@example.com';

$result = $conn->query("SELECT * FROM orders WHERE email = '$userEmail' ORDER BY date DESC");
?>

<?php include 'header.php'; ?>
<style>
  .history-section {
    max-width: 1100px;
    margin: 60px auto;
    background: #fff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 0 16px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', sans-serif;
  }
  .history-section h2 {
    text-align: center;
    color: #8B0000;
    margin-bottom: 30px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 16px;
  }
  th, td {
    padding: 12px;
    border: 1px solid #ccc;
    text-align: center;
  }
  th {
    background: #8B0000;
    color: white;
  }
  tr:hover {
    background-color: #f9f9f9;
  }
</style>

<div class="history-section">
  <h2>Your Order History</h2>

  <table>
    <tr>
      <th>Order ID</th>
      <th>Product</th>
      <th>Price</th>
      <th>Payment</th>
      <th>Date</th>
    </tr>

    <?php if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?= $row['order_id'] ?></td>
          <td><?= $row['product'] ?></td>
          <td>₹<?= $row['price'] ?></td>
          <td><?= strtoupper($row['payment']) ?></td>
          <td><?= $row['date'] ?></td>
        </tr>
      <?php }
    } else { ?>
      <tr><td colspan="5">No orders found.</td></tr>
    <?php } ?>
  </table>
</div>

<?php include 'footer.php'; ?>
