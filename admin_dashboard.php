<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user data from DB
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Get profile image status and first letter
$hasImage = !empty($user['profile_image']) && file_exists($user['profile_image']);
$firstLetter = strtoupper($user['full_name'][0]);
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Profile</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'nav.php'; ?>

<div class="profile-card">

  <?php if ($hasImage): ?>
    <img src="<?= htmlspecialchars($user['profile_image']) ?>" alt="Profile" class="profile-img">
  <?php else: ?>
    <div class="profile-letter"><?= $firstLetter ?></div>
  <?php endif; ?>
  
  <h2><?= htmlspecialchars($user['full_name']) ?></h2>
  <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
  <p><strong>Joined:</strong> <?= date("d M Y, h:i A", strtotime($user['created_at'])) ?></p>

  <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
