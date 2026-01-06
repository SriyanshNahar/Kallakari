<?php
session_start();
require '../database/connection.php';
if(!isset($_SESSION['admin_id'])){ header('Location: login.php'); exit; }

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Invalid Product ID.");
}

$id = intval($_GET['id']);

// delete extra images
$conn->query("DELETE FROM product_images WHERE product_id = $id");
// delete product
$conn->query("DELETE FROM products WHERE id = $id");

// 🔴 OLD:
// header("Location: dashboard.php?deleted=1");

// ✅ NEW: go back to products list
header("Location: dashboard.php#");
exit;
