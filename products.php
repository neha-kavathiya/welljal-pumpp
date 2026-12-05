<?php

session_start();
require_once "config.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


/* =====================================================
   ADD TO CART
===================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    $id = (int)($_POST['product_id'] ?? 0);

    $stmt = $conn->prepare("
        SELECT id, name, category, details, price, image
        FROM products
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$id]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);


    if ($product) {

        /* SESSION CART */

        if (isset($_SESSION['cart'][$id])) {

            $_SESSION['cart'][$id]['quantity']++;

        } else {

            $_SESSION['cart'][$id] = [

                'name' => $product['name'],

                'price' => (float)$product['price'],

                'image' => $product['image'],

                'quantity' => 1
            ];
        }


        /* DATABASE CART */

        $user_id = (int)($_SESSION['user_id'] ?? 0);


        /* Find user ID using email if required */

        if ($user_id <= 0 && !empty($_SESSION['user_email'])) {

            $userStmt = $conn->prepare("
                SELECT id
                FROM users
                WHERE email = ?
                AND user_type = 'user'
                LIMIT 1
            ");

            $userStmt->execute([
                $_SESSION['user_email']
            ]);

            $loggedUser = $userStmt->fetch(PDO::FETCH_ASSOC);


            if ($loggedUser) {

                $user_id = (int)$loggedUser['id'];

                $_SESSION['user_id'] = $user_id;
            }
        }


        if ($user_id <= 0) {

            die("
                <h2>Login Session Not Found</h2>

                <p>
                    Please logout and login again,
                    then add the product.
                </p>

                <p>
                    <a href='login.php'>
                        Go to Login
                    </a>
                </p>
            ");
        }


        try {

            $check = $conn->prepare("
                SELECT id
                FROM cart
                WHERE user_id = ?
                AND pid = ?
                LIMIT 1
            ");

            $check->execute([
                $user_id,
                $id
            ]);

            $existing = $check->fetch(PDO::FETCH_ASSOC);


            if ($existing) {

                $update = $conn->prepare("
                    UPDATE cart
                    SET quantity = quantity + 1
                    WHERE id = ?
                ");

                $update->execute([
                    $existing['id']
                ]);

            } else {

                $insert = $conn->prepare("
                    INSERT INTO cart
                    (
                        user_id,
                        pid,
                        name,
                        price,
                        quantity,
                        image
                    )
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $insert->execute([

                    $user_id,

                    $product['id'],

                    $product['name'],

                    $product['price'],

                    1,

                    $product['image']
                ]);
            }

        } catch (PDOException $e) {

            die(
                "Cart Database Error: " .
                htmlspecialchars($e->getMessage())
            );
        }
    }


    /*
     * Return to same category after adding product
     */

    $returnCategory = trim($_POST['return_category'] ?? '');

    if ($returnCategory !== '') {

        header(
            "Location: products.php?category=" .
            urlencode($returnCategory)
        );

    } else {

        header("Location: products.php");
    }

    exit;
}


/* =====================================================
   GET SELECTED CATEGORY
===================================================== */

$selectedCategory = trim(
    $_GET['category'] ?? ''
);


/* =====================================================
   GET ALL CATEGORIES
===================================================== */

$categories = [];

try {

    $stmt = $conn->query("
        SELECT DISTINCT category
        FROM products
        WHERE category IS NOT NULL
        AND TRIM(category) != ''
        ORDER BY category ASC
    ");

    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

} catch (Exception $e) {

    $categories = [];
}


/* =====================================================
   GET PRODUCTS OF SELECTED CATEGORY
===================================================== */

$products = [];

if ($selectedCategory !== '') {

    $stmt = $conn->prepare("
        SELECT
            id,
            name,
            category,
            details,
            price,
            image
        FROM products
        WHERE category = ?
        ORDER BY id DESC
    ");

    $stmt->execute([
        $selectedCategory
    ]);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
    Products | Welljal Pumps
</title>


<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<style>

/* =====================================================
   GENERAL
===================================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    background: #f7f9fb;

    color: #222;
}


/* =====================================================
   TOP BAR
===================================================== */

.top-bar {

    background: #071d35;

    color: white;

    padding: 9px 0;

    font-size: 14px;
}

.top-bar a {

    color: white;

    text-decoration: none;

    margin-right: 20px;
}

.top-bar a:hover {

    color: #58b7ff;
}


/* =====================================================
   NAVBAR
===================================================== */

.navbar {

    background: white;

    padding: 15px 0;

    box-shadow:
        0 3px 15px rgba(0,0,0,0.08);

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

.navbar-nav .nav-link:hover,
.navbar-nav .nav-link.active {

    color: #0876c9;
}


/* =====================================================
   HERO
===================================================== */

.hero {

    min-height: 300px;

    display: flex;

    align-items: center;

    text-align: center;

    background:

        linear-gradient(
            rgba(3,25,48,0.78),
            rgba(3,25,48,0.78)
        ),

        url("images/hero.jpg");

    background-size: cover;

    background-position: center;

    color: white;
}

.hero-content {

    width: 100%;
}

.hero h1 {

    font-size: 48px;

    font-weight: 800;

    margin-bottom: 12px;
}

.hero p {

    font-size: 18px;

    color: #e9f4fc;
}


/* =====================================================
   PRODUCTS SECTION
===================================================== */

.products-section {

    padding: 70px 0;
}

.section-title {

    text-align: center;

    margin-bottom: 45px;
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


/* =====================================================
   CATEGORY CARD
===================================================== */

.category-card {

    display: flex;

    align-items: center;

    justify-content: space-between;

    background: white;

    border: 1px solid #e2e8ef;

    border-radius: 10px;

    padding: 24px 25px;

    min-height: 90px;

    text-decoration: none;

    color: #172b4d;

    box-shadow:
        0 5px 20px rgba(0,0,0,0.06);

    transition: 0.3s;
}

.category-card:hover {

    transform: translateY(-5px);

    border-color: #0876c9;

    box-shadow:
        0 10px 30px rgba(0,0,0,0.12);

    color: #0876c9;
}

.category-left {

    display: flex;

    align-items: center;

    gap: 16px;
}

.category-icon {

    width: 48px;

    height: 48px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 8px;

    background: #eaf5fd;

    color: #0876c9;

    font-size: 21px;
}

.category-name {

    font-size: 17px;

    font-weight: 700;
}

.category-arrow {

    color: #0876c9;

    font-size: 17px;
}


/* =====================================================
   PRODUCT CARD
===================================================== */

.product-card {

    background: white;

    border-radius: 10px;

    overflow: hidden;

    height: 100%;

    box-shadow:
        0 5px 25px rgba(0,0,0,0.08);

    transition: 0.3s;
}

.product-card:hover {

    transform: translateY(-6px);

    box-shadow:
        0 12px 35px rgba(0,0,0,0.14);
}


.product-image {

    width: 100%;

    height: 240px;

    object-fit: contain;

    background: #f5f7fa;

    padding: 15px;
}

.no-product-image {

    height: 240px;

    display: flex;

    justify-content: center;

    align-items: center;

    background: #f5f7fa;

    color: #888;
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

.product-content h3 {

    color: #172b4d;

    font-size: 21px;

    font-weight: 700;

    margin: 8px 0 12px;
}

.product-content p {

    color: #666;

    font-size: 14px;

    line-height: 1.6;
}

.product-price {

    color: #0876c9;

    font-size: 20px;

    font-weight: 700;

    margin: 15px 0;
}


/* =====================================================
   BUTTONS
===================================================== */

.product-buttons {

    display: flex;

    gap: 10px;
}

.view-btn {

    flex: 1;

    border: 1px solid #0876c9;

    color: #0876c9;

    padding: 11px;

    border-radius: 5px;

    text-align: center;

    text-decoration: none;

    font-weight: 700;
}

.view-btn:hover {

    background: #0876c9;

    color: white;
}

.add-btn {

    flex: 1;

    border: none;

    background: #071d35;

    color: white;

    padding: 11px;

    border-radius: 5px;

    font-weight: 700;
}

.add-btn:hover {

    background: #0876c9;
}


/* =====================================================
   BACK BUTTON
===================================================== */

.back-category {

    display: inline-block;

    margin-bottom: 30px;

    color: #0876c9;

    text-decoration: none;

    font-weight: 700;
}

.back-category:hover {

    color: #055b9b;
}


/* =====================================================
   NO PRODUCTS
===================================================== */

.no-products {

    text-align: center;

    background: white;

    padding: 50px;

    border-radius: 10px;

    border: 1px solid #e2e8ef;
}


/* =====================================================
   FOOTER
===================================================== */

.footer {

    background: #041321;

    color: #d5dce3;

    padding: 40px 0 20px;
}

.footer h4 {

    color: white;

    font-weight: 700;

    margin-bottom: 15px;
}

.footer p {

    color: #aeb9c3;

    line-height: 1.7;
}

.footer-bottom {

    border-top:
        1px solid rgba(255,255,255,0.1);

    margin-top: 25px;

    padding-top: 20px;

    text-align: center;

    color: #8895a1;

    font-size: 14px;
}


/* =====================================================
   MOBILE
===================================================== */

@media(max-width: 991px) {

    .navbar-nav {

        padding-top: 15px;
    }

    .navbar-nav .nav-link {

        margin-left: 0;
    }

    .hero h1 {

        font-size: 40px;
    }
}

@media(max-width: 576px) {

    .top-bar {

        text-align: center;
    }

    .hero {

        min-height: 250px;
    }

    .hero h1 {

        font-size: 32px;
    }

    .hero p {

        font-size: 15px;
    }

    .products-section {

        padding: 50px 15px;
    }

    .section-title h2 {

        font-size: 30px;
    }

    .product-buttons {

        flex-direction: column;
    }

}

</style>

</head>


<body>


<!-- =====================================================
     TOP BAR
===================================================== -->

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

                <i class="fa-solid fa-certificate"></i>

                ISO 9001:2015 Certified

            </div>

        </div>

    </div>

</div>



<!-- =====================================================
     NAVBAR
===================================================== -->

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

                <a class="nav-link"
                   href="about.php">

                    About Us

                </a>

            </li>


            <li class="nav-item">

                <a class="nav-link active"
                   href="products.php">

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


            <?php if (
                isset($_SESSION["user_logged_in"]) &&
                $_SESSION["user_logged_in"] === true
            ): ?>


                <li class="nav-item">

                    <span class="nav-link">

                        <i class="fa-solid fa-user"></i>

                        <?= htmlspecialchars(
                            $_SESSION["user_name"] ?? "User"
                        ) ?>

                    </span>

                </li>


                <li class="nav-item">

                    <a class="nav-link"
                       href="logout.php">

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



<!-- =====================================================
     HERO
===================================================== -->

<section class="hero">

    <div class="container">

        <div class="hero-content">

            <?php if ($selectedCategory === ''): ?>

                <h1>
                    Product Categories
                </h1>

                <p>
                    Explore Our Complete Range of Pump Solutions
                </p>

            <?php else: ?>

                <h1>
                    <?= htmlspecialchars($selectedCategory) ?>
                </h1>

                <p>
                    Explore all products in this category
                </p>

            <?php endif; ?>

        </div>

    </div>

</section>



<!-- =====================================================
     PRODUCTS / CATEGORIES
===================================================== -->

<section class="products-section">

<div class="container">


<?php if ($selectedCategory === ''): ?>


    <!-- ==============================
         CATEGORY PAGE
    ============================== -->

    <div class="section-title">

        <span>
            Welljal Pumps
        </span>

        <h2>
            Product Categories
        </h2>

    </div>


    <?php if (empty($categories)): ?>


        <div class="no-products">

            <h3>
                No Categories Available
            </h3>

            <p>
                Products added from Admin Panel
                will appear here.
            </p>

        </div>


    <?php else: ?>


        <div class="row g-4">


            <?php foreach ($categories as $category): ?>


                <div class="col-lg-6 col-md-6">


                    <a
                        href="products.php?category=<?= urlencode($category) ?>"
                        class="category-card"
                    >


                        <div class="category-left">


                            <div class="category-icon">

                                <i class="fa-solid fa-water"></i>

                            </div>


                            <div class="category-name">

                                <?= htmlspecialchars($category) ?>

                            </div>


                        </div>


                        <div class="category-arrow">

                            <i class="fa-solid fa-arrow-right"></i>

                        </div>


                    </a>


                </div>


            <?php endforeach; ?>


        </div>


    <?php endif; ?>


<?php else: ?>


    <!-- ==============================
         SELECTED CATEGORY PRODUCTS
    ============================== -->


    <a
        href="products.php"
        class="back-category"
    >

        <i class="fa-solid fa-arrow-left"></i>

        Back to All Categories

    </a>


    <div class="section-title">

        <span>
            <?= htmlspecialchars($selectedCategory) ?>
        </span>

        <h2>
            All Products
        </h2>

    </div>


    <div class="row g-4">


        <?php if (empty($products)): ?>


            <div class="col-12">

                <div class="no-products">

                    <h3>
                        No Products Available
                    </h3>

                    <p>
                        There are currently no products
                        in this category.
                    </p>

                </div>

            </div>


        <?php else: ?>


            <?php foreach ($products as $product): ?>


                <?php

                $imageName =
                    basename($product['image'] ?? '');

                $imageFile =
                    __DIR__ .
                    "/Admin/uploaded_img/" .
                    $imageName;

                ?>


                <div class="col-lg-4 col-md-6">


                    <div class="product-card">


                        <!-- IMAGE -->

                        <?php if (
                            !empty($imageName) &&
                            is_file($imageFile)
                        ): ?>


                            <img
                                src="Admin/uploaded_img/<?= htmlspecialchars($imageName) ?>"
                                class="product-image"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                            >


                        <?php else: ?>


                            <div class="no-product-image">

                                No Image

                            </div>


                        <?php endif; ?>


                        <!-- CONTENT -->

                        <div class="product-content">


                            <div class="product-category">

                                <?= htmlspecialchars(
                                    $product['category']
                                ) ?>

                            </div>


                            <h3>

                                <?= htmlspecialchars(
                                    $product['name']
                                ) ?>

                            </h3>


                            <p>

                                <?= nl2br(
                                    htmlspecialchars(
                                        $product['details'] ?? ''
                                    )
                                ) ?>

                            </p>


                            <div class="product-price">

                                ₹<?= number_format(
                                    (float)$product['price'],
                                    2
                                ) ?>

                            </div>


                            <!-- BUTTONS -->

                            <div class="product-buttons">


                                <a
                                    href="product-details.php?id=<?= (int)$product['id'] ?>"
                                    class="view-btn"
                                >

                                    View Details

                                </a>


                                <form
                                    method="POST"
                                    style="flex:1;"
                                >


                                    <input
                                        type="hidden"
                                        name="product_id"
                                        value="<?= (int)$product['id'] ?>"
                                    >


                                    <input
                                        type="hidden"
                                        name="return_category"
                                        value="<?= htmlspecialchars($selectedCategory) ?>"
                                    >


                                    <button
                                        type="submit"
                                        name="add_to_cart"
                                        class="add-btn"
                                        style="width:100%;"
                                    >

                                        Add to Cart

                                    </button>


                                </form>


                            </div>


                        </div>


                    </div>


                </div>


            <?php endforeach; ?>


        <?php endif; ?>


    </div>


<?php endif; ?>


</div>

</section>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="footer">

<div class="container">


    <div class="row">


        <div class="col-lg-6">

            <h4>
                WELLJAL PUMPS
            </h4>

            <p>
                Manufacturer & Exporter of pumps and motors
                for domestic, agricultural and industrial
                applications.
            </p>

        </div>


        <div class="col-lg-3">

            <h4>
                Quick Links
            </h4>

            <p>

                <a
                    href="index.php"
                    style="color:#aeb9c3;text-decoration:none;"
                >
                    Home
                </a>

                &nbsp; | &nbsp;

                <a
                    href="about.php"
                    style="color:#aeb9c3;text-decoration:none;"
                >
                    About Us
                </a>

                &nbsp; | &nbsp;

                <a
                    href="products.php"
                    style="color:#aeb9c3;text-decoration:none;"
                >
                    Products
                </a>

            </p>

        </div>


        <div class="col-lg-3">

            <h4>
                Contact
            </h4>

            <p>

                info@welljalpumps.com

                <br>

                +91 079 40084084

            </p>

        </div>


    </div>


    <div class="footer-bottom">

        © <?= date("Y") ?> Welljal Pumps |

        Manufacturer & Exporter

    </div>


</div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>