<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

include "includes/database.php";


$user_id = $_SESSION['user_id'];

$order_id = isset($_GET['id'])
    ? intval($_GET['id'])
    : 0;


if ($order_id <= 0) {

    header("Location: orders.php");
    exit();

}


/* =========================================
   CHECK ORDER BELONGS TO CURRENT USER
========================================= */

$checkQuery = "
    SELECT order_id, order_status

    FROM orders

    WHERE order_id = '$order_id'

    AND user_id = '$user_id'

    LIMIT 1
";

$checkResult = mysqli_query(
    $conn,
    $checkQuery
);


$order = mysqli_fetch_assoc(
    $checkResult
);


if (!$order) {

    header("Location: orders.php");
    exit();

}


/* =========================================
   CANCEL ORDER
========================================= */

if (
    $order['order_status'] == 'Pending' ||
    $order['order_status'] == 'Processing'
) {

    mysqli_query(
        $conn,
        "
        UPDATE orders

        SET order_status = 'Cancelled'

        WHERE order_id = '$order_id'

        AND user_id = '$user_id'
        "
    );

}


header("Location: orders.php");

exit();

?>