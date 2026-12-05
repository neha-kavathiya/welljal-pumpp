<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | Welljal Pumps</title>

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

/* REGISTER */
.register {
    padding: 60px 20px;
}

.register-box {
    width: 350px;
    max-width: 90%;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 10px;

    /* BORDER ADDED */
    border: 2px solid #8ec5f2;

    /* SHADOW */
    box-shadow: 0 4px 15px #ddd;
}

.register-box h2 {
    text-align: center;
    color: #063b6d;
    margin-bottom: 25px;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;

    /* INPUT BORDER */
    border: 1px solid #9bb9d4;

    border-radius: 5px;
    box-sizing: border-box;
}

input:focus {
    outline: none;
    border: 2px solid #0876c9;
}

button {
    width: 100%;
    padding: 12px;
    background: #0876c9;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #063b6d;
}

.login {
    text-align: center;
    margin-top: 18px;
}

.login a {
    color: #0876c9;
    text-decoration: none;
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
            <a href="contact.php">Contact</a>
        </li>

        <li>
            <a href="login.php">Login</a>
        </li>

        <li>
            <a href="register.php" class="active">Register</a>
        </li>

        <li>
            <a href="cart.php">🛒 Cart</a>
        </li>

    </ul>

</header>


<!-- REGISTER -->

<section class="register">

    <div class="register-box">

        <h2>Create Account</h2>

        <form action="register_process.php" method="POST">

            <input
                type="text"
                name="name"
                placeholder="Enter Name"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Enter Email"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Enter Password"
                required
            >

            <input
                type="password"
                name="cpassword"
                placeholder="Confirm Password"
                required
            >

            <button type="submit">
                Register
            </button>

        </form>

        <div class="login">

            Already have an account?

            <a href="login.php">
                Login
            </a>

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