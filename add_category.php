<?php

include "admin_auth.php";
include "../includes/database.php";

if(isset($_POST['add_category'])){

    $category_name = mysqli_real_escape_string($conn,$_POST['category_name']);

    $image = $_FILES['category_image']['name'];
    $tmp_name = $_FILES['category_image']['tmp_name'];

    move_uploaded_file($tmp_name,"../assets/images/categories/".$image);

    mysqli_query($conn,"
    INSERT INTO categories(category_name,category_image)
    VALUES('$category_name','$image')
    ");

    header("Location: categories.php");

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Category</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/admin.css">

</head>

<body>

<div class="admin-wrapper">

<?php include "includes/sidebar.php"; ?>

<div class="main-content">

<?php include "includes/topbar.php"; ?>

<div class="content-area">

<div class="dashboard-card">

<div class="card-header-custom">

<h3>Add New Category</h3>

<a href="categories.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back

</a>

</div>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">

Category Name

</label>

<input
type="text"
name="category_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Category Image

</label>

<input
type="file"
name="category_image"
class="form-control"
required>

</div>

<button
type="submit"
name="add_category"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Category

</button>

</form>

</div>

</div>

</div>

</div>

</body> 

</html>