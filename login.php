<?php

session_start();
include "../includes/database.php";


// =====================================
// AGAR ADMIN ALREADY LOGIN HAI
// =====================================

if (isset($_SESSION['admin_id'])) {

    header("Location: dashboard.php");
    exit;

}


$error = "";


// =====================================
// LOGIN FORM SUBMIT
// =====================================

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];


    // Admin ko email se dhundo

    $result = mysqli_query($conn, "
        SELECT *
        FROM admins
        WHERE email = '$email'
    ");

    $admin = mysqli_fetch_assoc($result);

   
   
    if ($admin && password_verify($password, $admin['password'])) {


        // Status check — agar Inactive hai to login nahi karne dena

        if ($admin['status'] == 'Inactive') {

            $error = "Your admin account is inactive. Contact Super Admin.";

        } else {

            $_SESSION['admin_id']   = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];

            header("Location: dashboard.php");
            exit;

        }

    } else {

        $error = "Invalid email or password!";

    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | ElectroMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/admin-login.css">

</head>
<body>

<div class="admin-login-wrapper">

    <div class="admin-login-box">

        <div class="admin-login-header">

            <i class="bi bi-shield-lock-fill"></i>

            <h2>Admin Panel</h2>

            <p>ElectroMart Administration</p>

        </div>


        <?php if ($error) { ?>

            <div class="alert alert-danger">

                <?php echo $error; ?>

            </div>

        <?php } ?>


        <form action="login.php" method="POST">

            <div class="mb-3">

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter admin email"
                    required>

            </div>

            <div class="mb-4">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter password"
                    required>

            </div>

            <button type="submit" class="admin-login-btn">

                Login

            </button>

        </form>

    </div>

</div>

</body>
</html>