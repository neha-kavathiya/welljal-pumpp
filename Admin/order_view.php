<?php

session_start();

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit;
}

require_once "../config.php";

$order_id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$order = null;
$error = "";

if ($order_id <= 0) {

    $error = "Invalid Order ID.";

} else {

    try {

        $stmt = $conn->prepare("
            SELECT *
            FROM orders
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$order_id]);

        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            $error = "Order not found.";
        }

    } catch (PDOException $e) {

        $error = "Unable to load order details.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Details - Welljal Pumps</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>

        body {
            background-color: #f4f6f9;
        }

        .page-box {
            max-width: 800px;
            margin: 40px auto;
        }

        .order-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .page-title {
            margin-bottom: 25px;
        }

        .info-row {
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }

        .label {
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 13px;
        }

        .pending {
            background: #ffc107;
            color: #000;
        }

        .completed {
            background: #28a745;
            color: #fff;
        }

        .processing {
            background: #17a2b8;
            color: #fff;
        }

        .cancelled {
            background: #dc3545;
            color: #fff;
        }

        .buttons {
            margin-top: 25px;
        }

        .error-box {
            background: #f8d7da;
            color: #721c24;
            padding: 20px;
            border-radius: 6px;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="page-box">

        <div class="order-card">

            <h2 class="page-title">
                🛒 WELLJAL ORDER DETAILS
            </h2>

            <?php if ($error): ?>

                <div class="error-box">

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php elseif ($order): ?>

                <?php

                $status = strtolower(
                    $order['order_status'] ?? 'pending'
                );

                $status_class = 'pending';

                if ($status === 'completed') {
                    $status_class = 'completed';
                } elseif ($status === 'processing') {
                    $status_class = 'processing';
                } elseif ($status === 'cancelled') {
                    $status_class = 'cancelled';
                }

                ?>

                <div class="info-row">

                    <span class="label">
                        Order ID:
                    </span>

                    #<?= (int)$order['id'] ?>

                </div>


                <?php if (isset($order['name'])): ?>

                    <div class="info-row">

                        <span class="label">
                            Customer Name:
                        </span>

                        <?= htmlspecialchars($order['name']) ?>

                    </div>

                <?php endif; ?>


                <?php if (isset($order['email'])): ?>

                    <div class="info-row">

                        <span class="label">
                            Email:
                        </span>

                        <?= htmlspecialchars($order['email']) ?>

                    </div>

                <?php endif; ?>


                <?php if (isset($order['number'])): ?>

                    <div class="info-row">

                        <span class="label">
                            Phone:
                        </span>

                        <?= htmlspecialchars($order['number']) ?>

                    </div>

                <?php endif; ?>


                <?php if (isset($order['total_products'])): ?>

                    <div class="info-row">

                        <span class="label">
                            Product:
                        </span>

                        <?= htmlspecialchars($order['total_products']) ?>

                    </div>

                <?php endif; ?>


                <?php if (isset($order['total_price'])): ?>

                    <div class="info-row">

                        <span class="label">
                            Total Price:
                        </span>

                        ₹<?= number_format(
                            (float)$order['total_price']
                        ) ?>

                    </div>

                <?php endif; ?>


                <?php if (isset($order['placed_on'])): ?>

                    <div class="info-row">

                        <span class="label">
                            Order Date:
                        </span>

                        <?= htmlspecialchars($order['placed_on']) ?>

                    </div>

                <?php endif; ?>


                <?php if (isset($order['address'])): ?>

                    <div class="info-row">

                        <span class="label">
                            Address:
                        </span>

                        <?= nl2br(
                            htmlspecialchars($order['address'])
                        ) ?>

                    </div>

                <?php endif; ?>


                <?php if (isset($order['payment_status'])): ?>

                    <div class="info-row">

                        <span class="label">
                            Payment Status:
                        </span>

                        <?= htmlspecialchars(
                            ucfirst($order['payment_status'])
                        ) ?>

                    </div>

                <?php endif; ?>


                <div class="info-row">

                    <span class="label">
                        Order Status:
                    </span>

                    <span class="status <?= $status_class ?>">

                        <?= htmlspecialchars(
                            ucfirst($status)
                        ) ?>

                    </span>

                </div>


            <?php endif; ?>


            <div class="buttons">

                <a href="order.php"
                   class="btn btn-secondary">

                    ← Back to Orders

                </a>

                <a href="dashboard.php"
                   class="btn btn-primary">

                    Dashboard

                </a>

            </div>

        </div>

    </div>

</div>

</body>

</html>