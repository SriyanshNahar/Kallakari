<?php
require 'database/connection.php';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>About Us - FashionTailor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />


    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="assets/css/style.css" rel="stylesheet">
    <style>
    .about-hero {
        background: linear-gradient(rgba(0, 0, 0, .6), rgba(0, 0, 0, .6)),
            url('assets/images/about-hero1.png') center/cover no-repeat;
        color: #fff;
        padding: 110px 20px;
        text-align: center;
    }

    .about-hero h1 {
        font-weight: 800;
        letter-spacing: 1px;
    }

    .section-title {
        font-weight: 700;
    }

    .icon-box i {
        font-size: 40px;
        color: #facc15;
    }

    .timeline {
        border-left: 3px solid #facc15;
        padding-left: 25px;
    }

    .timeline-item {
        margin-bottom: 30px;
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

    <!-- ================= HERO ================= -->
    <section class="about-hero">
        <h1>KALLAKARI</h1>
        <p class="mt-3 fs-5">Tradition. Precision. Luxury Tailoring.</p>
    </section>


    <!-- ================= ABOUT INTRO ================= -->
    <section class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <h2 class="section-title mb-3">Who We Are</h2>
                <p>
                    <strong>Kallakari</strong> is a premium custom tailoring brand built on
                    craftsmanship, precision fitting, and timeless style.
                    We combine traditional tailoring techniques with modern fashion
                    to deliver garments that feel as good as they look.
                </p>
                <p>
                    From everyday wear to luxury bespoke outfits, every piece is designed
                    to reflect confidence, comfort, and elegance.
                </p>
            </div>
            <div class="col-md-6 text-center">
                <img src="assets/mnt/BrandStoryImage.png" class="img-fluid rounded shadow" alt="Tailoring">
            </div>
        </div>
    </section>

    <!-- ================= WHY CHOOSE US ================= -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Why Choose Kallakari?</h2>

            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <div class="icon-box">
                        <i class="bi bi-scissors"></i>
                    </div>
                    <h5 class="mt-3">Expert Tailoring</h5>
                    <p class="small text-muted">
                        Skilled artisans with years of experience.
                    </p>
                </div>

                <div class="col-md-3">
                    <div class="icon-box">
                        <i class="bi bi-rulers"></i>
                    </div>
                    <h5 class="mt-3">Perfect Fit</h5>
                    <p class="small text-muted">
                        Precision measurements for flawless comfort.
                    </p>
                </div>

                <div class="col-md-3">
                    <div class="icon-box">
                        <i class="bi bi-gem"></i>
                    </div>
                    <h5 class="mt-3">Premium Fabrics</h5>
                    <p class="small text-muted">
                        Hand-picked materials with lasting quality.
                    </p>
                </div>

                <div class="col-md-3">
                    <div class="icon-box">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h5 class="mt-3">Doorstep Service</h5>
                    <p class="small text-muted">
                        Measurement visits & delivery at your convenience.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= OUR JOURNEY ================= -->
    <section class="container py-5">
        <h2 class="section-title text-center mb-5">Our Journey</h2>

        <div class="timeline">
            <div class="timeline-item">
                <h6>2019 — The Beginning</h6>
                <p class="text-muted small">
                    Started as a small tailoring studio with a vision for perfection.
                </p>
            </div>

            <div class="timeline-item">
                <h6>2021 — Growing Trust</h6>
                <p class="text-muted small">
                    Served hundreds of customers with custom-fit garments.
                </p>
            </div>

            <div class="timeline-item">
                <h6>2024 — Digital Expansion</h6>
                <p class="text-muted small">
                    Launched online ordering with doorstep measurement service.
                </p>
            </div>
        </div>
    </section>

    <!-- ================= MISSION ================= -->
    <section class="bg-dark text-white py-5">
        <div class="container text-center">
            <h2 class="section-title mb-3">Our Mission</h2>
            <p class="mb-0">
                To redefine tailoring by blending tradition, innovation, and
                personalized service — delivering confidence stitched into every outfit.
            </p>
        </div>
    </section>

    <!-- ================= CTA ================= -->
    <section class="container py-5 text-center">
        <h3 class="fw-bold mb-3">Experience True Custom Tailoring</h3>
        <p class="text-muted mb-4">
            Designed for you. Crafted with passion.
        </p>
        <a href="shop.php" class="btn btn-dark px-4 py-2">
            Explore Collection
        </a>
    </section>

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


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

    <!-- Lootie Animation -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/script.js"></script>
</body>

</html>