<?php
require 'database/connection.php';
$cat_id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Shop - FashionTailor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
/* ===== PRODUCT GRID FIX ===== */
.product-card {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.product-card img {
    height: 260px;
    object-fit: cover;
    width: 100%;
    border-radius: 6px;
}

.product-card h6 {
    min-height: 44px; /* keeps title height same */
}

.product-price {
    min-height: 48px; /* keeps price area equal */
}

.product-card .btn {
    margin-top: auto; /* pushes button to bottom */
}
.bg-success{
        width: 64px;
}

/* MOBILE */
@media (max-width: 576px) {
    .product-card img {
        height: 200px;
    }
}
</style>

</head>

<body>
    <!-- ========================= NAVBAR ========================= -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-2">
        <div class="container">

            <!-- LOGO (Left on mobile) -->
            <a href="index.php" class="navbar-brand d-lg-none">
                <img src="assets/images/logo1.png" style="height:45px;">
            </a>

            <!-- MOBILE TOGGLER -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- NAV LINKS -->
            <div class="collapse navbar-collapse" id="mainNav">

                <!-- LEFT LINKS -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a href="index.php" class="nav-link fw-bold">Home</a>
                    </li>

                    <!-- CATEGORY DROPDOWN -->
                    <li class="nav-item dropdown">
                        <a class="nav-link fw-bold dropdown-toggle" href="#" id="catDrop" data-bs-toggle="dropdown">
                            Category
                        </a>

                        <div class="dropdown-menu p-4 mega-menu w-100">
                            <div class="row">

                                <!-- BOTTOM WEAR -->
                                <div class="col-12 col-md-4">
                                    <h6 class="fw-bold mb-3">Bottom Wear</h6>

                                    <a class="dropdown-item" href="shop.php?category=italian-pants">Italian Pants</a>
                                    <a class="dropdown-item" href="shop.php?category=korean-pants">Korean Pants</a>
                                    <a class="dropdown-item" href="shop.php?category=formal-pants">Formal Pants</a>
                                </div>

                                <!-- TOPWEAR -->
                                <div class="col-12 col-md-4">
                                    <h6 class="fw-bold mb-3">Topwear</h6>

                                    <a class="dropdown-item" href="shop.php?category=shirts">Shirts</a>

                                    <!-- BLAZERS GROUP -->
                                    <h6 class="fw-bold mt-3">Blazers</h6>


                                    <a class="dropdown-item" href="shop.php?category=single-breasted">Single
                                        Breasted</a>
                                    <a class="dropdown-item" href="shop.php?category=double-breasted">Double
                                        Breasted</a>
                                </div>

                                <!-- SUITS & BLAZERS -->
                           <!-- SUITS & BLAZERS -->
                                <!-- <div class="col-12 col-md-4">
                                    <h6 class="fw-bold mb-3">Suits & Blazers</h6>

                                    <a class="dropdown-item" href="shop.php?category=formal-2-piece">Formal 2 Piece</a>
                                    <a class="dropdown-item" href="shop.php?category=3-piece-suits">3 Piece Suits</a>
                                    <a class="dropdown-item" href="shop.php?category=italian-suits">Italian Suits</a>
                                    <a class="dropdown-item" href="shop.php?category=custom-your-own">Custom Your Own</a>
                                </div> -->

                            </div>
                        </div>


                    </li>

                    <li class="nav-item">
                        <!-- <a href="#" class="nav-link fw-bold">Create Your Own</a> -->

                    </li>

                    <li class="nav-item">
                        <a href="about.php" class="nav-link fw-bold">About</a>
                    </li>

                    <li class="nav-item">
                        <a href="contact.php" class="nav-link fw-bold">Contact</a>
                    </li>

                </ul>

                <!-- CENTER LOGO (Desktop only) -->
                <a href="index.php" class="navbar-brand mx-auto d-none d-lg-block">
                    <img src="assets/images/logo1.png" style="height:50px;">
                </a>



            </div>
        </div>
    </nav>
    <?php
    require 'database/connection.php';

    $category_slug = isset($_GET['category']) ? $_GET['category'] : '';
    $order = isset($_GET['sort']) ? $_GET['sort'] : 'featured';

    /* Fetch category name */
    $cat_sql = "SELECT * FROM categories WHERE slug='$category_slug'";
    $cat_res = $conn->query($cat_sql);
    $category = $cat_res->fetch_assoc();
    $category_name = $category ? $category['name'] : "All Products";

    /* Build Product Query */
    $sql = "SELECT products.*, categories.slug 
            FROM products 
            JOIN categories ON products.category_id = categories.id";

    $where = [];

    if ($category_slug != '') {
        $where[] = "categories.slug='$category_slug'";
    }

    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }

    /* Sorting */
    if ($order == "low")        $sql .= " ORDER BY products.price ASC";
    if ($order == "high")       $sql .= " ORDER BY products.price DESC";
    if ($order == "new")        $sql .= " ORDER BY products.created_at DESC";
    if ($order == "featured")   $sql .= " ORDER BY products.id DESC";

    $products = $conn->query($sql);
?>

    <section class="container my-5">

        <!-- SORT BAR -->
        <div class="d-flex justify-content-end align-items-center mb-4">
            <select class="form-select w-auto" onchange="sortProducts(this.value)">
                <option value="featured" <?= $order=='featured'?'selected':'' ?>>Featured</option>
                <option value="low" <?= $order=='low'?'selected':'' ?>>Price: Low to High</option>
                <option value="high" <?= $order=='high'?'selected':'' ?>>Price: High to Low</option>
                <option value="new" <?= $order=='new'?'selected':'' ?>>Newest Arrivals</option>
            </select>
        </div>
        <!-- ======================= CATEGORY HERO ======================= -->
<?php if ($category_slug != '') { ?>
<section class="mb-5">
    <div class="rounded" style="
        background: url('assets/images/about-hero1.png') center center / cover no-repeat;
        height: 200px;
        position: relative;
    ">
        <div style="
            background: rgba(0,0,0,0.4);
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        ">
            <h2 class="text-white fw-bold"><?= htmlspecialchars($category_name) ?></h2>
        </div>
    </div>
</section>
<?php } ?>


        <!-- ======================= FILTER + PRODUCT LIST ======================= -->
        <div class="row">

            <!-- LEFT FILTER -->
            <div class="col-md-3 d-none d-md-block">
                <h5 class="fw-bold mb-3">Filters</h5>

                <ul class="list-group">

                    <li class="list-group-item fw-bold">Bottom Wear</li>
                    <a href="shop.php?category=italian-pants" class="list-group-item">Italian Pants</a>
                    <a href="shop.php?category=korean-pants" class="list-group-item">Korean Pants</a>
                    <a href="shop.php?category=formal-pants" class="list-group-item">Formal Pants</a>
                    <a href="shop.php?category=chinos" class="list-group-item">Chinos</a>
                    <a href="shop.php?category=formal-luxury-pants" class="list-group-item">Formal Luxury Pants</a>

                    <li class="list-group-item fw-bold mt-3">Topwear</li>
                    <a href="shop.php?category=shirts" class="list-group-item">Shirts</a>

                    <li class="list-group-item fw-bold mt-3">Blazers</li>
                    <a href="shop.php?category=single-breasted" class="list-group-item">Single Breasted</a>
                    <a href="shop.php?category=double-breasted" class="list-group-item">Double Breasted</a>

                    <li class="list-group-item fw-bold mt-3">Suits & Blazers</li>
                    <a href="shop.php?category=formal-2-piece" class="list-group-item">Formal 2 Piece</a>
                    <a href="shop.php?category=3-piece-suits" class="list-group-item">3 Piece Suits</a>
                    <a href="shop.php?category=italian-suits" class="list-group-item">Italian Suits</a>
                    <a href="shop.php?category=custom-your-own" class="list-group-item">Custom Your Own</a>

                </ul>
            </div>

            <!-- PRODUCT GRID -->
            <div class="col-md-9">
                <div class="row g-4">
                    <?php $products->data_seek(0); while ($p = $products->fetch_assoc()) { ?>
                    <div class="col-6 col-lg-3">
                        <div class="border p-2 rounded position-relative product-card">


                            <img src="assets/uploads/<?= $p['thumbnail'] ?>" class="img-fluid">

                            <?php if ($p['is_best_seller']) { ?>
                            <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">
                                BEST SELLER
                            </span>
                            <?php } ?>

                            <h6 class="mt-2 fw-bold"><?= $p['name'] ?></h6>

                            <?php
                                $price = (float)$p['price'];
                                $offer = (float)$p['offer_price'];
                                ?>

                            <?php if ($offer > 0 && $offer < $price): ?>
                            <p class="mb-1">
                                <span class="fw-bold text-danger">₹ <?= number_format($offer) ?></span>
                                <small class="text-muted ms-1">
                                    <del>₹ <?= number_format($price) ?></del>
                                </small>
                            </p>
                            <?php $discount = round((($price - $offer) / $price) * 100); ?>
                            <span class="badge bg-success"><?= $discount ?>% OFF</span>
                            <?php else: ?>
                            <p class="fw-bold">₹ <?= number_format($price) ?></p>
                            <?php endif; ?>
                            <br>
                            <br>

                            <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-dark btn-sm w-100">
                                View Details
                            </a>

                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>

        </div>


    </section>

    <script>
    function sortProducts(val) {
        let url = new URL(window.location.href);
        url.searchParams.set('sort', val);
        window.location.href = url;
    }
    </script>

    <!-- ======================= FOOTER ======================= -->
    <footer class="fashion-footer mt-5">

        <div class="container py-5">

            <div class="row g-4">

                <!-- LOGO + ABOUT -->
                <div class="col-12 col-md-3">
                    <div class="footer-logo mb-3">
                        <img src="assets/images/logo1.png" alt="FashionTailor Logo">
                    </div>
                    <p class="footer-about">
                        Premium custom clothing with perfect measurements,
                        tailored for comfort, style & confidence.
                    </p>
                    <div class="footer-social mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                        <a href="#"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <!-- SHOP -->
                <div class="col-6 col-md-3">
                    <h5 class="footer-title">Shop</h5>
                    <ul class="footer-links">
                        <li><a href="shop.php?category=shirts">Shirts</a></li>
                        <li><a href="shop.php?category=pants">Trousers</a></li>
                        <li><a href="shop.php?category=suits">Suits</a></li>
                        <li><a href="shop.php?category=blazers">Blazers</a></li>
                        <li><a href="shop.php">All Products</a></li>
                    </ul>
                </div>

                <!-- CUSTOMER SUPPORT -->
                <div class="col-6 col-md-3">
                    <h5 class="footer-title">Customer Support</h5>
                    <ul class="footer-links">
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Measurement Guide</a></li>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Return & Refund</a></li>
                        <li><a href="#">FAQs</a></li>
                    </ul>
                </div>

                <!-- COMPANY -->
                <div class="col-12 col-md-3">
                    <h5 class="footer-title">Company</h5>
                    <ul class="footer-links">
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Our Story</a></li>
                        <li><a href="#">Why Us?</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>

            </div>

            <!-- Divider -->
            <hr class="footer-divider">

            <!-- COPYRIGHT -->
            <div class="footer-bottom text-center pt-3">
                <p class="m-0">
                    © <?php echo date('Y'); ?> Kallakari. All Rights Reserved.
                </p>
            </div>

        </div>

    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>