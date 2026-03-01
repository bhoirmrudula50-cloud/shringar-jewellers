<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $conn->real_escape_string($_POST['email']);
  $result = $conn->query("SELECT * FROM sign_up WHERE email='$email'");

  if ($result && $result->num_rows > 0) {
    echo "<script>alert('A reset link has been sent to your email! (Simulated)'); window.location.href='login.php';</script>";
  } else {
    echo "<script>alert('Email not found. Please check and try again.'); window.location.href='forgot_password.php';</script>";
  }
}
?>
