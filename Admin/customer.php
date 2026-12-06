<?php

session_start();

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config.php";

try {

    $stmt = $conn->query("
        SELECT id, name, email
        FROM users
        WHERE user_type = 'user'
        ORDER BY id DESC
    ");

    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $customers = [];

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Welljal Pumps | Customers</title>

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

    <link rel="stylesheet"
          href="plugins/fontawesome-free/css/all.min.css">

    <link rel="stylesheet"
          href="dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <!-- NAVBAR -->

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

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

        <ul class="navbar-nav ml-auto">

            <li class="nav-item">

                <a class="nav-link"
                   href="admin.php">

                    <i class="fas fa-user"></i>

                </a>

            </li>

            <li class="nav-item">

                <a class="nav-link"
                   href="logout.php">

                    <i class="fas fa-sign-out-alt"></i>

                </a>

            </li>

        </ul>

    </nav>


    <!-- SIDEBAR -->

    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="dashboard.php"
           class="brand-link">

            <span class="brand-text font-weight-light">

                <b>Welljal Pumps</b>

            </span>

        </a>

        <div class="sidebar">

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


            <nav class="mt-2">

                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu">


                    <!-- Dashboard -->

                    <li class="nav-item">

                        <a href="dashboard.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-tachometer-alt"></i>

                            <p>Dashboard</p>

                        </a>

                    </li>


                    <!-- Products -->

                    <li class="nav-item">

                        <a href="products.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-box"></i>

                            <p>Products</p>

                        </a>

                    </li>


                    <!-- Orders -->

                    <li class="nav-item">

                        <a href="order.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-shopping-cart"></i>

                            <p>Orders</p>

                        </a>

                    </li>


                    <!-- Enquiries -->

                    <li class="nav-item">

                        <a href="enquiries.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-envelope"></i>

                            <p>Enquiries</p>

                        </a>

                    </li>


                    <!-- Customers -->

                    <li class="nav-item">

                        <a href="customers.php"
                           class="nav-link active">

                            <i class="nav-icon fas fa-users"></i>

                            <p>Customers</p>

                        </a>

                    </li>


                    <!-- Admin -->

                    <li class="nav-item">

                        <a href="admin.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-user-cog"></i>

                            <p>Admin Profile</p>

                        </a>

                    </li>


                    <!-- Logout -->

                    <li class="nav-item">

                        <a href="logout.php"
                           class="nav-link">

                            <i class="nav-icon fas fa-sign-out-alt"></i>

                            <p>Logout</p>

                        </a>

                    </li>

                </ul>

            </nav>

        </div>

    </aside>


    <!-- CONTENT -->

    <div class="content-wrapper">

        <div class="content-header">

            <div class="container-fluid">

                <div class="row mb-2">

                    <div class="col-sm-6">

                        <h1 class="m-0">
                            Customers
                        </h1>

                    </div>

                </div>

            </div>

        </div>


        <section class="content">

            <div class="container-fluid">


                <!-- Customer Count -->

                <div class="row">

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-info">

                            <div class="inner">

                                <h3>
                                    <?php echo count($customers); ?>
                                </h3>

                                <p>
                                    Total Customers
                                </p>

                            </div>

                            <div class="icon">

                                <i class="fas fa-users"></i>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Customer Table -->

                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-users mr-2"></i>

                            Registered Customers

                        </h3>

                        <div class="card-tools">

                            <a href="dashboard.php"
                               class="btn btn-sm btn-primary">

                                <i class="fas fa-arrow-left"></i>

                                Dashboard

                            </a>

                        </div>

                    </div>


                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover">

                                <thead>

                                    <tr>

                                        <th style="width:80px;">
                                            ID
                                        </th>

                                        <th>
                                            Customer Name
                                        </th>

                                        <th>
                                            Email
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                <?php if (!empty($customers)): ?>

                                    <?php foreach ($customers as $customer): ?>

                                        <tr>

                                            <td>

                                                #<?php
                                                echo htmlspecialchars(
                                                    $customer['id']
                                                );
                                                ?>

                                            </td>

                                            <td>

                                                <i class="fas fa-user-circle mr-2 text-secondary"></i>

                                                <?php
                                                echo htmlspecialchars(
                                                    $customer['name']
                                                );
                                                ?>

                                            </td>

                                            <td>

                                                <i class="fas fa-envelope mr-2 text-secondary"></i>

                                                <?php
                                                echo htmlspecialchars(
                                                    $customer['email']
                                                );
                                                ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>

                                        <td colspan="3"
                                            class="text-center text-muted">

                                            No customers found.

                                        </td>

                                    </tr>

                                <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </div>


    <!-- FOOTER -->

    <footer class="main-footer">

        <strong>

            Copyright &copy;
            <?php echo date("Y"); ?>

            Welljal Pumps.

        </strong>

        All rights reserved.

    </footer>

</div>


<script src="plugins/jquery/jquery.min.js"></script>

<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="dist/js/adminlte.min.js"></script>

</body>

</html>