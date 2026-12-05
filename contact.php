<?php
session_start();
require_once "config.php";

$success = "";
$error = "";

/* =========================
   CONTACT FORM SUBMIT
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["send_message"])) {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $number = trim($_POST["number"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    /* Get logged-in user ID */
    $user_id = (int)($_SESSION["user_id"] ?? 0);

    if ($user_id <= 0 && !empty($_SESSION["user_email"])) {

        $userStmt = $conn->prepare("
            SELECT id
            FROM users
            WHERE email = ?
            AND user_type = 'user'
            LIMIT 1
        ");

        $userStmt->execute([$_SESSION["user_email"]]);
        $loggedUser = $userStmt->fetch(PDO::FETCH_ASSOC);

        if ($loggedUser) {
            $user_id = (int)$loggedUser["id"];
            $_SESSION["user_id"] = $user_id;
        }
    }

    /* Validation */
    if ($name === "" || $email === "" || $number === "" || $message === "") {

        $error = "Please fill all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        /* Add subject to message because message table
           does not have a separate subject column */
        if ($subject !== "") {
            $final_message = "Subject: " . $subject . "\n" . $message;
        } else {
            $final_message = $message;
        }

        try {

            $stmt = $conn->prepare("
                INSERT INTO message
                (
                    user_id,
                    name,
                    email,
                    number,
                    message
                )
                VALUES
                (
                    :user_id,
                    :name,
                    :email,
                    :number,
                    :message
                )
            ");

            $stmt->execute([
                ":user_id" => $user_id,
                ":name" => $name,
                ":email" => $email,
                ":number" => $number,
                ":message" => $final_message
            ]);

            $success = "Thank you! Your message has been sent successfully.";

            /* Clear form values */
            $_POST = [];

        } catch (PDOException $e) {

            $error = "Message could not be sent. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact | Welljal Pumps</title>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f7f9fb;
}

/* TOP BAR */
.top-bar {
    background: #071d35;
    color: white;
    padding: 9px 6%;
    display: flex;
    justify-content: space-between;
    font-size: 14px;
}

.top-bar a {
    color: white;
    text-decoration: none;
}

/* NAVBAR */
.navbar {
    background: white;
    padding: 15px 6%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 3px 15px #ddd;
}

.logo {
    font-size: 26px;
    font-weight: bold;
    color: #0876c9;
}

.tagline {
    font-size: 11px;
    color: #666;
    letter-spacing: 2px;
}

.nav-links {
    display: flex;
    list-style: none;
    gap: 18px;
    margin: 0;
}

.nav-links a {
    text-decoration: none;
    color: #172b4d;
    font-weight: bold;
}

.nav-links a:hover,
.nav-links .active {
    color: #0876c9;
}

/* HERO */
.hero {
    background:
        linear-gradient(rgba(3,25,48,.75),rgba(3,25,48,.75)),
        url("images/hero.jpg") center/cover;

    padding: 75px 20px;
    text-align: center;
    color: white;
}

.hero h1 {
    font-size: 45px;
    margin-bottom: 10px;
}

/* CONTACT */
.contact {
    padding: 60px 6%;
}

.contact-box {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    max-width: 1100px;
    margin: auto;
}

.contact h2 {
    color: #063b6d;
}

.contact-info {
    background: white;
    padding: 30px;
    border-radius: 10px;
    border: 1px solid #d9e2ec;
    box-shadow: 0 4px 15px #ddd;
    transition: 0.3s ease;
}

.contact-info:hover {
    border-color: #0876c9;
    box-shadow: 0 8px 25px rgba(8,118,201,0.15);
}


.contact-form {
    background: white;
    padding: 30px;
    border-radius: 10px;
    border: 1px solid #d9e2ec;
    box-shadow: 0 4px 15px #ddd;
    transition: 0.3s ease;
}

.contact-form:hover {
    border-color: #0876c9;
    box-shadow: 0 8px 25px rgba(8,118,201,0.15);
}


input,
textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #cfd8e3;
    border-radius: 5px;
    box-sizing: border-box;
    outline: none;
    transition: 0.2s ease;
}

input:focus,
textarea:focus {
    border-color: #0876c9;
    box-shadow: 0 0 0 3px rgba(8,118,201,0.10);
}

textarea {
    height: 120px;
    resize: vertical;
}

button {
    background: #0876c9;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #063b6d;
}

/* SUCCESS / ERROR */
.success-message {
    background: #d4edda;
    color: #155724;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: bold;
}

.error-message {
    background: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: bold;
}

/* FOOTER */
footer {
    background: #041321;
    color: white;
    text-align: center;
    padding: 25px;
}

/* MOBILE */
@media(max-width: 800px) {

    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
    }

    .contact-box {
        grid-template-columns: 1fr;
    }

}

</style>

</head>

<body>

<!-- TOP BAR -->

<div class="top-bar">

    <div>

        Email:
        <a href="mailto:info@welljalpumps.com">
            info@welljalpumps.com
        </a>

        |

        Phone:
        <a href="tel:+9107940084084">
            +91 079 40084084
        </a>

    </div>

    <div>
        ISO 9001:2015 Certified
    </div>

</div>


<!-- NAVBAR -->

<header class="navbar">

    <div>

        <div class="logo">
            WELLJAL PUMPS
        </div>

        <div class="tagline">
            MANUFACTURER & EXPORTER
        </div>

    </div>


    <ul class="nav-links">

        <li>
            <a href="index.php">Home</a>
        </li>

        <li>
            <a href="about.php">About Us</a>
        </li>

        <li>
            <a href="products.php">Products</a>
        </li>

        <li>
            <a href="gallery.php">Gallery</a>
        </li>

        <li>
            <a href="contact.php" class="active">Contact</a>
        </li>


        <?php if (
            isset($_SESSION["user_logged_in"]) &&
            $_SESSION["user_logged_in"] === true
        ): ?>

            <li>
                <span style="color:#0876c9; font-weight:bold;">
                    👤 <?= htmlspecialchars($_SESSION["user_name"] ?? "User") ?>
                </span>
            </li>

            <li>
                <a href="logout.php" style="color:#d62828;">
                    Logout
                </a>
            </li>

        <?php else: ?>

            <li>
                <a href="login.php">Login</a>
            </li>

            <li>
                <a href="register.php">Register</a>
            </li>

        <?php endif; ?>


        <li>
            <a href="cart.php">🛒 Cart</a>
        </li>

    </ul>

</header>


<!-- HERO -->

<section class="hero">

    <h1>Contact Us</h1>

    <p>
        We are here to help you. Get in touch with us.
    </p>

</section>


<!-- CONTACT -->

<section class="contact">

    <div class="contact-box">

        <!-- CONTACT INFO -->

        <div class="contact-info">

            <h2>Get In Touch</h2>

            <p>
                <b>Address:</b><br>
                Phase-IV, G.I.D.C. Estate, Vatva,
                Ahmedabad, Gujarat, India
            </p>

            <p>
                <b>Email:</b><br>
                info@welljalpumps.com
            </p>

            <p>
                <b>Phone:</b><br>
                +91 079 40084084
            </p>

            <p>
                <b>Working Hours:</b><br>
                10:00 AM - 6:00 PM
            </p>

        </div>


        <!-- CONTACT FORM -->

        <div class="contact-form">

            <h2>Send Us a Message</h2>

            <?php if ($success !== ""): ?>

                <div class="success-message">
                    <?= htmlspecialchars($success) ?>
                </div>

            <?php endif; ?>


            <?php if ($error !== ""): ?>

                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>


            <form method="POST" action="contact.php">

                <input
                    type="text"
                    name="name"
                    placeholder="Your Name"
                    value="<?= htmlspecialchars($_POST["name"] ?? ($_SESSION["user_name"] ?? "")) ?>"
                    required
                >

                <input
                    type="email"
                    name="email"
                    placeholder="Your Email"
                    value="<?= htmlspecialchars($_POST["email"] ?? ($_SESSION["user_email"] ?? "")) ?>"
                    required
                >

                <input
                    type="text"
                    name="number"
                    placeholder="Your Phone Number"
                    value="<?= htmlspecialchars($_POST["number"] ?? "") ?>"
                    maxlength="12"
                    required
                >

                <input
                    type="text"
                    name="subject"
                    placeholder="Subject"
                    value="<?= htmlspecialchars($_POST["subject"] ?? "") ?>"
                >

                <textarea
                    name="message"
                    placeholder="Your Message"
                    required
                ><?= htmlspecialchars($_POST["message"] ?? "") ?></textarea>

                <button type="submit" name="send_message">
                    Send Message
                </button>

            </form>

        </div>

    </div>

</section>


<!-- FOOTER -->

<footer>

    © 2026 Welljal Pumps |
    Manufacturer & Exporter

</footer>

</body>

</html>