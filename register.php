<?php

session_start();

include "includes/database.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $full_name = mysqli_real_escape_string(
        $conn,
        $_POST['full_name']
    );

    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $mobile = mysqli_real_escape_string(
        $conn,
        $_POST['mobile']
    );

    $password = $_POST['password'];

    $confirm = $_POST['confirm_password'];


    /* =========================================
       CHECK PASSWORD
    ========================================= */

    if ($password !== $confirm) {

        $error = "Passwords do not match!";

    } else {


        /* =========================================
           CHECK EMAIL / MOBILE
        ========================================= */

        $check = mysqli_query(
            $conn,
            "SELECT * FROM users
             WHERE email='$email'
             OR mobile='$mobile'"
        );


        if (mysqli_num_rows($check) > 0) {

            $error =
                "Email or mobile number is already registered!";

        } else {


            /* =========================================
               HASH PASSWORD
            ========================================= */

            $hashedPassword =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


            /* =========================================
               INSERT USER
            ========================================= */

            $insert = mysqli_query(
                $conn,
                "
                INSERT INTO users
                (
                    full_name,
                    email,
                    mobile,
                    password
                )
                VALUES
                (
                    '$full_name',
                    '$email',
                    '$mobile',
                    '$hashedPassword'
                )
                "
            );


            if ($insert) {

                $_SESSION['user_id'] =
                    mysqli_insert_id($conn);

                $_SESSION['user_name'] =
                    $full_name;

                $_SESSION['user_email'] =
                    $email;


                header("Location: index.php");

                exit;

            } else {

                $error =
                    "Something went wrong: " .
                    mysqli_error($conn);
            }
        }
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

    <title>Register | ElectroMart</title>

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

    <!-- Register CSS -->
    <link
        rel="stylesheet"
        href="assets/css/auth.css">

</head>

<body>

    <section class="register-page">

        <div class="register-wrapper">

            <!-- =================================
                 LEFT BRAND SECTION
            ================================== -->

            <div class="register-brand">

                <div class="brand-content">

                    <a href="index.php" class="register-logo">
                        Electro<span>Mart</span>
                    </a>

                    <div class="brand-badge">
                        <i class="bi bi-stars"></i>
                        Welcome to ElectroMart
                    </div>

                    <h1>
                        Your Smart
                        <span>Electronics</span>
                        Store.
                    </h1>

                    <p>
                        Create your ElectroMart account and
                        discover smartphones, laptops, watches,
                        headphones, cameras and more.
                    </p>


                    <!-- FEATURES -->

                    <div class="register-features">

                        <div class="feature-item">

                            <div class="feature-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>

                            <div>
                                <strong>Secure Account</strong>
                                <small>
                                    Your account is protected.
                                </small>
                            </div>

                        </div>


                        <div class="feature-item">

                            <div class="feature-icon">
                                <i class="bi bi-lightning-charge"></i>
                            </div>

                            <div>
                                <strong>Latest Electronics</strong>
                                <small>
                                    Explore the newest gadgets.
                                </small>
                            </div>

                        </div>


                        <div class="feature-item">

                            <div class="feature-icon">
                                <i class="bi bi-cart-check"></i>
                            </div>

                            <div>
                                <strong>Easy Shopping</strong>
                                <small>
                                    Shop your favourite products.
                                </small>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================
                 RIGHT REGISTER SECTION
            ================================== -->

            <div class="register-form-area">

                <div class="register-card">

                    <!-- TOP -->

                    <div class="register-card-header">

                        <div class="mobile-register-logo">
                            Electro<span>Mart</span>
                        </div>

                        <div class="form-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>

                        <h2>
                            Create Account
                        </h2>

                        <p>
                            Join ElectroMart and start shopping.
                        </p>

                    </div>


                    <!-- ERROR -->

                    <?php if ($error): ?>

                        <div class="register-error">

                            <i class="bi bi-exclamation-circle"></i>

                            <span>
                                <?php echo htmlspecialchars($error); ?>
                            </span>

                        </div>

                    <?php endif; ?>


                    <!-- FORM -->

                    <form
                        action="register.php"
                        method="POST"
                        class="register-form">


                        <!-- FULL NAME -->

                        <div class="input-group-custom">

                            <label>
                                Full Name
                            </label>

                            <div class="input-wrapper">

                                <i class="bi bi-person"></i>

                                <input
                                    type="text"
                                    name="full_name"
                                    placeholder="Enter your full name"
                                    required>

                            </div>

                        </div>


                        <!-- EMAIL -->

                        <div class="input-group-custom">

                            <label>
                                Email Address
                            </label>

                            <div class="input-wrapper">

                                <i class="bi bi-envelope"></i>

                                <input
                                    type="email"
                                    name="email"
                                    placeholder="Enter your email"
                                    required>

                            </div>

                        </div>


                        <!-- MOBILE -->

                        <div class="input-group-custom">

                            <label>
                                Mobile Number
                            </label>

                            <div class="input-wrapper">

                                <i class="bi bi-phone"></i>

                                <input
                                    type="text"
                                    name="mobile"
                                    placeholder="Enter your mobile number"
                                    required>

                            </div>

                        </div>


                        <!-- PASSWORD -->

                        <div class="input-group-custom">

                            <label>
                                Password
                            </label>

                            <div class="input-wrapper">

                                <i class="bi bi-lock"></i>

                                <input
                                    type="password"
                                    name="password"
                                    placeholder="Create a password"
                                    required>

                            </div>

                        </div>


                        <!-- CONFIRM PASSWORD -->

                        <div class="input-group-custom">

                            <label>
                                Confirm Password
                            </label>

                            <div class="input-wrapper">

                                <i class="bi bi-shield-lock"></i>

                                <input
                                    type="password"
                                    name="confirm_password"
                                    placeholder="Confirm your password"
                                    required>

                            </div>

                        </div>


                        <!-- REGISTER BUTTON -->

                        <button
                            type="submit"
                            class="register-btn">

                            <span>
                                Create Account
                            </span>

                            <i class="bi bi-arrow-right"></i>

                        </button>


                    </form>


                    <!-- LOGIN -->

                    <div class="login-link">

                        Already have an account?

                        <a href="login.php">
                            Login here
                        </a>

                    </div>


                    <!-- SECURITY -->

                    <div class="secure-note">

                        <i class="bi bi-shield-check"></i>

                        Your information is securely protected.

                    </div>

                </div>

            </div>

        </div>

    </section>

</body>

</html>