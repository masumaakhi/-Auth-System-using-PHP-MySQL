<?php
if (!isset($_SESSION)) session_start();
$userLoggedIn = isset($_SESSION['user_id']);
$userName = $userLoggedIn ? $_SESSION['full_name'] : "Developer";
$userRole = $_SESSION['role'] ?? 'user';
?>

<!-- Link to external CSS -->
<link rel="stylesheet" href="style.css">

<div class="top-nav">
  <div class="logo">
    <a href="index.php">
      <img src="uploads/icon.png" alt="auth" style="width: 30px; height: 30px;">
    </a>
  </div>

  <?php if ($userLoggedIn): ?>
    <div class="user-dropdown">
      <div class="user-circle"><?= strtoupper($userName[0]) ?></div>
      
      <?php
        $dropdownClass = $userRole === 'admin' ? 'dropdown-menu dropdown-menu-admin' : 'dropdown-menu dropdown-menu-user';
      ?>

      <div class="<?= $dropdownClass ?>">
        <div style="padding: 10px; font-weight: bold;"><?= htmlspecialchars($userName) ?></div>

        <?php if ($userRole === 'admin'): ?>
          <a href="admin_dashboard.php">Admin Dashboard</a>
          <a href="manage_users.php">Manage Users</a>
        <?php else: ?>
          <a href="profile.php">My Profile</a>
          <a href="change_password.php">Change Password</a>
        <?php endif; ?>

        <a href="logout.php">Logout</a>
      </div>
    </div>
  <?php else: ?>
    <div>
      <a href="login.php" class="btn text-decoration-none">Login →</a>
      <a href="register.php" class="btn text-decoration-none">Sign Up →</a>
    </div>
  <?php endif; ?>
</div>
