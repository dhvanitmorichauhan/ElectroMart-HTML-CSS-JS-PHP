<?php
session_start();
include "includes/database.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE user_id='$user_id'");
$user = mysqli_fetch_assoc($result);

$message="";

if(isset($_POST['update_profile'])){

    $full_name=mysqli_real_escape_string($conn,$_POST['full_name']);
    $mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
    $address=mysqli_real_escape_string($conn,$_POST['address']);

    $update=mysqli_query($conn,"
        UPDATE users
        SET
            full_name='$full_name',
            mobile='$mobile',
            address='$address'
        WHERE user_id='$user_id'
    ");

    if($update){

        $_SESSION['user_name']=$full_name;

        $message="Profile Updated Successfully.";

        $result=mysqli_query($conn,"SELECT * FROM users WHERE user_id='$user_id'");
        $user=mysqli_fetch_assoc($result);

    }else{

        $message="Something went wrong.";

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Profile | ElectroMart</title>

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

    <!-- Edit Profile CSS -->
    <link
        rel="stylesheet"
        href="assets/css/edit_profile.css">

</head>

<body>

<section class="edit-profile-page">

    <div class="container">

        <!-- BACK -->
        <div class="profile-top-bar">

            <a href="profile.php" class="back-profile">
                <i class="bi bi-arrow-left"></i>
                Back to Profile
            </a>

            <span class="secure-label">
                <i class="bi bi-shield-check"></i>
                Secure Account
            </span>

        </div>


        <!-- MAIN CARD -->

        <div class="edit-profile-wrapper">


            <!-- LEFT SIDE -->

            <div class="profile-intro">

                <div class="intro-logo">
                    Electro<span>Mart</span>
                </div>

                <div class="profile-avatar">

                    <i class="bi bi-person"></i>

                </div>

                <h2>
                    Edit Your
                    <span>Profile</span>
                </h2>

                <p>
                    Keep your personal information updated
                    for a better ElectroMart shopping experience.
                </p>


                <!-- FEATURES -->

                <div class="profile-features">

                    <div class="profile-feature">

                        <div class="feature-icon">
                            <i class="bi bi-person-check"></i>
                        </div>

                        <div>
                            <strong>
                                Personal Information
                            </strong>

                            <small>
                                Update your account details.
                            </small>
                        </div>

                    </div>


                    <div class="profile-feature">

                        <div class="feature-icon">
                            <i class="bi bi-phone"></i>
                        </div>

                        <div>
                            <strong>
                                Contact Details
                            </strong>

                            <small>
                                Keep your mobile number updated.
                            </small>
                        </div>

                    </div>


                    <div class="profile-feature">

                        <div class="feature-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <div>
                            <strong>
                                Delivery Address
                            </strong>

                            <small>
                                Make deliveries easier.
                            </small>
                        </div>

                    </div>

                </div>

            </div>


            <!-- RIGHT SIDE -->

            <div class="profile-form-area">

                <div class="form-heading">

                    <div class="heading-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>

                    <div>

                        <h3>
                            Account Information
                        </h3>

                        <p>
                            Update your information below.
                        </p>

                    </div>

                </div>


                <!-- MESSAGE -->

                <?php if($message != "") { ?>

                    <div class="profile-message">

                        <i class="bi bi-check-circle-fill"></i>

                        <span>
                            <?php echo htmlspecialchars($message); ?>
                        </span>

                    </div>

                <?php } ?>


                <!-- FORM -->

                <form method="POST">


                    <!-- FULL NAME -->

                    <div class="custom-input-group">

                        <label>
                            Full Name
                        </label>

                        <div class="custom-input">

                            <i class="bi bi-person"></i>

                            <input
                                type="text"
                                name="full_name"
                                value="<?php echo htmlspecialchars($user['full_name']); ?>"
                                placeholder="Enter your full name"
                                required>

                        </div>

                    </div>


                    <!-- EMAIL -->

                    <div class="custom-input-group">

                        <label>
                            Email Address
                        </label>

                        <div class="custom-input">

                            <i class="bi bi-envelope"></i>

                            <input
                                type="email"
                                value="<?php echo htmlspecialchars($user['email']); ?>"
                                readonly>

                            <span class="verified">
                                <i class="bi bi-check-circle-fill"></i>
                            </span>

                        </div>

                        <small class="input-note">
                            Email address cannot be changed.
                        </small>

                    </div>


                    <!-- MOBILE -->

                    <div class="custom-input-group">

                        <label>
                            Mobile Number
                        </label>

                        <div class="custom-input">

                            <i class="bi bi-phone"></i>

                            <input
                                type="text"
                                name="mobile"
                                value="<?php echo htmlspecialchars($user['mobile']); ?>"
                                placeholder="Enter your mobile number">

                        </div>

                    </div>


                    <!-- ADDRESS -->

                    <div class="custom-input-group">

                        <label>
                            Delivery Address
                        </label>

                        <div class="custom-textarea">

                            <i class="bi bi-geo-alt"></i>

                            <textarea
                                name="address"
                                rows="4"
                                placeholder="Enter your complete address"><?php echo htmlspecialchars($user['address']); ?></textarea>

                        </div>

                    </div>


                    <!-- BUTTONS -->

                    <div class="profile-actions">

                        <button
                            type="submit"
                            name="update_profile"
                            class="update-profile-btn">

                            <i class="bi bi-check2-circle"></i>

                            Update Profile

                        </button>


                        <a
                            href="profile.php"
                            class="cancel-btn">

                            Cancel

                        </a>

                    </div>

                </form>


                <!-- SECURITY -->

                <div class="profile-security">

                    <i class="bi bi-shield-lock"></i>

                    <div>

                        <strong>
                            Your information is safe
                        </strong>

                        <small>
                            ElectroMart keeps your account information protected.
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