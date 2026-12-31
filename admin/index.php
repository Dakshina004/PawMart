

<?php

session_start();

include __DIR__ . "/../config/database.php";


// Check admin login

if (!isset($_SESSION["admin_id"])) {

    header("Location: ../login.php");
    exit;

}


// Get counts

$users = $conn->query(
    "SELECT COUNT(*) AS total FROM users WHERE is_admin = 0"
)->fetch_assoc()["total"];


$products = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
)->fetch_assoc()["total"];


$orders = $conn->query(
    "SELECT COUNT(*) AS total FROM orders"
)->fetch_assoc()["total"];


$messages = $conn->query(
    "SELECT COUNT(*) AS total FROM contact_messages"
)->fetch_assoc()["total"];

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
        Admin Dashboard - PawMart
    </title>

    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >

    <style>

        .admin-dashboard {
            padding: 50px 0;
        }


        .admin-top {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 40px;

        }


        .admin-top span {

            color: #e88b4a;

            font-size: 13px;

            letter-spacing: 2px;

            font-weight: 600;

        }


        .admin-top h1 {

            margin: 8px 0;

        }


        .admin-top p {

            color: #777;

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

            padding: 10px 20px;

            background: #e88b4a;

            color: white;

            text-decoration: none;

            border-radius: 7px;

            font-weight: 600;

        }


        .admin-logout:hover {

            opacity: 0.9;

        }


        .admin-cards {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 20px;

            margin-bottom: 40px;

        }


        .admin-card {

            background: white;

            padding: 25px;

            border-radius: 12px;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,0.06);

        }


        .admin-card-icon {

            font-size: 30px;

            margin-bottom: 15px;

        }


        .admin-card h3 {

            font-size: 15px;

            margin-bottom: 8px;

        }


        .admin-card strong {

            font-size: 28px;

        }


        .admin-links {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

        }


        .admin-link {

            display: block;

            background: white;

            padding: 25px;

            border-radius: 12px;

            text-decoration: none;

            color: inherit;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,0.06);

            transition:
                transform 0.2s ease;

        }


        .admin-link:hover {

            transform: translateY(-2px);

        }


        .admin-link-icon {

            font-size: 28px;

            margin-bottom: 10px;

        }


        .admin-link h3 {

            margin-bottom: 5px;

        }


        .admin-link p {

            color: #777;

            font-size: 14px;

        }


        @media (max-width: 900px) {

            .admin-cards {

                grid-template-columns:
                    repeat(2, 1fr);

            }


            .admin-links {

                grid-template-columns:
                    repeat(2, 1fr);

            }

        }


        @media (max-width: 600px) {

            .admin-top {

                align-items: flex-start;

                gap: 20px;

            }


            .admin-actions {

                flex-direction: column;

                align-items: stretch;

            }


            .admin-cards,
            .admin-links {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>


<body>


<main>

    <section class="admin-dashboard">

        <div class="container">


            <!-- HEADER -->

            <div class="admin-top">

                <div>

                    <span>
                        PAWMART ADMIN
                    </span>

                    <h1>
                        Admin Dashboard
                    </h1>

                    <p>

                        Welcome,

                        <?php
                        echo htmlspecialchars(
                            $_SESSION["admin_name"]
                        );
                        ?>!

                    </p>

                </div>


                <!-- ACTION BUTTONS -->

                <div class="admin-actions">

                    <a
                        href="../index.php"
                        class="admin-back"
                    >
                        ← Back to Store
                    </a>


                    <a
                        href="logout.php"
                        class="admin-logout"
                    >
                        Logout
                    </a>

                </div>

            </div>


            <!-- STATISTICS -->

            <div class="admin-cards">


                <!-- USERS -->

                <div class="admin-card">

                    <div class="admin-card-icon">
                        👥
                    </div>

                    <h3>
                        Customers
                    </h3>

                    <strong>
                        <?php echo $users; ?>
                    </strong>

                </div>


                <!-- PRODUCTS -->

                <div class="admin-card">

                    <div class="admin-card-icon">
                        🛍️
                    </div>

                    <h3>
                        Products
                    </h3>

                    <strong>
                        <?php echo $products; ?>
                    </strong>

                </div>


                <!-- ORDERS -->

                <div class="admin-card">

                    <div class="admin-card-icon">
                        📦
                    </div>

                    <h3>
                        Orders
                    </h3>

                    <strong>
                        <?php echo $orders; ?>
                    </strong>

                </div>


                <!-- MESSAGES -->

                <div class="admin-card">

                    <div class="admin-card-icon">
                        💬
                    </div>

                    <h3>
                        Messages
                    </h3>

                    <strong>
                        <?php echo $messages; ?>
                    </strong>

                </div>


            </div>


            <!-- MANAGEMENT -->

            <div class="admin-links">


                <!-- ORDERS -->

                <a
                    href="orders.php"
                    class="admin-link"
                >

                    <div class="admin-link-icon">
                        📦
                    </div>

                    <h3>
                        Manage Orders
                    </h3>

                    <p>
                        View and manage customer orders.
                    </p>

                </a>


                <!-- PRODUCTS -->

                <a
                    href="products.php"
                    class="admin-link"
                >

                    <div class="admin-link-icon">
                        🛍️
                    </div>

                    <h3>
                        Manage Products
                    </h3>

                    <p>
                        Add, edit and remove products.
                    </p>

                </a>


                <!-- CATEGORIES -->

                <a
                    href="categories.php"
                    class="admin-link"
                >

                    <div class="admin-link-icon">
                        🗂️
                    </div>

                    <h3>
                        Manage Categories
                    </h3>

                    <p>
                        Manage PawMart product categories.
                    </p>

                </a>


                <!-- USERS -->

                <a
                    href="users.php"
                    class="admin-link"
                >

                    <div class="admin-link-icon">
                        👥
                    </div>

                    <h3>
                        Manage Users
                    </h3>

                    <p>
                        View registered customers.
                    </p>

                </a>


                <!-- MESSAGES -->

                <a
                    href="messages.php"
                    class="admin-link"
                >

                    <div class="admin-link-icon">
                        💬
                    </div>

                    <h3>
                        Contact Messages
                    </h3>

                    <p>
                        View customer messages.
                    </p>

                </a>


                <!-- STORE -->

                <a
                    href="../shop.php"
                    class="admin-link"
                >

                    <div class="admin-link-icon">
                        🏪
                    </div>

                    <h3>
                        View Store
                    </h3>

                    <p>
                        Go back to the PawMart store.
                    </p>

                </a>


            </div>


        </div>

    </section>

</main>


</body>

</html>
