<?php

session_start();

include __DIR__ . "/config/database.php";


// =========================================
// CHECK LOGIN
// =========================================

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];


// =========================================
// GET ORDER ID
// =========================================

$orderId = filter_input(
    INPUT_GET,
    "order_id",
    FILTER_VALIDATE_INT
);


// =========================================
// UPDATE ORDER IF ORDER ID EXISTS
// =========================================

if ($orderId && $orderId > 0) {

    $stmt = $conn->prepare("
        SELECT id
        FROM orders
        WHERE id = ?
        AND user_id = ?
        LIMIT 1
    ");

    $stmt->bind_param(
        "ii",
        $orderId,
        $userId
    );

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $update = $conn->prepare("
            UPDATE orders
            SET payment_status = 'Failed'
            WHERE id = ?
            AND user_id = ?
            AND payment_status = 'Pending'
        ");

        $update->bind_param(
            "ii",
            $orderId,
            $userId
        );

        $update->execute();
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Payment Failed - PawMart
    </title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            margin: 0;
            padding: 0;
        }

        .payment-box {
            width: 90%;
            max-width: 500px;
            margin: 100px auto;
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .payment-box h1 {
            color: #d9534f;
            margin-bottom: 15px;
        }

        .payment-box p {
            color: #555;
            font-size: 16px;
            line-height: 1.6;
        }

        .buttons {
            margin-top: 25px;
        }

        .buttons a {
            display: inline-block;
            padding: 12px 22px;
            margin: 5px;
            text-decoration: none;
            border-radius: 6px;
            color: white;
            background: #f39c12;
        }

        .buttons a:hover {
            opacity: 0.85;
        }

    </style>

</head>

<body>

    <div class="payment-box">

        <h1>Payment Failed</h1>

        <p>
            Your eSewa payment could not be completed.
        </p>

        <p>
            Your order has not been marked as paid.
        </p>

        <div class="buttons">

            <a href="checkout.php">
                Try Again
            </a>

            <a href="index.php">
                Back to Home
            </a>

        </div>

    </div>

</body>

</html>