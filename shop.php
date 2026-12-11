<?php

session_start();

include "includes/database.php";


// =========================================
// FETCH ALL ACTIVE PRODUCTS
// =========================================

$productQuery = "
    SELECT 
        products.*,
        categories.category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    WHERE products.status = 1
    ORDER BY products.created_at DESC
";

$productResult = mysqli_query($conn, $productQuery);


// Check query
if (!$productResult) {
    die("Product Query Error: " . mysqli_error($conn));
}


// =========================================
// COUNT PRODUCTS
// =========================================

$productCountQuery = "
    SELECT COUNT(*) AS total_products
    FROM products
    WHERE status = 1
";

$productCountResult = mysqli_query($conn, $productCountQuery);

$productCountData = mysqli_fetch_assoc($productCountResult);

$totalProducts = $productCountData['total_products'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>ElectroMart | All Products</title>


    <!-- Bootstrap CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Bootstrap Icons -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet">


    <!-- Google Font -->

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">


    <!-- Global CSS -->

    <link rel="stylesheet"
          href="assets/css/style.css">


    <!-- Shop CSS -->

    <link rel="stylesheet"
          href="assets/css/shop.css">

</head>


<body>


<!-- =========================================
     NAVBAR
========================================= -->

<?php include "includes/navbar.php"; ?>


<!-- =========================================
     SHOP HEADER
========================================= -->

<section class="shop-header">

    <div class="container">

        <nav aria-label="breadcrumb">

            <ol class="breadcrumb">

                <li class="breadcrumb-item">

                    <a href="index.php">
                        Home
                    </a>

                </li>

                <li class="breadcrumb-item active">

                    All Products

                </li>

            </ol>

        </nav>


        <div class="shop-title-row">

            <div>

                <h1>
                    All Products
                </h1>

                <p>
                    Explore all our latest electronics products.
                </p>

            </div>


            <div class="product-count">

                <strong>

                    <?php echo $totalProducts; ?>+

                </strong>

                <span>
                    Products Available
                </span>

            </div>

        </div>

    </div>

</section>



<!-- =========================================
     ALL PRODUCTS
========================================= -->

<section class="shop-section">

    <div class="container">


        <div class="section-title text-center mb-5">

            <h2>
                All Products
            </h2>

            <p>
                Discover the latest electronics at ElectroMart.
            </p>

        </div>



        <!-- PRODUCT GRID -->

        <div class="row g-4">


            <?php while ($product = mysqli_fetch_assoc($productResult)) { ?>


                <!-- =================================
                     PRODUCT COLUMN
                ================================== -->

                <div class="col-xl-3 col-lg-4 col-md-6">


                    <!-- =================================
                         PRODUCT CARD
                    ================================== -->

                    <div
                        class="product-card product-clickable"
                        onclick="openProduct(<?php echo $product['id']; ?>)"
                    >


                        <!-- PRODUCT IMAGE -->

                        <div class="product-image-box">


                            <!-- DISCOUNT -->

                            <?php if ($product['discount'] > 0) { ?>

                                <span class="product-badge">

                                    -<?php echo $product['discount']; ?>%

                                </span>

                            <?php } ?>


                            <!-- PRODUCT IMAGE -->

                            <img
                                src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>"
                                alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                class="product-image">


                        </div>



                        <!-- PRODUCT CONTENT -->

                        <div class="product-content">


                            <!-- PRODUCT NAME -->

                            <h5 class="product-name">

                                <?php echo htmlspecialchars($product['product_name']); ?>

                            </h5>


                            <!-- BRAND -->

                            <small class="product-brand">

                                <?php echo htmlspecialchars($product['brand']); ?>

                            </small>


                            <!-- CATEGORY -->

                            <div class="product-category">

                                <?php echo htmlspecialchars($product['category_name']); ?>

                            </div>


                            <!-- RATING -->

                            <div class="product-rating">

                                <span class="stars">

                                    ★★★★★

                                </span>

                                <span class="review-count">

                                    <?php echo $product['rating']; ?>

                                    Rating

                                </span>

                            </div>


                            <!-- PRICE -->

                            <div class="product-price">


                                <?php if (!empty($product['old_price'])) { ?>

                                    <span class="old-price">

                                        ₹<?php echo number_format($product['old_price']); ?>

                                    </span>

                                <?php } ?>


                                <span class="current-price">

                                    ₹<?php echo number_format($product['price']); ?>

                                </span>


                            </div>



                            <!-- ADD TO CART -->

                            <button
                                type="button"
                                class="add-cart-btn"
                                onclick="event.stopPropagation(); openProduct(<?php echo $product['id']; ?>)"
                            >

                                <i class="bi bi-cart3"></i>

                                Add To Cart

                            </button>


                        </div>


                    </div>


                </div>


            <?php } ?>


        </div>


    </div>

</section>



<!-- =========================================
     FOOTER
========================================= -->

<footer class="main-footer">

    <div class="container">

        <div class="footer-bottom">

            <div class="copyright">

                © 2026 ElectroMart.
                All Rights Reserved.

            </div>

        </div>

    </div>

</footer>



<!-- =========================================
     PRODUCT CLICK JAVASCRIPT
========================================= -->

<script>

function openProduct(productId)
{
    window.location.href =
        "product-details.php?id=" + productId;
}

</script>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>