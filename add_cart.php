
<?php

session_start();

include __DIR__ . "/config/database.php";


// Check if user is logged in

if (!isset($_SESSION["user_id"])) {

    echo "login_required";
    exit;

}


$userId = $_SESSION["user_id"];


// Get product ID

$productId = isset($_GET["product_id"])
    ? (int) $_GET["product_id"]
    : 0;


// Validate product ID

if ($productId <= 0) {

    echo "error";
    exit;

}


// Check whether the product exists

$productSql = "
    SELECT id, stock
    FROM products
    WHERE id = ?
";

$productStmt = $conn->prepare($productSql);

$productStmt->bind_param(
    "i",
    $productId
);

$productStmt->execute();

$productResult = $productStmt->get_result();


if ($productResult->num_rows === 0) {

    echo "error";
    exit;

}


$product = $productResult->fetch_assoc();


// Check stock

if ($product["stock"] <= 0) {

    echo "out_of_stock";
    exit;

}


// Check if product is already in cart

$checkSql = "
    SELECT id, quantity
    FROM cart
    WHERE user_id = ?
    AND product_id = ?
";

$checkStmt = $conn->prepare($checkSql);

$checkStmt->bind_param(
    "ii",
    $userId,
    $productId
);

$checkStmt->execute();

$checkResult = $checkStmt->get_result();


if ($checkResult->num_rows > 0) {

    // Product already exists
    // Increase quantity

    $cartItem = $checkResult->fetch_assoc();

    $newQuantity = $cartItem["quantity"] + 1;


    // Don't exceed available stock

    if ($newQuantity > $product["stock"]) {

        echo "stock_limit";
        exit;

    }


    $updateSql = "
        UPDATE cart
        SET quantity = ?
        WHERE id = ?
    ";

    $updateStmt = $conn->prepare($updateSql);

    $updateStmt->bind_param(
        "ii",
        $newQuantity,
        $cartItem["id"]
    );

    $updateStmt->execute();

} else {

    // Product is not in cart
    // Add new item

    $insertSql = "
        INSERT INTO cart
        (user_id, product_id, quantity)
        VALUES (?, ?, 1)
    ";

    $insertStmt = $conn->prepare($insertSql);

    $insertStmt->bind_param(
        "ii",
        $userId,
        $productId
    );

    $insertStmt->execute();

}


// Successfully added

echo "added";

?>

