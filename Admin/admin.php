<?php

session_start();

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit;
}

require_once "../config.php";

$admin_id = $_SESSION["admin_id"];

$success = "";
$error = "";

/* Get current admin details */
$stmt = $conn->prepare("SELECT * FROM admin WHERE id = :id LIMIT 1");
$stmt->execute([
    ":id" => $admin_id
]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    die("Admin account not found.");
}


/* Update Profile */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);

    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];


    if ($name == "" || $email == "") {

        $error = "Name and email are required.";

    } else {

        /* Check email already used by another admin */
        $stmt = $conn->prepare(
            "SELECT id FROM admin
             WHERE email = :email AND id != :id
             LIMIT 1"
        );

        $stmt->execute([
            ":email" => $email,
            ":id" => $admin_id
        ]);

        $email_exists = $stmt->fetch(PDO::FETCH_ASSOC);


        if ($email_exists) {

            $error = "This email is already in use.";

        } else {

            /* Password Change */
            if ($current_password != "" ||
                $new_password != "" ||
                $confirm_password != "") {

                if ($current_password == "" ||
                    $new_password == "" ||
                    $confirm_password == "") {

                    $error = "Please fill all password fields.";

                } elseif (md5($current_password) !== $admin["password"]) {

                    $error = "Current password is incorrect.";

                } elseif ($new_password !== $confirm_password) {

                    $error = "New password and confirm password do not match.";

                } elseif (strlen($new_password) < 6) {

                    $error = "New password must be at least 6 characters.";

                } else {

                    $hashed_password = md5($new_password);

                    $stmt = $conn->prepare(
                        "UPDATE admin
                         SET name = :name,
                             email = :email,
                             password = :password
                         WHERE id = :id"
                    );

                    $stmt->execute([
                        ":name" => $name,
                        ":email" => $email,
                        ":password" => $hashed_password,
                        ":id" => $admin_id
                    ]);

                    $_SESSION["admin_username"] = $name;

                    $success = "Profile and password updated successfully.";

                    /* Refresh admin data */
                    $stmt = $conn->prepare(
                        "SELECT * FROM admin WHERE id = :id LIMIT 1"
                    );

                    $stmt->execute([
                        ":id" => $admin_id
                    ]);

                    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
                }

            } else {

                /* Update only name and email */

                $stmt = $conn->prepare(
                    "UPDATE admin
                     SET name = :name,
                         email = :email
                     WHERE id = :id"
                );

                $stmt->execute([
                    ":name" => $name,
                    ":email" => $email,
                    ":id" => $admin_id
                ]);

                $_SESSION["admin_username"] = $name;

                $success = "Profile updated successfully.";

                /* Refresh admin data */
                $stmt = $conn->prepare(
                    "SELECT * FROM admin WHERE id = :id LIMIT 1"
                );

                $stmt->execute([
                    ":id" => $admin_id
                ]);

                $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

```
<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Admin Profile - Welljal Pumps</title>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>

    body {
        background-color: #eef1f5;
    }

    .profile-box {
        max-width: 700px;
        margin: 50px auto;
    }

    .profile-card {
        background: white;
        border: 2px solid #243447;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.16);
    }

    .form-control {
        border: 1.5px solid #3b4a5a;
        border-radius: 6px;
    }

    .form-control:focus {
        border-color: #1f2d3d;
        box-shadow: 0 0 0 0.15rem rgba(31,45,61,0.15);
    }

    .profile-icon {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: #243447;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin: 0 auto 20px;
    }

    .profile-title {
        text-align: center;
        margin-bottom: 30px;
    }

    .section-title {
        margin-top: 25px;
        margin-bottom: 15px;
        color: #1f2937;
        font-weight: bold;
    }

    label {
        font-weight: bold;
    }

    .back-btn {
        margin-top: 20px;
    }

</style>
```

</head>

<body>

<div class="container">

```
<div class="profile-box">

    <div class="profile-card">

        <div class="profile-icon">
            👤
        </div>

        <h2 class="profile-title">
            Admin Profile
        </h2>


        <?php if ($success != "") { ?>

            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>

        <?php } ?>


        <?php if ($error != "") { ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php } ?>


        <form method="POST">

            <h5 class="section-title">
                Admin Information
            </h5>

            <div class="form-group">

                <label>Admin Name</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="<?php echo htmlspecialchars($admin["name"]); ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?php echo htmlspecialchars($admin["email"]); ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label>Role</label>

                <input
                    type="text"
                    class="form-control"
                    value="Administrator"
                    readonly
                >

            </div>


            <h5 class="section-title">
                Change Password
            </h5>

            <div class="form-group">

                <label>Current Password</label>

                <input
                    type="password"
                    name="current_password"
                    class="form-control"
                    placeholder="Enter current password"
                >

            </div>


            <div class="form-group">

                <label>New Password</label>

                <input
                    type="password"
                    name="new_password"
                    class="form-control"
                    placeholder="Enter new password"
                >

            </div>


            <div class="form-group">

                <label>Confirm New Password</label>

                <input
                    type="password"
                    name="confirm_password"
                    class="form-control"
                    placeholder="Confirm new password"
                >

            </div>


            <button type="submit"
                    class="btn btn-primary btn-block">

                💾 Update Profile

            </button>

        </form>


        <div class="text-center back-btn">

            <a href="dashboard.php"
               class="btn btn-secondary">

                ← Back to Dashboard

            </a>

        </div>

    </div>

</div>
```

</div>

</body>

</html>

