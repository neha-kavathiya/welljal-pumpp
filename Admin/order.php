<?php

session_start();

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit;
}

require_once "../config.php";

$message = "";
$error = "";

/* =========================
   UPDATE ORDER STATUS
========================= */

if (isset($_POST["update_status"])) {

    $order_id = (int)($_POST["order_id"] ?? 0);
    $order_status = strtolower(trim($_POST["order_status"] ?? ""));

    $allowed_statuses = [
        "pending",
        "processing",
        "completed",
        "cancelled"
    ];

    if ($order_id <= 0 || !in_array($order_status, $allowed_statuses, true)) {

        $error = "Invalid order status.";

    } else {

        try {

            $stmt = $conn->prepare("
                UPDATE orders
                SET order_status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $order_status,
                $order_id
            ]);

            $message = "Order status updated successfully.";

        } catch (PDOException $e) {

            $error = "Unable to update order status.";
        }
    }
}


/* =========================
   LOAD ORDERS
========================= */

/* =========================
   LOAD ORDERS WITH SEARCH
========================= */

$orders = [];

$search = trim($_GET["search"] ?? "");
$status_filter = strtolower(trim($_GET["status"] ?? ""));
$date_filter = trim($_GET["order_date"] ?? "");

// PAGINATION
$page = max(1, (int)($_GET["page"] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;
$total_orders = 0;
$total_pages = 0;

$allowed_statuses = [
    "pending",
    "processing",
    "completed",
    "cancelled"
];

try {

    $sql = "SELECT * FROM orders WHERE 1=1";
    $params = [];

    if ($search !== "") {
        $sql .= " AND (
            CAST(id AS CHAR) LIKE :id_search
            OR name LIKE :name_search
            OR email LIKE :email_search
        )";

        $params["id_search"] = "%$search%";
        $params["name_search"] = "%$search%";
        $params["email_search"] = "%$search%";
    }

    if (in_array($status_filter, $allowed_statuses, true)) {
        $sql .= " AND order_status = :status_filter";
        $params["status_filter"] = $status_filter;
    }
    if ($date_filter !== "") {
        $date_object = DateTime::createFromFormat("!Y-m-d", $date_filter);

        if ($date_object && $date_object->format("Y-m-d") === $date_filter) {
            $sql .= " AND DATE(placed_on) = :order_date";
            $params["order_date"] = $date_filter;
        }
    }
    // COUNT ALL ORDERS MATCHING THE CURRENT FILTERS
    $count_sql = "SELECT COUNT(*) FROM orders WHERE 1=1";
    $count_params = $params;

    if ($search !== "") {
        $count_sql .= " AND (
            CAST(id AS CHAR) LIKE :id_search
            OR name LIKE :name_search
            OR email LIKE :email_search
        )";
    }

    if (in_array($status_filter, $allowed_statuses, true)) {
        $count_sql .= " AND order_status = :status_filter";
    }

    if ($date_filter !== "") {
        $date_object = DateTime::createFromFormat("!Y-m-d", $date_filter);
        if ($date_object && $date_object->format("Y-m-d") === $date_filter) {
            $count_sql .= " AND DATE(placed_on) = :order_date";
        }
    }

    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->execute($count_params);
    $total_orders = (int)$count_stmt->fetchColumn();
    $total_pages = max(1, (int)ceil($total_orders / $limit));

    // LOAD ONLY THE CURRENT PAGE. CSV EXPORT STILL LOADS ALL FILTERED ORDERS.
    $sql .= " ORDER BY id DESC";
    $is_csv_export = isset($_GET["export"]) && $_GET["export"] === "csv";

    if (!$is_csv_export) {
        $sql .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);

    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // EXPORT FILTERED ORDERS TO CSV
    if (isset($_GET["export"]) && $_GET["export"] === "csv") {
        $filename = "welljal_orders_" . date("Y-m-d_H-i-s") . ".csv";

        header("Content-Type: text/csv; charset=UTF-8");
        header("Content-Disposition: attachment; filename=\"" . $filename . "\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        $output = fopen("php://output", "w");

        // UTF-8 BOM helps Excel display text correctly.
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, [
            "Order ID", "Customer Name", "Email", "Phone",
            "Products", "Total Price", "Payment Method",
            "Payment Status", "Order Date", "Order Status"
        ]);

        foreach ($orders as $order) {
            fputcsv($output, [
                $order["id"] ?? "",
                $order["name"] ?? "",
                $order["email"] ?? "",
                $order["number"] ?? "",
                $order["total_products"] ?? "",
                $order["total_price"] ?? "",
                $order["method"] ?? "",
                $order["payment_status"] ?? "",
                $order["placed_on"] ?? "",
                $order["order_status"] ?? ""
            ]);
        }

        fclose($output);
        exit;
    }

} catch (PDOException $e) {

    $error = "Unable to load orders.";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Orders - Welljal Pumps</title>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>

body {
    background: #f4f6f9;
    font-family: Arial, sans-serif;
}

.page-box {
    margin-top: 35px;
    margin-bottom: 40px;
}

.page-title {
    color: #172b4d;
    font-weight: 600;
    margin-bottom: 25px;
}

/* MESSAGE */

.success {
    background: #d4edda;
    color: #155724;
    padding: 12px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.error {
    background: #f8d7da;
    color: #721c24;
    padding: 12px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
}

/* TABLE BOX */

.table-box {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    border: 1px solid #e2e6ea;
}

/* TABLE */

.order-table {
    width: 100%;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.order-table thead th {
    background: #0876c9;
    color: white;
    font-weight: 600;
    font-size: 14px;
    padding: 14px 12px;
    border: none;
    white-space: nowrap;
}

.order-table thead th:first-child {
    border-radius: 7px 0 0 0;
}

.order-table thead th:last-child {
    border-radius: 0 7px 0 0;
}

.order-table tbody td {
    padding: 14px 12px;
    vertical-align: middle;
    border-bottom: 1px solid #e5e7eb;
    color: #444;
    font-size: 14px;
}

.order-table tbody tr:hover {
    background: #f8fbff;
}

.order-id {
    font-weight: bold;
    color: #063b6d;
}

.customer-name {
    font-weight: 600;
    color: #172b4d;
}

.email {
    color: #555;
}

.product {
    max-width: 220px;
}

.total {
    font-weight: bold;
    color: #0876c9;
    white-space: nowrap;
}

/* STATUS */

.status {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.pending {
    background: #ffc107;
    color: #000;
}

.processing {
    background: #17a2b8;
    color: white;
}

.completed {
    background: #28a745;
    color: white;
}

.cancelled {
    background: #dc3545;
    color: white;
}

/* STATUS FORM */

.status-form {
    display: flex;
    align-items: center;
    gap: 6px;
}

.status-form select {
    width: 115px;
    height: 34px;
    font-size: 13px;
    padding: 3px 6px;
}

.status-form button {
    height: 34px;
    font-size: 12px;
    white-space: nowrap;
}

/* VIEW BUTTON */

.view-btn {
    background: #0876c9;
    color: white;
    border: none;
    padding: 7px 12px;
    border-radius: 5px;
    font-size: 13px;
    text-decoration: none;
    display: inline-block;
    white-space: nowrap;
}

.view-btn:hover {
    background: #063b6d;
    color: white;
    text-decoration: none;
}

/* NO ORDERS */

.no-orders {
    background: white;
    padding: 40px;
    text-align: center;
    border-radius: 10px;
    border: 1px solid #ddd;
}

.no-orders h4 {
    color: #172b4d;
}

/* BACK BUTTON */

.back-btn {
    margin-top: 25px;
}

/* RESPONSIVE */

@media(max-width: 1200px) {

    .table-box {
        overflow-x: auto;
    }

    .order-table {
        min-width: 1250px;
    }

}

</style>

</head>

<body>

<div class="container-fluid page-box">

    <!-- TITLE -->

    <h2 class="page-title">
        🛒 Customer Orders
    </h2>
    
<form method="GET" class="mb-4">
    <div class="row">

        <div class="col-md-3 mb-2">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search Order ID, Customer Name or Email"
                   value="<?= htmlspecialchars($search) ?>">
        </div>

        <div class="col-md-2 mb-2">
            <select name="status" class="form-control">
                <option value="">All Orders</option>
                <option value="pending" <?= $status_filter === "pending" ? "selected" : "" ?>>Pending</option>
                <option value="processing" <?= $status_filter === "processing" ? "selected" : "" ?>>Processing</option>
                <option value="completed" <?= $status_filter === "completed" ? "selected" : "" ?>>Completed</option>
                <option value="cancelled" <?= $status_filter === "cancelled" ? "selected" : "" ?>>Cancelled</option>
            </select>
        </div>

        <div class="col-md-2 mb-2">
            <input type="date"
                   name="order_date"
                   class="form-control"
                   value="<?= htmlspecialchars($date_filter) ?>">
        </div>

        <div class="col-md-2 mb-2">
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-search"></i> Search
            </button>
        </div>

        <div class="col-md-2 mb-2">
            <button type="submit"
                    name="export"
                    value="csv"
                    class="btn btn-success btn-block">
                Export CSV
            </button>
        </div>

        <div class="col-md-1 mb-2">
            <a href="order.php" class="btn btn-secondary btn-block">
                Reset
            </a>
        </div>

    </div>
</form>

    <!-- SUCCESS -->

    <?php if ($message !== ""): ?>

        <div class="success">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>


    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <?php if (empty($orders)): ?>

        <!-- NO ORDERS -->

        <div class="no-orders">

            <h4>No Orders Found</h4>

            <p class="text-muted">
                Currently there are no customer orders.
            </p>

        </div>

    <?php else: ?>

        <!-- ORDER TABLE -->

        <div class="table-box">

            <div class="table-responsive">

                <table class="table order-table">

                    <thead>

                        <tr>

                            <th>Order ID</th>

                            <th>Customer</th>

                            <th>Email</th>

                            <th>Phone</th>

                            <th>Product</th>

                            <th>Total</th>

                            <th>Payment</th>

                            <th>Date</th>

                            <th>Status</th>

                            <th>Update</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php foreach ($orders as $order): ?>

                        <?php

                        $status = strtolower(
                            trim($order["order_status"] ?? "pending")
                        );

                        $status_class = "pending";

                        if ($status === "completed") {

                            $status_class = "completed";

                        } elseif ($status === "cancelled") {

                            $status_class = "cancelled";

                        } elseif ($status === "processing") {

                            $status_class = "processing";
                        }

                        ?>


                        <tr>

                            <!-- ORDER ID -->

                            <td>

                                <span class="order-id">

                                    #<?= (int)$order["id"] ?>

                                </span>

                            </td>


                            <!-- CUSTOMER -->

                            <td>

                                <span class="customer-name">

                                    <?= htmlspecialchars(
                                        $order["name"] ?? ""
                                    ) ?>

                                </span>

                            </td>


                            <!-- EMAIL -->

                            <td>

                                <span class="email">

                                    <?= htmlspecialchars(
                                        $order["email"] ?? ""
                                    ) ?>

                                </span>

                            </td>


                            <!-- PHONE -->

                            <td>

                                <?= htmlspecialchars(
                                    $order["number"] ?? ""
                                ) ?>

                            </td>


                            <!-- PRODUCT -->

                            <td class="product">

                                <?= htmlspecialchars(
                                    $order["total_products"] ?? ""
                                ) ?>

                            </td>


                            <!-- TOTAL -->

                            <td>

                                <span class="total">

                                    ₹<?= number_format(
                                        (float)($order["total_price"] ?? 0)
                                    ) ?>

                                </span>

                            </td>


                            <!-- PAYMENT -->

                            <td>

                                <?= htmlspecialchars(
                                    $order["method"] ?? ""
                                ) ?>

                                <br>

                                <small>

                                    <?= htmlspecialchars(
                                        ucfirst(
                                            $order["payment_status"] ?? ""
                                        )
                                    ) ?>

                                </small>

                            </td>


                            <!-- DATE -->

                            <td>

                                <?= htmlspecialchars(
                                    $order["placed_on"] ?? ""
                                ) ?>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <span class="status <?= $status_class ?>">

                                    <?= htmlspecialchars(
                                        ucfirst($status)
                                    ) ?>

                                </span>

                            </td>


                            <!-- UPDATE STATUS -->

                            <td>

                                <form
                                    method="post"
                                    class="status-form"
                                >

                                    <input
                                        type="hidden"
                                        name="order_id"
                                        value="<?= (int)$order["id"] ?>"
                                    >

                                    <select
                                        name="order_status"
                                        class="form-control"
                                    >

                                        <option
                                            value="pending"
                                            <?= $status === "pending"
                                                ? "selected"
                                                : "" ?>
                                        >
                                            Pending
                                        </option>

                                        <option
                                            value="processing"
                                            <?= $status === "processing"
                                                ? "selected"
                                                : "" ?>
                                        >
                                            Processing
                                        </option>

                                        <option
                                            value="completed"
                                            <?= $status === "completed"
                                                ? "selected"
                                                : "" ?>
                                        >
                                            Completed
                                        </option>

                                        <option
                                            value="cancelled"
                                            <?= $status === "cancelled"
                                                ? "selected"
                                                : "" ?>
                                        >
                                            Cancelled
                                        </option>

                                    </select>


                                    <button
                                        type="submit"
                                        name="update_status"
                                        class="btn btn-success"
                                    >
                                        Update
                                    </button>

                                </form>

                            </td>


                            <!-- VIEW ORDER -->

                            <td>

                                <a
                                    href="order_view.php?id=<?= (int)$order["id"] ?>"
                                    class="view-btn"
                                >
                                    View
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    <?php endif; ?>

    <!-- PAGINATION -->
    <?php if ($total_orders > 0 && $total_pages > 1 && !(isset($_GET["export"]) && $_GET["export"] === "csv")): ?>
        <nav class="mt-4" aria-label="Orders pagination">
            <ul class="pagination justify-content-center flex-wrap">
                <?php
                $query_params = $_GET;
                unset($query_params["page"], $query_params["export"]);
                ?>

                <li class="page-item <?= $page <= 1 ? "disabled" : "" ?>">
                    <?php $query_params["page"] = max(1, $page - 1); ?>
                    <a class="page-link" href="?<?= htmlspecialchars(http_build_query($query_params)) ?>">Previous</a>
                </li>

                <?php for ($page_number = 1; $page_number <= $total_pages; $page_number++): ?>
                    <?php $query_params["page"] = $page_number; ?>
                    <li class="page-item <?= $page_number === $page ? "active" : "" ?>">
                        <a class="page-link" href="?<?= htmlspecialchars(http_build_query($query_params)) ?>">
                            <?= $page_number ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= $page >= $total_pages ? "disabled" : "" ?>">
                    <?php $query_params["page"] = min($total_pages, $page + 1); ?>
                    <a class="page-link" href="?<?= htmlspecialchars(http_build_query($query_params)) ?>">Next</a>
                </li>
            </ul>
            <p class="text-center text-muted">
                Showing page <?= $page ?> of <?= $total_pages ?> (<?= $total_orders ?> orders)
            </p>
        </nav>
    <?php endif; ?>


    <!-- BACK -->

    <div class="back-btn">

        <a
            href="dashboard.php"
            class="btn btn-secondary"
        >
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>

</html>