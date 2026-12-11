<?php

require_once __DIR__ . "/../admin_auth.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">
    <title>Settings | ElectroMart Admin</title>


    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet">

    <!-- Admin CSS -->
    <link rel="stylesheet" href="../assets/css/admin.css">

</head>


<body>


<div class="admin-wrapper">


    <!-- =========================
         SIDEBAR
    ========================== -->

    <?php include "../includes/sidebar.php"; ?>


    <!-- =========================
         MAIN CONTENT
    ========================== -->

    <div class="main-content">


        <!-- TOPBAR -->

        <?php include "../includes/topbar.php"; ?>


        <!-- =========================
             CONTENT
        ========================== -->

        <div class="content-area">

            <div class="container-fluid">


                <!-- PAGE HEADER -->

                <div class="mb-4">

                    <h2 class="fw-bold mb-1">

                        Settings

                    </h2>

                    <p class="text-muted mb-0">

                        Manage your ElectroMart website settings.

                    </p>

                </div>



                <!-- =========================
                     SETTINGS CARDS
                ========================== -->

                <div class="row g-4">


                    <!-- =====================
                         GENERAL SETTINGS
                    ====================== -->

                    <div class="col-lg-6">

                        <div class="card shadow-sm border-0 h-100">

                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">

                                    <div
                                        class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width:50px;height:50px;"
                                    >

                                        <i
                                            class="bi bi-gear fs-4"
                                        ></i>

                                    </div>

                                    <div class="ms-3">

                                        <h5 class="fw-bold mb-1">

                                            General Settings

                                        </h5>

                                        <p class="text-muted mb-0">

                                            Basic website information.

                                        </p>

                                    </div>

                                </div>


                                <hr>


                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold"
                                    >

                                        Website Name

                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="ElectroMart">

                                </div>


                                <div class="mb-3">
                                    <label
                                        class="form-label fw-semibold">
                                        Website Email
                                    </label>

                                    <input
                                        type="email"
                                        class="form-control"
                                        placeholder="Enter website email">
                                </div>


                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold">
                                        Contact Number
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="Enter contact number">

                                </div>


                                <div class="mb-3">
                                    <label
                                        class="form-label fw-semibold">

                                        Website Address

                                    </label>

                                    <textarea
                                        class="form-control"
                                        rows="3"
                                        placeholder="Enter website address"
                                    ></textarea>

                                </div>


                                <button
                                    type="button"
                                    class="btn btn-primary"
                                >

                                    <i class="bi bi-save me-1"></i>

                                    Save General Settings

                                </button>

                            </div>

                        </div>

                    </div>



                    <!-- =====================
                         STORE SETTINGS
                    ====================== -->

                    <div class="col-lg-6">

                        <div class="card shadow-sm border-0 h-100">

                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">

                                    <div
                                        class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width:50px;height:50px;"
                                    >

                                        <i
                                            class="bi bi-shop fs-4"
                                        ></i>

                                    </div>

                                    <div class="ms-3">

                                        <h5 class="fw-bold mb-1">

                                            Store Settings

                                        </h5>

                                        <p class="text-muted mb-0">

                                            Manage your online store.

                                        </p>

                                    </div>

                                </div>


                                <hr>


                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold"
                                    >

                                        Store Status

                                    </label>

                                    <select class="form-select">

                                        <option value="open">

                                            Open

                                        </option>

                                        <option value="maintenance">

                                            Maintenance

                                        </option>

                                    </select>

                                </div>


                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold"
                                    >

                                        Currency

                                    </label>

                                    <select class="form-select">

                                        <option value="INR">

                                            Indian Rupee (₹)

                                        </option>

                                    </select>

                                </div>


                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold"
                                    >

                                        Tax

                                    </label>

                                    <div class="input-group">

                                        <input
                                            type="number"
                                            class="form-control"
                                            value="0"
                                            min="0"
                                        >

                                        <span class="input-group-text">

                                            %

                                        </span>

                                    </div>

                                </div>


                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold"
                                    >

                                        Delivery Charge

                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-text">

                                            ₹

                                        </span>

                                        <input
                                            type="number"
                                            class="form-control"
                                            value="0"
                                            min="0"
                                        >

                                    </div>

                                </div>


                                <button
                                    type="button"
                                    class="btn btn-success"
                                >

                                    <i class="bi bi-save me-1"></i>

                                    Save Store Settings

                                </button>

                            </div>

                        </div>

                    </div>



                    <!-- =====================
                         ORDER SETTINGS
                    ====================== -->

                    <div class="col-lg-6">

                        <div class="card shadow-sm border-0 h-100">

                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">

                                    <div
                                        class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width:50px;height:50px;"
                                    >

                                        <i
                                            class="bi bi-bag-check fs-4"
                                        ></i>

                                    </div>

                                    <div class="ms-3">

                                        <h5 class="fw-bold mb-1">

                                            Order Settings

                                        </h5>

                                        <p class="text-muted mb-0">

                                            Manage order-related options.

                                        </p>

                                    </div>

                                </div>


                                <hr>


                                <div class="form-check form-switch mb-3">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="orderNotification"
                                        checked
                                    >

                                    <label
                                        class="form-check-label fw-semibold"
                                        for="orderNotification"
                                    >

                                        New Order Notification

                                    </label>

                                </div>


                                <div class="form-check form-switch mb-3">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="autoConfirm"
                                    >

                                    <label
                                        class="form-check-label fw-semibold"
                                        for="autoConfirm"
                                    >

                                        Auto Confirm Orders

                                    </label>

                                </div>


                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold"
                                    >

                                        Default Order Status

                                    </label>

                                    <select class="form-select">

                                        <option>
                                            Pending
                                        </option>

                                        <option>
                                            Confirmed
                                        </option>

                                    </select>

                                </div>


                                <button
                                    type="button"
                                    class="btn btn-warning text-white"
                                >

                                    <i class="bi bi-save me-1"></i>

                                    Save Order Settings

                                </button>

                            </div>

                        </div>

                    </div>



                    <!-- =====================
                         PAYMENT SETTINGS
                    ====================== -->

                    <div class="col-lg-6">

                        <div class="card shadow-sm border-0 h-100">

                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">

                                    <div
                                        class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width:50px;height:50px;"
                                    >

                                        <i
                                            class="bi bi-credit-card fs-4"
                                        ></i>

                                    </div>

                                    <div class="ms-3">

                                        <h5 class="fw-bold mb-1">

                                            Payment Settings

                                        </h5>

                                        <p class="text-muted mb-0">

                                            Manage available payment methods.

                                        </p>

                                    </div>

                                </div>


                                <hr>


                                <div class="form-check form-switch mb-3">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        checked
                                    >

                                    <label
                                        class="form-check-label fw-semibold"
                                    >

                                        UPI Payment

                                    </label>

                                </div>


                                <div class="form-check form-switch mb-3">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        checked
                                    >

                                    <label
                                        class="form-check-label fw-semibold"
                                    >

                                        Card Payment

                                    </label>

                                </div>


                                <div class="form-check form-switch mb-3">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        checked
                                    >

                                    <label
                                        class="form-check-label fw-semibold"
                                    >

                                        Cash on Delivery

                                    </label>

                                </div>


                                <button
                                    type="button"
                                    class="btn btn-info text-white"
                                >

                                    <i class="bi bi-save me-1"></i>

                                    Save Payment Settings

                                </button>

                            </div>

                        </div>

                    </div>



                    <!-- =====================
                         SECURITY SETTINGS
                    ====================== -->

                    <div class="col-lg-6">

                        <div class="card shadow-sm border-0 h-100">

                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">

                                    <div
                                        class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width:50px;height:50px;"
                                    >

                                        <i
                                            class="bi bi-shield-lock fs-4"
                                        ></i>

                                    </div>

                                    <div class="ms-3">

                                        <h5 class="fw-bold mb-1">

                                            Security Settings

                                        </h5>

                                        <p class="text-muted mb-0">

                                            Manage admin security options.

                                        </p>

                                    </div>

                                </div>


                                <hr>


                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold"
                                    >

                                        Session Timeout

                                    </label>

                                    <select class="form-select">

                                        <option>
                                            30 Minutes
                                        </option>

                                        <option>
                                            1 Hour
                                        </option>

                                        <option>
                                            2 Hours
                                        </option>

                                    </select>

                                </div>


                                <div class="form-check form-switch mb-3">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        checked
                                    >

                                    <label
                                        class="form-check-label fw-semibold"
                                    >

                                        Login Protection

                                    </label>

                                </div>


                                <button
                                    type="button"
                                    class="btn btn-danger"
                                >

                                    <i class="bi bi-save me-1"></i>

                                    Save Security Settings

                                </button>

                            </div>

                        </div>

                    </div>



                    <!-- =====================
                         WEBSITE APPEARANCE
                    ====================== -->

                    <div class="col-lg-6">

                        <div class="card shadow-sm border-0 h-100">

                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">

                                    <div
                                        class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width:50px;height:50px;"
                                    >

                                        <i
                                            class="bi bi-palette fs-4"
                                        ></i>

                                    </div>

                                    <div class="ms-3">

                                        <h5 class="fw-bold mb-1">

                                            Website Appearance

                                        </h5>

                                        <p class="text-muted mb-0">

                                            Manage basic website appearance.

                                        </p>

                                    </div>

                                </div>


                                <hr>


                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold"
                                    >

                                        Primary Color

                                    </label>

                                    <input
                                        type="color"
                                        class="form-control form-control-color"
                                        value="#0d6efd"
                                    >

                                </div>


                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold"
                                    >

                                        Theme

                                    </label>

                                    <select class="form-select">

                                        <option>
                                            Light
                                        </option>

                                        <option>
                                            Dark
                                        </option>

                                    </select>

                                </div>


                                <button
                                    type="button"
                                    class="btn btn-dark"
                                >

                                    <i class="bi bi-save me-1"></i>

                                    Save Appearance

                                </button>

                            </div>

                        </div>

                    </div>


                </div>

            </div>

        </div>

    </div>

</div>


</body>

</html>