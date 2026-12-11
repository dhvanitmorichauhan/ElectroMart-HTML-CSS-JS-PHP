<?php

include "admin_auth.php";
include "../includes/database.php";


// ==========================================
// CHECK PRODUCT ID
// ==========================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header("Location: products.php");
    exit();

}

$product_id = (int)$_GET['id'];


// ==========================================
// CHECK PRODUCT
// ==========================================

$productQuery = mysqli_query(
    $conn,
    "SELECT id FROM products WHERE id = $product_id"
);

if (!$productQuery) {

    die("Product Query Error: " . mysqli_error($conn));

}

if (mysqli_num_rows($productQuery) == 0) {

    die("Product not found. Product ID: " . $product_id);

}


// ==========================================
// DELETE PRODUCT
// ==========================================

$deleteQuery = mysqli_query(
    $conn,
    "DELETE FROM products WHERE id = $product_id"
);


// ==========================================
// CHECK DELETE
// ==========================================

if (!$deleteQuery) {

    die(
        "Delete Error: " .
        mysqli_error($conn)
    );

}


// ==========================================
// SUCCESS
// ==========================================

header("Location: products.php?success=deleted");
exit();

?>