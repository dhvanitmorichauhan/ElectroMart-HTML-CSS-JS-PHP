<?php

include "admin_auth.php";
include "../includes/database.php";


// ==========================================
// CHECK PRODUCT ID
// ==========================================

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){

    header("Location: products.php");
    exit();

}

$product_id = (int)$_GET['id'];


// ==========================================
// GET PRODUCT
// ==========================================

$productQuery = mysqli_query($conn, "

    SELECT *
    FROM products
    WHERE id = $product_id

");

if(mysqli_num_rows($productQuery) == 0){

    header("Location: products.php");
    exit();

}

$product = mysqli_fetch_assoc($productQuery);


// ==========================================
// UPDATE PRODUCT
// ==========================================

if(isset($_POST['update_product'])){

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


    // ======================================
    // IMAGE UPDATE
    // ======================================

    if(
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ){

        $image = $_FILES['image']['name'];

        $tmp_image = $_FILES['image']['tmp_name'];

        $imageName = time() . "_" . basename($image);

        $uploadPath =
        "../assets/images/products/" . $imageName;


        if(move_uploaded_file(
            $tmp_image,
            $uploadPath
        )){

            // Delete old image

            if(
                !empty($product['image']) &&
                file_exists(
                    "../assets/images/products/" .
                    $product['image']
                )
            ){

                unlink(
                    "../assets/images/products/" .
                    $product['image']
                );

            }


            $updateQuery = mysqli_query($conn, "

                UPDATE products

                SET

                category_id = '$category_id',

                product_name = '$product_name',

                brand = '$brand',

                price = '$price',

                stock = '$stock',

                image = '$imageName'

                WHERE id = $product_id

            ");

        }

    }else{

        // ==================================
        // UPDATE WITHOUT IMAGE
        // ==================================

        $updateQuery = mysqli_query($conn, "

            UPDATE products

            SET

            category_id = '$category_id',

            product_name = '$product_name',

            brand = '$brand',

            price = '$price',

            stock = '$stock'

            WHERE id = $product_id

        ");

    }


    // ======================================
    // REDIRECT
    // ======================================

    if($updateQuery){

        header(
            "Location: products.php?success=updated"
        );

        exit();

    }

}


// ==========================================
// CATEGORY LIST
// ==========================================

$categoryQuery = mysqli_query($conn, "

    SELECT
    id,
    category_name

    FROM categories

    WHERE status = 1

    ORDER BY category_name ASC

");

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Edit Product | ElectroMart Admin

</title>


<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">


<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
rel="stylesheet">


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

                    <h2>Edit Product</h2>

                    <p>
                        Update product information.
                    </p>

                </div>


                <a
                href="products.php"
                class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Back to Products

                </a>

            </div>


            <!-- FORM CARD -->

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
                            value="<?php
                            echo htmlspecialchars(
                                $product['product_name']
                            );
                            ?>"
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
                            value="<?php
                            echo htmlspecialchars(
                                $product['brand']
                            );
                            ?>"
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

                                    $selected =
                                    (
                                        $category['id']
                                        ==
                                        $product['category_id']
                                    )
                                    ? "selected"
                                    : "";

                                ?>

                                <option
                                value="<?php
                                echo $category['id'];
                                ?>"
                                <?php echo $selected; ?>>

                                    <?php
                                    echo htmlspecialchars(
                                        $category['category_name']
                                    );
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
                            value="<?php
                            echo $product['price'];
                            ?>"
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
                            value="<?php
                            echo $product['stock'];
                            ?>"
                            min="0"
                            required>

                        </div>


                        <!-- CURRENT IMAGE -->

                        <div class="col-md-6">

                            <label class="form-label">

                                Current Product Image

                            </label>

                            <br>

                            <?php if(
                                !empty($product['image'])
                            ){ ?>

                                <img
                                src="../assets/images/products/<?php
                                echo htmlspecialchars(
                                    $product['image']
                                );
                                ?>"
                                width="120"
                                height="120"
                                style="
                                object-fit:cover;
                                border-radius:12px;
                                ">

                            <?php } ?>

                        </div>


                        <!-- NEW IMAGE -->

                        <div class="col-md-6">

                            <label class="form-label">

                                Change Product Image

                            </label>

                            <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept="image/*">

                            <small class="text-muted">

                                Leave empty to keep current image.

                            </small>

                        </div>


                    </div>


                    <hr class="my-4">


                    <!-- BUTTONS -->

                    <div class="d-flex gap-2">


                        <button
                        type="submit"
                        name="update_product"
                        class="btn btn-primary">

                            <i class="bi bi-check-circle"></i>

                            Update Product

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