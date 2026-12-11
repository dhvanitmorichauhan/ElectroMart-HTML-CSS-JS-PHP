<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>About Us | ElectroMart</title>


    <!-- Bootstrap CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Bootstrap Icons -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet">


    <!-- Google Font -->

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">


    <!-- Global CSS -->

    <link
        rel="stylesheet"
        href="assets/css/style.css">


    <!-- About CSS -->

    <link
        rel="stylesheet"
        href="assets/css/about.css">

</head>


<body>


<!-- =========================================
     NAVBAR
========================================= -->

<?php include "includes/navbar.php"; ?>



<!-- =========================================
     ABOUT HERO
========================================= -->

<section class="about-hero">

    <div class="about-hero-shape shape-one"></div>

    <div class="about-hero-shape shape-two"></div>


    <div class="container">

        <div class="row align-items-center">


            <!-- HERO CONTENT -->

            <div class="col-lg-6">

                <div class="about-badge">

                    <i class="bi bi-stars"></i>

                    About ElectroMart

                </div>


                <h1>

                    Powering Your

                    <span>Digital Lifestyle.</span>

                </h1>


                <p class="about-hero-text">

                    ElectroMart is your trusted destination for
                    modern electronics, smart gadgets and
                    everyday technology. We bring quality,
                    innovation and value together in one place.

                </p>


                <div class="about-hero-buttons">

                    <a
                        href="shop.php"
                        class="about-primary-btn">

                        Explore Products

                        <i class="bi bi-arrow-right"></i>

                    </a>


                    <a
                        href="#our-story"
                        class="about-secondary-btn">

                        Our Story

                    </a>

                </div>

            </div>



            <!-- HERO IMAGE -->

            <div class="col-lg-6">

                <div class="about-hero-image">

                    <div class="image-glow"></div>

                    <img
                        src="assets/images/about/about-main.jpg"
                        alt="ElectroMart Electronics">

                    <div class="floating-card card-one">

                        <i class="bi bi-lightning-charge-fill"></i>

                        <div>

                            <strong>Latest Tech</strong>

                            <small>Smart Products</small>

                        </div>

                    </div>


                    <div class="floating-card card-two">

                        <i class="bi bi-shield-check"></i>

                        <div>

                            <strong>Trusted</strong>

                            <small>Quality Products</small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================
     STATS
========================================= -->

<section class="about-stats">

    <div class="container">

        <div class="stats-wrapper">


            <div class="stat-box">

                <div class="stat-icon">

                    <i class="bi bi-box-seam"></i>

                </div>

                <div>

                    <strong>1000+</strong>

                    <span>Products</span>

                </div>

            </div>


            <div class="stat-box">

                <div class="stat-icon">

                    <i class="bi bi-people"></i>

                </div>

                <div>

                    <strong>10K+</strong>

                    <span>Happy Customers</span>

                </div>

            </div>


            <div class="stat-box">

                <div class="stat-icon">

                    <i class="bi bi-award"></i>

                </div>

                <div>

                    <strong>50+</strong>

                    <span>Trusted Brands</span>

                </div>

            </div>


            <div class="stat-box">

                <div class="stat-icon">

                    <i class="bi bi-headset"></i>

                </div>

                <div>

                    <strong>24/7</strong>

                    <span>Customer Support</span>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================
     OUR STORY
========================================= -->

<section
    class="our-story"
    id="our-story">

    <div class="container">

        <div class="row align-items-center g-5">


            <!-- IMAGE -->

            <div class="col-lg-6">

                <div class="story-image">

                    <img
                        src="assets/images/about/about-electronics.jpg"
                        alt="Electronics Store">

                    <div class="story-image-label">

                        <i class="bi bi-cpu"></i>

                        <span>

                            Technology Made Simple

                        </span>

                    </div>

                </div>

            </div>



            <!-- CONTENT -->

            <div class="col-lg-6">

                <div class="section-label">

                    <span></span>

                    OUR STORY

                </div>


                <h2>

                    Technology That

                    <span>Fits Your Life.</span>

                </h2>


                <p>

                    ElectroMart was created with a simple
                    idea — make modern technology easier
                    to discover and easier to buy.

                </p>


                <p>

                    From smartphones and laptops to smart
                    watches, headphones, cameras and gaming
                    products, we aim to provide a carefully
                    selected range of electronics for every
                    type of customer.

                </p>


                <div class="story-points">


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        Quality electronics

                    </div>


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        Competitive prices

                    </div>


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        Customer-first experience

                    </div>


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        Modern technology

                    </div>


                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================
     WHY ELECTROMART
========================================= -->

<section class="why-electromart">

    <div class="container">


        <div class="section-heading text-center">

            <div class="section-label justify-content-center">

                <span></span>

                WHY ELECTROMART

                <span></span>

            </div>


            <h2>

                More Than Just An

                <span>Electronics Store.</span>

            </h2>


            <p>

                We focus on making your technology shopping
                experience simple, reliable and enjoyable.

            </p>

        </div>



        <div class="row g-4 mt-4">


            <!-- CARD 1 -->

            <div class="col-lg-4 col-md-6">

                <div class="why-card">

                    <div class="why-icon">

                        <i class="bi bi-stars"></i>

                    </div>

                    <h4>Latest Technology</h4>

                    <p>

                        Discover modern electronics and
                        innovative gadgets designed for
                        today's digital lifestyle.

                    </p>

                    <span class="why-number">01</span>

                </div>

            </div>



            <!-- CARD 2 -->

            <div class="col-lg-4 col-md-6">

                <div class="why-card">

                    <div class="why-icon">

                        <i class="bi bi-tag"></i>

                    </div>

                    <h4>Great Value</h4>

                    <p>

                        Find quality products at competitive
                        prices with exciting offers and
                        discounts.

                    </p>

                    <span class="why-number">02</span>

                </div>

            </div>



            <!-- CARD 3 -->

            <div class="col-lg-4 col-md-6">

                <div class="why-card">

                    <div class="why-icon">

                        <i class="bi bi-shield-check"></i>

                    </div>

                    <h4>Trusted Shopping</h4>

                    <p>

                        We focus on creating a safe,
                        transparent and customer-friendly
                        shopping experience.

                    </p>

                    <span class="why-number">03</span>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================
     MISSION & VISION
========================================= -->

<section class="mission-section">

    <div class="container">

        <div class="mission-wrapper">


            <!-- MISSION -->

            <div class="mission-box">

                <div class="mission-icon">

                    <i class="bi bi-bullseye"></i>

                </div>

                <div>

                    <span>OUR MISSION</span>

                    <h3>

                        Make Technology

                        <strong>Accessible.</strong>

                    </h3>

                    <p>

                        Our mission is to make quality
                        electronics accessible to everyone
                        through a simple and modern shopping
                        experience.

                    </p>

                </div>

            </div>



            <!-- VISION -->

            <div class="mission-box vision-box">

                <div class="mission-icon">

                    <i class="bi bi-eye"></i>

                </div>

                <div>

                    <span>OUR VISION</span>

                    <h3>

                        Build A Smarter

                        <strong>Tomorrow.</strong>

                    </h3>

                    <p>

                        We envision ElectroMart as a trusted
                        digital destination where people can
                        discover technology that improves
                        everyday life.

                    </p>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================
     PRODUCT CATEGORIES
========================================= -->

<section class="about-categories">

    <div class="container">

        <div class="section-heading text-center">

            <div class="section-label justify-content-center">

                <span></span>

                WHAT WE OFFER

                <span></span>

            </div>


            <h2>

                Everything You Need

                <span>In One Place.</span>

            </h2>

        </div>



        <div class="category-pills">


            <a href="categories.php?category=mobiles">

                <i class="bi bi-phone"></i>

                Mobiles

            </a>


            <a href="categories.php?category=laptops">

                <i class="bi bi-laptop"></i>

                Laptops

            </a>


            <a href="categories.php?category=watches">

                <i class="bi bi-smartwatch"></i>

                Smart Watches

            </a>


            <a href="categories.php?category=headphones">

                <i class="bi bi-headphones"></i>

                Headphones

            </a>


            <a href="categories.php?category=cameras">

                <i class="bi bi-camera"></i>

                Cameras

            </a>


            <a href="categories.php?category=gaming">

                <i class="bi bi-controller"></i>

                Gaming

            </a>


        </div>

    </div>

</section>



<!-- =========================================
     CTA
========================================= -->

<section class="about-cta">

    <div class="container">

        <div class="cta-box">

            <div>

                <span>

                    READY TO UPGRADE?

                </span>

                <h2>

                    Find Your Next

                    <strong>Favourite Gadget.</strong>

                </h2>

                <p>

                    Explore our latest electronics and
                    upgrade your digital lifestyle today.

                </p>

            </div>


            <a
                href="shop.php"
                class="cta-button">

                Shop Now

                <i class="bi bi-arrow-up-right"></i>

            </a>

        </div>

    </div>

</section>



<!-- =========================================
     FOOTER
========================================= -->

<footer class="main-footer">

    <div class="container">

        <div class="footer-bottom">

            <div class="copyright">

                © 2026 ElectroMart.
                All Rights Reserved.

            </div>

        </div>

    </div>

</footer>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>