
<?php

session_start();

include __DIR__ . "/config/database.php";


// Check if user is logged in

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


$userId = $_SESSION["user_id"];


// Get cart item ID

$cartId = isset($_GET["cart_id"])
    ? (int) $_GET["cart_id"]
    : 0;


// Check cart ID

if ($cartId <= 0) {

    header("Location: cart.php");
    exit;

}


// Delete only the logged-in user's cart item

$sql = "
    DELETE FROM cart
    WHERE id = ?
    AND user_id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ii",
    $cartId,
    $userId
);

$stmt->execute();


// Go back to cart

header("Location: cart.php");
exit;

?>

