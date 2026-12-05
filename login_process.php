<?php

session_start();

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Find normal user only
    $stmt = $conn->prepare("
        SELECT *
        FROM users
        WHERE email = :email
        AND user_type = 'user'
        LIMIT 1
    ");

    $stmt->execute([
        ":email" => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check login
    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user_logged_in"] = true;
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_email"] = $user["email"];

        header("Location: index.php");
        exit;

    } else {

        echo "<script>
                alert('Invalid email or password!');
                window.location.href='login.php';
              </script>";

        exit;
    }
}
?>