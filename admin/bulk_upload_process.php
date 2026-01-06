<?php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) exit("LOGIN REQUIRED");

/* ================= HELPERS ================= */
function make_dir($p){
    if (!is_dir($p)) mkdir($p, 0777, true);
}

/* ================= CSV REQUIRED ================= */
if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
    die('CSV file required');
}

/* ================= EXTRACT ZIP ================= */
$imagesMap = [];
$tmpDir = "../assets/uploads/tmp_bulk/";
make_dir($tmpDir);

if (!empty($_FILES['images_zip']['name']) && $_FILES['images_zip']['error'] === UPLOAD_ERR_OK) {
    $zip = new ZipArchive();
    if ($zip->open($_FILES['images_zip']['tmp_name']) === TRUE) {
        $zip->extractTo($tmpDir);
        $zip->close();

        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($tmpDir));
        foreach ($it as $f) {
            if ($f->isFile()) {
                $imagesMap[$f->getFilename()] = $f->getPathname();
            }
        }
    }
}

/* ================= PROCESS CSV ================= */
$csv = fopen($_FILES['csv_file']['tmp_name'], 'r');
$header = fgetcsv($csv);

$inserted = 0;
$errors = [];

$uploadDir = "../assets/uploads/products/";
make_dir($uploadDir);

while (($row = fgetcsv($csv)) !== false) {

    if (count($row) !== count($header)) {
        $row = array_pad($row, count($header), '');
    }

    $r = array_combine($header, $row);

    /* ===== CSV FIELDS (MATCH YOUR FILE EXACTLY) ===== */
    $name        = trim($r['name'] ?? '');
    $sku         = trim($r['sku'] ?? '');
    $catSlug     = trim($r['category_slug'] ?? '');
    $subSlug     = trim($r['subcategory_slug'] ?? '');
    $price       = (float)($r['price'] ?? 0);
    $offer       = ($r['offer_price'] !== '') ? (float)$r['offer_price'] : NULL;
    $best        = (int)($r['best_seller'] ?? 0);
    $desc        = trim($r['description'] ?? '');

    if ($name === '' || $catSlug === '' || $subSlug === '' || $price <= 0) {
        $errors[] = "Skipped row: $name";
        continue;
    }

    /* ===== CATEGORY ===== */
    $mainQ = $conn->query("
        SELECT id FROM categories 
        WHERE slug='".$conn->real_escape_string($catSlug)."' 
        AND parent_id IS NULL LIMIT 1
    ");
    if (!$mainQ || $mainQ->num_rows === 0) {
        $errors[] = "Main category not found: $catSlug";
        continue;
    }
    $main = $mainQ->fetch_assoc();

    $subQ = $conn->query("
        SELECT id FROM categories 
        WHERE slug='".$conn->real_escape_string($subSlug)."' 
        AND parent_id=".$main['id']." LIMIT 1
    ");
    if (!$subQ || $subQ->num_rows === 0) {
        $errors[] = "Sub category not found: $subSlug";
        continue;
    }
    $sub = $subQ->fetch_assoc();

    /* ===== INSERT PRODUCT ===== */
    if ($sku === '') {
        $sku = strtoupper(substr(preg_replace('/\s+/','',$name),0,4)).rand(1000,9999);
    }

    $conn->query("
        INSERT INTO products 
        (name, sku, category_id, price, offer_price, is_best_seller, description)
        VALUES (
            '".$conn->real_escape_string($name)."',
            '$sku',
            ".$sub['id'].",
            $price,
            ".($offer === NULL ? 'NULL' : $offer).",
            $best,
            '".$conn->real_escape_string($desc)."'
        )
    ");

    $pid = $conn->insert_id;
    $inserted++;

    /* ===== THUMBNAIL ===== */
    if (!empty($r['thumbnail']) && isset($imagesMap[$r['thumbnail']])) {
        $ext = pathinfo($r['thumbnail'], PATHINFO_EXTENSION);
        $thumbName = "thumb_{$pid}_".time().".$ext";
        copy($imagesMap[$r['thumbnail']], $uploadDir.$thumbName);

        $conn->query("
            UPDATE products SET thumbnail='products/$thumbName' WHERE id=$pid
        ");
    }

    /* ===== EXTRA IMAGES (image1 → image5) ===== */
    for ($i=1; $i<=5; $i++) {
        $col = "image$i";
        if (!empty($r[$col]) && isset($imagesMap[$r[$col]])) {

            $ext = pathinfo($r[$col], PATHINFO_EXTENSION);
            $fileName = "product_{$pid}_{$i}_".time().".$ext";
            copy($imagesMap[$r[$col]], $uploadDir.$fileName);

            $conn->query("
                INSERT INTO product_images (product_id, image_path, sort_order)
                VALUES ($pid, '$fileName', $i)
            ");
        }
    }
}
fclose($csv);
?>
<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
Swal.fire({
    title: "Bulk Upload Completed!",
    text: "<?= $inserted ?> products imported successfully.",
    icon: "success",
    timer: 2000,
    showConfirmButton: false
});
setTimeout(() => {
    window.location.href = "dashboard.php";
}, 2100);
</script>
</body>
</html>
