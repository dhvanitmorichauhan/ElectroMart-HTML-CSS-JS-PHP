<?php
session_start();
include "includes/database.php";
// =========================================
// FETCH PRODUCTS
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


// COUNT ACTIVE PRODUCTS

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroMart | Shop</title>

    <!--BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!--BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!--GLOBAL CSS -->
    <link rel="stylesheet" href="assets/css/style.css">


    <!--SHOP PAGE CSS -->

    <link rel="stylesheet" href="assets/css/Categories.css">
</head>
<body>

<!-- =========================================
     NAVBAR
========================================= -->

<?php include "includes/navbar.php"; ?>


<!-- SHOP PAGE HEADER -->
<section class="shop-header">
    <div class="container">

        <!-- BREADCRUMB  -->

        <nav aria-label="breadcrumb" class="shop-breadcrumb">
            <ol class="breadcrumb">

                <!-- HOME -->
                <li class="breadcrumb-item">
                    <a href="index.html">
                        Home
                    </a>
                </li>

                <!-- SHOP -->
                <li class="breadcrumb-item active" aria-current="page">
                    Shop
                </li>
            </ol>
        </nav>

        <!-- SHOP TITLE AREA -->
        <div class="shop-title-row">

            <!-- TITLE -->
            <div>
                <h1>
                    Shop Electronics
                </h1>

                <p>
                    Discover the latest electronics and
                    smart gadgets at great prices.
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

<!-- SHOP CONTENT -->
<section class="shop-section">
    <div class="container">
        <div class="row g-4">

            <!-- FILTER SIDEBAR -->
            <div class="col-lg-3">
                <div class="filter-sidebar">

                    <!-- FILTER HEADER -->
                    <div class="filter-header">
                        <h4>
                            Filters
                        </h4>
                        <button type="button" class="clear-filter">
                            Clear All
                        </button>
                    </div>

                    <!--  CATEGORY FILTERS -->
                    <div class="filter-group">
                        <h5>
                            Categories
                        </h5>
                        <div class="filter-options">

                            <!-- MOBILES -->
                            <label>
                              <input type="checkbox" class="category-filter" data-filter-type="category" value="mobiles">  
                                Mobiles
                            </label>

                            <!-- LAPTOPS -->
                            <label>
                                <input type="checkbox" class="category-filter" data-filter-type="category" value="laptops">
                                Laptops
                            </label>

                            <!-- SMART WATCHES -->
                            <label>
                                <input type="checkbox" class="category-filter" data-filter-type="category" value="watches">
                                Smart Watches
                            </label>

                            <!-- HEADPHONES -->
                            <label>
                                <input type="checkbox" class="category-filter" data-filter-type="category" value="headphones">
                                Headphones
                            </label>

                            <!-- CAMERAS -->
                            <label>
                                <input type="checkbox" class="category-filter" data-filter-type="category" value="cameras">
                                Cameras
                            </label>

                            <!-- GAMING -->
                            <label>
                                <input type="checkbox" class="category-filter" data-filter-type="category" value="gaming">
                                Gaming
                            </label>
                        </div>
                    </div>



                    <!--  BRAND FILTERS -->
                    <div class="filter-group">
                        <h5>
                            Brands
                        </h5>
                        <div class="filter-options">

                            <!-- APPLE -->
                            <label>
                                <input type="checkbox" class="brand-filter" data-filter-type="brand" value="apple">
                                Apple
                            </label>

                            <!-- SAMSUNG -->
                            <label>
                                <input type="checkbox" class="brand-filter" data-filter-type="brand" value="samsung">
                                Samsung
                            </label>

                            <!-- SONY -->
                            <label>
                                <input type="checkbox" class="brand-filter" data-filter-type="brand" value="sony">
                                Sony
                            </label>

                            <!-- HP -->
                            <label>
                                <input type="checkbox" class="brand-filter" data-filter-type="brand" value="hp">
                                HP
                            </label>

                            <!-- DELL -->
                            <label>
                                <input type="checkbox" class="brand-filter" data-filter-type="brand" value="dell">
                                Dell
                            </label>
                        </div>
                    </div>

                    <!--  PRICE FILTER -->
                    <div class="filter-group price-range">
                        <h5>
                            Price Range
                        </h5>
                        <input
                            type="range"
                            class="form-range"
                            min="0"
                            max="200000"
                            value="200000"
                            id="priceRange">
                        <div class="price-values">
                            <span>
                                ₹0
                            </span>
                            <strong id="selectedPrice">
                                ₹2,00,000
                            </strong>
                        </div>
                    </div>
</div>
                <!-- END FILTER SIDEBAR -->
            </div>
            <!-- END FILTER COLUMN -->


<!--  PRODUCT AREA -->

<div class="col-lg-9">

    <!-- SHOP TOOLBAR -->
    <div class="shop-toolbar">

        <!-- PRODUCT SEARCH -->
        <div class="shop-search">

            <i class="bi bi-search"></i>

            <input
                type="search"
                id="shopSearch"
                placeholder="Search products..."
            >

        </div>


        <!-- MOBILE FILTER BUTTON -->

        <div class="mobile-filter-btn">

            <button
                class="btn btn-outline-primary"
                type="button"
                id="mobileFilterBtn">
                <i class="bi bi-funnel"></i>
                Filters
            </button>
        </div>

        <!-- VIEW OPTIONS -->
        <div class="view-options">
            <button
                class="view-btn active"
                type="button"
                id="gridViewBtn">
                <i class="bi bi-grid-3x3-gap"></i>
            </button>

            <button
                class="view-btn"
                type="button"
                id="listViewBtn">
                <i class="bi bi-list"></i>
            </button>
        </div>


        <!-- SORT -->

        <select
            class="sort-select"
            id="sortProducts"
        >

            <option value="featured">
                Sort By: Featured
            </option>

            <option value="low-high">
                Price: Low to High
            </option>

            <option value="high-low">
                Price: High to Low
            </option>

            <option value="newest">
                Newest Products
            </option>

            <option value="rating">
                Customer Rating
            </option>

        </select>

    </div>

    

    <!-- DYNAMIC PRODUCT GRID -->
    <div
        class="row g-4 product-grid"
        id="productGrid">

   
        <!-- PHP PRODUCT LOOP -->

        <?php while ($product = mysqli_fetch_assoc($productResult)) { ?>


            <!-- PRODUCT COLUMN -->

            <div
                class="col-xl-4 col-lg-4 col-md-6 product-column"

                data-id="<?php echo $product['id']; ?>"

                data-category="<?php echo strtolower($product['category_name']); ?>"

                data-brand="<?php echo strtolower($product['brand']); ?>"

                data-price="<?php echo $product['price']; ?>"

                data-rating="<?php echo $product['rating']; ?>">

                <!-- PRODUCT CARD -->
                <div class="product-card product-clickable">


                    <!-- PRODUCT IMAGE AREA -->
                    <div class="product-image-box">


                        <!-- DISCOUNT BADGE -->
                        <?php if ($product['discount'] > 0) { ?>

                            <span class="product-badge">

                                -<?php echo $product['discount']; ?>%

                            </span>

                        <?php } ?>


                        <!-- WISHLIST BUTTON -->
                        <a href="add_to_wishlist.php?id=<?php echo $product['id']; ?>" class="wishlist-btn">
                        <i class="bi bi-heart"></i>
                        </a>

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
                        <a href="product-details.php?id=<?php echo $product['id']; ?>"
                            class="product-details-link">
                            <?php echo htmlspecialchars($product['product_name']); ?>
                        </a>
                        </h5>

                        <!-- BRAND -->
                        <small class="product-brand">
                            <?php echo htmlspecialchars($product['brand']); ?>
                        </small>

                        <!-- RATING -->
                        <div class="product-rating">
                            <span class="stars">
                                ★★★★★
                            </span>
                            <span class="review-count">
                                <?php echo $product['rating']; ?> Rating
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


                        <!-- ADD TO CART BUTTON -->

                        <button type="button" class="add-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add To Cart
                        </button>
                    </div>
                </div>
                <!-- END PRODUCT CARD -->
            </div>
        <?php } ?>
    </div>

    <!-- END PRODUCT GRID -->

</div>

<!-- END PRODUCT AREA -->


<!-- FOOTER -->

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

<!--  BOOTSTRAP JAVASCRIPT -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>


<!--  SHOP JAVASCRIPT -->
<script src="assets/js/Categories.js"></script>

</body>

</html>