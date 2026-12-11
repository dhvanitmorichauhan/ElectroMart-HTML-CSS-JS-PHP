<?php

include "admin_auth.php";
include "../includes/database.php";

$message = "";
$messageType = "";


/* ==========================================
   ADD PRODUCT
========================================== */

if(isset($_POST['add_product'])){

    $product_name = mysqli_real_escape_string(
        $conn,
        $_POST['product_name']
    );

    $brand = mysqli_real_escape_string(
        $conn,
        $_POST['brand']
    );

    $category_id = (int)$_POST['category_id'];

    $price = (float)$_POST['price'];

    $stock = (int)$_POST['stock'];


    /* ==========================================
       IMAGE UPLOAD
    ========================================== */

    $image = $_FILES['image']['name'];
    $tmp_image = $_FILES['image']['tmp_name'];

    $imageName = time() . "_" . basename($image);

    $uploadPath = "../assets/images/products/" . $imageName;


    if(move_uploaded_file($tmp_image, $uploadPath)){

        /* ==========================================
           INSERT PRODUCT
        ========================================== */

        $insertQuery = mysqli_query($conn, "

            INSERT INTO products
            (
                category_id,
                product_name,
                brand,
                price,
                stock,
                image
            )

            VALUES
            (
                '$category_id',
                '$product_name',
                '$brand',
                '$price',
                '$stock',
                '$imageName'
            )

        ");


        if($insertQuery){

            header("Location: products.php?success=added");

            exit();

        }else{

            $message = "Product insert failed.";

            $messageType = "danger";

        }

    }else{

        $message = "Image upload failed.";

        $messageType = "danger";

    }

}


/* ==========================================
   CATEGORY LIST
========================================== */

$categoryQuery = mysqli_query($conn, "

    SELECT id, category_name

    FROM categories

    WHERE status = 1

    ORDER BY category_name ASC

");

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Add Product | ElectroMart Admin</title>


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
href="assets/css/admin.css">

</head>


<body>


<div class="admin-wrapper">


    <!-- SIDEBAR -->

    <?php include "includes/sidebar.php"; ?>


    <div class="main-content">


        <!-- TOPBAR -->

        <?php include "includes/topbar.php"; ?>


        <div class="content-area">


            <!-- PAGE HEADER -->

            <div class="page-header">

                <div>

                    <h2>Add Product</h2>

                    <p>
                        Add a new product to ElectroMart.
                    </p>

                </div>


                <a
                href="products.php"
                class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Back to Products

                </a>

            </div>


            <!-- MESSAGE -->

            <?php if($message != ""){ ?>

                <div class="alert alert-<?php echo $messageType; ?>">

                    <?php echo $message; ?>

                </div>

            <?php } ?>


            <!-- PRODUCT FORM -->

            <div class="dashboard-card">


                <form
                method="POST"
                enctype="multipart/form-data">


                    <div class="row g-4">


                        <!-- PRODUCT NAME -->

                        <div class="col-md-6">

                            <label class="form-label">

                                Product Name

                            </label>

                            <input
                            type="text"
                            name="product_name"
                            class="form-control"
                            placeholder="Enter product name"
                            required>

                        </div>


                        <!-- BRAND -->

                        <div class="col-md-6">

                            <label class="form-label">

                                Brand

                            </label>

                            <input
                            type="text"
                            name="brand"
                            class="form-control"
                            placeholder="Enter brand"
                            required>

                        </div>


                        <!-- CATEGORY -->

                        <div class="col-md-6">

                            <label class="form-label">

                                Category

                            </label>

                            <select
                            name="category_id"
                            class="form-select"
                            required>

                                <option value="">

                                    Select Category

                                </option>


                                <?php

                                while(
                                    $category =
                                    mysqli_fetch_assoc(
                                        $categoryQuery
                                    )
                                ){

                                ?>

                                <option
                                value="<?php echo $category['id']; ?>">

                                    <?php
                                    echo $category['category_name'];
                                    ?>

                                </option>

                                <?php } ?>

                            </select>

                        </div>


                        <!-- PRICE -->

                        <div class="col-md-3">

                            <label class="form-label">

                                Price

                            </label>

                            <input
                            type="number"
                            name="price"
                            class="form-control"
                            placeholder="₹ Price"
                            min="0"
                            step="0.01"
                            required>

                        </div>


                        <!-- STOCK -->

                        <div class="col-md-3">

                            <label class="form-label">

                                Stock

                            </label>

                            <input
                            type="number"
                            name="stock"
                            class="form-control"
                            placeholder="Stock"
                            min="0"
                            required>

                        </div>


                        <!-- IMAGE -->

                        <div class="col-md-6">

                            <label class="form-label">

                                Product Image

                            </label>

                            <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept="image/*"
                            required>

                            <small class="text-muted">

                                JPG, JPEG, PNG or WEBP

                            </small>

                        </div>


                    </div>


                    <hr class="my-4">


                    <!-- BUTTONS -->

                    <div class="d-flex gap-2">


                        <button
                        type="submit"
                        name="add_product"
                        class="btn btn-primary">

                            <i class="bi bi-plus-circle"></i>

                            Add Product

                        </button>


                        <a
                        href="products.php"
                        class="btn btn-light">

                            Cancel

                        </a>


                    </div>


                </form>


            </div>


        </div>


    </div>


</div>


</body>

</html>