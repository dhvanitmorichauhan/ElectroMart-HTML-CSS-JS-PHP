<?php

session_start();
include "includes/database.php";


// =====================================
// USER LOGIN CHECK
// =====================================

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;

}

$user_id = $_SESSION['user_id'];


// =====================================
// CHECK ORDER ID
// =====================================

if (!isset($_GET['id'])) {

    header("Location: index.php");
    exit;

}

$order_id = (int) $_GET['id'];


// =====================================
// FETCH ORDER (sirf apna hi order dekh sake)
// =====================================

$orderQuery = mysqli_query($conn, "
    SELECT *
    FROM orders
    WHERE order_id = '$order_id'
    AND user_id = '$user_id'
");

if (mysqli_num_rows($orderQuery) == 0) {

    header("Location: index.php");
    exit;

}

$order = mysqli_fetch_assoc($orderQuery);


// =====================================
// FETCH ORDER ITEMS
// =====================================

$itemsQuery = mysqli_query($conn, "
    SELECT *
    FROM order_items
    WHERE order_id = '$order_id'
");

?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice | ElectroMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/invoice.css">

</head>
<body>


<!-- =========================================
     INVOICE ACTION BAR
========================================= -->

<div class="invoice-action-bar">

    <div class="container">

        <a href="index.php" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Back To Home
        </a>

        <a href="download_invoice.php?id=<?php echo $order['order_id']; ?>" class="download-invoice-btn">
            <i class="bi bi-download"></i>
            Download PDF
        </a>

    </div>

</div>


<!-- =========================================
     INVOICE BOX
========================================= -->

<div class="container">

    <div class="invoice-box">


        <!-- INVOICE HEADER -->

        <div class="invoice-header">

            <div>

                <h2>Electro<span>Mart</span></h2>

                <p>
                    Ahmedabad, Gujarat<br>
                    support@electromart.com<br>
                    +91 98765 43210
                </p>

            </div>

            <div class="invoice-title-box">

                <h3>INVOICE</h3>

                <p>
                    Order #<?php echo htmlspecialchars($order['order_number']); ?><br>
                    Date: <?php echo date("d M Y", strtotime($order['order_date'])); ?>
                </p>

            </div>

        </div>


        <hr>


        <!-- BILLING INFO -->

        <div class="invoice-billing">

            <div>

                <h5>Billed To</h5>

                <p>

                    <?php echo htmlspecialchars($order['full_name']); ?><br>
                    <?php echo htmlspecialchars($order['address']); ?><br>
                    <?php echo htmlspecialchars($order['city']); ?>,
                    <?php echo htmlspecialchars($order['state']); ?> -
                    <?php echo htmlspecialchars($order['pincode']); ?><br>
                    <?php echo htmlspecialchars($order['mobile']); ?><br>
                    <?php echo htmlspecialchars($order['email']); ?>

                </p>

            </div>

            <div>

                <h5>Payment Details</h5>

                <p>

                    Payment Method:
                    <strong><?php echo htmlspecialchars($order['payment_method']); ?></strong><br>

                    Payment Status:
                    <strong><?php echo htmlspecialchars($order['payment_status']); ?></strong><br>

                    Order Status:
                    <strong><?php echo htmlspecialchars($order['order_status']); ?></strong>

                </p>

            </div>

        </div>


        <!-- ITEMS TABLE -->

        <table class="invoice-table">

            <thead>

                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>

            </thead>

            <tbody>

                <?php while ($item = mysqli_fetch_assoc($itemsQuery)) { ?>

                    <tr>

                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>

                        <td>₹<?php echo number_format($item['price']); ?></td>

                        <td><?php echo $item['quantity']; ?></td>

                        <td class="text-end">₹<?php echo number_format($item['subtotal']); ?></td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>


        <!-- TOTAL -->

        <div class="invoice-total">

            <div class="invoice-total-row">
                <span>Subtotal</span>
                <strong>₹<?php echo number_format($order['total_amount']); ?></strong>
            </div>

            <div class="invoice-total-row">
                <span>Delivery</span>
                <strong>Free</strong>
            </div>

            <hr>

            <div class="invoice-total-row grand-total">
                <span>Total Amount</span>
                <strong>₹<?php echo number_format($order['total_amount']); ?></strong>
            </div>

        </div>


        <!-- FOOTER NOTE -->

        <p class="invoice-footer-note">
            Thank you for shopping with ElectroMart!
        </p>


    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>