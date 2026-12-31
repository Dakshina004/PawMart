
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
// GET PRODUCT ID
// =========================================

$productId = filter_input(
    INPUT_GET,
    "id",
    FILTER_VALIDATE_INT
);

if (!$productId || $productId <= 0) {

    header("Location: products.php");
    exit;

}


// =========================================
// GET PRODUCT
// =========================================

$sql = "
    SELECT
        id,
        name,
        category_id,
        price,
        stock,
        image,
        description
    FROM products
    WHERE id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $productId
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows !== 1) {

    header("Location: products.php");
    exit;

}


$product = $result->fetch_assoc();

$stmt->close();


// =========================================
// GET CATEGORIES
// =========================================

$categoryResult = $conn->query(
    "SELECT id, name FROM categories ORDER BY name ASC"
);


// =========================================
// UPDATE PRODUCT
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

    } else {


        $categoryId = (int)$categoryId;
        $price = (float)$price;
        $stock = (int)$stock;


        // Keep current image by default

        $imageName = $product["image"];

        $newImageUploaded = false;
        $newImagePath = "";



        // =================================
        // NEW IMAGE
        // =================================

        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {


            $image = $_FILES["image"];


            if (
                $image["error"] !== UPLOAD_ERR_OK
            ) {

                $error =
                    "There was a problem uploading the image.";

            } else {


                $allowedTypes = [
                    "image/jpeg",
                    "image/png",
                    "image/webp"
                ];


                $imageInfo = getimagesize(
                    $image["tmp_name"]
                );


                if ($imageInfo === false) {

                    $error =
                        "Please upload a valid image.";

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
                    $image["size"] >
                    5 * 1024 * 1024
                ) {

                    $error =
                        "Image size must be less than 5 MB.";

                } else {


                    // =================================
                    // CREATE NEW IMAGE NAME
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


                    $newImagePath =
                        __DIR__ .
                        "/../assets/image/" .
                        $imageName;


                    if (
                        move_uploaded_file(
                            $image["tmp_name"],
                            $newImagePath
                        )
                    ) {

                        $newImageUploaded = true;

                    } else {

                        $error =
                            "Unable to upload image.";

                    }

                }

            }

        }


        // =================================
        // UPDATE DATABASE
        // =================================

        if ($error === "") {


            $sql = "
                UPDATE products
                SET
                    name = ?,
                    category_id = ?,
                    price = ?,
                    stock = ?,
                    image = ?,
                    description = ?
                WHERE id = ?
            ";


            $stmt = $conn->prepare($sql);


            if ($stmt) {


                $stmt->bind_param(
                    "sidissi",
                    $name,
                    $categoryId,
                    $price,
                    $stock,
                    $imageName,
                    $description,
                    $productId
                );


                if ($stmt->execute()) {


                    // Delete old image only after
                    // successful database update

                    if (
                        $newImageUploaded &&
                        !empty($product["image"])
                    ) {

                        $oldImagePath =
                            __DIR__ .
                            "/../assets/image/" .
                            $product["image"];


                        if (
                            file_exists(
                                $oldImagePath
                            )
                        ) {

                            unlink(
                                $oldImagePath
                            );

                        }

                    }


                    $success =
                        "Product updated successfully!";


                    // Update displayed product

                    $product["name"] =
                        $name;

                    $product["category_id"] =
                        $categoryId;

                    $product["price"] =
                        $price;

                    $product["stock"] =
                        $stock;

                    $product["image"] =
                        $imageName;

                    $product["description"] =
                        $description;


                } else {


                    $error =
                        "Unable to update product.";


                    // Delete newly uploaded image
                    // if database update failed

                    if (
                        $newImageUploaded &&
                        file_exists($newImagePath)
                    ) {

                        unlink($newImagePath);

                    }

                }


                $stmt->close();


            } else {

                $error =
                    "Unable to prepare database query.";


                if (
                    $newImageUploaded &&
                    file_exists($newImagePath)
                ) {

                    unlink($newImagePath);

                }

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
        Edit Product - PawMart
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


        .current-image {

            width: 120px;
            height: 120px;

            object-fit: cover;

            border-radius: 10px;

            border: 1px solid #eee;

            margin-bottom: 10px;

            display: block;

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
                        Edit Product
                    </h1>

                    <p>
                        Update your product information.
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
                            value="<?php
                                echo htmlspecialchars(
                                    $product["name"]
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
                                    <?php
                                    echo (
                                        $product["category_id"]
                                        ==
                                        $category["id"]
                                    )
                                        ? "selected"
                                        : "";
                                    ?>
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
                            value="<?php
                                echo htmlspecialchars(
                                    $product["price"]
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
                            value="<?php
                                echo htmlspecialchars(
                                    $product["stock"]
                                );
                            ?>"
                            required
                        >

                        <div class="image-note">
                            Enter a whole number from 0 to 10,000.
                        </div>

                    </div>


                    <!-- CURRENT IMAGE -->

                    <div class="admin-form-group">

                        <label>
                            Current Image
                        </label>


                        <?php if (!empty($product["image"])): ?>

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
                                class="current-image"
                            >

                        <?php else: ?>

                            <p>
                                No image available.
                            </p>

                        <?php endif; ?>

                    </div>


                    <!-- NEW IMAGE -->

                    <div class="admin-form-group">

                        <label for="image">
                            Change Image
                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <div class="image-note">
                            Leave empty to keep the current image.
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
                                $product["description"] ?? ""
                            );
                        ?></textarea>

                    </div>


                    <!-- BUTTONS -->

                    <div class="admin-form-buttons">

                        <button
                            type="submit"
                            class="admin-submit"
                        >
                            Update Product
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

