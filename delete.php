<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../../includes/database.php";


// Category ID check
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?error=invalid_id");
    exit;
}

$id = (int) $_GET['id'];


// Pehle category ki image find karo
$selectQuery = "
    SELECT category_image
    FROM categories
    WHERE id = ?
    LIMIT 1
";

$selectStmt = mysqli_prepare($conn, $selectQuery);

if (!$selectStmt) {
    die("Database Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($selectStmt, "i", $id);
mysqli_stmt_execute($selectStmt);

$result = mysqli_stmt_get_result($selectStmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php?error=not_found");
    exit;
}

$category = mysqli_fetch_assoc($result);

$categoryImage = $category['category_image'];


// Category delete karo
$deleteQuery = "
    DELETE FROM categories
    WHERE id = ?
";

$deleteStmt = mysqli_prepare($conn, $deleteQuery);

if (!$deleteStmt) {
    die("Database Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($deleteStmt, "i", $id);


if (mysqli_stmt_execute($deleteStmt)) {

    // Image file delete karo
    if (!empty($categoryImage)) {

        $imagePath =
            __DIR__ .
            "/../../assets/images/categories/" .
            $categoryImage;

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    header("Location: index.php?success=deleted");
    exit;

} else {

    header("Location: index.php?error=delete_failed");
    exit;
}

?>