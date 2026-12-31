
<?php

// =========================================
// START SESSION
// =========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// =========================================
// REDIRECT IF ALREADY LOGGED IN
// =========================================

if (isset($_SESSION["user_id"])) {

    // Admin
    if (isset($_SESSION["admin_id"])) {

        header("Location: admin/index.php");
        exit;
    }

    // Normal customer
    header("Location: index.php");
    exit;
}


// =========================================
// PREVENT LOGIN PAGE FROM BEING CACHED
// =========================================

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");


// =========================================
// PAGE SETTINGS
// =========================================

$pageTitle = "Login - PawMart";

include __DIR__ . "/config/database.php";

$error = "";


// =========================================
// LOGIN PROCESS
// =========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";


    // =====================================
    // VALIDATION
    // =====================================

    if ($email === "" || $password === "") {

        $error = "Please enter your email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {


        // =================================
        // FIND USER
        // =================================

        $sql = "
            SELECT
                id,
                name,
                email,
                password,
                is_admin
            FROM users
            WHERE email = ?
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "s",
            $email
        );

        $stmt->execute();

        $result = $stmt->get_result();


        // =================================
        // CHECK USER
        // =================================

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();


            // =================================
            // CHECK PASSWORD
            // =================================

            if (password_verify($password, $user["password"])) {


                // =================================
                // REGENERATE SESSION ID
                // =================================

                session_regenerate_id(true);


                // =================================
                // ADMIN LOGIN
                // =================================

                if ($user["is_admin"] == 1) {

                    $_SESSION["admin_id"] =
                        $user["id"];

                    $_SESSION["admin_name"] =
                        $user["name"];

                    $_SESSION["user_id"] =
                        $user["id"];

                    $_SESSION["user_name"] =
                        $user["name"];

                    $_SESSION["user_email"] =
                        $user["email"];


                    header(
                        "Location: admin/index.php"
                    );

                    exit;
                }


                // =================================
                // CUSTOMER LOGIN
                // =================================

                $_SESSION["user_id"] =
                    $user["id"];

                $_SESSION["user_name"] =
                    $user["name"];

                $_SESSION["user_email"] =
                    $user["email"];


                header(
                    "Location: index.php"
                );

                exit;


            } else {

                $error =
                    "Incorrect email or password.";
            }


        } else {

            $error =
                "Incorrect email or password.";
        }
    }
}


// =========================================
// INCLUDE HEADER
// =========================================

include __DIR__ . "/includes/header.php";

?>

<main>

    <section class="auth-section">

        <div class="auth-container">

            <div class="auth-box">


                <!-- =================================
                     LOGIN HEADING
                ================================== -->

                <div class="auth-heading">

                    <span>
                        WELCOME BACK TO PAWMART
                    </span>

                    <h1>
                        Login to Your Account
                    </h1>

                    <p>
                        Sign in to continue shopping
                        for your pets.
                    </p>

                </div>


                <!-- =================================
                     ERROR MESSAGE
                ================================== -->

                <?php if ($error !== ""): ?>

                    <div class="auth-error">

                        <?php
                        echo htmlspecialchars($error);
                        ?>

                    </div>

                <?php endif; ?>


                <!-- =================================
                     LOGIN FORM
                ================================== -->

                <form
                    method="POST"
                    action=""
                >


                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            value="<?php
                                echo htmlspecialchars(
                                    $email ?? ""
                                );
                            ?>"
                            required
                        >

                    </div>


                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                    </div>


                    <!-- LOGIN BUTTON -->

                    <button
                        type="submit"
                        class="auth-btn"
                    >
                        Login
                    </button>


                </form>


                <!-- =================================
                     REGISTER LINK
                ================================== -->

                <p class="auth-switch">

                    Don't have an account?

                    <a href="register.php">
                        Create Account
                    </a>

                </p>


            </div>

        </div>

    </section>

</main>


<?php

include __DIR__ . "/includes/footer.php";

?>

