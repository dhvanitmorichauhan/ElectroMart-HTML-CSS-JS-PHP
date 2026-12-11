<?php

session_start();

/* =========================
   ADMIN AUTHENTICATION
========================= */

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

/* =========================
   DATABASE CONNECTION
========================= */

require_once __DIR__ . "/../../includes/database.php";

/* =========================
   FORM SUBMIT
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $category_name = trim($_POST["category_name"] ?? "");
    $status = isset($_POST["status"]) ? (int)$_POST["status"] : 1;

    /* =========================
       VALIDATION
    ========================= */

    if ($category_name === "") {

        $error = "Category name is required.";

    } else {

        $category_image = NULL;

        /* =========================
           IMAGE UPLOAD
        ========================= */

        if (
            isset($_FILES["category_image"]) &&
            $_FILES["category_image"]["error"] === UPLOAD_ERR_OK
        ) {

            $uploadDir = __DIR__ . "/../../assets/images/categories/";

            /* Create folder if not exists */

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $originalName = $_FILES["category_image"]["name"];
            $tmpName = $_FILES["category_image"]["tmp_name"];

            $extension = strtolower(
                pathinfo($originalName, PATHINFO_EXTENSION)
            );

            $allowedExtensions = [
                "jpg",
                "jpeg",
                "png",
                "webp"
            ];

            if (!in_array($extension, $allowedExtensions)) {

                $error = "Only JPG, JPEG, PNG and WEBP images are allowed.";

            } else {

                $fileName =
                    "category_" .
                    time() .
                    "_" .
                    uniqid() .
                    "." .
                    $extension;

                $destination = $uploadDir . $fileName;

                if (move_uploaded_file($tmpName, $destination)) {

                    /*
                     * Database me sirf relative path save hoga
                     */

                    $category_image =
                        "assets/images/categories/" . $fileName;

                } else {

                    $error = "Image upload failed.";

                }
            }
        }

        /* =========================
           INSERT CATEGORY
        ========================= */

        if (!isset($error)) {

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO categories
                (category_name, category_image, status)
                VALUES (?, ?, ?)"
            );

            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssi",
                    $category_name,
                    $category_image,
                    $status
                );

                if (mysqli_stmt_execute($stmt)) {

                    mysqli_stmt_close($stmt);

                    header("Location: index.php?success=added");
                    exit;

                } else {

                    $error =
                        "Category could not be added: " .
                        mysqli_stmt_error($stmt);

                    mysqli_stmt_close($stmt);
                }

            } else {

                $error =
                    "Database error: " .
                    mysqli_error($conn);
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Category | ElectroMart Admin</title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet">

    <!-- Admin CSS -->

    <link
        rel="stylesheet"
        href="../assets/css/admin.css">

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


        <!-- CONTENT -->

        <div class="content-area">

            <div class="container-fluid">

                <!-- PAGE HEADER -->

                <div class="d-flex justify-content-between
                            align-items-center mb-4">

                    <div>

                        <h2 class="fw-bold mb-1">
                            Add Category
                        </h2>

                        <p class="text-muted mb-0">
                            Create a new product category.
                        </p>

                    </div>

                    <a
                        href="index.php"
                        class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>

                        Back

                    </a>

                </div>


                <!-- =========================
                     FORM CARD
                ========================== -->

                <div class="card shadow-sm border-0">

                    <div class="card-body">

                        <?php if (isset($error)): ?>

                            <div class="alert alert-danger">

                                <i class="bi bi-exclamation-triangle"></i>

                                <?php echo htmlspecialchars($error); ?>

                            </div>

                        <?php endif; ?>


                        <form
                            method="POST"
                            enctype="multipart/form-data">


                            <!-- CATEGORY NAME -->

                            <div class="mb-3">

                                <label
                                    for="category_name"
                                    class="form-label fw-semibold">

                                    Category Name

                                </label>

                                <input
                                    type="text"
                                    name="category_name"
                                    id="category_name"
                                    class="form-control"
                                    placeholder="Enter category name"
                                    maxlength="100"
                                    required
                                    value="<?php
                                    echo htmlspecialchars(
                                        $_POST["category_name"] ?? ""
                                    );
                                    ?>">

                            </div>


                            <!-- CATEGORY IMAGE -->

                            <div class="mb-3">

                                <label
                                    for="category_image"
                                    class="form-label fw-semibold">

                                    Category Image

                                </label>

                                <input
                                    type="file"
                                    name="category_image"
                                    id="category_image"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp">

                                <small class="text-muted">

                                    Allowed:
                                    JPG, JPEG, PNG, WEBP

                                </small>

                            </div>


                            <!-- STATUS -->

                            <div class="mb-4">

                                <label
                                    for="status"
                                    class="form-label fw-semibold">

                                    Status

                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    class="form-select">

                                    <option value="1">
                                        Active
                                    </option>

                                    <option value="0">
                                        Inactive
                                    </option>

                                </select>

                            </div>


                            <!-- BUTTONS -->

                            <div>

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    <i class="bi bi-plus-circle"></i>

                                    Add Category

                                </button>

                                <a
                                    href="index.php"
                                    class="btn btn-secondary">

                                    Cancel

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


</body>

</html>