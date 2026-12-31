
<?php

session_start();

$pageTitle = "Order Successful - PawMart";

include __DIR__ . "/config/database.php";


// =========================================
// CHECK LOGIN
// =========================================

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


// =========================================
// CHECK ORDER ID
// =========================================

if (!isset($_SESSION["last_order_id"])) {

    header("Location: shop.php");
    exit;

}

$orderId =
    (int) $_SESSION["last_order_id"];

$userId =
    (int) $_SESSION["user_id"];


// =========================================
// GET ORDER
// =========================================

$sql = "
    SELECT
        id,
        full_name,
        total_amount,
        payment_method,
        order_status,
        payment_status,
        created_at
    FROM orders
    WHERE id = ?
    AND user_id = ?
";

$stmt =
    $conn->prepare($sql);

$stmt->bind_param(
    "ii",
    $orderId,
    $userId
);

$stmt->execute();

$result =
    $stmt->get_result();


if ($result->num_rows === 0) {

    header("Location: shop.php");
    exit;

}


$order =
    $result->fetch_assoc();


// =========================================
// REMOVE ORDER ID FROM SESSION
// =========================================

unset(
    $_SESSION["last_order_id"]
);


// =========================================
// HEADER
// =========================================

include __DIR__ . "/includes/header.php";

?>


<main>

    <section class="order-success-section">

        <div class="container">

            <div class="order-success-box">


                <!-- SUCCESS ICON -->

                <div class="success-icon">
                    ✓
                </div>


                <!-- MESSAGE -->

                <span class="success-label">
                    PAWMART
                </span>


                <h1>
                    Order Placed Successfully!
                </h1>


                <p>
                    Thank you,
                    <strong>
                        <?php
                        echo htmlspecialchars(
                            $order["full_name"]
                        );
                        ?>
                    !
                </p>


                <p>
                    Your order has been received
                    and is being processed.
                </p>


                <!-- ORDER DETAILS -->

                <div class="order-details">


                    <div class="order-detail-row">

                        <span>
                            Order ID
                        </span>

                        <strong>
                            #<?php
                            echo $order["id"];
                            ?>
                        </strong>

                    </div>


                    <div class="order-detail-row">

                        <span>
                            Total Amount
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


                    <div class="order-detail-row">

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


                    <div class="order-detail-row">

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


                    <div class="order-detail-row">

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


                </div>


                <!-- BUTTONS -->

                <div class="success-buttons">


                    <a
                        href="shop.php"
                        class="continue-shopping"
                    >
                        Continue Shopping
                    </a>


                    <a
                        href="index.php"
                        class="checkout-btn"
                    >
                        Back to Home
                    </a>


                </div>


            </div>

        </div>

    </section>

</main>


<?php

include __DIR__ . "/includes/footer.php";

?>

