<?php

session_start();

include "includes/database.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Contact Us | ElectroMart</title>


    <!-- Bootstrap CSS -->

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


    <!-- Contact CSS -->

    <link
        rel="stylesheet"
        href="assets/css/contact.css">

</head>


<body>


<!-- =========================================
     NAVBAR
========================================= -->

<?php include "includes/navbar.php"; ?>



<!-- =========================================
     CONTACT HERO
========================================= -->

<section class="contact-hero">

    <div class="contact-hero-shape shape-one"></div>

    <div class="contact-hero-shape shape-two"></div>


    <div class="container">

        <div class="contact-breadcrumb">

            <a href="index.php">
                Home
            </a>

            <span>
                /
            </span>

            <strong>
                Contact
            </strong>

        </div>


        <div class="contact-hero-content">

            <div class="contact-hero-text">

                <span class="contact-badge">

                    <i class="bi bi-headset"></i>

                    ElectroMart Support

                </span>


                <h1>

                    Let's Talk About
                    <span>Your Electronics</span>

                </h1>


                <p>

                    Have a question about a product, order,
                    payment or delivery? Our support team is
                    here to help you.

                </p>


                <div class="hero-contact-points">

                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        Quick Response

                    </div>


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        Product Assistance

                    </div>


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        Order Support

                    </div>

                </div>

            </div>


            <div class="contact-hero-icon">

                <div class="hero-icon-circle">

                    <i class="bi bi-chat-dots"></i>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================
     CONTACT INFORMATION
========================================= -->

<section class="contact-info-section">

    <div class="container">


        <div class="section-heading">

            <span>
                GET IN TOUCH
            </span>

            <h2>
                We're Here To Help
            </h2>

            <p>
                Choose the easiest way to reach ElectroMart.
            </p>

        </div>



        <div class="row g-4">


            <!-- PHONE -->

            <div class="col-lg-4 col-md-6">

                <div class="contact-info-card">

                    <div class="contact-info-icon phone-icon">

                        <i class="bi bi-telephone"></i>

                    </div>


                    <h4>
                        Call Us
                    </h4>


                    <p>
                        Need quick assistance?
                        Give our support team a call.
                    </p>


                    <a href="tel:+919999999999">

                        +91 99999 99999

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>



            <!-- EMAIL -->

            <div class="col-lg-4 col-md-6">

                <div class="contact-info-card">

                    <div class="contact-info-icon email-icon">

                        <i class="bi bi-envelope"></i>

                    </div>


                    <h4>
                        Email Us
                    </h4>


                    <p>
                        Send us your questions and
                        we'll get back to you.
                    </p>


                    <a href="mailto:support@electromart.com">

                        support@electromart.com

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>



            <!-- LOCATION -->

            <div class="col-lg-4 col-md-6">

                <div class="contact-info-card">

                    <div class="contact-info-icon location-icon">

                        <i class="bi bi-geo-alt"></i>

                    </div>


                    <h4>
                        Visit Us
                    </h4>


                    <p>
                        Come visit our ElectroMart
                        electronics store.
                    </p>


                    <a href="#">

                        Ahmedabad, Gujarat

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================
     CONTACT FORM SECTION
========================================= -->

<section class="contact-form-section">

    <div class="container">

        <div class="row g-5 align-items-center">


            <!-- LEFT CONTENT -->

            <div class="col-lg-5">

                <div class="form-intro">

                    <span class="small-title">
                        SEND US A MESSAGE
                    </span>


                    <h2>

                        Have Something
                        <span>To Ask?</span>

                    </h2>


                    <p>

                        Whether you need help choosing the
                        right gadget or have a question about
                        your order, send us a message.

                    </p>


                    <div class="support-list">


                        <div class="support-item">

                            <div class="support-icon">

                                <i class="bi bi-box-seam"></i>

                            </div>

                            <div>

                                <strong>
                                    Order Support
                                </strong>

                                <small>
                                    Track and manage your orders.
                                </small>

                            </div>

                        </div>



                        <div class="support-item">

                            <div class="support-icon">

                                <i class="bi bi-phone"></i>

                            </div>

                            <div>

                                <strong>
                                    Product Help
                                </strong>

                                <small>
                                    Get help selecting products.
                                </small>

                            </div>

                        </div>



                        <div class="support-item">

                            <div class="support-icon">

                                <i class="bi bi-credit-card"></i>

                            </div>

                            <div>

                                <strong>
                                    Payment Assistance
                                </strong>

                                <small>
                                    Questions about payments?
                                </small>

                            </div>

                        </div>


                    </div>

                </div>

            </div>



            <!-- FORM -->

            <div class="col-lg-7">

                <div class="contact-form-card">

                    <div class="form-card-header">

                        <div class="form-card-icon">

                            <i class="bi bi-send"></i>

                        </div>


                        <div>

                            <h3>
                                Send a Message
                            </h3>

                            <p>
                                Fill in the details below.
                            </p>

                        </div>

                    </div>



                    <form
                        action="#"
                        method="POST">


                        <div class="row g-3">


                            <!-- NAME -->

                            <div class="col-md-6">

                                <label>
                                    Full Name
                                </label>

                                <div class="contact-input">

                                    <i class="bi bi-person"></i>

                                    <input
                                        type="text"
                                        name="name"
                                        placeholder="Enter your name"
                                        required>

                                </div>

                            </div>



                            <!-- EMAIL -->

                            <div class="col-md-6">

                                <label>
                                    Email Address
                                </label>

                                <div class="contact-input">

                                    <i class="bi bi-envelope"></i>

                                    <input
                                        type="email"
                                        name="email"
                                        placeholder="Enter your email"
                                        required>

                                </div>

                            </div>



                            <!-- PHONE -->

                            <div class="col-md-6">

                                <label>
                                    Mobile Number
                                </label>

                                <div class="contact-input">

                                    <i class="bi bi-phone"></i>

                                    <input
                                        type="text"
                                        name="mobile"
                                        placeholder="Enter mobile number">

                                </div>

                            </div>



                            <!-- SUBJECT -->

                            <div class="col-md-6">

                                <label>
                                    Subject
                                </label>

                                <div class="contact-input">

                                    <i class="bi bi-chat-square-text"></i>

                                    <input
                                        type="text"
                                        name="subject"
                                        placeholder="What can we help with?">

                                </div>

                            </div>



                            <!-- MESSAGE -->

                            <div class="col-12">

                                <label>
                                    Message
                                </label>

                                <div class="contact-textarea">

                                    <i class="bi bi-pencil"></i>

                                    <textarea
                                        name="message"
                                        rows="5"
                                        placeholder="Write your message..."
                                        required></textarea>

                                </div>

                            </div>



                            <!-- BUTTON -->

                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="contact-submit-btn">

                                    <span>
                                        Send Message
                                    </span>

                                    <i class="bi bi-arrow-right"></i>

                                </button>

                            </div>


                        </div>

                    </form>


                    <div class="form-security">

                        <i class="bi bi-shield-check"></i>

                        Your information is safe with ElectroMart.

                    </div>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================
     BUSINESS HOURS
========================================= -->

<section class="business-section">

    <div class="container">

        <div class="business-card">

            <div class="business-icon">

                <i class="bi bi-clock"></i>

            </div>


            <div class="business-content">

                <span>
                    SUPPORT HOURS
                </span>

                <h3>
                    We're Available To Help
                </h3>

            </div>


            <div class="business-hours">

                <div>

                    <strong>
                        Monday - Saturday
                    </strong>

                    <span>
                        10:00 AM - 8:00 PM
                    </span>

                </div>


                <div>

                    <strong>
                        Sunday
                    </strong>

                    <span>
                        11:00 AM - 5:00 PM
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================
     FOOTER
========================================= -->

<footer class="main-footer">

    <div class="container">

        <div class="footer-bottom">

            <div class="copyright">

                © 2026 ElectroMart.
                All Rights Reserved.

            </div>

        </div>

    </div>

</footer>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>