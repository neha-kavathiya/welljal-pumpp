<?php
require_once "../config.php";
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$upload_dir = __DIR__ . '/uploaded_img/';
$message = '';

$id = (int)($_GET['update'] ?? $_POST['product_id'] ?? 0);

if ($id <= 0) {
    header('Location: products.php');
    exit;
}

/* Get existing product */
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

/* Update product */
if (isset($_POST['update_product'])) {

    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $details = trim($_POST['details'] ?? '');

    if ($name === '' || $price === '' || $category === '' || $details === '') {
        $message = 'Please fill all product details.';
    } elseif (!is_numeric($price) || (float)$price < 0) {
        $message = 'Please enter a valid price.';
    } else {

        /* Check duplicate product name */
        $check = $conn->prepare(
            "SELECT id FROM products WHERE name = ? AND id != ? LIMIT 1"
        );
        $check->execute([$name, $id]);

        if ($check->fetch()) {
            $message = 'Product name already exists!';
        } else {

            $image = $product['image'];

            /* New image is optional */
            if (isset($_FILES['image']) &&
                $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

                if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                    $message = 'Image upload failed.';
                } elseif ($_FILES['image']['size'] > 2000000) {
                    $message = 'Image size is too large! Maximum 2 MB.';
                } else {

                    $extension = strtolower(
                        pathinfo(
                            basename($_FILES['image']['name']),
                            PATHINFO_EXTENSION
                        )
                    );

                    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                    if (!in_array($extension, $allowed, true)) {
                        $message = 'Only JPG, JPEG, PNG, WEBP and GIF images are allowed.';
                    } else {

                        $new_image = uniqid('product_', true) . '.' . $extension;
                        $target = $upload_dir . $new_image;

                        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {

                            /* Delete old image */
                            if (!empty($image)) {
                                $old_path = $upload_dir . basename($image);

                                if (is_file($old_path)) {
                                    unlink($old_path);
                                }
                            }

                            $image = $new_image;

                        } else {
                            $message = 'Image upload failed.';
                        }
                    }
                }
            }

            if ($message === '') {

                $update = $conn->prepare(
                    "UPDATE products
                     SET name = ?, category = ?, details = ?, price = ?, image = ?
                     WHERE id = ?"
                );

                $update->execute([
                    $name,
                    $category,
                    $details,
                    (int)$price,
                    $image,
                    $id
                ]);

                header('Location: products.php?updated=1');
                exit;
            }
        }
    }

    /* Refresh product values after validation/error */
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welljal Pumps | Update Product</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .form {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #0001;
        }

        h1 {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 12px;
        }

        input, select, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin: 7px 0 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #28a745;
            color: #fff;
            text-decoration: none;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
        }

        .back {
            background: #007bff;
        }

        .msg {
            padding: 10px;
            background: #fff3cd;
            border: 1px solid #ffe69c;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .current-image {
            max-width: 250px;
            max-height: 180px;
            display: block;
            margin: 10px 0 15px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Update Product</h1>

    <?php if ($message !== ''): ?>
        <div class="msg">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="form">

        <form method="post" enctype="multipart/form-data">

            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">

            <label>Product Name</label>
            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($product['name']) ?>"
                required
            >

            <label>Category</label>

            <select name="category" required>
                <option value="">Select Category</option>

                <?php
                $categories = [
                    'Submersible Pump',
                    'Openwell Pump',
                    'Borewell Pump',
                    'Water Pump',
                    'Accessories'
                ];
                ?>

                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= htmlspecialchars($category) ?>"
                        <?= $product['category'] === $category ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($category) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label>Price</label>

            <input
                type="number"
                name="price"
                min="0"
                step="1"
                value="<?= htmlspecialchars($product['price']) ?>"
                required
            >

            <label>Current Product Image</label>

            <?php
            $current_image = basename($product['image']);
            ?>

            <?php if ($current_image && is_file($upload_dir . $current_image)): ?>

                <img
                    class="current-image"
                    src="uploaded_img/<?= htmlspecialchars($current_image) ?>"
                    alt="Current Product Image"
                >

            <?php else: ?>

                <p>No current image.</p>

            <?php endif; ?>

            <label>New Product Image (optional)</label>

            <input
                type="file"
                name="image"
                accept="image/*"
            >

            <small>Leave empty if you want to keep the current image.</small>

            <label>Details</label>

            <textarea name="details" required><?= htmlspecialchars($product['details']) ?></textarea>

            <button
                type="submit"
                name="update_product"
                class="btn"
            >
                Update Product
            </button>

            <a
                href="products.php"
                class="btn back"
            >
                Back to Products
            </a>

        </form>

    </div>

</div>

</body>
</html>
