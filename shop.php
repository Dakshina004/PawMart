<?php

session_start();

$pageTitle = "Shop - PawMart";

include __DIR__ . "/config/database.php";
include __DIR__ . "/includes/header.php";


// Get search value
$search = isset($_GET['search']) ? trim($_GET['search']) : '';


// Get products

if ($search !== '') {

    $searchTerm = "%" . $search . "%";

    $sql = "
        SELECT
            products.*,
            categories.name AS category_name
        FROM products
        INNER JOIN categories
            ON products.category_id = categories.id
        WHERE products.name LIKE ?
        OR categories.name LIKE ?
        ORDER BY products.id DESC
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ss",
        $searchTerm,
        $searchTerm
    );

    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $sql = "
        SELECT
            products.*,
            categories.name AS category_name
        FROM products
        INNER JOIN categories
            ON products.category_id = categories.id
        ORDER BY products.id DESC
    ";

    $result = $conn->query($sql);
}

?>

<main>

    <!-- Shop Header -->
    <section class="shop-header">

        <div class="container">

            <span>PAWMART SHOP</span>

            <h1>Everything Your Pet Needs</h1>

            <p>
                Explore our collection of quality products for your furry,
                feathered and finned friends.
            </p>

        </div>

    </section>


    <!-- Products -->
    <section class="products-section">

        <div class="container">

            <div class="shop-top">

                <h2>All Products</h2>

                <div class="product-count">
                    <?php echo $result->num_rows; ?> Products
                </div>

            </div>


            <div class="product-grid">

                <?php if ($result->num_rows > 0): ?>

                    <?php while ($product = $result->fetch_assoc()): ?>

                        <div class="product-card">

                            <a
                                href="product.php?id=<?php echo $product['id']; ?>"
                                class="product-image"
                            >

                                <img
    src="assets/image/<?php echo htmlspecialchars($product['image']); ?>"
    alt="<?php echo htmlspecialchars($product['name']); ?>"
>

                            </a>


                            <div class="product-info">

                                <span class="product-category">
                                    <?php echo htmlspecialchars($product['category_name']); ?>
                                </span>


                                <h3>

                                    <a href="product.php?id=<?php echo $product['id']; ?>">

                                        <?php echo htmlspecialchars($product['name']); ?>

                                    </a>

                                </h3>


                                <div class="product-rating">

                                    ⭐ <?php echo htmlspecialchars($product['rating']); ?>

                                </div>


                                <div class="product-bottom">

    <?php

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

?>

<button
    type="button"
    class="favourite-btn <?php echo $isFavourite ? 'favourite-active' : ''; ?>"
    data-product-id="<?php echo $product['id']; ?>"
    title="<?php echo $isFavourite ? 'Remove from favourites' : 'Add to favourites'; ?>"
>
    <?php echo $isFavourite ? '♥' : '♡'; ?>
</button>

    <strong class="product-price">

        Rs.
        <?php echo number_format($product['price'], 2); ?>

    </strong>

    <?php if ($product['stock'] > 0): ?>

        
<button
    type="button"
    class="add-cart-btn"
    data-product-id="<?php echo $product['id']; ?>"
    title="Add to cart"
>
    🛒
</button>



                                    <?php else: ?>

                                        <span class="out-of-stock">
                                            Out of Stock
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="no-products">

                        <h3>No products found.</h3>

                        <p>
                            Please check back later.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>

</main>


<?php

include __DIR__ . "/includes/footer.php";

?>