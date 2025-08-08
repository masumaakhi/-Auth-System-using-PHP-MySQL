<?php
session_start();
require 'db.php';

$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$profile_image = null;

// Validation
if (empty($full_name) || empty($email) || empty($password)) {
    die("All fields are required.");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format.");
}
if (strlen($password) < 6) {
    die("Password must be at least 6 characters.");
}

// Upload image
if (!empty($_FILES['profile_image']['name'])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);
    $profile_image = $target_dir . basename($_FILES["profile_image"]["name"]);
    move_uploaded_file($_FILES["profile_image"]["tmp_name"], $profile_image);
}

// Password Hash
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert to DB
$sql = "INSERT INTO users (full_name, email, password, profile_image) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $full_name, $email, $hashed_password, $profile_image);

if (mysqli_stmt_execute($stmt)) {
    // ✅ Auto Login After Register
    $user_id = mysqli_insert_id($conn);

    $_SESSION['user_id'] = $user_id;
    $_SESSION['full_name'] = $full_name;
    $_SESSION['role'] = 'user'; // Default role

    header("Location: index.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
