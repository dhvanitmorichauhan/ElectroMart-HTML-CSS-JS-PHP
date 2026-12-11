<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../../includes/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

/* Fetch category */
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, category_name, category_image, status
     FROM categories
     WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$category = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$category) {
    header("Location: index.php");
    exit;
}


/* Update category */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $category_name = trim($_POST["category_name"]);
    $status = isset($_POST["status"]) ? 1 : 0;

    if ($category_name === "") {
        $error = "Category name required hai.";
    } else {

        $imageName = $category["category_image"];

        /* New image upload */
        if (
            isset($_FILES["category_image"]) &&
            $_FILES["category_image"]["error"] === UPLOAD_ERR_OK
        ) {

            $uploadDir = __DIR__ . "/../../assets/images/categories/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $originalName = $_FILES["category_image"]["name"];
            $tmpName = $_FILES["category_image"]["tmp_name"];

            $extension = strtolower(
                pathinfo($originalName, PATHINFO_EXTENSION)
            );

            $allowed = ["jpg", "jpeg", "png", "webp"];

            if (!in_array($extension, $allowed)) {

                $error = "Sirf JPG, JPEG, PNG aur WEBP images allowed hain.";

            } else {

                $newName =
                    "category_" .
                    time() .
                    "_" .
                    rand(1000, 9999) .
                    "." .
                    $extension;

                if (move_uploaded_file(
                    $tmpName,
                    $uploadDir . $newName
                )) {

                    /* Delete old image */
                    if (
                        !empty($imageName) &&
                        file_exists($uploadDir . $imageName)
                    ) {
                        unlink($uploadDir . $imageName);
                    }

                    $imageName = $newName;
                }
            }
        }


        if (!isset($error)) {

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE categories
                 SET category_name = ?,
                     category_image = ?,
                     status = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssii",
                $category_name,
                $imageName,
                $status,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                header("Location: index.php?updated=1");
                exit;

            } else {

                $error = "Category update nahi ho payi.";
            }

            mysqli_stmt_close($stmt);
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

    <title>Edit Category | ElectroMart Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="../assets/css/admin.css">

</head>

<body>

<div class="admin-wrapper">

    <?php include "../includes/sidebar.php"; ?>

    <div class="main-content">

        <?php include "../includes/topbar.php"; ?>

        <div class="content-area">

            <div class="container-fluid">

                <div class="mb-4">

                    <h2 class="fw-bold">
                        Edit Category
                    </h2>

                    <p class="text-muted">
                        Category information update karo.
                    </p>

                </div>


                <div class="card shadow-sm border-0">

                    <div class="card-body">

                        <?php if (isset($error)): ?>

                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($error); ?>
                            </div>

                        <?php endif; ?>


                        <form
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Category Name
                                </label>

                                <input
                                    type="text"
                                    name="category_name"
                                    class="form-control"
                                    value="<?php
                                    echo htmlspecialchars(
                                        $category["category_name"]
                                    );
                                    ?>"
                                    required>

                            </div>


                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Current Image
                                </label>

                                <div>

                                    <?php if (!empty($category["category_image"])): ?>

                                        <img
                                            src="../../assets/images/categories/<?php
                                            echo htmlspecialchars(
                                                $category["category_image"]
                                            );
                                            ?>"
                                            width="120"
                                            height="90"
                                            style="object-fit:cover;"
                                            class="rounded border">

                                    <?php else: ?>

                                        <p class="text-muted">
                                            No image available.
                                        </p>

                                    <?php endif; ?>

                                </div>

                            </div>


                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Change Image
                                </label>

                                <input
                                    type="file"
                                    name="category_image"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp">

                            </div>


                            <div class="form-check mb-4">

                                <input
                                    type="checkbox"
                                    name="status"
                                    class="form-check-input"
                                    id="status"
                                    <?php
                                    echo ($category["status"] == 1)
                                        ? "checked"
                                        : "";
                                    ?>>

                                <label
                                    class="form-check-label"
                                    for="status">

                                    Active Category

                                </label>

                            </div>


                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-check-circle"></i>
                                Update Category

                            </button>


                            <a
                                href="index.php"
                                class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>
                                Back

                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>