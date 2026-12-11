<?php
session_start();

/* =========================================
   CHECK CART
========================================= */

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}


/* =========================================
   CALCULATE CART TOTAL
========================================= */

$cartTotal = 0;
$cartCount = 0;

foreach ($_SESSION['cart'] as $item) {

    $cartTotal += $item['price'] * $item['quantity'];

    $cartCount += $item['quantity'];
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

    <title>ElectroMart | Checkout</title>


    <!-- BOOTSTRAP -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- BOOTSTRAP ICONS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet"
    >


    <!-- GOOGLE FONT -->

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- GLOBAL CSS -->

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >


    <!-- CHECKOUT CSS -->

    <link
        rel="stylesheet"
        href="assets/css/checkout.css"
    >

</head>


<body>


<!-- =========================================
     CHECKOUT PAGE
========================================= -->

<section class="checkout-page">


    <div class="container">


        <!-- =====================================
             TOP HEADER
        ====================================== -->

        <div class="checkout-top">


            <!-- LOGO -->

            <a href="index.php" class="checkout-logo">

                Electro<span>Mart</span>

            </a>


            <!-- SECURITY -->

            <div class="checkout-security">

                <i class="bi bi-shield-check"></i>

                <div>

                    <strong>Secure Checkout</strong>

                    <small>Your information is protected</small>

                </div>

            </div>

        </div>



        <!-- =====================================
             CHECKOUT PROGRESS
        ====================================== -->

        <div class="checkout-progress">


            <!-- STEP 1 -->

            <div class="progress-step completed">

                <div class="step-circle">

                    <i class="bi bi-check"></i>

                </div>

                <span>Cart</span>

            </div>


            <div class="progress-line completed-line"></div>


            <!-- STEP 2 -->

            <div class="progress-step active">

                <div class="step-circle">

                    2

                </div>

                <span>Details</span>

            </div>


            <div class="progress-line"></div>


            <!-- STEP 3 -->

            <div class="progress-step">

                <div class="step-circle">

                    3

                </div>

                <span>Payment</span>

            </div>


        </div>



        <!-- =====================================
             PAGE TITLE
        ====================================== -->

        <div class="checkout-title">


            <div>

                <div class="checkout-breadcrumb">

                    <a href="cart.php">Cart</a>

                    <i class="bi bi-chevron-right"></i>

                    <span>Checkout</span>

                </div>


                <h1>Complete Your Order</h1>

                <p>
                    Enter your delivery information to continue.
                </p>

            </div>


            <div class="checkout-order-number">

                <span>ORDER</span>

                <strong>#EM<?php echo date("dm"); ?>01</strong>

            </div>


        </div>



        <!-- =====================================
             MAIN CHECKOUT AREA
        ====================================== -->

        <div class="row g-4 align-items-start">


            <!-- =================================
                 LEFT SIDE
            ================================= -->

            <div class="col-lg-7">


                <!-- CUSTOMER CARD -->

                <div class="checkout-card">


                    <!-- CARD HEADER -->

                    <div class="card-heading">


                        <div class="heading-icon">

                            <i class="bi bi-person"></i>

                        </div>


                        <div>

                            <h3>Delivery Details</h3>

                            <p>
                                Where should we deliver your order?
                            </p>

                        </div>


                    </div>



                    <!-- FORM -->

                    <form
                        action="payment.php"
                        method="POST"
                        class="checkout-form"
                    >


                        <!-- FULL NAME -->

                        <div class="form-group full-width">

                            <label for="fullName">

                                <i class="bi bi-person"></i>

                                Full Name

                            </label>

                            <input
                                type="text"
                                id="fullName"
                                name="full_name"
                                placeholder="Enter your full name"
                                required
                            >

                        </div>



                        <!-- EMAIL + MOBILE -->

                        <div class="row">


                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="email">

                                        <i class="bi bi-envelope"></i>

                                        Email Address

                                    </label>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        placeholder="example@gmail.com"
                                        required
                                    >

                                </div>

                            </div>



                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="mobile">

                                        <i class="bi bi-phone"></i>

                                        Mobile Number

                                    </label>

                                    <input
                                        type="tel"
                                        id="mobile"
                                        name="mobile"
                                        placeholder="Enter mobile number"
                                        maxlength="10"
                                        required
                                    >

                                </div>

                            </div>


                        </div>



                        <!-- ADDRESS -->

                        <div class="form-group full-width">


                            <label for="address">

                                <i class="bi bi-geo-alt"></i>

                                Delivery Address

                            </label>


                            <textarea
                                id="address"
                                name="address"
                                rows="4"
                                placeholder="House / Flat No., Street, Area..."
                                required
                            ></textarea>


                        </div>



                        <!-- CITY + STATE -->

                        <div class="row">


                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="city">

                                        <i class="bi bi-buildings"></i>

                                        City

                                    </label>


                                    <input
                                        type="text"
                                        id="city"
                                        name="city"
                                        placeholder="Enter city"
                                        required
                                    >

                                </div>

                            </div>



                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="state">

                                        <i class="bi bi-map"></i>

                                        State

                                    </label>


                                    <input
                                        type="text"
                                        id="state"
                                        name="state"
                                        placeholder="Enter state"
                                        required
                                    >

                                </div>

                            </div>


                        </div>



                        <!-- PINCODE -->

                        <div class="form-group full-width">

                            <label for="pincode">

                                <i class="bi bi-pin-map"></i>

                                Pincode

                            </label>


                            <input
                                type="text"
                                id="pincode"
                                name="pincode"
                                placeholder="Enter 6-digit pincode"
                                maxlength="6"
                                pattern="[0-9]{6}"
                                required
                            >

                        </div>



                        <!-- DELIVERY INFO -->

                        <div class="delivery-info">


                            <div class="delivery-info-icon">

                                <i class="bi bi-truck"></i>

                            </div>


                            <div>

                                <strong>Free Delivery</strong>

                                <p>
                                    Your order will be delivered safely to your address.
                                </p>

                            </div>


                        </div>



                        <!-- CONTINUE BUTTON -->

                        <button
                            type="submit"
                            class="continue-payment-btn"
                        >

                            <span>

                                Continue To Payment

                            </span>


                            <i class="bi bi-arrow-right"></i>

                        </button>


                    </form>


                </div>



                <!-- TRUST SECTION -->

                <div class="checkout-trust">


                    <div class="trust-item">

                        <i class="bi bi-shield-lock"></i>

                        <div>

                            <strong>Secure</strong>

                            <span>Protected Checkout</span>

                        </div>

                    </div>



                    <div class="trust-item">

                        <i class="bi bi-truck"></i>

                        <div>

                            <strong>Fast Delivery</strong>

                            <span>Safe & Reliable</span>

                        </div>

                    </div>



                    <div class="trust-item">

                        <i class="bi bi-headset"></i>

                        <div>

                            <strong>Support</strong>

                            <span>We're Here To Help</span>

                        </div>

                    </div>


                </div>


            </div>



            <!-- =================================
                 RIGHT SIDE
            ================================= -->

            <div class="col-lg-5">


                <div class="checkout-summary">


                    <!-- SUMMARY HEADER -->

                    <div class="summary-heading">


                        <div>

                            <span>Your Order</span>

                            <h3>Order Summary</h3>

                        </div>


                        <div class="summary-item-count">

                            <?php echo $cartCount; ?>

                            Items

                        </div>


                    </div>



                    <!-- PRODUCTS -->

                    <div class="checkout-products">


                        <?php foreach ($_SESSION['cart'] as $item) { ?>


                            <div class="checkout-product">


                                <!-- PRODUCT IMAGE -->

                                <div class="checkout-product-image">

                                    <img
                                        src="assets/images/products/<?php echo htmlspecialchars($item['image']); ?>"
                                        alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                    >

                                    <span class="product-qty">

                                        <?php echo $item['quantity']; ?>

                                    </span>

                                </div>



                                <!-- PRODUCT DETAILS -->

                                <div class="checkout-product-details">


                                    <h5>

                                        <?php echo htmlspecialchars(
                                            $item['product_name']
                                        ); ?>

                                    </h5>


                                    <span>

                                        Qty:
                                        <?php echo $item['quantity']; ?>

                                    </span>


                                    <small>

                                        ₹<?php echo number_format(
                                            $item['price']
                                        ); ?>

                                        / item

                                    </small>


                                </div>



                                <!-- PRICE -->

                                <strong>

                                    ₹<?php echo number_format(
                                        $item['price'] *
                                        $item['quantity']
                                    ); ?>

                                </strong>


                            </div>


                        <?php } ?>


                    </div>



                    <!-- PRICE DETAILS -->

                    <div class="price-details">


                        <div class="summary-row">

                            <span>Items</span>

                            <strong>
                                <?php echo $cartCount; ?>
                            </strong>

                        </div>



                        <div class="summary-row">

                            <span>Subtotal</span>

                            <strong>
                                ₹<?php echo number_format($cartTotal); ?>
                            </strong>

                        </div>



                        <div class="summary-row">

                            <span>Delivery</span>

                            <strong class="free-delivery">

                                FREE

                            </strong>

                        </div>


                    </div>



                    <!-- TOTAL -->

                    <div class="total-box">


                        <div>

                            <span>Total Amount</span>

                            <small>Including all charges</small>

                        </div>


                        <strong>

                            ₹<?php echo number_format($cartTotal); ?>

                        </strong>


                    </div>



                    <!-- BACK TO CART -->

                    <a
                        href="cart.php"
                        class="back-cart-btn"
                    >

                        <i class="bi bi-arrow-left"></i>

                        Back To Cart

                    </a>



                    <!-- PAYMENT SECURITY -->

                    <div class="payment-security">

                        <i class="bi bi-lock-fill"></i>

                        <span>
                            Your payment information is encrypted and secure.
                        </span>

                    </div>


                </div>


            </div>


        </div>


    </div>


</section>



<!-- BOOTSTRAP JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>