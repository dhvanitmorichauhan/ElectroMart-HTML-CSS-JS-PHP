<?php

require_once __DIR__ . "/../admin_auth.php";


/* =====================================================
   FETCH CUSTOMERS
===================================================== */

$query = "
    SELECT
        user_id,
        full_name,
        email,
        mobile,
        address,
        profile_image,
        created_at
    FROM users
    ORDER BY created_at DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Customer Query Error: " . mysqli_error($conn));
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

    <title>Customers | ElectroMart Admin</title>


    <!-- Bootstrap CSS -->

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


                <!-- =================================================
                     PAGE HEADER
                ================================================== -->

                <div class="mb-4">

                    <h2 class="fw-bold mb-1">
                        Customer Management
                    </h2>

                    <p class="text-muted mb-0">
                        Manage all registered ElectroMart customers.
                    </p>

                </div>


                <!-- =================================================
                     CUSTOMER CARD
                ================================================== -->

                <div class="card border-0 shadow-sm">

                    <div class="card-body">


                        <!-- =================================================
                             SEARCH
                        ================================================== -->

                        <div class="row g-3 mb-4">

                            <div class="col-lg-6">

                                <div class="input-group">

                                    <span class="input-group-text bg-white">

                                        <i class="bi bi-search"></i>

                                    </span>

                                    <input
                                        type="text"
                                        id="customerSearch"
                                        class="form-control"
                                        placeholder="Search customer name, email or mobile..."
                                    >

                                </div>

                            </div>

                        </div>


                        <!-- =================================================
                             CUSTOMER TABLE
                        ================================================== -->

                        <div class="table-responsive">

                            <table
                                class="table table-hover align-middle"
                                id="customersTable"
                            >

                                <thead class="table-light">

                                    <tr>

                                        <th>
                                            #
                                        </th>

                                        <th>
                                            Customer
                                        </th>

                                        <th>
                                            Email
                                        </th>

                                        <th>
                                            Mobile
                                        </th>

                                        <th>
                                            Address
                                        </th>

                                        <th>
                                            Registered
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                <?php

                                $count = 1;

                                if (mysqli_num_rows($result) > 0):

                                    while (
                                        $customer =
                                        mysqli_fetch_assoc($result)
                                    ):

                                ?>

                                    <tr>


                                        <!-- NUMBER -->

                                        <td>

                                            <?php
                                            echo $count++;
                                            ?>

                                        </td>


                                        <!-- CUSTOMER -->

                                        <td>

                                            <div
                                                class="d-flex align-items-center"
                                            >


                                                <!-- PROFILE -->

                                                <div
                                                    class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                                                    style="width:42px;height:42px;overflow:hidden;"
                                                >

                                                    <?php

                                                    if (
                                                        !empty(
                                                            $customer['profile_image']
                                                        )
                                                    ):

                                                    ?>

                                                        <img
                                                            src="../../assets/images/<?php
                                                            echo htmlspecialchars(
                                                                $customer['profile_image']
                                                            );
                                                            ?>"
                                                            alt="Customer"
                                                            style="width:100%;height:100%;object-fit:cover;"
                                                        >

                                                    <?php else: ?>

                                                        <i
                                                            class="bi bi-person-fill"
                                                        ></i>

                                                    <?php endif; ?>

                                                </div>


                                                <!-- NAME -->

                                                <div>

                                                    <strong>

                                                        <?php
                                                        echo htmlspecialchars(
                                                            $customer['full_name']
                                                        );
                                                        ?>

                                                    </strong>

                                                </div>


                                            </div>

                                        </td>


                                        <!-- EMAIL -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars(
                                                $customer['email']
                                            );
                                            ?>

                                        </td>


                                        <!-- MOBILE -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars(
                                                $customer['mobile']
                                            );
                                            ?>

                                        </td>


                                        <!-- ADDRESS -->

                                        <td>

                                            <?php

                                            if (
                                                !empty(
                                                    $customer['address']
                                                )
                                            ) {

                                                echo htmlspecialchars(
                                                    $customer['address']
                                                );

                                            } else {

                                                echo "-";

                                            }

                                            ?>

                                        </td>


                                        <!-- CREATED DATE -->

                                        <td>

                                            <?php

                                            if (
                                                !empty(
                                                    $customer['created_at']
                                                )
                                            ) {

                                                echo date(
                                                    "d M Y",
                                                    strtotime(
                                                        $customer['created_at']
                                                    )
                                                );

                                                echo "<br>";

                                                echo '<small class="text-muted">';

                                                echo date(
                                                    "h:i A",
                                                    strtotime(
                                                        $customer['created_at']
                                                    )
                                                );

                                                echo "</small>";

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

                                    <!-- NO CUSTOMERS -->

                                    <tr>

                                        <td
                                            colspan="6"
                                            class="text-center py-5"
                                        >

                                            <i
                                                class="bi bi-people fs-1 text-muted"
                                            ></i>

                                            <h5 class="mt-3">
                                                No Customers Found
                                            </h5>

                                            <p class="text-muted mb-0">
                                                No customers have registered yet.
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



<!-- =================================================
     SEARCH JAVASCRIPT
================================================== -->

<script>

const searchInput =
    document.getElementById("customerSearch");

const rows =
    document.querySelectorAll(
        "#customersTable tbody tr"
    );


searchInput.addEventListener(
    "keyup",
    function () {

        const searchValue =
            searchInput.value
            .toLowerCase()
            .trim();


        rows.forEach(
            function (row) {

                const rowText =
                    row.innerText.toLowerCase();


                if (
                    rowText.includes(
                        searchValue
                    )
                ) {

                    row.style.display = "";

                } else {

                    row.style.display = "none";

                }

            }
        );

    }
);

</script>


</body>

</html>