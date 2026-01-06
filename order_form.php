<?php
require 'database/connection.php';

// Simple server-side validation
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: shop.php');
    exit;
}

$product_id = intval($_POST['product_id'] ?? 0);
$product_name = $conn->real_escape_string($_POST['product_name'] ?? '');
$name = $conn->real_escape_string($_POST['name'] ?? '');
$phone = $conn->real_escape_string($_POST['phone'] ?? '');
$email = $conn->real_escape_string($_POST['email'] ?? '');
$address = $conn->real_escape_string($_POST['address'] ?? '');
$stitching_visit = in_array($_POST['stitching_visit'] ?? 'no', ['yes','no'])
    ? $_POST['stitching_visit']
    : 'no';
$preferred_datetime = $conn->real_escape_string($_POST['preferred_datetime'] ?? '');

// ---------------- CUSTOMER ----------------
$check = $conn->prepare("SELECT id FROM customers WHERE phone = ? LIMIT 1");
$check->bind_param('s', $phone);
$check->execute();
$check->store_result();

if($check->num_rows){
    $check->bind_result($cust_id);
    $check->fetch();
} else {
    $ins = $conn->prepare(
        "INSERT INTO customers (name,phone,email,address) VALUES (?,?,?,?)"
    );
    $ins->bind_param('ssss', $name,$phone,$email,$address);
    $ins->execute();
    $cust_id = $ins->insert_id;
}

// ---------------- ORDER ----------------
$sku = '';
$res = $conn->query("SELECT sku FROM products WHERE id=".intval($product_id));
if($row = $res->fetch_assoc()){
    $sku = $row['sku'];
}

$status = 'pending-measurement';
$ord = $conn->prepare(
    "INSERT INTO orders (customer_id,product_id,sku,stitching_visit,preferred_datetime,status)
     VALUES (?,?,?,?,?,?)"
);
$ord->bind_param(
    'iissss',
    $cust_id,
    $product_id,
    $sku,
    $stitching_visit,
    $preferred_datetime,
    $status
);
$ord->execute();

// ✅ SUCCESS → REDIRECT TO SHOP
header('Location: shop.php?order=success');
exit;
?>
