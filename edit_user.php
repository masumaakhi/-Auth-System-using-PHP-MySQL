<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// ✅ Step 1: Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = $_POST['role'];

    $sql = "UPDATE users SET full_name = ?, email = ?, role = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $full_name, $email, $role, $id);
    mysqli_stmt_execute($stmt);

    // Redirect after update
    header("Location: manage_users.php?updated=true");
    exit();
}

// ✅ Step 2: Show existing user data
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "User ID missing.";
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo "User not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit User</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'nav.php'; ?>

<div class="edit-form-container">
  <h2>Edit User</h2>
  <p>Update user details</p>

  <form action="edit_user.php" method="POST">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    <label for="full_name">Full Name</label>
    <input type="text" name="full_name" id="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" required>

    <label for="role">Role</label>
    <select name="role" id="role">
      <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
      <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
    </select>

    <button type="submit">Update</button>
  </form>
</div>

</body>
</html>
