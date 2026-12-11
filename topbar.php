<?php

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$adminRole = $_SESSION['admin_role'] ?? 'Administrator';

?>

<div class="topbar">

    <!-- LEFT -->
    <div class="topbar-left">

        <h3>
            <?php
            echo isset($pageTitle) ? htmlspecialchars($pageTitle) : "Dashboard";
            ?>
        </h3>

        <p>
            Welcome Back,
            <strong>
                <?php
                echo isset($_SESSION['admin_name'])
                    ? htmlspecialchars($_SESSION['admin_name'])
                    : "Admin";
                ?>
            </strong>
        </p>

    </div>


    <!-- CENTER SEARCH -->
    <div class="topbar-center">

        <div class="search-box">

            <i class="bi bi-search"></i>

            <input
                type="text"
                id="adminSearch"
                placeholder="Search Products, Orders, Customers"
                autocomplete="off"
            >

            <div
                id="searchResults"
                class="search-results"
            ></div>

        </div>

    </div>


    <!-- RIGHT -->
    <div class="topbar-right">


        <!-- NOTIFICATION -->
        <div class="topbar-dropdown">

            <button
                type="button"
                class="icon-box topbar-button"
                id="notificationButton"
            >

                <i class="bi bi-bell"></i>

                <span class="count">
                    3
                </span>

            </button>


            <div
                class="dropdown-menu-custom notification-menu"
                id="notificationMenu"
            >

                <div class="dropdown-header-custom">

                    <strong>
                        Notifications
                    </strong>

                    <span>
                        3 New
                    </span>

                </div>


                <div class="notification-item">

                    <div class="notification-icon order">
                        <i class="bi bi-bag-check"></i>
                    </div>

                    <div>
                        <strong>New Order</strong>

                        <p>
                            A new order has been placed.
                        </p>

                        <small>
                            Just now
                        </small>
                    </div>

                </div>


                <div class="notification-item">

                    <div class="notification-icon payment">
                        <i class="bi bi-credit-card"></i>
                    </div>

                    <div>
                        <strong>Payment Received</strong>

                        <p>
                            Payment information updated.
                        </p>

                        <small>
                            10 minutes ago
                        </small>
                    </div>

                </div>


                <div class="notification-item">

                    <div class="notification-icon product">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <div>
                        <strong>Product Update</strong>

                        <p>
                            Product inventory was updated.
                        </p>

                        <small>
                            30 minutes ago
                        </small>
                    </div>

                </div>


                <a
                    href="/ElectroMart/admin/orders/index.php"
                    class="view-all-notifications"
                >
                    View All Orders
                </a>

            </div>

        </div>



        <!-- SETTINGS -->
        <a
            href="/ElectroMart/admin/settings/index.php"
            class="icon-box topbar-link"
            title="Settings"
        >

            <i class="bi bi-gear"></i>

        </a>



        <!-- ADMIN PROFILE -->
        <div class="topbar-dropdown">

            <button
                type="button"
                class="admin-profile topbar-button"
                id="profileButton"
            >

                <div class="profile-image">

                    <i class="bi bi-person-fill"></i>

                </div>


                <div class="profile-info">

                    <h5>

                        <?php
                        echo isset($_SESSION['admin_name'])
                            ? htmlspecialchars($_SESSION['admin_name'])
                            : "Admin";
                        ?>

                    </h5>


                    <small>
                        Administrator
                    </small>

                </div>


                <i class="bi bi-chevron-down"></i>

            </button>


            <div
                class="dropdown-menu-custom profile-menu"
                id="profileMenu"
            >

                <div class="profile-menu-header">

                    <div class="large-profile-image">

                        <i class="bi bi-person-fill"></i>

                    </div>


                    <div>

                        <strong>

                            <?php
                            echo isset($_SESSION['admin_name'])
                                ? htmlspecialchars($_SESSION['admin_name'])
                                : "Admin";
                            ?>

                        </strong>

                        <small>
                            <?php
                            echo isset($_SESSION['admin_email'])
                                ? htmlspecialchars($_SESSION['admin_email'])
                                : "admin@electromart.com";
                            ?>
                        </small>

                    </div>

                </div>


                <a
                    href="/ElectroMart/admin/admins/index.php"
                    class="profile-menu-item"
                >

                    <i class="bi bi-person"></i>

                    <span>
                        Admin Profile
                    </span>

                </a>


                <a
                    href="/ElectroMart/admin/settings/index.php"
                    class="profile-menu-item"
                >

                    <i class="bi bi-gear"></i>

                    <span>
                        Settings
                    </span>

                </a>


                <hr>


                <a
                    href="/ElectroMart/admin/logout.php"
                    class="profile-menu-item logout-item"
                >

                    <i class="bi bi-box-arrow-right"></i>

                    <span>
                        Logout
                    </span>

                </a>

            </div>

        </div>

    </div>

</div>



<!-- ================================
     TOPBAR JAVASCRIPT
================================ -->

<script>

document.addEventListener("DOMContentLoaded", function () {


    /* =========================
       NOTIFICATION
    ========================= */

    const notificationButton =
        document.getElementById("notificationButton");

    const notificationMenu =
        document.getElementById("notificationMenu");


    if (
        notificationButton &&
        notificationMenu
    ) {

        notificationButton.addEventListener(
            "click",
            function (event) {

                event.stopPropagation();

                notificationMenu.classList.toggle("show");

                if (profileMenu) {
                    profileMenu.classList.remove("show");
                }

            }
        );

    }



    /* =========================
       PROFILE
    ========================= */

    const profileButton =
        document.getElementById("profileButton");

    const profileMenu =
        document.getElementById("profileMenu");


    if (
        profileButton &&
        profileMenu
    ) {

        profileButton.addEventListener(
            "click",
            function (event) {

                event.stopPropagation();

                profileMenu.classList.toggle("show");

                if (notificationMenu) {
                    notificationMenu.classList.remove("show");
                }

            }
        );

    }



    /* =========================
       OUTSIDE CLICK
    ========================= */

    document.addEventListener(
        "click",
        function () {

            if (notificationMenu) {
                notificationMenu.classList.remove("show");
            }

            if (profileMenu) {
                profileMenu.classList.remove("show");
            }

            if (searchResults) {
                searchResults.classList.remove("show");
            }

        }
    );



    /* =========================
       SEARCH
    ========================= */

    const searchInput =
        document.getElementById("adminSearch");

    const searchResults =
        document.getElementById("searchResults");


    if (
        searchInput &&
        searchResults
    ) {


        searchInput.addEventListener(
            "input",
            function () {

                const value =
                    searchInput.value
                    .trim()
                    .toLowerCase();


                if (value === "") {

                    searchResults.classList.remove("show");

                    searchResults.innerHTML = "";

                    return;

                }


                let html = "";


                if (
                    value.includes("product") ||
                    value.includes("prod")
                ) {

                    html += `
                        <a href="/ElectroMart/admin/products.php">
                            <i class="bi bi-box-seam"></i>
                            <span>
                                Products
                                <small>Manage Products</small>
                            </span>
                        </a>
                    `;

                }


                if (
                    value.includes("order") ||
                    value.includes("ord")
                ) {

                    html += `
                        <a href="/ElectroMart/admin/orders/index.php">
                            <i class="bi bi-bag-check"></i>
                            <span>
                                Orders
                                <small>Manage Orders</small>
                            </span>
                        </a>
                    `;

                }


                if (
                    value.includes("customer") ||
                    value.includes("cust")
                ) {

                    html += `
                        <a href="/ElectroMart/admin/customers/index.php">
                            <i class="bi bi-people"></i>
                            <span>
                                Customers
                                <small>Manage Customers</small>
                            </span>
                        </a>
                    `;

                }


                if (
                    value.includes("categor")
                ) {

                    html += `
                        <a href="/ElectroMart/admin/categories/index.php">
                            <i class="bi bi-grid"></i>
                            <span>
                                Categories
                                <small>Manage Categories</small>
                            </span>
                        </a>
                    `;

                }


                if (
                    value.includes("payment") ||
                    value.includes("pay")
                ) {

                    html += `
                        <a href="/ElectroMart/admin/payments/index.php">
                            <i class="bi bi-credit-card"></i>
                            <span>
                                Payments
                                <small>Manage Payments</small>
                            </span>
                        </a>
                    `;

                }


                if (html === "") {

                    html = `
                        <div class="no-search-result">
                            <i class="bi bi-search"></i>
                            <span>
                                No matching page found
                            </span>
                        </div>
                    `;

                }


                searchResults.innerHTML = html;

                searchResults.classList.add("show");

            }
        );


        /* ENTER KEY */

        searchInput.addEventListener(
            "keydown",
            function (event) {

                if (
                    event.key === "Enter"
                ) {

                    const value =
                        searchInput.value
                        .trim()
                        .toLowerCase();


                    if (
                        value.includes("product")
                    ) {

                        window.location.href =
                            "/ElectroMart/admin/products.php";

                    }

                    else if (
                        value.includes("order")
                    ) {

                        window.location.href =
                            "/ElectroMart/admin/orders/index.php";

                    }

                    else if (
                        value.includes("customer")
                    ) {

                        window.location.href =
                            "/ElectroMart/admin/customers/index.php";

                    }

                    else if (
                        value.includes("categor")
                    ) {

                        window.location.href =
                            "/ElectroMart/admin/categories/index.php";

                    }

                    else if (
                        value.includes("payment")
                    ) {

                        window.location.href =
                            "/ElectroMart/admin/payments/index.php";

                    }

                }

            }
        );

    }


});

</script>