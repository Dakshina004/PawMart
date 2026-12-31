<?php

session_start();

include __DIR__ . "/config/database.php";
include __DIR__ . "/config/esewa.php";


// =========================================
// CHECK LOGIN
// =========================================

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}

$userId = $_SESSION["user_id"];


// =========================================
// ONLY ACCEPT POST REQUEST
// =========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: checkout.php");
    exit;

}


// =========================================
// GET FORM DATA
// =========================================

$fullName = trim($_POST["full_name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$email = trim($_POST["email"] ?? "");
$address = trim($_POST["address"] ?? "");
$city = trim($_POST["city"] ?? "");
$paymentMethod = trim($_POST["payment_method"] ?? "");


// =========================================
// SERVER-SIDE VALIDATION
// =========================================

// NAME

if (
    $fullName === "" ||
    !preg_match("/^[A-Za-z ]{2,50}$/", $fullName)
) {

    die("Invalid name.");

}


// PHONE

if (
    !preg_match("/^(97|98)[0-9]{8}$/", $phone)
) {

    die("Invalid phone number.");

}


// EMAIL

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {

    die("Invalid email address.");

}


// ADDRESS

if (
    strlen($address) < 5 ||
    strlen($address) > 200
) {

    die("Invalid delivery address.");

}


// CITY

if (
    !preg_match("/^[A-Za-z ]{2,50}$/", $city)
) {

    die("Invalid city.");

}


// PAYMENT METHOD

$allowedPayments = [
    "Cash on Delivery",
    "eSewa",
    "Khalti"
];

if (
    !in_array($paymentMethod, $allowedPayments, true)
) {

    die("Invalid payment method.");

}


// =========================================
// GET CART
// =========================================

$cartSql = "
    SELECT
        cart.id AS cart_id,
        cart.product_id,
        cart.quantity,
        products.name,
        products.price,
        products.stock
    FROM cart
    INNER JOIN products
        ON cart.product_id = products.id
    WHERE cart.user_id = ?
";

$cartStmt = $conn->prepare($cartSql);

if (!$cartStmt) {

    die("Unable to prepare cart query.");

}

$cartStmt->bind_param(
    "i",
    $userId
);

$cartStmt->execute();

$cartResult = $cartStmt->get_result();


// =========================================
// CHECK EMPTY CART
// =========================================

if ($cartResult->num_rows === 0) {

    die("Your cart is empty.");

}


// =========================================
// PREPARE CART ITEMS
// =========================================

$cartItems = [];

$totalAmount = 0;


while ($item = $cartResult->fetch_assoc()) {

    $quantity = (int) $item["quantity"];

    $stock = (int) $item["stock"];

    $price = (float) $item["price"];


    // Invalid quantity

    if ($quantity < 1) {

        die("Invalid product quantity.");

    }


    // Not enough stock

    if ($quantity > $stock) {

        die(
            "Not enough stock available for " .
            htmlspecialchars($item["name"])
        );

    }


    $subtotal =
        $price * $quantity;


    $totalAmount += $subtotal;


    $item["subtotal"] =
        $subtotal;


    $cartItems[] =
        $item;

}


// =========================================
// CREATE TRANSACTION UUID
// =========================================

$transactionUuid =
    date("YmdHis") .
    "-" .
    $userId .
    "-" .
    bin2hex(random_bytes(4));


// =========================================
// START DATABASE TRANSACTION
// =========================================

$conn->begin_transaction();


try {


    // =====================================
    // CREATE ORDER
    // =====================================

    $orderSql = "
        INSERT INTO orders
        (
            user_id,
            full_name,
            phone,
            email,
            address,
            city,
            payment_method,
            transaction_uuid,
            total_amount,
            order_status,
            payment_status
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            'Pending',
            'Pending'
        )
    ";


    $orderStmt =
        $conn->prepare($orderSql);


    if (!$orderStmt) {

        throw new Exception(
            "Unable to prepare order query."
        );

    }


    $orderStmt->bind_param(
        "isssssssd",
        $userId,
        $fullName,
        $phone,
        $email,
        $address,
        $city,
        $paymentMethod,
        $transactionUuid,
        $totalAmount
    );


    $orderStmt->execute();


    // =====================================
    // GET NEW ORDER ID
    // =====================================

    $orderId =
        $conn->insert_id;


    // =====================================
    // INSERT ORDER ITEMS
    // =====================================

    $itemSql = "
        INSERT INTO order_items
        (
            order_id,
            product_id,
            quantity,
            price,
            subtotal
        )
        VALUES (?, ?, ?, ?, ?)
    ";


    $itemStmt =
        $conn->prepare($itemSql);


    if (!$itemStmt) {

        throw new Exception(
            "Unable to prepare order items query."
        );

    }


    foreach ($cartItems as $item) {

        $productId =
            (int) $item["product_id"];

        $quantity =
            (int) $item["quantity"];

        $price =
            (float) $item["price"];

        $subtotal =
            (float) $item["subtotal"];


        $itemStmt->bind_param(
            "iiidd",
            $orderId,
            $productId,
            $quantity,
            $price,
            $subtotal
        );


        $itemStmt->execute();

    }


    // =====================================
    // COD
    // =====================================

    if ($paymentMethod === "Cash on Delivery") {


        // Reduce stock

        $stockSql = "
            UPDATE products
            SET stock = stock - ?
            WHERE id = ?
            AND stock >= ?
        ";


        $stockStmt =
            $conn->prepare($stockSql);


        foreach ($cartItems as $item) {

            $quantity =
                (int) $item["quantity"];

            $productId =
                (int) $item["product_id"];


            $stockStmt->bind_param(
                "iii",
                $quantity,
                $productId,
                $quantity
            );


            $stockStmt->execute();


            if ($stockStmt->affected_rows !== 1) {

                throw new Exception(
                    "Stock changed. Please try again."
                );

            }

        }


        // Clear cart

        $deleteCartSql = "
            DELETE FROM cart
            WHERE user_id = ?
        ";


        $deleteCartStmt =
            $conn->prepare($deleteCartSql);


        $deleteCartStmt->bind_param(
            "i",
            $userId
        );


        $deleteCartStmt->execute();


        // COD payment status

        $updateOrderSql = "
            UPDATE orders
            SET
                order_status = 'Confirmed',
                payment_status = 'Pending'
            WHERE id = ?
        ";


        $updateOrderStmt =
            $conn->prepare($updateOrderSql);


        $updateOrderStmt->bind_param(
            "i",
            $orderId
        );


        $updateOrderStmt->execute();


        $conn->commit();


        $_SESSION["last_order_id"] =
            $orderId;


        header(
            "Location: order_success.php"
        );

        exit;

    }


    // =====================================
    // ONLINE PAYMENT
    // =====================================

    if (
        $paymentMethod === "eSewa" ||
        $paymentMethod === "Khalti"
    ) {


        /*
         * IMPORTANT:
         *
         * Do NOT reduce stock yet.
         * Do NOT clear cart yet.
         *
         * Payment must succeed first.
         */


        $conn->commit();


        $_SESSION["last_order_id"] =
            $orderId;


        // eSewa

        if ($paymentMethod === "eSewa") {

            header(
                "Location: esewa_payment.php?order_id="
                . $orderId
            );

            exit;

        }


        // Khalti - will be added later

        if ($paymentMethod === "Khalti") {

            die(
                "Khalti payment integration is not ready yet."
            );

        }

    }


} catch (Exception $e) {


    $conn->rollback();


    die(
        "Unable to place your order. Please try again."
    );

}

?>