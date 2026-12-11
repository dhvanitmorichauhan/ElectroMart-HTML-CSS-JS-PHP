<?php

require_once __DIR__ . "/../admin_auth.php";


/* =====================================================
   BASIC REPORT DATA
===================================================== */

/* Total Orders */

$totalOrdersQuery = "
    SELECT COUNT(*) AS total_orders
    FROM orders
";

$totalOrdersResult = mysqli_query($conn, $totalOrdersQuery);

$totalOrdersData = mysqli_fetch_assoc($totalOrdersResult);

$totalOrders = (int)$totalOrdersData['total_orders'];


/* Total Sales */

$totalSalesQuery = "
    SELECT COALESCE(SUM(total_amount), 0) AS total_sales
    FROM orders
    WHERE order_status != 'Cancelled'
";

$totalSalesResult = mysqli_query($conn, $totalSalesQuery);

$totalSalesData = mysqli_fetch_assoc($totalSalesResult);

$totalSales = (float)$totalSalesData['total_sales'];


/* Paid Payments */

$paidPaymentQuery = "
    SELECT COALESCE(SUM(payment_amount), 0) AS paid_amount
    FROM payments
    WHERE payment_status = 'Paid'
";

$paidPaymentResult = mysqli_query($conn, $paidPaymentQuery);

$paidPaymentData = mysqli_fetch_assoc($paidPaymentResult);

$paidAmount = (float)$paidPaymentData['paid_amount'];


/* Pending Payments */

$pendingPaymentQuery = "
    SELECT COUNT(*) AS pending_payments
    FROM payments
    WHERE payment_status = 'Pending'
";

$pendingPaymentResult = mysqli_query($conn, $pendingPaymentQuery);

$pendingPaymentData = mysqli_fetch_assoc($pendingPaymentResult);

$pendingPayments = (int)$pendingPaymentData['pending_payments'];


/* Cancelled Orders */

$cancelledOrdersQuery = "
    SELECT COUNT(*) AS cancelled_orders
    FROM orders
    WHERE order_status = 'Cancelled'
";

$cancelledOrdersResult = mysqli_query($conn, $cancelledOrdersQuery);

$cancelledOrdersData = mysqli_fetch_assoc($cancelledOrdersResult);

$cancelledOrders = (int)$cancelledOrdersData['cancelled_orders'];


/* =====================================================
   ORDER STATUS REPORT
===================================================== */

$statusQuery = "
    SELECT
        order_status,
        COUNT(*) AS total
    FROM orders
    GROUP BY order_status
    ORDER BY total DESC
";

$statusResult = mysqli_query($conn, $statusQuery);


/* =====================================================
   PAYMENT STATUS REPORT
===================================================== */

$paymentStatusQuery = "
    SELECT
        payment_status,
        COUNT(*) AS total
    FROM payments
    GROUP BY payment_status
    ORDER BY total DESC
";

$paymentStatusResult = mysqli_query($conn, $paymentStatusQuery);


/* =====================================================
   RECENT ORDERS
===================================================== */

$recentOrdersQuery = "
    SELECT
        order_id,
        order_number,
        full_name,
        total_amount,
        payment_method,
        payment_status,
        order_status,
        order_date
    FROM orders
    ORDER BY order_date DESC
    LIMIT 10
";

$recentOrdersResult = mysqli_query($conn, $recentOrdersQuery);

if (!$recentOrdersResult) {
    die("Reports Query Error: " . mysqli_error($conn));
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

    <title>Reports | ElectroMart Admin</title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Bootstrap Icons -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >


    <!-- Admin CSS -->

    <link
        rel="stylesheet"
        href="../assets/css/admin.css"
    >

</head>


<body>


<div class="admin-wrapper">


    <!-- =================================================
         SIDEBAR
    ================================================== -->

    <?php include "../includes/sidebar.php"; ?>


    <!-- =================================================
         MAIN CONTENT
    ================================================== -->

    <div class="main-content">


        <!-- TOPBAR -->

        <?php include "../includes/topbar.php"; ?>


        <!-- =================================================
             CONTENT AREA
        ================================================== -->

        <div class="content-area">

            <div class="container-fluid">


                <!-- PAGE HEADER -->

                <div class="mb-4">

                    <h2 class="fw-bold mb-1">
                        Reports & Analytics
                    </h2>

                    <p class="text-muted mb-0">
                        View ElectroMart sales, orders and payment reports.
                    </p>

                </div>



                <!-- =================================================
                     SUMMARY CARDS
                ================================================== -->

                <div class="row g-4 mb-4">


                    <!-- TOTAL ORDERS -->

                    <div class="col-xl-3 col-md-6">

                        <div class="card border-0 shadow-sm h-100">

                            <div class="card-body">

                                <div class="d-flex justify-content-between">

                                    <div>

                                        <p class="text-muted mb-1">
                                            Total Orders
                                        </p>

                                        <h3 class="fw-bold mb-0">

                                            <?php
                                            echo number_format($totalOrders);
                                            ?>

                                        </h3>

                                    </div>


                                    <div class="text-primary fs-2">

                                        <i class="bi bi-bag-check"></i>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- TOTAL SALES -->

                    <div class="col-xl-3 col-md-6">

                        <div class="card border-0 shadow-sm h-100">

                            <div class="card-body">

                                <div class="d-flex justify-content-between">

                                    <div>

                                        <p class="text-muted mb-1">
                                            Total Sales
                                        </p>

                                        <h3 class="fw-bold mb-0">

                                            ₹<?php
                                            echo number_format(
                                                $totalSales,
                                                2
                                            );
                                            ?>

                                        </h3>

                                    </div>


                                    <div class="text-success fs-2">

                                        <i class="bi bi-currency-rupee"></i>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- PAID PAYMENTS -->

                    <div class="col-xl-3 col-md-6">

                        <div class="card border-0 shadow-sm h-100">

                            <div class="card-body">

                                <div class="d-flex justify-content-between">

                                    <div>

                                        <p class="text-muted mb-1">
                                            Paid Payments
                                        </p>

                                        <h3 class="fw-bold mb-0">

                                            ₹<?php
                                            echo number_format(
                                                $paidAmount,
                                                2
                                            );
                                            ?>

                                        </h3>

                                    </div>


                                    <div class="text-success fs-2">

                                        <i class="bi bi-credit-card"></i>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- CANCELLED ORDERS -->

                    <div class="col-xl-3 col-md-6">

                        <div class="card border-0 shadow-sm h-100">

                            <div class="card-body">

                                <div class="d-flex justify-content-between">

                                    <div>

                                        <p class="text-muted mb-1">
                                            Cancelled Orders
                                        </p>

                                        <h3 class="fw-bold mb-0">

                                            <?php
                                            echo number_format(
                                                $cancelledOrders
                                            );
                                            ?>

                                        </h3>

                                    </div>


                                    <div class="text-danger fs-2">

                                        <i class="bi bi-x-circle"></i>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     STATUS REPORTS
                ================================================== -->

                <div class="row g-4 mb-4">


                    <!-- ORDER STATUS -->

                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm">

                            <div class="card-body">

                                <h5 class="fw-bold mb-4">

                                    <i class="bi bi-box-seam me-2"></i>

                                    Order Status Report

                                </h5>


                                <div class="table-responsive">

                                    <table class="table align-middle">

                                        <thead>

                                            <tr>

                                                <th>
                                                    Status
                                                </th>

                                                <th class="text-end">
                                                    Orders
                                                </th>

                                            </tr>

                                        </thead>


                                        <tbody>

                                        <?php

                                        if (mysqli_num_rows($statusResult) > 0):

                                            while (
                                                $statusRow =
                                                mysqli_fetch_assoc($statusResult)
                                            ):

                                                $status =
                                                    $statusRow['order_status'];

                                                $statusClass = "secondary";


                                                if ($status == "Pending") {

                                                    $statusClass = "warning";

                                                } elseif ($status == "Confirmed") {

                                                    $statusClass = "info";

                                                } elseif ($status == "Processing") {

                                                    $statusClass = "primary";

                                                } elseif ($status == "Shipped") {

                                                    $statusClass = "dark";

                                                } elseif ($status == "Delivered") {

                                                    $statusClass = "success";

                                                } elseif ($status == "Cancelled") {

                                                    $statusClass = "danger";

                                                }

                                        ?>

                                            <tr>

                                                <td>

                                                    <span
                                                        class="badge bg-<?php
                                                        echo $statusClass;
                                                        ?>"
                                                    >

                                                        <?php
                                                        echo htmlspecialchars(
                                                            $status
                                                        );
                                                        ?>

                                                    </span>

                                                </td>


                                                <td class="text-end fw-bold">

                                                    <?php
                                                    echo number_format(
                                                        $statusRow['total']
                                                    );
                                                    ?>

                                                </td>

                                            </tr>

                                        <?php

                                            endwhile;

                                        else:

                                        ?>

                                            <tr>

                                                <td
                                                    colspan="2"
                                                    class="text-center text-muted"
                                                >

                                                    No order data available.

                                                </td>

                                            </tr>

                                        <?php endif; ?>

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- PAYMENT STATUS -->

                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm">

                            <div class="card-body">

                                <h5 class="fw-bold mb-4">

                                    <i class="bi bi-credit-card me-2"></i>

                                    Payment Status Report

                                </h5>


                                <div class="table-responsive">

                                    <table class="table align-middle">

                                        <thead>

                                            <tr>

                                                <th>
                                                    Payment Status
                                                </th>

                                                <th class="text-end">
                                                    Payments
                                                </th>

                                            </tr>

                                        </thead>


                                        <tbody>

                                        <?php

                                        if (
                                            mysqli_num_rows(
                                                $paymentStatusResult
                                            ) > 0
                                        ):

                                            while (
                                                $paymentRow =
                                                mysqli_fetch_assoc(
                                                    $paymentStatusResult
                                                )
                                            ):

                                                $paymentStatus =
                                                    $paymentRow[
                                                        'payment_status'
                                                    ];


                                                $paymentClass =
                                                    "secondary";


                                                if (
                                                    $paymentStatus ==
                                                    "Pending"
                                                ) {

                                                    $paymentClass =
                                                        "warning";

                                                } elseif (
                                                    $paymentStatus ==
                                                    "Paid"
                                                ) {

                                                    $paymentClass =
                                                        "success";

                                                } elseif (
                                                    $paymentStatus ==
                                                    "Failed"
                                                ) {

                                                    $paymentClass =
                                                        "danger";

                                                }

                                        ?>

                                            <tr>

                                                <td>

                                                    <span
                                                        class="badge bg-<?php
                                                        echo $paymentClass;
                                                        ?>"
                                                    >

                                                        <?php
                                                        echo htmlspecialchars(
                                                            $paymentStatus
                                                        );
                                                        ?>

                                                    </span>

                                                </td>


                                                <td class="text-end fw-bold">

                                                    <?php
                                                    echo number_format(
                                                        $paymentRow['total']
                                                    );
                                                    ?>

                                                </td>

                                            </tr>

                                        <?php

                                            endwhile;

                                        else:

                                        ?>

                                            <tr>

                                                <td
                                                    colspan="2"
                                                    class="text-center text-muted"
                                                >

                                                    No payment data available.

                                                </td>

                                            </tr>

                                        <?php endif; ?>

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     OTHER SUMMARY
                ================================================== -->

                <div class="row g-4 mb-4">


                    <!-- PENDING PAYMENTS -->

                    <div class="col-lg-4">

                        <div class="card border-0 shadow-sm">

                            <div class="card-body text-center">

                                <i
                                    class="bi bi-hourglass-split fs-1 text-warning"
                                ></i>

                                <h6 class="text-muted mt-3">
                                    Pending Payments
                                </h6>

                                <h3 class="fw-bold">

                                    <?php
                                    echo number_format(
                                        $pendingPayments
                                    );
                                    ?>

                                </h3>

                            </div>

                        </div>

                    </div>


                    <!-- AVERAGE ORDER -->

                    <div class="col-lg-4">

                        <div class="card border-0 shadow-sm">

                            <div class="card-body text-center">

                                <i
                                    class="bi bi-graph-up-arrow fs-1 text-primary"
                                ></i>

                                <h6 class="text-muted mt-3">
                                    Average Order Value
                                </h6>

                                <h3 class="fw-bold">

                                    ₹<?php

                                    if ($totalOrders > 0) {

                                        echo number_format(
                                            $totalSales / $totalOrders,
                                            2
                                        );

                                    } else {

                                        echo "0.00";

                                    }

                                    ?>

                                </h3>

                            </div>

                        </div>

                    </div>


                    <!-- REPORT DATE -->

                    <div class="col-lg-4">

                        <div class="card border-0 shadow-sm">

                            <div class="card-body text-center">

                                <i
                                    class="bi bi-calendar-check fs-1 text-success"
                                ></i>

                                <h6 class="text-muted mt-3">
                                    Report Generated
                                </h6>

                                <h5 class="fw-bold">

                                    <?php
                                    echo date("d M Y");
                                    ?>

                                </h5>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     RECENT ORDERS
                ================================================== -->

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <div
                            class="d-flex justify-content-between align-items-center mb-3"
                        >

                            <div>

                                <h5 class="fw-bold mb-1">
                                    Recent Orders
                                </h5>

                                <p class="text-muted mb-0">
                                    Latest 10 customer orders.
                                </p>

                            </div>

                            <a
                                href="../orders/index.php"
                                class="btn btn-sm btn-primary"
                            >

                                View All Orders

                            </a>

                        </div>


                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">

                                    <tr>

                                        <th>
                                            #
                                        </th>

                                        <th>
                                            Order Number
                                        </th>

                                        <th>
                                            Customer
                                        </th>

                                        <th>
                                            Total
                                        </th>

                                        <th>
                                            Payment
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                        <th>
                                            Date
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                <?php

                                $count = 1;

                                if (
                                    mysqli_num_rows(
                                        $recentOrdersResult
                                    ) > 0
                                ):

                                    while (
                                        $order =
                                        mysqli_fetch_assoc(
                                            $recentOrdersResult
                                        )
                                    ):

                                ?>

                                    <tr>


                                        <td>

                                            <?php
                                            echo $count++;
                                            ?>

                                        </td>


                                        <td>

                                            <strong>

                                                <?php
                                                echo htmlspecialchars(
                                                    $order['order_number']
                                                );
                                                ?>

                                            </strong>

                                        </td>


                                        <td>

                                            <?php
                                            echo htmlspecialchars(
                                                $order['full_name']
                                            );
                                            ?>

                                        </td>


                                        <td>

                                            <strong>

                                                ₹<?php
                                                echo number_format(
                                                    $order['total_amount'],
                                                    2
                                                );
                                                ?>

                                            </strong>

                                        </td>


                                        <td>

                                            <span class="badge bg-secondary">

                                                <?php
                                                echo htmlspecialchars(
                                                    $order['payment_method']
                                                );
                                                ?>

                                            </span>

                                        </td>


                                        <td>

                                            <?php

                                            $status =
                                                $order['order_status'];

                                            $statusClass =
                                                "secondary";


                                            if (
                                                $status ==
                                                "Pending"
                                            ) {

                                                $statusClass =
                                                    "warning";

                                            } elseif (
                                                $status ==
                                                "Confirmed"
                                            ) {

                                                $statusClass =
                                                    "info";

                                            } elseif (
                                                $status ==
                                                "Processing"
                                            ) {

                                                $statusClass =
                                                    "primary";

                                            } elseif (
                                                $status ==
                                                "Shipped"
                                            ) {

                                                $statusClass =
                                                    "dark";

                                            } elseif (
                                                $status ==
                                                "Delivered"
                                            ) {

                                                $statusClass =
                                                    "success";

                                            } elseif (
                                                $status ==
                                                "Cancelled"
                                            ) {

                                                $statusClass =
                                                    "danger";

                                            }

                                            ?>

                                            <span
                                                class="badge bg-<?php
                                                echo $statusClass;
                                                ?>"
                                            >

                                                <?php
                                                echo htmlspecialchars(
                                                    $status
                                                );
                                                ?>

                                            </span>

                                        </td>


                                        <td>

                                            <?php

                                            if (
                                                !empty(
                                                    $order['order_date']
                                                )
                                            ) {

                                                echo date(
                                                    "d M Y",
                                                    strtotime(
                                                        $order['order_date']
                                                    )
                                                );

                                            } else {

                                                echo "-";

                                            }

                                            ?>

                                        </td>


                                    </tr>

                                <?php

                                    endwhile;

                                else:

                                ?>

                                    <tr>

                                        <td
                                            colspan="7"
                                            class="text-center py-4 text-muted"
                                        >

                                            No orders available.

                                        </td>

                                    </tr>

                                <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


            </div>

        </div>

    </div>

</div>


</body>

</html>