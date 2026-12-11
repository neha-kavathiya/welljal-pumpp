<?php

session_start();

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config.php";

/* =========================
   WELLJAL DASHBOARD DATA
   ========================= */

$total_products = 0;
$total_orders = 0;
$pending_orders = 0;
$total_customers = 0;
$total_messages = 0;
$total_order_value = 0;

$recent_orders = [];
$recent_messages = [];

/* =========================
   TOTAL PRODUCTS
   ========================= */
try {
    $stmt = $conn->query("SELECT COUNT(*) FROM products");
    $total_products = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $total_products = 0;
}

/* =========================
   TOTAL ORDERS
   ========================= */
try {
    $stmt = $conn->query("SELECT COUNT(*) FROM orders");
    $total_orders = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $total_orders = 0;
}

/* =========================
   PENDING ORDERS
   ========================= */
try {
    $stmt = $conn->query("
        SELECT COUNT(*)
        FROM orders
        WHERE order_status = 'pending'
    ");

    $pending_orders = (int) $stmt->fetchColumn();

} catch (PDOException $e) {
    $pending_orders = 0;
}

/* =========================
   TOTAL CUSTOMERS
   ========================= */
try {
    $stmt = $conn->query("
        SELECT COUNT(*)
        FROM users
        WHERE user_type = 'user'
    ");

    $total_customers = (int) $stmt->fetchColumn();

} catch (PDOException $e) {
    $total_customers = 0;
}

/* =========================
   TOTAL ENQUIRIES
   ========================= */
try {
    $stmt = $conn->query("SELECT COUNT(*) FROM message");
    $total_messages = (int) $stmt->fetchColumn();

} catch (PDOException $e) {
    $total_messages = 0;
}

/* =========================
   TOTAL ORDER VALUE
   ========================= */
try {
    $stmt = $conn->query("
        SELECT COALESCE(SUM(total_price), 0)
        FROM orders
    ");

    $total_order_value = (float) $stmt->fetchColumn();

} catch (PDOException $e) {
    $total_order_value = 0;
}

/* =========================
   RECENT ORDERS
   ========================= */
try {

    $stmt = $conn->query("
        SELECT
            id,
            name,
            email,
            total_products,
            total_price,
            placed_on,
            order_status
        FROM orders
        ORDER BY id DESC
        LIMIT 5
    ");

    $recent_orders = $stmt->fetchAll();

} catch (PDOException $e) {
    $recent_orders = [];
}

/* =========================
   RECENT CUSTOMER ENQUIRIES
   ========================= */
try {

    $stmt = $conn->query("
        SELECT
            id,
            name,
            email,
            number,
            message
        FROM message
        ORDER BY id DESC
        LIMIT 5
    ");

    $recent_messages = $stmt->fetchAll();

} catch (PDOException $e) {
    $recent_messages = [];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Welljal Pumps | Dashboard</title>

    <!-- Google Font -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="plugins/fontawesome-free/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <!-- =========================
         NAVBAR
    ========================== -->

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <!-- Left navbar links -->

        <ul class="navbar-nav">

            <li class="nav-item">

                <a class="nav-link"
                   data-widget="pushmenu"
                   href="#"
                   role="button">

                    <i class="fas fa-bars"></i>

                </a>

            </li>

            <li class="nav-item d-none d-sm-inline-block">

                <a href="dashboard.php"
                   class="nav-link">

                    Dashboard

                </a>

            </li>

        </ul>

        <!-- Right navbar links -->

        <ul class="navbar-nav ml-auto">

            <!-- Pending Orders -->

            <li class="nav-item dropdown">

                <a class="nav-link"
                   data-toggle="dropdown"
                   href="#">

                    <i class="fas fa-shopping-cart"></i>

                    <?php if ($pending_orders > 0): ?>

                        <span class="badge badge-danger navbar-badge">
                            <?php echo $pending_orders; ?>
                        </span>

                    <?php endif; ?>

                </a>

                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                    <span class="dropdown-item dropdown-header">

                        <?php echo $pending_orders; ?> Pending Orders

                    </span>

                    <div class="dropdown-divider"></div>

                    <a href="order.php"
                       class="dropdown-item">

                        <i class="fas fa-shopping-cart mr-2"></i>

                        View Orders

                    </a>

                </div>

            </li>

            <!-- Enquiries -->

            <li class="nav-item dropdown">

                <a class="nav-link"
                   data-toggle="dropdown"
                   href="#">

                    <i class="far fa-comments"></i>

                    <?php if ($total_messages > 0): ?>

                        <span class="badge badge-warning navbar-badge">
                            <?php echo $total_messages; ?>
                        </span>

                    <?php endif; ?>

                </a>

                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                    <span class="dropdown-item dropdown-header">

                        <?php echo $total_messages; ?> Customer Enquiries

                    </span>

                    <div class="dropdown-divider"></div>

                    <a href="enquiries.php"
                       class="dropdown-item">

                        <i class="fas fa-envelope mr-2"></i>

                        View Enquiries

                    </a>

                </div>

            </li>

            <!-- Admin -->

            <li class="nav-item">

                <a class="nav-link"
                   href="admin.php">

                    <i class="fas fa-user"></i>

                </a>

            </li>

            <!-- Logout -->

            <li class="nav-item">

                <a class="nav-link"
                   href="logout.php">

                    <i class="fas fa-sign-out-alt"></i>

                </a>

            </li>

        </ul>

    </nav>


    <!-- =========================
         SIDEBAR
    ========================== -->

    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <!-- Brand -->

        <a href="dashboard.php"
           class="brand-link">

            <span class="brand-text font-weight-light">
                <b>Welljal Pumps</b>
            </span>

        </a>

        <!-- Sidebar -->

        <div class="sidebar">

            <!-- Admin -->

            <div class="user-panel mt-3 pb-3 mb-3 d-flex">

                <div class="image">

                    <i class="fas fa-user-circle fa-2x text-white"></i>

                </div>

                <div class="info">

                    <a href="admin.php"
                       class="d-block">

                        Welljal

                    </a>

                </div>

            </div>

            <!-- Menu -->

            <nav class="mt-2">

                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu">

                    <li class="nav-item">

                        <a href="dashboard.php"
                           class="nav-link active">

                            <i class="nav-icon fas fa-tachometer-alt"></i>

                            <p>
                                Dashboard
                            </p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="products.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-box"></i>

                            <p>
                                Products
                            </p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="order.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-shopping-cart"></i>

                            <p>
                                Orders
                            </p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="order_view.php?id=1001"
                           class="nav-link">

                            <i class="nav-icon fas fa-file-invoice"></i>

                            <p>
                                Order View
                            </p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="enquiries.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-envelope"></i>

                            <p>
                                Enquiries
                            </p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="admin.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-user-cog"></i>

                            <p>
                                Admin Profile
                            </p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="logout.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-sign-out-alt"></i>

                            <p>
                                Logout
                            </p>

                        </a>

                    </li>

                </ul>

            </nav>

        </div>

    </aside>


    <!-- =========================
         CONTENT
    ========================== -->

    <div class="content-wrapper">

        <!-- Header -->

        <div class="content-header">

            <div class="container-fluid">

                <div class="row mb-2">

                    <div class="col-sm-6">

                        <h1 class="m-0">
                            Welljal Pumps Dashboard
                        </h1>
                        <p class="text-muted mb-0">
    Welcome Back, Admin! Manage your Welljal Pumps business from one place.
</p>
<p class="text-muted mb-0">
    <i class="far fa-calendar-alt"></i>
    <?php echo date("l, d F Y"); ?>
</p>
<div class="mt-3">
    <a href="products.php" class="btn btn-primary mr-2">
        <i class="fas fa-plus"></i> Add New Product
    </a>

    <a href="products.php" class="btn btn-success mr-2">
        <i class="fas fa-box"></i> Manage Products
    </a>

    <a href="order.php" class="btn btn-warning mr-2">
        <i class="fas fa-shopping-cart"></i> View Orders
    </a>

    <a href="customer.php" class="btn btn-info">
        <i class="fas fa-users"></i> Manage Customers
    </a>
</div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Main Content -->

        <section class="content">

            <div class="container-fluid">


                <!-- =========================
                     TOP CARDS
                ========================== -->

                <div class="row">

                    <!-- Products -->

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-info">

                            <div class="inner">

                                <h3>
                                    <?php echo $total_products; ?>
                                </h3>

                                <p>
                                    Total Products
                                </p>

                            </div>

                            <div class="icon">

                                <i class="fas fa-box"></i>

                            </div>

                            <a href="products.php"
                               class="small-box-footer">

                                More info
                                <i class="fas fa-arrow-circle-right"></i>

                            </a>

                        </div>

                    </div>


                    <!-- Orders -->

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-success">

                            <div class="inner">

                                <h3>
                                    <?php echo $total_orders; ?>
                                </h3>

                                <p>
                                    Total Orders
                                </p>

                            </div>

                            <div class="icon">

                                <i class="fas fa-shopping-cart"></i>

                            </div>

                            <a href="order.php"
                               class="small-box-footer">

                                More info
                                <i class="fas fa-arrow-circle-right"></i>

                            </a>

                        </div>

                    </div>


                    <!-- Pending -->

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-warning">

                            <div class="inner">

                                <h3>
                                    <?php echo $pending_orders; ?>
                                </h3>

                                <p>
                                    Pending Orders
                                </p>

                            </div>

                            <div class="icon">

                                <i class="fas fa-clock"></i>

                            </div>

                            <a href="order.php"
                               class="small-box-footer">

                                More info
                                <i class="fas fa-arrow-circle-right"></i>

                            </a>

                        </div>

                    </div>


                    <!-- Customers -->

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-danger">

                            <div class="inner">

                                <h3>
                                    <?php echo $total_customers; ?>
                                </h3>

                                <p>
                                    Customer
                                </p>

                            </div>

                            <div class="icon">

                                <i class="fas fa-users"></i>

                            </div>

                            <a href="customer.php"
                               class="small-box-footer">

                                Customer Data
                                <i class="fas fa-arrow-circle-right"></i>

                            </a>

                        </div>

                    </div>

                </div>


                <!-- =========================
                     SECOND ROW
                ========================== -->

                <div class="row">


                    <!-- Total Order Value -->

                    <div class="col-lg-4 col-6">

                        <div class="info-box">

                            <span class="info-box-icon bg-success">

                                <i class="fas fa-rupee-sign"></i>

                            </span>

                            <div class="info-box-content">

                                <span class="info-box-text">
                                    Total Order Value
                                </span>

                                <span class="info-box-number">

                                    ₹<?php echo number_format($total_order_value, 2); ?>

                                </span>

                            </div>

                        </div>

                    </div>


                    <!-- Enquiries -->

                    <div class="col-lg-4 col-6">

                        <div class="info-box">

                            <span class="info-box-icon bg-warning">

                                <i class="fas fa-envelope"></i>

                            </span>

                            <div class="info-box-content">

                                <span class="info-box-text">
                                    Customer Enquiries
                                </span>

                                <span class="info-box-number">

                                    <?php echo $total_messages; ?>

                                </span>

                            </div>

                        </div>

                    </div>


                    <!-- Business -->

                    <div class="col-lg-4 col-6">

                        <div class="info-box">

                            <span class="info-box-icon bg-info">

                                <i class="fas fa-water"></i>

                            </span>

                            <div class="info-box-content">

                                <span class="info-box-text">
                                    Welljal Pumps
                                </span>

                                <span class="info-box-number">
                                    Active
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- =========================
                     RECENT ORDERS + ENQUIRIES
                ========================== -->

                <div class="row">


                    <!-- Recent Orders -->

                    <div class="col-md-7">

                        <div class="card">

                            <div class="card-header">

                                <h3 class="card-title">

                                    <i class="fas fa-shopping-cart mr-1"></i>

                                    Recent Orders

                                </h3>

                                <div class="card-tools">

                                    <a href="order.php"
                                       class="btn btn-sm btn-primary">

                                        View All

                                    </a>

                                </div>

                            </div>

                            <div class="card-body p-0">

                                <div class="table-responsive">

                                    <table class="table table-striped table-hover">

                                        <thead>

                                            <tr>

                                                <th>Order</th>

                                                <th>Customer</th>

                                                <th>Product</th>

                                                <th>Amount</th>

                                                <th>Status</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                        <?php if (!empty($recent_orders)): ?>

                                            <?php foreach ($recent_orders as $order): ?>

                                                <tr>

                                                    <td>

                                                        #<?php echo htmlspecialchars($order["id"]); ?>

                                                    </td>

                                                    <td>

                                                        <?php echo htmlspecialchars($order["name"]); ?>

                                                    </td>

                                                    <td>

                                                        <?php echo htmlspecialchars($order["total_products"]); ?>

                                                    </td>

                                                    <td>

                                                        ₹<?php echo number_format((float)$order["total_price"], 2); ?>

                                                    </td>

                                                    <td>

                                                        <?php

                                                        $status = strtolower(
                                                            trim($order["order_status"])
                                                        );

                                                        if ($status === "pending") {

                                                            echo '<span class="badge badge-warning">Pending</span>';

                                                        } elseif ($status === "completed") {

                                                            echo '<span class="badge badge-success">Completed</span>';

                                                        } elseif ($status === "cancelled") {

                                                            echo '<span class="badge badge-danger">Cancelled</span>';

                                                        } else {

                                                            echo '<span class="badge badge-info">'
                                                                . htmlspecialchars($order["order_status"])
                                                                . '</span>';

                                                        }

                                                        ?>

                                                    </td>

                                                </tr>

                                            <?php endforeach; ?>

                                        <?php else: ?>

                                            <tr>

                                                <td colspan="5"
                                                    class="text-center">

                                                    No orders found.

                                                </td>

                                            </tr>

                                        <?php endif; ?>

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- Recent Enquiries -->

                    <div class="col-md-5">

                        <div class="card">

                            <div class="card-header">

                                <h3 class="card-title">

                                    <i class="fas fa-envelope mr-1"></i>

                                    Recent Enquiries

                                </h3>

                                <div class="card-tools">

                                    <a href="enquiries.php"
                                       class="btn btn-sm btn-warning">

                                        View All

                                    </a>

                                </div>

                            </div>

                            <div class="card-body">

                                <?php if (!empty($recent_messages)): ?>

                                    <?php foreach ($recent_messages as $msg): ?>

                                        <div class="media mb-3">

                                            <div class="mr-3">

                                                <i class="fas fa-user-circle fa-2x text-secondary"></i>

                                            </div>

                                            <div class="media-body">

                                                <h6 class="mb-1">

                                                    <strong>
                                                        <?php echo htmlspecialchars($msg["name"]); ?>
                                                    </strong>

                                                </h6>

                                                <small class="text-muted">

                                                    <?php echo htmlspecialchars($msg["email"]); ?>

                                                </small>

                                                <p class="mb-0 mt-1">

                                                    <?php

                                                    $message_text = $msg["message"];

                                                    if (strlen($message_text) > 80) {

                                                        $message_text =
                                                            substr($message_text, 0, 80)
                                                            . "...";

                                                    }

                                                    echo htmlspecialchars($message_text);

                                                    ?>

                                                </p>

                                            </div>

                                        </div>

                                        <?php if ($msg !== end($recent_messages)): ?>

                                            <hr>

                                        <?php endif; ?>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <div class="text-center text-muted">

                                        No customer enquiries found.

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- =========================
                     DASHBOARD INFORMATION
                ========================== -->

                <div class="row">

                    <div class="col-md-6">

                        <div class="card card-info">

                            <div class="card-header">

                                <h3 class="card-title">

                                    <i class="fas fa-chart-line mr-1"></i>

                                    Orders Summary

                                </h3>

                            </div>

                            <div class="card-body">

                                <p>

                                    <strong>Total Orders:</strong>

                                    <?php echo $total_orders; ?>

                                </p>

                                <p>

                                    <strong>Pending Orders:</strong>

                                    <?php echo $pending_orders; ?>

                                </p>

                                <p>

                                    <strong>Total Order Value:</strong>

                                    ₹<?php echo number_format($total_order_value, 2); ?>

                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="card card-success">

                            <div class="card-header">

                                <h3 class="card-title">

                                    <i class="fas fa-users mr-1"></i>

                                    Customer Summary

                                </h3>

                            </div>

                            <div class="card-body">

                                <p>

                                    <strong>Total Customers:</strong>

                                    <?php echo $total_customers; ?>

                                </p>

                                <p>

                                    <strong>Total Enquiries:</strong>

                                    <?php echo $total_messages; ?>

                                </p>

                                <p>

                                    <strong>Total Products:</strong>

                                    <?php echo $total_products; ?>

                                </p>

                            </div>

                        </div>

                    </div>

                </div>


            </div>

        </section>

    </div>


    <!-- =========================
         FOOTER
    ========================== -->

    <footer class="main-footer">

        <strong>
            Copyright &copy; <?php echo date("Y"); ?>
            Welljal Pumps.
        </strong>

        All rights reserved.

    </footer>

</div>


<!-- jQuery -->

<script src="plugins/jquery/jquery.min.js"></script>

<!-- Bootstrap -->

<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE -->

<script src="dist/js/adminlte.min.js"></script>

</body>

</html>

