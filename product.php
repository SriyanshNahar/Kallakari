<?php
require 'database/connection.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("
    SELECT p.*, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = ?
");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$p = $res->fetch_assoc();

if (!$p) {
    header('Location: shop.php');
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($p['name']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/product.css" rel="stylesheet">

    <style>
    /* ================= MOBILE IMAGE SLIDER ================= */
    @media (max-width:768px) {
        .mobile-slider {
            display: flex;
            overflow-x: auto;
            gap: 12px;
            scroll-snap-type: x mandatory;
        }

        .mobile-slider img {
            width: 85%;
            border-radius: 10px;
            flex-shrink: 0;
            scroll-snap-align: start;
        }

        .desktop-grid {
            display: none;
        }
    }

    @media (min-width:769px) {
        .mobile-slider {
            display: none;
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
                        <a href="shop.php" class="nav-link fw-bold dropdown-toggle" id="catDrop"
                            data-bs-toggle="dropdown">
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
                                    <a href="shop.php?category=topwear" class="text-decoration-none">
                                        <h6 class="fw-bold mb-3">Topwear</h6>
                                    </a>

                                    <a class="dropdown-item" href="shop.php?category=shirts">Shirts</a>

                                    <!-- BLAZERS GROUP -->
                                    <h6 class="fw-bold mt-3">Blazers</h6>


                                    <a class="dropdown-item" href="shop.php?category=single-breasted">Single Breasted</a>
                                    <a class="dropdown-item" href="shop.php?category=double-breasted">Double Breasted</a>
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

    <div class="container py-4">

        <?php
/* ================= PRODUCT IMAGES ================= */
$images = [];
$q = $conn->query("
    SELECT image_path 
    FROM product_images 
    WHERE product_id={$p['id']}
    ORDER BY sort_order ASC, id ASC
    LIMIT 5
");
if ($q) {
    while ($r = $q->fetch_assoc()) {
        $images[] = "assets/uploads/products/" . $r['image_path'];
    }
}
if (!$images) $images[] = "assets/images/placeholder.png";
?>

        <div class="row g-4">

            <!-- ================= IMAGES ================= -->
            <div class="col-md-6">

                <!-- DESKTOP GRID -->
                <div class="desktop-grid bb-grid">
                    <?php foreach($images as $i=>$img): ?>
                    <div class="bb-img <?= $i===0?'bb-main':'' ?>">
                        <img src="<?= htmlspecialchars($img) ?>">
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- MOBILE SLIDER -->
                <div class="mobile-slider">
                    <?php foreach($images as $img): ?>
                    <img src="<?= htmlspecialchars($img) ?>">
                    <?php endforeach; ?>
                </div>

            </div>

            <!-- ================= PRODUCT DETAILS ================= -->
            <div class="col-md-6">

                <h2><?= htmlspecialchars($p['name']) ?></h2>
                <p class="text-muted"><?= htmlspecialchars($p['category_name']) ?></p>

                <?php
/* ================= PRICE FIX (IMPORTANT) ================= */
$price = (float)$p['price'];
$offer = isset($p['offer_price']) ? (float)$p['offer_price'] : 0;
?>

                <?php if ($offer > 0 && $offer < $price): ?>
                <h4 class="fw-bold text-danger">
                    ₹ <?= number_format($offer,2) ?>
                    <small class="text-muted ms-2">
                        <del>₹ <?= number_format($price,2) ?></del>
                    </small>
                </h4>
                <?php $discount = round((($price - $offer) / $price) * 100); ?>
                <span class="badge bg-success mb-2"><?= $discount ?>% OFF</span>
                <?php else: ?>
                <h4>₹ <?= number_format($price,2) ?></h4>
                <?php endif; ?>

                <p class="mt-2"><?= nl2br(htmlspecialchars($p['description'])) ?></p>

                <hr>

                <h5 class="fw-bold">Order & Measurement</h5>

                <form action="order_form.php" method="post">

                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="product_name" value="<?= htmlspecialchars($p['name']) ?>">

                    <!-- NAME -->
                    <div class="mb-2">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required pattern="[A-Za-z ]{1,30}"
                            title="Only letters & spaces (max 30)">
                    </div>

                    <!-- PHONE -->
                    <div class="mb-2">
                        <label>Mobile Number</label>
                        <div class="input-group">
                            <span class="input-group-text">+91</span>
                            <input type="text" name="phone" class="form-control" required pattern="[6-9][0-9]{9}"
                                maxlength="10" title="Enter valid 10-digit Indian mobile number">
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-2">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <!-- ADDRESS -->
                    <div class="mb-2">
                        <label>Full Address</label>
                        <textarea name="address" class="form-control" minlength="10" required></textarea>
                    </div>

                    <!-- STITCHING -->
                    <div class="mb-2">
                        <label>Stitching Visit?</label>
                        <select name="stitching_visit" class="form-select">
                            <option value="yes" selected>Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>

                    <!-- DATE TIME -->
                    <div class="mb-3">
                        <label>Preferred Date & Time</label>
                        <input type="datetime-local" name="preferred_datetime" class="form-control" required
                            min="<?= date('Y-m-d\TH:i') ?>">
                    </div>

                    <button class="btn btn-success w-100">
                        Buy Now
                    </button>

                </form>

            </div>
        </div>

        <hr>
        <a href="shop.php" class="btn btn-secondary">Back to Shop</a>
    </div>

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

    <script>
    // TIME LIMIT 10AM – 6PM
    document.querySelector('[name="preferred_datetime"]').addEventListener('change', e => {
        const h = new Date(e.target.value).getHours();
        if (h < 10 || h >= 18) {
            alert("Please select time between 10:00 AM and 6:00 PM");
            e.target.value = "";
        }
    });
    </script>

</body>

</html>