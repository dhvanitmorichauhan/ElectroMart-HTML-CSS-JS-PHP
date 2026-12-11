<?php

$currentPage = basename($_SERVER['PHP_SELF']);
$currentUrl = $_SERVER['REQUEST_URI'];

?>
<div class="sidebar">

    <!-- Logo -->
    <div class="logo">
        <h2>
            Electro<span>Mart</span>
        </h2>
        <p>
            Admin Panel
        </p>
    </div>

    <!-- Navigation -->
    <ul>
       <li>
  <a href="/ElectroMart/admin/dashboard.php"
   class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">

    <i class="bi bi-speedometer2"></i>
    <span>Dashboard</span>

</a>
        <li>
   <a href="/ElectroMart/admin/products.php"
    class="<?php echo ($currentPage == 'products.php') ? 'active' : ''; ?>">
        <i class="bi bi-box-seam"></i>
        <span>Products</span>
    </a>
</li>
        </li>
        <li>
            <a href="../categories/index.php"
            class="<?php echo ($currentPage == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'categories') !== false) ? 'active' : ''; ?>">
                <i class="bi bi-grid"></i>
                <span>Categories</span>
            </a>
        </li>
         <!-- Orders -->
   <li>
    <a href="/ElectroMart/admin/orders/index.php"
       class="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/orders/') !== false) ? 'active' : ''; ?>">

        <i class="bi bi-bag-check"></i>
        <span>Orders</span>

    </a>
</li>
        <li>
            <a href="../customers/index.php"
            class="<?php echo (strpos($currentUrl, 'customers') !== false) ? 'active' : ''; ?>">
                <i class="bi bi-people"></i>
                <span>Customers</span>
            </a>

        </li>
       <li>
    <a href="../payments/index.php"
       class="<?php echo (strpos($currentUrl, 'payments') !== false) ? 'active' : ''; ?>">

        <i class="bi bi-credit-card"></i>
        <span>Payments</span>

    </a>
</li>
        <li>
             <a href="../admins/index.php"
               class="<?php echo (strpos($currentUrl, 'admins') !== false) ? 'active' : ''; ?>">
                <i class="bi bi-person-badge"></i>
                <span>Admins</span>
            </a>
        </li>
        <li>
           <a href="../reports/index.php"
               class="<?php echo (strpos($currentUrl, 'reports') !== false) ? 'active' : ''; ?>">
                <i class="bi bi-bar-chart-line"></i>
                <span>Reports</span>
            </a>
        </li>
        <li>
             <a href="../settings/index.php"
               class="<?php echo (strpos($currentUrl, 'settings') !== false) ? 'active' : ''; ?>">

                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </li>
        <li>
            <a href="../logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>