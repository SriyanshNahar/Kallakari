<?php
// admin/products.php
require '../database/connection.php';

/*
  IMPORTANT FIX:
  product_images.image_path stores ONLY filename
  Actual files live inside assets/uploads/products/
*/

$UPLOAD_BASE = "../assets/uploads/products/";

/* Fetch products */
$sql = "
    SELECT 
        p.id, p.name, p.description, p.thumbnail, p.price, p.offer_price, p.is_best_seller,
        sub.name AS subcategory_name,
        parent.name AS category_name
    FROM products p
    LEFT JOIN categories sub ON p.category_id = sub.id
    LEFT JOIN categories parent ON sub.parent_id = parent.id
    ORDER BY p.id DESC
";
$products = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Products</h3>
        <p class="text-muted mb-0">View, edit and delete all store products.</p>
    </div>
    <a href="add_product.php" class="btn btn-dark">
        <i class="bi bi-plus-circle me-1"></i> Add New Product
    </a>
</div>

<div class="card-box p-0">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead class="table-light">
<tr>
    <th>#</th>
    <th>Thumbnail</th>
    <th>Name</th>
    <th>Category</th>
    <th>Sub Category</th>
    <th>Price</th>
    <th>Offer</th>
    <th>Best Seller</th>
    <th>Description</th>
    <th>Images (max 5)</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>

<?php if ($products && $products->num_rows > 0): $i=1; ?>
<?php while ($row = $products->fetch_assoc()): ?>

<?php
/* FETCH EXTRA IMAGES */
$imgs = [];
$q = $conn->query("
    SELECT image_path 
    FROM product_images 
    WHERE product_id = {$row['id']}
    ORDER BY id ASC
    LIMIT 5
");
if ($q) {
    while ($r = $q->fetch_assoc()) {
        $imgs[] = $UPLOAD_BASE . $r['image_path'];
    }
}
?>

<tr>
<td><?= $i++ ?></td>

<td>
<?php if (!empty($row['thumbnail'])): ?>
<img src="../assets/uploads/<?= htmlspecialchars($row['thumbnail']) ?>"
     style="width:55px;height:55px;object-fit:cover" class="img-thumbnail">
<?php else: ?>
<span class="text-muted">No Image</span>
<?php endif; ?>
</td>

<td class="fw-semibold"><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['category_name'] ?? '-') ?></td>
<td><?= htmlspecialchars($row['subcategory_name'] ?? '-') ?></td>

<td>₹ <?= number_format($row['price'],2) ?></td>

<td>
<?= $row['offer_price']
    ? '<span class="text-success">₹ '.number_format($row['offer_price'],2).'</span>'
    : '<span class="text-muted">—</span>' ?>
</td>

<td>
<?= $row['is_best_seller']
    ? '<span class="badge bg-warning text-dark">YES</span>'
    : '<span class="badge bg-secondary">NO</span>' ?>
</td>

<td class="small text-muted">
<?= $row['description'] ? htmlspecialchars(substr($row['description'],0,80)) : 'No description' ?>
</td>

<td>
<?php if ($imgs): ?>
<div class="d-flex gap-1 flex-wrap">
<?php foreach ($imgs as $img): ?>
<img src="<?= htmlspecialchars($img) ?>"
     style="width:40px;height:40px;object-fit:cover;border:1px solid #ddd;border-radius:4px;">
<?php endforeach; ?>
</div>
<?php else: ?>
<span class="text-muted small">No extra images</span>
<?php endif; ?>
</td>

<td>
<div class="btn-group btn-group-sm">
<a href="#" class="btn btn-outline-primary"
   onclick="loadPage('edit_product.php?id=<?= $row['id'] ?>')">
<i class="bi bi-pencil-square"></i></a>

<a href="delete_product.php?id=<?= $row['id'] ?>"
   onclick="return confirm('Delete product?')"
   class="btn btn-outline-danger">
<i class="bi bi-trash"></i></a>
</div>
</td>
</tr>

<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="11" class="text-center text-muted py-4">No products found</td></tr>
<?php endif; ?>

</tbody>
</table>
</div>
</div>
