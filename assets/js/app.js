
document.addEventListener("DOMContentLoaded", function () {

    console.log("PawMart loaded successfully!");


    // =========================================
    // FAVOURITES
    // =========================================

    const favouriteButtons =
        document.querySelectorAll(".favourite-btn");


    favouriteButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const productId = this.dataset.productId;


            fetch("add_favourite.php?product_id=" + productId)

                .then(response => response.text())

                .then(response => {

                    response = response.trim();


                    if (response === "added") {

                        this.classList.add("favourite-active");

                        this.textContent = "♥";

                        this.title = "Remove from favourites";

                    }

                    else if (response === "removed") {

                        this.classList.remove("favourite-active");

                        this.textContent = "♡";

                        this.title = "Add to favourites";

                    }

                    else if (response === "login_required") {

                        window.location.href = "login.php";

                    }

                    else {

                        console.log(
                            "Favourite response:",
                            response
                        );

                    }

                })

                .catch(error => {

                    console.error(
                        "Favourite error:",
                        error
                    );

                });

        });

    });



    // =========================================
    // CART
    // =========================================

    const cartButtons =
        document.querySelectorAll(".add-cart-btn");


    cartButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const productId =
                this.dataset.productId;


            // Make sure product ID exists

            if (!productId) {

                console.error(
                    "Product ID is missing."
                );

                return;

            }


            fetch(
                "add_cart.php?product_id=" +
                encodeURIComponent(productId)
            )

                .then(response => response.text())

                .then(response => {

                    response = response.trim();

                    console.log(
                        "Cart response:",
                        response
                    );


                    if (response === "added") {

                        alert(
                            "Product added to cart! 🛒"
                        );

                    }

                    else if (
                        response === "login_required"
                    ) {

                        window.location.href =
                            "login.php";

                    }

                    else if (
                        response === "out_of_stock"
                    ) {

                        alert(
                            "This product is out of stock."
                        );

                    }

                    else if (
                        response === "stock_limit"
                    ) {

                        alert(
                            "You cannot add more than the available stock."
                        );

                    }

                    else if (
                        response === "error"
                    ) {

                        alert(
                            "Unable to add this product to cart."
                        );

                    }

                    else {

                        alert(
                            "Cart response: " +
                            response
                        );

                    }

                })

                .catch(error => {

                    console.error(
                        "Cart error:",
                        error
                    );

                    alert(
                        "Unable to connect to the cart."
                    );

                });

        });

    });

});

// =========================================
// PRODUCT DETAILS CART
// =========================================

function addToCart(productId, quantity) {

    quantity = parseInt(quantity);

    if (!productId || !quantity || quantity < 1) {
        alert("Please select a valid quantity.");
        return;
    }

    fetch(
        "add_cart.php?product_id=" +
        encodeURIComponent(productId) +
        "&quantity=" +
        encodeURIComponent(quantity)
    )

    .then(response => response.text())

    .then(response => {

        response = response.trim();

        console.log("Cart response:", response);

        if (response === "added") {

            alert("Product added to cart! 🛒");

        }

        else if (response === "login_required") {

            window.location.href = "login.php";

        }

        else if (response === "out_of_stock") {

            alert("This product is out of stock.");

        }

        else if (response === "stock_limit") {

            alert("You cannot add more than the available stock.");

        }

        else {

            alert("Unable to add this product to cart.");

        }

    })

    .catch(error => {

        console.error("Cart error:", error);

        alert("Unable to connect to the cart.");

    });

}