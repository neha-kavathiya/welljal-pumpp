<?php
session_start();
require_once "config.php";

/* Product ID */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$product_id = (int) $_GET['id'];

/* Get Product */
$stmt = $conn->prepare("
    SELECT id, name, category, details, price, image
    FROM products
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ":id" => $product_id
]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

/* Product not found */
if (!$product) {
    die("
        <h2 style='font-family:Arial;'>Product Not Found</h2>
        <p>Product ID: {$product_id}</p>
        <a href='products.php'>Back to Products</a>
    ");
}

/* Add To Cart */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $quantity = isset($_POST["quantity"])
        ? max(1, (int)$_POST["quantity"])
        : 1;

    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }

    if (isset($_SESSION["cart"][$product_id])) {
        $_SESSION["cart"][$product_id]["quantity"] += $quantity;
    } else {
        $_SESSION["cart"][$product_id] = [
            "id"       => $product["id"],
            "name"     => $product["name"],
            "price"    => $product["price"],
            "image"    => $product["image"],
            "quantity" => $quantity
        ];
    }

    header("Location: cart.php");
    exit;
}

$image = basename($product["image"]);
$imagePath = "Admin/uploaded_img/" . $image;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($product["name"]) ?> | Welljal Pumps</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 50px auto;
        }

        .product-box {
            background: white;
            padding: 35px;
            border-radius: 15px;
            display: flex;
            gap: 50px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .product-image {
            width: 45%;
            text-align: center;
        }

        .product-image img {
            max-width: 100%;
            max-height: 400px;
            object-fit: contain;
        }

        .product-info {
            width: 55%;
        }

        .product-info h1 {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .category {
            color: #666;
            font-size: 17px;
            margin-bottom: 20px;
        }

        .price {
            font-size: 30px;
            font-weight: bold;
            color: #0b63ce;
            margin: 20px 0;
        }

        .details {
            font-size: 17px;
            line-height: 1.7;
            color: #444;
        }

        .quantity {
            width: 70px;
            padding: 10px;
            margin: 20px 0;
            font-size: 16px;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            border: none;
            border-radius: 6px;
            background: #0b63ce;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 16px;
        }

        .back {
            background: #555;
            margin-left: 10px;
        }

        @media(max-width: 768px) {
            .product-box {
                flex-direction: column;
            }

            .product-image,
            .product-info {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="product-box">

        <div class="product-image">

            <?php if (!empty($product["image"]) &&
                      file_exists(__DIR__ . "/Admin/uploaded_img/" . $image)): ?>

                <img
                    src="<?= htmlspecialchars($imagePath) ?>"
                    alt="<?= htmlspecialchars($product["name"]) ?>"
                >

            <?php else: ?>

                <p>Product Image Not Available</p>

            <?php endif; ?>

        </div>

        <div class="product-info">

            <h1>
                <?= htmlspecialchars($product["name"]) ?>
            </h1>

            <div class="category">
                Category:
                <strong>
                    <?= htmlspecialchars($product["category"]) ?>
                </strong>
            </div>

            <div class="price">
                ₹<?= number_format((float)$product["price"], 2) ?>
            </div>

            <div class="details">
                <?= nl2br(htmlspecialchars($product["details"])) ?>
            </div>

            <form method="POST">

                <input
                    type="number"
                    name="quantity"
                    value="1"
                    min="1"
                    class="quantity"
                >

                <br>

                <button type="submit" class="btn">
                    Add to Cart
                </button>

                <a href="products.php" class="btn back">
                    Back to Products
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>