<?php
require 'database/connection.php';

if(isset($_POST['submit_contact'])){

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn, "
        INSERT INTO contact_messages (name, phone, email, message)
        VALUES ('$name','$phone','$email','$message')
    ");

    // WhatsApp redirect
    $admin_phone = "91802181553"; // without +
    $wa_msg = urlencode(
        "📩 New Contact Message\n\n".
        "👤 Name: $name\n".
        "📞 Phone: $phone\n".
        "📧 Email: $email\n".
        "💬 Message: $message"
    );

    header("Location:index.php");
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Contact Us - FashionTailor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />


    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/contact.css" rel="stylesheet">
    <style>
    .contact-hero {
        background:
            linear-gradient(rgba(0, 0, 0, .65), rgba(0, 0, 0, .65)),
            url("assets/images/contact-hero.png") center/cover no-repeat;
        color: #fff;
        padding: 120px 20px;
        text-align: center;
    }

    .contact-hero h1 {
        font-size: 48px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .contact-card {
        background: #fff;
        border-radius: 16px;
        padding: 35px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, .08);
        transition: .3s;
    }

    .contact-card:hover {
        transform: translateY(-5px);
    }

    .icon-box {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #111827;
        color: #facc15;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 15px;
    }
    .contact-hero{
    background:linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
    url("assets/images/contact-hero.png") center/cover;
    padding:120px 20px;
    text-align:center;
    color:#fff;
}
.contact-form{
    background:#fff;
    padding:35px;
    border-radius:16px;
    box-shadow:0 8px 30px rgba(0,0,0,.1);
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


    <!-- HERO -->
    <section class="contact-hero">
        <h1>CONTACT US</h1>
        <p class="mt-3 fs-5">Luxury Tailoring • Personal Service • Premium Experience</p>
    </section>

    <!-- CONTACT DETAILS -->
    <section class="container py-5">
        <div class="row g-4 justify-content-center">

            <!-- ADDRESS -->
            <div class="col-md-4">
                <div class="contact-card text-center">
                    <div class="icon-box mx-auto">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h5 class="fw-bold">Our Studio</h5>
                    <p class="mb-0">
                        KALLAKARI Tailoring Studio<br>
                        Bhilwara, Rajasthan – India
                    </p>
                </div>
            </div>

            <!-- PHONE -->
            <div class="col-md-4">
                <div class="contact-card text-center">
                    <div class="icon-box mx-auto">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <h5 class="fw-bold">Call / WhatsApp</h5>
                    <p class="mb-0">
                        <a href="tel:+919876543210" class="text-decoration-none text-dark fw-semibold">
                            +91 77423 86586
                        </a><br>
                        <small class="text-muted fw-bolder">10 AM – 7 PM</small>
                    </p>
                </div>
            </div>

            <!-- EMAIL -->
            <div class="col-md-4">
                <div class="contact-card text-center">
                    <div class="icon-box mx-auto">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <h5 class="fw-bold">Email Us</h5>
                    <p class="mb-0">
                        <a href="mailto:support@kallakari.com" class="text-decoration-none text-dark fw-semibold">
                            support@kallakari.com
                        </a><br>
                        <a href="mailto:namanjain@gmail.com" class="text-decoration-none text-dark fw-semibold">
                            namanjain@gmail.com
                        </a>
                    </p>
                </div>
            </div>

        </div>
    </section>
<!-- HERO -->


<!-- CONTACT SECTION -->
<section class="container py-5">
<div class="row g-4">


    <!-- CONTACT FORM -->
    <div class="col-md-12">
        <div class="contact-form">
            <h4 class="fw-bold mb-4">Send us a message</h4>

            <form method="POST">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-semibold">Full Name</label>
                        <input type="text" name="name" required class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-semibold">Phone</label>
                        <input type="text" name="phone" required class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-semibold">Email</label>
                    <input type="email" name="email" required class="form-control">
                </div>

                <div class="mb-3">
                    <label class="fw-semibold">Message</label>
                    <textarea name="message" rows="4" required class="form-control"></textarea>
                </div>

                <button name="submit_contact" class="btn btn-dark px-5">
                    Send Message
                </button>

            </form>
        </div>
    </div>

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

    <script src="assets/js/main.js"></script>
    <script src="assets/js/script.js"></script>
</body>

</html>