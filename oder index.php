<?php

require_once __DIR__ . "/../admin_auth.php";

$currentPage = basename($_SERVER['PHP_SELF']);
$currentUrl = $_SERVER['REQUEST_URI'];


/* =========================
   FETCH ORDERS
========================= */

$query = "
    SELECT
        order_id,
        order_number,
        full_name,
        email,
        total_amount,
        payment_method,
        payment_status,
        order_status,
        order_date
    FROM orders
    ORDER BY order_date DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Orders Query Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Orders | ElectroMart Admin</title>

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
    <link rel="stylesheet" href="../assets/css/admin.css">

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


                <!-- PAGE HEADER -->

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>

                        <h2 class="fw-bold mb-1">
                            Orders Management
                        </h2>

                        <p class="text-muted mb-0">
                            Manage all customer orders from here.
                        </p>

                    </div>

                </div>


                <!-- =========================
                     ORDERS CARD
                ========================== -->

                <div class="card shadow-sm border-0">

                    <div class="card-body">


                        <!-- SEARCH + FILTER -->

                        <div class="row g-3 mb-4">


                            <!-- SEARCH -->

                            <div class="col-lg-6">

                                <div class="input-group">

                                    <span class="input-group-text bg-white">

                                        <i class="bi bi-search"></i>

                                    </span>

                                    <input
                                        type="text"
                                        id="orderSearch"
                                        class="form-control"
                                        placeholder="Search order, customer..."
                                    >

                                </div>

                            </div>


                            <!-- STATUS -->

                            <div class="col-lg-3">

                                <select
                                    id="statusFilter"
                                    class="form-select"
                                >

                                    <option value="">
                                        All Status
                                    </option>

                                    <option value="Pending">
                                        Pending
                                    </option>

                                    <option value="Confirmed">
                                        Confirmed
                                    </option>

                                    <option value="Processing">
                                        Processing
                                    </option>

                                    <option value="Shipped">
                                        Shipped
                                    </option>

                                    <option value="Delivered">
                                        Delivered
                                    </option>

                                    <option value="Cancelled">
                                        Cancelled
                                    </option>

                                </select>

                            </div>


                            <!-- PAYMENT -->

                            <div class="col-lg-3">

                                <select
                                    id="paymentFilter"
                                    class="form-select"
                                >

                                    <option value="">
                                        All Payments
                                    </option>

                                    <option value="Pending">
                                        Pending
                                    </option>

                                    <option value="Paid">
                                        Paid
                                    </option>

                                    <option value="Failed">
                                        Failed
                                    </option>

                                </select>

                            </div>

                        </div>


                        <!-- =========================
                             ORDERS TABLE
                        ========================== -->

                        <div class="table-responsive">

                            <table
                                class="table table-hover align-middle"
                                id="ordersTable"
                            >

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
                                            Order Status
                                        </th>

                                        <th>
                                            Date
                                        </th>

                                        <th>
                                            Action
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>


                                <?php

                                $count = 1;

                                while ($order = mysqli_fetch_assoc($result)):

                                ?>


                                    <tr>


                                        <!-- NUMBER -->

                                        <td>

                                            <?php echo $count++; ?>

                                        </td>


                                        <!-- ORDER NUMBER -->

                                        <td>

                                            <strong>

                                                <?php
                                                echo htmlspecialchars(
                                                    $order['order_number']
                                                );
                                                ?>

                                            </strong>

                                        </td>


                                        <!-- CUSTOMER -->

                                        <td>

                                            <strong>

                                                <?php
                                                echo htmlspecialchars(
                                                    $order['full_name']
                                                );
                                                ?>

                                            </strong>

                                            <br>

                                            <small class="text-muted">

                                                <?php
                                                echo htmlspecialchars(
                                                    $order['email']
                                                );
                                                ?>

                                            </small>

                                        </td>


                                        <!-- TOTAL -->

                                        <td>

                                            <strong>

                                                ₹<?php
                                                echo number_format(
                                                    $order['total_amount']
                                                );
                                                ?>

                                            </strong>

                                        </td>


                                        <!-- PAYMENT -->

                                        <td>

                                            <span class="badge bg-secondary">

                                                <?php
                                                echo htmlspecialchars(
                                                    $order['payment_method']
                                                );
                                                ?>

                                            </span>

                                            <br>

                                            <small>

                                                <?php
                                                echo htmlspecialchars(
                                                    $order['payment_status']
                                                );
                                                ?>

                                            </small>

                                        </td>


                                        <!-- ORDER STATUS -->

                                        <td>

                                            <?php

                                            $status =
                                                $order['order_status'];

                                            $statusClass = "secondary";


                                            if ($status == "Pending") {

                                                $statusClass = "warning";

                                            }

                                            elseif ($status == "Confirmed") {

                                                $statusClass = "info";

                                            }

                                            elseif ($status == "Processing") {

                                                $statusClass = "primary";

                                            }

                                            elseif ($status == "Shipped") {

                                                $statusClass = "dark";

                                            }

                                            elseif ($status == "Delivered") {

                                                $statusClass = "success";

                                            }

                                            elseif ($status == "Cancelled") {

                                                $statusClass = "danger";

                                            }

                                            ?>


                                            <span
                                                class="badge bg-<?php
                                                echo $statusClass;
                                                ?>"
                                            >

                                                <?php
                                                echo htmlspecialchars($status);
                                                ?>

                                            </span>

                                        </td>


                                        <!-- DATE -->

                                        <td>

                                            <?php

                                            echo date(
                                                "d M Y",
                                                strtotime(
                                                    $order['order_date']
                                                )
                                            );

                                            ?>

                                            <br>

                                            <small class="text-muted">

                                                <?php

                                                echo date(
                                                    "h:i A",
                                                    strtotime(
                                                        $order['order_date']
                                                    )
                                                );

                                                ?>

                                            </small>

                                        </td>


                                        <!-- ACTION -->

                                        <td>

                                            <a
                                                href="view.php?id=<?php echo $order['order_id']; ?>"
                                                class="btn btn-sm btn-primary"
                                            >

                                                <i class="bi bi-eye"></i>

                                                View

                                            </a>

                                        </td>


                                    </tr>


                                <?php endwhile; ?>


                                <?php

                                if (mysqli_num_rows($result) == 0):

                                ?>

                                    <tr>

                                        <td
                                            colspan="8"
                                            class="text-center py-5"
                                        >

                                            <i
                                                class="bi bi-bag-x fs-1 text-muted"
                                            ></i>

                                            <h5 class="mt-3">
                                                No Orders Found
                                            </h5>

                                            <p class="text-muted">
                                                There are no orders available yet.
                                            </p>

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


<!-- =========================
     SEARCH & FILTER JS
========================= -->

<script>

const searchInput =
    document.getElementById("orderSearch");

const statusFilter =
    document.getElementById("statusFilter");

const paymentFilter =
    document.getElementById("paymentFilter");

const rows =
    document.querySelectorAll("#ordersTable tbody tr");


function filterOrders() {

    const search =
        searchInput.value.toLowerCase();

    const status =
        statusFilter.value.toLowerCase();

    const payment =
        paymentFilter.value.toLowerCase();


    rows.forEach(function(row) {

        const text =
            row.innerText.toLowerCase();


        const statusMatch =
            status === "" ||
            text.includes(status);


        const paymentMatch =
            payment === "" ||
            text.includes(payment);


        const searchMatch =
            search === "" ||
            text.includes(search);


        if (
            searchMatch &&
            statusMatch &&
            paymentMatch
        ) {

            row.style.display = "";

        }

        else {

            row.style.display = "none";

        }

    });

}


searchInput.addEventListener(
    "keyup",
    filterOrders
);


statusFilter.addEventListener(
    "change",
    filterOrders
);


paymentFilter.addEventListener(
    "change",
    filterOrders
);

</script>


</body>

</html>