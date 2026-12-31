
<?php

session_start();

$pageTitle = "Checkout - PawMart";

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
// GET CART PRODUCTS
// =========================================

$sql = "
    SELECT
        cart.id AS cart_id,
        cart.quantity,
        products.id AS product_id,
        products.name,
        products.price,
        products.image,
        products.stock
    FROM cart
    INNER JOIN products
        ON cart.product_id = products.id
    WHERE cart.user_id = ?
    ORDER BY cart.id DESC
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $userId
);

$stmt->execute();

$result = $stmt->get_result();


// =========================================
// CHECK EMPTY CART
// =========================================

if ($result->num_rows === 0) {

    header("Location: cart.php");
    exit;

}


// =========================================
// CALCULATE TOTAL
// =========================================

$total = 0;

$cartItems = [];


while ($item = $result->fetch_assoc()) {

    $quantity = (int) $item["quantity"];

    $price = (float) $item["price"];

    $stock = (int) $item["stock"];


    // Minimum quantity

    if ($quantity < 1) {

        $quantity = 1;

    }


    // Maximum available stock

    if ($quantity > $stock) {

        $quantity = $stock;

    }


    $subtotal =
        $price * $quantity;


    $total += $subtotal;


    $item["quantity"] =
        $quantity;

    $item["subtotal"] =
        $subtotal;


    $cartItems[] =
        $item;

}


// =========================================
// HEADER
// =========================================

include __DIR__ . "/includes/header.php";

?>


<main>


    <!-- =========================================
         CHECKOUT HEADER
    ========================================== -->

    <section class="shop-header">

        <div class="container">

            <span>
                PAWMART CHECKOUT
            </span>

            <h1>
                Checkout
            </h1>

            <p>
                Complete your details to place your order.
            </p>

        </div>

    </section>


    <!-- =========================================
         CHECKOUT SECTION
    ========================================== -->

    <section class="checkout-section">

        <div class="container">

            <div class="checkout-layout">


                <!-- =================================
                     CUSTOMER INFORMATION
                ================================== -->

                <div class="checkout-form-box">

                    <h2>
                        Delivery Information
                    </h2>


                    <form
                        action="place_order.php"
                        method="POST"
                        id="checkoutForm"
                        novalidate
                    >


                        <!-- FULL NAME -->

                        <div class="form-group">

                            <label for="full_name">
                                Full Name
                            </label>

                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                placeholder="Enter your full name"
                                maxlength="50"
                                autocomplete="name"
                            >

                            <small
                                id="name-error"
                                class="form-error"
                            ></small>

                        </div>


                        <!-- PHONE -->

                        <div class="form-group">

                            <label for="phone">
                                Phone Number
                            </label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                placeholder="Enter 10-digit mobile number"
                                maxlength="10"
                                inputmode="numeric"
                                autocomplete="tel"
                            >

                            <small
                                id="phone-error"
                                class="form-error"
                            ></small>

                        </div>


                        <!-- EMAIL -->

                        <div class="form-group">

                            <label for="email">
                                Email Address
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Enter your email address"
                                maxlength="100"
                                autocomplete="email"
                            >

                            <small
                                id="email-error"
                                class="form-error"
                            ></small>

                        </div>


                        <!-- ADDRESS -->

                        <div class="form-group">

                            <label for="address">
                                Delivery Address
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="4"
                                maxlength="200"
                                placeholder="Enter your complete delivery address"
                                autocomplete="street-address"
                            ></textarea>

                            <small
                                id="address-error"
                                class="form-error"
                            ></small>

                        </div>


                        <!-- CITY -->

                        <div class="form-group">

                            <label for="city">
                                City
                            </label>

                            <input
                                type="text"
                                id="city"
                                name="city"
                                placeholder="Enter your city"
                                maxlength="50"
                                autocomplete="address-level2"
                            >

                            <small
                                id="city-error"
                                class="form-error"
                            ></small>

                        </div>


                        <!-- PAYMENT METHOD -->

                        <div class="form-group">

                            <label for="payment_method">
                                Payment Method
                            </label>

                            
<select
    id="payment_method"
    name="payment_method"
    required
>

    <option value="" selected hidden>
        Select payment method
    </option>

    <option value="Cash on Delivery">
        Cash on Delivery
    </option>

    <option value="eSewa">
        eSewa
    </option>



</select>


                                 

                            <small
                                id="payment-error"
                                class="form-error"
                            ></small>

                        </div>


                        <!-- PLACE ORDER -->

                        <button
                            type="submit"
                            class="checkout-btn place-order-btn"
                        >
                            Place Order
                        </button>


                    </form>

                </div>


                <!-- =================================
                     ORDER SUMMARY
                ================================== -->

                <div class="checkout-summary">

                    <h2>
                        Your Order
                    </h2>


                    <?php foreach ($cartItems as $item): ?>


                        <div class="checkout-product">


                            <!-- PRODUCT IMAGE -->

                            <div class="checkout-product-image">

                                <img
                                    src="assets/image/<?php echo htmlspecialchars($item["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($item["name"]); ?>"
                                >

                            </div>


                            <!-- PRODUCT INFO -->

                            <div class="checkout-product-info">

                                <h3>

                                    <?php
                                    echo htmlspecialchars(
                                        $item["name"]
                                    );
                                    ?>

                                </h3>

                                <span>

                                    Qty:
                                    <?php
                                    echo $item["quantity"];
                                    ?>

                                </span>

                            </div>


                            <!-- SUBTOTAL -->

                            <strong>

                                Rs.
                                <?php
                                echo number_format(
                                    $item["subtotal"],
                                    2
                                );
                                ?>

                            </strong>


                        </div>


                    <?php endforeach; ?>


                    <!-- TOTAL -->

                    <div class="checkout-total">

                        <span>
                            Total
                        </span>

                        <strong>

                            Rs.
                            <?php
                            echo number_format(
                                $total,
                                2
                            );
                            ?>

                        </strong>

                    </div>


                </div>


            </div>

        </div>

    </section>

</main>


<!-- =========================================
     CHECKOUT VALIDATION
========================================= -->

<script>


const checkoutForm =
    document.getElementById(
        "checkoutForm"
    );


const nameInput =
    document.getElementById(
        "full_name"
    );


const phoneInput =
    document.getElementById(
        "phone"
    );


const emailInput =
    document.getElementById(
        "email"
    );


const addressInput =
    document.getElementById(
        "address"
    );


const cityInput =
    document.getElementById(
        "city"
    );


const paymentInput =
    document.getElementById(
        "payment_method"
    );


const nameError =
    document.getElementById(
        "name-error"
    );


const phoneError =
    document.getElementById(
        "phone-error"
    );


const emailError =
    document.getElementById(
        "email-error"
    );


const addressError =
    document.getElementById(
        "address-error"
    );


const cityError =
    document.getElementById(
        "city-error"
    );


const paymentError =
    document.getElementById(
        "payment-error"
    );


// =========================================
// NAME VALIDATION
// =========================================

function validateName() {

    const name =
        nameInput.value.trim();


    const namePattern =
        /^[A-Za-z ]+$/;


    if (name === "") {

        nameError.textContent =
            "Name is required.";

        nameError.className =
            "form-error invalid";

        return false;

    }


    if (
        name.length < 2 ||
        !namePattern.test(name)
    ) {

        nameError.textContent =
            "Invalid name. Use letters and spaces only.";

        nameError.className =
            "form-error invalid";

        return false;

    }


    nameError.textContent = "";

    nameError.className =
        "form-error";

    return true;

}


// =========================================
// PHONE VALIDATION
// =========================================

function validatePhone() {

    const phone =
        phoneInput.value.trim();


    const phonePattern =
        /^(97|98)[0-9]{8}$/;


    if (phone === "") {

        phoneError.textContent =
            "Phone number is required.";

        phoneError.className =
            "form-error invalid";

        return false;

    }


    if (!phonePattern.test(phone)) {

        phoneError.textContent =
            "Invalid phone number. Must be 10 digits and start with 97 or 98.";

        phoneError.className =
            "form-error invalid";

        return false;

    }


    phoneError.textContent = "";

    phoneError.className =
        "form-error";

    return true;

}


// =========================================
// EMAIL VALIDATION
// =========================================

function validateEmail() {

    const email =
        emailInput.value.trim();


    const emailPattern =
        /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;


    if (email === "") {

        emailError.textContent =
            "Email address is required.";

        emailError.className =
            "form-error invalid";

        return false;

    }


    if (!emailPattern.test(email)) {

        emailError.textContent =
            "Invalid email address.";

        emailError.className =
            "form-error invalid";

        return false;

    }


    emailError.textContent = "";

    emailError.className =
        "form-error";

    return true;

}


// =========================================
// ADDRESS VALIDATION
// =========================================

function validateAddress() {

    const address =
        addressInput.value.trim();


    if (address === "") {

        addressError.textContent =
            "Delivery address is required.";

        addressError.className =
            "form-error invalid";

        return false;

    }


    if (address.length < 5) {

        addressError.textContent =
            "Address must contain at least 5 characters.";

        addressError.className =
            "form-error invalid";

        return false;

    }


    addressError.textContent = "";

    addressError.className =
        "form-error";

    return true;

}


// =========================================
// CITY VALIDATION
// =========================================

function validateCity() {

    const city =
        cityInput.value.trim();


    const cityPattern =
        /^[A-Za-z ]+$/;


    if (city === "") {

        cityError.textContent =
            "City is required.";

        cityError.className =
            "form-error invalid";

        return false;

    }


    if (
        city.length < 2 ||
        !cityPattern.test(city)
    ) {

        cityError.textContent =
            "Invalid city. Use letters and spaces only.";

        cityError.className =
            "form-error invalid";

        return false;

    }


    cityError.textContent = "";

    cityError.className =
        "form-error";

    return true;

}


// =========================================
// PAYMENT VALIDATION
// =========================================

function validatePayment() {

    if (
        paymentInput.value === ""
    ) {

        paymentError.textContent =
            "Please select a payment method.";

        paymentError.className =
            "form-error invalid";

        return false;

    }


    paymentError.textContent = "";

    paymentError.className =
        "form-error";

    return true;

}


// =========================================
// VALIDATE WHEN USER LEAVES FIELD
// =========================================

nameInput.addEventListener(
    "blur",
    validateName
);


phoneInput.addEventListener(
    "blur",
    validatePhone
);


emailInput.addEventListener(
    "blur",
    validateEmail
);


addressInput.addEventListener(
    "blur",
    validateAddress
);


cityInput.addEventListener(
    "blur",
    validateCity
);


paymentInput.addEventListener(
    "change",
    validatePayment
);


// =========================================
// FORM SUBMISSION
// =========================================

checkoutForm.addEventListener(
    "submit",
    function(event) {


        const validName =
            validateName();


        const validPhone =
            validatePhone();


        const validEmail =
            validateEmail();


        const validAddress =
            validateAddress();


        const validCity =
            validateCity();


        const validPayment =
            validatePayment();


        if (
            !validName ||
            !validPhone ||
            !validEmail ||
            !validAddress ||
            !validCity ||
            !validPayment
        ) {

            event.preventDefault();

            return;

        }

        
    

    }

);

</script>


<?php

include __DIR__ . "/includes/footer.php";

?>

