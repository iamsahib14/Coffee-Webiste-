<?php
// session_start();
$insert = false;
if(isset($_POST["name"])){
$server = "localhost";
$username = "root";
$password = "";
$db = "coffee";

$conn = mysqli_connect($server , $username ,$password ,$db);

if(!$conn){
    die("connection to the database failed due to".mysqli_connect_error());
}
 else{
    // echo "connection successfully";
}

 $name = $_POST["name"];
 $email = $_POST["email"];
 $message = $_POST["message"];

$sql = "INSERT into `details`(`name` , `email` , `message`) VALUES ('$name' ,'$email' ,'$message')";
// echo $sql; 

if($conn->query($sql) == true){
    $insert = true;
    // header("Location: index.php");
    // echo "inserted successfully";
} 
else{
    echo "error:$sql <br> $conn->error";
}

$conn->close();
};

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Coffee Shop | Fresh Coffee & Desserts</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>

<body>
<?php
                 if($insert == true){
                // echo "<p class='submit-msg'>Thanks for Submitted.</p>";
                echo "<div class='alert alert-info' role='alert'>
                        Thanks For Submitting Response!
                      </div>";
            } 
              ?>

    <!-- creating navbar  -->
    <header>
        <nav class="navbar section-content">
            <a href="#" class="nav-logo">
                <h2 class="logo-text">Coffee</h2>
            </a>
            <ul class="nav-menu">
                <button id="menu-close-button">
                    <i class="fas fa-times"></i>
                </button>

                <!-- <button id="menu-close-button" class="fas fa-times"></button> -->
                <li class="nav">
                    <a href="index.html" class="nav-link">Home</a>
                </li>
                <li class="nav">
                    <a href="about.html" class="nav-link">About</a>
                </li>
                <li class="nav">
                    <a href="menu.html" class="nav-link">Menu</a>
                </li>
                <li class="nav">
                    <a href="testimonials.html" class="nav-link">Testimonials</a>
                </li>
                <li class="nav">
                    <a href="gallery.html" class="nav-link">Gallery</a>
                </li>
                <li class="nav">
                    <a href="contact.html" class="nav-link">Contact</a>
                </li>
            </ul>
            <button id="menu-open-button">
                <i class="fas fa-bars"></i>
            </button>

            <!-- <button id="menu-open-button" class="fas fa-bars"></button> -->
        </nav>
    </header>

    <main>
        <section class="hero-section">
            <div class="section-content">
                <div class="hero-details">
                    <h1 class="title">Best Coffee</h1>
                    <!-- <h2 class="title">Best Coffee</h2> -->
                    <h3 class="subtitle">Make your day great with our special coffee!</h3>
                    <p class="description">Welcome to our Coffee Paradise , where every bean tells a story and every cup
                        sparks joy.</p>
                    <br>
                    <div class="buttons">
                        <a href="#" class="button order-now ">Order Now</a>
                        <a href="#" class="button contact-us ">Contact us</a>
                    </div>
                </div>
                <div class="hero-image-wrapper">
                    <img src="images/coffee-hero-section.png" alt="Hero" class="hero-image">
                </div>
            </div>
        </section>

        <!-- about section -->
        <section class="about-section">
            <div class="section-content">
                <div class="about-image-wrapper">
                    <img src="images/about-image.jpg" alt="" class="about-image">
                </div>
                <div class="about-details">
                    <h2 class="section-title">About us</h2>
                    <p class="text">
                        Our coffee is thoughtfully sourced, expertly roasted, and brewed to bring out its natural
                        character. We work closely with trusted growers to ensure quality, sustainability, and freshness
                        in every cup. Passion, precision, and respect for the craft drive everything we do—because
                        exceptional coffee deserves nothing less.
                    </p>
                    <div class="social-link-list">
                        <a href="" class="social-link"><i class="fa-brands fa-facebook"></i></a>
                        <a href="" class="social-link"><i class="fa-brands fa-instagram"></i></a>
                        <a href="" class="social-link"><i class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- menu section -->
        <section class="menu-section">
            <h2 class="section-title">Our Menu</h2>
            <div class="section-content">
                <ul class="menu-list">
                    <li class="menu-item">
                        <img src="images/hot-beverages.png" alt="hot beavrages" class="menu-image">
                        <h3 class="name">Hot beavrages</h3>
                        <p class="text">Wide range of steaming hot coffee to make you fresh and light .</p>
                    </li>
                    <li class="menu-item">
                        <img src="images/cold-beverages.png" alt="cold beavrages" class="menu-image">
                        <h3 class="name">Cold beavrages</h3>
                        <p class="text">Creamy and froty cold coffee to make you cool .</p>
                    </li>
                    <li class="menu-item">
                        <img src="images/refreshment.png" alt="refreshment beavrages" class="menu-image">
                        <h3 class="name">Refreshment beavrages</h3>
                        <p class="text">Fruits and icy refreshing drinks to make feel refresh .</p>
                    </li>
                    <li class="menu-item">
                        <img src="images/special-combo.png" alt="special-combo" class="menu-image">
                        <h3 class="name">Special Combo</h3>
                        <p class="text">Your favourite eating and drinking combination.</p>
                    </li>
                    <li class="menu-item">
                        <img src="images/desserts.png" alt="desserts" class="menu-image">
                        <h3 class="name">Desserts</h3>
                        <p class="text">Statiate your plate and take you on a culinary treat.</p>
                    </li>
                    <li class="menu-item">
                        <img src="images/burger-frenchfries.png" alt="burger-frenchfries" class="menu-image">
                        <h3 class="name">Burger-frenchfries</h3>
                        <p class="text">Quick bites to statisfy your small size hunger .</p>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Testimonials section -->
        <!-- <section class="testimonials-section">

                <h2 class="section-title">Testimonials</h2>
            
                <div class="section-content">
                    <div class="slider-container swiper">
                        <div class="slider-wrapper">
                            <ul class="testimonials-list swiper-wrapper">
                                <li class="testimonial swiper-slide">
                                    <img src="images/user-1.jpg" alt="User1" class="user-image">
                                    <h3 class="name">Sarah Johnson</h3>
                                    <i class="feedback">"Loved the French roast . perfectly balanced and rich . will order
                                        again!"</i>
                                </li>
                                <li class="testimonial swiper-slide">
                                    <img src="images/user-2.jpg" alt="User2" class="user-image">
                                    <h3 class="name">Jameson</h3>
                                    <i class="feedback">"Great espresso blend!"</i>
                                </li>
                                <li class="testimonial swiper-slide">
                                    <img src="images/user-3.jpg" alt="User3" class="user-image">
                                    <h3 class="name">Michahel</h3>
                                    <i class="feedback">"Fantastic Mocha Flavour."</i>
                                </li>
                                <li class="testimonial swiper-slide">
                                    <img src="images/user-4.jpg" alt="User4" class="user-image">
                                    <h3 class="name">John</h3>
                                    <i class="feedback">"Excellent Quality . fresh beans and quick delivery!"</i>
                                </li>
                                <li class="testimonial swiper-slide">
                                    <img src="images/user-5.jpg" alt="User5" class="user-image">
                                    <h3 class="name">Sahib Singh</h3>
                                    <i class="feedback">"Great and different taste as compared to another brands!"</i>
                                </li>
                            </ul>
                            <div class="swiper-pagination"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                        </div>
                    </div>
                </div> 

            </section> -->

        <section class="testimonials-section">
            <h2 class="section-title">Testimonials</h2>

            <div class="section-content">
                <div class="slider-container swiper">

                    <ul class="testimonials-list swiper-wrapper">
                        <li class="testimonial swiper-slide">
                            <img src="images/user-1.jpg" class="user-image">
                            <h3 class="name">Sarah Johnson</h3>
                            <i class="feedback">"Loved the French roast."</i>
                        </li>

                        <li class="testimonial swiper-slide">
                            <img src="images/user-2.jpg" class="user-image">
                            <h3 class="name">Jameson</h3>
                            <i class="feedback">"Great espresso blend!"</i>
                        </li>

                        <li class="testimonial swiper-slide">
                            <img src="images/user-3.jpg" class="user-image">
                            <h3 class="name">Michael</h3>
                            <i class="feedback">"Fantastic Mocha flavour."</i>
                        </li>
                        <li class="testimonial swiper-slide">
                            <img src="images/user-4.jpg" alt="User4" class="user-image">
                            <h3 class="name">John</h3>
                            <i class="feedback">"Excellent Quality . fresh beans and quick delivery!"</i>
                        </li>
                        <li class="testimonial swiper-slide">
                            <img src="images/user-5.jpg" alt="User5" class="user-image">
                            <h3 class="name">Sahib Singh</h3>
                            <i class="feedback">"Great and different taste as compared to another brands!"</i>
                        </li>
                    </ul>

                    <!-- Controls must be direct children -->
                    <div class="swiper-pagination"></div>
                    <div class="swiper-slider-button swiper-button-prev"></div>
                    <div class=" swiper-slider-button swiper-button-next"></div>

                </div>
            </div>
        </section>

        <!-- gallery section -->
        <section class="gallery-section">
            <h2 class="section-title">
                Gallery
            </h2>
            <div class="section-content">
                <ul class="gallery-list">
                    <!-- <li class="gallery-item">
                        <img src="images/gallery-1.jpg" alt="Gallery" class="gallery-image">
                    </li> -->
                    <li class="gallery-item">
                        <img src="images/gallery-1.jpg" alt="Coffee gallery image" class="gallery-image" loading="lazy">
                    </li>
                    <li class="gallery-item">
                        <img src="images/gallery-2.jpg" alt="Coffee gallery image" class="gallery-image" loading="lazy">
                    </li>
                    <li class="gallery-item">
                        <img src="images/gallery-3.jpg" alt="Coffee gallery image" class="gallery-image" loading="lazy">
                    </li>
                    <li class="gallery-item">
                        <img src="images/gallery-4.jpg" alt="Coffee gallery image" class="gallery-image" loading="lazy">
                    </li>
                    <li class="gallery-item">
                        <img src="images/gallery-5.jpg" alt="Coffee gallery image" class="gallery-image" loading="lazy">
                    </li>
                    <li class="gallery-item">
                        <img src="images/gallery-6.jpg" alt="Coffee gallery image" class="gallery-image" loading="lazy">
                    </li>


                    <!-- <li class="gallery-item">
                        <img src="images/gallery-2.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="images/gallery-3.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="images/gallery-4.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="images/gallery-5.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="images/gallery-6.jpg" alt="Gallery" class="gallery-image">
                    </li> -->

                </ul>
            </div>
        </section>

        <!-- contact section -->
        <div class="contact-section">
            <h2 class="section-title">Contact us</h2>
            
            <!-- if($insert == true){
                // echo "<p class='submit-msg'>Thanks for Submitted.</p>";
                echo "<div class='alert alert-info' role='alert'>
                        Thanks For Submitting Response!
                      </div>";
            } -->
        
            <!-- <?php
                if (isset($_SESSION['success'])) {
                 echo "<div class='alert alert-success text-center' role='alert'>
                    Thanks for submitting your response!
                 </div>";
                 unset($_SESSION['success']); // remove after showing once
                 }
                 ?> -->


            <div class="section-content">
                <ul class="content-info-list">
                    <li class="contact-info">
                        <i class="fa-solid fa-location-crosshairs"></i>
                        <p>123 Campsite avenue , denmark</p>
                    </li>
                    <li class="contact-info">
                        <i class="fa-regular fa-envelope"></i>
                        <p>info@coffeeshopwebsite.com</p>
                    </li>
                    <li class="contact-info">
                        <i class="fa-solid fa-phone"></i>
                        <p>(123) - 456789</p>
                    </li>
                    <li class="contact-info">
                        <i class="fa-regular fa-clock"></i>
                        <p>Monday to Saturday 24/7</p>
                    </li>
                    <li class="contact-info">
                        <i class="fa-regular fa-clock"></i>
                        <p>Sunday : closed</p>
                    </li>
                    <li class="contact-info">
                        <i class="fa-solid fa-globe"></i>
                        <p>www.sahibcodding.com</p>
                    </li>
                </ul>

                <form action="index.php" method = "post" class="contact-form">
                    <input type="text" name="name" placeholder="Your name" class="form-input" required>
                    <input type="email" name ="email" placeholder="Your Email" class="form-input" required>
                    <textarea class="form-input" name ="message" placeholder="your message" required></textarea>
                    <button type="submit" class="submit-button">Submit</button>

                </form>
            </div>
        </div>
 
        <!-- footer -->

        <footer class="footer-section">
            <div class="section-content">
                <p class="copyright-text">@ 2024 coffee shop</p>
                <div class="social-link-list">
                    <a href="" class="social-link"><i class="fa-brands fa-facebook"></i></a>
                    <a href="" class="social-link"><i class="fa-brands fa-instagram"></i></a>
                    <a href="" class="social-link"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
                <p class="policy-text">
                    <a href="#" class="policy-link">Privacy Policy</a>
                    <span class="sperator">.</span>
                    <a href="#" class="policy-link">Refund Policy</a>
                </p>
            </div>
        </footer>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
</body>

</html>