<!DOCTYPE html>
<html>
<head>
  <title>User Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'nav.php'; ?>
  <div class="wrapper-register">
  <div class="signup-box">
    <h2>Register</h2>
    <p>Create your account</p>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<div class='error-message'>" . $_SESSION['error'] . "</div>";
        unset($_SESSION['error']);
    }
    ?>

    <form action="process_register.php" method="POST" enctype="multipart/form-data">
      <label class="form-label">Full Name:</label>
      <input type="text" name="full_name" class="form-control" required>

      <label class="form-label">Email:</label>
      <input type="email" name="email" class="form-control" required>

      <label class="form-label">Password:</label>
      <input type="password" name="password" class="form-control" required>

      <label class="form-label">Profile Picture:</label>
      <input type="file" name="profile_image" class="form-control">

      <button type="submit" class="signup-btn">Register</button>
    </form>

    <div class="bottom-text">
      Already have an account? <a href="login.php">Login here</a>
    </div>
  </div>
</div>
</body>
</html>
