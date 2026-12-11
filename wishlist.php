<?php
session_start();
include "includes/database.php";

/* =========================================
   USER LOGIN CHECK
========================================= */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];


/* =========================================
   REMOVE FROM WISHLIST
========================================= */

if (isset($_GET['remove'])) {

    $wishlist_id = (int) $_GET['remove'];

    mysqli_query(
        $conn,
        "DELETE FROM wishlist
         WHERE wishlist_id='$wishlist_id'
         AND user_id='$user_id'"
    );

    header("Location: wishlist.php");
    exit;
}


/* =========================================
   GET WISHLIST PRODUCTS
========================================= */

$query = "
SELECT
    wishlist.wishlist_id,
    products.id,
    products.product_name,
    products.brand,
    products.price,
    products.old_price,
    products.discount,
    products.rating,
    products.image
FROM wishlist
INNER JOIN products
ON wishlist.product_id = products.id
WHERE wishlist.user_id = '$user_id'
ORDER BY wishlist.wishlist_id DESC
";

$result = mysqli_query($conn, $query);

$totalWishlist = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Wishlist | ElectroMart</title>


<!-- Bootstrap -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">


<!-- Bootstrap Icons -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
rel="stylesheet">


<!-- Google Font -->

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
rel="stylesheet">


<style>

/* =========================================
   GLOBAL
========================================= */

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: #f6f9fd;
    color: #111827;
}


/* =========================================
   NAVBAR
========================================= */

.custom-navbar {
    min-height: 76px;

    background: rgba(255,255,255,0.96);

    border-bottom: 1px solid #e7edf5;

    box-shadow: 0 5px 25px rgba(15,23,42,0.05);
}

.logo {
    font-size: 25px;
    font-weight: 800;
    color: #111827 !important;
    text-decoration: none;
}

.logo span {
    color: #087cf5;
}

.navbar-nav {
    gap: 8px;
}

.nav-link {
    color: #475569 !important;

    font-size: 14px;
    font-weight: 500;

    padding: 10px 14px !important;

    border-radius: 10px;

    transition: 0.25s ease;
}

.nav-link:hover {
    color: #087cf5 !important;
    background: #eff6ff;
}

.nav-right {
    gap: 10px;
}

.nav-icon {
    position: relative;

    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid #e2e8f0;

    border-radius: 12px;

    color: #334155;

    text-decoration: none;

    background: #ffffff;

    transition: 0.25s ease;
}

.nav-icon:hover {
    color: #087cf5;
    border-color: #bfdbfe;
    background: #eff6ff;
}

.nav-icon i {
    font-size: 18px;
}

.cart-badge {
    position: absolute;

    top: -5px;
    right: -5px;

    min-width: 17px;
    height: 17px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #ef4444;
    color: white;

    font-size: 9px;
    font-weight: 700;
}

.login-btn {
    padding: 10px 20px;

    border: none;

    border-radius: 11px;

    font-size: 13px;
    font-weight: 600;

    background: #087cf5;
}


/* =========================================
   WISHLIST HERO
========================================= */

.wishlist-hero {

    position: relative;

    overflow: hidden;

    padding: 65px 0 75px;

    background:
        radial-gradient(
            circle at 10% 20%,
            rgba(8,124,245,0.12),
            transparent 30%
        ),

        radial-gradient(
            circle at 90% 80%,
            rgba(124,58,237,0.10),
            transparent 30%
        ),

        linear-gradient(
            135deg,
            #ffffff,
            #f1f7ff
        );
}


/* Decorative circles */

.hero-circle {
    position: absolute;

    border-radius: 50%;

    pointer-events: none;
}

.hero-circle.one {
    width: 260px;
    height: 260px;

    right: -100px;
    top: -120px;

    border: 35px solid rgba(8,124,245,0.05);
}

.hero-circle.two {
    width: 180px;
    height: 180px;

    left: -90px;
    bottom: -100px;

    background: rgba(6,182,212,0.05);
}


/* Hero content */

.wishlist-hero-content {
    position: relative;
    z-index: 2;
}

.wishlist-mini-label {

    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 8px 15px;

    margin-bottom: 18px;

    border: 1px solid #dbeafe;

    border-radius: 30px;

    background: rgba(255,255,255,0.85);

    color: #087cf5;

    font-size: 11px;
    font-weight: 700;

    letter-spacing: 0.5px;
}

.wishlist-mini-label i {
    font-size: 14px;
}

.wishlist-hero h1 {

    margin: 0 0 12px;

    color: #0f172a;

    font-size: 46px;
    font-weight: 800;

    letter-spacing: -1.5px;
}

.wishlist-hero h1 span {
    color: #087cf5;
}

.wishlist-hero p {

    max-width: 580px;

    margin: 0;

    color: #64748b;

    font-size: 14px;
    line-height: 1.8;
}


/* =========================================
   SAVED COUNT BOX
========================================= */

.saved-summary {

    position: relative;
    z-index: 3;

    margin-top: -32px;
}

.saved-summary-box {

    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 20px;

    padding: 22px 28px;

    border: 1px solid #e2e8f0;

    border-radius: 18px;

    background: #ffffff;

    box-shadow:
        0 15px 45px rgba(15,23,42,0.08);
}

.saved-left {

    display: flex;
    align-items: center;

    gap: 15px;
}

.saved-icon {

    width: 48px;
    height: 48px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 14px;

    background: #fff1f2;

    color: #e11d48;

    font-size: 21px;
}

.saved-left strong {

    display: block;

    color: #0f172a;

    font-size: 15px;
}

.saved-left small {

    display: block;

    margin-top: 3px;

    color: #94a3b8;

    font-size: 11px;
}

.saved-number {

    color: #087cf5;

    font-size: 28px;
    font-weight: 800;
}


/* =========================================
   WISHLIST SECTION
========================================= */

.wishlist-section {

    padding: 60px 0 90px;
}


/* =========================================
   PRODUCT CARD
========================================= */

.wishlist-card {

    position: relative;

    height: 100%;

    overflow: hidden;

    border: 1px solid #e5eaf1;

    border-radius: 22px;

    background: #ffffff;

    box-shadow:
        0 10px 30px rgba(15,23,42,0.05);

    transition:
        transform 0.35s ease,
        box-shadow 0.35s ease,
        border-color 0.35s ease;
}

.wishlist-card:hover {

    transform: translateY(-8px);

    border-color: #bfdbfe;

    box-shadow:
        0 22px 50px rgba(15,23,42,0.11);
}


/* =========================================
   IMAGE AREA
========================================= */

.wishlist-image-box {

    position: relative;

    height: 245px;

    display: flex;

    align-items: center;
    justify-content: center;

    padding: 25px;

    overflow: hidden;

    background:
        radial-gradient(
            circle at center,
            #ffffff 0%,
            #f4f8fd 75%
        );
}

.wishlist-image-box::after {

    content: "";

    position: absolute;

    width: 170px;
    height: 170px;

    border-radius: 50%;

    background: rgba(8,124,245,0.05);

    pointer-events: none;
}

.wishlist-image {

    position: relative;

    z-index: 2;

    width: 100%;
    height: 190px;

    object-fit: contain;

    transition: transform 0.4s ease;

    filter:
        drop-shadow(
            0 15px 15px rgba(15,23,42,0.12)
        );
}

.wishlist-card:hover .wishlist-image {

    transform: scale(1.07) translateY(-4px);
}


/* =========================================
   DISCOUNT BADGE
========================================= */

.wishlist-badge {

    position: absolute;

    z-index: 5;

    top: 16px;
    left: 16px;

    padding: 6px 10px;

    border-radius: 8px;

    background: #087cf5;

    color: #ffffff;

    font-size: 10px;
    font-weight: 700;

    box-shadow:
        0 6px 15px rgba(8,124,245,0.22);
}


/* =========================================
   REMOVE BUTTON
========================================= */

.wishlist-remove-btn {

    position: absolute;

    z-index: 10;

    top: 15px;
    right: 15px;

    width: 34px;
    height: 34px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: rgba(255,255,255,0.95);

    color: #94a3b8;

    text-decoration: none;

    box-shadow:
        0 5px 15px rgba(15,23,42,0.10);

    transition: 0.25s ease;
}

.wishlist-remove-btn:hover {

    background: #fff1f2;

    color: #e11d48;

    transform: rotate(90deg);
}

.wishlist-remove-btn i {
    font-size: 13px;
}


/* =========================================
   CARD CONTENT
========================================= */

.wishlist-content {

    padding: 20px 20px 22px;
}

.wishlist-brand {

    display: inline-block;

    margin-bottom: 6px;

    color: #087cf5;

    font-size: 10px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: 1px;
}

.wishlist-name {

    min-height: 45px;

    margin-bottom: 8px;
}

.wishlist-name-link {

    color: #172033;

    text-decoration: none;

    font-size: 15px;

    font-weight: 700;

    line-height: 1.5;

    transition: 0.2s ease;
}

.wishlist-name-link:hover {
    color: #087cf5;
}


/* =========================================
   RATING
========================================= */

.wishlist-rating {

    display: flex;

    align-items: center;

    gap: 8px;

    margin-bottom: 12px;

    color: #94a3b8;

    font-size: 10px;
}

.stars {

    color: #f59e0b;

    letter-spacing: 1px;

    font-size: 12px;
}


/* =========================================
   PRICE
========================================= */

.wishlist-price {

    display: flex;

    align-items: center;

    gap: 9px;

    margin-bottom: 17px;
}

.current-price {

    color: #0f172a;

    font-size: 19px;

    font-weight: 800;
}

.old-price {

    color: #94a3b8;

    font-size: 11px;

    text-decoration: line-through;
}


/* =========================================
   VIEW PRODUCT BUTTON
========================================= */

.wishlist-view-btn {

    width: 100%;

    display: flex;

    align-items: center;
    justify-content: center;

    gap: 8px;

    padding: 11px;

    border-radius: 11px;

    background: #eff6ff;

    color: #087cf5;

    text-decoration: none;

    font-size: 11px;

    font-weight: 700;

    transition: 0.3s ease;
}

.wishlist-view-btn:hover {

    background: #087cf5;

    color: #ffffff;

    box-shadow:
        0 8px 20px rgba(8,124,245,0.20);
}


/* =========================================
   EMPTY WISHLIST
========================================= */

.empty-wishlist {

    position: relative;

    max-width: 760px;

    margin: 10px auto 0;

    padding: 65px 30px;

    text-align: center;

    overflow: hidden;

    border: 1px solid #e3eaf3;

    border-radius: 30px;

    background: #ffffff;

    box-shadow:
        0 20px 55px rgba(15,23,42,0.07);
}


/* decorative background */

.empty-wishlist::before {

    content: "";

    position: absolute;

    width: 280px;
    height: 280px;

    left: -150px;
    top: -160px;

    border-radius: 50%;

    background: rgba(8,124,245,0.05);
}

.empty-wishlist::after {

    content: "";

    position: absolute;

    width: 220px;
    height: 220px;

    right: -120px;
    bottom: -130px;

    border-radius: 50%;

    background: rgba(124,58,237,0.05);
}


/* heart */

.empty-heart {

    position: relative;
    z-index: 2;

    width: 95px;
    height: 95px;

    display: flex;

    align-items: center;
    justify-content: center;

    margin: 0 auto 25px;

    border-radius: 50%;

    background:
        linear-gradient(
            135deg,
            #eff6ff,
            #f5f3ff
        );

    box-shadow:
        0 15px 35px rgba(8,124,245,0.10);
}

.empty-heart i {

    color: #087cf5;

    font-size: 43px;

    animation: heartPulse 2s ease-in-out infinite;
}

@keyframes heartPulse {

    0%,100% {
        transform: scale(1);
    }

    50% {
        transform: scale(1.12);
    }
}


.empty-wishlist h2 {

    position: relative;
    z-index: 2;

    margin-bottom: 10px;

    color: #0f172a;

    font-size: 27px;

    font-weight: 800;
}

.empty-wishlist p {

    position: relative;
    z-index: 2;

    max-width: 480px;

    margin: 0 auto 25px;

    color: #64748b;

    font-size: 13px;

    line-height: 1.8;
}


/* Empty button */

.start-shopping-btn {

    position: relative;
    z-index: 2;

    display: inline-flex;

    align-items: center;

    gap: 9px;

    padding: 12px 22px;

    border-radius: 12px;

    background:
        linear-gradient(
            135deg,
            #087cf5,
            #06b6d4
        );

    color: #ffffff;

    text-decoration: none;

    font-size: 12px;

    font-weight: 700;

    box-shadow:
        0 10px 25px rgba(8,124,245,0.22);

    transition: 0.3s ease;
}

.start-shopping-btn:hover {

    color: #ffffff;

    transform: translateY(-3px);

    box-shadow:
        0 15px 30px rgba(8,124,245,0.28);
}


/* =========================================
   FOOTER
========================================= */

.main-footer {

    padding: 28px 0;

    background: #0f172a;

    color: #ffffff;
}

.footer-bottom {

    text-align: center;
}

.copyright {

    color: #94a3b8;

    font-size: 11px;
}


/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 991px) {

    .wishlist-hero h1 {
        font-size: 38px;
    }

    .navbar-nav {
        padding: 15px 0;
    }

    .nav-right {
        padding-bottom: 15px;
    }

}


@media (max-width: 767px) {

    .wishlist-hero {

        padding: 45px 0 65px;

    }

    .wishlist-hero h1 {

        font-size: 32px;

    }

    .wishlist-hero p {

        font-size: 12px;

    }

    .saved-summary-box {

        padding: 18px;

    }

    .saved-number {

        font-size: 23px;

    }

    .wishlist-section {

        padding: 45px 0 70px;

    }

    .wishlist-image-box {

        height: 230px;

    }

    .empty-wishlist {

        padding: 50px 20px;

    }

    .empty-wishlist h2 {

        font-size: 23px;

    }

}


@media (max-width: 480px) {

    .logo {
        font-size: 21px;
    }

    .wishlist-hero h1 {
        font-size: 28px;
    }

    .saved-left strong {
        font-size: 13px;
    }

    .saved-left small {
        font-size: 9px;
    }

    .saved-number {
        font-size: 20px;
    }

}

</style>

</head>


<body>


<!-- =========================================
     NAVBAR
========================================= -->

<nav class="navbar navbar-expand-lg custom-navbar sticky-top">

    <div class="container">

        <a class="navbar-brand logo" href="index.php">
            Electro<span>Mart</span>
        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div
            class="collapse navbar-collapse"
            id="mainNavbar">


            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="shop.php">
                        Shop
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Categories
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="contact.php">
                        Contact
                    </a>
                </li>

            </ul>


            <div class="nav-right d-flex align-items-center">


                <a
                    href="wishlist.php"
                    class="nav-icon"
                    title="Wishlist">

                    <i
                        class="bi bi-heart-fill"
                        style="color:#dc3545;">
                    </i>

                </a>


                <a
                    href="cart.php"
                    class="nav-icon cart-icon"
                    title="Shopping Cart">

                    <i class="bi bi-cart3"></i>

                    <span class="cart-badge">
                        0
                    </span>

                </a>


                <a
                    href="logout.php"
                    class="btn btn-primary login-btn">

                    Logout

                </a>

            </div>

        </div>

    </div>

</nav>



<!-- =========================================
     WISHLIST HERO
========================================= -->

<section class="wishlist-hero">


    <div class="hero-circle one"></div>

    <div class="hero-circle two"></div>


    <div class="container">

        <div class="wishlist-hero-content">


            <div class="wishlist-mini-label">

                <i class="bi bi-heart-fill"></i>

                YOUR PERSONAL COLLECTION

            </div>


            <h1>

                My <span>Wishlist</span>

            </h1>


            <p>

                Keep the products you love in one place.
                Save your favourite gadgets and come back
                whenever you're ready to upgrade your digital lifestyle.

            </p>


        </div>

    </div>

</section>



<!-- =========================================
     SAVED SUMMARY
========================================= -->

<section class="saved-summary">

    <div class="container">

        <div class="saved-summary-box">


            <div class="saved-left">

                <div class="saved-icon">

                    <i class="bi bi-heart-fill"></i>

                </div>


                <div>

                    <strong>
                        Your Saved Collection
                    </strong>

                    <small>
                        Products you've saved for later
                    </small>

                </div>

            </div>


            <div class="saved-number">

                <?php echo $totalWishlist; ?>

            </div>


        </div>

    </div>

</section>



<!-- =========================================
     WISHLIST PRODUCTS
========================================= -->

<section class="wishlist-section">

    <div class="container">


        <?php if ($totalWishlist > 0) { ?>


            <div class="row g-4">


                <?php while ($item = mysqli_fetch_assoc($result)) { ?>


                    <div class="col-xl-3 col-lg-4 col-md-6">


                        <div class="wishlist-card">


                            <!-- REMOVE -->

                            <a
                                href="wishlist.php?remove=<?php echo $item['wishlist_id']; ?>"
                                class="wishlist-remove-btn"
                                onclick="return confirm('Remove this product from wishlist?');">

                                <i class="bi bi-x-lg"></i>

                            </a>


                            <!-- DISCOUNT -->

                            <?php if ($item['discount'] > 0) { ?>

                                <span class="wishlist-badge">

                                    -<?php echo $item['discount']; ?>%

                                </span>

                            <?php } ?>


                            <!-- IMAGE -->

                            <div class="wishlist-image-box">

                                <a
                                    href="product-details.php?id=<?php echo $item['id']; ?>">

                                    <img
                                        src="assets/images/products/<?php echo htmlspecialchars($item['image']); ?>"
                                        alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                        class="wishlist-image">

                                </a>

                            </div>


                            <!-- CONTENT -->

                            <div class="wishlist-content">


                                <small class="wishlist-brand">

                                    <?php
                                    echo htmlspecialchars(
                                        $item['brand']
                                    );
                                    ?>

                                </small>


                                <h5 class="wishlist-name">

                                    <a
                                        href="product-details.php?id=<?php echo $item['id']; ?>"
                                        class="wishlist-name-link">

                                        <?php
                                        echo htmlspecialchars(
                                            $item['product_name']
                                        );
                                        ?>

                                    </a>

                                </h5>


                                <!-- RATING -->

                                <div class="wishlist-rating">

                                    <span class="stars">
                                        ★★★★★
                                    </span>

                                    <span>

                                        <?php
                                        echo $item['rating'];
                                        ?>
                                        Rating

                                    </span>

                                </div>


                                <!-- PRICE -->

                                <div class="wishlist-price">


                                    <?php if (!empty($item['old_price'])) { ?>

                                        <span class="old-price">

                                            ₹<?php
                                            echo number_format(
                                                $item['old_price']
                                            );
                                            ?>

                                        </span>

                                    <?php } ?>


                                    <span class="current-price">

                                        ₹<?php
                                        echo number_format(
                                            $item['price']
                                        );
                                        ?>

                                    </span>


                                </div>


                                <!-- VIEW -->

                                <a
                                    href="product-details.php?id=<?php echo $item['id']; ?>"
                                    class="wishlist-view-btn">

                                    <i class="bi bi-eye"></i>

                                    View Product

                                </a>


                            </div>

                        </div>

                    </div>


                <?php } ?>


            </div>


        <?php } else { ?>


            <!-- =====================================
                 EMPTY WISHLIST
            ====================================== -->


            <div class="empty-wishlist">


                <div class="empty-heart">

                    <i class="bi bi-heart"></i>

                </div>


                <h2>

                    Your Wishlist Is Waiting

                </h2>


                <p>

                    You haven't saved anything yet.
                    Explore ElectroMart and add the gadgets
                    you love to your personal collection.

                </p>


                <a
                    href="shop.php"
                    class="start-shopping-btn">

                    <i class="bi bi-bag"></i>

                    Start Exploring

                    <i class="bi bi-arrow-right"></i>

                </a>


            </div>


        <?php } ?>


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