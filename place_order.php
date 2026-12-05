<?php

session_start();

require_once "config.php";


/* =========================
   CHECK CART
========================= */

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {

    header("Location: cart.php");
    exit;
}


/* =========================
   CHECK POST
========================= */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: checkout.php");
    exit;
}


/* =========================
   CUSTOMER DETAILS
========================= */

$name = trim($_POST['name'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$pincode = trim($_POST['pincode'] ?? '');


/* =========================
   VALIDATION
========================= */

if (
    $name === '' ||
    $mobile === '' ||
    $email === '' ||
    $address === '' ||
    $city === '' ||
    $pincode === ''
) {

    echo "<script>
            alert('Please fill all customer details.');
            window.location.href='checkout.php';
          </script>";

    exit;
}


if (!preg_match('/^[0-9]{10}$/', $mobile)) {

    echo "<script>
            alert('Please enter valid 10 digit mobile number.');
            window.location.href='checkout.php';
          </script>";

    exit;
}


if (!preg_match('/^[0-9]{6}$/', $pincode)) {

    echo "<script>
            alert('Please enter valid 6 digit pincode.');
            window.location.href='checkout.php';
          </script>";

    exit;
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    echo "<script>
            alert('Please enter valid email address.');
            window.location.href='checkout.php';
          </script>";

    exit;
}


/* =========================
   FULL ADDRESS
========================= */

$full_address =
    $address .
    ", " .
    $city .
    " - " .
    $pincode;


/* =========================
   CALCULATE TOTAL
========================= */

$grand_total = 0;

$total_products = [];


foreach ($_SESSION['cart'] as $product) {

    $price = (float) $product['price'];

    $quantity = (int) $product['quantity'];

    $subtotal = $price * $quantity;

    $grand_total += $subtotal;


    $total_products[] =
        $product['name'] .
        " (x" .
        $quantity .
        ")";
}


/* Convert products into text */

$total_products_text =
    implode(", ", $total_products);


if ($grand_total <= 0) {

    echo "<script>
            alert('Invalid cart total.');
            window.location.href='cart.php';
          </script>";

    exit;
}


/* =========================
   USER ID
========================= */

$user_id = $_SESSION['user_id'] ?? 0;


/* =========================
   PLACE ORDER
========================= */

try {

    $stmt = $conn->prepare("
        INSERT INTO orders
        (
            user_id,
            name,
            number,
            email,
            method,
            address,
            total_products,
            total_price,
            placed_on,
            payment_status,
            order_status
        )
        VALUES
        (
            :user_id,
            :name,
            :number,
            :email,
            :method,
            :address,
            :total_products,
            :total_price,
            :placed_on,
            :payment_status,
            :order_status
        )
    ");


    $stmt->execute([

        ':user_id' => $user_id,

        ':name' => $name,

        ':number' => $mobile,

        ':email' => $email,

        ':method' => 'Cash on Delivery',

        ':address' => $full_address,

        ':total_products' => $total_products_text,

        ':total_price' => $grand_total,

        ':placed_on' => date('d-m-Y'),

        ':payment_status' => 'Pending',

        ':order_status' => 'Pending'

    ]);


    /* =========================
       GET ORDER ID
    ========================= */

    $new_order_id = $conn->lastInsertId();


    /* =========================
       CLEAR CART
    ========================= */

    $_SESSION['cart'] = [];


    /* Save last order ID */

    $_SESSION['last_order_id'] = $new_order_id;


    /* =========================
       SUCCESS PAGE
    ========================= */

    echo "<script>

            alert('Order placed successfully! Your Order ID is #$new_order_id');

            window.location.href='order-success.php?order_id=$new_order_id';

          </script>";

    exit;


} catch (PDOException $e) {

    echo "<h2 style='text-align:center;margin-top:100px;'>
            Order could not be placed.
          </h2>";

    echo "<p style='text-align:center;color:red;'>
            " . htmlspecialchars($e->getMessage()) . "
          </p>";

    echo "<p style='text-align:center;'>
            <a href='checkout.php'>
                Back to Checkout
            </a>
          </p>";

    exit;
}

?>