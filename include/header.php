<?php
require_once __DIR__ . "/config.php";

/* Get products for the Products mega menu */
$menuProducts = [];

try {
    $menuStmt = $conn->query("
        SELECT id, name, category
        FROM products
        ORDER BY id DESC
    ");
    $menuProducts = $menuStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $menuProducts = [];
}

/* Group products by category */
$productsByCategory = [];

foreach ($menuProducts as $item) {
    $cat = trim($item['category'] ?? '');

    if ($cat === '') {
        continue;
    }

    if (!isset($productsByCategory[$cat])) {
        $productsByCategory[$cat] = [];
    }

    $productsByCategory[$cat][] = $item;
}

$categoryNames = [
    'Submersible Pumps Sets',
    'Open Well Sets',
    'Domestic Pumps',
    'Centrifugal Monoblock Pump',
    'Induction Motor',
    'Mud Pump',
    'Pressure Pump',
    'Sewage Pump',
    'Dewatering Pump',
    'Portable Pump'
];
?>

<header class="navbar">
    <div class="logo">
        WELLJAL <span>PUMPS</span>
    </div>

    <ul class="nav-links">

        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="admin.php">admin login</a></li>

        <!-- PRODUCTS DROPDOWN -->
        <li class="dropdown">
            <a href="products.php">Products ▾</a>

            <div class="mega-menu">

                <!-- LEFT SIDE CATEGORY MENU -->
                <div class="mega-left">

                    <?php foreach ($categoryNames as $index => $category): ?>
                        <a
                            href="products.php?category=<?= urlencode($category) ?>"
                            class="category-link<?= $index === 0 ? ' active-category' : '' ?>"
                            data-category="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <?= htmlspecialchars($category) ?>
                        </a>
                    <?php endforeach; ?>

                </div>

                <!-- RIGHT SIDE PRODUCT MENU -->
                <div class="mega-right">

                    <?php foreach ($categoryNames as $index => $category): ?>
                        <div
                            class="category-products"
                            data-category-products="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>"
                            style="<?= $index === 0 ? '' : 'display:none;' ?>"
                        >

                            <h4><?= htmlspecialchars($category) ?></h4>

                            <?php if (!empty($productsByCategory[$category])): ?>

                                <?php foreach ($productsByCategory[$category] as $product): ?>
                                    <a href="product-details.php?id=<?= (int)$product['id'] ?>">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </a>
                                <?php endforeach; ?>

                            <?php else: ?>

                                <span class="no-menu-product">
                                    No products added yet
                                </span>

                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>

                </div>

            </div>
        </li>

    </ul>
</header>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const categoryLinks = document.querySelectorAll(".category-link");
    const productGroups = document.querySelectorAll(".category-products");

    categoryLinks.forEach(function (link) {

        link.addEventListener("mouseenter", function () {

            const category = this.getAttribute("data-category");

            categoryLinks.forEach(function (item) {
                item.classList.remove("active-category");
            });

            this.classList.add("active-category");

            productGroups.forEach(function (group) {
                if (group.getAttribute("data-category-products") === category) {
                    group.style.display = "block";
                } else {
                    group.style.display = "none";
                }
            });

        });

    });

});
</script>