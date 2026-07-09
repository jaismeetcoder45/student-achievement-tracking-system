<?php
session_start();

include("../../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM students WHERE email = ?";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

    $student = mysqli_fetch_assoc($result);

    if (password_verify($password, $student['password'])) {

    $_SESSION['student_id'] = $student['student_id'];
    $_SESSION['full_name'] = $student['full_name'];
    $_SESSION['email'] = $student['email'];

    header("Location: ../../student/dashboard.php");
    exit();

    } else {

        echo "<h2 style='color:red;'>Incorrect Password ❌</h2>";

    }

} else {

    echo "<h2 style='color:red;'>Email Not Found ❌</h2>";

}

}