<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "includes/database.php";


/* FETCH FEATURED PRODUCTS */

$featuredQuery = "
    SELECT 
        products.*,
        categories.category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    WHERE products.status = 1
    ORDER BY products.created_at DESC
    LIMIT 5
";

$featuredResult = mysqli_query($conn, $featuredQuery);


/* FETCH CUSTOMER REVIEWS */

$reviewQuery = "
    SELECT
        product_reviews.*,
        users.full_name,
        products.product_name,
        products.image AS product_image
    FROM product_reviews

    INNER JOIN users
        ON product_reviews.user_id = users.user_id

    INNER JOIN products
        ON product_reviews.product_id = products.id

    WHERE product_reviews.status = 1

    ORDER BY product_reviews.created_at DESC

    LIMIT 6
";
$reviewResult = mysqli_query($conn, $reviewQuery);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroMart | Home</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Global CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Home Page CSS -->
    <link rel="stylesheet" href="assets/css/index.css">
</head>

<body>
    
    <!-- Header -->
    <header class="top-header">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6 text-center text-md-start">
                    <span><i class="bi bi-truck"></i> Free Shipping on Orders Above ₹999</span>
                </div>

                <div class="col-md-6 text-center text-md-end">
                    <span class="me-3">
                        <i class="bi bi-envelope"></i> support@electromart.com
                    </span>

                    <span>
                        <i class="bi bi-telephone"></i> +91 98765 43210
                    </span>
                </div>
            </div> 
        </div>
    </header>

    <?php include "includes/navbar.php"; ?>
   <!-- HERO SECTION START -->

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <!-- LEFT CONTENT -->
            <div class="col-lg-6 hero-content">

                <span class="offer-badge">
                    🔥 Biggest Electronics Sale 2026
                </span>
                <h1 class="hero-title">
                    Upgrade Your
                    <span>Digital Lifestyle</span>
                </h1>
                <p class="hero-text">
                    Discover premium smartphones, laptops, smart watches,
                    headphones, gaming accessories and much more at the
                    best prices.
                </p>
                <!-- BUTTONS -->
                <div class="hero-btn">
                    <a href="shop.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-cart"></i>
                        Shop Now
                    </a>

                    <a href="shop.php" class="btn btn-outline-dark btn-lg">
                        <i class="bi bi-grid"></i>
                        Explore Products
                    </a>
                </div>

                <!-- SMALL FEATURES -->
                <div class="hero-features">
                    <div class="hero-feature">
                        <div class="hero-feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <strong>100% Original</strong>
                            <small>Genuine Products</small>
                        </div>
                    </div>

                    <div class="hero-feature">
                        <div class="hero-feature-icon delivery">
                            <i class="bi bi-truck"></i>
                        </div>
                        <div>
                            <strong>Fast Delivery</strong>
                            <small>Across India</small>
                        </div>
                    </div>

                    <div class="hero-feature">
                        <div class="hero-feature-icon support">
                            <i class="bi bi-headset"></i>
                        </div>
                        <div>
                            <strong>24/7 Support</strong>
                            <small>Always Here</small>
                        </div>
                    </div>

                </div>

            </div>


            <!-- RIGHT IMAGE AREA -->
            <div class="col-lg-6 hero-image-column">
                <div class="hero-image-wrapper">
                  <div class="hero-image-area">

    <!-- Background Design -->
    <div class="hero-circle circle-1"></div>
    <div class="hero-circle circle-2"></div>
    <div class="hero-circle circle-3"></div>
    <div class="hero-dot-pattern"></div>
    <div class="floating-ball ball-1"></div>
    <div class="floating-ball ball-2"></div>

    <!-- Main Product Image -->
    <div class="hero-product-image">
        <img src="assets/images/hero/electronic.png" alt="ElectroMart Electronics">
    </div>

</div>

                    <!-- SALE CARD -->
                    <div class="sale-card">
                        <div class="sale-icon">
                            <i class="bi bi-lightning-fill"></i>
                        </div>
                        <div>
                            <strong>Flat 50% OFF</strong>
                            <small>Premium Electronics</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--  HERO SECTION END -->

<!-- Categories -->
<section class="feature-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-box">
                    <i class="bi bi-truck"></i>
                    <h5>Free Shipping</h5>
                    <p>Free delivery on orders above ₹999</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box">
                    <i class="bi bi-shield-check"></i>
                    <h5>1 Year Warranty</h5>
                    <p>Warranty available on selected products</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box">
                    <i class="bi bi-credit-card"></i>
                    <h5>Secure Payment</h5>
                    <p>100% Safe & Secure Payment</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box">
                    <i class="bi bi-headset"></i>
                    <h5>24/7 Support</h5>
                    <p>Customer support anytime</p>
                </div>
            </div>
        </div>
    </div>

</section>


<!-- FEATURED PRODUCTS START -->

<section class="featured-products">
    <div class="container">
        <div class="section-title">
            <h2>Featured Products</h2>
            <p>Latest Electronics Products</p>
        </div>

        <div class="row g-4">
            <?php if (mysqli_num_rows($featuredResult) > 0) { ?>
                <?php while ($product = mysqli_fetch_assoc($featuredResult)) { ?>
                    <div class="col-lg-custom col-md-6">
                        <div class="product-card"
                             onclick="window.location.href='product-details.php?id=<?php echo $product['id']; ?>'">

                            <!-- DISCOUNT -->
                            <?php if ($product['discount'] > 0) { ?>
                                <span class="discount-badge">
                                    -<?php echo $product['discount']; ?>%
                                </span>
                            <?php } ?>

                            <!-- WISHLIST -->
                            <a href="add_to_wishlist.php?id=<?php echo $product['id']; ?>"
                               class="wishlist-btn"
                               onclick="event.stopPropagation();">
                                <i class="bi bi-heart"></i>
                            </a>


                            <!-- QUICK VIEW -->
                            <button type="button"
                                    class="quick-view-btn"
                                    onclick="event.stopPropagation();">
                                <i class="bi bi-eye"></i>
                            </button>


                            <!-- PRODUCT IMAGE -->
                            <div class="product-image">
                                <img
                                    src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>"
                                    class="img-fluid"
                                    alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                            </div>


                            <!-- PRODUCT INFO -->
                            <div class="product-info">
                                <!-- PRODUCT NAME -->

                                <h5>
                                    <?php echo htmlspecialchars($product['product_name']); ?>
                                </h5>


                                <!-- BRAND -->
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($product['brand']); ?>
                                </small>


                                <!-- RATING -->
                                <div class="rating">
                                    ★★★★★
                                    <span>
                                        <?php echo $product['rating']; ?> Rating
                                    </span>
                                </div>


                                <!-- PRICE -->
                                <div class="price">
                                    <?php if (!empty($product['old_price'])) { ?>
                                        <span class="old-price">
                                            ₹<?php echo number_format($product['old_price']); ?>
                                        </span>
                                    <?php } ?>

                                    <span class="new-price">
                                        ₹<?php echo number_format($product['price']); ?>
                                    </span>
                                </div>


                                <!-- ADD TO CART -->
                                <button type="button"  class="cart-btn" onclick="event.stopPropagation();">
                                    <i class="bi bi-cart-plus"></i>
                                    Add To Cart
                                </button>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        No products available.
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<!-- FEATURED PRODUCTS END -->

<!-- ABOUT ELECTROMART START -->

<section class="about-electromart">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left Image -->
            <div class="col-lg-6">
                <div class="about-image">
                    <img src="assets/images/about/about-electromart.png"
                         alt="About ElectroMart"
                         class="img-fluid">
                </div>

            </div>

            <!-- Right Content -->
            <div class="col-lg-6">
                <span class="about-tag">
                    About ElectroMart
                </span>

                <h2 class="about-title">
                    Your Trusted Electronics Shopping Destination
                </h2>

                <p class="about-text">
                    ElectroMart is a modern electronics e-commerce website
                    where you can buy genuine smartphones, laptops,
                    smart watches, cameras, headphones and many other
                    electronic gadgets at affordable prices.
                </p>

                <p class="about-text">
                    We work with trusted brands to provide quality
                    products, secure shopping experience and excellent
                    customer support.
                </p>

                <div class="about-list">
                    <div class="about-item">
                        <i class="bi bi-check-circle-fill"></i>
                        100% Genuine Products
                    </div>

                    <div class="about-item">
                        <i class="bi bi-check-circle-fill"></i>
                        Top Electronics Brands
                    </div>

                    <div class="about-item">
                        <i class="bi bi-check-circle-fill"></i>
                        Affordable Prices
                    </div>

                    <div class="about-item">
                        <i class="bi bi-check-circle-fill"></i>
                        Trusted Customer Service
                    </div>
                </div>

                <a href="about.html" class="btn btn-primary about-btn">
                    Explore More
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT ELECTROMART END -->

<!-- COMPANY STATS START -->

<section class="company-stats">
    <div class="container">
        <div class="row g-4">

            <!-- Stat 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h2>10K+</h2>
                    <p>Happy Customers</p>
                </div>
            </div>
            <!-- Stat 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h2>5K+</h2>
                    <p>Products Available</p>
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                    <h2>150+</h2>
                    <p>Top Brands</p>
                </div>
            </div>
            <!-- Stat 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <h2>99%</h2>
                    <p>Customer Satisfaction</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- COMPANY STATS END -->

<!--  CUSTOMER REVIEWS START -->

<section class="customer-reviews-section">
    <div class="container">
        <!-- Section Heading -->
        <div class="reviews-heading">
            <div>
                <span class="reviews-label">
                    <i class="bi bi-chat-square-heart-fill"></i>
                    CUSTOMER EXPERIENCE
                </span>

                <h2>
                    What Our Customers
                    <span>Say</span>
                </h2>
                <p>
                    Real reviews from customers who purchased
                    products from ElectroMart.
                </p>
            </div>
            <div class="review-heading-icon">
                <i class="bi bi-stars"></i>
            </div>
        </div>
        <?php if ($reviewResult && mysqli_num_rows($reviewResult) > 0) { ?>

        <!-- Reviews Carousel -->
        <div id="customerReviewsSlider"
             class="carousel slide"
             data-bs-ride="carousel"
             data-bs-interval="5000">
            <div class="carousel-inner">

                <?php
                $reviewIndex = 0;
                while ($review = mysqli_fetch_assoc($reviewResult)) {
                ?>

                <div class="carousel-item
                    <?php echo ($reviewIndex == 0) ? 'active' : ''; ?>">
                    <div class="customer-review-card">
                        <!-- LEFT PRODUCT -->
                        <div class="review-product">
                            <div class="review-product-image">
                                <img
                                    src="assets/images/products/<?php
                                    echo htmlspecialchars(
                                        $review['product_image']
                                    );
                                    ?>"
                                    alt="<?php
                                    echo htmlspecialchars(
                                        $review['product_name']
                                    );
                                    ?>">

                            </div>

                            <span class="review-product-label">
                                Purchased Product
                            </span>

                            <h5>
                                <?php
                                echo htmlspecialchars(
                                    $review['product_name']
                                );
                                ?>
                            </h5>

                        </div>


                        <!-- RIGHT REVIEW -->
                        <div class="review-content">
                            <!-- Customer -->
                            <div class="review-customer">
                                <div class="customer-avatar">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div>
                                    <h4>
                                        <?php
                                        echo htmlspecialchars(
                                            $review['full_name']
                                        );
                                        ?>
                                    </h4>
                                    <span>
                                        Verified Customer
                                        <i class="bi bi-patch-check-fill"></i>
                                    </span>
                                </div>
                            </div>

                            <!-- Rating -->
                            <div class="dynamic-rating">
                                <?php
                                $rating = (int)$review['rating'];

                                for ($i = 1; $i <= 5; $i++) {

                                    if ($i <= $rating) {

                                        echo '<i class="bi bi-star-fill"></i>';

                                    } else {

                                        echo '<i class="bi bi-star"></i>';
                                    }

                                }
                                ?>

                                <span>
                                    <?php echo $rating; ?>/5
                                </span>

                            </div>

                            <!-- Review -->
                            <div class="review-message">
                                <i class="bi bi-quote"></i>
                                <p>
                                    <?php
                                    echo htmlspecialchars(
                                        $review['review']
                                    );
                                    ?>
                                </p>
                            </div>


                            <!-- Date -->

                            <div class="review-date">

                                <i class="bi bi-calendar3"></i>

                                <?php

                                echo date(
                                    "d M Y",
                                    strtotime(
                                        $review['created_at']
                                    )
                                );

                                ?>

                            </div>


                        </div>

                    </div>

                </div>


                <?php

                    $reviewIndex++;

                }

                ?>

            </div>


            <!-- PREVIOUS -->

            <button
                class="carousel-control-prev review-control"
                type="button"
                data-bs-target="#customerReviewsSlider"
                data-bs-slide="prev">

                <span>
                    <i class="bi bi-chevron-left"></i>
                </span>

            </button>


            <!-- NEXT -->

            <button
                class="carousel-control-next review-control"
                type="button"
                data-bs-target="#customerReviewsSlider"
                data-bs-slide="next">

                <span>
                    <i class="bi bi-chevron-right"></i>
                </span>

            </button>


        </div>


        <?php } else { ?>


        <!-- NO REVIEWS -->

        <div class="no-reviews">

            <div class="no-review-icon">

                <i class="bi bi-chat-square-text"></i>

            </div>

            <h4>
                No Customer Reviews Yet
            </h4>

            <p>
                Be the first customer to share your
                experience with ElectroMart.
            </p>

        </div>


        <?php } ?>


    </div>

</section>

<!--  CUSTOMER REVIEWS END -->


<!-- FAQ SECTION START -->

<section class="faq-section">

    <div class="container">

        <!-- Section Heading -->

        <div class="section-title text-center">

            <span class="section-badge">
                Help Center
            </span>

            <h2>Frequently Asked Questions</h2>

            <p>
                Find quick answers to common questions about
                ElectroMart and your shopping experience.
            </p>

        </div>


        <!-- FAQ Accordion -->

        <div class="accordion faq-accordion" id="faqAccordion">

            <!-- FAQ 1 -->

            <div class="accordion-item">

                <h2 class="accordion-header" id="faqHeadingOne">

                    <button class="accordion-button"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqOne"
                            aria-expanded="true"
                            aria-controls="faqOne">

                        Are the products on ElectroMart genuine?

                    </button>

                </h2>

                <div id="faqOne"
                     class="accordion-collapse collapse show"
                     aria-labelledby="faqHeadingOne"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Yes. ElectroMart is designed to provide
                        genuine and quality electronics products
                        from trusted brands.

                    </div>

                </div>

            </div>


            <!-- FAQ 2 -->

            <div class="accordion-item">

                <h2 class="accordion-header" id="faqHeadingTwo">

                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqTwo"
                            aria-expanded="false"
                            aria-controls="faqTwo">

                        How can I track my order?

                    </button>

                </h2>

                <div id="faqTwo"
                     class="accordion-collapse collapse"
                     aria-labelledby="faqHeadingTwo"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        After your order is shipped, you can track
                        your order from the My Orders section
                        of your ElectroMart account.

                    </div>

                </div>

            </div>


            <!-- FAQ 3 -->

            <div class="accordion-item">

                <h2 class="accordion-header" id="faqHeadingThree">

                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqThree"
                            aria-expanded="false"
                            aria-controls="faqThree">

                        What payment methods are available?

                    </button>

                </h2>

                <div id="faqThree"
                     class="accordion-collapse collapse"
                     aria-labelledby="faqHeadingThree"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        We will provide multiple payment options
                        such as UPI, debit card, credit card,
                        net banking and Cash on Delivery,
                        depending on availability.

                    </div>

                </div>

            </div>


            <!-- FAQ 4 -->

            <div class="accordion-item">

                <h2 class="accordion-header" id="faqHeadingFour">

                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqFour"
                            aria-expanded="false"
                            aria-controls="faqFour">

                        Can I return or replace a product?

                    </button>

                </h2>

                <div id="faqFour"
                     class="accordion-collapse collapse"
                     aria-labelledby="faqHeadingFour"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Yes. Eligible products can be returned or
                        replaced according to the product-specific
                        return policy.

                    </div>

                </div>

            </div>


            <!-- FAQ 5 -->

            <div class="accordion-item">

                <h2 class="accordion-header" id="faqHeadingFive">

                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqFive"
                            aria-expanded="false"
                            aria-controls="faqFive">

                        How can I contact ElectroMart support?

                    </button>

                </h2>

                <div id="faqFive"
                     class="accordion-collapse collapse"
                     aria-labelledby="faqHeadingFive"
                     data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        You can contact our support team through
                        the Contact Us page, email or phone support.

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FAQ SECTION END -->
    
     <!-- FOOTER START -->

<footer class="main-footer">

    <div class="container">

        <div class="row g-5">

            <!-- Column 1: ElectroMart -->

            <div class="col-lg-4 col-md-6">

                <div class="footer-about">

                    <a href="index.html" class="footer-logo">
                        Electro<span>Mart</span>
                    </a>

                    <p>
                        ElectroMart is your trusted destination for
                        smartphones, laptops, smart gadgets, cameras,
                        headphones and other premium electronics.
                    </p>

                    <div class="footer-social">

                        <a href="#" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>

                        <a href="#" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>

                        <a href="#" aria-label="Twitter">
                            <i class="bi bi-twitter-x"></i>
                        </a>

                        <a href="#" aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>

                    </div>

                </div>

            </div>


            <!-- Column 2: Quick Links -->

            <div class="col-lg-2 col-md-6">

                <div class="footer-links">

                    <h5>Quick Links</h5>

                    <ul>

                        <li>
                            <a href="index.html">Home</a>
                        </li>

                        <li>
                            <a href="shop.html">Shop</a>
                        </li>

                        <li>
                            <a href="about.html">About Us</a>
                        </li>

                        <li>
                            <a href="contact.html">Contact Us</a>
                        </li>

                        <li>
                            <a href="faq.html">FAQ</a>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- Column 3: Categories -->

            <div class="col-lg-2 col-md-6">

                <div class="footer-links">

                    <h5>Categories</h5>

                    <ul>

                        <li>
                            <a href="#">Mobiles</a>
                        </li>

                        <li>
                            <a href="#">Laptops</a>
                        </li>

                        <li>
                            <a href="#">Smart Watches</a>
                        </li>

                        <li>
                            <a href="#">Headphones</a>
                        </li>

                        <li>
                            <a href="#">Cameras</a>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- Column 4: Customer Support -->

            <div class="col-lg-2 col-md-6">

                <div class="footer-links">

                    <h5>Customer Support</h5>

                    <ul>

                        <li>
                            <a href="#">My Account</a>
                        </li>

                        <li>
                            <a href="#">My Orders</a>
                        </li>

                        <li>
                            <a href="#">Wishlist</a>
                        </li>

                        <li>
                            <a href="#">Shipping Policy</a>
                        </li>

                        <li>
                            <a href="#">Return Policy</a>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- Column 5: Contact -->

            <div class="col-lg-2 col-md-6">

                <div class="footer-links">

                    <h5>Contact Us</h5>

                    <ul class="footer-contact">

                        <li>

                            <i class="bi bi-geo-alt-fill"></i>

                            Ahmedabad, Gujarat

                        </li>

                        <li>

                            <i class="bi bi-telephone-fill"></i>

                            +91 98765 43210

                        </li>

                        <li>

                            <i class="bi bi-envelope-fill"></i>

                            support@electromart.com

                        </li>

                    </ul>

                </div>

            </div>

        </div>


        <!-- Footer Divider -->

        <hr class="footer-divider">


        <!-- Bottom Footer -->

        <div class="footer-bottom">

            <div class="copyright">

                © 2026 ElectroMart. All Rights Reserved.

            </div>


            <!-- Payment Methods -->

            <div class="payment-methods">

                <span>We Accept:</span>

                <i class="bi bi-credit-card"></i>

                <i class="bi bi-wallet2"></i>

                <i class="bi bi-bank"></i>

                <span class="upi-text">UPI</span>

                <span class="cod-text">COD</span>

            </div>

        </div>

    </div>

</footer>

<!-- FOOTER END -->
 
<!-- BACK TO TOP BUTTON -->

<button id="backToTop"
        class="back-to-top"
        aria-label="Back to top">

    <i class="bi bi-arrow-up"></i>

</button>
     

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- common js -->
    <script src="assets/js/index.js"></script>

    <!-- Main JS -->
    <script src="assets/js/script.js"></script>

    <script>

document.querySelectorAll(".product-card").forEach(function(product) {

    product.addEventListener("click", function() {

        window.location.href = "shop.php";

    });

});

</script>
    
</body>

</html>