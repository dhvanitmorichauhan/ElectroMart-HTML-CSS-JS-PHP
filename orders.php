<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "includes/database.php";

$user_id = (int) $_SESSION['user_id'];


/* =========================================
   CANCEL ORDER
========================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {

    $cancel_order_id = (int) $_POST['order_id'];

    $cancelQuery = "
        UPDATE orders
        SET order_status = 'Cancelled'
        WHERE order_id = ?
        AND user_id = ?
        AND order_status IN ('Pending', 'Confirmed', 'Processing')
    ";

    $stmt = mysqli_prepare($conn, $cancelQuery);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $cancel_order_id,
        $user_id
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    header("Location: orders.php");
    exit();
}


/* =========================================
   FETCH CUSTOMER ORDERS
========================================= */

$orderQuery = "
    SELECT
        orders.order_id,
        orders.order_number,
        orders.total_amount,
        orders.payment_method,
        orders.payment_status,
        orders.order_status,
        orders.order_date,

        order_items.quantity,
        order_items.price,

        products.product_name,
        products.image,
        products.brand

    FROM orders

    INNER JOIN order_items
        ON orders.order_id = order_items.order_id

    INNER JOIN products
        ON order_items.product_id = products.id

    WHERE orders.user_id = ?

    ORDER BY orders.order_date DESC
";

$stmt = mysqli_prepare($conn, $orderQuery);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt);

$orderResult = mysqli_stmt_get_result($stmt);


/* =========================================
   GROUP PRODUCTS BY ORDER
========================================= */

$orders = [];

while ($row = mysqli_fetch_assoc($orderResult)) {

    $orders[$row['order_id']][] = $row;
}

mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>My Orders | ElectroMart</title>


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
     ORDERS HERO
========================================= -->

<section class="orders-hero">

    <div class="container">

        <div class="orders-hero-content">

            <div>

                <span class="orders-badge">

                    <i class="bi bi-bag-check"></i>

                    My Shopping

                </span>

                <h1>
                    My Orders
                </h1>

                <p>
                    Track your purchases, check order details
                    and manage your ElectroMart orders.
                </p>

            </div>

            <div class="orders-hero-icon">

                <i class="bi bi-box-seam"></i>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     ORDERS SECTION
========================================= -->

<section class="orders-section">

    <div class="container">


        <?php if (!empty($orders)) { ?>


            <?php foreach ($orders as $order_id => $items) { ?>

                <?php

                $firstItem = $items[0];

                $status = $firstItem['order_status'];

                $totalAmount = $firstItem['total_amount'];

                $orderNumber = $firstItem['order_number'];

                ?>


                <!-- =================================
                     ORDER CARD
                ================================== -->

                <div class="order-card">


                    <!-- ORDER HEADER -->

                    <div class="order-header">

                        <div>

                            <span class="order-label">
                                ORDER
                            </span>

                            <h3>
                                <?php
                                echo !empty($orderNumber)
                                    ? htmlspecialchars($orderNumber)
                                    : '#EM' . $order_id;
                                ?>
                            </h3>

                        </div>


                        <div class="order-date">

                            <i class="bi bi-calendar3"></i>

                            <?php
                            echo date(
                                "d M Y, h:i A",
                                strtotime($firstItem['order_date'])
                            );
                            ?>

                        </div>

                    </div>


                    <!-- =================================
                         PRODUCT LIST
                    ================================== -->

                    <div class="order-products">


                        <?php foreach ($items as $item) { ?>


                            <div class="order-product">


                                <!-- PRODUCT IMAGE -->

                                <div class="order-product-image">

                                    <img
                                    src="assets/images/products/<?php
                                    echo htmlspecialchars($item['image']);
                                    ?>"
                                    alt="<?php
                                    echo htmlspecialchars(
                                        $item['product_name']
                                    );
                                    ?>">

                                </div>


                                <!-- PRODUCT DETAILS -->

                                <div class="order-product-info">

                                    <h4>

                                        <?php
                                        echo htmlspecialchars(
                                            $item['product_name']
                                        );
                                        ?>

                                    </h4>


                                    <small>

                                        <?php
                                        echo htmlspecialchars(
                                            $item['brand']
                                        );
                                        ?>

                                    </small>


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

                                <div class="order-item-price">

                                    ₹<?php
                                    echo number_format(
                                        $item['price']
                                    );
                                    ?>

                                </div>


                            </div>


                        <?php } ?>


                    </div>


                    <!-- =================================
                         ORDER FOOTER
                    ================================== -->

                    <div class="order-footer">


                        <!-- STATUS -->

                        <div class="order-status-area">

                            <span class="status-label">
                                Order Status
                            </span>


                            <?php

                            $statusClass = "status-pending";
                            $statusIcon = "bi-clock-history";


                            if ($status == "Pending") {

                                $statusClass = "status-pending";
                                $statusIcon = "bi-clock-history";

                            } elseif ($status == "Confirmed") {

                                $statusClass = "status-confirmed";
                                $statusIcon = "bi-check2-circle";

                            } elseif ($status == "Processing") {

                                $statusClass = "status-processing";
                                $statusIcon = "bi-gear";

                            } elseif ($status == "Shipped") {

                                $statusClass = "status-shipped";
                                $statusIcon = "bi-truck";

                            } elseif ($status == "Delivered") {

                                $statusClass = "status-delivered";
                                $statusIcon = "bi-check-circle-fill";

                            } elseif ($status == "Cancelled") {

                                $statusClass = "status-cancelled";
                                $statusIcon = "bi-x-circle-fill";
                            }

                            ?>


                            <span class="order-status <?php
                            echo $statusClass;
                            ?>">

                                <i class="bi <?php
                                echo $statusIcon;
                                ?>"></i>

                                <?php
                                echo htmlspecialchars($status);
                                ?>

                            </span>

                        </div>


                        <!-- PAYMENT -->

                        <div class="order-payment">

                            <span>
                                Payment
                            </span>

                            <strong>
                                <?php
                                echo htmlspecialchars(
                                    $firstItem['payment_method']
                                );
                                ?>
                            </strong>

                        </div>


                        <!-- TOTAL -->

                        <div class="order-total">

                            <span>
                                Total
                            </span>

                            <strong>
                                ₹<?php
                                echo number_format(
                                    $totalAmount
                                );
                                ?>
                            </strong>

                        </div>


                        <!-- ACTIONS -->

                        <div class="order-actions">


                            <!-- VIEW DETAILS -->

                            <a
                            href="order-details.php?id=<?php
                            echo $order_id;
                            ?>"
                            class="order-view-btn">

                                <i class="bi bi-eye"></i>

                                View Details

                            </a>


                            <!-- CANCEL -->

                            <?php

                            if (
                                $status == "Pending" ||
                                $status == "Confirmed" ||
                                $status == "Processing"
                            ) {

                            ?>

                                <form
                                method="POST"
                                class="cancel-form">

                                    <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?php
                                    echo $order_id;
                                    ?>">

                                    <button
                                    type="submit"
                                    name="cancel_order"
                                    class="order-cancel-btn"
                                    onclick="return confirm(
                                    'Are you sure you want to cancel this order?'
                                    );">

                                        <i class="bi bi-x-lg"></i>

                                        Cancel

                                    </button>

                                </form>

                            <?php } ?>


                        </div>


                    </div>


                </div>


            <?php } ?>


        <?php } else { ?>


            <!-- =================================
                 EMPTY ORDERS
            ================================== -->

            <div class="empty-orders">

                <div class="empty-icon">

                    <i class="bi bi-bag-x"></i>

                </div>

                <h2>
                    No Orders Yet
                </h2>

                <p>
                    You haven't purchased anything from
                    ElectroMart yet.
                </p>

                <a
                href="shop.php"
                class="start-shopping-btn">

                    <i class="bi bi-cart3"></i>

                    Start Shopping

                </a>

            </div>


        <?php } ?>


    </div>

</section>


<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>