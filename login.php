<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>User Login</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
   <?php include 'nav.php'; ?>

   <div class="wrapper">
      <div class="login-box">
        <h2>Login</h2>
        <p>Login to your account</p>

        <?php
        if (isset($_SESSION['error'])) {
            echo "<div class='error-message'>" . $_SESSION['error'] . "</div>";
            unset($_SESSION['error']);
        }
        ?>
        <form action="process_login.php" method="POST">
          <input type="email" name="email" class="form-control" placeholder="Email Id" required>
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <a class="forgot">Forgot Password?</a>
          <button type="submit" class="login-btn">Login</button>
        </form>

        <div class="bottom-text">
          Don’t have an account? <a href="register.php">Sign Up</a>
        </div>
      </div>
   </div>
</body>
</html>
