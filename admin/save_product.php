<?php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) exit("LOGIN REQUIRED");

/* ================= BASIC DATA ================= */
$name  = $conn->real_escape_string($_POST['name'] ?? '');
$sku   = $conn->real_escape_string($_POST['sku'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$offer = ($_POST['offer_price'] !== '') ? (float)$_POST['offer_price'] : NULL;
$best  = ($_POST['best_seller'] ?? 0) == 1 ? 1 : 0;
$desc  = $conn->real_escape_string($_POST['description'] ?? '');

$mainCat = (int)($_POST['main_cat'] ?? 0);
$subCat  = (int)($_POST['sub_cat'] ?? 0);

if ($name == '' || $mainCat <= 0 || $subCat <= 0) {
    exit("Missing required data");
}

/* ================= INSERT PRODUCT (FIXED) ================= */
$conn->query("
    INSERT INTO products 
    (name, sku, category_id, subcategory_id, price, offer_price, is_best_seller, description)
    VALUES (
        '$name',
        '$sku',
        $mainCat,
        $subCat,
        $price,
        ".($offer===NULL?'NULL':$offer).",
        $best,
        '$desc'
    )
") or die($conn->error);

$product_id = $conn->insert_id;

/* ================= UPLOAD DIR ================= */
$uploadDir = "../assets/uploads/products/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

/* ================= THUMBNAIL ================= */
if (!empty($_FILES['thumbnail']['name'])) {

    $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
    $thumbName = "thumb_{$product_id}_" . time() . "." . $ext;

    move_uploaded_file($_FILES['thumbnail']['tmp_name'], $uploadDir.$thumbName);

    $conn->query("
        UPDATE products 
        SET thumbnail='products/$thumbName'
        WHERE id=$product_id
    ");
}

/* ================= EXTRA IMAGES ================= */
if (!empty($_FILES['images']['name'][0])) {

    $sort = 1;

    foreach ($_FILES['images']['name'] as $i => $img) {

        if ($i >= 5) break;

        if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {

            $ext = pathinfo($img, PATHINFO_EXTENSION);
            $fileName = "product_{$product_id}_".($i+1)."_".time().".".$ext;

            move_uploaded_file(
                $_FILES['images']['tmp_name'][$i],
                $uploadDir.$fileName
            );

            $conn->query("
                INSERT INTO product_images (product_id, image_path, sort_order)
                VALUES ($product_id, '$fileName', $sort)
            ");

            $sort++;
        }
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
    title: "Product Added!",
    text: "Product saved successfully.",
    icon: "success",
    timer: 1800,
    showConfirmButton: false
});
setTimeout(() => {
    window.location.href = "dashboard.php";
}, 1900);
</script>
</body>
</html>
