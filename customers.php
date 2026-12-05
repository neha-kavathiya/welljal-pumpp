<?php

session_start();

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit;
}

require_once "../config.php";

try {

    // Get all customers
    $stmt = $conn->prepare("
        SELECT id, name, email, image
        FROM users
        WHERE user_type = 'user'
        ORDER BY id DESC
    ");

    $stmt->execute();
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $customers = [];
    $error = $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Welljal Pumps | Customers</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .header {
            background: #007bff;
            color: white;
            padding: 18px 25px;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            width: 95%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }

        .back-btn {
            text-decoration: none;
            background: #343a40;
            color: white;
            padding: 10px 18px;
            border-radius: 5px;
        }

        .back-btn:hover {
            background: #23272b;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #007bff;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .customer-img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }

        .no-image {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        .count {
            margin-bottom: 15px;
            color: #555;
        }

        @media (max-width: 600px) {

            .top-bar {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .title {
                font-size: 23px;
            }

            th,
            td {
                padding: 10px;
                font-size: 14px;
            }
        }

    </style>

</head>

<body>

<div class="header">
    Welljal Pumps - Admin Panel
</div>

<div class="container">

    <div class="top-bar">

        <div class="title">
            Customers
        </div>

        <a href="dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>

    <div class="card">

        <div class="count">
            <strong>Total Customers:</strong>
            <?php echo count($customers); ?>
        </div>

        <?php if (!empty($customers)): ?>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Email</th>
                </tr>

            </thead>

            <tbody>

            <?php foreach ($customers as $customer): ?>

                <tr>

                    <td>
                        #<?php echo htmlspecialchars($customer['id']); ?>
                    </td>

                    <td>

                        <?php

                        $imageName = basename($customer['image'] ?? '');

                        $imagePath =
                            "../uploaded_img/" . $imageName;

                        ?>

                        <?php if ($imageName !== ''): ?>

                            <img
                                src="<?php echo htmlspecialchars($imagePath); ?>"
                                class="customer-img"
                                alt="Customer">

                        <?php else: ?>

                            <div class="no-image">
                                No Image
                            </div>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?php
                        echo htmlspecialchars($customer['name']);
                        ?>
                    </td>

                    <td>
                        <?php
                        echo htmlspecialchars($customer['email']);
                        ?>
                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

        <?php else: ?>

            <div class="empty">
                No customers found.
            </div>

        <?php endif; ?>

    </div>

</div>

</body>

</html>