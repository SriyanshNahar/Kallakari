<?php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) exit('Login required');

$id = $_SESSION['admin_id'];

if (!empty($_FILES['profile_image']['name'])) {

    $dir = "../assets/uploads/admins/";
    if (!is_dir($dir)) mkdir($dir,0777,true);

    $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
    $name = "admin_".$id."_".time().".".$ext;

    move_uploaded_file($_FILES['profile_image']['tmp_name'], $dir.$name);

    $conn->query("UPDATE admins SET profile_image='$name' WHERE id=$id");
}

header("Location: dashboard.php");
