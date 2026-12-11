<?php
session_start();
include "includes/database.php";

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;

}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,
"SELECT * FROM users WHERE user_id='$user_id'");

$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        My Profile | ElectroMart
    </title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet">

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Global CSS -->
    <link
        rel="stylesheet"
        href="assets/css/style.css">

    <!-- Profile CSS -->
    <link
        rel="stylesheet"
        href="assets/css/profile.css">

</head>


<body>


<section class="profile-page">

    <div class="container">


        <!-- =====================================
             TOP BAR
        ====================================== -->

        <div class="profile-top">

            <a
                href="index.php"
                class="back-home">

                <i class="bi bi-arrow-left"></i>

                Back to Home

            </a>


            <div class="profile-secure">

                <i class="bi bi-shield-check"></i>

                Secure Profile

            </div>

        </div>



        <!-- =====================================
             PROFILE WRAPPER
        ====================================== -->

        <div class="profile-wrapper">


            <!-- =================================
                 PROFILE HERO
            ================================== -->

            <div class="profile-hero">


                <!-- Decorative Circle -->

                <div class="hero-circle circle-one"></div>

                <div class="hero-circle circle-two"></div>


                <!-- Logo -->

                <div class="profile-logo">

                    Electro<span>Mart</span>

                </div>


                <!-- Profile Image -->

                <div class="profile-avatar-wrapper">

                    <?php if (
                        !empty($user['profile_image']) &&
                        file_exists(
                            "assets/images/users/" .
                            $user['profile_image']
                        )
                    ) { ?>

                        <img
                            src="assets/images/users/<?php echo htmlspecialchars($user['profile_image']); ?>"
                            alt="Profile"
                            class="profile-avatar">

                    <?php } else { ?>

                        <div class="profile-avatar default-avatar">

                            <i class="bi bi-person"></i>

                        </div>

                    <?php } ?>


                    <div class="online-dot"></div>

                </div>


                <!-- User Name -->

                <h1>

                    <?php
                    echo htmlspecialchars(
                        $user['full_name']
                    );
                    ?>

                </h1>


                <p class="profile-email">

                    <i class="bi bi-envelope"></i>

                    <?php
                    echo htmlspecialchars(
                        $user['email']
                    );
                    ?>

                </p>


                <span class="member-badge">

                    <i class="bi bi-patch-check-fill"></i>

                    ElectroMart Member

                </span>


            </div>



            <!-- =================================
                 PROFILE CONTENT
            ================================== -->

            <div class="profile-content">


                <!-- ACCOUNT TITLE -->

                <div class="content-heading">

                    <div>

                        <span>
                            ACCOUNT
                        </span>

                        <h2>
                            Personal Information
                        </h2>

                    </div>


                    <a
                        href="edit_profile.php"
                        class="edit-profile-btn">

                        <i class="bi bi-pencil-square"></i>

                        Edit Profile

                    </a>

                </div>



                <!-- =================================
                     INFORMATION GRID
                ================================== -->

                <div class="profile-info-grid">


                    <!-- MOBILE -->

                    <div class="info-card">

                        <div class="info-icon blue">

                            <i class="bi bi-phone"></i>

                        </div>

                        <div>

                            <small>
                                MOBILE NUMBER
                            </small>

                            <strong>

                                <?php
                                echo !empty($user['mobile'])
                                    ? htmlspecialchars(
                                        $user['mobile']
                                    )
                                    : "Not Added";
                                ?>

                            </strong>

                        </div>

                    </div>



                    <!-- EMAIL -->

                    <div class="info-card">

                        <div class="info-icon cyan">

                            <i class="bi bi-envelope"></i>
                        </div>

                        <div>
                            <small>
                                EMAIL ADDRESS
                            </small>
                            <strong>
                                <?php
                                echo htmlspecialchars(
                                    $user['email']
                                );
                                ?>
                            </strong>
                        </div>
                    </div>



                    <!-- ADDRESS -->
                    <div class="info-card address-card">
                        <div class="info-icon purple">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <div>
                            <small>
                                DELIVERY ADDRESS
                            </small>
                            <strong>
                                <?php
                                echo !empty($user['address'])
                                    ? nl2br(
                                        htmlspecialchars(
                                            $user['address']
                                        )
                                    )
                                    : "No address added yet.";
                                ?>
                            </strong>
                        </div>
                    </div>
                </div>



                <!-- =================================
                     ACCOUNT ACTIONS
                ================================== -->
                <div class="account-actions">

                    <a href="orders.php" class="action-card">
                        <div class="action-icon">
                            <i class="bi bi-bag-check"></i>
                        </div>

                        <div>
                            <strong>
                                My Orders
                            </strong>
                            <small>
                                View your purchases
                            </small>
                        </div>
                        <i class="bi bi-chevron-right arrow"></i>
                    </a>


                    <a
                        href="wishlist.php"
                        class="action-card">

                        <div class="action-icon wishlist-icon">

                            <i class="bi bi-heart"></i>

                        </div>

                        <div>

                            <strong>
                                Wishlist
                            </strong>

                            <small>
                                Your saved products
                            </small>

                        </div>

                        <i class="bi bi-chevron-right arrow"></i>

                    </a>



                    <a
                        href="logout.php"
                        class="action-card logout-card">

                        <div class="action-icon logout-icon">

                            <i class="bi bi-box-arrow-right"></i>

                        </div>

                        <div>

                            <strong>
                                Logout
                            </strong>

                            <small>
                                Sign out of your account
                            </small>

                        </div>

                        <i class="bi bi-chevron-right arrow"></i>

                    </a>


                </div>



                <!-- SECURITY -->

                <div class="profile-security">

                    <div class="security-icon">

                        <i class="bi bi-shield-lock-fill"></i>

                    </div>

                    <div>

                        <strong>
                            Your account is protected
                        </strong>

                        <small>
                            Your personal information is securely stored
                            with ElectroMart.
                        </small>

                    </div>

                </div>


            </div>

        </div>

    </div>

</section>



<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>