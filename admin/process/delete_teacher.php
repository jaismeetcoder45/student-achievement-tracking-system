<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/admin_login.php");
    exit();
}

include("../../config/database.php");

if (!isset($_GET['id'])) {
    die("Teacher not found.");
}

$teacher_id = $_GET['id'];

$query = "DELETE FROM teachers WHERE teacher_id = ?";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $teacher_id
);

if (mysqli_stmt_execute($stmt)) {

    header("Location: ../teachers.php");
    exit();

} else {

    echo "Failed to delete teacher.";

}

?>
