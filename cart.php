<?php
session_start();
require_once "config.php";

/* =========================
   SESSION CART
========================= */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* =========================
   GET LOGGED-IN USER ID
========================= */
$user_id = (int)($_SESSION['user_id'] ?? 0);

/*
 * If user_id is missing but email exists,
 * get user ID from database.
 */
if ($user_id <= 0 && !empty($_SESSION['user_email'])) {

    $userStmt = $conn->prepare("
        SELECT id
        FROM users
        WHERE email = ?
        AND user_type = 'user'
        LIMIT 1
    ");

    $userStmt->execute([$_SESSION['user_email']]);
    $user = $userStmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $user_id = (int)$user['id'];
        $_SESSION['user_id'] = $user_id;
    }
}


/* =========================
   LOAD CART FROM DATABASE
========================= */
if ($user_id > 0) {

    $stmt = $conn->prepare("
        SELECT pid, name, price, quantity, image
        FROM cart
        WHERE user_id = ?
        ORDER BY id ASC
    ");

    $stmt->execute([$user_id]);

    $dbCart = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /*
     * Database is the main cart source
     */
    $_SESSION['cart'] = [];

    foreach ($dbCart as $row) {

        $_SESSION['cart'][(int)$row['pid']] = [
            'name' => $row['name'],
            'price' => (float)$row['price'],
            'image' => $row['image'],
            'quantity' => (int)$row['quantity']
        ];
    }
}


/* =========================
   REMOVE PRODUCT
========================= */
if (isset($_GET['remove'])) {

    $id = (int)$_GET['remove'];

    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }

    if ($user_id > 0) {

        $stmt = $conn->prepare("
            DELETE FROM cart
            WHERE user_id = ?
            AND pid = ?
        ");

        $stmt->execute([$user_id, $id]);
    }

    header("Location: cart.php");
    exit;
}


/* =========================
   INCREASE / DECREASE
========================= */
if (isset($_GET['action']) && isset($_GET['id'])) {

    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if (isset($_SESSION['cart'][$id])) {

        if ($action === 'increase') {

            $_SESSION['cart'][$id]['quantity']++;
        }

        if ($action === 'decrease') {

            $_SESSION['cart'][$id]['quantity']--;

            if ($_SESSION['cart'][$id]['quantity'] <= 0) {

                unset($_SESSION['cart'][$id]);
            }
        }

        /* Update database */
        if ($user_id > 0) {

            if (isset($_SESSION['cart'][$id])) {

                $stmt = $conn->prepare("
                    UPDATE cart
                    SET quantity = ?
                    WHERE user_id = ?
                    AND pid = ?
                ");

                $stmt->execute([
                    (int)$_SESSION['cart'][$id]['quantity'],
                    $user_id,
                    $id
                ]);

            } else {

                $stmt = $conn->prepare("
                    DELETE FROM cart
                    WHERE user_id = ?
                    AND pid = ?
                ");

                $stmt->execute([
                    $user_id,
                    $id
                ]);
            }
        }
    }

    header("Location: cart.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Cart | Welljal Pumps</title>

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
}

.nav-links a,
.user-name {
    text-decoration: none;
    color: #172b4d;
    font-weight: bold;
}

.nav-links a:hover,
.nav-links .active {
    color: #0876c9;
}


/* CART */

.cart {
    max-width: 1000px;
    margin: 50px auto;
    padding: 20px;
}

.cart h1 {
    text-align: center;
    color: #063b6d;
    margin-bottom: 35px;
}

.cart-item {
    display: flex;
    gap: 25px;
    align-items: center;
    background: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px #ddd;
}

.cart-item img {
    width: 150px;
    height: 130px;
    object-fit: contain;
    border-radius: 8px;
}

.cart-item h3 {
    color: #0876c9;
}

.quantity {
    display: flex;
    align-items: center;
    gap: 12px;
}

.quantity a {
    width: 30px;
    height: 30px;
    line-height: 30px;
    text-align: center;
    background: #0876c9;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}

.remove {
    color: red;
    text-decoration: none;
}

.total {
    text-align: right;
    color: #063b6d;
}

.buttons {
    text-align: right;
    margin-top: 20px;
}

.buttons a {
    display: inline-block;
    background: #0876c9;
    color: white;
    padding: 12px 20px;
    margin-left: 10px;
    border-radius: 5px;
    text-decoration: none;
}

.buttons a:hover {
    background: #063b6d;
}

.empty {
    background: white;
    padding: 50px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 4px 15px #ddd;
}

.empty a {
    display: inline-block;
    margin-top: 15px;
    background: #0876c9;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 5px;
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

    .cart-item {
        flex-direction: column;
        align-items: flex-start;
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
            isset($_SESSION['user_logged_in']) &&
            $_SESSION['user_logged_in'] === true
        ): ?>

            <li>
                <span class="user-name">
                    👤
                    <?= htmlspecialchars(
                        $_SESSION['user_name'] ?? 'User'
                    ) ?>
                </span>
            </li>

            <li>
                <a href="logout.php">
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
            <a href="cart.php" class="active">
                🛒 Cart
            </a>
        </li>

    </ul>

</header>


<!-- CART -->

<section class="cart">

    <h1>🛒 Shopping Cart</h1>


    <?php if (empty($_SESSION['cart'])): ?>

        <div class="empty">

            <h2>Your Cart is Empty</h2>

            <p>
                Add some products to your cart.
            </p>

            <a href="products.php">
                Continue Shopping
            </a>

        </div>


    <?php else: ?>


        <?php

        $grand_total = 0;

        foreach ($_SESSION['cart'] as $id => $product):

            $price = (float)$product['price'];

            $quantity = (int)$product['quantity'];

            $total = $price * $quantity;

            $grand_total += $total;

            $imageName =
                basename($product['image'] ?? '');

            $imageFile =
                __DIR__ .
                "/Admin/uploaded_img/" .
                $imageName;

        ?>


        <div class="cart-item">


            <?php if (
                !empty($imageName) &&
                is_file($imageFile)
            ): ?>

                <img
                    src="Admin/uploaded_img/<?= htmlspecialchars($imageName) ?>"
                    alt="<?= htmlspecialchars($product['name']) ?>"
                >

            <?php else: ?>

                <div>
                    No Image
                </div>

            <?php endif; ?>


            <div>

                <h3>
                    <?= htmlspecialchars($product['name']) ?>
                </h3>


                <p>

                    Price:

                    <strong>
                        ₹<?= number_format($price, 2) ?>
                    </strong>

                </p>


                <p>
                    Quantity:
                </p>


                <div class="quantity">

                    <a href="cart.php?action=decrease&id=<?= (int)$id ?>">
                        −
                    </a>

                    <strong>
                        <?= $quantity ?>
                    </strong>

                    <a href="cart.php?action=increase&id=<?= (int)$id ?>">
                        +
                    </a>

                </div>


                <p>

                    Product Total:

                    <strong>
                        ₹<?= number_format($total, 2) ?>
                    </strong>

                </p>


                <a
                    href="cart.php?remove=<?= (int)$id ?>"
                    class="remove"
                    onclick="return confirm('Remove this product from cart?');"
                >
                    ❌ Remove
                </a>

            </div>

        </div>


        <?php endforeach; ?>


        <div class="total">

            <h2>

                Grand Total:

                ₹<?= number_format(
                    $grand_total,
                    2
                ) ?>

            </h2>

        </div>


        <div class="buttons">

            <a href="products.php">
                Continue Shopping
            </a>

            <a href="checkout.php">
                🛒 Proceed to Order
            </a>

        </div>


    <?php endif; ?>

</section>


<!-- FOOTER -->

<footer>

    © <?= date("Y") ?> Welljal Pumps |
    Manufacturer & Exporter

</footer>

</body>

</html>