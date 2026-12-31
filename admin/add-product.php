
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
// GET CATEGORIES
// =========================================

$categoryResult = $conn->query(
    "SELECT id, name FROM categories ORDER BY name ASC"
);


// =========================================
// ADD PRODUCT
// =========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $categoryId = $_POST["category_id"] ?? "";
    $price = trim($_POST["price"] ?? "");
    $stock = trim($_POST["stock"] ?? "");
    $description = trim($_POST["description"] ?? "");


    // =====================================
    // VALIDATION
    // =====================================

    if ($name === "") {

        $error = "Please enter a product name.";

    } elseif ($categoryId === "") {

        $error = "Please select a category.";

    } elseif (
        !is_numeric($price) ||
        (float)$price <= 0
    ) {

        $error = "Price must be greater than 0.";

    } elseif (
        filter_var(
            $stock,
            FILTER_VALIDATE_INT
        ) === false ||
        (int)$stock < 0 ||
        (int)$stock > 10000
    ) {

        $error =
            "Stock must be a whole number between 0 and 10,000.";

    } elseif (
        !isset($_FILES["image"]) ||
        $_FILES["image"]["error"] !== UPLOAD_ERR_OK
    ) {

        $error = "Please select a product image.";

    } else {


        // =================================
        // IMAGE VALIDATION
        // =================================

        $image = $_FILES["image"];


        $allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];


        $imageInfo = getimagesize(
            $image["tmp_name"]
        );


        if ($imageInfo === false) {

            $error = "Please upload a valid image.";

        } elseif (
            !in_array(
                $imageInfo["mime"],
                $allowedTypes,
                true
            )
        ) {

            $error =
                "Only JPG, PNG and WEBP images are allowed.";

        } elseif (
            $image["size"] > 5 * 1024 * 1024
        ) {

            $error =
                "Image size must be less than 5 MB.";

        } else {


            // =================================
            // IMAGE NAME
            // =================================

            $extension = strtolower(
                pathinfo(
                    $image["name"],
                    PATHINFO_EXTENSION
                )
            );


            $safeName = preg_replace(
                "/[^a-zA-Z0-9_-]/",
                "_",
                pathinfo(
                    $image["name"],
                    PATHINFO_FILENAME
                )
            );


            $imageName =
                time() .
                "_" .
                $safeName .
                "." .
                $extension;


            $uploadPath =
                __DIR__ .
                "/../assets/image/" .
                $imageName;


            // =================================
            // UPLOAD IMAGE
            // =================================

            if (
                move_uploaded_file(
                    $image["tmp_name"],
                    $uploadPath
                )
            ) {


                // =================================
                // INSERT PRODUCT
                // =================================

                $sql = "
                    INSERT INTO products
                    (
                        name,
                        category_id,
                        price,
                        stock,
                        image,
                        description
                    )
                    VALUES (?, ?, ?, ?, ?, ?)
                ";


                $stmt = $conn->prepare($sql);


                if ($stmt) {

                    $categoryId = (int)$categoryId;
                    $price = (float)$price;
                    $stock = (int)$stock;


                    $stmt->bind_param(
                        "sidiss",
                        $name,
                        $categoryId,
                        $price,
                        $stock,
                        $imageName,
                        $description
                    );


                    if ($stmt->execute()) {

                        $success =
                            "Product added successfully!";


                        // Clear form

                        $name = "";
                        $categoryId = "";
                        $price = "";
                        $stock = "";
                        $description = "";

                    } else {

                        $error =
                            "Unable to add product.";


                        if (
                            file_exists($uploadPath)
                        ) {

                            unlink($uploadPath);

                        }

                    }


                    $stmt->close();


                } else {

                    $error =
                        "Unable to prepare database query.";


                    if (
                        file_exists($uploadPath)
                    ) {

                        unlink($uploadPath);

                    }

                }


            } else {

                $error =
                    "Unable to upload image.";

            }

        }

    }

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
        Add Product - PawMart
    </title>


    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >


    <style>

        .admin-form-page {
            padding: 50px 0;
        }


        .admin-form-box {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }


        .admin-form-heading {
            margin-bottom: 30px;
        }


        .admin-form-heading span {
            color: #e88b4a;
            font-size: 13px;
            letter-spacing: 2px;
            font-weight: 600;
        }


        .admin-form-heading h1 {
            margin: 8px 0;
        }


        .admin-form-heading p {
            color: #777;
        }


        .admin-form-group {
            margin-bottom: 20px;
        }


        .admin-form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }


        .admin-form-group input,
        .admin-form-group select,
        .admin-form-group textarea {

            width: 100%;
            padding: 12px;

            border: 1px solid #ddd;
            border-radius: 7px;

            font-family: inherit;

            box-sizing: border-box;

        }


        .admin-form-group textarea {

            min-height: 120px;
            resize: vertical;

        }


        .admin-form-group input:focus,
        .admin-form-group select:focus,
        .admin-form-group textarea:focus {

            outline: none;
            border-color: #e88b4a;

        }


        .admin-error {

            background: #fdeaea;
            color: #c94c4c;

            padding: 12px 15px;

            border-radius: 7px;

            margin-bottom: 20px;

        }


        .admin-success {

            background: #eaf7ed;
            color: #4d8b57;

            padding: 12px 15px;

            border-radius: 7px;

            margin-bottom: 20px;

        }


        .admin-form-buttons {

            display: flex;
            gap: 10px;
            margin-top: 25px;

        }


        .admin-submit {

            border: none;
            cursor: pointer;

            padding: 12px 25px;

            background: #e88b4a;
            color: white;

            border-radius: 7px;

            font-weight: 600;

        }


        .admin-submit:hover {

            opacity: 0.9;

        }


        .admin-cancel {

            padding: 12px 25px;

            background: #f5f5f5;
            color: #555;

            border-radius: 7px;

            text-decoration: none;

        }


        .image-note {

            color: #888;

            font-size: 12px;

            margin-top: 6px;

        }

    </style>

</head>


<body>


<main>

    <section class="admin-form-page">

        <div class="container">

            <div class="admin-form-box">


                <!-- HEADING -->

                <div class="admin-form-heading">

                    <span>
                        PAWMART ADMIN
                    </span>

                    <h1>
                        Add Product
                    </h1>

                    <p>
                        Add a new product to your store.
                    </p>

                </div>


                <!-- ERROR -->

                <?php if ($error !== ""): ?>

                    <div class="admin-error">

                        <?php
                        echo htmlspecialchars($error);
                        ?>

                    </div>

                <?php endif; ?>


                <!-- SUCCESS -->

                <?php if ($success !== ""): ?>

                    <div class="admin-success">

                        <?php
                        echo htmlspecialchars($success);
                        ?>

                    </div>

                <?php endif; ?>


                <!-- FORM -->

                <form
                    method="POST"
                    enctype="multipart/form-data"
                >


                    <!-- PRODUCT NAME -->

                    <div class="admin-form-group">

                        <label for="name">
                            Product Name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter product name"
                            value="<?php
                                echo htmlspecialchars(
                                    $name ?? ""
                                );
                            ?>"
                            required
                        >

                    </div>


                    <!-- CATEGORY -->

                    <div class="admin-form-group">

                        <label for="category_id">
                            Category
                        </label>


                        <select
                            id="category_id"
                            name="category_id"
                            required
                        >

                            <?php
                            while (
                                $category =
                                $categoryResult->fetch_assoc()
                            ):
                            ?>

                                <option
                                    value="<?php
                                        echo $category["id"];
                                    ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $category["name"]
                                    );
                                    ?>

                                </option>

                            <?php endwhile; ?>

                        </select>

                    </div>


                    <!-- PRICE -->

                    <div class="admin-form-group">

                        <label for="price">
                            Price (Rs.)
                        </label>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            min="0.01"
                            step="0.01"
                            placeholder="Enter price"
                            value="<?php
                                echo htmlspecialchars(
                                    $price ?? ""
                                );
                            ?>"
                            required
                        >

                    </div>


                    <!-- STOCK -->

                    <div class="admin-form-group">

                        <label for="stock">
                            Stock Quantity
                        </label>

                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            min="0"
                            max="10000"
                            step="1"
                            placeholder="Enter stock quantity"
                            value="<?php
                                echo htmlspecialchars(
                                    $stock ?? ""
                                );
                            ?>"
                            required
                        >

                        <div class="image-note">
                            Enter a whole number from 0 to 10,000.
                        </div>

                    </div>


                    <!-- IMAGE -->

                    <div class="admin-form-group">

                        <label for="image">
                            Product Image
                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >

                        <div class="image-note">
                            JPG, PNG or WEBP. Maximum 5 MB.
                        </div>

                    </div>


                    <!-- DESCRIPTION -->

                    <div class="admin-form-group">

                        <label for="description">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            placeholder="Enter product description"
                        ><?php
                            echo htmlspecialchars(
                                $description ?? ""
                            );
                        ?></textarea>

                    </div>


                    <!-- BUTTONS -->

                    <div class="admin-form-buttons">

                        <button
                            type="submit"
                            class="admin-submit"
                        >
                            Add Product
                        </button>


                        <a
                            href="products.php"
                            class="admin-cancel"
                        >
                            Cancel
                        </a>

                    </div>


                </form>


            </div>

        </div>

    </section>

</main>


</body>

</html>

