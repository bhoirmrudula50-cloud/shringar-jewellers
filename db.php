<?php
$servername = "localhost";
$username = "root";   // XAMPP default
$password = "";       // XAMPP default is empty
$dbname = "shringar"; // your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
