<?php

require_once __DIR__ . "/../admin_auth.php";

/* =========================
   FETCH PAYMENTS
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
        o.email
    FROM payments p
    LEFT JOIN orders o
        ON p.order_id = o.order_id
    ORDER BY p.payment_date DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Payments Query Error: " . mysqli_error($conn));
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payments | ElectroMart Admin</title>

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
                            Payments Management
                        </h2>

                        <p class="text-muted mb-0">
                            Manage all customer payments from here.
                        </p>

                    </div>

                </div>


                <!-- =========================
                     PAYMENTS CARD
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
                                        id="paymentSearch"
                                        class="form-control"
                                        placeholder="Search order, customer, transaction..."
                                    >

                                </div>

                            </div>


                            <!-- PAYMENT STATUS -->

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

                                    <option value="Paid">
                                        Paid
                                    </option>

                                    <option value="Failed">
                                        Failed
                                    </option>

                                </select>

                            </div>


                            <!-- PAYMENT METHOD -->

                            <div class="col-lg-3">

                                <select
                                    id="methodFilter"
                                    class="form-select"
                                >

                                    <option value="">
                                        All Methods
                                    </option>

                                    <option value="UPI">
                                        UPI
                                    </option>

                                    <option value="CARD">
                                        CARD
                                    </option>

                                    <option value="COD">
                                        COD
                                    </option>

                                </select>

                            </div>

                        </div>


                        <!-- =========================
                             PAYMENTS TABLE
                        ========================== -->

                        <div class="table-responsive">

                            <table
                                class="table table-hover align-middle"
                                id="paymentsTable"
                            >

                                <thead class="table-light">

                                    <tr>

                                        <th>#</th>

                                        <th>Payment ID</th>

                                        <th>Order Number</th>

                                        <th>Customer</th>

                                        <th>Amount</th>

                                        <th>Method</th>

                                        <th>Status</th>

                                        <th>Transaction ID</th>

                                        <th>Date</th>

                                        <th>Action</th>

                                    </tr>

                                </thead>


                                <tbody>

                                <?php

                                $count = 1;

                                while ($payment = mysqli_fetch_assoc($result)):

                                ?>

                                    <tr>

                                        <!-- NUMBER -->

                                        <td>

                                            <?php echo $count++; ?>

                                        </td>


                                        <!-- PAYMENT ID -->

                                        <td>

                                            <strong>

                                                #<?php
                                                echo (int)$payment['payment_id'];
                                                ?>

                                            </strong>

                                        </td>


                                        <!-- ORDER NUMBER -->

                                        <td>

                                            <?php if (!empty($payment['order_number'])): ?>

                                                <strong>

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $payment['order_number']
                                                    );
                                                    ?>

                                                </strong>

                                            <?php else: ?>

                                                <span class="text-muted">
                                                    Order Not Found
                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <!-- CUSTOMER -->

                                        <td>

                                            <?php if (!empty($payment['full_name'])): ?>

                                                <strong>

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $payment['full_name']
                                                    );
                                                    ?>

                                                </strong>

                                                <br>

                                                <small class="text-muted">

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $payment['email']
                                                    );
                                                    ?>

                                                </small>

                                            <?php else: ?>

                                                <span class="text-muted">
                                                    Customer Not Found
                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <!-- AMOUNT -->

                                        <td>

                                            <strong>

                                                ₹<?php
                                                echo number_format(
                                                    (float)$payment['payment_amount'],
                                                    2
                                                );
                                                ?>

                                            </strong>

                                        </td>


                                        <!-- METHOD -->

                                        <td>

                                            <?php

                                            $method =
                                                strtoupper(
                                                    $payment['payment_method']
                                                );

                                            $methodClass = "secondary";

                                            if ($method == "UPI") {

                                                $methodClass = "primary";

                                            } elseif ($method == "CARD") {

                                                $methodClass = "dark";

                                            } elseif ($method == "COD") {

                                                $methodClass = "success";

                                            }

                                            ?>

                                            <span class="badge bg-<?php
                                                echo $methodClass;
                                            ?>">

                                                <?php
                                                echo htmlspecialchars($method);
                                                ?>

                                            </span>

                                        </td>


                                        <!-- STATUS -->

                                        <td>

                                            <?php

                                            $status =
                                                $payment['payment_status'];

                                            $statusClass = "secondary";

                                            if ($status == "Pending") {

                                                $statusClass = "warning";

                                            } elseif ($status == "Paid") {

                                                $statusClass = "success";

                                            } elseif ($status == "Failed") {

                                                $statusClass = "danger";

                                            }

                                            ?>

                                            <span class="badge bg-<?php
                                                echo $statusClass;
                                            ?>">

                                                <?php
                                                echo htmlspecialchars($status);
                                                ?>

                                            </span>

                                        </td>


                                        <!-- TRANSACTION ID -->

                                        <td>

                                            <?php if (!empty($payment['transaction_id'])): ?>

                                                <small>

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $payment['transaction_id']
                                                    );
                                                    ?>

                                                </small>

                                            <?php else: ?>

                                                <span class="text-muted">
                                                    —
                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <!-- DATE -->

                                        <td>

                                            <?php

                                            echo date(
                                                "d M Y",
                                                strtotime(
                                                    $payment['payment_date']
                                                )
                                            );

                                            ?>

                                            <br>

                                            <small class="text-muted">

                                                <?php

                                                echo date(
                                                    "h:i A",
                                                    strtotime(
                                                        $payment['payment_date']
                                                    )
                                                );

                                                ?>

                                            </small>

                                        </td>


                                        <!-- ACTION -->

                                        <td>

                                            <a
                                                href="view.php?id=<?php echo (int)$payment['payment_id']; ?>"
                                                class="btn btn-sm btn-primary"
                                            >

                                                <i class="bi bi-eye"></i>

                                                View

                                            </a>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>


                                <?php if (mysqli_num_rows($result) == 0): ?>

                                    <tr>

                                        <td
                                            colspan="10"
                                            class="text-center py-5"
                                        >

                                            <i
                                                class="bi bi-credit-card-2-front fs-1 text-muted"
                                            ></i>

                                            <h5 class="mt-3">
                                                No Payments Found
                                            </h5>

                                            <p class="text-muted">
                                                There are no payments available yet.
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
    document.getElementById("paymentSearch");

const statusFilter =
    document.getElementById("statusFilter");

const methodFilter =
    document.getElementById("methodFilter");

const rows =
    document.querySelectorAll("#paymentsTable tbody tr");


function filterPayments() {

    const search =
        searchInput.value.toLowerCase().trim();

    const status =
        statusFilter.value.toLowerCase();

    const method =
        methodFilter.value.toLowerCase();


    rows.forEach(function(row) {

        const text =
            row.innerText.toLowerCase();


        const statusMatch =
            status === "" ||
            text.includes(status);


        const methodMatch =
            method === "" ||
            text.includes(method);


        const searchMatch =
            search === "" ||
            text.includes(search);


        if (
            searchMatch &&
            statusMatch &&
            methodMatch
        ) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

}


searchInput.addEventListener(
    "keyup",
    filterPayments
);


statusFilter.addEventListener(
    "change",
    filterPayments
);


methodFilter.addEventListener(
    "change",
    filterPayments
);

</script>


</body>

</html>