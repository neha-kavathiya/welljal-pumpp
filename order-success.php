<?php

session_start();
require_once "config.php";

$order_id = $_GET['order_id'] ?? 0;

if (!$order_id) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT *
    FROM orders
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([':id' => $order_id]);

$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<h2 style='text-align:center;margin-top:100px;'>Order not found.</h2>";
    echo "<p style='text-align:center;'>
            <a href='index.php'>Back to Home</a>
          </p>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Order Successful | Welljal Pumps</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f7fb;
    color: #172b4d;
}

/* TOP BAR */

.top-bar {
    background: #071d35;
    color: white;
    padding: 9px 5%;
    display: flex;
    justify-content: space-between;
    font-size: 14px;
}

.top-bar span {
    margin-right: 20px;
}

/* NAVBAR */

.navbar {
    background: white;
    padding: 15px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
}

.brand {
    text-decoration: none;
}

.brand-name {
    display: block;
    font-size: 27px;
    font-weight: 800;
    color: #0876c9;
    letter-spacing: 1px;
}

.brand-tagline {
    font-size: 10px;
    color: #666;
    letter-spacing: 2px;
}

.nav-links {
    display: flex;
    gap: 22px;
    align-items: center;
}

.nav-links a {
    text-decoration: none;
    color: #172b4d;
    font-weight: 600;
}

.nav-links a:hover {
    color: #0876c9;
}

/* SUCCESS */

.success-container {
    width: 92%;
    max-width: 700px;
    margin: 60px auto;
    background: white;
    padding: 40px;
    border-radius: 14px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.10);
    text-align: center;
}

.success-icon {
    font-size: 65px;
    margin-bottom: 10px;
}

.success-container h1 {
    color: #198754;
    margin: 10px 0;
}

.success-container > p {
    color: #666;
}

.order-box {
    text-align: left;
    margin-top: 30px;
    padding: 22px;
    background: #f7f9fc;
    border-radius: 10px;
}

.order-box p {
    margin: 13px 0;
    line-height: 1.5;
}

.order-box strong {
    color: #0b4d91;
}

.status {
    display: inline-block;
    padding: 6px 14px;
    background: #fff3cd;
    color: #856404;
    border-radius: 20px;
    font-weight: bold;
}

.button-group {
    margin-top: 30px;
}

.btn {
    display: inline-block;
    padding: 12px 22px;
    margin: 5px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}

.btn-home {
    background: #0876c9;
    color: white;
}

.btn-products {
    background: #198754;
    color: white;
}

.btn:hover {
    opacity: 0.9;
}

/* FOOTER */

footer {
    background: #071d35;
    color: white;
    text-align: center;
    padding: 22px;
    margin-top: 40px;
}

/* MOBILE */

@media(max-width: 800px) {

    .top-bar {
        flex-direction: column;
        gap: 5px;
        text-align: center;
    }

    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
    }

}

@media(max-width: 600px) {

    .success-container {
        padding: 25px 18px;
        margin: 35px auto;
    }

    .btn {
        display: block;
        margin: 10px 0;
    }

}

</style>

</head>

<body>

<!-- TOP BAR -->

<div class="top-bar">

    <div>
        <span>📧 info@welljalpumps.com</span>
        <span>📞 +91 079 40084084</span>
    </div>

    <div>
        ISO 9001:2015 Certified
    </div>

</div>


<!-- NAVBAR -->

<nav class="navbar">

    <a href="index.php" class="brand">
        <span class="brand-name">WELLJAL PUMPS</span>
        <span class="brand-tagline">MANUFACTURER & EXPORTER</span>
    </a>

    <div class="nav-links">

        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="products.php">Products</a>
        <a href="gallery.php">Gallery</a>
        <a href="contact.php">Contact</a>
        

        <?php if (isset($_SESSION["user_logged_in"]) && $_SESSION["user_logged_in"] === true): ?>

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
        

    </div>

</nav>


<!-- SUCCESS BOX -->

<div class="success-container">

    <div class="success-icon">✅</div>

    <h1>Order Placed Successfully!</h1>

    <p>
        Thank you for shopping with
        <strong>Welljal Pumps</strong>.
    </p>


    <div class="order-box">

        <p>
            <strong>Order ID:</strong>
            #<?php echo htmlspecialchars($order['id']); ?>
        </p>

        <p>
            <strong>Customer Name:</strong>
            <?php echo htmlspecialchars($order['name']); ?>
        </p>

        <p>
            <strong>Mobile:</strong>
            <?php echo htmlspecialchars($order['number']); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php echo htmlspecialchars($order['email']); ?>
        </p>

        <p>
            <strong>Products:</strong>
            <?php echo htmlspecialchars($order['total_products']); ?>
        </p>

        <p>
            <strong>Total Amount:</strong>
            ₹<?php echo number_format($order['total_price']); ?>
        </p>

        <p>
            <strong>Order Date:</strong>
            <?php echo htmlspecialchars($order['placed_on']); ?>
        </p>

        <p>
            <strong>Payment:</strong>
            <?php echo htmlspecialchars($order['method']); ?>
        </p>

        <p>
            <strong>Order Status:</strong>

            <span class="status">
                <?php echo htmlspecialchars($order['order_status']); ?>
            </span>

        </p>

        <p>
            <strong>Address:</strong><br>
            <?php echo htmlspecialchars($order['address']); ?>
        </p>

    </div>


    <div class="button-group">

        <a href="index.php" class="btn btn-home">
            🏠 Back to Home
        </a>

        <a href="products.php" class="btn btn-products">
            🛒 Continue Shopping
        </a>

    </div>

</div>


<!-- FOOTER -->

<footer>

    © 2026 Welljal Pumps. All Rights Reserved.

</footer>

</body>

</html>