<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "includes/database.php";
include "includes/fpdf/fpdf.php";



// =====================================
// USER LOGIN CHECK
// =====================================

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;

}

$user_id = $_SESSION['user_id'];


// =====================================
// CHECK ORDER ID
// =====================================

if (!isset($_GET['id'])) {

    header("Location: index.php");
    exit;

}

$order_id = (int) $_GET['id'];


// =====================================
// FETCH ORDER
// =====================================

$orderQuery = mysqli_query($conn, "
    SELECT *
    FROM orders
    WHERE order_id = '$order_id'
    AND user_id = '$user_id'
");

if (mysqli_num_rows($orderQuery) == 0) {

    header("Location: index.php");
    exit;

}

$order = mysqli_fetch_assoc($orderQuery);


// =====================================
// FETCH ORDER ITEMS
// =====================================

$itemsQuery = mysqli_query($conn, "
    SELECT *
    FROM order_items
    WHERE order_id = '$order_id'
");


// =====================================
// CREATE PDF
// =====================================

$pdf = new FPDF();
$pdf->AddPage();


// HEADER

$pdf->SetFont('Arial', 'B', 20);
$pdf->Cell(0, 10, 'ElectroMart', 0, 1);

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, 'Ahmedabad, Gujarat', 0, 1);
$pdf->Cell(0, 6, 'support@electromart.com | +91 98765 43210', 0, 1);

$pdf->Ln(5);


// INVOICE TITLE

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, 'INVOICE', 0, 1);

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, 'Order #' . $order['order_number'], 0, 1);
$pdf->Cell(0, 6, 'Date: ' . date("d M Y", strtotime($order['order_date'])), 0, 1);

$pdf->Ln(5);


// BILLING INFO

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 7, 'Billed To:', 0, 1);

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, $order['full_name'], 0, 1);
$pdf->Cell(0, 6, $order['address'], 0, 1);
$pdf->Cell(0, 6, $order['city'] . ', ' . $order['state'] . ' - ' . $order['pincode'], 0, 1);
$pdf->Cell(0, 6, 'Mobile: ' . $order['mobile'], 0, 1);
$pdf->Cell(0, 6, 'Email: ' . $order['email'], 0, 1);

$pdf->Ln(5);

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, 'Payment Method: ' . $order['payment_method'], 0, 1);
$pdf->Cell(0, 6, 'Payment Status: ' . $order['payment_status'], 0, 1);
$pdf->Cell(0, 6, 'Order Status: ' . $order['order_status'], 0, 1);

$pdf->Ln(8);


// TABLE HEADER

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230);

$pdf->Cell(80, 8, 'Product', 1, 0, 'L', true);
$pdf->Cell(30, 8, 'Price', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Qty', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Subtotal', 1, 1, 'R', true);


// TABLE ROWS

$pdf->SetFont('Arial', '', 10);

while ($item = mysqli_fetch_assoc($itemsQuery)) {

    $pdf->Cell(80, 8, $item['product_name'], 1);
    $pdf->Cell(30, 8, 'Rs. ' . number_format($item['price']), 1, 0, 'C');
    $pdf->Cell(20, 8, $item['quantity'], 1, 0, 'C');
    $pdf->Cell(40, 8, 'Rs. ' . number_format($item['subtotal']), 1, 1, 'R');

}

$pdf->Ln(5);


// TOTAL

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(130, 8, '', 0);
$pdf->Cell(40, 8, 'Total: Rs. ' . number_format($order['total_amount']), 0, 1, 'R');

$pdf->Ln(10);


// FOOTER

$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 6, 'Thank you for shopping with ElectroMart!', 0, 1, 'C');


// =====================================
// OUTPUT PDF (download)
// =====================================

$pdf->Output('D', 'Invoice_' . $order['order_number'] . '.pdf');
exit;

?>