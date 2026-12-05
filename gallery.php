<?php
session_start();
require_once "config.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Gallery | Welljal Pumps</title>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f7f9fb;
}

.top-bar {
    background: #071d35;
    color: white;
    padding: 9px 6%;
    display: flex;
    justify-content: space-between;
    font-size: 14px;
}

.top-bar a {
    color: white;
    text-decoration: none;
    margin-right: 15px;
}

.navbar {
    background: white;
    padding: 15px 6%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 3px 15px #ddd;
}

.logo {
    font-size: 26px;
    font-weight: bold;
    color: #0876c9;
}

.tagline {
    font-size: 11px;
    color: #666;
    letter-spacing: 2px;
}

.nav-links {
    display: flex;
    list-style: none;
    gap: 18px;
    margin: 0;
}

.nav-links a {
    text-decoration: none;
    color: #172b4d;
    font-weight: bold;
}

.nav-links a:hover,
.nav-links .active {
    color: #0876c9;
}

.hero {
    background:
        linear-gradient(rgba(3,25,48,.75),rgba(3,25,48,.75)),
        url("images/hero.jpg") center/cover;

    padding: 75px 20px;
    text-align: center;
    color: white;
}

.hero h1 {
    font-size: 45px;
    margin-bottom: 10px;
}

.gallery {
    padding: 60px 6%;
}

.gallery h2 {
    text-align: center;
    color: #063b6d;
    margin-bottom: 35px;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.gallery-grid img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 4px 15px #ddd;
}

footer {
    background: #041321;
    color: white;
    text-align: center;
    padding: 25px;
}

@media(max-width: 800px) {

    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
    }

    .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 500px) {

    .gallery-grid {
        grid-template-columns: 1fr;
    }

}

</style>

</head>

<body>


<!-- TOP BAR -->

<div class="top-bar">

    <div>

        Email:

        <a href="mailto:info@welljalpumps.com">
            info@welljalpumps.com
        </a>

        |

        Phone:

        <a href="tel:+9107940084084">
            +91 079 40084084
        </a>

    </div>

    <div>
        ISO 9001:2015 Certified
    </div>

</div>


<!-- NAVBAR -->

<header class="navbar">

    <div>

        <div class="logo">
            WELLJAL PUMPS
        </div>

        <div class="tagline">
            MANUFACTURER & EXPORTER
        </div>

    </div>


    <ul class="nav-links">

        <li>
            <a href="index.php">Home</a>
        </li>

        <li>
            <a href="about.php">About Us</a>
        </li>

        <li>
            <a href="products.php">Products</a>
        </li>

        <li>
            <a href="gallery.php" class="active">
                Gallery
            </a>
        </li>

        <li>
            <a href="contact.php">Contact</a>
        </li>


        <?php if (
            isset($_SESSION["user_logged_in"]) &&
            $_SESSION["user_logged_in"] === true
        ): ?>

            <li>
                <span style="color:#0876c9; font-weight:bold;">
                    👤 <?= htmlspecialchars($_SESSION["user_name"] ?? "User") ?>
                </span>
            </li>

            <li>
                <a href="logout.php" style="color:#d62828;">
                    Logout
                </a>
            </li>

        <?php else: ?>

            <li>
                <a href="login.php">Login</a>
            </li>

            <li>
                <a href="register.php">Register</a>
            </li>

        <?php endif; ?>


        <li>
            <a href="cart.php">🛒 Cart</a>
        </li>

    </ul>

</header>


<!-- HERO -->

<section class="hero">

    <h1>Our Gallery</h1>

    <p>
        Manufacturing Unit & Product Showcase
    </p>

</section>


<!-- GALLERY -->

<section class="gallery">

    <h2>Factory & Products</h2>

    <div class="gallery-grid">

        <img src="images/gallery1.jpg" alt="Welljal Pumps">

        <img src="images/gallery2.jpg" alt="Welljal Pumps">

        <img src="images/gallery3.jpg" alt="Welljal Pumps">

        <img src="images/gallery4.jpg" alt="Welljal Pumps">

        <img src="images/gallery5.jpg" alt="Welljal Pumps">

        <img src="images/gallery6.jpg" alt="Welljal Pumps">

        <img src="images/gallery1.jpg" alt="Welljal Pumps">

        <img src="images/gallery2.jpg" alt="Welljal Pumps">

    </div>

</section>


<!-- FOOTER -->

<footer>

    © 2026 Welljal Pumps |
    Manufacturer & Exporter

</footer>


</body>

</html>

