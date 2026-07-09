<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/admin_login.php");
    exit();
}

include("../../config/database.php");

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: ../students.php");
    exit();
}

$student_id = intval($_GET['id']);

if ($student_id <= 0) {
    header("Location: ../students.php");
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT student_id FROM students WHERE student_id = ?");
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) === 0) {
    header("Location: ../students.php");
    exit();
}

mysqli_stmt_close($stmt);

mysqli_begin_transaction($conn);

$delete_achievements = mysqli_prepare($conn, "DELETE FROM achievements WHERE student_id = ?");
mysqli_stmt_bind_param($delete_achievements, "i", $student_id);
mysqli_stmt_execute($delete_achievements);
mysqli_stmt_close($delete_achievements);

$delete_student = mysqli_prepare($conn, "DELETE FROM students WHERE student_id = ?");
mysqli_stmt_bind_param($delete_student, "i", $student_id);
mysqli_stmt_execute($delete_student);
mysqli_stmt_close($delete_student);

mysqli_commit($conn);

header("Location: ../students.php");
exit();
