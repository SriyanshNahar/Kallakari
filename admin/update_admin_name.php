<?php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) exit("LOGIN REQUIRED");

$id = (int)$_SESSION['admin_id'];
$name = trim($_POST['admin_name'] ?? '');

if ($name === '' || strlen($name) > 50) {
    exit("<script>alert('Invalid name');history.back();</script>");
}

/* DETECT COLUMN */
$res = $conn->query("SHOW COLUMNS FROM admins LIKE 'full_name'");
$col = ($res && $res->num_rows > 0) ? 'full_name' : 'name';

$conn->query("
    UPDATE admins 
    SET $col = '".$conn->real_escape_string($name)."'
    WHERE id = $id
");

$_SESSION['admin_name'] = $name; // for topbar if needed

echo "<script>
alert('Admin name updated successfully');
window.location.href='dashboard.php';
</script>";
