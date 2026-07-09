<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include("../../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_SESSION['student_id'];

    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $semester = $_POST['semester'];

    $query = "UPDATE students
              SET full_name = ?,
                  phone = ?,
                  gender = ?,
                  semester = ?
              WHERE student_id = ?";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $full_name,
        $phone,
        $gender,
        $semester,
        $student_id
    );

    if (mysqli_stmt_execute($stmt)) {

        // Update session so the sidebar name changes immediately
        $_SESSION['full_name'] = $full_name;

        header("Location: ../profile.php");
        exit();

    } else {

        echo "Profile Update Failed.";

    }
}
?>