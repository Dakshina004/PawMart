<?php

// =========================================
// START SESSION
// =========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// =========================================
// PAGE TITLE
// =========================================

$pageTitle = "My Favourites - PawMart";


// =========================================
// CHECK LOGIN
// =========================================

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];


// =========================================
// DATABASE
// =========================================

include __DIR__ . "/config/database.php";


// =========================================
// GET FAVOURITES
// =========================================

$sql = "
    SELECT
        products.*,
        categories.name AS category_name
    FROM favourites
    INNER JOIN products
        ON favourites.product_id = products.id
    INNER JOIN categories
        ON products.category_id = categories.id
    WHERE favourites.user_id = ?
    ORDER BY favourites.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();


// =========================================
// HEADER
// =========================================

include __DIR__ . "/includes/header.php";

?>

<main>

    <!-- =====================================
         PAGE HEADER
    ====================================== -->

    <section class="shop-header">

        <div class="container">

            <span>PAWMART FAVOURITES</span>

            <h1>My Favourite Products</h1>

            <p>
                Products you have saved for later.
            </p>

        </div>

    </section>


    <!-- =====================================
         PRODUCTS
    ====================================== -->

    <section class="products-section">

        <div class="container">

            <div class="shop-top">

                <h2>Favourite Products</h2>

                <div class="product-count">

                    <?php echo $result->num_rows; ?>

                    Products

                </div>

            </div>


            <div class="product-grid">


                <?php if ($result->num_rows > 0): ?>


                    <?php while ($product = $result->fetch_assoc()): ?>


                        <div class="product-card">


                            <!-- PRODUCT IMAGE -->

                            <a
                                href="product.php?id=<?php echo $product["id"]; ?>"
                                class="product-image"
                            >

                                <img
                                    src="assets/image/<?php echo htmlspecialchars($product["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($product["name"]); ?>"
                                >

                            </a>


                            <!-- PRODUCT INFO -->

                            <div class="product-info">


                                <span class="product-category">

                                    <?php
                                    echo htmlspecialchars(
                                        $product["category_name"]
                                    );
                                    ?>

                                </span>


                                <h3>

                                    <a
                                        href="product.php?id=<?php echo $product["id"]; ?>"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $product["name"]
                                        );
                                        ?>

                                    </a>

                                </h3>


                                <!-- RATING -->

                                <div class="product-rating">

                                    ⭐

                                    <?php
                                    echo htmlspecialchars(
                                        $product["rating"]
                                    );
                                    ?>

                                </div>


                                <!-- PRICE + CART -->

                                <div class="product-bottom">


                                    <strong class="product-price">

                                        Rs.

                                        <?php
                                        echo number_format(
                                            $product["price"],
                                            2
                                        );
                                        ?>

                                    </strong>


                                    <?php if ($product["stock"] > 0): ?>


                                        <button
                                            type="button"
                                            class="add-cart-btn"
                                            onclick="addToCart(<?php echo $product["id"]; ?>)"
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


                    <!-- EMPTY FAVOURITES -->

                    <div class="no-products">

                        <h3>
                            No favourite products yet.
                        </h3>

                        <p>
                            Browse our shop and click ♡
                            to save products here.
                        </p>

                    </div>


                <?php endif; ?>


            </div>

        </div>

    </section>

</main>


<!-- =========================================
     ADD TO CART JAVASCRIPT
========================================== -->

<script>

function addToCart(productId) {

    fetch(
        "add_cart.php?product_id=" + productId
    )

    .then(function(response) {

        return response.text();

    })

    .then(function(data) {

        if (data.trim() === "added") {

            alert("Product added to cart!");


        } else if (
            data.trim() === "login_required"
        ) {

            window.location.href = "login.php";


        } else if (
            data.trim() === "out_of_stock"
        ) {

            alert("Product is out of stock.");


        } else if (
            data.trim() === "stock_limit"
        ) {

            alert(
                "You cannot add more than the available stock."
            );


        } else {

            alert(
                "Something went wrong."
            );

        }

    })

    .catch(function(error) {

        alert(
            "Unable to add product to cart."
        );

    });

}

</script>


<?php

include __DIR__ . "/includes/footer.php";

?>