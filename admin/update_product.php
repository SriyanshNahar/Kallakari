<?php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) exit("LOGIN REQUIRED");

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) exit("Invalid product");

/* ================= BASIC UPDATE (UNCHANGED) ================= */
$name  = $conn->real_escape_string($_POST['name'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$offer = ($_POST['offer_price'] !== '') ? (float)$_POST['offer_price'] : NULL;
$best  = ($_POST['best_seller'] ?? 0) == 1 ? 1 : 0;
$desc  = $conn->real_escape_string($_POST['description'] ?? '');
$subCat = (int)($_POST['sub_cat'] ?? 0);

$conn->query("
    UPDATE products SET
        name='$name',
        category_id=$subCat,
        price=$price,
        offer_price=".($offer===NULL?'NULL':$offer).",
        is_best_seller=$best,
        description='$desc'
    WHERE id=$id
");

/* ================= UPLOAD DIR ================= */
$uploadDir = "../assets/uploads/products/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

/* ================= THUMBNAIL (STORE WITH products/) ================= */
if (!empty($_FILES['thumbnail']['name'])) {

    $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
    $thumbName = "thumb_{$id}_" . time() . "." . $ext;

    move_uploaded_file($_FILES['thumbnail']['tmp_name'], $uploadDir.$thumbName);

    // delete old thumbnail
    $old = $conn->query("SELECT thumbnail FROM products WHERE id=$id")->fetch_assoc()['thumbnail'];
    if ($old && file_exists("../assets/uploads/".$old)) unlink("../assets/uploads/".$old);

    // ✅ STORE WITH products/
    $conn->query("UPDATE products SET thumbnail='products/$thumbName' WHERE id=$id");
}

/* ================= EXTRA IMAGES ================= */
/* IMPORTANT: STORE ONLY filename (NO products/) */

$conn->query("DELETE FROM product_images WHERE product_id=$id");

$sort = 1;
for ($i=1; $i<=5; $i++) {
    if (!empty($_FILES["img$i"]['name'])) {

        $ext = pathinfo($_FILES["img$i"]['name'], PATHINFO_EXTENSION);
        $fileName = "product_{$id}_{$i}_" . time() . "." . $ext;

        move_uploaded_file($_FILES["img$i"]['tmp_name'], $uploadDir.$fileName);

        // ✅ STORE ONLY filename
        $conn->query("
            INSERT INTO product_images (product_id, image_path, sort_order)
            VALUES ($id, '$fileName', $sort)
        ");

        $sort++;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
Swal.fire({
    title: "Product Updated",
    text: "Images & details saved successfully",
    icon: "success",
    timer: 1800,
    showConfirmButton: false
});
setTimeout(()=>location.href='dashboard.php',1900);
</script>
</body>
</html>
