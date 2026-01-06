<?php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) exit("LOGIN REQUIRED");

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) exit("Invalid product");

/* ================= BASIC UPDATE ================= */
$name   = $conn->real_escape_string($_POST['name'] ?? '');
$price  = (float)($_POST['price'] ?? 0);
$offer  = ($_POST['offer_price'] !== '') ? (float)$_POST['offer_price'] : NULL;
$best   = ($_POST['best_seller'] ?? 0) == 1 ? 1 : 0;
$desc   = $conn->real_escape_string($_POST['description'] ?? '');
$subCat = (int)($_POST['sub_cat'] ?? 0);

$conn->query("
    UPDATE products SET
        name='$name',
        category_id=$subCat,
        price=$price,
        offer_price=".($offer === NULL ? 'NULL' : $offer).",
        is_best_seller=$best,
        description='$desc'
    WHERE id=$id
");

/* ================= UPLOAD DIRECTORY ================= */
$UPLOAD_DIR = "../assets/uploads/products/";
if (!is_dir($UPLOAD_DIR)) mkdir($UPLOAD_DIR, 0777, true);

/* ================= THUMBNAIL ================= */
if (!empty($_FILES['thumbnail']['name'])) {

    // remove old thumbnail
    $oldThumbQ = $conn->query("SELECT thumbnail FROM products WHERE id=$id");
    if ($oldThumbQ && $old = $oldThumbQ->fetch_assoc()['thumbnail']) {
        $oldFile = $UPLOAD_DIR . $old;
        if (file_exists($oldFile)) unlink($oldFile);
    }

    $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
    $thumbFile = "thumb_{$id}_" . time() . "." . $ext;

    move_uploaded_file($_FILES['thumbnail']['tmp_name'], $UPLOAD_DIR.$thumbFile);

    // ✅ STORE ONLY FILENAME
    $conn->query("UPDATE products SET thumbnail='$thumbFile' WHERE id=$id");
}

/* ================= EXTRA IMAGES ================= */
/* clean old images */
$oldImgs = $conn->query("SELECT image_path FROM product_images WHERE product_id=$id");
if ($oldImgs) {
    while ($r = $oldImgs->fetch_assoc()) {
        $file = $UPLOAD_DIR . $r['image_path'];
        if (file_exists($file)) unlink($file);
    }
}
$conn->query("DELETE FROM product_images WHERE product_id=$id");

/* insert new images */
$sort = 1;
for ($i = 1; $i <= 5; $i++) {
    if (!empty($_FILES["img$i"]['name'])) {

        $ext = pathinfo($_FILES["img$i"]['name'], PATHINFO_EXTENSION);
        $fileName = "product_{$id}_img{$i}_" . time() . "." . $ext;

        move_uploaded_file($_FILES["img$i"]['tmp_name'], $UPLOAD_DIR.$fileName);

        // ✅ STORE ONLY FILENAME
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
    timer: 1600,
    showConfirmButton: false
});
setTimeout(() => {
    window.location.href = "dashboard.php";
}, 1700);
</script>

</body>
</html>
