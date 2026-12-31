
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
// ADD CATEGORY
// =========================================

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    &&
    isset($_POST["add_category"])
) {

    $categoryName = trim(
        $_POST["category_name"] ?? ""
    );


    if ($categoryName === "") {

        $error = "Please enter a category name.";

    } elseif (strlen($categoryName) < 2) {

        $error = "Category name must contain at least 2 characters.";

    } elseif (strlen($categoryName) > 100) {

        $error = "Category name is too long.";

    } else {


        // Check duplicate category

        $checkSql = "
            SELECT id
            FROM categories
            WHERE name = ?
            LIMIT 1
        ";


        $checkStmt =
            $conn->prepare($checkSql);


        if ($checkStmt) {

            $checkStmt->bind_param(
                "s",
                $categoryName
            );

            $checkStmt->execute();

            $checkResult =
                $checkStmt->get_result();


            if ($checkResult->num_rows > 0) {

                $error =
                    "This category already exists.";

            } else {


                // Insert category

                $insertSql = "
                    INSERT INTO categories (name)
                    VALUES (?)
                ";


                $insertStmt =
                    $conn->prepare($insertSql);


                if ($insertStmt) {

                    $insertStmt->bind_param(
                        "s",
                        $categoryName
                    );


                    if ($insertStmt->execute()) {

                        $success =
                            "Category added successfully.";

                    } else {

                        $error =
                            "Unable to add category.";

                    }


                    $insertStmt->close();

                } else {

                    $error =
                        "Unable to prepare database query.";

                }

            }


            $checkStmt->close();

        } else {

            $error =
                "Unable to prepare database query.";

        }

    }

}


// =========================================
// DELETE CATEGORY
// =========================================

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    &&
    isset($_POST["delete_category"])
) {

    $categoryId = filter_input(
        INPUT_POST,
        "category_id",
        FILTER_VALIDATE_INT
    );


    if (!$categoryId || $categoryId <= 0) {

        $error = "Invalid category.";

    } else {


        // Check whether products use this category

        $checkProductSql = "
            SELECT COUNT(*) AS total
            FROM products
            WHERE category_id = ?
        ";


        $checkProductStmt =
            $conn->prepare(
                $checkProductSql
            );


        if ($checkProductStmt) {

            $checkProductStmt->bind_param(
                "i",
                $categoryId
            );

            $checkProductStmt->execute();

            $productResult =
                $checkProductStmt->get_result();

            $productCount =
                $productResult->fetch_assoc()["total"];


            $checkProductStmt->close();


            if ($productCount > 0) {

                $error =
                    "This category cannot be deleted because products are using it.";

            } else {


                // Delete category

                $deleteSql = "
                    DELETE FROM categories
                    WHERE id = ?
                ";


                $deleteStmt =
                    $conn->prepare(
                        $deleteSql
                    );


                if ($deleteStmt) {

                    $deleteStmt->bind_param(
                        "i",
                        $categoryId
                    );


                    if ($deleteStmt->execute()) {

                        $success =
                            "Category deleted successfully.";

                    } else {

                        $error =
                            "Unable to delete category.";

                    }


                    $deleteStmt->close();

                } else {

                    $error =
                        "Unable to prepare database query.";

                }

            }

        } else {

            $error =
                "Unable to check category products.";

        }

    }

}


// =========================================
// GET CATEGORIES
// =========================================

$sql = "
    SELECT
        categories.id,
        categories.name,
        COUNT(products.id) AS product_count
    FROM categories
    LEFT JOIN products
        ON products.category_id = categories.id
    GROUP BY
        categories.id,
        categories.name
    ORDER BY categories.id DESC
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
        Manage Categories - PawMart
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


        .admin-header p {

            color: #777;

            margin-top: 5px;

        }


        .admin-actions {

            display: flex;

            gap: 10px;

        }


        .admin-back {

            display: inline-block;

            padding: 11px 18px;

            border-radius: 7px;

            background: #f5f5f5;

            color: #555;

            text-decoration: none;

            font-weight: 600;

        }


        .admin-back:hover {

            background: #eee;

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


        /* ADD CATEGORY */

        .category-form-box {

            background: white;

            padding: 25px;

            border-radius: 12px;

            box-shadow:
                0 5px 20px
                rgba(0, 0, 0, 0.06);

            margin-bottom: 30px;

        }


        .category-form-box h2 {

            margin-bottom: 15px;

        }


        .category-form {

            display: flex;

            gap: 10px;

        }


        .category-input {

            flex: 1;

            padding: 12px 15px;

            border: 1px solid #ddd;

            border-radius: 7px;

            font-family: inherit;

            font-size: 14px;

        }


        .category-input:focus {

            outline: none;

            border-color: #e88b4a;

        }


        .add-category-btn {

            border: none;

            padding: 12px 20px;

            border-radius: 7px;

            background: #e88b4a;

            color: white;

            font-weight: 600;

            cursor: pointer;

        }


        .add-category-btn:hover {

            opacity: 0.9;

        }


        /* TABLE */

        .admin-table-wrapper {

            width: 100%;

            overflow-x: auto;

            background: white;

            border-radius: 12px;

            box-shadow:
                0 5px 20px
                rgba(0, 0, 0, 0.06);

        }


        .admin-table {

            width: 100%;

            border-collapse: collapse;

            min-width: 650px;

        }


        .admin-table th {

            padding: 17px;

            text-align: left;

            background: #fafafa;

            border-bottom: 1px solid #eee;

        }


        .admin-table td {

            padding: 17px;

            border-bottom: 1px solid #eee;

            font-size: 14px;

        }


        .admin-table tr:last-child td {

            border-bottom: none;

        }


        .category-count {

            display: inline-block;

            padding: 5px 10px;

            background: #fff1e7;

            color: #e88b4a;

            border-radius: 15px;

            font-size: 12px;

            font-weight: 600;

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


        /* EMPTY */

        .empty-categories {

            padding: 60px 20px;

            text-align: center;

            background: white;

            border-radius: 12px;

        }


        .empty-category-icon {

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


            .category-form {

                flex-direction: column;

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
                        Manage Categories
                    </h1>


                    <p>
                        Add and manage product categories.
                    </p>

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


            <!-- ADD CATEGORY -->

            <div class="category-form-box">


                <h2>
                    Add New Category
                </h2>


                <form
                    method="POST"
                    class="category-form"
                >


                    <input
                        type="text"
                        name="category_name"
                        class="category-input"
                        placeholder="Enter category name"
                        maxlength="100"
                        required
                    >


                    <button
                        type="submit"
                        name="add_category"
                        class="add-category-btn"
                    >
                        + Add Category
                    </button>


                </form>


            </div>


            <!-- CATEGORIES -->

            <?php if (
                $result &&
                $result->num_rows > 0
            ): ?>


                <div class="admin-table-wrapper">


                    <table class="admin-table">


                        <thead>

                            <tr>

                                <th>
                                    ID
                                </th>

                                <th>
                                    Category
                                </th>

                                <th>
                                    Products
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php while (
                                $category =
                                $result->fetch_assoc()
                            ): ?>


                                <tr>


                                    <!-- ID -->

                                    <td>

                                        <strong>

                                            #<?php
                                            echo $category["id"];
                                            ?>

                                        </strong>

                                    </td>


                                    <!-- NAME -->

                                    <td>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $category["name"]
                                            );
                                            ?>

                                        </strong>

                                    </td>


                                    <!-- PRODUCT COUNT -->

                                    <td>

                                        <span
                                            class="category-count"
                                        >

                                            <?php
                                            echo $category[
                                                "product_count"
                                            ];
                                            ?>

                                            Product<?php
                                            echo (
                                                $category[
                                                    "product_count"
                                                ] == 1
                                            )
                                                ? ""
                                                : "s";
                                            ?>

                                        </span>

                                    </td>


                                    <!-- DELETE -->

                                    <td>


                                        <?php if (
                                            $category[
                                                "product_count"
                                            ] == 0
                                        ): ?>


                                            <form
                                                method="POST"
                                                style="display:inline;"
                                                onsubmit="
                                                    return confirm(
                                                        'Are you sure you want to delete this category?'
                                                    );
                                                "
                                            >


                                                <input
                                                    type="hidden"
                                                    name="category_id"
                                                    value="<?php
                                                        echo $category["id"];
                                                    ?>"
                                                >


                                                <button
                                                    type="submit"
                                                    name="delete_category"
                                                    class="delete-btn"
                                                >
                                                    Delete
                                                </button>


                                            </form>


                                        <?php else: ?>


                                            <span
                                                style="
                                                    color:#999;
                                                    font-size:13px;
                                                "
                                            >
                                                In Use
                                            </span>


                                        <?php endif; ?>


                                    </td>


                                </tr>


                            <?php endwhile; ?>


                        </tbody>


                    </table>


                </div>


            <?php else: ?>


                <div class="empty-categories">


                    <div
                        class="empty-category-icon"
                    >
                        🗂️
                    </div>


                    <h2>
                        No Categories Yet
                    </h2>


                    <p>
                        Add your first category above.
                    </p>


                </div>


            <?php endif; ?>


        </div>

    </section>

</main>


</body>

</html>

