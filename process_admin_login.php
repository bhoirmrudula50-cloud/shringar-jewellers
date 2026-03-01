<?php
include("db.php");
session_start();

$admin_email = $_POST['admin_email'];
$admin_password = $_POST['admin_password'];

// Example query — adjust table/columns as needed
$sql = "SELECT * FROM admins WHERE email='$admin_email' AND password='$admin_password'";
$result = $conn->query($sql);

if ($result && $result->num_rows == 1) {
  $_SESSION['admin_email'] = $admin_email;
  echo "<script>alert('Admin Logged In Successfully!'); window.location.href='admin_dashboard.php';</script>";
} else {
  echo "<script>alert('Invalid admin credentials!'); window.location.href='admin_login.php';</script>";
}
?>
