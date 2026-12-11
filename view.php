<?php

require_once __DIR__ . "/../admin_auth.php";


/* =========================
   CHECK PAYMENT ID
========================= */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header("Location: index.php");
    exit;

}

$payment_id = (int) $_GET['id'];


/* =========================
   FETCH PAYMENT DETAILS
========================= */

$query = "
    SELECT
        p.payment_id,
        p.order_id,
        p.payment_method,
        p.payment_amount,
        p.payment_status,
        p.transaction_id,
        p.payment_date,

        o.order_number,
        o.full_name,
        o.email,
        o.mobile,
        o.address,
        o.city,
        o.state,
        o.pincode,
        o.order_status,
        o.order_date

    FROM payments p

    LEFT JOIN orders o
        ON p.order_id = o.order_id

    WHERE p.payment_id = $payment_id

    LIMIT 1
";


$result = mysqli_query($conn, $query);


if (!$result) {

    die(
        "Payment Query Error: " .
        mysqli_error($conn)
    );

}


/* =========================
   CHECK PAYMENT EXISTS
========================= */

if (mysqli_num_rows($result) == 0) {

    header("Location: index.php");
    exit;

}


$payment = mysqli_fetch_assoc($result);


/* =========================
   PAYMENT STATUS CLASS
========================= */

$paymentStatus =
    $payment['payment_status'];

$statusClass = "secondary";


if ($paymentStatus == "Pending") {

    $statusClass = "warning";

}
elseif ($paymentStatus == "Paid") {

    $statusClass = "success";

}
elseif ($paymentStatus == "Failed") {

    $statusClass = "danger";

}


/* =========================
   PAYMENT METHOD CLASS
========================= */

$paymentMethod =
    strtoupper($payment['payment_method']);

$methodClass = "secondary";


if ($paymentMethod == "UPI") {

    $methodClass = "primary";

}
elseif ($paymentMethod == "CARD") {

    $methodClass = "dark";

}
elseif ($paymentMethod == "COD") {

    $methodClass = "success";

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
        Payment Details | ElectroMart Admin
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


    <!-- Admin CSS -->

    <link
        rel="stylesheet"
        href="../assets/css/admin.css"
    >

</head>


<body>


<div class="admin-wrapper">


    <!-- =========================
         SIDEBAR
    ========================== -->

    <?php include "../includes/sidebar.php"; ?>


    <!-- =========================
         MAIN CONTENT
    ========================== -->

    <div class="main-content">


        <!-- TOPBAR -->

        <?php include "../includes/topbar.php"; ?>


        <!-- =========================
             CONTENT
        ========================== -->

        <div class="content-area">

            <div class="container-fluid">


                <!-- =========================
                     PAGE HEADER
                ========================== -->

                <div
                    class="d-flex justify-content-between align-items-center mb-4"
                >

                    <div>

                        <h2 class="fw-bold mb-1">

                            Payment Details

                        </h2>

                        <p class="text-muted mb-0">

                            View complete payment information.

                        </p>

                    </div>


                    <a
                        href="index.php"
                        class="btn btn-secondary"
                    >

                        <i class="bi bi-arrow-left"></i>

                        Back to Payments

                    </a>

                </div>



                <!-- =========================
                     PAYMENT SUMMARY
                ========================== -->

                <div class="row g-4">


                    <!-- PAYMENT INFORMATION -->

                    <div class="col-lg-8">

                        <div class="card shadow-sm border-0">

                            <div class="card-body">


                                <h5 class="fw-bold mb-4">

                                    <i
                                        class="bi bi-credit-card me-2"
                                    ></i>

                                    Payment Information

                                </h5>


                                <div class="row g-4">


                                    <!-- PAYMENT ID -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Payment ID

                                        </small>

                                        <strong>

                                            #<?php
                                            echo (int)
                                                $payment['payment_id'];
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- ORDER ID -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Order ID

                                        </small>

                                        <strong>

                                            #<?php
                                            echo (int)
                                                $payment['order_id'];
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- ORDER NUMBER -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Order Number

                                        </small>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['order_number']
                                            );
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- PAYMENT METHOD -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Payment Method

                                        </small>

                                        <span
                                            class="badge bg-<?php
                                                echo $methodClass;
                                            ?>"
                                        >

                                            <?php
                                            echo htmlspecialchars(
                                                $paymentMethod
                                            );
                                            ?>

                                        </span>

                                    </div>


                                    <!-- PAYMENT AMOUNT -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Payment Amount

                                        </small>

                                        <strong
                                            class="fs-4 text-primary"
                                        >

                                            ₹<?php
                                            echo number_format(
                                                (float)
                                                $payment['payment_amount'],
                                                2
                                            );
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- PAYMENT STATUS -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Payment Status

                                        </small>

                                        <span
                                            class="badge bg-<?php
                                                echo $statusClass;
                                            ?>"
                                        >

                                            <?php
                                            echo htmlspecialchars(
                                                $paymentStatus
                                            );
                                            ?>

                                        </span>

                                    </div>


                                    <!-- TRANSACTION ID -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Transaction ID

                                        </small>

                                        <?php
                                        if (
                                            !empty(
                                                $payment['transaction_id']
                                            )
                                        ):
                                        ?>

                                            <strong>

                                                <?php
                                                echo htmlspecialchars(
                                                    $payment[
                                                        'transaction_id'
                                                    ]
                                                );
                                                ?>

                                            </strong>

                                        <?php else: ?>

                                            <span
                                                class="text-muted"
                                            >

                                                Not Available

                                            </span>

                                        <?php endif; ?>

                                    </div>


                                    <!-- PAYMENT DATE -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Payment Date

                                        </small>

                                        <strong>

                                            <?php

                                            echo date(
                                                "d M Y, h:i A",
                                                strtotime(
                                                    $payment[
                                                        'payment_date'
                                                    ]
                                                )
                                            );

                                            ?>

                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- =========================
                             CUSTOMER INFORMATION
                        ========================== -->

                        <div class="card shadow-sm border-0 mt-4">

                            <div class="card-body">

                                <h5 class="fw-bold mb-4">

                                    <i
                                        class="bi bi-person me-2"
                                    ></i>

                                    Customer Information

                                </h5>


                                <div class="row g-4">


                                    <!-- NAME -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Full Name

                                        </small>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['full_name']
                                            );
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- EMAIL -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Email

                                        </small>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['email']
                                            );
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- MOBILE -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Mobile

                                        </small>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['mobile']
                                            );
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- CITY -->

                                    <div class="col-md-6">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            City

                                        </small>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['city']
                                            );
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- ADDRESS -->

                                    <div class="col-md-8">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Address

                                        </small>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['address']
                                            );
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- STATE -->

                                    <div class="col-md-4">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            State

                                        </small>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['state']
                                            );
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- PINCODE -->

                                    <div class="col-md-4">

                                        <small
                                            class="text-muted d-block"
                                        >

                                            Pincode

                                        </small>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['pincode']
                                            );
                                            ?>

                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- =========================
                         ORDER SUMMARY
                    ========================== -->

                    <div class="col-lg-4">

                        <div class="card shadow-sm border-0">

                            <div class="card-body">

                                <h5 class="fw-bold mb-4">

                                    <i
                                        class="bi bi-bag-check me-2"
                                    ></i>

                                    Order Summary

                                </h5>


                                <!-- ORDER NUMBER -->

                                <div class="mb-3">

                                    <small
                                        class="text-muted d-block"
                                    >

                                        Order Number

                                    </small>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $payment['order_number']
                                        );
                                        ?>

                                    </strong>

                                </div>


                                <!-- ORDER STATUS -->

                                <div class="mb-3">

                                    <small
                                        class="text-muted d-block"
                                    >

                                        Order Status

                                    </small>

                                    <span
                                        class="badge bg-secondary"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $payment['order_status']
                                        );
                                        ?>

                                    </span>

                                </div>


                                <!-- ORDER DATE -->

                                <div class="mb-3">

                                    <small
                                        class="text-muted d-block"
                                    >

                                        Order Date

                                    </small>

                                    <strong>

                                        <?php

                                        echo date(
                                            "d M Y, h:i A",
                                            strtotime(
                                                $payment['order_date']
                                            )
                                        );

                                        ?>

                                    </strong>

                                </div>


                                <hr>


                                <!-- TOTAL -->

                                <div
                                    class="d-flex justify-content-between"
                                >

                                    <span class="fw-bold">

                                        Payment Total

                                    </span>

                                    <strong
                                        class="text-primary fs-5"
                                    >

                                        ₹<?php
                                        echo number_format(
                                            (float)
                                            $payment['payment_amount'],
                                            2
                                        );
                                        ?>

                                    </strong>

                                </div>

                            </div>

                        </div>

                    </div>


                </div>

            </div>

        </div>

    </div>

</div>


</body>

</html>