<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/admin_login.php");
    exit();
}

include("../../config/database.php");

$id=$_GET['id'];

$stmt=mysqli_prepare(
$conn,
"DELETE FROM achievement_categories
WHERE category_id=?"
);

mysqli_stmt_bind_param(
$stmt,
"i",
$id
);

mysqli_stmt_execute($stmt);

header("Location: ../categories.php");
exit();

?>