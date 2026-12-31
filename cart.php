
<?php

session_start();

$pageTitle = "My Cart - PawMart";

include __DIR__ . "/config/database.php";


// Check if user is logged in

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}

$userId = $_SESSION["user_id"];


// Get cart products

$sql = "
    SELECT
        cart.id AS cart_id,
        cart.quantity,
        products.id AS product_id,
        products.name,
        products.price,
        products.image,
        products.stock
    FROM cart
    INNER JOIN products
        ON cart.product_id = products.id
    WHERE cart.user_id = ?
    ORDER BY cart.id DESC
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $userId
);

$stmt->execute();

$result = $stmt->get_result();


// Calculate total

$total = 0;


// Include header

include __DIR__ . "/includes/header.php";

?>

<main>

    <!-- CART HEADER -->

    <section class="shop-header">

        <div class="container">

            <span>PAWMART CART</span>

            <h1>Your Shopping Cart</h1>

            <p>
                Review your selected products before checkout.
            </p>

        </div>

    </section>


    <!-- CART CONTENT -->

    <section class="cart-section">

        <div class="container">


            <?php if ($result->num_rows > 0): ?>


                <!-- CART TABLE -->

                <div class="cart-table-wrapper">

                    <table class="cart-table">

                        <thead>

                            <tr>

                                <th>Product</th>

                                <th>Price</th>

                                <th>Quantity</th>

                                <th>Subtotal</th>

                                <th>Action</th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php while ($item = $result->fetch_assoc()): ?>


                                <?php

                                $quantity = (int) $item["quantity"];

                                $price = (float) $item["price"];

                                $stock = (int) $item["stock"];

                                $subtotal = $price * $quantity;

                                $total += $subtotal;

                                ?>


                                <tr>


                                    <!-- PRODUCT -->

                                    <td>

                                        <div class="cart-product">


                                            <div class="cart-product-image">

                                                <img
                                                    src="assets/image/<?php echo htmlspecialchars($item["image"]); ?>"
                                                    alt="<?php echo htmlspecialchars($item["name"]); ?>"
                                                >

                                            </div>


                                            <div class="cart-product-info">

                                                <h3>
                                                    <?php
                                                    echo htmlspecialchars(
                                                        $item["name"]
                                                    );
                                                    ?>
                                                </h3>

                                                <span>
                                                    PawMart Product
                                                </span>

                                            </div>


                                        </div>

                                    </td>


                                    <!-- PRICE -->

                                    <td>

                                        <span class="cart-price">

                                            Rs.
                                            <?php
                                            echo number_format(
                                                $price,
                                                2
                                            );
                                            ?>

                                        </span>

                                    </td>


                                    <!-- QUANTITY -->

                                    <td>

                                        <div class="quantity-box">


                                            <!-- MINUS -->

                                            <button
                                                type="button"
                                                class="quantity-btn"
                                                onclick="changeQuantity(
                                                    <?php echo $item['cart_id']; ?>,
                                                    -1
                                                )"
                                            >
                                                −
                                            </button>


                                            <!-- NUMBER INPUT -->

                                            
<input
    type="number"
    class="quantity-input"
    id="quantity-<?php echo $item['cart_id']; ?>"
    value="<?php echo $quantity; ?>"
    min="1"
    max="<?php echo $stock; ?>"
    onchange="updateQuantity(
        <?php echo $item['cart_id']; ?>,
        this.value
    )"
>




                                            <!-- PLUS -->

                                            <button
                                                type="button"
                                                class="quantity-btn"
                                                onclick="changeQuantity(
                                                    <?php echo $item['cart_id']; ?>,
                                                    1
                                                )"
                                            >
                                                +
                                            </button>


                                        </div>

                                    </td>


                                    <!-- SUBTOTAL -->

                                    <td>

                                        <strong class="cart-subtotal">

                                            Rs.
                                            <?php
                                            echo number_format(
                                                $subtotal,
                                                2
                                            );
                                            ?>

                                        </strong>

                                    </td>


                                    <!-- REMOVE -->

                                    <td>

                                        <a
                                            href="remove_cart.php?cart_id=<?php echo $item['cart_id']; ?>"
                                            class="remove-cart-btn"
                                            onclick="return confirm('Remove this product from your cart?');"
                                        >
                                            Remove
                                        </a>

                                    </td>


                                </tr>


                            <?php endwhile; ?>


                        </tbody>

                    </table>

                </div>


                <!-- CART BOTTOM -->

                <div class="cart-bottom">


                    <a
                        href="shop.php"
                        class="continue-shopping"
                    >
                        ← Continue Shopping
                    </a>


                    <div class="cart-summary">


                        <div class="summary-row">

                            <span>
                                Cart Total
                            </span>

                            <strong>

                                Rs.
                                <?php
                                echo number_format(
                                    $total,
                                    2
                                );
                                ?>

                            </strong>

                        </div>


                    
<a
    href="checkout.php"
    class="checkout-btn"
>
    Proceed to Checkout
</a>




                    </div>


                </div>


            <?php else: ?>


                <!-- EMPTY CART -->

                <div class="empty-cart">

                    <div class="empty-cart-icon">
                        🛒
                    </div>

                    <h2>
                        Your Cart is Empty
                    </h2>

                    <p>
                        You haven't added any products to your cart yet.
                    </p>

                    <a
                        href="shop.php"
                        class="continue-shopping"
                    >
                        Start Shopping
                    </a>

                </div>


            <?php endif; ?>


        </div>

    </section>

</main>


<script>

function changeQuantity(cartId, change) {

    const input = document.getElementById(
        "quantity-" + cartId
    );

    let quantity = parseInt(input.value);

    if (isNaN(quantity)) {
        quantity = 1;
    }

    quantity = quantity + change;

    const max = parseInt(input.max);


    // Minimum quantity is 1

    if (quantity < 1) {
        quantity = 1;
    }


    // Maximum quantity is available stock

    if (quantity > max) {
        quantity = max;
    }


    input.value = quantity;

    saveQuantity(cartId, quantity);

}


function updateQuantity(cartId, value) {

    const input = document.getElementById(
        "quantity-" + cartId
    );

    let quantity = parseInt(value);

    const max = parseInt(input.max);


    // If empty, zero or negative

    if (isNaN(quantity) || quantity < 1) {
        quantity = 1;
    }


    // Don't exceed stock

    if (quantity > max) {
        quantity = max;
    }


    input.value = quantity;

    saveQuantity(cartId, quantity);

}


function saveQuantity(cartId, quantity) {

    const formData = new FormData();

    formData.append(
        "cart_id",
        cartId
    );

    formData.append(
        "quantity",
        quantity
    );


    fetch(
        "update_cart.php",
        {
            method: "POST",
            body: formData
        }
    )

    .then(response => response.text())

    .then(data => {

        data = data.trim();


        if (
            data === "error" ||
            data === "login_required" ||
            data === "out_of_stock"
        ) {

            alert("Unable to update quantity.");

            location.reload();

            return;
        }


        // Refresh the page so
        // subtotal and total update

        location.reload();

    })

    .catch(error => {

        console.error(error);

        alert("Something went wrong.");

        location.reload();

    });

}

</script>


<?php

include __DIR__ . "/includes/footer.php";

?>

