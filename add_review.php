<?php

session_start();
include "includes/database.php";


// =====================================
// USER LOGIN CHECK
// =====================================

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;

}

$user_id = $_SESSION['user_id'];


// =====================================
// SAVE REVIEW
// =====================================

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $product_id  = (int) $_POST['product_id'];
    $rating      = (int) $_POST['rating'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);


    // Check product id
    if ($product_id <= 0) {

        header("Location: shop.php");
        exit;

    }


    // Check rating range
    if ($rating < 1 || $rating > 5) {

        $rating = 5;

    }


    // Check empty review
    if (empty(trim($_POST['review_text']))) {

        header("Location: product-details.php?id=" . $product_id);
        exit;

    }


    // =====================================
    // INSERT REVIEW
    // =====================================

    mysqli_query($conn, "
        INSERT INTO reviews(
            product_id,
            user_id,
            rating,
            review_text
        )
        VALUES(
            '$product_id',
            '$user_id',
            '$rating',
            '$review_text'
        )
    ");


    header("Location: product-details.php?id=" . $product_id . "#reviews");
    exit;

}


header("Location: shop.php");
exit;

?>