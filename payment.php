<?php

session_start();

include "includes/database.php";


// =====================================================
// LOGIN CHECK
// =====================================================

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


// =====================================================
// CART CHECK
// =====================================================

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}


// =====================================================
// CALCULATE CART TOTAL
// =====================================================

$cartTotal = 0;
$cartCount = 0;

foreach ($_SESSION['cart'] as $item) {

    $cartTotal += $item['price'] * $item['quantity'];

    $cartCount += $item['quantity'];
}


// =====================================================
// SAVE CHECKOUT DATA
// =====================================================

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['full_name'])) {

    $_SESSION['checkout'] = [

        "name"     => $_POST['full_name'],
        "email"    => $_POST['email'],
        "mobile"   => $_POST['mobile'],
        "address"  => $_POST['address'],
        "city"     => $_POST['city'],
        "state"     => $_POST['state'],
        "pincode"  => $_POST['pincode'],
        "total"    => $cartTotal

    ];
}


// =====================================================
// CHECK CHECKOUT DATA
// =====================================================

if (!isset($_SESSION['checkout'])) {

    header("Location: checkout.php");

    exit;
}


$checkout = $_SESSION['checkout'];


// =====================================================
// PLACE ORDER
// =====================================================

if (isset($_POST['place_order'])) {

    if (!isset($_POST['payment_method'])) {

        $paymentError = "Please select a payment method.";

    } else {

        $payment_method = strtoupper(
            mysqli_real_escape_string(
                $conn,
                $_POST['payment_method']
            )
        );


        // USER ID

        $user_id = $_SESSION['user_id'];


        // ORDER NUMBER

        $order_number = "ORD" . time() . rand(100, 999);


        // CUSTOMER DATA

        $customer_name = mysqli_real_escape_string(
            $conn,
            $checkout['name']
        );

        $email = mysqli_real_escape_string(
            $conn,
            $checkout['email']
        );

        $mobile = mysqli_real_escape_string(
            $conn,
            $checkout['mobile']
        );

        $address = mysqli_real_escape_string(
            $conn,
            $checkout['address']
        );

        $city = mysqli_real_escape_string(
            $conn,
            $checkout['city']
        );

        $state = mysqli_real_escape_string(
            $conn,
            $checkout['state']
        );

        $pincode = mysqli_real_escape_string(
            $conn,
            $checkout['pincode']
        );

        $total_amount = $checkout['total'];


        // =================================================
        // INSERT ORDER
        // =================================================

        $insertOrder = mysqli_query(
            $conn,
            "
            INSERT INTO orders
            (
                order_number,
                user_id,
                full_name,
                email,
                mobile,
                address,
                city,
                state,
                pincode,
                payment_method,
                total_amount
            )
            VALUES
            (
                '$order_number',
                '$user_id',
                '$customer_name',
                '$email',
                '$mobile',
                '$address',
                '$city',
                '$state',
                '$pincode',
                '$payment_method',
                '$total_amount'
            )
            "
        );


        if ($insertOrder) {

            $order_id = mysqli_insert_id($conn);


            // =================================================
            // INSERT ORDER ITEMS
            // =================================================

            if (!empty($_SESSION['cart'])) {

                foreach ($_SESSION['cart'] as $item) {

                    $product_id = 0;


                    if (isset($item['product_id'])) {

                        $product_id = intval(
                            $item['product_id']
                        );

                    } elseif (isset($item['id'])) {

                        $product_id = intval(
                            $item['id']
                        );
                    }


                    $quantity = isset($item['quantity'])
                        ? intval($item['quantity'])
                        : 1;


                    if ($product_id <= 0) {
                        continue;
                    }


                    // PRODUCT DATA

                    $productQuery = mysqli_query(
                        $conn,
                        "
                        SELECT
                            id,
                            product_name,
                            price
                        FROM products
                        WHERE id = '$product_id'
                        LIMIT 1
                        "
                    );


                    if (!$productQuery) {

                        die(
                            "Product Query Error: "
                            . mysqli_error($conn)
                        );
                    }


                    if (mysqli_num_rows($productQuery) == 0) {
                        continue;
                    }


                    $product = mysqli_fetch_assoc(
                        $productQuery
                    );


                    $product_name = mysqli_real_escape_string(
                        $conn,
                        $product['product_name']
                    );


                    $price = floatval(
                        $product['price']
                    );


                    $subtotal = $price * $quantity;


                    // INSERT ORDER ITEM

                    $insertItem = mysqli_query(
                        $conn,
                        "
                        INSERT INTO order_items
                        (
                            order_id,
                            product_id,
                            product_name,
                            price,
                            quantity,
                            subtotal
                        )
                        VALUES
                        (
                            '$order_id',
                            '$product_id',
                            '$product_name',
                            '$price',
                            '$quantity',
                            '$subtotal'
                        )
                        "
                    );


                    if (!$insertItem) {

                        die(
                            "Order Item Error: "
                            . mysqli_error($conn)
                        );
                    }
                }
            }


            // =================================================
            // INSERT PAYMENT
            // =================================================

            $insertPayment = mysqli_query(
                $conn,
                "
                INSERT INTO payments
                (
                    order_id,
                    payment_method,
                    payment_amount,
                    payment_status
                )
                VALUES
                (
                    '$order_id',
                    '$payment_method',
                    '$total_amount',
                    'Pending'
                )
                "
            );


            // =================================================
            // CLEAR CART
            // =================================================

            unset($_SESSION['cart']);

            unset($_SESSION['checkout']);


            // =================================================
            // ORDER SUCCESS
            // =================================================

            header(
                "Location: order_success.php?id="
                . $order_id
            );

            exit;

        } else {

            $paymentError =
                "Error placing order: "
                . mysqli_error($conn);
        }
    }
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
        ElectroMart | Payment
    </title>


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


    <!-- PAYMENT CSS -->

    <link
        rel="stylesheet"
        href="assets/css/payment.css"
    >

</head>


<body>


<!-- =====================================================
     PAYMENT PAGE
===================================================== -->

<section class="payment-page">

    <div class="container">


        <!-- =================================================
             TOP AREA
        ================================================= -->

        <div class="payment-top">

            <div>

                <div class="payment-breadcrumb">

                    <a href="cart.php">
                        Cart
                    </a>

                    <i class="bi bi-chevron-right"></i>

                    <a href="checkout.php">
                        Checkout
                    </a>

                    <i class="bi bi-chevron-right"></i>

                    <span>
                        Payment
                    </span>

                </div>


                <h1>
                    Complete Your Payment
                </h1>

                <p>
                    Choose your preferred payment method and place your order.
                </p>

            </div>


            <div class="secure-payment">

                <div class="secure-icon">

                    <i class="bi bi-shield-check"></i>

                </div>

                <div>

                    <strong>
                        Secure Checkout
                    </strong>

                    <span>
                        Your information is protected
                    </span>

                </div>

            </div>

        </div>



        <!-- =================================================
             PAYMENT STEPS
        ================================================= -->

        <div class="payment-steps">

            <div class="step completed">

                <div class="step-number">
                    <i class="bi bi-check-lg"></i>
                </div>

                <span>
                    Cart
                </span>

            </div>


            <div class="step-line active"></div>


            <div class="step completed">

                <div class="step-number">
                    <i class="bi bi-check-lg"></i>
                </div>

                <span>
                    Checkout
                </span>

            </div>


            <div class="step-line active"></div>


            <div class="step current">

                <div class="step-number">
                    3
                </div>

                <span>
                    Payment
                </span>

            </div>


            <div class="step-line"></div>


            <div class="step">

                <div class="step-number">
                    4
                </div>

                <span>
                    Complete
                </span>

            </div>

        </div>



        <!-- =================================================
             ERROR
        ================================================= -->

        <?php if (isset($paymentError)) { ?>

            <div class="payment-error">

                <i class="bi bi-exclamation-circle"></i>

                <?php echo htmlspecialchars($paymentError); ?>

            </div>

        <?php } ?>



        <!-- =================================================
             MAIN PAYMENT AREA
        ================================================= -->

        <div class="row g-4 payment-layout">


            <!-- =================================================
                 LEFT
            ================================================= -->

            <div class="col-lg-8">

                <div class="payment-main-card">


                    <div class="payment-card-title">

                        <div class="title-icon">

                            <i class="bi bi-wallet2"></i>

                        </div>

                        <div>

                            <h2>
                                Choose Payment Method
                            </h2>

                            <p>
                                Select one option to continue
                            </p>

                        </div>

                    </div>



                    <!-- PAYMENT FORM -->

                    <form
                        action="payment.php"
                        method="POST"
                        id="paymentForm"
                    >


                        <!-- =================================================
                             UPI
                        ================================================= -->

                        <label
                            class="payment-method"
                            for="upi"
                        >

                            <input
                                type="radio"
                                name="payment_method"
                                value="upi"
                                id="upi"
                            >


                            <div class="method-icon upi-icon">

                                <i class="bi bi-phone"></i>

                            </div>


                            <div class="method-content">

                                <div class="method-title">

                                    <strong>
                                        UPI Payment
                                    </strong>

                                    <span class="recommended">
                                        Recommended
                                    </span>

                                </div>

                                <p>
                                    Pay instantly using your preferred UPI app.
                                </p>

                                <div class="method-apps">

                                    <span>
                                        Google Pay
                                    </span>

                                    <span>
                                        PhonePe
                                    </span>

                                    <span>
                                        Paytm
                                    </span>

                                </div>

                            </div>


                            <div class="method-radio">

                                <span></span>

                            </div>

                        </label>



                        <!-- =================================================
                             CARD
                        ================================================= -->

                        <label
                            class="payment-method"
                            for="card"
                        >

                            <input
                                type="radio"
                                name="payment_method"
                                value="card"
                                id="card"
                            >


                            <div class="method-icon card-icon">

                                <i class="bi bi-credit-card-2-front"></i>

                            </div>


                            <div class="method-content">

                                <div class="method-title">

                                    <strong>
                                        Credit / Debit Card
                                    </strong>

                                </div>

                                <p>
                                    Pay securely using your credit or debit card.
                                </p>

                                <div class="method-apps">

                                    <span>
                                        Visa
                                    </span>

                                    <span>
                                        Mastercard
                                    </span>

                                    <span>
                                        RuPay
                                    </span>

                                </div>

                            </div>


                            <div class="method-radio">

                                <span></span>

                            </div>

                        </label>



                        <!-- =================================================
                             COD
                        ================================================= -->

                        <label
                            class="payment-method"
                            for="cod"
                        >

                            <input
                                type="radio"
                                name="payment_method"
                                value="cod"
                                id="cod"
                            >


                            <div class="method-icon cod-icon">

                                <i class="bi bi-cash-coin"></i>

                            </div>


                            <div class="method-content">

                                <div class="method-title">

                                    <strong>
                                        Cash On Delivery
                                    </strong>

                                </div>

                                <p>
                                    Pay when your order is delivered to your address.
                                </p>

                                <div class="method-apps">

                                    <span>
                                        Easy
                                    </span>

                                    <span>
                                        Convenient
                                    </span>

                                </div>

                            </div>


                            <div class="method-radio">

                                <span></span>

                            </div>

                        </label>



                        <!-- =================================================
                             SECURITY BOX
                        ================================================= -->

                        <div class="payment-security-box">

                            <div class="security-small-icon">

                                <i class="bi bi-shield-lock"></i>

                            </div>

                            <div>

                                <strong>
                                    Safe & Secure Payment
                                </strong>

                                <p>
                                    Your payment information is securely processed
                                    for this demo checkout.
                                </p>

                            </div>

                        </div>



                        <!-- =================================================
                             PLACE ORDER
                        ================================================= -->

                        <button
                            type="submit"
                            name="place_order"
                            class="place-order-btn"
                        >

                            <span>

                                <i class="bi bi-lock-fill"></i>

                                Place Order Securely

                            </span>

                            <strong>

                                ₹<?php echo number_format($cartTotal); ?>

                                <i class="bi bi-arrow-right"></i>

                            </strong>

                        </button>


                    </form>

                </div>

            </div>



            <!-- =================================================
                 RIGHT ORDER SUMMARY
            ================================================= -->

            <div class="col-lg-4">

                <div class="payment-summary-card">


                    <!-- SUMMARY HEADER -->

                    <div class="summary-header">

                        <div>

                            <span>
                                ORDER SUMMARY
                            </span>

                            <h3>
                                Your Order
                            </h3>

                        </div>


                        <div class="summary-count">

                            <?php echo $cartCount; ?>

                            Items

                        </div>

                    </div>



                    <!-- PRODUCTS -->

                    <div class="summary-products">

                        <?php foreach ($_SESSION['cart'] as $item) { ?>

                            <div class="summary-product">


                                <div class="summary-product-image">

                                    <img
                                        src="assets/images/products/<?php echo htmlspecialchars($item['image']); ?>"
                                        alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                    >

                                    <span>

                                        <?php echo $item['quantity']; ?>

                                    </span>

                                </div>


                                <div class="summary-product-info">

                                    <strong>

                                        <?php echo htmlspecialchars(
                                            $item['product_name']
                                        ); ?>

                                    </strong>

                                    <span>

                                        ₹<?php echo number_format(
                                            $item['price']
                                        ); ?>

                                    </span>

                                </div>


                                <strong class="summary-product-total">

                                    ₹<?php echo number_format(
                                        $item['price'] * $item['quantity']
                                    ); ?>

                                </strong>

                            </div>

                        <?php } ?>

                    </div>



                    <!-- CUSTOMER -->

                    <div class="customer-mini-card">

                        <div class="customer-mini-icon">

                            <i class="bi bi-person"></i>

                        </div>

                        <div>

                            <span>
                                Delivering To
                            </span>

                            <strong>
                                <?php echo htmlspecialchars(
                                    $checkout['name']
                                ); ?>
                            </strong>

                            <small>

                                <?php echo htmlspecialchars(
                                    $checkout['city']
                                ); ?>,

                                <?php echo htmlspecialchars(
                                    $checkout['state']
                                ); ?>

                            </small>

                        </div>

                    </div>



                    <!-- PRICE -->

                    <div class="summary-prices">

                        <div>

                            <span>
                                Items
                            </span>

                            <strong>
                                <?php echo $cartCount; ?>
                            </strong>

                        </div>


                        <div>

                            <span>
                                Subtotal
                            </span>

                            <strong>
                                ₹<?php echo number_format(
                                    $cartTotal
                                ); ?>
                            </strong>

                        </div>


                        <div>

                            <span>
                                Delivery
                            </span>

                            <strong class="free">
                                FREE
                            </strong>

                        </div>

                    </div>



                    <!-- TOTAL -->

                    <div class="grand-total">

                        <div>

                            <span>
                                Total Amount
                            </span>

                            <small>
                                Inclusive of all charges
                            </small>

                        </div>

                        <strong>

                            ₹<?php echo number_format(
                                $cartTotal
                            ); ?>

                        </strong>

                    </div>



                    <!-- BACK -->

                    <a
                        href="checkout.php"
                        class="back-checkout"
                    >

                        <i class="bi bi-arrow-left"></i>

                        Back To Checkout

                    </a>


                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

const paymentMethods =
    document.querySelectorAll('.payment-method');

paymentMethods.forEach(function(method) {

    method.addEventListener('click', function() {

        paymentMethods.forEach(function(item) {

            item.classList.remove('selected');

        });

        method.classList.add('selected');

    });

});


// =====================================================
// VALIDATE PAYMENT METHOD
// =====================================================

document
    .getElementById('paymentForm')
    .addEventListener('submit', function(event) {

        const selected =
            document.querySelector(
                'input[name="payment_method"]:checked'
            );

        if (!selected) {

            event.preventDefault();

            alert(
                'Please select a payment method first.'
            );

        }

    });

</script>


</body>

</html>