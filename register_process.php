<?php

session_start();

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];

    // Check password
    if ($password !== $cpassword) {
        echo "<script>
                alert('Passwords do not match!');
                window.location.href='register.php';
              </script>";
        exit;
    }

    // Check email already exists
    $stmt = $conn->prepare("
        SELECT id FROM users
        WHERE email = :email
        LIMIT 1
    ");

    $stmt->execute([
        ":email" => $email
    ]);

    if ($stmt->fetch()) {
        echo "<script>
                alert('Email already registered!');
                window.location.href='register.php';
              </script>";
        exit;
    }

    // Secure password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Register as normal user
    $stmt = $conn->prepare("
        INSERT INTO users
        (name, email, password, user_type, image)
        VALUES
        (:name, :email, :password, 'user', '')
    ");

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":password" => $hashed_password
    ]);

    echo "<script>
            alert('Registration successful! Please login.');
            window.location.href='login.php';
          </script>";

    exit;
}
?>