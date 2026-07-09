<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/admin_login.php");
    exit();
}

include("../../config/database.php");

$id=$_POST['department_id'];
$name=trim($_POST['department_name']);

$stmt=mysqli_prepare(
$conn,
"UPDATE departments
SET department_name=?
WHERE department_id=?"
);

mysqli_stmt_bind_param(
$stmt,
"si",
$name,
$id
);

mysqli_stmt_execute($stmt);

header("Location: ../departments.php");
exit();

?>