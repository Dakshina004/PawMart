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
// GET eSEWA RESPONSE
// =========================================

$encodedData = $_GET["data"] ?? "";

if (empty($encodedData)) {
    die("Invalid eSewa response.");
}


// =========================================
// DECODE eSEWA RESPONSE
// =========================================

$decodedData = base64_decode($encodedData);

if ($decodedData === false) {
    die("Unable to decode eSewa response.");
}

$response = json_decode($decodedData, true);

if (!is_array($response)) {
    die("Invalid eSewa response data.");
}


// =========================================
// GET PAYMENT DETAILS
// =========================================

$transactionCode = $response["transaction_code"] ?? "";
$status = $response["status"] ?? "";
$totalAmount = $response["total_amount"] ?? "";
$transactionUuid = $response["transaction_uuid"] ?? "";
$productCode = $response["product_code"] ?? "";


// =========================================
// BASIC VALIDATION
// =========================================

if (
    empty($transactionUuid) ||
    empty($productCode) ||
    empty($totalAmount)
) {
    die("Incomplete payment information.");
}


// =========================================
// VERIFY PRODUCT CODE
// =========================================

if ($productCode !== ESEWA_PRODUCT_CODE) {
    die("Invalid eSewa product code.");
}


// =========================================
// VERIFY SIGNATURE
// =========================================

$signedFieldNames = $response["signed_field_names"] ?? "";
$receivedSignature = $response["signature"] ?? "";

if (empty($signedFieldNames) || empty($receivedSignature)) {
    die("Payment signature missing.");
}


$messageParts = [];

foreach (explode(",", $signedFieldNames) as $field) {

    if (!isset($response[$field])) {
        die("Invalid payment response.");
    }

    $messageParts[] =
        $field . "=" . $response[$field];
}

$message = implode(",", $messageParts);


$calculatedSignature = base64_encode(
    hash_hmac(
        "sha256",
        $message,
        ESEWA_SECRET_KEY,
        true
    )
);


// =========================================
// COMPARE SIGNATURE
// =========================================

if (!hash_equals($calculatedSignature, $receivedSignature)) {
    die("Payment verification failed.");
}


// =========================================
// FIND ORDER
// =========================================

$sql = "
    SELECT
        id,
        user_id,
        total_amount,
        payment_status
    FROM orders
    WHERE transaction_uuid = ?
    AND user_id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "si",
    $transactionUuid,
    $userId
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows !== 1) {
    die("Order not found.");
}


$order = $result->fetch_assoc();


// =========================================
// VERIFY AMOUNT
// =========================================

if (
    number_format((float)$order["total_amount"], 2, ".", "") !==
    number_format((float)$totalAmount, 2, ".", "")
) {
    die("Payment amount does not match the order.");
}


// =========================================
// CHECK PAYMENT STATUS
// =========================================

if ($status !== "COMPLETE") {
    die("Payment was not completed.");
}


// =========================================
// PREVENT DUPLICATE PROCESSING
// =========================================

if ($order["payment_status"] === "Paid") {

    $_SESSION["last_order_id"] = $order["id"];

    header("Location: order_success.php");
    exit;
}


// =========================================
// START DATABASE TRANSACTION
// =========================================

$conn->begin_transaction();

try {

    // =====================================
    // GET ORDER ITEMS
    // =====================================

    $itemsSql = "
        SELECT
            oi.product_id,
            oi.quantity
        FROM order_items oi
        WHERE oi.order_id = ?
    ";

    $itemsStmt = $conn->prepare($itemsSql);

    $itemsStmt->bind_param(
        "i",
        $order["id"]
    );

    $itemsStmt->execute();

    $itemsResult = $itemsStmt->get_result();


    if ($itemsResult->num_rows === 0) {
        throw new Exception("Order items not found.");
    }


    // =====================================
    // REDUCE PRODUCT STOCK
    // =====================================

    $stockStmt = $conn->prepare("
        UPDATE products
        SET stock = stock - ?
        WHERE id = ?
        AND stock >= ?
    ");


    while ($item = $itemsResult->fetch_assoc()) {

        $productId = (int)$item["product_id"];
        $quantity = (int)$item["quantity"];

        if ($quantity <= 0) {
            throw new Exception("Invalid product quantity.");
        }


        $stockStmt->bind_param(
            "iii",
            $quantity,
            $productId,
            $quantity
        );

        $stockStmt->execute();


        // Make sure stock was actually reduced
        if ($stockStmt->affected_rows !== 1) {
            throw new Exception(
                "Insufficient stock for product ID: " . $productId
            );
        }
    }


    // =====================================
    // UPDATE ORDER STATUS
    // =====================================

    $paymentStatus = "Paid";
    $orderStatus = "Confirmed";

    $update = $conn->prepare("
        UPDATE orders
        SET
            payment_status = ?,
            order_status = ?
        WHERE id = ?
        AND user_id = ?
    ");

    $update->bind_param(
        "ssii",
        $paymentStatus,
        $orderStatus,
        $order["id"],
        $userId
    );

    $update->execute();


    // =====================================
    // CLEAR USER CART
    // =====================================

    $cartDelete = $conn->prepare("
        DELETE FROM cart
        WHERE user_id = ?
    ");

    $cartDelete->bind_param(
        "i",
        $userId
    );

    $cartDelete->execute();


    // =====================================
    // COMMIT EVERYTHING
    // =====================================

    $conn->commit();


} catch (Exception $e) {

    // Undo everything if something fails
    $conn->rollback();

    die(
        "Payment was successful, but order processing failed. " .
        "Please contact the administrator."
    );
}


// =========================================
// SAVE LAST ORDER
// =========================================

$_SESSION["last_order_id"] = $order["id"];


// =========================================
// REDIRECT
// =========================================

header("Location: order_success.php");
exit;

?>