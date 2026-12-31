
<?php

session_start();

include __DIR__ . "/config/database.php";

header("Content-Type: application/json");


if (!isset($_SESSION["user_id"])) {

    echo json_encode([]);

    exit;
}


$userId = $_SESSION["user_id"];


$sql = "
    SELECT
        products.id,
        products.name,
        products.price,
        products.image
    FROM favourites
    INNER JOIN products
        ON favourites.product_id = products.id
    WHERE favourites.user_id = ?
    ORDER BY favourites.id DESC
";


$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $userId);

$stmt->execute();

$result = $stmt->get_result();


$favourites = [];


while ($row = $result->fetch_assoc()) {

    $favourites[] = $row;

}


echo json_encode($favourites);

exit;

?>
