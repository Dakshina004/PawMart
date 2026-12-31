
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
// DELETE USER
// =========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userId = filter_input(
        INPUT_POST,
        "user_id",
        FILTER_VALIDATE_INT
    );


    if (!$userId || $userId <= 0) {

        $error = "Invalid user.";

    } elseif ($userId == $_SESSION["admin_id"]) {

        $error =
            "You cannot delete the account you are currently using.";

    } else {

        $sql = "
            DELETE FROM users
            WHERE id = ?
        ";

        $stmt = $conn->prepare($sql);


        if ($stmt) {

            $stmt->bind_param(
                "i",
                $userId
            );


            if ($stmt->execute()) {

                $success =
                    "User deleted successfully.";

            } else {

                $error =
                    "Unable to delete user.";

            }


            $stmt->close();

        } else {

            $error =
                "Unable to prepare database query.";

        }

    }

}


// =========================================
// SEARCH
// =========================================

$search = trim(
    $_GET["search"] ?? ""
);


// =========================================
// GET USERS + ORDER COUNT
// =========================================

if ($search !== "") {

    $sql = "
        SELECT
            users.id,
            users.name,
            users.email,
            COUNT(orders.id) AS order_count
        FROM users
        LEFT JOIN orders
            ON orders.user_id = users.id
        WHERE
            users.name LIKE ?
            OR users.email LIKE ?
        GROUP BY
            users.id,
            users.name,
            users.email
        ORDER BY
            users.id DESC
    ";


    $stmt = $conn->prepare($sql);


    $searchTerm =
        "%" . $search . "%";


    $stmt->bind_param(
        "ss",
        $searchTerm,
        $searchTerm
    );


    $stmt->execute();

    $result =
        $stmt->get_result();


} else {

    $sql = "
        SELECT
            users.id,
            users.name,
            users.email,
            COUNT(orders.id) AS order_count
        FROM users
        LEFT JOIN orders
            ON orders.user_id = users.id
        GROUP BY
            users.id,
            users.name,
            users.email
        ORDER BY
            users.id DESC
    ";


    $result =
        $conn->query($sql);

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
        Manage Users - PawMart
    </title>


    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >


    <style>

        .admin-page {

            padding: 50px 0;

        }


        .admin-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 30px;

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


        .admin-actions {

            display: flex;

            align-items: center;

            gap: 10px;

        }


        .admin-back {

            display: inline-block;

            padding: 10px 18px;

            background: #f5f5f5;

            color: #555;

            text-decoration: none;

            border-radius: 7px;

            font-weight: 600;

        }


        .admin-back:hover {

            background: #eee;

        }


        .admin-logout {

            display: inline-block;

            padding: 10px 22px;

            background: #e88b4a;

            color: white;

            text-decoration: none;

            border-radius: 7px;

            font-weight: 600;

        }


        .admin-logout:hover {

            opacity: 0.9;

        }


        /* SEARCH */

        .user-search {

            display: flex;

            gap: 10px;

            margin-bottom: 25px;

        }


        .user-search input {

            flex: 1;

            padding: 12px 15px;

            border: 1px solid #ddd;

            border-radius: 7px;

            font-family: inherit;

        }


        .user-search input:focus {

            outline: none;

            border-color: #e88b4a;

        }


        .search-btn {

            padding: 12px 20px;

            border: none;

            border-radius: 7px;

            background: #e88b4a;

            color: white;

            font-weight: 600;

            cursor: pointer;

        }


        .clear-search {

            padding: 12px 18px;

            border-radius: 7px;

            background: #f5f5f5;

            color: #555;

            text-decoration: none;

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

            min-width: 800px;

        }


        .admin-table th {

            padding: 18px;

            text-align: left;

            background: #fafafa;

            border-bottom: 1px solid #eee;

            font-size: 14px;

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


        /* ORDER COUNT */

        .order-count {

            display: inline-block;

            padding: 5px 10px;

            background: #fff1e7;

            color: #e88b4a;

            border-radius: 15px;

            font-size: 12px;

            font-weight: 600;

        }


        /* BUTTONS */

        .user-actions {

            display: flex;

            gap: 8px;

            align-items: center;

        }


        .view-orders {

            display: inline-block;

            padding: 8px 12px;

            background: #f5f5f5;

            color: #555;

            text-decoration: none;

            border-radius: 6px;

            font-size: 13px;

            font-weight: 600;

        }


        .view-orders:hover {

            background: #eee;

        }


        .delete-btn {

            border: none;

            padding: 8px 12px;

            border-radius: 6px;

            background: #fdeaea;

            color: #c94c4c;

            font-weight: 600;

            cursor: pointer;

        }


        .delete-btn:hover {

            background: #f8d5d5;

        }


        .current-admin {

            display: inline-block;

            margin-left: 7px;

            padding: 4px 8px;

            border-radius: 12px;

            background: #fff1e7;

            color: #e88b4a;

            font-size: 11px;

            font-weight: 600;

        }


        /* EMPTY */

        .empty-admin-users {

            padding: 60px 20px;

            text-align: center;

            background: white;

            border-radius: 12px;

        }


        .empty-admin-users-icon {

            font-size: 50px;

            margin-bottom: 15px;

        }


        @media (max-width: 768px) {

            .admin-header {

                align-items: flex-start;

                gap: 20px;

            }


            .admin-actions {

                flex-wrap: wrap;

            }


            .user-search {

                flex-wrap: wrap;

            }


            .user-search input {

                flex-basis: 100%;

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
                        Manage Users
                    </h1>

                </div>


                <div class="admin-actions">

                    <a
                        href="index.php"
                        class="admin-back"
                    >
                        ← Back to Dashboard
                    </a>

                </div>

            </div>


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


            <!-- SEARCH -->

            <form
                method="GET"
                class="user-search"
            >

                <input
                    type="text"
                    name="search"
                    placeholder="Search by name or email..."
                    value="<?php
                        echo htmlspecialchars($search);
                    ?>"
                >


                <button
                    type="submit"
                    class="search-btn"
                >
                    Search
                </button>


                <?php if ($search !== ""): ?>

                    <a
                        href="users.php"
                        class="clear-search"
                    >
                        Clear
                    </a>

                <?php endif; ?>

            </form>


            <!-- USERS -->

            <?php if ($result && $result->num_rows > 0): ?>


                <div class="admin-table-wrapper">

                    <table class="admin-table">


                        <thead>

                            <tr>

                                <th>
                                    ID
                                </th>

                                <th>
                                    Name
                                </th>

                                <th>
                                    Email
                                </th>

                                <th>
                                    Orders
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php
                            while (
                                $user =
                                $result->fetch_assoc()
                            ):
                            ?>


                                <tr>


                                    <!-- ID -->

                                    <td>

                                        <strong>

                                            #<?php
                                            echo $user["id"];
                                            ?>

                                        </strong>

                                    </td>


                                    <!-- NAME -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $user["name"]
                                        );
                                        ?>


                                        <?php
                                        if (
                                            $user["id"] ==
                                            $_SESSION["admin_id"]
                                        ):
                                        ?>

                                            <span
                                                class="current-admin"
                                            >
                                                You
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- EMAIL -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $user["email"]
                                        );
                                        ?>

                                    </td>


                                    <!-- ORDERS -->

                                    <td>

                                        <span
                                            class="order-count"
                                        >

                                            <?php
                                            echo $user[
                                                "order_count"
                                            ];
                                            ?>

                                            Order<?php
                                            echo (
                                                $user["order_count"] == 1
                                            )
                                                ? ""
                                                : "s";
                                            ?>

                                        </span>

                                    </td>


                                    <!-- ACTION -->

                                    <td>

                                        <div
                                            class="user-actions"
                                        >


                                            <a
                                                href="orders.php?user_id=<?php
                                                    echo $user["id"];
                                                ?>"
                                                class="view-orders"
                                            >
                                                View Orders
                                            </a>


                                            <?php
                                            if (
                                                $user["id"] !=
                                                $_SESSION["admin_id"]
                                            ):
                                            ?>


                                                <form
                                                    method="POST"
                                                    onsubmit="
                                                        return confirm(
                                                            'Are you sure you want to delete this user?'
                                                        );
                                                    "
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="user_id"
                                                        value="<?php
                                                            echo $user["id"];
                                                        ?>"
                                                    >


                                                    <button
                                                        type="submit"
                                                        class="delete-btn"
                                                    >
                                                        Delete
                                                    </button>

                                                </form>


                                            <?php endif; ?>


                                        </div>

                                    </td>


                                </tr>


                            <?php endwhile; ?>


                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <div
                    class="empty-admin-users"
                >

                    <div
                        class="empty-admin-users-icon"
                    >
                        👤
                    </div>


                    <h2>
                        No Users Found
                    </h2>


                    <p>

                        <?php if ($search !== ""): ?>

                            No user matches
                            "<?php
                            echo htmlspecialchars($search);
                            ?>".

                        <?php else: ?>

                            Registered users will appear here.

                        <?php endif; ?>

                    </p>

                </div>


            <?php endif; ?>


        </div>

    </section>

</main>


</body>

</html>

