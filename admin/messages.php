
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
// DELETE MESSAGE
// =========================================

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    &&
    isset($_POST["delete_message"])
) {

    $messageId = filter_input(
        INPUT_POST,
        "message_id",
        FILTER_VALIDATE_INT
    );


    if (!$messageId || $messageId <= 0) {

        $error = "Invalid message.";

    } else {


        $sql = "
            DELETE FROM contact_messages
            WHERE id = ?
        ";


        $stmt = $conn->prepare($sql);


        if ($stmt) {

            $stmt->bind_param(
                "i",
                $messageId
            );


            if ($stmt->execute()) {

                $success =
                    "Message deleted successfully.";

            } else {

                $error =
                    "Unable to delete message.";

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
// GET MESSAGES
// =========================================

if ($search !== "") {

    $sql = "
        SELECT
            id,
            name,
            email,
            subject,
            message,
            created_at
        FROM contact_messages
        WHERE
            name LIKE ?
            OR email LIKE ?
            OR subject LIKE ?
            OR message LIKE ?
        ORDER BY id DESC
    ";


    $stmt = $conn->prepare($sql);


    $searchTerm =
        "%" . $search . "%";


    $stmt->bind_param(
        "ssss",
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    );


    $stmt->execute();


    $result =
        $stmt->get_result();

} else {


    $sql = "
        SELECT
            id,
            name,
            email,
            subject,
            message,
            created_at
        FROM contact_messages
        ORDER BY id DESC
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
        Contact Messages - PawMart
    </title>


    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >


    <style>

        .admin-page {

            padding: 50px 0;

        }


        /* HEADER */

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


        /* SEARCH */

        .message-search {

            display: flex;

            gap: 10px;

            margin-bottom: 25px;

        }


        .message-search input {

            flex: 1;

            padding: 12px 15px;

            border: 1px solid #ddd;

            border-radius: 7px;

            font-family: inherit;

            font-size: 14px;

        }


        .message-search input:focus {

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


        .search-btn:hover {

            opacity: 0.9;

        }


        .clear-search {

            padding: 12px 18px;

            border-radius: 7px;

            background: #f5f5f5;

            color: #555;

            text-decoration: none;

        }


        /* MESSAGE CARDS */

        .messages-grid {

            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 20px;

        }


        .message-card {

            background: white;

            padding: 25px;

            border-radius: 12px;

            box-shadow:
                0 5px 20px
                rgba(0, 0, 0, 0.06);

        }


        .message-top {

            display: flex;

            justify-content: space-between;

            align-items: flex-start;

            gap: 15px;

            margin-bottom: 18px;

        }


        .message-number {

            font-size: 12px;

            color: #999;

            margin-bottom: 5px;

        }


        .message-name {

            font-size: 18px;

            font-weight: 600;

            color: #333;

        }


        .message-email {

            margin-top: 4px;

            font-size: 13px;

            color: #777;

            word-break: break-word;

        }


        .message-date {

            font-size: 12px;

            color: #999;

            white-space: nowrap;

        }


        .message-subject {

            font-size: 16px;

            font-weight: 600;

            margin-bottom: 10px;

            color: #333;

        }


        .message-content {

            padding: 15px;

            background: #fafafa;

            border-radius: 8px;

            color: #666;

            font-size: 14px;

            line-height: 1.7;

            white-space: pre-wrap;

            word-break: break-word;

            margin-bottom: 20px;

        }


        .message-actions {

            display: flex;

            justify-content: flex-end;

        }


        .delete-btn {

            border: none;

            padding: 8px 14px;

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

        .empty-messages {

            padding: 60px 20px;

            text-align: center;

            background: white;

            border-radius: 12px;

            box-shadow:
                0 5px 20px
                rgba(0, 0, 0, 0.06);

        }


        .empty-message-icon {

            font-size: 50px;

            margin-bottom: 15px;

        }


        /* RESPONSIVE */

        @media (max-width: 800px) {

            .messages-grid {

                grid-template-columns: 1fr;

            }

        }


        @media (max-width: 600px) {

            .admin-header {

                align-items: flex-start;

                gap: 20px;

            }


            .message-search {

                flex-wrap: wrap;

            }


            .message-search input {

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
                        Contact Messages
                    </h1>


                    <p>
                        View messages sent by PawMart customers.
                    </p>

                </div>


                <a
                    href="index.php"
                    class="admin-back"
                >
                    ← Back to Dashboard
                </a>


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
                class="message-search"
            >


                <input
                    type="text"
                    name="search"
                    placeholder="Search by name, email, subject or message..."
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
                        href="messages.php"
                        class="clear-search"
                    >
                        Clear
                    </a>

                <?php endif; ?>


            </form>


            <!-- MESSAGES -->

            <?php if (
                $result &&
                $result->num_rows > 0
            ): ?>


                <div class="messages-grid">


                    <?php while (
                        $message =
                        $result->fetch_assoc()
                    ): ?>


                        <div class="message-card">


                            <!-- TOP -->

                            <div class="message-top">


                                <div>


                                    <div
                                        class="message-number"
                                    >

                                        Message #

                                        <?php
                                        echo $message["id"];
                                        ?>

                                    </div>


                                    <div
                                        class="message-name"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $message["name"]
                                        );
                                        ?>

                                    </div>


                                    <div
                                        class="message-email"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $message["email"]
                                        );
                                        ?>

                                    </div>


                                </div>


                                <div
                                    class="message-date"
                                >

                                    <?php

                                    echo date(
                                        "d M Y",
                                        strtotime(
                                            $message["created_at"]
                                        )
                                    );

                                    ?>

                                </div>


                            </div>


                            <!-- SUBJECT -->

                            <div
                                class="message-subject"
                            >

                                <?php
                                echo htmlspecialchars(
                                    $message["subject"]
                                );
                                ?>

                            </div>


                            <!-- MESSAGE -->

                            <div
                                class="message-content"
                            >

                                <?php
                                echo htmlspecialchars(
                                    $message["message"]
                                );
                                ?>

                            </div>


                            <!-- DELETE -->

                            <div
                                class="message-actions"
                            >


                                <form
                                    method="POST"
                                    onsubmit="
                                        return confirm(
                                            'Are you sure you want to delete this message?'
                                        );
                                    "
                                >


                                    <input
                                        type="hidden"
                                        name="message_id"
                                        value="<?php
                                            echo $message["id"];
                                        ?>"
                                    >


                                    <button
                                        type="submit"
                                        name="delete_message"
                                        class="delete-btn"
                                    >
                                        Delete Message
                                    </button>


                                </form>


                            </div>


                        </div>


                    <?php endwhile; ?>


                </div>


            <?php else: ?>


                <div
                    class="empty-messages"
                >


                    <div
                        class="empty-message-icon"
                    >
                        💬
                    </div>


                    <h2>
                        No Messages Found
                    </h2>


                    <p>

                        <?php if ($search !== ""): ?>

                            No message matches
                            "<?php
                            echo htmlspecialchars($search);
                            ?>".

                        <?php else: ?>

                            Customer messages will appear here.

                        <?php endif; ?>

                    </p>


                </div>


            <?php endif; ?>


        </div>

    </section>

</main>


</body>

</html>

