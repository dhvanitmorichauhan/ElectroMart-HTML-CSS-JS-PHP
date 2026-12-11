<?php
session_start();

/* =========================================
   INITIALIZE CART
========================================= */

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


/* =========================================
   ADD PRODUCT TO CART
========================================= */

if (isset($_POST['add_to_cart'])) {

    $product_id = (int) ($_POST['product_id'] ?? 0);
    $product_name = $_POST['product_name'] ?? '';
    $price = (float) ($_POST['price'] ?? 0);
    $image = $_POST['image'] ?? '';
    $quantity = (int) ($_POST['quantity'] ?? 1);

    if ($quantity < 1) {
        $quantity = 1;
    }


    if (isset($_SESSION['cart'][$product_id])) {

        $_SESSION['cart'][$product_id]['quantity'] += $quantity;

    } else {

        $_SESSION['cart'][$product_id] = [

            'product_id' => $product_id,
            'product_name' => $product_name,
            'price' => $price,
            'image' => $image,
            'quantity' => $quantity

        ];
    }


    header("Location: cart.php");
    exit;
}


/* =========================================
   UPDATE QUANTITY
========================================= */

if (isset($_POST['update_cart'])) {

    $product_id = (int) ($_POST['product_id'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 1);


    if (isset($_SESSION['cart'][$product_id])) {

        if ($quantity <= 0) {

            unset($_SESSION['cart'][$product_id]);

        } else {

            $_SESSION['cart'][$product_id]['quantity'] = $quantity;

        }
    }


    header("Location: cart.php");
    exit;
}


/* =========================================
   REMOVE PRODUCT
========================================= */

if (isset($_GET['remove'])) {

    $product_id = (int) $_GET['remove'];


    if (isset($_SESSION['cart'][$product_id])) {

        unset($_SESSION['cart'][$product_id]);

    }


    header("Location: cart.php");
    exit;
}


/* =========================================
   CLEAR CART
========================================= */

if (isset($_GET['clear_cart'])) {

    $_SESSION['cart'] = [];

    header("Location: cart.php");
    exit;
}


/* =========================================
   CART CALCULATION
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
        content="width=device-width, initial-scale=1.0">

    <title>ElectroMart | Shopping Cart</title>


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
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">


    <!-- Global CSS -->

    <link
        rel="stylesheet"
        href="assets/css/style.css">


    <!-- Cart CSS -->

    <link
        rel="stylesheet"
        href="assets/css/cart.css">

</head>


<body>


<!-- =========================================
     CART PAGE
========================================= -->

<section class="cart-page">


    <div class="container">


        <!-- =================================
             CART TOP HEADER
        ================================= -->

        <div class="cart-top">


            <div>

                <a
                    href="shop.php"
                    class="back-shop">

                    <i class="bi bi-arrow-left"></i>

                    Continue Shopping

                </a>


                <h1>

                    My Shopping Cart

                </h1>


                <p>

                    Review your products before checkout.

                </p>

            </div>


            <div class="cart-count-box">

                <div class="cart-count-icon">

                    <i class="bi bi-cart3"></i>

                </div>


                <div>

                    <strong>

                        <?php echo $cartCount; ?>

                    </strong>

                    <span>

                        Items

                    </span>

                </div>

            </div>


        </div>



        <?php if (!empty($_SESSION['cart'])) { ?>


        <!-- =================================
             CART LAYOUT
        ================================= -->

        <div class="row g-4">


            <!-- =================================
                 PRODUCTS
            ================================= -->

            <div class="col-lg-8">


                <div class="cart-card">


                    <!-- CARD HEADER -->

                    <div class="cart-card-header">


                        <div>

                            <h3>

                                Your Products

                            </h3>

                            <span>

                                <?php echo $cartCount; ?>

                                items in your cart

                            </span>

                        </div>


                        <a
                            href="cart.php?clear_cart=1"
                            class="clear-cart"
                            onclick="return confirm('Are you sure you want to clear your cart?');">

                            <i class="bi bi-trash3"></i>

                            Clear Cart

                        </a>


                    </div>



                    <!-- =================================
                         CART ITEMS
                    ================================= -->

                    <div class="cart-product-list">


                        <?php foreach ($_SESSION['cart'] as $item) { ?>


                        <div class="cart-product">


                            <!-- PRODUCT IMAGE -->

                            <div class="cart-product-image">


                                <?php

                                $imagePath =
                                    "assets/images/products/"
                                    . htmlspecialchars($item['image']);

                                ?>


                                <img
                                    src="<?php echo $imagePath; ?>"
                                    alt="<?php echo htmlspecialchars($item['product_name']); ?>">


                                <span class="product-check">

                                    <i class="bi bi-check"></i>

                                </span>


                            </div>



                            <!-- PRODUCT INFORMATION -->

                            <div class="cart-product-info">


                                <span class="product-label">

                                    ELECTROMART PRODUCT

                                </span>


                                <h4>

                                    <?php echo htmlspecialchars(
                                        $item['product_name']
                                    ); ?>

                                </h4>


                                <div class="product-price">

                                    ₹<?php echo number_format(
                                        $item['price']
                                    ); ?>

                                </div>


                                <!-- QUANTITY -->

                                <div class="quantity-area">


                                    <span class="quantity-title">

                                        Quantity

                                    </span>


                                    <form
                                        method="POST"
                                        class="quantity-form">


                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="<?php echo $item['product_id']; ?>">


                                        <input
                                            type="hidden"
                                            name="update_cart"
                                            value="1">


                                        <div class="quantity-control">


                                            <button
                                                type="button"
                                                class="quantity-btn"
                                                onclick="changeQuantity(this,-1)">

                                                <i class="bi bi-dash"></i>

                                            </button>


                                            <input
                                                type="number"
                                                name="quantity"
                                                value="<?php echo $item['quantity']; ?>"
                                                min="1"
                                                class="quantity-input">


                                            <button
                                                type="button"
                                                class="quantity-btn"
                                                onclick="changeQuantity(this,1)">

                                                <i class="bi bi-plus"></i>

                                            </button>


                                        </div>


                                        <button
                                            type="submit"
                                            class="update-btn">

                                            Update

                                        </button>


                                    </form>


                                </div>


                                <!-- REMOVE -->

                                <a
                                    href="cart.php?remove=<?php echo $item['product_id']; ?>"
                                    class="remove-product"
                                    onclick="return confirm('Remove this product from cart?');">

                                    <i class="bi bi-x-circle"></i>

                                    Remove

                                </a>


                            </div>



                            <!-- ITEM TOTAL -->

                            <div class="cart-product-total">


                                <span>

                                    Item Total

                                </span>


                                <strong>

                                    ₹<?php echo number_format(
                                        $item['price']
                                        * $item['quantity']
                                    ); ?>

                                </strong>


                            </div>


                        </div>


                        <?php } ?>


                    </div>


                </div>


            </div>



            <!-- =================================
                 ORDER SUMMARY
            ================================= -->

            <div class="col-lg-4">


                <div class="summary-card">


                    <div class="summary-heading">

                        <div>

                            <span>

                                CHECKOUT

                            </span>

                            <h3>

                                Order Summary

                            </h3>

                        </div>


                        <i class="bi bi-receipt"></i>

                    </div>



                    <!-- ITEMS -->

                    <div class="summary-row">

                        <span>

                            Total Items

                        </span>

                        <strong>

                            <?php echo $cartCount; ?>

                        </strong>

                    </div>



                    <!-- SUBTOTAL -->

                    <div class="summary-row">

                        <span>

                            Subtotal

                        </span>

                        <strong>

                            ₹<?php echo number_format(
                                $cartTotal
                            ); ?>

                        </strong>

                    </div>



                    <!-- DELIVERY -->

                    <div class="summary-row">

                        <span>

                            Delivery

                        </span>

                        <strong class="free">

                            FREE

                        </strong>

                    </div>



                    <div class="free-delivery">

                        <i class="bi bi-truck"></i>

                        Free delivery available

                    </div>



                    <hr>



                    <!-- TOTAL -->

                    <div class="grand-total">

                        <span>

                            Total Amount

                        </span>


                        <strong>

                            ₹<?php echo number_format(
                                $cartTotal
                            ); ?>

                        </strong>

                    </div>



                    <!-- CHECKOUT BUTTON -->

                    <a
                        href="checkout.php"
                        class="checkout-button">

                        Proceed To Checkout

                        <i class="bi bi-arrow-right"></i>

                    </a>



                    <!-- SECURITY -->

                    <div class="secure-payment">

                        <i class="bi bi-shield-check"></i>

                        <div>

                            <strong>

                                Secure Checkout

                            </strong>

                            <span>

                                Your information is protected.

                            </span>

                        </div>

                    </div>


                </div>


            </div>


        </div>


        <?php } else { ?>


        <!-- =================================
             EMPTY CART
        ================================= -->

        <div class="empty-cart">


            <div class="empty-cart-icon">

                <i class="bi bi-cart-x"></i>

            </div>


            <h2>

                Your Cart Is Empty

            </h2>


            <p>

                Looks like you haven't added anything
                to your cart yet.

            </p>


            <a
                href="shop.php"
                class="start-shopping">

                <i class="bi bi-bag"></i>

                Start Shopping

            </a>


        </div>


        <?php } ?>


    </div>


</section>



<!-- =========================================
     JAVASCRIPT
========================================= -->

<script>

function changeQuantity(button, amount)
{

    const quantityBox =
        button.closest(".quantity-control");

    const input =
        quantityBox.querySelector(".quantity-input");


    let quantity =
        parseInt(input.value) || 1;


    quantity += amount;


    if (quantity < 1)
    {
        quantity = 1;
    }


    input.value = quantity;

}

</script>


</body>

</html>