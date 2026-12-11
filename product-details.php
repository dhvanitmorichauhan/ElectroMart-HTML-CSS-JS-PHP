<?php
session_start();
include "includes/database.php";

/* =========================================
   CHECK PRODUCT ID
========================================= */

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: shop.php");
    exit;
}

$productId = intval($_GET['id']);


/* =========================================
   FETCH PRODUCT
========================================= */

$productQuery = "
    SELECT 
        products.*,
        categories.category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    WHERE products.id = $productId
    AND products.status = 1
    LIMIT 1
";

$productResult = mysqli_query($conn, $productQuery);


/* =========================================
   CHECK PRODUCT
========================================= */

if (!$productResult || mysqli_num_rows($productResult) == 0) {
    header("Location: shop.php");
    exit;
}


/* =========================================
   FETCH REVIEWS
========================================= */

$reviewQuery = "
    SELECT
        reviews.*,
        users.full_name
    FROM reviews
    INNER JOIN users
        ON reviews.user_id = users.user_id
    WHERE reviews.product_id = $productId
    ORDER BY reviews.created_at DESC
";

$reviewResult = mysqli_query($conn, $reviewQuery);

$totalReviews = mysqli_num_rows($reviewResult);


/* =========================================
   AVERAGE RATING
========================================= */

$avgRatingQuery = mysqli_query($conn, "
    SELECT AVG(rating) AS avg_rating
    FROM reviews
    WHERE product_id = $productId
");

$avgRatingData = mysqli_fetch_assoc($avgRatingQuery);

$avgRating = $avgRatingData['avg_rating']
    ? round($avgRatingData['avg_rating'], 1)
    : 0;


/* =========================================
   PRODUCT DATA
========================================= */

$product = mysqli_fetch_assoc($productResult);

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
        <?php echo htmlspecialchars($product['product_name']); ?>
        | ElectroMart
    </title>


    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet"
    >


    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- Global CSS -->
    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >


    <!-- Product Details CSS -->
    <link
        rel="stylesheet"
        href="assets/css/product-details.css"
    >

</head>


<body>


<!-- =========================================
     PRODUCT PAGE
========================================= -->

<section class="product-page">

    <div class="container">


        <!-- =====================================
             BREADCRUMB
        ====================================== -->

        <div class="modern-breadcrumb">

            <a href="index.php">
                <i class="bi bi-house"></i>
                Home
            </a>

            <i class="bi bi-chevron-right"></i>

            <a href="shop.php">
                Shop
            </a>

            <i class="bi bi-chevron-right"></i>

            <span>
                <?php echo htmlspecialchars($product['product_name']); ?>
            </span>

        </div>



        <!-- =====================================
             PRODUCT SHOWCASE
        ====================================== -->

        <div class="product-showcase">


            <!-- =================================
                 LEFT PRODUCT VISUAL
            ================================== -->

            <div class="product-visual-area">


                <!-- DISCOUNT -->
                <?php if ($product['discount'] > 0) { ?>

                    <div class="discount-badge">

                        <span>SALE</span>

                        -<?php echo $product['discount']; ?>%

                    </div>

                <?php } ?>


                <!-- IMAGE CARD -->

                <div class="main-image-card">

                    <div class="image-glow"></div>

                    <img
                        src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                        class="main-product-image"
                        id="mainProductImage"
                    >

                </div>


                <!-- SMALL INFO -->

                <div class="visual-info">

                    <div>

                        <i class="bi bi-shield-check"></i>

                        <span>
                            Genuine Product
                        </span>

                    </div>

                    <div>

                        <i class="bi bi-truck"></i>

                        <span>
                            Fast Delivery
                        </span>

                    </div>

                    <div>

                        <i class="bi bi-arrow-repeat"></i>

                        <span>
                            Easy Returns
                        </span>

                    </div>

                </div>

            </div>



            <!-- =================================
                 RIGHT PRODUCT INFORMATION
            ================================== -->

            <div class="product-info-area">


                <!-- CATEGORY -->

                <div class="product-category">

                    <i class="bi bi-grid"></i>

                    <?php echo htmlspecialchars($product['category_name']); ?>

                </div>


                <!-- PRODUCT TITLE -->

                <h1 class="product-title">

                    <?php echo htmlspecialchars($product['product_name']); ?>

                </h1>


                <!-- BRAND -->

                <div class="brand-line">

                    <span>
                        Brand
                    </span>

                    <strong>
                        <?php echo htmlspecialchars($product['brand']); ?>
                    </strong>

                </div>


                <!-- RATING -->

                <div class="rating-area">

                    <div class="rating-box">

                        <span>
                            <?php echo $avgRating > 0 ? $avgRating : $product['rating']; ?>
                        </span>

                        <i class="bi bi-star-fill"></i>

                    </div>

                    <span class="rating-text">

                        <?php echo $totalReviews; ?> Customer Reviews

                    </span>

                    <a href="#reviews">

                        Read Reviews

                        <i class="bi bi-arrow-down"></i>

                    </a>

                </div>


                <!-- DIVIDER -->

                <div class="product-divider"></div>


                <!-- PRICE -->

                <div class="price-area">

                    <?php if (!empty($product['old_price'])) { ?>

                        <span class="old-price">

                            ₹<?php echo number_format($product['old_price']); ?>

                        </span>

                    <?php } ?>

                    <span class="current-price">

                        ₹<?php echo number_format($product['price']); ?>

                    </span>

                    <?php if ($product['discount'] > 0) { ?>

                        <span class="save-price">

                            Save <?php echo $product['discount']; ?>%

                        </span>

                    <?php } ?>

                </div>


                <!-- DESCRIPTION -->

                <div class="product-description-box">

                    <h4>

                        About This Product

                    </h4>

                    <p>

                        <?php

                        if (!empty($product['description'])) {

                            echo nl2br(
                                htmlspecialchars(
                                    $product['description']
                                )
                            );

                        } else {

                            echo "Premium quality product from ElectroMart.";

                        }

                        ?>

                    </p>

                </div>



                <!-- =================================
                     PRODUCT FEATURES
                ================================== -->

                <div class="feature-grid">

                    <div class="feature-item">

                        <div class="feature-icon">
                            <i class="bi bi-truck"></i>
                        </div>

                        <div>
                            <strong>
                                Free Delivery
                            </strong>

                            <span>
                                Available on this product
                            </span>
                        </div>

                    </div>


                    <div class="feature-item">

                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <div>
                            <strong>
                                Secure Payment
                            </strong>

                            <span>
                                100% secure checkout
                            </span>
                        </div>

                    </div>


                    <div class="feature-item">

                        <div class="feature-icon">
                            <i class="bi bi-patch-check"></i>
                        </div>

                        <div>
                            <strong>
                                Genuine Product
                            </strong>

                            <span>
                                Verified ElectroMart product
                            </span>
                        </div>

                    </div>


                    <div class="feature-item">

                        <div class="feature-icon">
                            <i class="bi bi-headset"></i>
                        </div>

                        <div>
                            <strong>
                                Customer Support
                            </strong>

                            <span>
                                We're here to help
                            </span>
                        </div>

                    </div>

                </div>



                <!-- =================================
                     CART FORM
                ================================== -->

                <form
                    action="cart.php"
                    method="POST"
                    class="product-action-form"
                >

                    <input
                        type="hidden"
                        name="product_id"
                        value="<?php echo $product['id']; ?>"
                    >

                    <input
                        type="hidden"
                        name="product_name"
                        value="<?php echo htmlspecialchars($product['product_name']); ?>"
                    >

                    <input
                        type="hidden"
                        name="price"
                        value="<?php echo $product['price']; ?>"
                    >

                    <input
                        type="hidden"
                        name="image"
                        value="<?php echo htmlspecialchars($product['image']); ?>"
                    >


                    <!-- QUANTITY -->

                    <div class="quantity-section">

                        <span>
                            Quantity
                        </span>

                        <div class="quantity-control">

                            <button
                                type="button"
                                onclick="decreaseQuantity()"
                            >

                                <i class="bi bi-dash"></i>

                            </button>


                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                value="1"
                                min="1"
                                max="10"
                                readonly
                            >


                            <button
                                type="button"
                                onclick="increaseQuantity()"
                            >

                                <i class="bi bi-plus"></i>

                            </button>

                        </div>

                    </div>



                    <!-- BUTTONS -->

                    <div class="action-buttons">

                        <button
                            type="submit"
                            name="add_to_cart"
                            class="add-cart-btn"
                        >

                            <i class="bi bi-cart3"></i>

                            Add To Cart

                        </button>


                        <button
                            type="button"
                            class="buy-now-btn"
                            onclick="buyNow()"
                        >

                            Buy Now

                            <i class="bi bi-arrow-right"></i>

                        </button>

                    </div>

                </form>


                <!-- STOCK -->

                <div class="stock-status">

                    <span class="stock-dot"></span>

                    <strong>
                        In Stock
                    </strong>

                    <span>
                        | Ready to ship
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================
     PRODUCT HIGHLIGHTS
========================================= -->

<section class="product-highlights">

    <div class="container">

        <div class="highlights-card">

            <div class="highlight-heading">

                <span>
                    ELECTROMART
                </span>

                <h2>
                    Why You'll Love It
                </h2>

                <p>
                    Designed for a better shopping experience.
                </p>

            </div>


            <div class="highlight-grid">

                <div class="highlight-box">

                    <div class="highlight-icon">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>

                    <h4>
                        Premium Quality
                    </h4>

                    <p>
                        Carefully selected electronics from trusted brands.
                    </p>

                </div>


                <div class="highlight-box">

                    <div class="highlight-icon">
                        <i class="bi bi-truck"></i>
                    </div>

                    <h4>
                        Fast Delivery
                    </h4>

                    <p>
                        Get your order delivered quickly and safely.
                    </p>

                </div>


                <div class="highlight-box">

                    <div class="highlight-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>

                    <h4>
                        Secure Checkout
                    </h4>

                    <p>
                        Multiple secure payment options available.
                    </p>

                </div>


                <div class="highlight-box">

                    <div class="highlight-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <h4>
                        Support
                    </h4>

                    <p>
                        Our support team is ready to help you.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================
     REVIEWS
========================================= -->

<section
    class="reviews-section"
    id="reviews"
>

    <div class="container">


        <div class="reviews-heading">

            <span>
                CUSTOMER FEEDBACK
            </span>

            <h2>
                What Customers Say
            </h2>

            <p>
                Real experiences from ElectroMart customers.
            </p>

        </div>



        <!-- REVIEW OVERVIEW -->

        <div class="reviews-overview-card">


            <div class="rating-main">

                <div class="big-rating">

                    <?php echo $avgRating; ?>

                </div>

                <div class="big-stars">

                    ★★★★★

                </div>

                <span>

                    Based on <?php echo $totalReviews; ?> reviews

                </span>

            </div>


            <div class="rating-divider"></div>


            <div class="rating-breakdown">

                <?php

                for ($star = 5; $star >= 1; $star--) {

                    $starCountQuery = mysqli_query(
                        $conn,
                        "
                        SELECT COUNT(*) AS cnt
                        FROM reviews
                        WHERE product_id = $productId
                        AND rating = $star
                        "
                    );

                    $starCountData = mysqli_fetch_assoc(
                        $starCountQuery
                    );

                    $starCount = $starCountData['cnt'];

                    $percentage = $totalReviews > 0
                        ? round(
                            ($starCount / $totalReviews) * 100
                        )
                        : 0;

                ?>

                    <div class="breakdown-row">

                        <span>
                            <?php echo $star; ?>

                            <i class="bi bi-star-fill"></i>
                        </span>

                        <div class="breakdown-bar">

                            <div
                                class="breakdown-fill"
                                style="width: <?php echo $percentage; ?>%;"
                            ></div>

                        </div>

                        <span>
                            <?php echo $starCount; ?>
                        </span>

                    </div>

                <?php } ?>

            </div>

        </div>



        <!-- =================================
             WRITE REVIEW
        ================================== -->

        <?php if (isset($_SESSION['user_id'])) { ?>

            <div class="write-review-card">

                <div class="write-review-heading">

                    <div class="write-icon">

                        <i class="bi bi-pencil-square"></i>

                    </div>

                    <div>

                        <h3>
                            Share Your Experience
                        </h3>

                        <p>
                            Tell other customers what you think.
                        </p>

                    </div>

                </div>


                <form
                    action="add_review.php"
                    method="POST"
                >

                    <input
                        type="hidden"
                        name="product_id"
                        value="<?php echo $product['id']; ?>"
                    >


                    <div class="review-form-grid">


                        <div>

                            <label>
                                Your Rating
                            </label>

                            <select
                                name="rating"
                                class="modern-input"
                                required
                            >

                                <option value="5">
                                    5 - Excellent
                                </option>

                                <option value="4">
                                    4 - Good
                                </option>

                                <option value="3">
                                    3 - Average
                                </option>

                                <option value="2">
                                    2 - Poor
                                </option>

                                <option value="1">
                                    1 - Very Poor
                                </option>

                            </select>

                        </div>


                        <div>

                            <label>
                                Your Review
                            </label>

                            <textarea
                                name="review_text"
                                class="modern-input"
                                rows="3"
                                placeholder="Write your experience..."
                                required
                            ></textarea>

                        </div>

                    </div>


                    <button
                        type="submit"
                        class="review-submit-btn"
                    >

                        Submit Review

                        <i class="bi bi-send"></i>

                    </button>

                </form>

            </div>

        <?php } else { ?>

            <div class="login-review-card">

                <i class="bi bi-person-circle"></i>

                <div>

                    <h4>
                        Want to write a review?
                    </h4>

                    <p>
                        Login to share your experience.
                    </p>

                </div>

                <a href="login.php">
                    Login
                </a>

            </div>

        <?php } ?>



        <!-- REVIEW TITLE -->

        <div class="reviews-list-heading">

            <h3>
                Customer Reviews
            </h3>

            <span>
                <?php echo $totalReviews; ?> Reviews
            </span>

        </div>



        <!-- REVIEW LIST -->

        <div class="reviews-list">

            <?php if ($totalReviews > 0) { ?>


                <?php while (
                    $review = mysqli_fetch_assoc($reviewResult)
                ) { ?>

                    <div class="modern-review-card">


                        <div class="review-top">


                            <div class="review-user">

                                <div class="user-avatar">

                                    <?php

                                    echo strtoupper(
                                        substr(
                                            $review['full_name'],
                                            0,
                                            1
                                        )
                                    );

                                    ?>

                                </div>


                                <div>

                                    <h5>

                                        <?php echo htmlspecialchars(
                                            $review['full_name']
                                        ); ?>

                                    </h5>

                                    <span>

                                        <?php echo date(
                                            "d M Y",
                                            strtotime(
                                                $review['created_at']
                                            )
                                        ); ?>

                                    </span>

                                </div>

                            </div>


                            <div class="review-rating">

                                <i class="bi bi-star-fill"></i>

                                <?php echo $review['rating']; ?>.0

                            </div>

                        </div>


                        <p class="review-message">

                            <?php

                            echo nl2br(
                                htmlspecialchars(
                                    $review['review_text']
                                )
                            );

                            ?>

                        </p>


                    </div>

                <?php } ?>


            <?php } else { ?>


                <div class="no-reviews-card">

                    <div>

                        <i class="bi bi-chat-heart"></i>

                    </div>

                    <h3>
                        No Reviews Yet
                    </h3>

                    <p>
                        Be the first customer to share your experience.
                    </p>

                </div>


            <?php } ?>

        </div>

    </div>

</section>



<!-- =========================================
     FOOTER
========================================= -->

<footer class="modern-product-footer">

    <div class="container">

        <div>

            <strong>
                ElectroMart
            </strong>

            <span>
                Smart Shopping. Better Technology.
            </span>

        </div>

        <span>
            © 2026 ElectroMart. All Rights Reserved.
        </span>

    </div>

</footer>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
></script>


<!-- Product JS -->

<script src="assets/js/product-details.js"></script>


</body>

</html>