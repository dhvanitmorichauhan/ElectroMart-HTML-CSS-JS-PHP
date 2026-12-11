<?php

include "admin_auth.php";
include "../includes/database.php";

/* ==============================
   DASHBOARD STATISTICS
============================== */

// Total Products
$productQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$productData = mysqli_fetch_assoc($productQuery);
$totalProducts = $productData['total'];

// Total Categories
$categoryQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories");
$categoryData = mysqli_fetch_assoc($categoryQuery);
$totalCategories = $categoryData['total'];

// Total Users
$userQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$userData = mysqli_fetch_assoc($userQuery);
$totalUsers = $userData['total'];

// Total Orders
$orderQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$orderData = mysqli_fetch_assoc($orderQuery);
$totalOrders = $orderData['total'];

/* ==========================================
   TOP SELLING PRODUCTS
========================================== */

$topProducts = mysqli_query($conn,"
SELECT
id,
product_name,
brand,
price,
stock,
image
FROM products
ORDER BY id DESC
LIMIT 5
");

/* ==========================================
   LOW STOCK PRODUCTS
========================================== */

$lowStock = mysqli_query($conn,"
SELECT
product_name,
price,
stock
FROM products
WHERE stock <= 5
ORDER BY stock ASC
LIMIT 5
");

/* ===========================
   TOTAL REVENUE
=========================== */

$revenueQuery = mysqli_query($conn,"
SELECT SUM(total_amount) AS revenue
FROM orders
WHERE payment_status='Paid'
");

$revenueData = mysqli_fetch_assoc($revenueQuery);

$totalRevenue = $revenueData['revenue'];

if($totalRevenue=="")
{
    $totalRevenue = 0;
}


/* ===========================
   PENDING ORDERS
=========================== */

$pendingQuery = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM orders
WHERE order_status='Pending'
");

$pendingData = mysqli_fetch_assoc($pendingQuery);

$totalPending = $pendingData['total'];


/* ===========================
   DELIVERED ORDERS
=========================== */

$deliveredQuery = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM orders
WHERE order_status='Delivered'
");

$deliveredData = mysqli_fetch_assoc($deliveredQuery);

$totalDelivered = $deliveredData['total'];
/* ==========================================
   RECENT ORDERS
========================================== */

$recentOrders = mysqli_query($conn, "
SELECT
    order_number,
    full_name,
    total_amount,
    payment_method,
    order_status,
    order_date
FROM orders
ORDER BY order_date DESC
LIMIT 5
");

/* =====================================
   LATEST CUSTOMERS
===================================== */

$latestCustomers = mysqli_query($conn,"
SELECT
full_name,
email,
created_at
FROM users
ORDER BY created_at DESC
LIMIT 5
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>

        Dashboard | ElectroMart Admin

    </title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
          rel="stylesheet">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Admin CSS -->

    <link rel="stylesheet"
          href="assets/css/admin.css">
          
          <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="admin-wrapper">

    <!-- Sidebar -->

    <?php include "includes/sidebar.php"; ?>

    <!-- Main Content -->

    <div class="main-content">

        <!-- Topbar -->

        <?php include "includes/topbar.php"; ?>

        <!-- Dashboard Content -->

        <div class="content-area">
            <!-- WELCOME BANNER -->

<div class="welcome-banner">

    <div class="welcome-left">

        <h2>

            Welcome Back,
            <?php echo $_SESSION['admin_name']; ?> 👋

        </h2>

        <p>

            Manage your products, orders, customers and monitor your ElectroMart store.

        </p>

    </div>

    <div class="welcome-right">

        <div class="welcome-date">

            <i class="bi bi-calendar3"></i>

            <?php echo date("d F Y"); ?>

        </div>

    </div>

</div>



            <!-- ==========================================
     DASHBOARD STATISTICS
========================================== -->

<div class="dashboard-stats">

    <!-- Products -->

    <div class="stat-box products">

        <div class="stat-icon">
            <i class="bi bi-box-seam"></i>
        </div>

        <div class="stat-content">

            <h5>Total Products</h5>

            <h2><?php echo $totalProducts; ?></h2>

            <p>Available Products</p>

        </div>

    </div>


    <!-- Categories -->

    <div class="stat-box categories">

        <div class="stat-icon">
            <i class="bi bi-grid"></i>
        </div>

        <div class="stat-content">

            <h5>Categories</h5>

            <h2><?php echo $totalCategories; ?></h2>

            <p>Product Categories</p>

        </div>

    </div>


    <!-- Customers -->

    <div class="stat-box customers">

        <div class="stat-icon">
            <i class="bi bi-people-fill"></i>
        </div>

        <div class="stat-content">

            <h5>Customers</h5>

            <h2><?php echo $totalUsers; ?></h2>

            <p>Registered Users</p>

        </div>

    </div>


    <!-- Orders -->

    <div class="stat-box orders">

        <div class="stat-icon">
            <i class="bi bi-bag-check-fill"></i>
        </div>

        <div class="stat-content">

            <h5>Orders</h5>

            <h2><?php echo $totalOrders; ?></h2>

            <p>Placed Orders</p>

        </div>

    </div>

</div>

            <!-- Dashboard Statistics Cards -->
             <!-- ANALYTICS SECTION -->

<div class="dashboard-row">

    <!-- Sales Analytics -->
    <div class="analytics-card">

        <div class="card-header">

            <div>

                <h3>Sales Analytics</h3>

                <p>Last 6 Months Performance</p>

            </div>

            <select>

                <option>Last 6 Months</option>

                <option>This Year</option>

            </select>

        </div>

        <div class="chart-area">

            <canvas id="salesChart"></canvas>

        </div>

    </div>


    <!-- Order Summary -->
    <div class="summary-card">

        <h3>Order Summary</h3>

        <br>

        <div class="summary-box">

            <h4><?php echo $totalOrders; ?></h4>

            <span>Total Orders</span>

        </div>

        <div class="summary-box">

            <h4><?php echo $totalPending; ?></h4>

            <span>Pending Orders</span>

        </div>

        <div class="summary-box">

            <h4><?php echo $totalDelivered; ?></h4>

            <span>Delivered Orders</span>

        </div>

        <div class="summary-box">

            <h4>₹<?php echo number_format($totalRevenue); ?></h4>

            <span>Total Revenue</span>

        </div>

    </div>

</div>

<!-- ==========================================
        SALES ANALYTICS SECTION
========================================== -->

<div class="dashboard-content">

    <!-- LEFT -->

    <div class="sales-card">

        <div class="card-header">

            <div>

                <h3>Sales Analytics</h3>

                <span>Last 6 Months Performance</span>

            </div>

            <button class="btn btn-primary btn-sm">

                View Report

            </button>

        </div>

        <div class="chart-box">

            <canvas id="salesChart"></canvas>

        </div>

    </div>


    <!-- RIGHT -->

    <div class="summary-card">

        <h3>Quick Summary</h3>

        <hr>

        <div class="summary-item">

            <span>Total Orders</span>

            <strong><?php echo $totalOrders; ?></strong>

        </div>

        <div class="summary-item">

            <span>Pending Orders</span>

            <strong><?php echo $totalPending; ?></strong>

        </div>

        <div class="summary-item">

            <span>Delivered Orders</span>

            <strong><?php echo $totalDelivered; ?></strong>

        </div>

        <div class="summary-item">

            <span>Total Revenue</span>

            <strong>

                ₹<?php echo number_format($totalRevenue); ?>

            </strong>

        </div>

    </div>

</div>



            <!-- Sales Chart -->
             <script>

const ctx = document.getElementById('salesChart');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: [

            'Jan',

            'Feb',

            'Mar',

            'Apr',

            'May',

            'Jun'

        ],

        datasets: [{

            label: 'Sales',

            data: [

                12000,

                19000,

                15000,

                25000,

                22000,

                30000

            ],

            borderColor: '#4F46E5',

            backgroundColor: 'rgba(79,70,229,.15)',

            fill: true,

            tension: .4,

            pointRadius:5,

            pointBackgroundColor:'#4F46E5'

        }]

    },

    options: {

        responsive:true,

        maintainAspectRatio:false,

        plugins:{

            legend:{

                display:false

            }

        },

        scales:{

            y:{

                beginAtZero:true,

                grid:{

                    color:'#ECECEC'

                }

            },

            x:{

                grid:{

                    display:false

                }

            }

        }

    }

});

</script>



            <!-- Order Status Chart -->
            <!-- ==========================================
RECENT ORDERS
========================================== -->

<div class="dashboard-card mt-4">

    <div class="card-header-custom">

        <h4>Recent Orders</h4>

        <a href="orders.php" class="view-all-btn">

            View All

        </a>

    </div>

    <div class="table-responsive">

        <table class="table recent-order-table align-middle">

            <thead>

                <tr>

                    <th>Order ID</th>

                    <th>Customer</th>

                    <th>Total</th>

                    <th>Payment</th>

                    <th>Status</th>

                    <th>Date</th>

                </tr>

            </thead>

            <tbody>

            <?php while($order=mysqli_fetch_assoc($recentOrders)){ ?>

                <tr>

                    <td>

                        <?php echo $order['order_number']; ?>

                    </td>

                    <td>

                        <?php echo $order['full_name']; ?>

                    </td>

                    <td>

                        ₹<?php echo number_format($order['total_amount']); ?>

                    </td>

                    <td>

                        <?php echo $order['payment_method']; ?>

                    </td>

                    <td>

<?php

$status=$order['order_status'];

$class="secondary";

if($status=="Pending"){

$class="warning";

}

elseif($status=="Delivered"){

$class="success";

}

elseif($status=="Cancelled"){

$class="danger";

}

elseif($status=="Processing"){

$class="primary";

}

?>

<span class="badge bg-<?php echo $class; ?>">

<?php echo $status; ?>

</span>

                    </td>

                    <td>

                        <?php echo date("d M Y",strtotime($order['order_date'])); ?>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>


<div class="row mt-4">

    <!-- Top Selling Products -->

    <div class="col-lg-8">

        <div class="dashboard-card">

            <div class="card-header-custom">

                <h4>Top Selling Products</h4>

            </div>

            <table class="table product-table">

<tbody>

<?php while($product=mysqli_fetch_assoc($topProducts)){ ?>

<tr>

<td width="70">

<img src="../assets/images/products/<?php echo $product['image']; ?>">

</td>

<td>

<h6>

<?php echo $product['product_name']; ?>

</h6>

<small>

<?php echo $product['brand']; ?>

</small>

<br>

<div class="rating">

★★★★★

</div>

</td>

<td width="120">

<span class="price">

₹<?php echo number_format($product['price']); ?>

</span>

</td>

<td width="170">

<div class="stock-bar">

<div class="stock-progress"

style="width:<?php echo min($product['stock'],100); ?>%">

</div>

</div>

<small>

<?php echo $product['stock']; ?> Units

</small>

</td>

<td width="150">

<?php

if($product['stock']>20){

echo "<span class='status in-stock'>In Stock</span>";

}

elseif($product['stock']>5){

echo "<span class='status low-stock'>Low Stock</span>";

}

else{

echo "<span class='status out-stock'>Out of Stock</span>";

}

?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

        </div>

    </div>



  <!-- Low Stock Products -->

<div class="col-lg-4">

<div class="dashboard-card">

<div class="card-header-custom">

<h4>Low Stock Products</h4>

</div>

<div class="low-stock-list">

<?php while($row=mysqli_fetch_assoc($lowStock)){ ?>

<div class="low-stock-item">

<div class="product-left">

<img src="../assets/images/products/<?php echo $row['image']; ?>">

<div>

<h6>

<?php echo $row['product_name']; ?>

</h6>

<small>

Stock :
<?php echo $row['stock']; ?>

</small>

</div>

</div>

<div>

<?php

if($row['stock']==0){

echo "<span class='badge bg-danger'>Out</span>";

}

elseif($row['stock']<=5){

echo "<span class='badge bg-warning text-dark'>Low</span>";

}

else{

echo "<span class='badge bg-success'>Good</span>";

}

?>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

         <!-- =====================================
     LATEST CUSTOMERS
===================================== -->

<div class="dashboard-card mt-4">

    <div class="card-header-custom">

        <h3>Latest Customers</h3>

        <a href="customers.php">View All</a>

    </div>

    <table class="table custom-table">

        <thead>

            <tr>

                <th>Name</th>

                <th>Email</th>

                <th>Joined</th>

            </tr>

        </thead>

        <tbody>

        <?php while($customer = mysqli_fetch_assoc($latestCustomers)){ ?>

            <tr>

                <td><?php echo $customer['full_name']; ?></td>

                <td><?php echo $customer['email']; ?></td>

                <td><?php echo date("d M Y",strtotime($customer['created_at'])); ?></td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>  




        </div>

    </div>

</div>

<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<!-- Admin JS -->

<script src="assets/js/admin.js"></script>

</body>

</html>