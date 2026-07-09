<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/admin_login.php");
    exit();
}

include("../../config/database.php");

$id=$_POST['category_id'];
$name=trim($_POST['category_name']);

$stmt=mysqli_prepare(
$conn,
"UPDATE achievement_categories
SET category_name=?
WHERE category_id=?"
);

mysqli_stmt_bind_param(
$stmt,
"si",
$name,
$id
);

mysqli_stmt_execute($stmt);

header("Location: ../categories.php");
exit();

?>