<?php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

// main categories (parent_id IS NULL)
$cats = $conn->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY name ASC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Add Product - Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<style>
.card-box { background:white; padding:25px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.08); }
label { font-weight:600; margin-top:10px; }
</style>
</head>

<body class="bg-light">

<div class="container py-4">
    <h3 class="fw-bold mb-4">
        <i class="bi bi-plus-circle"></i> Add New Product
    </h3>

    <form action="save_product.php" method="POST" enctype="multipart/form-data" class="card-box">

        <!-- PRODUCT NAME -->
        <label for="prod_name">Product Name</label>
        <input type="text" id="prod_name" name="name" required class="form-control">

        <!-- SKU (AUTO) -->
        <label for="sku">SKU (Auto Generated)</label>
        <input type="text" name="sku" id="sku" class="form-control" readonly>

        <!-- MAIN CATEGORY -->
        <label for="main_cat">Main Category</label>
        <select name="main_cat" id="main_cat" class="form-control" required>
            <option value="">Select Category</option>
            <?php while($c = $cats->fetch_assoc()){ ?>
                <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php } ?>
        </select>

        <!-- SUB CATEGORY -->
        <label for="sub_cat">Sub Category</label>
        <select name="sub_cat" id="sub_cat" class="form-control" required>
            <option value="">Select Main Category First</option>
        </select>

        <!-- PRICE -->
        <label>MRP Price (₹)</label>
        <input type="number" name="price" step="0.01" required class="form-control">

        <!-- OFFER PRICE -->
        <label>Offer Price (₹)</label>
        <input type="number" name="offer_price" step="0.01" class="form-control">

        <!-- BEST SELLER FLAG -->
        <label class="mt-3">Mark as Best Seller?</label>
        <select name="best_seller" class="form-control">
            <option value="0">NO</option>
            <option value="1">YES</option>
        </select>

        <!-- THUMBNAIL -->
        <label>Thumbnail Image (Main Display)</label>
        <input type="file" name="thumbnail" accept="image/*" required class="form-control">

        <!-- EXTRA IMAGES -->
        <label>Additional Images (Max 5)</label>
        <input type="file" name="images[]" accept="image/*" multiple class="form-control">

        <!-- DESCRIPTION -->
        <label>Description</label>
        <textarea name="description" rows="4" class="form-control"></textarea>

        <button class="btn btn-dark w-100 mt-4">
            <i class="bi bi-cloud-upload"></i> Save Product
        </button>
    </form>
</div>
<script>
document.getElementById('main_cat').addEventListener('change', function () {
    let cid = this.value;
    let subCat = document.getElementById('sub_cat');

    subCat.innerHTML = '<option>Loading...</option>';

    if (!cid) {
        subCat.innerHTML = '<option value="">Select Main Category First</option>';
        return;
    }

    fetch('fetch_subcategory.php?cid=' + cid)
        .then(res => res.text())
        .then(data => {
            subCat.innerHTML = data;
        });
});
</script>

</body>
</html>
