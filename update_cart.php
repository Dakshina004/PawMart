
<?php

session_start();

include __DIR__ . "/config/database.php";


// Check if user is logged in

if (!isset($_SESSION["user_id"])) {

    echo "login_required";
    exit;

}

$userId = $_SESSION["user_id"];


// Get cart ID and quantity

$cartId = isset($_POST["cart_id"])
    ? (int) $_POST["cart_id"]
    : 0;

$quantity = isset($_POST["quantity"])
    ? (int) $_POST["quantity"]
    : 1;


// Validate cart ID

if ($cartId <= 0) {

    echo "error";
    exit;

}


// Quantity cannot be less than 1

if ($quantity < 1) {

    $quantity = 1;

}


// Get product stock for this cart item

$sql = "
    SELECT
        cart.product_id,
        products.stock
    FROM cart
    INNER JOIN products
        ON cart.product_id = products.id
    WHERE cart.id = ?
    AND cart.user_id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ii",
    $cartId,
    $userId
);

$stmt->execute();

$result = $stmt->get_result();


// Cart item not found

if ($result->num_rows === 0) {

    echo "error";
    exit;

}


$item = $result->fetch_assoc();

$stock = (int) $item["stock"];


// Product is out of stock

if ($stock <= 0) {

    echo "out_of_stock";
    exit;

}


// Do not allow quantity above stock

if ($quantity > $stock) {

    $quantity = $stock;

}


// Update quantity

$updateSql = "
    UPDATE cart
    SET quantity = ?
    WHERE id = ?
    AND user_id = ?
";

$updateStmt = $conn->prepare($updateSql);

$updateStmt->bind_param(
    "iii",
    $quantity,
    $cartId,
    $userId
);

$updateStmt->execute();


echo $quantity;

?>

