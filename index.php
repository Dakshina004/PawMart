<?php 
 
$pageTitle = "PawMart - Your Pet's Favorite Store"; 
 
include "includes/header.php"; 
 
?> 

<main> 


<!-- Hero Section --> 
<section class="hero"> 

    <div class="container hero-content"> 

        <div class="hero-text"> 

            <span class="hero-tag"> 
                🐾 Everything for your best friend 
            </span> 

            <h1> 
                Happy Pets.<br> 
                <span>Happy Homes.</span> 
            </h1> 

            <p> 
                Discover quality food, toys, accessories and 
                everything your pet needs, all in one place. 
            </p> 

            <div class="hero-buttons"> 
                <a href="shop.php" class="btn btn-primary"> 
                    Shop Now → 
                </a> 
            </div> 

        </div> 

        <div class="hero-image"> 

            <div class="pet-circle"> 
                <img src="assets/image/kittu2.jpeg" alt="Cats"> 
            </div> 

        </div> 

    </div> 

</section> 


<!-- Categories --> 
<section class="categories"> 

    <div class="container"> 

        <div class="section-heading"> 

            <span>SHOP BY CATEGORY</span> 

            <h2> 
                Find Something Special 
            </h2> 

            <p> 
                Everything your pet needs to live a happy and healthy life. 
            </p> 

        </div> 


        <div class="category-grid"> 

            <a href="dogs.php" class="category-card"> 

                <div class="category-icon"> 
                    <img src="assets/image/doggy.jpg" alt="Dogs"> 
                </div> 

                <h3>Dogs</h3> 

                <p>Food, toys & accessories</p> 

            </a> 


            <a href="cats.php" class="category-card"> 

                <div class="category-icon"> 
                    <img src="assets/image/kitty.jpg" alt="Cats"> 
                </div> 

                <h3>Cats</h3> 

                <p>Food, litter & toys</p> 

            </a> 


            <a href="other-pets.php" class="category-card"> 

                <div class="category-icon"> 
                    <img src="assets/image/birdy.jpg" alt="Birdy"> 
                </div> 
                 
                <h3>Bird</h3> 

                <p>Food, cages & toys</p> 

            </a> 


            <a href="other-pets.php" class="category-card"> 

                <div class="category-icon"> 
                    <img src="assets/image/fish.jpg" alt="Fish"> 
                </div> 

                <h3>Fish</h3> 

                <p>Food & aquarium supplies</p> 

            </a> 

        </div> 

    </div> 

</section> 


<!-- Features --> 
<section class="features"> 

    <div class="container feature-grid"> 

        <div class="feature"> 

            <div class="feature-icon"> 
                <img src="assets/image/fast.png" alt="delivery"> 
            </div> 

            <div> 
                <h3>Fast Delivery</h3> 
                <p>Quick and reliable delivery.</p> 
            </div> 

        </div> 


        <div class="feature"> 

            <div class="feature-icon"> 
                <img src="assets/image/secure.jpg" alt="payment"> 
            </div> 

            <div> 
                <h3>Secure Payment</h3> 
                <p>Safe and secure checkout.</p> 
            </div> 

        </div> 


        <div class="feature"> 

            <div class="feature-icon"> 
                <img src="assets/image/pet_friendly.png" alt="pet friendly"> 
            </div> 

            <div> 
                <h3>Pet Approved</h3> 
                <p>Quality products for your pets.</p> 
            </div> 

        </div> 

    </div> 

</section> 
```

</main> 

<?php 
 
include "includes/footer.php"; 
 
?>
