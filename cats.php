
<?php

$pageTitle = "Cat Products - PawMart";

include __DIR__ . "/config/database.php";
include __DIR__ . "/includes/header.php";

$sql = "
    SELECT 
        products.*,
        categories.name AS category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    WHERE categories.name = 'Cats'
    ORDER BY products.id DESC
";

$result = $conn->query($sql);

?>

<main>

    <!-- Cat Header -->
    <section class="shop-header">

        <div class="container">

            <span>PAWMART CATS</span>

            <h1>Everything Your Cat Needs</h1>

            <p>
                Explore our collection of quality products for your feline friends.
            </p>

        </div>

    </section>


    <!-- Cat Products -->
    <section class="products-section">

        <div class="container">

            <div class="shop-top">

                <h2>Cat Products</h2>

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

                                    <a
                                        href="product.php?id=<?php echo $product['id']; ?>"
                                    >

                                        <?php echo htmlspecialchars($product['name']); ?>

                                    </a>

                                </h3>


                                <div class="product-rating">

                                    ⭐
                                    <?php echo htmlspecialchars($product['rating']); ?>

                                </div>


                                <div class="product-bottom">


                                    <!-- FAVOURITE BUTTON -->

                                    <button
                                        type="button"
                                        class="favourite-btn"
                                        data-product-id="<?php echo $product['id']; ?>"
                                        title="Add to favourites"
                                    >
                                        ♡
                                    </button>


                                    <!-- PRICE -->

                                    <strong class="product-price">

                                        Rs.
                                        <?php
                                        echo number_format(
                                            $product['price'],
                                            2
                                        );
                                        ?>

                                    </strong>


                                    <!-- CART -->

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

                        <h3>No cat products found.</h3>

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

