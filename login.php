<?php

session_start();

include "includes/database.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email = '$email'"
    );

    if ($result) {

        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id']    = $user['user_id'];
            $_SESSION['user_name']  = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];

            header("Location: index.php");
            exit;

        } else {

            $error = "Invalid email or password!";

        }

    } else {

        $error = "Something went wrong. Please try again.";

    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Login | ElectroMart</title>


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


    <!-- Login CSS -->

    <link
        rel="stylesheet"
        href="assets/css/login.css">

</head>


<body>


<section class="login-page">


    <div class="login-wrapper">


        <!-- =================================
             LEFT LOGIN BRAND SECTION
        ================================== -->

        <div class="login-brand">


            <div class="login-brand-content">


                <!-- LOGO -->

                <a
                    href="index.php"
                    class="login-logo">

                    Electro<span>Mart</span>

                </a>


                <!-- BADGE -->

                <div class="login-badge">

                    <i class="bi bi-lightning-charge-fill"></i>

                    Welcome Back

                </div>


                <!-- TITLE -->

                <h1>

                    Your Electronics.

                    <span>
                        Your Lifestyle.
                    </span>

                </h1>


                <p>

                    Login to your ElectroMart account
                    and continue exploring the latest
                    smartphones, laptops, smart watches,
                    headphones and gadgets.

                </p>


                <!-- FEATURES -->

                <div class="login-features">


                    <div class="login-feature">

                        <div class="login-feature-icon">

                            <i class="bi bi-box-seam"></i>

                        </div>

                        <div>

                            <strong>
                                Track Your Orders
                            </strong>

                            <small>
                                Easily manage your purchases.
                            </small>

                        </div>

                    </div>



                    <div class="login-feature">

                        <div class="login-feature-icon">

                            <i class="bi bi-heart"></i>

                        </div>

                        <div>

                            <strong>
                                Your Wishlist
                            </strong>

                            <small>
                                Save products you love.
                            </small>

                        </div>

                    </div>



                    <div class="login-feature">

                        <div class="login-feature-icon">

                            <i class="bi bi-shield-check"></i>

                        </div>

                        <div>

                            <strong>
                                Secure Shopping
                            </strong>

                            <small>
                                Your account stays protected.
                            </small>

                        </div>

                    </div>


                </div>


            </div>

        </div>



        <!-- =================================
             RIGHT LOGIN FORM
        ================================== -->

        <div class="login-form-area">


            <div class="login-card">


                <!-- MOBILE LOGO -->

                <div class="mobile-login-logo">

                    Electro<span>Mart</span>

                </div>


                <!-- FORM HEADER -->

                <div class="login-card-header">


                    <div class="login-icon">

                        <i class="bi bi-person-circle"></i>

                    </div>


                    <h2>

                        Welcome Back!

                    </h2>


                    <p>

                        Login to continue shopping.

                    </p>


                </div>



                <!-- ERROR MESSAGE -->

                <?php if (!empty($error)) { ?>

                    <div class="login-error">

                        <i class="bi bi-exclamation-circle-fill"></i>

                        <span>

                            <?php
                            echo htmlspecialchars($error);
                            ?>

                        </span>

                    </div>

                <?php } ?>



                <!-- LOGIN FORM -->

                <form
                    action="login.php"
                    method="POST"
                    class="login-form">


                    <!-- EMAIL -->

                    <div class="login-input-group">


                        <label>

                            Email Address

                        </label>


                        <div class="login-input-wrapper">

                            <i class="bi bi-envelope"></i>

                            <input
                                type="email"
                                name="email"
                                placeholder="Enter your email"
                                autocomplete="email"
                                required>

                        </div>


                    </div>



                    <!-- PASSWORD -->

                    <div class="login-input-group">


                        <div class="password-label-row">

                            <label>

                                Password

                            </label>

                            <a href="#">

                                Forgot Password?

                            </a>

                        </div>


                        <div class="login-input-wrapper">

                            <i class="bi bi-lock"></i>

                            <input
                                type="password"
                                name="password"
                                id="loginPassword"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required>


                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword()">

                                <i
                                    class="bi bi-eye"
                                    id="passwordIcon">
                                </i>

                            </button>

                        </div>


                    </div>



                    <!-- REMEMBER -->

                    <div class="remember-row">


                        <label>

                            <input
                                type="checkbox"
                                name="remember">

                            <span>
                                Remember me
                            </span>

                        </label>


                    </div>



                    <!-- LOGIN BUTTON -->

                    <button
                        type="submit"
                        class="login-btn">

                        <span>
                            Login to Account
                        </span>

                        <i class="bi bi-arrow-right"></i>

                    </button>


                </form>



                <!-- REGISTER -->

                <div class="register-link">

                    Don't have an account?

                    <a href="register.php">

                        Create Account

                    </a>

                </div>



                <!-- SECURITY -->

                <div class="login-secure-note">

                    <i class="bi bi-shield-lock-fill"></i>

                    Secure login powered by ElectroMart

                </div>


            </div>

        </div>


    </div>


</section>



<!-- PASSWORD TOGGLE -->

<script>

function togglePassword() {

    const password =
        document.getElementById("loginPassword");

    const icon =
        document.getElementById("passwordIcon");


    if (password.type === "password") {

        password.type = "text";

        icon.classList.remove("bi-eye");

        icon.classList.add("bi-eye-slash");

    } else {

        password.type = "password";

        icon.classList.remove("bi-eye-slash");

        icon.classList.add("bi-eye");

    }

}

</script>


</body>

</html>