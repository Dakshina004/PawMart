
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
// GET ORDER ID
// =========================================

$orderId = filter_input(
    INPUT_GET,
    "order_id",
    FILTER_VALIDATE_INT
);

if (!$orderId || $orderId <= 0) {
    die("Invalid order.");
}


// =========================================
// GET ORDER
// =========================================

$sql = "
    SELECT
        id,
        user_id,
        total_amount,
        payment_method,
        payment_status,
        transaction_uuid
    FROM orders
    WHERE id = ?
    AND user_id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ii",
    $orderId,
    $userId
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows !== 1) {
    die("Order not found.");
}

$order = $result->fetch_assoc();


// =========================================
// VALIDATE ORDER
// =========================================

if ($order["payment_method"] !== "eSewa") {
    die("Invalid payment method.");
}

if ($order["payment_status"] !== "Pending") {
    die("This order has already been processed.");
}


// =========================================
// PAYMENT DETAILS
// =========================================

$totalAmount = number_format(
    (float)$order["total_amount"],
    2,
    ".",
    ""
);

$transactionUuid = $order["transaction_uuid"];

$productCode = ESEWA_PRODUCT_CODE;

$secretKey = ESEWA_SECRET_KEY;


// =========================================
// CREATE SIGNATURE
// =========================================

$message =
    "total_amount=" . $totalAmount .
    ",transaction_uuid=" . $transactionUuid .
    ",product_code=" . $productCode;


$signature = base64_encode(
    hash_hmac(
        "sha256",
        $message,
        $secretKey,
        true
    )
);


// =========================================
// eSEWA PAYMENT URL
// =========================================

$paymentUrl = ESEWA_PAYMENT_URL;

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Redirecting to eSewa - PawMart</title>

</head>

<body>

<form
    id="esewaForm"
    action="<?php echo htmlspecialchars($paymentUrl); ?>"
    method="POST"
>

    <input
        type="hidden"
        name="amount"
        value="<?php echo htmlspecialchars($totalAmount); ?>"
    >

    <input
        type="hidden"
        name="tax_amount"
        value="0"
    >

    <input
        type="hidden"
        name="total_amount"
        value="<?php echo htmlspecialchars($totalAmount); ?>"
    >

    <input
        type="hidden"
        name="transaction_uuid"
        value="<?php echo htmlspecialchars($transactionUuid); ?>"
    >

    <input
        type="hidden"
        name="product_code"
        value="<?php echo htmlspecialchars($productCode); ?>"
    >

    <input
        type="hidden"
        name="product_service_charge"
        value="0"
    >

    <input
        type="hidden"
        name="product_delivery_charge"
        value="0"
    >

    <input
        type="hidden"
        name="success_url"
        value="http://localhost/PawMart/esewa_success.php"
    >

    <input
        type="hidden"
        name="failure_url"
        value="http://localhost/PawMart/esewa_failure.php"
    >

    <input
        type="hidden"
        name="signed_field_names"
        value="total_amount,transaction_uuid,product_code"
    >

    <input
        type="hidden"
        name="signature"
        value="<?php echo htmlspecialchars($signature); ?>"
    >

</form>


<script>

    document.getElementById("esewaForm").submit();

</script>

</body>

</html>