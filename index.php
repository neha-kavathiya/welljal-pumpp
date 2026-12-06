<?php
session_start();
require_once "config.php";

$featuredProducts = [];

try {
    $stmt = $conn->query("
        SELECT id, name, category, details, price, image
        FROM products
        ORDER BY id DESC
        LIMIT 3
    ");
    $featuredProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $featuredProducts = [];
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Welljal Pumps | Manufacturer & Exporter</title>

<meta name="description"
      content="Welljal Pumps is a manufacturer and exporter of quality pumps and motors for domestic, agricultural and industrial applications.">

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    color: #222;
    background: #fff;
}

/* =========================
   TOP BAR
========================= */

.top-bar {
    background: #071d35;
    color: #fff;
    padding: 9px 0;
    font-size: 14px;
}

.top-bar a {
    color: #fff;
    text-decoration: none;
    margin-right: 20px;
}

.top-bar a:hover {
    color: #58b7ff;
}

/* =========================
   NAVBAR
========================= */

.navbar {
    background: #fff;
    padding: 15px 0;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    position: sticky;
    top: 0;
    z-index: 999;
}

.brand-box {
    display: flex;
    flex-direction: column;
    text-decoration: none;
}

.brand-name {
    font-size: 28px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #0876c9;
}

.brand-tagline {
    font-size: 11px;
    letter-spacing: 2px;
    color: #666;
}

.navbar-nav .nav-link {
    color: #172b4d;
    font-weight: 600;
    margin-left: 12px;
}

.navbar-nav .nav-link:hover {
    color: #0876c9;
}

/* =========================
   HERO
========================= */

.hero {
    min-height: 570px;
    display: flex;
    align-items: center;
    position: relative;

    background:
        linear-gradient(
            90deg,
            rgba(3, 25, 48, 0.92),
            rgba(3, 25, 48, 0.65)
        ),
        url('images/hero.jpg');

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.hero-content {
    max-width: 720px;
    color: #fff;
}

.hero-small {
    font-size: 15px;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: #61c1ff;
    font-weight: 700;
    margin-bottom: 15px;
}

.hero h1 {
    font-size: 55px;
    line-height: 1.1;
    font-weight: 800;
    margin-bottom: 20px;
}

.hero p {
    font-size: 19px;
    line-height: 1.7;
    color: #e9f4fc;
    margin-bottom: 30px;
}

.btn-primary-custom {
    background: #0876c9;
    color: #fff;
    border: none;
    padding: 13px 28px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 700;
    display: inline-block;
    margin-right: 10px;
}

.btn-primary-custom:hover {
    background: #055b9b;
    color: #fff;
}

.btn-outline-custom {
    border: 2px solid #fff;
    color: #fff;
    padding: 11px 26px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 700;
    display: inline-block;
}

.btn-outline-custom:hover {
    background: #fff;
    color: #071d35;
}

/* =========================
   TRUST STRIP
========================= */

.trust-section {
    background: #fff;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
    position: relative;
    margin-top: -35px;
    z-index: 5;
}

.trust-box {
    padding: 25px 15px;
    text-align: center;
    border-right: 1px solid #eee;
}

.trust-box:last-child {
    border-right: none;
}

.trust-icon {
    font-size: 30px;
    color: #0876c9;
    margin-bottom: 10px;
}

.trust-box h5 {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 5px;
}

.trust-box p {
    margin: 0;
    color: #777;
    font-size: 13px;
}

/* =========================
   SECTION
========================= */

.section {
    padding: 80px 0;
}

.section-title {
    text-align: center;
    margin-bottom: 50px;
}

.section-title span {
    color: #0876c9;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.section-title h2 {
    font-size: 38px;
    font-weight: 800;
    color: #12263f;
    margin-top: 8px;
}

.section-title p {
    max-width: 650px;
    margin: 12px auto 0;
    color: #777;
    line-height: 1.7;
}

/* =========================
   ABOUT
========================= */

.about-image {
    width: 100%;
    height: 390px;
    object-fit: cover;
    border-radius: 8px;
}

.about-content {
    padding-left: 30px;
}

.about-content h2 {
    font-size: 38px;
    font-weight: 800;
    color: #12263f;
    margin-bottom: 20px;
}

.about-content p {
    color: #666;
    line-height: 1.8;
    margin-bottom: 15px;
}

.about-list {
    list-style: none;
    padding: 0;
    margin: 20px 0;
}

.about-list li {
    margin-bottom: 10px;
    color: #444;
}

.about-list i {
    color: #0876c9;
    margin-right: 8px;
}

/* =========================
   PRODUCTS
========================= */

.product-card {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.product-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.14);
}

.product-image {
    height: 240px;
    width: 100%;
    object-fit: contain;
    background: #f6f8fa;
    padding: 15px;
}

.product-content {
    padding: 22px;
}

.product-category {
    color: #0876c9;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.product-content h4 {
    font-size: 20px;
    margin: 8px 0;
    font-weight: 700;
    color: #172b4d;
}

.product-content p {
    color: #777;
    font-size: 14px;
    line-height: 1.6;
}

.product-price {
    font-weight: 700;
    color: #0876c9;
    margin-bottom: 15px;
}

/* PROFESSIONAL PRODUCT CARD DESIGN */

.product-card {
    height: 100%;
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 35, 70, 0.08);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0, 35, 70, 0.15);
}

.product-image {
    width: 100%;
    height: 240px;
    object-fit: contain;
    padding: 18px;
    background: #f7faff;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image {
    transform: scale(1.04);
}

.product-content {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.product-category {
    color: #087dcc;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 9px;
}

.product-content h4 {
    color: #102b48;
    font-size: 19px;
    font-weight: 700;
    margin-bottom: 10px;
    min-height: 25px;
}

.product-content p {
    color: #687789;
    font-size: 14px;
    line-height: 1.7;
    min-height: 48px;
    margin-bottom: 15px;
}

.product-price {
    color: #087dcc;
    font-size: 19px;
    font-weight: 800;
    margin-bottom: 18px;
}

.product-content .btn-primary-custom {
    align-self: flex-start;
    margin-top: auto;
    border-radius: 6px;
    padding: 11px 20px;
}

/* =========================
   CTA
========================= */

.cta {
    background: #071d35;
    padding: 65px 0;
    color: #fff;
}

.cta h2 {
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 10px;
}

.cta p {
    color: #d5e4ef;
    margin-bottom: 25px;
}

/* =========================
   FOOTER
========================= */

.footer {
    background: #041321;
    color: #d5dce3;
    padding: 55px 0 20px;
}

.footer h4 {
    color: #fff;
    margin-bottom: 20px;
    font-weight: 700;
}

.footer p {
    line-height: 1.8;
    color: #aeb9c3;
}

.footer a {
    color: #aeb9c3;
    text-decoration: none;
    display: block;
    margin-bottom: 9px;
}

.footer a:hover {
    color: #58b7ff;
}

.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    margin-top: 30px;
    padding-top: 20px;
    text-align: center;
    color: #8895a1;
    font-size: 14px;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width: 991px) {

    .hero h1 {
        font-size: 42px;
    }

    .mega-menu {
        width: 100%;
    }

    .about-content {
        padding-left: 0;
        margin-top: 30px;
    }

    .trust-box {
        border-right: none;
        border-bottom: 1px solid #eee;
    }
}

@media(max-width: 576px) {

    .hero {
        min-height: 500px;
    }

    .hero h1 {
        font-size: 34px;
    }

    .hero p {
        font-size: 16px;
    }

    .section {
        padding: 55px 0;
    }

    .section-title h2 {
        font-size: 30px;
    }

    .about-content h2 {
        font-size: 30px;
    }

    .cta h2 {
        font-size: 28px;
    }
}

</style>
</head>

<body>

<!-- =========================
     TOP BAR
========================= -->

<div class="top-bar">
    <div class="container">
        <div class="d-flex justify-content-between flex-wrap">

            <div>
                <a href="mailto:info@welljalpumps.com">
                    <i class="fa-solid fa-envelope"></i>
                    info@welljalpumps.com
                </a>

                <a href="tel:+9107940084084">
                    <i class="fa-solid fa-phone"></i>
                    +91 079 40084084
                </a>
            </div>

            <div>
                <span>
                    <i class="fa-solid fa-certificate"></i>
                    ISO 9001:2015 Certified
                </span>
            </div>

        </div>
    </div>
</div>


<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar navbar-expand-lg">

<div class="container">

    <a href="index.php" class="brand-box">

        <span class="brand-name">
            WELLJAL PUMPS
        </span>

        <span class="brand-tagline">
            MANUFACTURER & EXPORTER
        </span>

    </a>


    <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar">

        <span class="navbar-toggler-icon"></span>

    </button>


    <div class="collapse navbar-collapse" id="mainNavbar">

        <ul class="navbar-nav ms-auto align-items-lg-center">

            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    Home
                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="about.php">
                    About Us
                </a>
            </li>


            <!-- PRODUCTS -->
            <li class="nav-item">
                <a class="nav-link" href="products.php">
                    Products
                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="gallery.php">
                    Gallery
                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="contact.php">
                    Contact
                </a>
            </li>


                   <?php if (isset($_SESSION["user_logged_in"]) && $_SESSION["user_logged_in"] === true): ?>

    <li class="nav-item">
        <span class="nav-link">
            <i class="fa-solid fa-user"></i>
            <?= htmlspecialchars($_SESSION["user_name"] ?? "User") ?>
        </span>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>
    </li>

             <?php else: ?>

    <li class="nav-item">
        <a class="nav-link" href="login.php">
            Login
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="register.php">
            Register
        </a>
    </li>

<?php endif; ?>

<li class="nav-item">
    <a class="nav-link" href="cart.php">
        <i class="fa-solid fa-cart-shopping"></i>
        Cart
    </a>
</li>

        </ul>

    </div>

</div>

</nav>


<!-- =========================
     HERO
========================= -->

<section class="hero">

<div class="container">

    <div class="hero-content">

        <div class="hero-small">
            Manufacturer & Exporter
        </div>

        <h1>
            Reliable Pumps.<br>
            Powerful Performance.
        </h1>

        <p>
            Welljal Pumps delivers quality pumps and motors
            designed for dependable performance across
            domestic, agricultural and industrial applications.
        </p>

        <a href="products.php"
           class="btn-primary-custom">

            Explore Products
            <i class="fa-solid fa-arrow-right"></i>

        </a>

        <a href="contact.php"
           class="btn-outline-custom">

            Contact Us

        </a>

    </div>

</div>

</section>


<!-- =========================
     TRUST
========================= -->

<section class="trust-section">

<div class="container">

<div class="row">

    <div class="col-lg-3 col-md-6">

        <div class="trust-box">

            <div class="trust-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <h5>Quality Manufacturing</h5>

            <p>
                Built with attention to quality.
            </p>

        </div>

    </div>


    <div class="col-lg-3 col-md-6">

        <div class="trust-box">

            <div class="trust-icon">
                <i class="fa-solid fa-gears"></i>
            </div>

            <h5>Reliable Performance</h5>

            <p>
                Designed for dependable operation.
            </p>

        </div>

    </div>


    <div class="col-lg-3 col-md-6">

        <div class="trust-box">

            <div class="trust-icon">
                <i class="fa-solid fa-certificate"></i>
            </div>

            <h5>ISO 9001:2015</h5>

            <p>
                Quality management certification.
            </p>

        </div>

    </div>


    <div class="col-lg-3 col-md-6">

        <div class="trust-box">

            <div class="trust-icon">
                <i class="fa-solid fa-globe"></i>
            </div>

            <h5>Manufacturer & Exporter</h5>

            <p>
                Serving diverse pump requirements.
            </p>

        </div>

    </div>

</div>

</div>

</section>


<!-- =========================
     ABOUT PREVIEW
========================= -->

<section class="section">

<div class="container">

<div class="row align-items-center">

    <div class="col-lg-6">

    
             <img src="images/gallery1.jpg" class="about-image" alt="Welljal Pumps">

    </div>


    <div class="col-lg-6">

        <div class="about-content">

            <h2>
                About Welljal Pumps
            </h2>

            <p>
                Welljal Pumps is focused on providing quality
                pumps and motors for a wide range of water,
                domestic, agricultural and industrial applications.
            </p>

            <p>
                Our product range is designed to support
                dependable performance, practical operation
                and long-term value for customers.
            </p>


            <ul class="about-list">

                <li>
                    <i class="fa-solid fa-check"></i>
                    Quality-focused manufacturing
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Wide range of pump solutions
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Domestic, agricultural & industrial applications
                </li>

            </ul>


            <a href="about.php"
               class="btn-primary-custom">

                Read More

            </a>

        </div>

    </div>

</div>

</div>

</section>


<!-- =========================
     FEATURED PRODUCTS
========================= -->

<section class="section"
         style="background:#f7f9fb;">

<div class="container">

    <div class="section-title">

        <span>Our Products</span>

        <h2>
            Featured Products
        </h2>

        <p>
            Explore some of our latest pump and motor
            products available for different applications.
        </p>

    </div>


    <div class="row g-4">

        <?php if (!empty($featuredProducts)): ?>

            <?php foreach ($featuredProducts as $product): ?>

                <div class="col-lg-4 col-md-6">

                    <div class="product-card">

                        <?php
                        $imagePath = "Admin/uploaded_img/" . $product['image'];

                        if (
                            empty($product['image']) ||
                            !file_exists($imagePath)
                        ) {
                            $imagePath = "images/product-placeholder.jpg";
                        }
                        ?>

                        <img src="<?= htmlspecialchars($imagePath) ?>"
                             class="product-image"
                             alt="<?= htmlspecialchars($product['name']) ?>">


                        <div class="product-content">

                            <div class="product-category">
                                <?= htmlspecialchars($product['category']) ?>
                            </div>

                            <h4>
                                <?= htmlspecialchars($product['name']) ?>
                             </h4>

                            <p>
                                <?= htmlspecialchars(
                                    mb_substr($product['details'] ?? '', 0, 100)
                                ) ?>
                                <?php if (strlen($product['details'] ?? '') > 100): ?>
                                    ...
                                <?php endif; ?>
                            </p>


                            <?php if (!empty($product['price'])): ?>

                                <div class="product-price">

                                    ₹<?= number_format(
                                        (float)$product['price'],
                                        2
                                    ) ?>

                                </div>

                            <?php endif; ?>


                            <a href="product_details.php?id=<?= (int)$product['id'] ?>"
                               class="btn-primary-custom">

                                View Details

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12 text-center">

                <p>
                    Products will be displayed here.
                </p>

            </div>

        <?php endif; ?>

    </div>


    <div class="text-center mt-5">

        <a href="products.php"
           class="btn-primary-custom">

            View All Products
            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

</div>

</section>


<!-- =========================
     CONTACT CTA
========================= -->

<section class="cta">

<div class="container">

<div class="row align-items-center">

    <div class="col-lg-8">

        <h2>
            Need the Right Pump for Your Application?
        </h2>

        <p>
            Contact Welljal Pumps to explore suitable
            pump and motor solutions for your requirements.
        </p>

    </div>


    <div class="col-lg-4 text-lg-end">

        <a href="contact.php"
           class="btn-outline-custom">

            Contact Us
            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

</div>

</div>

</section>


<!-- =========================
     FOOTER
========================= -->

<footer class="footer">

<div class="container">

<div class="row g-4">

    <div class="col-lg-5">

        <h4>
            WELLJAL PUMPS
        </h4>

        <p>
            Manufacturer & Exporter of pumps and motors,
            providing solutions for domestic, agricultural
            and industrial applications.
        </p>

    </div>


    <div class="col-lg-3">

        <h4>
            Quick Links
        </h4>

        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="products.php">Products</a>
        <a href="gallery.php">Gallery</a>
        <a href="contact.php">Contact</a>

    </div>


    <div class="col-lg-4">

        <h4>
            Contact Us
        </h4>

        <p>
            <i class="fa-solid fa-envelope"></i>
            info@welljalpumps.com
        </p>

        <p>
            <i class="fa-solid fa-phone"></i>
            +91 079 40084084
        </p>

        <p>
            <i class="fa-solid fa-certificate"></i>
            ISO 9001:2015 Certified
        </p>

    </div>

</div>


<div class="footer-bottom">

    © <?= date("Y") ?> Welljal Pumps.
    All Rights Reserved.

</div>

</div>

</footer>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>