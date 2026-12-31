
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


// =========================================
// GET PRODUCTS
// =========================================

$sql = "
    SELECT
        products.id,
        products.name,
        products.price,
        products.stock,
        products.image,
        categories.name AS category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.id DESC
";

$result = $conn->query($sql);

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
        Manage Products - PawMart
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

            margin-bottom: 35px;

        }


        .admin-header-left span {

            color: #e88b4a;

            font-size: 13px;

            letter-spacing: 2px;

            font-weight: 600;

        }


        .admin-header h1 {

            margin: 8px 0;

        }


        .admin-header p {

            color: #777;

        }


        .admin-actions {

            display: flex;

            align-items: center;

            gap: 10px;

        }


        .admin-back {

            display: inline-block;

            padding: 11px 18px;

            border-radius: 7px;

            text-decoration: none;

            background: #f5f5f5;

            color: #555;

            font-weight: 600;

        }


        .admin-back:hover {

            background: #eee;

        }


        .admin-btn {

            display: inline-block;

            padding: 11px 20px;

            border-radius: 7px;

            text-decoration: none;

            background: #e88b4a;

            color: white;

            font-weight: 600;

        }


        .admin-btn:hover {

            opacity: 0.9;

        }


        .admin-table-wrapper {

            width: 100%;

            overflow-x: auto;

            background: white;

            border-radius: 12px;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,0.06);

        }


        .admin-table {

            width: 100%;

            min-width: 850px;

            border-collapse: collapse;

        }


        .admin-table th {

            padding: 17px;

            text-align: left;

            background: #fafafa;

            border-bottom: 1px solid #eee;

        }


        .admin-table td {

            padding: 15px 17px;

            border-bottom: 1px solid #eee;

        }


        .admin-table tr:last-child td {

            border-bottom: none;

        }


        .product-admin-image {

            width: 65px;

            height: 65px;

            object-fit: cover;

            border-radius: 8px;

        }


        .product-admin-name {

            font-weight: 600;

        }


        .stock-good {

            color: #4d8b57;

            font-weight: 600;

        }


        .stock-empty {

            color: #c94c4c;

            font-weight: 600;

        }


        .action-btn {

            display: inline-block;

            padding: 7px 12px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 13px;

            margin-right: 5px;

        }


        .edit-btn {

            background: #fff1e7;

            color: #e88b4a;

        }


        .delete-btn {

            background: #fdeaea;

            color: #c94c4c;

        }


        .empty-products {

            padding: 60px 20px;

            text-align: center;

            background: white;

            border-radius: 12px;

        }


        @media (max-width: 768px) {

            .admin-header {

                align-items: flex-start;

                gap: 20px;

            }


            .admin-actions {

                flex-wrap: wrap;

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


                <div class="admin-header-left">

                    <span>
                        PAWMART ADMIN
                    </span>


                    <h1>
                        Manage Products
                    </h1>


                    <p>
                        Add and manage your store products.
                    </p>

                </div>


                <div class="admin-actions">


                    <!-- BACK -->

                    <a
                        href="index.php"
                        class="admin-back"
                    >
                        ← Back to Dashboard
                    </a>


                    <!-- ADD PRODUCT -->

                    <a
                        href="add-product.php"
                        class="admin-btn"
                    >
                        + Add Product
                    </a>


                </div>


            </div>


            <!-- PRODUCTS -->

            <?php if ($result && $result->num_rows > 0): ?>


                <div class="admin-table-wrapper">

                    <table class="admin-table">


                        <thead>

                            <tr>

                                <th>
                                    Image
                                </th>

                                <th>
                                    Product
                                </th>

                                <th>
                                    Category
                                </th>

                                <th>
                                    Price
                                </th>

                                <th>
                                    Stock
                                </th>

                                <th>
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php while (
                                $product =
                                $result->fetch_assoc()
                            ): ?>


                                <tr>


                                    <!-- IMAGE -->

                                    <td>

                                        <img
                                            src="../assets/image/<?php
                                                echo htmlspecialchars(
                                                    $product["image"]
                                                );
                                            ?>"
                                            alt="<?php
                                                echo htmlspecialchars(
                                                    $product["name"]
                                                );
                                            ?>"
                                            class="product-admin-image"
                                        >

                                    </td>


                                    <!-- NAME -->

                                    <td>

                                        <span
                                            class="product-admin-name"
                                        >

                                            <?php
                                            echo htmlspecialchars(
                                                $product["name"]
                                            );
                                            ?>

                                        </span>

                                    </td>


                                    <!-- CATEGORY -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $product["category_name"]
                                            ??
                                            "Uncategorized"
                                        );
                                        ?>

                                    </td>


                                    <!-- PRICE -->

                                    <td>

                                        Rs.

                                        <?php
                                        echo number_format(
                                            $product["price"],
                                            2
                                        );
                                        ?>

                                    </td>


                                    <!-- STOCK -->

                                    <td>

                                        <?php if (
                                            $product["stock"] > 0
                                        ): ?>

                                            <span
                                                class="stock-good"
                                            >

                                                <?php
                                                echo $product["stock"];
                                                ?>

                                                available

                                            </span>

                                        <?php else: ?>

                                            <span
                                                class="stock-empty"
                                            >
                                                Out of Stock
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- ACTIONS -->

                                    <td>


                                        <a
                                            href="edit-product.php?id=<?php
                                                echo $product["id"];
                                            ?>"
                                            class="action-btn edit-btn"
                                        >
                                            Edit
                                        </a>


                                        <a
                                            href="delete-product.php?id=<?php
                                                echo $product["id"];
                                            ?>"
                                            class="action-btn delete-btn"
                                            onclick="
                                                return confirm(
                                                    'Are you sure you want to delete this product?'
                                                );
                                            "
                                        >
                                            Delete
                                        </a>


                                    </td>


                                </tr>


                            <?php endwhile; ?>


                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <div class="empty-products">

                    <h2>
                        No Products Found
                    </h2>


                    <p>
                        Add your first product to PawMart.
                    </p>

                </div>


            <?php endif; ?>


        </div>

    </section>

</main>


</body>

</html>

