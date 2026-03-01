<?php
// This can be later connected with session login
$user = [
  'name' => 'Mrudula Bhoir',
  'email' => 'mrudulabhoir166@gmail.com',
  'phone' => '9876******',
  'address' => 'Flat No. 3, Shree Residency, Wada, Mumbai, India'
];
?>

<?php include 'header.php'; ?>
<style>
  .profile-container {
    max-width: 800px;
    margin: 60px auto;
    padding: 40px;
    background: #fff;
    box-shadow: 0 0 16px rgba(0,0,0,0.1);
    border-radius: 16px;
    font-family: 'Segoe UI', sans-serif;
  }
  .profile-container h2 {
    text-align: center;
    color: #8B0000;
    margin-bottom: 20px;
  }
  .profile-detail {
    font-size: 18px;
    margin: 15px 0;
    color: #444;
  }
</style>

<div class="profile-container">
  <h2>Your Profile</h2>
  <p class="profile-detail"><strong>Name:</strong> <?= $user['name'] ?></p>
  <p class="profile-detail"><strong>Email:</strong> <?= $user['email'] ?></p>
  <p class="profile-detail"><strong>Phone:</strong> <?= $user['phone'] ?></p>
  <p class="profile-detail"><strong>Address:</strong> <?= $user['address'] ?></p>
</div>

<?php include 'footer.php'; ?>
