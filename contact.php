<?php

$pageTitle = "Contact Us - PawMart";

include __DIR__ . "/config/database.php";

$error = "";
$success = "";


/* =========================================
   SHOW SUCCESS MESSAGE AFTER REDIRECT
========================================= */

if (isset($_GET["sent"]) && $_GET["sent"] === "success") {

    $success = "Thank you! Your message has been sent successfully.";

}


/* =========================================
   FORM SUBMISSION
========================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");


    /* =========================================
       VALIDATION
    ========================================= */

    if ($name === "" || $email === "" || $subject === "" || $message === "") {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {


        /* =========================================
           INSERT MESSAGE
        ========================================= */

        $sql = "
            INSERT INTO contact_messages
            (name, email, subject, message)
            VALUES (?, ?, ?, ?)
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssss",
            $name,
            $email,
            $subject,
            $message
        );


        if ($stmt->execute()) {

            /*
             * Redirect after successful submission.
             * This prevents the same message from being
             * submitted again when the page is refreshed.
             */

            header("Location: contact.php?sent=success");
            exit;

        } else {

            $error = "Something went wrong. Please try again.";

        }

    }

}


include __DIR__ . "/includes/header.php";

?>


<main>


    <!-- =========================================
         CONTACT HERO
    ========================================== -->

    <section class="contact-hero">

        <div class="container">

            <span>GET IN TOUCH</span>

            <h1>We'd Love to Hear From You</h1>

            <p>
                Have a question about our products or your order?
                Send us a message and we'll get back to you.
            </p>

        </div>

    </section>


    <!-- =========================================
         CONTACT SECTION
    ========================================== -->

    <section class="contact-section">

        <div class="container">

            <div class="contact-grid">


                <!-- =========================================
                     CONTACT INFORMATION
                ========================================== -->

                <div class="contact-info">

                    <span class="contact-tag">
                        CONTACT PAWMART
                    </span>

                    <h2>Let's Talk</h2>

                    <p>
                        We're here to help you with any questions,
                        suggestions or concerns you may have.
                    </p>


                    <div class="contact-detail">

                        <div class="contact-icon">

                            <img
                                src="assets/image/email.jpg"
                                alt="Email"
                            >

                        </div>

                        <div>

                            <h3>Email</h3>

                            <p>
                                support@pawmart.com
                            </p>

                        </div>

                    </div>


                    <div class="contact-detail">

                        <div class="contact-icon">

                            <img
                                src="assets/image/phone.png"
                                alt="Phone"
                            >

                        </div>

                        <div>

                            <h3>Phone</h3>

                            <p>
                                +977 98XXXXXXXX
                            </p>

                        </div>

                    </div>


                    <div class="contact-detail">

                        <div class="contact-icon">

                            <img
                                src="assets/image/location.png"
                                alt="Location"
                            >

                        </div>

                        <div>

                            <h3>Location</h3>

                            <p>
                                Kathmandu, Nepal
                            </p>

                        </div>

                    </div>

                </div>


                <!-- =========================================
                     CONTACT FORM
                ========================================== -->

                <div class="contact-form-box">


                    <!-- ERROR MESSAGE -->

                    <?php if ($error !== ""): ?>

                        <div class="auth-error">

                            <?php echo htmlspecialchars($error); ?>

                        </div>

                    <?php endif; ?>


                    <!-- SUCCESS MESSAGE -->

                    <?php if ($success !== ""): ?>

                        <div class="auth-success">

                            <?php echo htmlspecialchars($success); ?>

                        </div>

                    <?php endif; ?>


                    <form method="POST" action="contact.php">


                        <!-- NAME -->

                        <div class="form-group">

                            <label for="name">
                                Your Name
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Enter your name"
                                value="<?php echo htmlspecialchars($name ?? ''); ?>"
                                required
                            >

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
                                placeholder="Enter your email"
                                value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                required
                            >

                        </div>


                        <!-- SUBJECT -->

                        <div class="form-group">

                            <label for="subject">
                                Subject
                            </label>

                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                placeholder="What is your message about?"
                                value="<?php echo htmlspecialchars($subject ?? ''); ?>"
                                required
                            >

                        </div>


                        <!-- MESSAGE -->

                        <div class="form-group">

                            <label for="message">
                                Message
                            </label>

                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                placeholder="Write your message here..."
                                required
                            ><?php echo htmlspecialchars($message ?? ''); ?></textarea>

                        </div>


                        <!-- SUBMIT BUTTON -->

                        <button
                            type="submit"
                            class="auth-btn"
                        >
                            Send Message
                        </button>


                    </form>

                </div>

            </div>

        </div>

    </section>

</main>


<?php

include __DIR__ . "/includes/footer.php";

?>