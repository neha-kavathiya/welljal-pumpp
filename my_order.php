<?php

session_start();
require_once "config.php";

/* Check user login */
if (!isset($_SESSION["user_logged_in"]) || $_SESSION["user_logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

$user_id = (int)($_SESSION["user_id"] ?? 0);
$user_email = trim($_SESSION["user_email"] ?? '');

/* Recover user ID from email if session ID is missing */
if ($user_id <= 0 && $user_email !== '') {
    $userStmt = $conn->prepare("
        SELECT id
        FROM users
        WHERE email = ?
          AND user_type = 'user'
        LIMIT 1
    ");
    $userStmt->execute([$user_email]);
    $loggedUser = $userStmt->fetch(PDO::FETCH_ASSOC);

    if ($loggedUser) {
        $user_id = (int)$loggedUser['id'];
        $_SESSION["user_id"] = $user_id;
    }
}

/* Get ALL previous orders of this logged-in user */
$stmt = $conn->prepare("
    SELECT
        id,
        total_products,
        total_price,
        placed_on,
        payment_status,
        order_status
    FROM orders
    WHERE user_id = ?
    ORDER BY id DESC
");

$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | Welljal Pumps</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        .header {
            background: #0b5ed7;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 15px;
        }

        .nav a:hover {
            text-decoration: underline;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .title {
            text-align: center;
            margin-bottom: 30px;
        }

        .title h1 {
            font-size: 32px;
            color: #0b5ed7;
            margin-bottom: 8px;
        }

        .title p {
            color: #666;
        }

        .order-card {
            background: white;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .order-id {
            font-size: 20px;
            font-weight: bold;
            color: #0b5ed7;
        }

        .order-date {
            color: #777;
            font-size: 14px;
        }

        .order-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-box {
            background: #f8f9fa;
            padding: 14px;
            border-radius: 6px;
        }

        .info-box strong {
            display: block;
            margin-bottom: 6px;
            color: #555;
        }

        .products {
            grid-column: 1 / -1;
        }

        .total {
            font-size: 20px;
            font-weight: bold;
            color: #198754;
        }

        .status {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .processing {
            background: #cfe2ff;
            color: #084298;
        }

        .completed {
            background: #d1e7dd;
            color: #0f5132;
        }

        .cancelled {
            background: #f8d7da;
            color: #842029;
        }

        .no-orders {
            background: white;
            padding: 50px 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .no-orders h2 {
            color: #555;
            margin-bottom: 10px;
        }

        .no-orders p {
            color: #777;
            margin-bottom: 20px;
        }

        .shop-btn {
            display: inline-block;
            background: #0b5ed7;
            color: white;
            text-decoration: none;
            padding: 11px 22px;
            border-radius: 6px;
        }

        .shop-btn:hover {
            background: #084298;
        }

        @media(max-width: 700px) {

            .header {
                flex-direction: column;
                gap: 12px;
            }

            .nav a {
                margin: 0 7px;
            }

            .order-info {
                grid-template-columns: 1fr;
            }

            .products {
                grid-column: auto;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }
    </style>

</head>

<body>

    <!-- Header -->
    <div class="header">

        <div class="logo">
            WELLJAL PUMPS
        </div>

        <div class="nav">
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Cart</a>
            <a href="my_orders.php">My Orders</a>
        </div>

    </div>


    <div class="container">

        <div class="title">
            <h1>My Orders</h1>
            <p>View your order history and order status</p>
        </div>


        <?php if (!empty($orders)): ?>

            <?php foreach ($orders as $order): ?>

                <?php
                $status = strtolower($order['order_status'] ?? 'pending');

                if (!in_array($status, ['pending', 'processing', 'completed', 'cancelled'])) {
                    $status = 'pending';
                }
                ?>

                <div class="order-card">

                    <div class="order-header">

                        <div class="order-id">
                            Order #<?php echo htmlspecialchars($order['id']); ?>
                        </div>

                        <div class="order-date">
                            Date:
                            <?php echo htmlspecialchars($order['placed_on']); ?>
                        </div>

                    </div>


                    <div class="order-info">

                        <div class="info-box products">

                            <strong>Products</strong>

                            <?php
                            echo htmlspecialchars(
                                $order['total_products']
                            );
                            ?>

                        </div>


                        <div class="info-box">

                            <strong>Payment Status</strong>

                            <?php
                            echo htmlspecialchars(
                                ucfirst($order['payment_status'])
                            );
                            ?>

                        </div>


                        <div class="info-box">

                            <strong>Order Status</strong>

                            <span class="status <?php echo $status; ?>">
                                <?php echo htmlspecialchars(ucfirst($status)); ?>
                            </span>

                        </div>


                        <div class="info-box">

                            <strong>Total Amount</strong>

                            <div class="total">
                                ₹<?php
                                echo number_format(
                                    (float)$order['total_price'],
                                    2
                                );
                                ?>
                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>


        <?php else: ?>

            <div class="no-orders">

                <h2>No Orders Found</h2>

                <p>
                    You have not placed any orders yet.
                </p>

                <a href="products.php" class="shop-btn">
                    Shop Now
                </a>

            </div>

        <?php endif; ?>

    </div>

</body>

</html>