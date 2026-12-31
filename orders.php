
<?php

session_start();

$pageTitle = "My Orders - PawMart";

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
// GET CUSTOMER ORDERS
// =========================================

$sql = "
    SELECT
        id,
        total_amount,
        payment_method,
        payment_status,
        order_status,
        created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY id DESC
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $userId
);

$stmt->execute();

$result = $stmt->get_result();


// =========================================
// HEADER
// =========================================

include __DIR__ . "/includes/header.php";

?>


<main>


    <!-- =========================================
         ORDERS HEADER
    ========================================== -->

    <section class="shop-header">

        <div class="container">

            <span>
                PAWMART ORDERS
            </span>

            <h1>
                My Orders
            </h1>

            <p>
                View and track all your PawMart orders.
            </p>

        </div>

    </section>


    <!-- =========================================
         ORDERS SECTION
    ========================================== -->

    <section class="orders-section">

        <div class="container">


            <?php if ($result->num_rows > 0): ?>


                <div class="orders-table-wrapper">

                    <table class="orders-table">

                        <thead>

                            <tr>

                                <th>
                                    Order
                                </th>

                                <th>
                                    Date
                                </th>

                                <th>
                                    Total
                                </th>

                                <th>
                                    Payment
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php while ($order = $result->fetch_assoc()): ?>


                                <tr>


                                    <!-- ORDER ID -->

                                    <td>

                                        <strong>
                                            #<?php
                                            echo $order["id"];
                                            ?>
                                        </strong>

                                    </td>


                                    <!-- DATE -->

                                    <td>

                                        <?php

                                        echo date(
                                            "d M Y",
                                            strtotime(
                                                $order["created_at"]
                                            )
                                        );

                                        ?>

                                    </td>


                                    <!-- TOTAL -->

                                    <td>

                                        <strong>

                                            Rs.
                                            <?php

                                            echo number_format(
                                                $order["total_amount"],
                                                2
                                            );

                                            ?>

                                        </strong>

                                    </td>


                                    <!-- PAYMENT -->

                                    <td>

                                        <?php

                                        echo htmlspecialchars(
                                            $order["payment_method"]
                                        );

                                        ?>

                                        <br>

                                        <small>

                                            <?php

                                            echo htmlspecialchars(
                                                $order["payment_status"]
                                            );

                                            ?>

                                        </small>

                                    </td>


                                    <!-- STATUS -->

                                    <td>

                                        <span class="order-status">

                                            <?php

                                            echo htmlspecialchars(
                                                $order["order_status"]
                                            );

                                            ?>

                                        </span>

                                    </td>


                                    <!-- ACTION -->

                                    <td>

                                        <a
                                            href="order_details.php?id=<?php echo $order["id"]; ?>"
                                            class="view-order-btn"
                                        >
                                            View Order
                                        </a>

                                    </td>


                                </tr>


                            <?php endwhile; ?>


                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <!-- EMPTY ORDERS -->

                <div class="empty-orders">

                    <div class="empty-orders-icon">
                        📦
                    </div>

                    <h2>
                        No Orders Yet
                    </h2>

                    <p>
                        You haven't placed any orders yet.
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


<?php

include __DIR__ . "/includes/footer.php";

?>

