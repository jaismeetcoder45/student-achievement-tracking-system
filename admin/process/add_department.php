<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/admin_login.php");
    exit();
}

include("../../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $department_name = trim($_POST['department_name']);

    $check = mysqli_prepare(
        $conn,
        "SELECT department_id FROM departments WHERE department_name = ?"
    );

    mysqli_stmt_bind_param($check, "s", $department_name);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        die("Department already exists.");
    }

    $query = "INSERT INTO departments (department_name)
              VALUES (?)";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $department_name
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../departments.php");
        exit();

    } else {

        echo "Failed to add department.";

    }

}

?>