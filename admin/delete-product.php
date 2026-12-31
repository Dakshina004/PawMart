
<?php

session_start();

include __DIR__ . "/../config/database.php";


// =========================================
// CHECK ADMIN LOGIN
// =========================================

if (!isset($_SESSION["admin_id"])) {

    header("Location: ../login.php");
    exit;

}


// =========================================
// GET PRODUCT ID
// =========================================

$productId = filter_input(
    INPUT_GET,
    "id",
    FILTER_VALIDATE_INT
);


if (!$productId || $productId <= 0) {

    header("Location: products.php");
    exit;

}


// =========================================
// GET PRODUCT IMAGE
// =========================================

$sql = "
    SELECT image
    FROM products
    WHERE id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $productId
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows !== 1) {

    $stmt->close();

    header("Location: products.php");
    exit;

}


$product = $result->fetch_assoc();

$stmt->close();


// =========================================
// DELETE PRODUCT
// =========================================

$sql = "
    DELETE FROM products
    WHERE id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $productId
);


if ($stmt->execute()) {


    // =====================================
    // DELETE IMAGE
    // =====================================

    if (!empty($product["image"])) {

        $imagePath =
            __DIR__ .
            "/../assets/image/" .
            $product["image"];


        if (file_exists($imagePath)) {

            unlink($imagePath);

        }

    }

}


$stmt->close();


// =========================================
// GO BACK TO PRODUCTS
// =========================================

header("Location: products.php");

exit;

?>

