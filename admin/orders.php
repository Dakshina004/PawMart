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


$error = "";
$success = "";


// =========================================
// GET USER FILTER
// =========================================

$userId = filter_input(
    INPUT_GET,
    "user_id",
    FILTER_VALIDATE_INT
);


// =========================================
// UPDATE ORDER
// =========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $orderId = filter_input(
        INPUT_POST,
        "order_id",
        FILTER_VALIDATE_INT
    );

    $orderStatus = $_POST["order_status"] ?? "";
    $paymentStatus = $_POST["payment_status"] ?? "";

    $allowedOrderStatuses = [
        "Pending",
        "Confirmed",
        "Shipped",
        "Delivered",
        "Cancelled"
    ];

    $allowedPaymentStatuses = [
        "Pending",
        "Paid",
        "Failed",
        "Refunded"
    ];


    if (
        !$orderId ||
        !in_array($orderStatus, $allowedOrderStatuses, true) ||
        !in_array($paymentStatus, $allowedPaymentStatuses, true)
    ) {

        $error = "Invalid order information.";

    } else {

        $sql = "
            UPDATE orders
            SET
                order_status = ?,
                payment_status = ?
            WHERE id = ?
        ";

        $stmt = $conn->prepare($sql);


        if ($stmt) {

            $stmt->bind_param(
                "ssi",
                $orderStatus,
                $paymentStatus,
                $orderId
            );


            if ($stmt->execute()) {

                if ($userId) {

                    header(
                        "Location: orders.php?user_id="
                        . $userId
                        . "&updated=1"
                    );

                } else {

                    header(
                        "Location: orders.php?updated=1"
                    );

                }

                exit;

            } else {

                $error = "Unable to update the order.";

            }


            $stmt->close();

        } else {

            $error = "Unable to prepare database query.";

        }

    }

}


// =========================================
// SUCCESS MESSAGE
// =========================================

if (isset($_GET["updated"])) {

    $success = "Order updated successfully.";

}


// =========================================
// GET ORDERS
// =========================================

if ($userId) {

    $sql = "
        SELECT
            id,
            full_name,
            phone,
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


    // Get user name

    $userSql = "
        SELECT name
        FROM users
        WHERE id = ?
    ";

    $userStmt = $conn->prepare($userSql);

    $userStmt->bind_param(
        "i",
        $userId
    );

    $userStmt->execute();

    $userResult = $userStmt->get_result();

    $selectedUserName = "";


    if ($userResult->num_rows === 1) {

        $selectedUser = $userResult->fetch_assoc();

        $selectedUserName = $selectedUser["name"];

    }

    $userStmt->close();

} else {

    $sql = "
        SELECT
            id,
            full_name,
            phone,
            total_amount,
            payment_method,
            payment_status,
            order_status,
            created_at
        FROM orders
        ORDER BY id DESC
    ";

    $result = $conn->query($sql);

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Manage Orders - PawMart
    </title>


    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >


    <style>

        .admin-page {
            padding: 50px 0;
        }


        /* HEADER */

        .admin-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 25px;

        }


        .admin-header span {

            color: #e88b4a;

            font-size: 13px;

            letter-spacing: 2px;

            font-weight: 600;

        }


        .admin-header h1 {

            margin-top: 8px;

        }


        /* BACK BUTTON */

        .back-dashboard {

            display: inline-block;

            margin-bottom: 25px;

            padding: 10px 18px;

            background: #f5f5f5;

            color: #555;

            text-decoration: none;

            border-radius: 7px;

            font-weight: 600;

            transition: 0.2s;

        }


        .back-dashboard:hover {

            background: #eee;

        }


        /* BACK TO USERS */

        .back-users {

            display: inline-block;

            margin-bottom: 20px;

            color: #e88b4a;

            text-decoration: none;

            font-weight: 600;

        }


        .back-users:hover {

            text-decoration: underline;

        }


        /* FILTER INFO */

        .filter-info {

            margin-bottom: 20px;

            padding: 14px 18px;

            background: #fff8f2;

            border-radius: 8px;

            color: #555;

        }


        /* MESSAGES */

        .admin-message {

            padding: 13px 16px;

            border-radius: 7px;

            margin-bottom: 20px;

        }


        .admin-success {

            background: #eaf7ed;

            color: #4d8b57;

        }


        .admin-error {

            background: #fdeaea;

            color: #c94c4c;

        }


        /* TABLE */

        .admin-table-wrapper {

            width: 100%;

            overflow-x: auto;

            background: white;

            border-radius: 12px;

            box-shadow:
                0 5px 25px
                rgba(0, 0, 0, 0.07);

        }


        .admin-table {

            width: 100%;

            border-collapse: collapse;

            min-width: 1100px;

        }


        .admin-table th {

            padding: 18px;

            text-align: left;

            background: #fafafa;

            border-bottom: 1px solid #eee;

            font-size: 14px;

            white-space: nowrap;

        }


        .admin-table td {

            padding: 18px;

            border-bottom: 1px solid #eee;

            font-size: 14px;

            vertical-align: middle;

        }


        .admin-table tr:last-child td {

            border-bottom: none;

        }


        .admin-table strong {

            color: #333;

        }


        /* STATUS SELECT */

        .status-select {

            padding: 8px 10px;

            border: 1px solid #ddd;

            border-radius: 6px;

            background: white;

            font-family: inherit;

            cursor: pointer;

            min-width: 120px;

        }


        .status-select:focus {

            outline: none;

            border-color: #e88b4a;

        }


        /* UPDATE BUTTON */

        .update-btn {

            border: none;

            padding: 8px 14px;

            border-radius: 6px;

            background: #e88b4a;

            color: white;

            font-weight: 600;

            cursor: pointer;

            white-space: nowrap;

        }


        .update-btn:hover {

            opacity: 0.9;

        }


        /* EMPTY */

        .empty-admin-orders {

            padding: 60px 20px;

            text-align: center;

            background: white;

            border-radius: 12px;

        }


        .empty-admin-orders-icon {

            font-size: 50px;

            margin-bottom: 15px;

        }


        @media (max-width: 768px) {

            .admin-header {

                align-items: flex-start;

                gap: 20px;

            }

        }

    </style>

</head>


<body>


<main>

    <section class="admin-page">

        <div class="container">


            <!-- HEADER -->

            <div class="admin-header">

                <div>

                    <span>
                        PAWMART ADMIN
                    </span>


                    <h1>

                        <?php if ($userId): ?>

                            <?php
                            echo htmlspecialchars(
                                $selectedUserName
                            );
                            ?>'s Orders

                        <?php else: ?>

                            Manage Orders

                        <?php endif; ?>

                    </h1>

                </div>

            </div>


            <!-- BACK TO DASHBOARD -->

            <a
                href="index.php"
                class="back-dashboard"
            >
                ← Back to Dashboard
            </a>


            <!-- BACK TO USERS -->

            <?php if ($userId): ?>

                <a
                    href="users.php"
                    class="back-users"
                >
                    ← Back to Users
                </a>


                <div class="filter-info">

                    Showing orders for:

                    <strong>

                        <?php
                        echo htmlspecialchars(
                            $selectedUserName
                        );
                        ?>

                    </strong>

                </div>

            <?php endif; ?>


            <!-- ERROR -->

            <?php if ($error !== ""): ?>

                <div
                    class="admin-message admin-error"
                >

                    <?php
                    echo htmlspecialchars($error);
                    ?>

                </div>

            <?php endif; ?>


            <!-- SUCCESS -->

            <?php if ($success !== ""): ?>

                <div
                    class="admin-message admin-success"
                >

                    <?php
                    echo htmlspecialchars($success);
                    ?>

                </div>

            <?php endif; ?>


            <!-- ORDERS -->

            <?php if ($result && $result->num_rows > 0): ?>


                <div class="admin-table-wrapper">

                    <table class="admin-table">


                        <thead>

                            <tr>

                                <th>
                                    Order
                                </th>

                                <th>
                                    Customer
                                </th>

                                <th>
                                    Phone
                                </th>

                                <th>
                                    Total
                                </th>

                                <th>
                                    Payment
                                </th>

                                <th>
                                    Payment Status
                                </th>

                                <th>
                                    Order Status
                                </th>

                                <th>
                                    Date
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php while ($order = $result->fetch_assoc()): ?>


                                <tr>


                                    <!-- ORDER -->

                                    <td>

                                        <strong>

                                            #<?php
                                            echo $order["id"];
                                            ?>

                                        </strong>

                                    </td>


                                    <!-- CUSTOMER -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $order["full_name"]
                                        );
                                        ?>

                                    </td>


                                    <!-- PHONE -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $order["phone"]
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


                                    <!-- PAYMENT METHOD -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $order["payment_method"]
                                        );
                                        ?>

                                    </td>


                                    <!-- PAYMENT STATUS -->

                                    <td>

                                        <form
                                            method="POST"
                                            class="order-update-form"
                                        >

                                            <input
                                                type="hidden"
                                                name="order_id"
                                                value="<?php
                                                    echo $order["id"];
                                                ?>"
                                            >

                                            <select
                                                name="payment_status"
                                                class="status-select"
                                            >

                                                <option
                                                    value="Pending"
                                                    <?php
                                                    echo (
                                                        $order["payment_status"]
                                                        === "Pending"
                                                    )
                                                        ? "selected"
                                                        : "";
                                                    ?>
                                                >
                                                    Pending
                                                </option>


                                                <option
                                                    value="Paid"
                                                    <?php
                                                    echo (
                                                        $order["payment_status"]
                                                        === "Paid"
                                                    )
                                                        ? "selected"
                                                        : "";
                                                    ?>
                                                >
                                                    Paid
                                                </option>


                                                <option
                                                    value="Failed"
                                                    <?php
                                                    echo (
                                                        $order["payment_status"]
                                                        === "Failed"
                                                    )
                                                        ? "selected"
                                                        : "";
                                                    ?>
                                                >
                                                    Failed
                                                </option>


                                                <option
                                                    value="Refunded"
                                                    <?php
                                                    echo (
                                                        $order["payment_status"]
                                                        === "Refunded"
                                                    )
                                                        ? "selected"
                                                        : "";
                                                    ?>
                                                >
                                                    Refunded
                                                </option>

                                            </select>

                                    </td>


                                    <!-- ORDER STATUS -->

                                    <td>

                                        <select
                                            name="order_status"
                                            class="status-select"
                                        >

                                            <option
                                                value="Pending"
                                                <?php
                                                echo (
                                                    $order["order_status"]
                                                    === "Pending"
                                                )
                                                    ? "selected"
                                                    : "";
                                                ?>
                                            >
                                                Pending
                                            </option>


                                            <option
                                                value="Confirmed"
                                                <?php
                                                echo (
                                                    $order["order_status"]
                                                    === "Confirmed"
                                                )
                                                    ? "selected"
                                                    : "";
                                                ?>
                                            >
                                                Confirmed
                                            </option>


                                            <option
                                                value="Shipped"
                                                <?php
                                                echo (
                                                    $order["order_status"]
                                                    === "Shipped"
                                                )
                                                    ? "selected"
                                                    : "";
                                                ?>
                                            >
                                                Shipped
                                            </option>


                                            <option
                                                value="Delivered"
                                                <?php
                                                echo (
                                                    $order["order_status"]
                                                    === "Delivered"
                                                )
                                                    ? "selected"
                                                    : "";
                                                ?>
                                            >
                                                Delivered
                                            </option>


                                            <option
                                                value="Cancelled"
                                                <?php
                                                echo (
                                                    $order["order_status"]
                                                    === "Cancelled"
                                                )
                                                    ? "selected"
                                                    : "";
                                                ?>
                                            >
                                                Cancelled
                                            </option>

                                        </select>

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


                                    <!-- ACTION -->

                                    <td>

                                        <button
                                            type="submit"
                                            class="update-btn"
                                        >
                                            Update
                                        </button>

                                        </form>

                                    </td>


                                </tr>


                            <?php endwhile; ?>


                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <div
                    class="empty-admin-orders"
                >

                    <div
                        class="empty-admin-orders-icon"
                    >
                        📦
                    </div>


                    <h2>
                        No Orders Yet
                    </h2>


                    <p>

                        <?php if ($userId): ?>

                            This user has not placed
                            any orders yet.

                        <?php else: ?>

                            Customer orders will
                            appear here.

                        <?php endif; ?>

                    </p>

                </div>


            <?php endif; ?>


        </div>

    </section>

</main>


</body>

</html>