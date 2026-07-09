<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/admin_login.php");
    exit();
}

include("../../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $category_name = trim($_POST['category_name']);

    $check = mysqli_prepare(
        $conn,
        "SELECT category_id FROM achievement_categories WHERE category_name = ?"
    );

    mysqli_stmt_bind_param($check, "s", $category_name);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        die("Category already exists.");
    }

    $query = "INSERT INTO achievement_categories (category_name)
              VALUES (?)";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $category_name
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../categories.php");
        exit();

    } else {

        echo "Failed to add category.";

    }

}

?>