<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "includes/database.php";

$user_id = (int) $_SESSION['user_id'];


/* =========================================
   CHECK ORDER ID
========================================= */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header("Location: orders.php");
    exit();
}

$order_id = (int) $_GET['id'];


/* =========================================
   FETCH ORDER
========================================= */

$orderQuery = "
    SELECT
        order_id,
        order_number,
        user_id,
        full_name,
        email,
        mobile,
        address,
        city,
        state,
        pincode,
        total_amount,
        payment_method,
        payment_status,
        order_status,
        order_date

    FROM orders

    WHERE order_id = ?
    AND user_id = ?

    LIMIT 1
";

$stmt = mysqli_prepare($conn, $orderQuery);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $order_id,
    $user_id
);

mysqli_stmt_execute($stmt);

$orderResult = mysqli_stmt_get_result($stmt);


if (mysqli_num_rows($orderResult) == 0) {

    mysqli_stmt_close($stmt);

    header("Location: orders.php");
    exit();
}


$order = mysqli_fetch_assoc($orderResult);

mysqli_stmt_close($stmt);


/* =========================================
   FETCH ORDER PRODUCTS
========================================= */

$itemQuery = "
    SELECT
        order_items.quantity,
        order_items.price,

        products.product_name,
        products.image,
        products.brand

    FROM order_items

    INNER JOIN products
        ON order_items.product_id = products.id

    WHERE order_items.order_id = ?

    ORDER BY order_items.order_item_id ASC
";

$stmt = mysqli_prepare($conn, $itemQuery);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $order_id
);

mysqli_stmt_execute($stmt);

$itemResult = mysqli_stmt_get_result($stmt);


/* =========================================
   STATUS CLASS
========================================= */

$status = $order['order_status'];

$statusClass = "details-pending";
$statusIcon = "bi-clock-history";


if ($status == "Pending") {

    $statusClass = "details-pending";
    $statusIcon = "bi-clock-history";

} elseif ($status == "Confirmed") {

    $statusClass = "details-confirmed";
    $statusIcon = "bi-check2-circle";

} elseif ($status == "Processing") {

    $statusClass = "details-processing";
    $statusIcon = "bi-gear";

} elseif ($status == "Shipped") {

    $statusClass = "details-shipped";
    $statusIcon = "bi-truck";

} elseif ($status == "Delivered") {

    $statusClass = "details-delivered";
    $statusIcon = "bi-check-circle-fill";

} elseif ($status == "Cancelled") {

    $statusClass = "details-cancelled";
    $statusIcon = "bi-x-circle-fill";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Order Details | ElectroMart
</title>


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


<!-- Main CSS -->

<link
rel="stylesheet"
href="assets/css/style.css">


<!-- Orders CSS -->

<link
rel="stylesheet"
href="assets/css/orders.css">

</head>


<body>


<?php include "includes/navbar.php"; ?>


<!-- =========================================
     PAGE HEADER
========================================= -->

<section class="order-details-hero">

    <div class="container">

        <div class="details-breadcrumb">

            <a href="orders.php">

                <i class="bi bi-arrow-left"></i>

                Back to My Orders

            </a>

        </div>


        <div class="details-hero-content">

            <div>

                <span class="details-badge">

                    <i class="bi bi-receipt"></i>

                    Order Details

                </span>


                <h1>
                    Order Information
                </h1>


                <p>

                    Order #

                    <?php

                    echo !empty($order['order_number'])
                        ? htmlspecialchars($order['order_number'])
                        : 'EM' . $order['order_id'];

                    ?>

                </p>

            </div>


            <div class="details-status <?php
            echo $statusClass;
            ?>">

                <i class="bi <?php
                echo $statusIcon;
                ?>"></i>

                <?php
                echo htmlspecialchars($status);
                ?>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     ORDER DETAILS
========================================= -->

<section class="order-details-section">

    <div class="container">


        <div class="row g-4">


            <!-- =================================
                 LEFT SIDE
            ================================= -->

            <div class="col-lg-8">


                <!-- ORDER PRODUCTS -->

                <div class="details-card">


                    <div class="details-card-header">

                        <div>

                            <span>
                                YOUR PRODUCTS
                            </span>

                            <h2>
                                Order Items
                            </h2>

                        </div>

                        <i class="bi bi-box-seam"></i>

                    </div>


                    <div class="details-products">


                        <?php

                        $grandTotal = 0;

                        while ($item = mysqli_fetch_assoc($itemResult)) {

                            $itemTotal =
                                $item['price'] *
                                $item['quantity'];

                            $grandTotal += $itemTotal;

                        ?>


                            <div class="details-product">


                                <!-- IMAGE -->

                                <div class="details-product-image">

                                    <img
                                    src="assets/images/products/<?php
                                    echo htmlspecialchars(
                                        $item['image']
                                    );
                                    ?>"
                                    alt="<?php
                                    echo htmlspecialchars(
                                        $item['product_name']
                                    );
                                    ?>">

                                </div>


                                <!-- PRODUCT -->

                                <div class="details-product-info">

                                    <span class="details-brand">

                                        <?php
                                        echo htmlspecialchars(
                                            $item['brand']
                                        );
                                        ?>

                                    </span>


                                    <h3>

                                        <?php
                                        echo htmlspecialchars(
                                            $item['product_name']
                                        );
                                        ?>

                                    </h3>


                                    <p>

                                        Quantity:

                                        <strong>

                                            <?php
                                            echo $item['quantity'];
                                            ?>

                                        </strong>

                                    </p>

                                </div>


                                <!-- PRICE -->

                                <div class="details-product-price">

                                    <span>
                                        Price
                                    </span>

                                    <strong>

                                        ₹<?php
                                        echo number_format(
                                            $item['price']
                                        );
                                        ?>

                                    </strong>

                                </div>


                            </div>


                        <?php } ?>


                    </div>


                    <!-- TOTAL -->

                    <div class="details-total-row">

                        <span>
                            Order Total
                        </span>

                        <strong>

                            ₹<?php
                            echo number_format(
                                $order['total_amount']
                            );
                            ?>

                        </strong>

                    </div>


                </div>


                <!-- =================================
                     DELIVERY INFORMATION
                ================================== -->

                <div class="details-card">


                    <div class="details-card-header">

                        <div>

                            <span>
                                DELIVERY
                            </span>

                            <h2>
                                Delivery Address
                            </h2>

                        </div>

                        <i class="bi bi-geo-alt"></i>

                    </div>


                    <div class="delivery-box">

                        <div class="customer-icon">

                            <i class="bi bi-person"></i>

                        </div>


                        <div>

                            <h4>

                                <?php
                                echo htmlspecialchars(
                                    $order['full_name']
                                );
                                ?>

                            </h4>


                            <p>

                                <?php
                                echo nl2br(
                                    htmlspecialchars(
                                        $order['address']
                                    )
                                );
                                ?>

                            </p>


                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $order['city']
                                );
                                ?>,

                                <?php
                                echo htmlspecialchars(
                                    $order['state']
                                );
                                ?>

                                -

                                <?php
                                echo htmlspecialchars(
                                    $order['pincode']
                                );
                                ?>

                            </p>


                            <div class="customer-contact">

                                <span>

                                    <i class="bi bi-telephone"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $order['mobile']
                                    );
                                    ?>

                                </span>


                                <span>

                                    <i class="bi bi-envelope"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $order['email']
                                    );
                                    ?>

                                </span>

                            </div>

                        </div>

                    </div>


                </div>


                <!-- =================================
                     ORDER TIMELINE
                ================================== -->

                <div class="details-card">


                    <div class="details-card-header">

                        <div>

                            <span>
                                TRACKING
                            </span>

                            <h2>
                                Order Status
                            </h2>

                        </div>

                        <i class="bi bi-truck"></i>

                    </div>


                    <div class="order-timeline">


                        <div class="timeline-step active">

                            <div class="timeline-icon">

                                <i class="bi bi-bag-check"></i>

                            </div>

                            <div>

                                <h4>
                                    Order Placed
                                </h4>

                                <p>
                                    Your order has been placed.
                                </p>

                            </div>

                        </div>


                        <div class="timeline-line"></div>


                        <div class="timeline-step
                        <?php
                        echo in_array(
                            $status,
                            [
                                'Confirmed',
                                'Processing',
                                'Shipped',
                                'Delivered'
                            ]
                        )
                        ? 'active'
                        : '';
                        ?>">

                            <div class="timeline-icon">

                                <i class="bi bi-check2"></i>

                            </div>

                            <div>

                                <h4>
                                    Confirmed
                                </h4>

                                <p>
                                    Order has been confirmed.
                                </p>

                            </div>

                        </div>


                        <div class="timeline-line"></div>


                        <div class="timeline-step
                        <?php
                        echo in_array(
                            $status,
                            [
                                'Processing',
                                'Shipped',
                                'Delivered'
                            ]
                        )
                        ? 'active'
                        : '';
                        ?>">

                            <div class="timeline-icon">

                                <i class="bi bi-box"></i>

                            </div>

                            <div>

                                <h4>
                                    Processing
                                </h4>

                                <p>
                                    Your order is being prepared.
                                </p>

                            </div>

                        </div>


                        <div class="timeline-line"></div>


                        <div class="timeline-step
                        <?php
                        echo in_array(
                            $status,
                            [
                                'Shipped',
                                'Delivered'
                            ]
                        )
                        ? 'active'
                        : '';
                        ?>">

                            <div class="timeline-icon">

                                <i class="bi bi-truck"></i>

                            </div>

                            <div>

                                <h4>
                                    Shipped
                                </h4>

                                <p>
                                    Your order is on the way.
                                </p>

                            </div>

                        </div>


                        <div class="timeline-line"></div>


                        <div class="timeline-step
                        <?php
                        echo $status == 'Delivered'
                            ? 'active'
                            : '';
                        ?>">

                            <div class="timeline-icon">

                                <i class="bi bi-house-check"></i>

                            </div>

                            <div>

                                <h4>
                                    Delivered
                                </h4>

                                <p>
                                    Order successfully delivered.
                                </p>

                            </div>

                        </div>


                    </div>


                    <?php if ($status == "Cancelled") { ?>

                        <div class="cancelled-message">

                            <i class="bi bi-x-circle-fill"></i>

                            <div>

                                <strong>
                                    Order Cancelled
                                </strong>

                                <p>
                                    This order has been cancelled.
                                </p>

                            </div>

                        </div>

                    <?php } ?>


                </div>


            </div>


            <!-- =================================
                 RIGHT SIDE
            ================================== -->

            <div class="col-lg-4">


                <!-- ORDER SUMMARY -->

                <div class="details-card summary-card">


                    <div class="details-card-header">

                        <div>

                            <span>
                                SUMMARY
                            </span>

                            <h2>
                                Order Summary
                            </h2>

                        </div>

                        <i class="bi bi-receipt-cutoff"></i>

                    </div>


                    <div class="summary-row">

                        <span>
                            Order ID
                        </span>

                        <strong>

                            #EM<?php
                            echo $order['order_id'];
                            ?>

                        </strong>

                    </div>


                    <div class="summary-row">

                        <span>
                            Order Date
                        </span>

                        <strong>

                            <?php

                            echo date(
                                "d M Y",
                                strtotime(
                                    $order['order_date']
                                )
                            );

                            ?>

                        </strong>

                    </div>


                    <div class="summary-row">

                        <span>
                            Payment
                        </span>

                        <strong>

                            <?php
                            echo htmlspecialchars(
                                $order['payment_method']
                            );
                            ?>

                        </strong>

                    </div>


                    <div class="summary-row">

                        <span>
                            Payment Status
                        </span>

                        <strong
                        class="payment-status">

                            <?php
                            echo htmlspecialchars(
                                $order['payment_status']
                            );
                            ?>

                        </strong>

                    </div>


                    <hr>


                    <div class="summary-total">

                        <span>
                            Total Amount
                        </span>

                        <strong>

                            ₹<?php
                            echo number_format(
                                $order['total_amount']
                            );
                            ?>

                        </strong>

                    </div>


                    <a
                    href="orders.php"
                    class="back-orders-btn">

                        <i class="bi bi-arrow-left"></i>

                        Back to Orders

                    </a>


                </div>


                <!-- CUSTOMER SUPPORT -->

                <div class="support-card">

                    <div class="support-icon">

                        <i class="bi bi-headset"></i>

                    </div>


                    <h3>
                        Need Help?
                    </h3>


                    <p>
                        If you have any problem with your order,
                        contact ElectroMart support.
                    </p>


                    <a
                    href="contact.php"
                    class="support-btn">

                        Contact Support

                    </a>

                </div>


            </div>


        </div>

    </div>

</section>


<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>

<?php

mysqli_stmt_close($stmt);

?>