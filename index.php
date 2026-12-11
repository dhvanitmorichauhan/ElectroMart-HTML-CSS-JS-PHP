<?php

require_once __DIR__ . "/../admin_auth.php";

$query = "
    SELECT
        admin_id,
        admin_name,
        email,
        status,
        created_at
    FROM admins
    ORDER BY admin_id DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Admin Query Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admins | ElectroMart Admin</title>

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
             CONTENT AREA
        ========================== -->

        <div class="content-area">

            <div class="container-fluid">


                <!-- =========================
                     PAGE HEADER
                ========================== -->

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>

                        <h2 class="fw-bold mb-1">
                            Admin Management
                        </h2>

                        <p class="text-muted mb-0">
                            Manage ElectroMart admin accounts from here.
                        </p>

                    </div>

                </div>


                <!-- =========================
                     ADMIN CARD
                ========================== -->

                <div class="card shadow-sm border-0">

                    <div class="card-body">


                        <!-- SEARCH -->

                        <div class="row mb-4">

                            <div class="col-lg-6">

                                <div class="input-group">

                                    <span class="input-group-text bg-white">

                                        <i class="bi bi-search"></i>

                                    </span>

                                    <input
                                        type="text"
                                        id="adminSearch"
                                        class="form-control"
                                        placeholder="Search admin name or email..."
                                    >

                                </div>

                            </div>

                        </div>


                        <!-- =========================
                             ADMIN TABLE
                        ========================== -->

                        <div class="table-responsive">

                            <table
                                class="table table-hover align-middle"
                                id="adminsTable"
                            >

                                <thead class="table-light">

                                    <tr>

                                        <th>
                                            #
                                        </th>

                                        <th>
                                            Admin Name
                                        </th>

                                        <th>
                                            Email
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                        <th>
                                            Created At
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                <?php

                                $count = 1;

                                if (mysqli_num_rows($result) > 0):

                                    while ($admin = mysqli_fetch_assoc($result)):

                                ?>

                                    <tr>


                                        <!-- NUMBER -->

                                        <td>

                                            <?php echo $count++; ?>

                                        </td>


                                        <!-- ADMIN NAME -->

                                        <td>

                                            <div class="d-flex align-items-center">

                                                <div
                                                    class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                                                    style="width:40px;height:40px;"
                                                >

                                                    <i class="bi bi-person-fill"></i>

                                                </div>

                                                <div>

                                                    <strong>

                                                        <?php
                                                        echo htmlspecialchars(
                                                            $admin['admin_name']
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
                                                $admin['email']
                                            );
                                            ?>

                                        </td>


                                        <!-- STATUS -->

                                        <td>

                                            <?php

                                            if ((int)$admin['status'] === 1):

                                            ?>

                                                <span class="badge bg-success">

                                                    <i class="bi bi-check-circle"></i>

                                                    Active

                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-danger">

                                                    <i class="bi bi-x-circle"></i>

                                                    Inactive

                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <!-- CREATED DATE -->

                                        <td>

                                            <?php

                                            if (!empty($admin['created_at'])) {

                                                echo date(
                                                    "d M Y",
                                                    strtotime(
                                                        $admin['created_at']
                                                    )
                                                );

                                                echo "<br>";

                                                echo '<small class="text-muted">';

                                                echo date(
                                                    "h:i A",
                                                    strtotime(
                                                        $admin['created_at']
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

                                    <!-- NO ADMIN -->

                                    <tr>

                                        <td
                                            colspan="5"
                                            class="text-center py-5"
                                        >

                                            <i
                                                class="bi bi-person-x fs-1 text-muted"
                                            ></i>

                                            <h5 class="mt-3">
                                                No Admin Found
                                            </h5>

                                            <p class="text-muted mb-0">
                                                There are no admin accounts available.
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
     SEARCH JAVASCRIPT
========================== -->

<script>

const searchInput =
    document.getElementById("adminSearch");

const tableRows =
    document.querySelectorAll("#adminsTable tbody tr");


searchInput.addEventListener("keyup", function () {

    const searchValue =
        searchInput.value.toLowerCase().trim();


    tableRows.forEach(function (row) {

        const rowText =
            row.innerText.toLowerCase();


        if (rowText.includes(searchValue)) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

});

</script>


</body>

</html>