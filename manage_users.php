<!-- //manage_users.php -->


<?php
  session_start();
  require 'db.php';

  // Admin check
  if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
      header("Location: login.php");
      exit();
  }

  include 'nav.php';

  $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
 <link rel="stylesheet" href="style.css">
<h2>All Registered Users</h2>

<div class="table-container">
  <table class="admin-table">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Image</th>
      <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['full_name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['role']) ?></td>
        <td><img src="<?= $row['profile_image'] ?>" alt="Profile"></td>
        <td>
          <a href="edit_user.php?id=<?= $row['id'] ?>">Edit</a> |
          <a href="delete_user.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>
