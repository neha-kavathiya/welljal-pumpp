<?php

session_start();
require_once "config.php";

/* =========================
   LOGIN CHECK
========================= */

if (!isset($_SESSION["user_logged_in"]) ||
    $_SESSION["user_logged_in"] !== true) {

    header("Location: login.php");
    exit;
}


/* =========================
   CART CHECK
========================= */

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}


/* =========================
   USER DETAILS
========================= */

$user_name  = $_SESSION["user_name"] ?? "";
$user_email = $_SESSION["user_email"] ?? "";


/* =========================
   GRAND TOTAL
========================= */

$grand_total = 0;

foreach ($_SESSION['cart'] as $product) {
    $grand_total += $product['price'] * $product['quantity'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout | Welljal Pumps</title>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f7f9fb;
}

/* TOP BAR */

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
}


/* NAVBAR */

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
    padding: 0;
    align-items: center;
}

.nav-links a {
    text-decoration: none;
    color: #172b4d;
    font-weight: bold;
}

.nav-links a:hover {
    color: #0876c9;
}

.user-name {
    color: #0876c9;
    font-weight: bold;
}

.logout {
    color: #d62828 !important;
}


/* CHECKOUT */

.checkout {
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
}

.checkout-box {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px #ddd;
}

.checkout h1 {
    text-align: center;
    color: #063b6d;
    margin-bottom: 30px;
}

.checkout h2 {
    color: #0876c9;
    margin-bottom: 20px;
}

input,
textarea {
    width: 100%;
    padding: 12px;
    margin: 7px 0 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-sizing: border-box;
    font-size: 15px;
}

input[readonly] {
    background: #f1f4f7;
    color: #555;
    cursor: not-allowed;
}

textarea {
    resize: vertical;
}

.total {
    text-align: right;
    color: #063b6d;
    border-top: 1px solid #ddd;
    padding-top: 20px;
}

.buttons {
    text-align: right;
    margin-top: 20px;
}

.buttons a,
.buttons button {
    display: inline-block;
    padding: 12px 20px;
    margin-left: 8px;
    border-radius: 5px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 15px;
}

.back {
    background: #ddd;
    color: #333;
}

.order {
    background: #0876c9;
    color: white;
}

.order:hover {
    background: #063b6d;
}


/* FOOTER */

footer {
    background: #041321;
    color: white;
    text-align: center;
    padding: 25px;
}


/* MOBILE */

@media(max-width: 800px) {

    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
    }

    .buttons {
        text-align: center;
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
            <a href="index.php">
                Home
            </a>
        </li>

        <li>
            <a href="about.php">
                About Us
            </a>
        </li>

        <li>
            <a href="products.php">
                Products
            </a>
        </li>

        <li>
            <a href="gallery.php">
                Gallery
            </a>
        </li>

        <li>
            <a href="contact.php">
                Contact
            </a>
        </li>


        <?php if (
            isset($_SESSION["user_logged_in"]) &&
            $_SESSION["user_logged_in"] === true
        ): ?>

            <li>
                <span class="user-name">
                    👤 <?= htmlspecialchars($user_name) ?>
                </span>
            </li>

            <li>
                <a href="logout.php" class="logout">
                    Logout
                </a>
            </li>

        <?php else: ?>

            <li>
                <a href="login.php">
                    Login
                </a>
            </li>

            <li>
                <a href="register.php">
                    Register
                </a>
            </li>

        <?php endif; ?>


        <li>
            <a href="cart.php">
                🛒 Cart
            </a>
        </li>

    </ul>

</header>


<!-- CHECKOUT -->

<section class="checkout">

    <div class="checkout-box">

        <h1>🛒 Checkout</h1>


        <form method="POST" action="place_order.php">


            <h2>Customer Details</h2>


            <!-- NAME -->

            <label>Full Name</label>

            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($user_name) ?>"
                readonly
                required
            >


            <!-- MOBILE -->

            <label>Mobile Number</label>

            <input
                type="tel"
                name="mobile"
                pattern="[0-9]{10}"
                maxlength="10"
                placeholder="Enter 10 digit mobile number"
                required
            >


            <!-- EMAIL -->

            <label>Email</label>

            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($user_email) ?>"
                readonly
                required
            >


            <!-- ADDRESS -->

            <label>Address</label>

            <textarea
                name="address"
                rows="4"
                placeholder="Enter your full address"
                required
            ></textarea>


            <!-- CITY -->

            <label>City</label>

            <input
                type="text"
                name="city"
                placeholder="Enter city"
                required
            >


            <!-- PINCODE -->

            <label>Pincode</label>

            <input
                type="text"
                name="pincode"
                pattern="[0-9]{6}"
                maxlength="6"
                placeholder="Enter 6 digit pincode"
                required
            >


            <!-- TOTAL -->

            <div class="total">

                <h2>
                    Grand Total:
                    ₹<?= number_format($grand_total) ?>
                </h2>

            </div>


            <!-- BUTTONS -->

            <div class="buttons">

                <a href="cart.php" class="back">
                    ← Back to Cart
                </a>

                <button
                    type="submit"
                    name="place_order"
                    class="order"
                >
                    ✅ Place Final Order
                </button>

            </div>

        </form>

    </div>

</section>


<!-- FOOTER -->

<footer>

    © 2026 Welljal Pumps |
    Manufacturer & Exporter

</footer>


</body>

</html>