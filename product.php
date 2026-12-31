<?php

session_start();

$pageTitle = "Product - PawMart";

include __DIR__ . "/config/database.php";


// Get product ID
$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;


// Get product
$sql = "
    SELECT
        products.*,
        categories.name AS category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    WHERE products.id = ?
";


$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $productId);

$stmt->execute();

$result = $stmt->get_result();


// Product doesn't exist
if ($result->num_rows === 0) {

    header("Location: shop.php");
    exit;

}


$product = $result->fetch_assoc();


// Check if product is already a favourite
$isFavourite = false;

if (isset($_SESSION["user_id"])) {

    $favSql = "
        SELECT id
        FROM favourites
        WHERE user_id = ?
        AND product_id = ?
    ";

    $favStmt = $conn->prepare($favSql);

    $favStmt->bind_param(
        "ii",
        $_SESSION["user_id"],
        $product["id"]
    );

    $favStmt->execute();

    $favResult = $favStmt->get_result();

    $isFavourite = $favResult->num_rows > 0;
}


$pageTitle = $product['name'] . " - PawMart";

include __DIR__ . "/includes/header.php";

?>

<main>

    <section class="product-details">

        <div class="container product-details-grid">


            <!-- Product Image -->

            <div class="product-details-image">

                <img
    src="assets/image/<?php echo htmlspecialchars($product['image']); ?>"
    alt="<?php echo htmlspecialchars($product['name']); ?>"
>

            </div>


            <!-- Product Information -->

            <div class="product-details-info">

                <span class="product-category">

                    <?php
                    echo htmlspecialchars($product['category_name']);
                    ?>

                </span>


                <h1>

                    <?php
                    echo htmlspecialchars($product['name']);
                    ?>

                </h1>


                <div class="details-rating">

                    ⭐ <?php echo htmlspecialchars($product['rating']); ?>

                </div>


                <div class="details-price">

                    Rs.
                    <?php echo number_format($product['price'], 2); ?>

                </div>


                <!-- Favourite -->

                <button
                    type="button"
                    class="favourite-btn <?php echo $isFavourite ? 'favourite-active' : ''; ?>"
                    data-product-id="<?php echo $product['id']; ?>"
                    title="<?php echo $isFavourite ? 'Remove from favourites' : 'Add to favourites'; ?>"
                >
                    <?php echo $isFavourite ? '♥' : '♡'; ?>
                </button>


                <p class="details-description">

                    <?php
                    echo nl2br(
                        htmlspecialchars($product['description'])
                    );
                    ?>

                </p>


                <div class="stock">

                    <?php if ($product['stock'] > 0): ?>

                        <span class="in-stock">
                            ✓ <?php echo $product['stock']; ?> available
                        </span>

                    <?php else: ?>

                        <span class="out-of-stock">
                            Out of stock
                        </span>

                    <?php endif; ?>

                </div>


                <?php if ($product['stock'] > 0): ?>

                    <div class="quantity">

                        <label for="quantity">
                            Quantity
                        </label>

                        <input
                            type="number"
                            id="quantity"
                            value="1"
                            min="1"
                            max="<?php echo $product['stock']; ?>"
                        >

                    </div>


                    <button
                        class="details-cart-btn"
                        onclick="addToCart(
                            <?php echo $product['id']; ?>,
                            document.getElementById('quantity').value
                        )"
                    >
                         Add to Cart
                    </button>

                <?php endif; ?>

            </div>

        </div>

    </section>

</main>


<?php

include __DIR__ . "/includes/footer.php";

?>