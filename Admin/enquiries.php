<?php

session_start();

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit;
}

require_once "../config.php";

$enquiries = [];
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"])) {
    $enquiry_id = (int)($_POST["enquiry_id"] ?? 0);
    $new_status = strtolower(trim($_POST["status"] ?? ""));
    $allowed_statuses = ["pending", "read", "replied"];
    if ($enquiry_id > 0 && in_array($new_status, $allowed_statuses, true)) {
        try {
            $update = $conn->prepare("UPDATE message SET status = :status WHERE id = :id");
            $update->execute([":status" => $new_status, ":id" => $enquiry_id]);
            $success = "Enquiry status updated successfully.";
        } catch (PDOException $e) {
            $error = "Unable to update enquiry status.";
        }
    } else {
        $error = "Invalid enquiry status.";
    }
}

try {

    $stmt = $conn->query("
        SELECT *
        FROM message
        ORDER BY id DESC
    ");

    $enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $error = "Unable to load enquiries.";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Enquiries - Welljal Pumps</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>

        body {
            background-color: #f4f6f9;
        }

        .page-box {
            margin-top: 40px;
            margin-bottom: 40px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .enquiry-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .customer-name {
            font-size: 20px;
            font-weight: bold;
        }

        .enquiry-info {
            margin-top: 8px;
            color: #555;
        }

        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .pending {
            background: #ffc107;
            color: #000;
        }

        .read {
            background: #28a745;
            color: #fff;
        }

        .replied {
            background: #17a2b8;
            color: #fff;
        }

        .no-enquiries {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .back-btn {
            margin-top: 25px;
        }

    </style>

</head>

<body>

<div class="container page-box">

    <h2 class="page-title">
        📩 Customer Enquiries
    </h2>


    <?php if ($error): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>


    <?php if (empty($enquiries)): ?>

        <div class="no-enquiries">

            <h4>No Enquiries Found</h4>

            <p class="text-muted">
                Currently there are no customer enquiries.
            </p>

        </div>

    <?php else: ?>


        <?php foreach ($enquiries as $enquiry): ?>

            <?php

            /*
             * Different database versions may use
             * different column names.
             */

            $name = $enquiry['name'] ?? '';
            $email = $enquiry['email'] ?? '';
            $phone = $enquiry['number'] ?? ($enquiry['phone'] ?? '');
            $message = $enquiry['message'] ?? ($enquiry['msg'] ?? '');
            $status = strtolower($enquiry['status'] ?? 'pending');

            $status_class = 'pending';

            if ($status === 'read') {
                $status_class = 'read';
            } elseif ($status === 'replied') {
                $status_class = 'replied';
            }

            ?>


            <div class="enquiry-card">

                <?php if ($name !== ''): ?>

                    <div class="customer-name">

                        <?= htmlspecialchars($name) ?>

                    </div>

                <?php endif; ?>


                <?php if ($email !== ''): ?>

                    <div class="enquiry-info">

                        📧 Email:
                        <?= htmlspecialchars($email) ?>

                    </div>

                <?php endif; ?>


                <?php if ($phone !== ''): ?>

                    <div class="enquiry-info">

                        📞 Phone:
                        <?= htmlspecialchars($phone) ?>

                    </div>

                <?php endif; ?>


                <?php if ($message !== ''): ?>

                    <div class="enquiry-info">

                        💬 Enquiry:
                        <?= nl2br(htmlspecialchars($message)) ?>

                    </div>

                <?php endif; ?>


                <?php if (isset($enquiry['created_at'])): ?>

                    <div class="enquiry-info">

                        📅 Date:
                        <?= htmlspecialchars($enquiry['created_at']) ?>

                    </div>

                <?php endif; ?>


                <div class="enquiry-info">
                    <span class="status <?= $status_class ?>">
                        <?= htmlspecialchars(ucfirst($status)) ?>
                    </span>
                </div>

                <form method="POST" style="margin-top: 12px;">
                    <input type="hidden" name="enquiry_id" value="<?= (int)$enquiry['id'] ?>">
                    <div class="form-row align-items-center">
                        <div class="col-sm-6 mb-2">
                            <select name="status" class="form-control">
                                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="read" <?= $status === 'read' ? 'selected' : '' ?>>Read</option>
                                <option value="replied" <?= $status === 'replied' ? 'selected' : '' ?>>Replied</option>
                            </select>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                        </div>
                    </div>
                </form>

            </div>


        <?php endforeach; ?>


    <?php endif; ?>


    <div class="back-btn">

        <a href="dashboard.php"
           class="btn btn-primary">

            ← Back to Dashboard

        </a>

    </div>

</div>

</body>

</html>