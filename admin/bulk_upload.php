<?php
// admin/bulk_upload.php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
?>
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-cloud-arrow-up"></i> Bulk Upload Products
            </h3>
            <p class="text-muted mb-0">
                Upload many products at once using a CSV file and an optional ZIP of images.
            </p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-box">
                <h5 class="fw-bold mb-3">Upload CSV & Images</h5>

                <form action="bulk_upload_process.php" method="POST" enctype="multipart/form-data">

                    <!-- CSV FILE -->
                    <label class="form-label mt-2">CSV File <span class="text-danger">*</span></label>
                    <input type="file" name="csv_file" accept=".csv" required class="form-control">

                    <!-- IMAGES ZIP -->
                    <label class="form-label mt-3">
                        Images ZIP (optional but recommended)
                    </label>
                    <input type="file" name="images_zip" accept=".zip" class="form-control">
                    <small class="text-muted">
                        Put all product images inside one ZIP. File names must match the
                        names used in the CSV columns <code>thumbnail_file, img1_file, …, img5_file</code>.
                    </small>

                    <button class="btn btn-dark w-100 mt-4">
                        <i class="bi bi-cloud-upload"></i> Start Import
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-box">
                <h5 class="fw-bold mb-3">CSV Format</h5>

                <p class="mb-1">Columns (header row required):</p>
<pre class="bg-light border rounded small p-2 mb-3">
name,main_category_slug,sub_category_slug,price,offer_price,is_best_seller,description,
thumbnail_file,img1_file,img2_file,img3_file,img4_file,img5_file
</pre>

                <p class="mb-1">Example row:</p>
<pre class="bg-light border rounded small p-2 mb-3">
"Jet Black Non Iron Shirt","topwear","shirts",2619,2499,1,
"Premium non iron shirt in jet black","jet-black-main.jpg",
"jet-black-1.jpg","jet-black-2.jpg","jet-black-3.jpg","jet-black-4.jpg","jet-black-5.jpg"
</pre>

                <ul class="small text-muted mb-0">
                    <li><strong>main_category_slug</strong> must match <code>categories.slug</code> where <code>parent_id IS NULL</code> (e.g. <code>bottom-wear</code>, <code>topwear</code>).</li>
                    <li><strong>sub_category_slug</strong> must match a child row’s slug (e.g. <code>italian-pants</code>, <code>shirts</code>).</li>
                    <li><strong>is_best_seller</strong>: <code>1</code> = YES, <code>0</code> = NO.</li>
                    <li>Image file names must exist inside the uploaded ZIP (root level).</li>
                    <li>Up to 5 extra images per product (img1_file–img5_file); you can leave some blank.</li>
                </ul>
            </div>
        </div>
    </div>

</div>
