<?php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) exit("LOGIN REQUIRED");

$id = (int)$_SESSION['admin_id'];

$current = $_POST['current_password'] ?? '';
$new     = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($new !== $confirm) {
    exit("<script>alert('Passwords do not match');history.back();</script>");
}

$q = $conn->query("SELECT password FROM admins WHERE id=$id LIMIT 1");
if (!$q || $q->num_rows === 0) {
    exit("Admin not found");
}

$row = $q->fetch_assoc();
$dbPassword = $row['password'];

/* 🔥 SUPPORT BOTH HASHED & PLAIN */
$valid = false;
if (strlen($dbPassword) >= 60) {
    // hashed
    $valid = password_verify($current, $dbPassword);
} else {
    // plain
    $valid = ($current === $dbPassword);
}

if (!$valid) {
    exit("<script>alert('Current password incorrect');history.back();</script>");
}

/* SAVE NEW PASSWORD AS HASH (SECURE) */
$newHash = password_hash($new, PASSWORD_DEFAULT);
$conn->query("UPDATE admins SET password='$newHash' WHERE id=$id");

echo "<script>
alert('Password updated successfully');
window.location.href='dashboard.php';
</script>";
