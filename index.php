<?php
session_start();
$userLoggedIn = isset($_SESSION['user_id']);
$userName = $userLoggedIn ? $_SESSION['full_name'] : "Developer";
?>

<!DOCTYPE html>
<html>

<head>
  <title>Dashboard</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
  <?php include 'nav.php'; ?>

  <!-- Dashboard Content -->
  <div>
    <h2>Hey, <?= htmlspecialchars($userName) ?>! 👋</h2>
    <h1>Welcome to your dashboard</h1>
    <p>Here you can manage all your projects and tasks</p>
    <button class="get-started">Get Started</button>
  </div>
</body>
</html>