<?php
// admin/edit_product.php
require '../database/connection.php';
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['admin_id'])) { echo "Login required"; exit; }

// Get ID and product
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { echo "Invalid product id"; exit; }

$q = $conn->query("SELECT * FROM products WHERE id = $id LIMIT 1");
if (!$q) { echo "DB error: " . $conn->error; exit; }
$p = $q->fetch_assoc();
if (!$p) { echo "Product not found"; exit; }

// fetch sub category row (may be null)
$sub = null;
$main = null;
if (!empty($p['category_id'])) {
    $r = $conn->query("SELECT * FROM categories WHERE id=" . intval($p['category_id']) . " LIMIT 1");
    if ($r) $sub = $r->fetch_assoc();
}
if ($sub && !empty($sub['parent_id'])) {
    $r2 = $conn->query("SELECT * FROM categories WHERE id=" . intval($sub['parent_id']) . " LIMIT 1");
    if ($r2) $main = $r2->fetch_assoc();
}

// load mains (parent_id IS NULL)
$mains = $conn->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY name ASC");

// load subs for current main (if main exists)
$subs = [];
if ($main) {
    $sq = $conn->query("SELECT * FROM categories WHERE parent_id=" . intval($main['id']) . " ORDER BY name ASC");
    if ($sq) {
        while ($r = $sq->fetch_assoc()) $subs[] = $r;
    }
}

// fetch existing extra images (id + path) ordered by id
$imgsQ = $conn->query("SELECT id, image_path FROM product_images WHERE product_id = $id ORDER BY id ASC");
$existing = [];
if ($imgsQ) {
    while ($row = $imgsQ->fetch_assoc()) {
        $existing[] = $row; // each row has ['id','image_path']
    }
}

// helper for safe echo
function esc($s){ return htmlspecialchars($s, ENT_QUOTES); }
?>
<h3 class="fw-bold"><i class="bi bi-pencil-square"></i> Edit Product</h3>

<form action="update_product.php" method="POST" enctype="multipart/form-data" class="card-box" id="editProductForm">
    <input type="hidden" name="id" value="<?= $id ?>">

    <!-- NAME -->
    <label>Product Name</label>
    <input type="text" name="name" class="form-control" value="<?= esc($p['name']) ?>" required>

    <!-- MAIN CATEGORY -->
    <label>Main Category</label>
    <select name="main_cat" id="main_cat" class="form-control" required>
        <option value="">Select Main Category</option>
        <?php while ($m = $mains->fetch_assoc()): ?>
            <option value="<?= intval($m['id']) ?>" <?= ($main && $m['id']==$main['id']) ? 'selected' : '' ?>>
                <?= esc($m['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <!-- SUB CATEGORY -->
    <label>Sub Category</label>
    <select name="sub_cat" id="sub_cat" class="form-control" required>
        <option value="">Select Subcategory</option>
        <?php foreach ($subs as $s): ?>
            <option value="<?= intval($s['id']) ?>" <?= ($sub && $s['id']==$sub['id']) ? 'selected' : '' ?>>
                <?= esc($s['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <!-- PRICING -->
    <label>MRP Price (₹)</label>
    <input type="number" name="price" class="form-control" value="<?= esc($p['price']) ?>" step="0.01" required>

    <label>Offer Price (₹)</label>
    <input type="number" name="offer_price" class="form-control" value="<?= esc($p['offer_price']) ?>" step="0.01">

    <!-- BEST SELLER -->
    <label>Best Seller?</label>
    <select name="best_seller" class="form-control">
        <option value="0" <?= $p['is_best_seller']==0 ? 'selected' : '' ?>>NO</option>
        <option value="1" <?= $p['is_best_seller']==1 ? 'selected' : '' ?>>YES</option>
    </select>

    <!-- DESCRIPTION -->
    <label>Description</label>
    <textarea name="description" class="form-control" rows="4"><?= esc($p['description']) ?></textarea>

    <hr>

    <!-- THUMBNAIL -->
    <h5>Thumbnail</h5>
    <div class="mb-2">
        <?php if (!empty($p['thumbnail'])): ?>
            <img src="../assets/uploads/<?= esc($p['thumbnail']) ?>" width="120" class="mb-2 d-block">
        <?php else: ?>
            <i class="text-muted">No thumbnail set</i>
        <?php endif; ?>
    </div>
    <input type="file" name="thumbnail" class="form-control mb-3" accept="image/*">

    <hr>

    <!-- MULTIPLE IMAGES -->
    <label class="mt-3 fw-semibold">Extra Images (Max 5)</label>
    <div class="row g-3" id="extraImagesWrap">

        <?php for ($i = 1; $i <= 5; $i++): 
            $exists = isset($existing[$i-1]) ? $existing[$i-1] : null;
        ?>
        <div class="col-md-3 text-center" id="img-slot-<?= $i ?>">
            <div class="border rounded p-2">
                <p class="small mb-2 fw-bold">Image <?= $i ?></p>

                <?php if ($exists): ?>
                    <img src="../assets/uploads/<?= esc($exists['image_path']) ?>" class="img-thumbnail mb-2" style="height:80px;object-fit:cover;">
                    <!-- old path + old id so update script can replace exact DB row -->
                    <input type="hidden" name="old_img<?= $i ?>" id="old_img<?= $i ?>" value="<?= esc($exists['image_path']) ?>">
                    <input type="hidden" name="old_img_id<?= $i ?>" id="old_img_id<?= $i ?>" value="<?= intval($exists['id']) ?>">
                <?php else: ?>
                    <span class="text-muted small d-block mb-2">No Image</span>
                    <input type="hidden" name="old_img<?= $i ?>" id="old_img<?= $i ?>" value="">
                    <input type="hidden" name="old_img_id<?= $i ?>" id="old_img_id<?= $i ?>" value="">
                <?php endif; ?>

                <div class="d-grid gap-1">
                    <input type="file" name="img<?= $i ?>" class="form-control form-control-sm" accept="image/*">
                    <div class="d-flex justify-content-between mt-1">
                        <small class="text-muted">Replace (optional)</small>
                        <?php if ($exists): ?>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteImage(<?= intval($exists['id']) ?>, <?= $i ?>)">Delete</button>
                        <?php else: ?>
                            <button type="button" class="btn btn-sm btn-outline-secondary" disabled>Delete</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endfor; ?>

    </div>

    <button class="btn btn-dark w-100 mt-4">Update Product</button>
</form>

<script>
// load subs when main changes
document.getElementById('main_cat').addEventListener('change', function(){
    const cid = this.value;
    const subEl = document.getElementById('sub_cat');
    subEl.innerHTML = '<option>Loading...</option>';
    fetch('fetch_subcategories.php?cid=' + encodeURIComponent(cid), {cache:'no-cache'})
        .then(r => r.text())
        .then(html => {
            // fetch_subcategories.php returns <option> elements
            subEl.innerHTML = html;
        })
        .catch(e => {
            subEl.innerHTML = '<option value="">Error loading</option>';
            console.error(e);
        });
});

// delete single extra image
function deleteImage(imageId, slotIndex) {
    if (!confirm('Delete this image permanently?')) return;
    fetch('delete_image.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({image_id: imageId})
    })
    .then(r => r.json())
    .then(data => {
        if (data && data.ok) {
            // remove preview and clear hidden inputs for this slot
            const slot = document.getElementById('img-slot-' + slotIndex);
            const oldImgInput = document.getElementById('old_img' + slotIndex);
            const oldIdInput  = document.getElementById('old_img_id' + slotIndex);
            if (slot) {
                // replace contents: show "No Image" and disable delete button
                slot.querySelector('.img-thumbnail')?.remove();
                oldImgInput.value = '';
                oldIdInput.value = '';
                // disable delete button if exists
                const btn = slot.querySelector('button');
                if (btn) { btn.disabled = true; btn.classList.remove('btn-outline-danger'); btn.classList.add('btn-outline-secondary'); }
                // show placeholder text
                const placeholder = document.createElement('div');
                placeholder.innerHTML = '<span class="text-muted small d-block mb-2">No Image</span>';
                slot.querySelector('.border').insertBefore(placeholder, slot.querySelector('input[type=file]'));
            } 
        } else {
            alert(data && data.error ? data.error : 'Delete failed');
        }
    }).catch(err => {
        console.error(err);
        alert('Delete request failed');
    });
}
</script>
