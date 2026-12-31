
<?php

session_start();

$pageTitle = "Order Details - PawMart";

include __DIR__ . "/config/database.php";


// =========================================
// CHECK LOGIN
// =========================================

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}

$userId = $_SESSION["user_id"];


// =========================================
// GET ORDER ID
// =========================================

$orderId = isset($_GET["id"])
    ? (int) $_GET["id"]
    : 0;


if ($orderId <= 0) {

    header("Location: orders.php");
    exit;

}


// =========================================
// GET ORDER
// =========================================

$orderSql = "
    SELECT
        id,
        full_name,
        phone,
        email,
        address,
        city,
        payment_method,
        total_amount,
        order_status,
        payment_status,
        created_at
    FROM orders
    WHERE id = ?
    AND user_id = ?
";

$orderStmt =
    $conn->prepare($orderSql);

$orderStmt->bind_param(
    "ii",
    $orderId,
    $userId
);

$orderStmt->execute();

$orderResult =
    $orderStmt->get_result();


if ($orderResult->num_rows === 0) {

    header("Location: orders.php");
    exit;

}


$order =
    $orderResult->fetch_assoc();


// =========================================
// GET ORDER PRODUCTS
// =========================================

$itemSql = "
    SELECT
        order_items.quantity,
        order_items.price,
        order_items.subtotal,
        products.name,
        products.image
    FROM order_items
    INNER JOIN products
        ON order_items.product_id = products.id
    WHERE order_items.order_id = ?
";

$itemStmt =
    $conn->prepare($itemSql);

$itemStmt->bind_param(
    "i",
    $orderId
);

$itemStmt->execute();

$itemResult =
    $itemStmt->get_result();


// =========================================
// HEADER
// =========================================

include __DIR__ . "/includes/header.php";

?>


<main>


    <!-- =========================================
         PAGE HEADER
    ========================================== -->

    <section class="shop-header">

        <div class="container">

            <span>
                PAWMART ORDER
            </span>

            <h1>
                Order #<?php echo $order["id"]; ?>
            </h1>

            <p>
                Order placed on
                <?php
                echo date(
                    "d M Y, h:i A",
                    strtotime($order["created_at"])
                );
                ?>
            </p>

        </div>

    </section>


    <!-- =========================================
         ORDER DETAILS
    ========================================== -->

    <section class="order-details-section">

        <div class="container">


            <!-- ORDER STATUS -->

            <div class="order-status-box">

                <div>

                    <span>
                        Order Status
                    </span>

                    <strong>
                        <?php
                        echo htmlspecialchars(
                            $order["order_status"]
                        );
                        ?>
                    </strong>

                </div>


                <div>

                    <span>
                        Payment Status
                    </span>

                    <strong>
                        <?php
                        echo htmlspecialchars(
                            $order["payment_status"]
                        );
                        ?>
                    </strong>

                </div>


                <div>

                    <span>
                        Payment Method
                    </span>

                    <strong>
                        <?php
                        echo htmlspecialchars(
                            $order["payment_method"]
                        );
                        ?>
                    </strong>

                </div>

            </div>


            <div class="order-details-layout">


                <!-- =================================
                     PRODUCTS
                ================================== -->

                <div class="order-products-box">

                    <h2>
                        Ordered Products
                    </h2>


                    <?php while ($item = $itemResult->fetch_assoc()): ?>


                        <div class="order-product">


                            <div class="order-product-image">

                                <img
                                    src="assets/image/<?php echo htmlspecialchars($item["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($item["name"]); ?>"
                                >

                            </div>


                            <div class="order-product-info">

                                <h3>

                                    <?php
                                    echo htmlspecialchars(
                                        $item["name"]
                                    );
                                    ?>

                                </h3>

                                <p>

                                    Quantity:
                                    <?php
                                    echo $item["quantity"];
                                    ?>

                                </p>

                                <p>

                                    Price:
                                    Rs.
                                    <?php
                                    echo number_format(
                                        $item["price"],
                                        2
                                    );
                                    ?>

                                </p>

                            </div>


                            <strong>

                                Rs.
                                <?php
                                echo number_format(
                                    $item["subtotal"],
                                    2
                                );
                                ?>

                            </strong>


                        </div>


                    <?php endwhile; ?>


                    <!-- TOTAL -->

                    <div class="order-total">

                        <span>
                            Total
                        </span>

                        <strong>

                            Rs.
                            <?php
                            echo number_format(
                                $order["total_amount"],
                                2
                            );
                            ?>

                        </strong>

                    </div>

                </div>


                <!-- =================================
                     CUSTOMER INFORMATION
                ================================== -->

                <div class="customer-details-box">

                    <h2>
                        Delivery Information
                    </h2>


                    <div class="customer-detail">

                        <span>
                            Name
                        </span>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $order["full_name"]
                            );
                            ?>
                        </strong>

                    </div>


                    <div class="customer-detail">

                        <span>
                            Phone
                        </span>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $order["phone"]
                            );
                            ?>
                        </strong>

                    </div>


                    <div class="customer-detail">

                        <span>
                            Email
                        </span>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $order["email"]
                            );
                            ?>
                        </strong>

                    </div>


                    <div class="customer-detail">

                        <span>
                            Address
                        </span>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $order["address"]
                            );
                            ?>
                        </strong>

                    </div>


                    <div class="customer-detail">

                        <span>
                            City
                        </span>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $order["city"]
                            );
                            ?>
                        </strong>

                    </div>


                </div>


            </div>


            <!-- BACK BUTTON -->

            <div class="order-back">

                <a
                    href="orders.php"
                    class="continue-shopping"
                >
                    ← Back to My Orders
                </a>

            </div>


        </div>

    </section>

</main>


<?php

include __DIR__ . "/includes/footer.php";

?>

