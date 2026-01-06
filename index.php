<?php
require 'database/connection.php';
?>
<!doctype html>
<html lang="en">

<head>
<!-- TAB ICON (SVG – MAIN) -->
<link rel="icon" type="image/svg+xml" href="assets/favicon/favicon.svg">

<!-- FALLBACK -->
<link rel="icon" href="assets/favicon/favicon.ico">

<!-- MOBILE -->
<link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">

<meta name="theme-color" content="#000000">


    

    <meta charset="utf-8">
    <title>Fashion Tailor Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />


    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="assets/css/style.css" rel="stylesheet">
</head>
<style>

</style>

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


    <!-- ================= SLIDER SECTION ================= -->

    <!-- ============ CUSTOM DESIGN FULL HERO SECTION (FIXED) ============ -->
    <section class="custom-hero">

        <div class="container h-100">
            <div class="row align-items-center h-100">

                <!-- LEFT SIDE : MODEL SLIDESHOW -->
                <div class="col-md-6 custom-slider">
                    <img src="assets/1.jpg" class="model-img active">
                    <img src="assets/custom/model2.png" class="model-img">
                    <img src="assets/custom/model3.jpeg" class="model-img">
                </div>

                <!-- RIGHT SIDE : TEXT + FEATURES -->
                <div class="col-md-6 custom-content">

                    <h2 class="custom-title">Hassle-Free Custom Clothing</h2>

                    <p class="custom-subtitle">
                        Doorstep measurements, premium stitching, fast delivery —
                        tailored exactly for you.
                    </p>

                    <div class="custom-feature-grid">

                        <div class="feature-box text-center">
                            <img src="assets/icons/home-measure.png" class="feature-icon">
                            <h5>Home Measurement</h5>
                        </div>

                        <div class="feature-box text-center">
                            <img src="assets/icons/delivery.png" class="feature-icon">
                            <h5>On-Time Delivery</h5>
                        </div>

                    </div>

                    <a href="#" class="btn custom-btn">Book Design Appointment</a>

                </div>

            </div>
        </div>

    </section>


    <!-- ================= NEW ARRIVALS CIRCLE SECTION ================= -->
    <section class="new-arrivals container py-5">

        <h2 class="section-title text-center mb-5">Our Collections</h2>

        <div class="row justify-content-center text-center ">

            <!-- Circle Item 1 -->
            <div class="col-6 col-md-3 mb-4">
                <a href="shop.php" class="arrival-link text-decoration-none">
                    <div class="arrival-circle">
                        <a href="shop.php?category=italian-pants"><img src="assets/new-arrivals/pants.jpeg"
                                alt="Pants"></a>
                    </div>
                    <h5 class="arrival-name">Pants</h5>
                </a>
            </div>

            <!-- Circle Item 2 -->
            <div class="col-6 col-md-3 mb-4">
                <a href="shop.php" class="arrival-link text-decoration-none">
                    <div class="arrival-circle">
                        <a href="shop.php?category=shirts"><img src="assets/new-arrivals/shirts.png" alt="Shirts"></a>
                    </div>
                    <h5 class="arrival-name">Shirts</h5>
                </a>
            </div>

            <!-- Circle Item 4 -->
            <div class="col-6 col-md-3 mb-4">
                <a href="shop.php" class="arrival-link text-decoration-none">
                    <div class="arrival-circle">
                        <a href="shop.php?category=single-breasted"><img src="assets/new-arrivals/blazer.jpeg"
                                alt="Blazers"></a>
                    </div>
                    <h5 class="arrival-name">Blazers</h5>
                </a>
            </div>
            <!-- Circle Item 3 -->
            <div class="col-6 col-md-3 mb-4">
                <a href="shop.php" class="arrival-link text-decoration-none">
                    <div class="arrival-circle">
                        <a href="shop.php?category=single-breasted"> <img src="assets/new-arrivals/suits.png"
                                alt="Suits"></a>
                    </div>
                    <h5 class="arrival-name">Suits</h5>
                </a>
            </div>


        </div>

    </section>

    <!-- ================= FEATURED CATEGORIES ================= -->
    <section class="featured-categories container py-5">

        <h2 class="section-title text-center mb-5">FEATURED CATEGORIES</h2>

        <div class="row g-4">

            <!-- CATEGORY CARD 1 -->
            <div class="col-12 col-md-3">
                <a href="shop.php?category=shirts" class="fc-card">
                    <div class="fc-img">
                        <a href="shop.php?category=shirts"><img src="assets/categories/shirts.png" alt="Shirts"></a>
                    </div>
                    <span class="fc-badge">BEST SELLER</span>
                    <h5 class="fc-title">Shirts</h5>
                    <p class="fc-price">MRP ₹ 2,619 <span>₹ 2,799</span></p>
                </a>
            </div>

            <!-- CATEGORY CARD 2 -->
            <div class="col-12 col-md-3">
                <a href="shop.php?category=pants" class="fc-card">
                    <div class="fc-img">
                        <a href="shop.php?category=italian-pants"> <img src="assets/categories/pants.jpeg"
                                alt="Pants"></a>
                    </div>
                    <span class="fc-badge">BEST SELLER</span>
                    <h5 class="fc-title">Pants</h5>
                    <p class="fc-price">MRP ₹ 2,619 <span>₹ 2,799</span></p>
                </a>
            </div>

            <!-- CATEGORY CARD 3 -->
            <div class="col-12 col-md-3">
                <a href="shop.php?category=shirts" class="fc-card">
                    <div class="fc-img">
                        <a href="shop.php?category=single-breasted"><img src="assets/categories/blazer.jpeg"
                                alt="Brown Shirt"></a>
                    </div>
                    <span class="fc-badge">BEST SELLER</span>
                    <h5 class="fc-title">Blazers</h5>
                    <p class="fc-price">MRP ₹ 2,249 <span>₹ 2,399</span></p>
                </a>
            </div>

            <!-- CATEGORY CARD 4 -->
            <div class="col-12 col-md-3">
                <a href="shop.php?category=formal" class="fc-card">
                    <div class="fc-img">
                        <a href="shop.php?category=single-breasted"><img src="assets/categories/suits.png"
                                alt="Formal Wear"></a>
                    </div>
                    <span class="fc-badge">BEST SELLER</span>
                    <h5 class="fc-title">Suits</h5>
                    <p class="fc-price">MRP ₹ 2,059 <span>₹ 2,199</span></p>
                </a>
            </div>

        </div>

        <!-- View All button -->
        <div class="text-center mt-4">
            <a href="shop.php" class="fc-viewall-btn">VIEW ALL</a>
        </div>

    </section>








    <!-- ================= BRAND STORY SECTION ================= -->
    <section class="brand-story container py-5">

        <div class="row align-items-center">

            <!-- LEFT IMAGE -->
            <div class="col-md-6">
                <div class="brand-img">
                    <img src="assets/mnt/BrandStoryImage.png" alt="Our Brand Story">
                </div>
            </div>

            <!-- RIGHT CONTENT -->
            <div class="col-md-6">

                <h2 class="brand-title mb-3">Our Story</h2>

                <p class="brand-text">
                    Built from a passion for premium craftsmanship, FashionTailor began with a simple belief —
                    every man deserves clothing that fits perfectly, feels luxurious, and lasts for years.
                </p>

                <p class="brand-text">
                    From handcrafted stitching to doorstep measurements, we blend traditional tailoring with
                    modern design sensibilities. Every outfit is made with precision, care, and a commitment to quality.
                </p>

                <p class="brand-text">
                    Today, we continue to redefine menswear — ensuring style, comfort, and class for every occasion.
                </p>

            </div>

        </div>

    </section>



    <!-- ================= CUSTOMER REVIEWS ================= -->
    <section class="reviews-section container py-5">

        <h2 class="reviews-title text-center mb-5">What Our Customers Say</h2>

        <div class="row g-4">

            <!-- Review 1 -->
            <div class="col-12 col-md-4">
                <div class="review-card">
                    <div class="review-top">
                        <img src="assets/reviews/user1.jpg" class="review-img">
                        <h5 class="review-name">Rohan Sharma</h5>
                    </div>

                    <div class="review-stars">★★★★★</div>

                    <p class="review-text">
                        “Perfect stitching and premium quality fabrics. The doorstep measurement service is amazing!”
                    </p>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="col-12 col-md-4">
                <div class="review-card">
                    <div class="review-top">
                        <img src="assets/reviews/user2.png" class="review-img">
                        <h5 class="review-name">Amit Verma</h5>
                    </div>

                    <div class="review-stars">★★★★★</div>

                    <p class="review-text">
                        “Loved the fitting! Delivery was fast and totally worth it. Highly recommended!”
                    </p>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="col-12 col-md-4">
                <div class="review-card">
                    <div class="review-top">
                        <img src="assets/reviews/user3.jpg" class="review-img">
                        <h5 class="review-name">Vikas Singh</h5>
                    </div>

                    <div class="review-stars">★★★★★</div>

                    <p class="review-text">
                        “Great quality tailoring. The fabric feels premium and the finishing is excellent.”
                    </p>
                </div>
            </div>

        </div>

    </section>

    <!-- ================= HASHTAG GALLERY ================= -->
    <section class="hashtag-gallery container py-5">

        <h2 class="hashtag-title text-center mb-5">#FashionTailorMen</h2>

        <div class="row g-4 justify-content-center gap-5">

            <!-- Image 1 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="gallery-box">
                  <a href="shop.php?category=single-breasted">  <img src="assets/hashtag/1.avif" alt=""></a>
                </div>
            </div>

            <!-- Image 2 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="gallery-box">
                   <a href="shop.php?category=italian-pants"> <img src="assets/hashtag/2.webp" alt=""></a>
                </div>
            </div>

            <!-- Image 3 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="gallery-box">
                   <a href="shop.php?category=shirts"> <img src="assets/hashtag/3.avif" alt=""></a>
                </div>
            </div>

            <!-- Image 4 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="gallery-box">
                      <a href="shop.php?category=single-breasted"><img src="assets/hashtag/4.avif" alt=""></a>
                </div>
            </div>

            <!-- Image 5 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="gallery-box">
                  <a href="shop.php?category=shirts">  <img src="assets/hashtag/5.avif" alt=""></a>
                </div>
            </div>

            <!-- Image 6 -->


        </div>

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