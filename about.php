<?php

session_start();
require_once "config.php";

/* =========================
   PRODUCT IMAGE FOR ABOUT
========================= */

$aboutImage = "images/about.jpg";

try {
    $stmt = $conn->query("
        SELECT image
        FROM products
        WHERE image IS NOT NULL
        AND image != ''
        ORDER BY id DESC
        LIMIT 1
    ");

    $productImage = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!empty($productImage['image'])) {

        $possibleImage = "Admin/uploaded_img/" . $productImage['image'];

        if (file_exists($possibleImage)) {
            $aboutImage = $possibleImage;
        }
    }

} catch (Exception $e) {
    // Keep default image
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>About Us | Welljal Pumps</title>

<meta name="description"
      content="Learn about Welljal Pumps, manufacturer and exporter of pumps and motors.">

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
   PAGE HERO
========================= */

.page-hero {
    min-height: 330px;

    display: flex;
    align-items: center;

    background:
        linear-gradient(
            rgba(3, 25, 48, 0.78),
            rgba(3, 25, 48, 0.78)
        ),
        url('images/hero.jpg');

    background-size: cover;
    background-position: center;

    color: #fff;
}

.page-hero-content {
    max-width: 750px;
}

.page-hero span {
    color: #61c1ff;
    text-transform: uppercase;
    letter-spacing: 3px;
    font-size: 14px;
    font-weight: 700;
}

.page-hero h1 {
    font-size: 50px;
    font-weight: 800;
    margin: 12px 0;
}

.page-hero p {
    color: #e3edf5;
    font-size: 17px;
    line-height: 1.7;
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
    color: #12263f;
    font-size: 38px;
    font-weight: 800;
    margin-top: 8px;
}

.section-title p {
    max-width: 680px;
    margin: 12px auto 0;
    color: #777;
    line-height: 1.7;
}


/* =========================
   ABOUT INTRO
========================= */

.about-image {
    width: 100%;
    height: 440px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.12);
}

.about-content {
    padding-left: 35px;
}

.about-content h2 {
    font-size: 38px;
    font-weight: 800;
    color: #12263f;
    margin-bottom: 20px;
}

.about-content p {
    color: #666;
    line-height: 1.9;
    margin-bottom: 15px;
}


/* =========================
   INFO CARDS
========================= */

.info-card {
    height: 100%;
    background: #fff;
    padding: 35px 28px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 5px 25px rgba(0,0,0,0.07);
    transition: 0.3s;
}

.info-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.12);
}

.info-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 20px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #eaf6ff;
    color: #0876c9;

    font-size: 27px;
}

.info-card h3 {
    font-size: 23px;
    color: #12263f;
    font-weight: 700;
    margin-bottom: 15px;
}

.info-card p {
    color: #777;
    line-height: 1.7;
    margin: 0;
}


/* =========================
   QUALITY
========================= */

.quality-section {
    background: #f7f9fb;
}

.quality-list {
    list-style: none;
    padding: 0;
}

.quality-list li {
    margin-bottom: 18px;
    color: #555;
    font-size: 16px;
}

.quality-list i {
    color: #0876c9;
    margin-right: 10px;
}


/* =========================
   APPLICATIONS
========================= */

.application-card {
    background: #fff;
    border-radius: 10px;
    padding: 30px 20px;
    text-align: center;
    height: 100%;
    border: 1px solid #eee;
    transition: 0.3s;
}

.application-card:hover {
    border-color: #0876c9;
    transform: translateY(-5px);
}

.application-card i {
    font-size: 35px;
    color: #0876c9;
    margin-bottom: 18px;
}

.application-card h4 {
    color: #12263f;
    font-size: 19px;
    font-weight: 700;
}

.application-card p {
    color: #777;
    font-size: 14px;
    line-height: 1.6;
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

.btn-primary-custom {
    background: #0876c9;
    color: #fff;
    border: none;
    padding: 13px 28px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 700;
    display: inline-block;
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
.about-content {
        padding-left: 0;
        margin-top: 30px;
    }

    .page-hero h1 {
        font-size: 40px;
    }
}

@media(max-width: 576px) {

    .page-hero {
        min-height: 280px;
    }

    .page-hero h1 {
        font-size: 32px;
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


<a href="index.php"
   class="brand-box">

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


<div class="collapse navbar-collapse"
     id="mainNavbar">


<ul class="navbar-nav ms-auto align-items-lg-center">


<li class="nav-item">

    <a class="nav-link"
       href="index.php">

        Home

    </a>

</li>


<li class="nav-item">

    <a class="nav-link active"
       href="about.php">

        About Us

    </a>

</li>


<!-- PRODUCTS: DIRECT LINK, NO DROPDOWN -->
<li class="nav-item">
    <a class="nav-link" href="products.php">
        Products
    </a>
</li>

<li class="nav-item">

<a class="nav-link"
   href="gallery.php">

    Gallery

</a>

</li>


<li class="nav-item">

<a class="nav-link"
   href="contact.php">

    Contact

</a>

</li>


<!-- =========================
     LOGIN USER
========================= -->

<?php if (
    isset($_SESSION["user_logged_in"]) &&
    $_SESSION["user_logged_in"] === true
): ?>

<li class="nav-item">

    <span class="nav-link"
          style="color:#0876c9; font-weight:700;">

        <i class="fa-solid fa-user"></i>

        <?= htmlspecialchars($_SESSION["user_name"] ?? "User") ?>

    </span>

</li>


<li class="nav-item">

    <a class="nav-link"
       href="logout.php"
       style="color:#d62828;">

        <i class="fa-solid fa-right-from-bracket"></i>

        Logout

    </a>

</li>

<?php else: ?>

<li class="nav-item">

    <a class="nav-link"
       href="login.php">

        Login

    </a>

</li>


<li class="nav-item">

    <a class="nav-link"
       href="register.php">

        Register

    </a>

</li>

<?php endif; ?>


<!-- CART -->

<li class="nav-item">

<a class="nav-link"
   href="cart.php">

    <i class="fa-solid fa-cart-shopping"></i>

    Cart

</a>

</li>


</ul>

</div>

</div>

</nav>



<!-- =========================
     PAGE HERO
========================= -->

<section class="page-hero">

<div class="container">

<div class="page-hero-content">

<span>
    About Welljal Pumps
</span>

<h1>
    Powering Reliable Water Solutions
</h1>

<p>
    Learn more about our approach to quality pumps,
    motors and dependable water-management solutions.
</p>

</div>

</div>

</section>



<!-- =========================
     WHO WE ARE
========================= -->

<section class="section">

<div class="container">

<div class="row align-items-center">


<div class="col-lg-6">

<img src="<?= htmlspecialchars($aboutImage) ?>"
     class="about-image"
     alt="Welljal Pumps">

</div>


<div class="col-lg-6">

<div class="about-content">


<h2>
    Who We Are
</h2>


<p>
    <strong>Welljal Pumps</strong> is a manufacturer
    and exporter focused on pumps and motors for
    a wide range of applications.
</p>


<p>
    Our product range is intended to support
    domestic, agricultural and industrial water
    requirements with practical and dependable
    pump solutions.
</p>


<p>
    We focus on product quality, reliable performance
    and customer-oriented solutions while building
    a strong and professional presence in the pump
    industry.
</p>


<a href="products.php"
   class="btn-primary-custom">

    Explore Our Products

    <i class="fa-solid fa-arrow-right"></i>

</a>


</div>

</div>


</div>

</div>

</section>



<!-- =========================
     MISSION / VISION
========================= -->

<section class="section"
         style="background:#f7f9fb;">

<div class="container">


<div class="section-title">

<span>
    Our Direction
</span>

<h2>
    Mission & Vision
</h2>

<p>
    Our focus is on delivering practical pump solutions
    while building long-term trust with customers.
</p>

</div>


<div class="row g-4">


<div class="col-lg-6">

<div class="info-card">

<div class="info-icon">

<i class="fa-solid fa-bullseye"></i>

</div>


<h3>
    Our Mission
</h3>


<p>
    To provide quality pumps and motors that meet
    practical customer requirements and support
    reliable water and fluid-management applications.
</p>

</div>

</div>


<div class="col-lg-6">

<div class="info-card">

<div class="info-icon">

<i class="fa-solid fa-eye"></i>

</div>


<h3>
    Our Vision
</h3>


<p>
    To develop Welljal Pumps as a trusted name in
    pump and motor solutions through quality,
    innovation, dependable service and customer
    satisfaction.
</p>

</div>

</div>


</div>

</div>

</section>



<!-- =========================
     QUALITY
========================= -->

<section class="section quality-section">

<div class="container">


<div class="row align-items-center">


<div class="col-lg-6">

<div class="section-title text-start mb-4">

<span>
    Quality First
</span>

<h2>
    Our Quality Commitment
</h2>

<p>
    Quality is an important part of our approach
    to products and customer service.
</p>

</div>


<ul class="quality-list">

<li>
    <i class="fa-solid fa-circle-check"></i>
    Focus on reliable pump and motor solutions
</li>

<li>
    <i class="fa-solid fa-circle-check"></i>
    Product selection for different applications
</li>

<li>
    <i class="fa-solid fa-circle-check"></i>
    Attention to practical performance requirements
</li>

<li>
    <i class="fa-solid fa-circle-check"></i>
    Customer-oriented approach
</li>

<li>
    <i class="fa-solid fa-circle-check"></i>
    ISO 9001:2015 certified quality management
</li>

</ul>

</div>


<div class="col-lg-6">

<div class="info-card">

<div class="info-icon">

<i class="fa-solid fa-certificate"></i>

</div>


<h3>
    ISO 9001:2015 Certified
</h3>


<p>
    Our company highlights ISO 9001:2015 certification
    as part of its commitment to quality management
    and consistent business processes.
</p>

</div>

</div>


</div>

</div>

</section>



<!-- =========================
     WHY CHOOSE US
========================= -->

<section class="section">

<div class="container">


<div class="section-title">

<span>
    Our Strengths
</span>

<h2>
    Why Welljal Pumps
</h2>

<p>
    We focus on providing practical solutions for
    different pump and motor requirements.
</p>

</div>


<div class="row g-4">


<div class="col-lg-4 col-md-6">

<div class="info-card">

<div class="info-icon">

<i class="fa-solid fa-gears"></i>

</div>

<h3>
    Wide Product Range
</h3>

<p>
    Multiple pump and motor categories for
    different domestic, agricultural and
    industrial requirements.
</p>

</div>

</div>


<div class="col-lg-4 col-md-6">

<div class="info-card">

<div class="info-icon">

<i class="fa-solid fa-shield-halved"></i>

</div>

<h3>
    Quality Focus
</h3>

<p>
    A quality-focused approach to product
    selection, performance and customer
    requirements.
</p>

</div>

</div>


<div class="col-lg-4 col-md-6">

<div class="info-card">

<div class="info-icon">

<i class="fa-solid fa-headset"></i>

</div>

<h3>
    Customer Support
</h3>

<p>
    We aim to understand customer requirements
    and provide suitable pump solutions.
</p>

</div>

</div>


</div>

</div>

</section>



<!-- =========================
     APPLICATIONS
========================= -->

<section class="section"
         style="background:#f7f9fb;">

<div class="container">


<div class="section-title">

<span>
    Applications
</span>

<h2>
    Solutions For Different Needs
</h2>

<p>
    Our pump categories are designed for a variety
    of water and fluid-management applications.
</p>

</div>


<div class="row g-4">


<div class="col-lg-4 col-md-6">

<div class="application-card">

<i class="fa-solid fa-house"></i>

<h4>
    Domestic
</h4>

<p>
    Pump solutions for residential water
    supply and everyday household needs.
</p>

</div>

</div>


<div class="col-lg-4 col-md-6">

<div class="application-card">

<i class="fa-solid fa-seedling"></i>

<h4>
    Agriculture
</h4>

<p>
    Pump solutions for agricultural water
    supply and irrigation requirements.
</p>

</div>

</div>


<div class="col-lg-4 col-md-6">

<div class="application-card">

<i class="fa-solid fa-industry"></i>

<h4>
    Industrial
</h4>

<p>
    Pump and motor solutions for various
    industrial water-management applications.
</p>

</div>

</div>


</div>

</div>

</section>



<!-- =========================
     CTA
========================= -->

<section class="cta">

<div class="container">

<div class="row align-items-center">


<div class="col-lg-8">

<h2>
    Looking for the Right Pump Solution?
</h2>

<p>
    Explore our products or contact Welljal Pumps
    for your requirements.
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

<a href="index.php">
    Home
</a>

<a href="about.php">
    About Us
</a>

<a href="products.php">
    Products
</a>

<a href="gallery.php">
    Gallery
</a>

<a href="contact.php">
    Contact
</a>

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