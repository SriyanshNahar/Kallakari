<?php
session_start();
require '../database/connection.php';
if(!isset($_SESSION['admin_id'])){ header('Location: login.php'); exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $order = intval($_POST['order_id']);
    $st_id = intval($_POST['stitcher_id']);
    // For simplicity, store assigned stitcher id in orders.admin_notes
    $res = $conn->query("SELECT * FROM stitchers WHERE id={$st_id}");
    $st = $res->fetch_assoc();
    $note = 'Assigned to: ' . $st['name'] . ' (' . $st['phone'] . ')';
    $conn->query("UPDATE orders SET admin_notes='".$conn->real_escape_string($note)."' WHERE id=".$order);
}
header('Location: view_order.php?id=' . $order);
exit;
