<?php

session_start();

// =========================================
// GET ORDER ID FROM URL
// =========================================

$order_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// =========================================
// CLEAR CART AFTER SUCCESSFUL ORDER
// =========================================

$_SESSION['cart'] = [];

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
        ElectroMart | Order Successful
    </title>


    <!-- Bootstrap CSS -->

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
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- Global CSS -->

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >


    <!-- Order Success CSS -->

    <link
        rel="stylesheet"
        href="assets/css/order-success.css"
    >

</head>


<body>


<!-- =========================================
     SUCCESS PAGE
========================================= -->

<section class="order-success-section">

    <!-- Decorative Background -->

    <div class="success-bg-circle circle-one"></div>

    <div class="success-bg-circle circle-two"></div>

    <div class="success-bg-circle circle-three"></div>


    <div class="container">

        <div class="success-wrapper">


            <!-- =================================
                 SUCCESS CARD
            ================================= -->

            <div class="success-card">


                <!-- TOP BRAND -->

                <div class="success-brand">

                    <a href="index.php">

                        Electro<span>Mart</span>

                    </a>

                </div>


                <!-- =================================
                     SUCCESS ICON
                ================================= -->

                <div class="success-icon-wrapper">

                    <div class="success-icon-ring">

                        <i class="bi bi-check-lg"></i>

                    </div>

                    <span class="success-spark spark-one"></span>

                    <span class="success-spark spark-two"></span>

                    <span class="success-spark spark-three"></span>

                    <span class="success-spark spark-four"></span>

                </div>


                <!-- =================================
                     SUCCESS MESSAGE
                ================================= -->

                <div class="success-content">

                    <span class="success-label">

                        <i class="bi bi-patch-check-fill"></i>

                        Order Confirmed

                    </span>


                    <h1>

                        Order Placed
                        <span>Successfully!</span>

                    </h1>


                    <p>

                        Thank you for shopping with
                        <strong>ElectroMart</strong>.

                        Your order has been received and
                        is now being processed.

                    </p>

                </div>


                <!-- =================================
                     ORDER NUMBER
                ================================= -->

                <?php if ($order_id > 0) { ?>

                    <div class="order-number-card">

                        <div class="order-number-icon">

                            <i class="bi bi-receipt"></i>

                        </div>


                        <div class="order-number-content">

                            <span>
                                Order ID
                            </span>

                            <strong>

                                #EM-<?php echo $order_id; ?>

                            </strong>

                        </div>


                        <div class="order-status">

                            <i class="bi bi-check-circle-fill"></i>

                            Confirmed

                        </div>

                    </div>

                <?php } ?>


                <!-- =================================
                     ORDER PROGRESS
                ================================= -->

                <div class="order-progress">


                    <div class="progress-line"></div>


                    <!-- STEP 1 -->

                    <div class="progress-step active">

                        <div class="progress-icon">

                            <i class="bi bi-check-lg"></i>

                        </div>

                        <span>
                            Order Placed
                        </span>

                    </div>


                    <!-- STEP 2 -->

                    <div class="progress-step active">

                        <div class="progress-icon">

                            <i class="bi bi-box-seam"></i>

                        </div>

                        <span>
                            Processing
                        </span>

                    </div>


                    <!-- STEP 3 -->

                    <div class="progress-step">

                        <div class="progress-icon">

                            <i class="bi bi-truck"></i>

                        </div>

                        <span>
                            Shipped
                        </span>

                    </div>


                    <!-- STEP 4 -->

                    <div class="progress-step">

                        <div class="progress-icon">

                            <i class="bi bi-house-check"></i>

                        </div>

                        <span>
                            Delivered
                        </span>

                    </div>

                </div>


                <!-- =================================
                     INFORMATION BOXES
                ================================= -->

                <div class="success-info-grid">


                    <!-- SUPPORT -->

                    <div class="success-info-box">

                        <div class="info-icon">

                            <i class="bi bi-headset"></i>

                        </div>

                        <div>

                            <h5>
                                Need Help?
                            </h5>

                            <p>
                                Our support team is here for you.
                            </p>

                        </div>

                    </div>


                    <!-- DELIVERY -->

                    <div class="success-info-box">

                        <div class="info-icon">

                            <i class="bi bi-lightning-charge"></i>

                        </div>

                        <div>

                            <h5>
                                Fast Delivery
                            </h5>

                            <p>
                                Your order will be processed soon.
                            </p>

                        </div>

                    </div>

                </div>


                <!-- =================================
                     ACTION BUTTONS
                ================================= -->

                <div class="success-buttons">


                    <a
                        href="shop.php"
                        class="continue-shopping-btn"
                    >

                        <i class="bi bi-bag-fill"></i>

                        Continue Shopping

                        <i class="bi bi-arrow-right"></i>

                    </a>


                    <?php if ($order_id > 0) { ?>

                        <a
                            href="invoice.php?id=<?php echo $order_id; ?>"
                            class="invoice-btn"
                        >

                            <i class="bi bi-file-earmark-pdf"></i>

                            Download Invoice

                        </a>

                    <?php } ?>


                </div>


                <!-- =================================
                     FOOTER MESSAGE
                ================================= -->

                <div class="success-footer">

                    <i class="bi bi-shield-check"></i>

                    Secure order • Trusted shopping • ElectroMart

                </div>


            </div>


        </div>

    </div>

</section>


</body>

</html>