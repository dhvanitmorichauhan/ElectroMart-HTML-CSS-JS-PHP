<?php

include "admin_auth.php";
include "../includes/database.php";

$result = mysqli_query($conn,"
SELECT *
FROM categories
ORDER BY category_id DESC
");

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Categories | ElectroMart Admin</title>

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

<h3>Categories</h3>

<a href="add_category.php" class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Category

</a>

</div>

<table class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>Category Name</th>

<th>Image</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['category_id']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td>

<img src="../assets/images/categories/<?php echo $row['category_image']; ?>"

width="60"

class="rounded">

</td>

<td>

<a href="edit_category.php?id=<?php echo $row['category_id']; ?>" class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<a href="delete_category.php?id=<?php echo $row['category_id']; ?>" class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>

</html>