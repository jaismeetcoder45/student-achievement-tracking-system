<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/admin_login.php");
    exit();
}

include("../../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $department_id = $_POST['department_id'];

    // Check if email already exists
    $check = mysqli_prepare(
        $conn,
        "SELECT teacher_id FROM teachers WHERE email = ?"
    );

    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {

        die("Teacher with this email already exists.");

    }

    $query = "INSERT INTO teachers
    (
        full_name,
        email,
        phone,
        password,
        department_id
    )
    VALUES
    (
        ?, ?, ?, ?, ?
    )";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssi",
        $full_name,
        $email,
        $phone,
        $password,
        $department_id
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../teachers.php");
        exit();

    } else {

        echo "Failed to add teacher.";

    }

}
?>