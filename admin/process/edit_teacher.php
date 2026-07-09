<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/admin_login.php");
    exit();
}

include("../../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $teacher_id = $_POST['teacher_id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $department_id = $_POST['department_id'];

    $query = "UPDATE teachers
              SET
                  full_name = ?,
                  email = ?,
                  phone = ?,
                  department_id = ?
              WHERE teacher_id = ?";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $full_name,
        $email,
        $phone,
        $department_id,
        $teacher_id
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../teachers.php");
        exit();

    } else {

        echo "Failed to update teacher.";

    }

}

?>