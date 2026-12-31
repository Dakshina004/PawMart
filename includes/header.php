
<?php

// =========================================
// START SESSION
// =========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// =========================================
// PAGE TITLE
// =========================================

if (!isset($pageTitle)) {
    $pageTitle = "PawMart - Your Pet's Favorite Store";
}


// =========================================
// CURRENT PAGE
// =========================================

$currentPage = basename($_SERVER["PHP_SELF"]);

?>

<!DOCTYPE html>

<html lang="en">

<head>


    <!-- =====================================
         CACHE CONTROL
    ====================================== -->

    <meta
        http-equiv="Cache-Control"
        content="no-cache, no-store, must-revalidate"
    >

    <meta
        http-equiv="Pragma"
        content="no-cache"
    >

    <meta
        http-equiv="Expires"
        content="0"
    >


    <!-- =====================================
         BASIC META
    ====================================== -->

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >


    <!-- =====================================
         PAGE TITLE
    ====================================== -->

    <title>
        <?php
        echo htmlspecialchars($pageTitle);
        ?>
    </title>


    <!-- =====================================
         CSS
    ====================================== -->

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>


<body>


<!-- =========================================
     HEADER
========================================= -->

<header class="header">

    <div class="container navbar">


        <!-- =================================
             LOGO
        ================================== -->

        <a
            href="index.php"
            class="logo"
        >

            <span>🐾</span>
            PawMart

        </a>


        <!-- =================================
             SEARCH
        ================================== -->

        <form
            action="shop.php"
            method="GET"
            class="header-search"
        >

            <input
                type="text"
                name="search"
                placeholder="Search products..."
                value="<?php
                    echo isset($_GET["search"])
                        ? htmlspecialchars($_GET["search"])
                        : "";
                ?>"
            >

            <button
                type="submit"
                title="Search"
                class="search-btn"
            >

                <span class="search-icon"></span>

            </button>

        </form>


        <!-- =================================
             NAVIGATION
        ================================== -->

        <nav class="nav-menu">


            <!-- HOME -->

            <a
                href="index.php"
                class="<?php
                    echo $currentPage == "index.php"
                        ? "active"
                        : "";
                ?>"
            >
                Home
            </a>


            <!-- SHOP -->

            <a
                href="shop.php"
                class="<?php
                    echo $currentPage == "shop.php"
                        ? "active"
                        : "";
                ?>"
            >
                Shop
            </a>


            <!-- DOGS -->

            <a
                href="dogs.php"
                class="<?php
                    echo $currentPage == "dogs.php"
                        ? "active"
                        : "";
                ?>"
            >
                Dogs
            </a>


            <!-- CATS -->

            <a
                href="cats.php"
                class="<?php
                    echo $currentPage == "cats.php"
                        ? "active"
                        : "";
                ?>"
            >
                Cats
            </a>


            <!-- OTHER PETS -->

            <a
                href="other-pets.php"
                class="<?php
                    echo $currentPage == "other-pets.php"
                        ? "active"
                        : "";
                ?>"
            >
                Other Pets
            </a>


            <!-- ABOUT -->

            <a
                href="about.php"
                class="<?php
                    echo $currentPage == "about.php"
                        ? "active"
                        : "";
                ?>"
            >
                About
            </a>


            <!-- CONTACT -->

            <a
                href="contact.php"
                class="<?php
                    echo $currentPage == "contact.php"
                        ? "active"
                        : "";
                ?>"
            >
                Contact
            </a>


        </nav>


        <!-- =================================
             NAVIGATION ACTIONS
        ================================== -->

        <div class="nav-actions">


            <!-- =================================
                 FAVOURITES
            ================================== -->

            <a
                href="favourites.php"
                class="nav-icon heart-icon"
                title="My Favourites"
                style="<?php
                    echo $currentPage == "favourites.php"
                        ? "color: #e88b4a !important;"
                        : "";
                ?>"
            >

                <?php

                if ($currentPage == "favourites.php") {

                    echo "♥";

                } else {

                    echo "♡";

                }

                ?>

            </a>


            <!-- =================================
                 CART
            ================================== -->

            <a
                href="cart.php"
                class="nav-icon"
                title="Shopping Cart"
            >
                🛒
            </a>


            <!-- =================================
                 USER / LOGIN
            ================================== -->

            <?php if (isset($_SESSION["user_id"])): ?>


                <!-- MY ORDERS -->

                <a
                    href="orders.php"
                    class="nav-icon orders-icon"
                    title="My Orders"
                >

                    <img
                        src="assets/image/orders.png"
                        alt="My Orders"
                    >

                </a>


                <!-- LOGOUT -->

                <a
                    href="logout.php"
                    class="login-btn"
                >
                    Logout
                </a>


            <?php else: ?>


                <!-- LOGIN -->

                <a
                    href="login.php"
                    class="nav-icon"
                    title="Login"
                >

                    <img
                        src="assets/image/acc.png"
                        alt="Login"
                    >

                </a>


            <?php endif; ?>


        </div>


    </div>

</header>

