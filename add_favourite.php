
<?php

session_start();

include __DIR__ . "/config/database.php";


// Check if user is logged in

if (!isset($_SESSION["user_id"])) {

    echo "login_required";
    exit;

}


$userId = $_SESSION["user_id"];

$productId = isset($_GET["product_id"])
    ? (int) $_GET["product_id"]
    : 0;


// Check whether product ID is valid

if ($productId <= 0) {

    echo "invalid_product";
    exit;

}


// Check if product is already a favourite

$checkSql = "
    SELECT id
    FROM favourites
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

    // Remove from favourites

    $deleteSql = "
        DELETE FROM favourites
        WHERE user_id = ?
        AND product_id = ?
    ";

    $deleteStmt = $conn->prepare($deleteSql);

    $deleteStmt->bind_param(
        "ii",
        $userId,
        $productId
    );

    $deleteStmt->execute();

    echo "removed";

} else {

    // Add to favourites

    $insertSql = "
        INSERT INTO favourites
        (user_id, product_id)
        VALUES (?, ?)
    ";

    $insertStmt = $conn->prepare($insertSql);

    $insertStmt->bind_param(
        "ii",
        $userId,
        $productId
    );

    $insertStmt->execute();

    echo "added";
}

exit;

?>

