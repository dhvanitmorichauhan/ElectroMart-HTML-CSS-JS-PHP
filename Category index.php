<?php

session_start();

require_once __DIR__ . "/../admin_auth.php";
require_once __DIR__ . "/../../includes/database.php";

/* =========================
   FETCH CATEGORIES
========================= */

$query = "
    SELECT
        id,
        category_name,
        category_image,
        status,
        created_at
    FROM categories
    ORDER BY id DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Category Query Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Categories | ElectroMart Admin</title>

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
                            Categories Management
                        </h2>

                        <p class="text-muted mb-0">
                            Manage all product categories from here.
                        </p>

                    </div>


                    <!-- ADD CATEGORY BUTTON -->

                    <div>

                        <a
                            href="add.php"
                            class="btn btn-primary"
                        >

                            <i class="bi bi-plus-lg"></i>

                            Add Category

                        </a>

                    </div>

                </div>


                <!-- =========================
                     CATEGORY CARD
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
                                        id="categorySearch"
                                        class="form-control"
                                        placeholder="Search category..."
                                    >

                                </div>

                            </div>

                        </div>


                        <!-- =========================
                             CATEGORY TABLE
                        ========================== -->

                        <div class="table-responsive">

                            <table
                                class="table table-hover align-middle"
                                id="categoryTable"
                            >

                                <thead class="table-light">

                                    <tr>

                                        <th>#</th>

                                        <th>Image</th>

                                        <th>Category Name</th>

                                        <th>Status</th>

                                        <th>Created Date</th>

                                        <th>Action</th>

                                    </tr>

                                </thead>


                                <tbody>

                                <?php

                                $count = 1;

                                if (mysqli_num_rows($result) > 0):

                                    while ($category = mysqli_fetch_assoc($result)):

                                ?>

                                    <tr>


                                        <!-- NUMBER -->

                                        <td>

                                            <?php echo $count++; ?>

                                        </td>


                                        <!-- IMAGE -->

                                        <td>

                                            <?php

                                            $imagePath = "../../assets/images/categories/";

                                            $imageName = $category['category_image'];

                                            $fullImagePath =
                                                $imagePath . $imageName;

                                            ?>


                                            <?php if (
                                                !empty($imageName) &&
                                                file_exists(
                                                    __DIR__ .
                                                    "/../../assets/images/categories/" .
                                                    $imageName
                                                )
                                            ): ?>

                                                <img
                                                    src="<?php echo $fullImagePath; ?>"
                                                    alt="Category"
                                                    width="60"
                                                    height="60"
                                                    style="
                                                        object-fit: cover;
                                                        border-radius: 8px;
                                                    "
                                                >

                                            <?php else: ?>

                                                <div
                                                    style="
                                                        width:60px;
                                                        height:60px;
                                                        background:#f1f1f1;
                                                        border-radius:8px;
                                                        display:flex;
                                                        align-items:center;
                                                        justify-content:center;
                                                    "
                                                >

                                                    <i
                                                        class="bi bi-image text-muted fs-4"
                                                    ></i>

                                                </div>

                                            <?php endif; ?>

                                        </td>


                                        <!-- CATEGORY NAME -->

                                        <td>

                                            <strong>

                                                <?php

                                                echo htmlspecialchars(
                                                    $category['category_name']
                                                );

                                                ?>

                                            </strong>

                                        </td>


                                        <!-- STATUS -->

                                        <td>

                                            <?php

                                            if ($category['status'] == 1):

                                            ?>

                                                <span class="badge bg-success">
                                                    Active
                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-danger">
                                                    Inactive
                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <!-- CREATED DATE -->

                                        <td>

                                            <?php

                                            echo date(
                                                "d M Y",
                                                strtotime(
                                                    $category['created_at']
                                                )
                                            );

                                            ?>

                                            <br>

                                            <small class="text-muted">

                                                <?php

                                                echo date(
                                                    "h:i A",
                                                    strtotime(
                                                        $category['created_at']
                                                    )
                                                );

                                                ?>

                                            </small>

                                        </td>


                                        <!-- ACTION -->

                                        <td>
                                            <a href="add.php" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i>
    Add Category
</a>

                    <a
    href="edit.php?id=<?php echo $category['id']; ?>"
    class="btn btn-sm btn-primary">

    <i class="bi bi-pencil"></i>
    Edit

</a>

<a
    href="delete.php?id=<?php echo $category['id']; ?>"
    class="btn btn-sm btn-danger"
    onclick="return confirm('Are you sure you want to delete this category?');">
    <i class="bi bi-trash"></i>
    Delete
</a>


                                        </td>


                                    </tr>


                                <?php

                                    endwhile;

                                else:

                                ?>

                                    <!-- NO CATEGORY -->

                                    <tr>

                                        <td
                                            colspan="6"
                                            class="text-center py-5"
                                        >

                                            <i
                                                class="bi bi-grid fs-1 text-muted"
                                            ></i>

                                            <h5 class="mt-3">
                                                No Categories Found
                                            </h5>

                                            <p class="text-muted">
                                                Add your first category to get started.
                                            </p>

                                            <a
                                                href="add.php"
                                                class="btn btn-primary"
                                            >

                                                <i class="bi bi-plus-lg"></i>

                                                Add Category

                                            </a>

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
========================= -->

<script>

const searchInput =
    document.getElementById("categorySearch");

const tableRows =
    document.querySelectorAll("#categoryTable tbody tr");


searchInput.addEventListener("keyup", function () {

    const searchValue =
        this.value.toLowerCase().trim();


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