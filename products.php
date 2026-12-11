<?php

include "admin_auth.php";
include "../includes/database.php";

$productQuery = mysqli_query($conn,"
SELECT
products.*,
categories.category_name
FROM products
LEFT JOIN categories
ON products.category_id = categories.id
ORDER BY products.id DESC
");

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Products | ElectroMart Admin

</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
rel="stylesheet">

<link rel="stylesheet"
href="assets/css/admin.css">

</head>

<body>

<div class="admin-wrapper">

<?php include "includes/sidebar.php"; ?>

<div class="main-content">

<?php include "includes/topbar.php"; ?>

<div class="content-area">

<!-- ========================= -->

<div class="page-header">

<div>

<h2>

Products Management

</h2>

<p>

Manage all products from here.

</p>

</div>

<a
href="add_product.php"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Product

</a>

</div>

<!-- ========================= -->

<div class="dashboard-card">

<!-- ==========================================
PRODUCT TOOLBAR
========================================== -->

<div class="product-toolbar">

    <div class="toolbar-left">

        <div class="search-box">

            <i class="bi bi-search"></i>

            <input
            type="text"
            id="productSearch"
            placeholder="Search Product...">

        </div>

    </div>

    <div class="toolbar-right">

       <select id="categoryFilter">

    <option value="">All Categories</option>

    <?php

    $categoryQuery = mysqli_query($conn,"
        SELECT *
        FROM categories
        ORDER BY category_name ASC
    ");

    while($cat = mysqli_fetch_assoc($categoryQuery)){

    ?>

        <option value="<?php echo htmlspecialchars($cat['category_name']); ?>">

            <?php echo htmlspecialchars($cat['category_name']); ?>

        </option>

    <?php } ?>

</select>

    <select id="stockFilter">

    <option value="">All Stock</option>

    <option value="In Stock">
        In Stock
    </option>

    <option value="Low Stock">
        Low Stock
    </option>

    <option value="Out Of Stock">
        Out Of Stock
    </option>

</select>

        <div class="product-count">

            Total :

            <strong>

                <?php echo mysqli_num_rows($productQuery); ?>

            </strong>

        </div>

    </div>

</div>

<div class="table-responsive">

<table
    class="table table-hover align-middle"
    id="productsTable">

<thead>

<tr>

<th>ID</th>
<th>Image</th>
<th>Product</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
<th>Status</th>


<th width="170">
Action
</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($productQuery)){ ?>

<?php

    // Stock status
    if($row['stock'] > 10){

        $stockStatus = "In Stock";

    }
    elseif($row['stock'] > 0){

        $stockStatus = "Low Stock";

    }
    else{

        $stockStatus = "Out Of Stock";

    }

?>

<tr
    class="product-row"
    data-product="<?php echo htmlspecialchars($row['product_name']); ?>"
    data-brand="<?php echo htmlspecialchars($row['brand']); ?>"
    data-category="<?php echo htmlspecialchars($row['category_name']); ?>"
    data-stock="<?php echo $stockStatus; ?>"
    data-id="<?php echo $row['id']; ?>">

<td>

<?php echo $row['id']; ?>

</td>

<td>

<img
src="../assets/images/products/<?php echo $row['image'];?>"
width="60"
class="rounded">

</td>

<td>

<strong>

<?php echo $row['product_name']; ?>

</strong>

<br>

<small>

<?php echo $row['brand']; ?>

</small>

</td>

<td>

<?php echo $row['category_name']; ?>

</td>

<td>

₹<?php echo number_format($row['price']);?>

</td>

<td>

<?php echo $row['stock'];?>

</td>

<td>
    

<?php

if($row['stock']>10){

echo "<span class='badge bg-success'>In Stock</span>";

}

elseif($row['stock']>0){

echo "<span class='badge bg-warning text-dark'>Low Stock</span>";

}

else{

echo "<span class='badge bg-danger'>Out Of Stock</span>";

}

?>

</td>

<td>

<a href="edit_product.php?id=<?php echo $row['id']; ?>"
   class="btn btn-warning btn-sm">
    <i class="bi bi-pencil-square"></i>
</a>

<a href="./delete_product.php?id=<?php echo (int)$row['id']; ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure you want to delete this product?');">

    <i class="bi bi-trash"></i>
    Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("productSearch");

    const categoryFilter = document.getElementById("categoryFilter");

    const stockFilter = document.getElementById("stockFilter");

    const productRows = document.querySelectorAll(".product-row");


    function filterProducts() {

        const searchValue =
            searchInput.value.toLowerCase().trim();

        const selectedCategory =
            categoryFilter.value.toLowerCase();

        const selectedStock =
            stockFilter.value.toLowerCase();


        productRows.forEach(function (row) {

            const productName =
                row.dataset.product.toLowerCase();

            const brand =
                row.dataset.brand.toLowerCase();

            const category =
                row.dataset.category.toLowerCase();

            const stock =
                row.dataset.stock.toLowerCase();

            const productId =
                row.dataset.id.toLowerCase();


            // ==============================
            // SEARCH
            // ==============================

            const searchMatch =
                productName.includes(searchValue) ||
                brand.includes(searchValue) ||
                category.includes(searchValue) ||
                productId.includes(searchValue);


            // ==============================
            // CATEGORY FILTER
            // ==============================

            const categoryMatch =
                selectedCategory === "" ||
                category === selectedCategory;


            // ==============================
            // STOCK FILTER
            // ==============================

            const stockMatch =
                selectedStock === "" ||
                stock === selectedStock;


            // ==============================
            // FINAL RESULT
            // ==============================

            if (
                searchMatch &&
                categoryMatch &&
                stockMatch
            ) {

                row.style.display = "";

            }
            else {

                row.style.display = "none";

            }

        });

    }


    // Search
    searchInput.addEventListener(
        "input",
        filterProducts
    );


    // Category
    categoryFilter.addEventListener(
        "change",
        filterProducts
    );


    // Stock
    stockFilter.addEventListener(
        "change",
        filterProducts
    );

});

</script>

</body>

</html>