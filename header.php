<?php 
session_start();

// Dummy example values for display
if (isset($_SESSION['email'])) {
  $userEmail = $_SESSION['email'];
  $username = explode('@', $userEmail)[0]; // simple username
} else {
  $username = '';
  $userEmail = '';
}
?>

<style>
  .profile-menu {
    position: relative;
    display: inline-block;
  }

  .profile-pic {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid gold;
    transition: transform 0.3s;
  }

  .profile-pic:hover {
    transform: scale(1.05);
  }

  .dropdown {
    display: none;
    position: absolute;
    right: 0;
    background: #fff;
    min-width: 220px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    z-index: 99;
    border-radius: 8px;
    overflow: hidden;
  }

  .dropdown a {
    display: block;
    color: #333;
    padding: 10px 15px;
    text-decoration: none;
  }

  .dropdown a:hover {
    background: #f2f2f2;
  }

  .dropdown .account-info {
    padding: 15px;
    border-bottom: 1px solid #eee;
  }

  .dropdown .account-info p {
    margin: 5px 0;
    font-size: 14px;
  }

  .profile-menu:hover .dropdown {
    display: block;
  }
  
  /* Added only this new style for the logo */
  .header-logo {
    height: 40px;
    width: 40px; /* Added fixed width */
    margin-right: 10px;
    vertical-align: middle;
    object-fit: contain; /* Ensures the image fits properly */
  }
</style>

<header style="background: rgb(4, 20, 36); color: #fff; padding: 1px 40px; display: flex; justify-content: space-between; align-items: center;">
  <h1 style="font-family: 'Cinzel', serif; font-weight: normal; display: flex; align-items: center;">
    <img src="https://i.pinimg.com/originals/12/56/bf/1256bfbff4e9dd8823145013e140510f.jpg" alt="Shringar Logo" class="header-logo">
    <span>Shringar</span>
  </h1>
  <nav>
    <a href="index.php" style="color: #fff; text-decoration: none; margin-left: 20px;">Home</a>
    <a href="about.php" style="color: #fff; text-decoration: none; margin-left: 20px;">About Us</a>
    <a href="products.php" style="color: #fff; text-decoration: none; margin-left: 20px;">Explore</a>
    <a href="trends.php" style="color: #fff; text-decoration: none; margin-left: 20px;">Trendings</a>
    <a href="categories.php" style="color: #fff; text-decoration: none; margin-left: 20px;">Categories</a>
    <a href="visit us.php" style="color: #fff; text-decoration: none; margin-left: 20px;">Visit Us</a>
    <a href="contact.php" style="color: #fff; text-decoration: none; margin-left: 20px;">Contact</a>

    <?php if (isset($_SESSION['email'])): ?>
      <div class="profile-menu">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Profile" class="profile-pic">
        <div class="dropdown">
          <div class="account-info">
            <p><strong><?= htmlspecialchars($username) ?></strong></p>
            <p><?= htmlspecialchars($userEmail) ?></p>
            <p>Password: ********</p>
            <a href="forgot_password.php" style="font-size: 13px; color: #007BFF;">Forgot Password?</a>
          </div>
          <a href="account.php">View Account</a>
          <a href="logout.php">Logout</a>
        </div>
      </div>
    <?php else: ?>
      <a href="login.php" style="color: #fff; text-decoration: none; margin-left: 20px;">Login</a>
    <?php endif; ?>
  </nav>
</header>