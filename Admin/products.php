<?php
require_once "../config.php";
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$message = [];
$upload_dir = __DIR__ . '/uploaded_img/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

/* =========================
   DELETE PRODUCT
========================= */
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];

    $select = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $select->execute([$delete_id]);
    $product = $select->fetch();

    if ($product) {
        $delete = $conn->prepare("DELETE FROM products WHERE id = ?");
        $delete->execute([$delete_id]);

        $conn->prepare("DELETE FROM wishlist WHERE pid = ?")->execute([$delete_id]);
        $conn->prepare("DELETE FROM cart WHERE pid = ?")->execute([$delete_id]);

        if (!empty($product['image'])) {
            $image_path = $upload_dir . basename($product['image']);
            if (is_file($image_path)) {
                unlink($image_path);
            }
        }
    }

    header('Location: products.php');
    exit;
}

/* =========================
   ADD / UPDATE PRODUCT
========================= */
if (isset($_POST['save_product'])) {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $details = trim($_POST['details'] ?? '');

    if ($name === '' || $price === '' || $category === '' || $details === '') {
        $message[] = 'Please fill all product details.';
    } elseif (!is_numeric($price) || (float)$price < 0) {
        $message[] = 'Please enter a valid price.';
    } else {
        $check = $conn->prepare(
            "SELECT id FROM products WHERE name = ? AND id != ? LIMIT 1"
        );
        $check->execute([$name, $product_id]);

        if ($check->fetch()) {
            $message[] = 'Product name already exists!';
        } else {
            $image = '';

            if ($product_id > 0) {
                $old_stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
                $old_stmt->execute([$product_id]);
                $old_product = $old_stmt->fetch();

                if (!$old_product) {
                    $message[] = 'Product not found.';
                } else {
                    $image = $old_product['image'];

                    /* Optional new image */
                    if (isset($_FILES['image']) &&
                        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

                        $file = $_FILES['image'];

                        if ($file['error'] !== UPLOAD_ERR_OK) {
                            $message[] = 'Image upload failed.';
                        } else {
                            $extension = strtolower(
                                pathinfo(basename($file['name']), PATHINFO_EXTENSION)
                            );
                            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                            if ($file['size'] > 2000000) {
                                $message[] = 'Image size is too large! Maximum 2 MB.';
                            } elseif (!in_array($extension, $allowed, true)) {
                                $message[] = 'Only JPG, JPEG, PNG, WEBP and GIF images are allowed.';
                            } else {
                                $new_image = uniqid('product_', true) . '.' . $extension;
                                $target = $upload_dir . $new_image;

                                if (move_uploaded_file($file['tmp_name'], $target)) {
                                    if (!empty($image)) {
                                        $old_path = $upload_dir . basename($image);
                                        if (is_file($old_path)) {
                                            unlink($old_path);
                                        }
                                    }
                                    $image = $new_image;
                                } else {
                                    $message[] = 'Image upload failed.';
                                }
                            }
                        }
                    }

                    if (empty($message)) {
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
                            $product_id
                        ]);

                        header('Location: products.php?updated=1');
                        exit;
                    }
                }
            } else {
                /* New product requires image */
                if (!isset($_FILES['image']) ||
                    $_FILES['image']['error'] !== UPLOAD_ERR_OK) {

                    $message[] = 'Please select a product image.';
                } else {
                    $file = $_FILES['image'];
                    $extension = strtolower(
                        pathinfo(basename($file['name']), PATHINFO_EXTENSION)
                    );
                    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                    if ($file['size'] > 2000000) {
                        $message[] = 'Image size is too large! Maximum 2 MB.';
                    } elseif (!in_array($extension, $allowed, true)) {
                        $message[] = 'Only JPG, JPEG, PNG, WEBP and GIF images are allowed.';
                    } else {
                        $image = uniqid('product_', true) . '.' . $extension;
                        $target = $upload_dir . $image;

                        if (move_uploaded_file($file['tmp_name'], $target)) {
                            $insert = $conn->prepare(
                                "INSERT INTO products
                                 (name, category, details, price, image)
                                 VALUES (?, ?, ?, ?, ?)"
                            );
                            $insert->execute([
                                $name,
                                $category,
                                $details,
                                (int)$price,
                                $image
                            ]);

                            header('Location: products.php?added=1');
                            exit;
                        } else {
                            $message[] = 'Image upload failed.';
                        }
                    }
                }
            }
        }
    }
}

/* =========================
   EDIT PRODUCT DATA
========================= */
$edit_product = null;

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_product = $stmt->fetch();

    if (!$edit_product) {
        $message[] = 'Product not found.';
    }
}

/* =========================
   SUCCESS MESSAGES
========================= */
if (isset($_GET['added'])) {
    $message[] = 'New product added successfully!';
}

if (isset($_GET['updated'])) {
    $message[] = 'Product updated successfully!';
}

/* =========================
   ALL PRODUCTS
========================= */
$select_products = $conn->query(
    "SELECT * FROM products ORDER BY id DESC"
);
$products = $select_products->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Welljal Pumps | Products</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h1, h2, h3 {
            margin-top: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn:hover {
            opacity: .9;
        }

        .form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px #0001;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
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
            min-height: 100px;
            resize: vertical;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px #0001;
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #eee;
        }

        .content {
            padding: 15px;
        }

        .price {
            font-weight: bold;
            font-size: 18px;
        }

        .actions {
            margin-top: 12px;
            display: flex;
            gap: 8px;
        }

        .edit {
            background: #28a745;
        }

        .delete {
            background: #dc3545;
        }

        .cancel {
            background: #6c757d;
        }

        .msg {
            padding: 10px;
            background: #fff3cd;
            border: 1px solid #ffe69c;
            margin-bottom: 10px;
            border-radius: 4px;
        }

        .current-image {
            max-width: 150px;
            max-height: 120px;
            object-fit: cover;
            margin-bottom: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top">
        <h1>Welljal Pumps - Products</h1>
        <a class="btn" href="dashboard.php">Dashboard</a>
    </div>

    <?php foreach ($message as $msg): ?>
        <div class="msg">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endforeach; ?>

    <div class="form">

        <h2>
            <?= $edit_product ? 'Update Product' : 'Add Product' ?>
        </h2>

        <form method="post" enctype="multipart/form-data">

            <input
                type="hidden"
                name="product_id"
                value="<?= $edit_product ? (int)$edit_product['id'] : 0 ?>"
            >

            <label>Product Name</label>

            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($edit_product['name'] ?? '') ?>"
                required
            >

            <label>Category</label>

            <select name="category" required>

                <option value="">Select Category</option>

                <?php
                $categories = [
                    'Submersible Pumps Sets',
                    'Open Well Sets',
                    'Domestic Pumps',
                    'Centrifugal Monoblock Pump',
                    'Induction Motor',
                    'Pressure Pump'
                ];
                ?>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?= htmlspecialchars($category) ?>"
                        <?= (($edit_product['category'] ?? '') === $category) ? 'selected' : '' ?>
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
                value="<?= htmlspecialchars($edit_product['price'] ?? '') ?>"
                required
            >

            <label>
                Product Image
                <?= $edit_product ? '(optional - leave empty to keep current image)' : '(max 2 MB)' ?>
            </label>

            <?php if ($edit_product && !empty($edit_product['image'])): ?>

                <?php $current_image = basename($edit_product['image']); ?>

                <?php if (is_file($upload_dir . $current_image)): ?>

                    <img
                        class="current-image"
                        src="uploaded_img/<?= htmlspecialchars($current_image) ?>"
                        alt="Current Product Image"
                    >

                <?php endif; ?>

            <?php endif; ?>

            <input
                type="file"
                name="image"
                accept="image/*"
                <?= $edit_product ? '' : 'required' ?>
            >

            <label>Details</label>

            <textarea name="details" required><?= htmlspecialchars($edit_product['details'] ?? '') ?></textarea>

            <button
                class="btn"
                type="submit"
                name="save_product"
            >
                <?= $edit_product ? 'Update Product' : 'Add Product' ?>
            </button>

            <?php if ($edit_product): ?>

                <a
                    class="btn cancel"
                    href="products.php"
                >
                    Cancel
                </a>

            <?php endif; ?>

        </form>

    </div>

    <h2>All Products</h2>

    <div class="grid">

        <?php if (!$products): ?>

            <p>No products added yet.</p>

        <?php endif; ?>

        <?php foreach ($products as $product): ?>

            <div class="card">

                <?php $image = basename($product['image']); ?>

                <?php if ($image && is_file($upload_dir . $image)): ?>

                    <img
                        src="uploaded_img/<?= htmlspecialchars($image) ?>"
                        alt="<?= htmlspecialchars($product['name']) ?>"
                    >

                <?php else: ?>

                    <div style="
                        height:200px;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        background:#eee
                    ">
                        No Image
                    </div>

                <?php endif; ?>

                <div class="content">

                    <h3>
                        <?= htmlspecialchars($product['name']) ?>
                    </h3>

                    <p>
                        <strong>Category:</strong>
                        <?= htmlspecialchars($product['category']) ?>
                    </p>

                    <p class="price">
                        ₹<?= number_format((int)$product['price']) ?>
                    </p>

                    <p>
                        <?= nl2br(htmlspecialchars($product['details'])) ?>
                    </p>

                    <div class="actions">

                        <a
                            class="btn edit"
                            href="products.php?edit=<?= (int)$product['id'] ?>"
                        >
                            Edit
                        </a>

                        <a
                            class="btn delete"
                            href="products.php?delete=<?= (int)$product['id'] ?>"
                            onclick="return confirm('Are you sure you want to delete this product?');"
                        >
                            Delete
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>
