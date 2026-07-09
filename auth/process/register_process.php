<?php

include("../../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Read Form Data
    $full_name = trim($_POST['full_name']);
    $roll_number = trim($_POST['roll_number']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $department_id = $_POST['department_id'];
    $semester = $_POST['semester'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $errors = [];

    if (empty($full_name)) {
    $errors[] = "Full Name is required.";
}

if (empty($roll_number)) {
    $errors[] = "Roll Number is required.";
}

if (empty($email)) {
    $errors[] = "Email is required.";
}

if (empty($gender)) {
    $errors[] = "Gender is required.";
}

if (empty($department_id)) {
    $errors[] = "Department is required.";
}

if (empty($semester)) {
    $errors[] = "Semester is required.";
}

if (empty($password)) {
    $errors[] = "Password is required.";
}

if (empty($confirm_password)) {
    $errors[] = "Confirm Password is required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match.";
}



    if (!empty($errors)) {

    echo "<h2>Validation Errors</h2>";

    echo "<ul>";

    foreach ($errors as $error) {

        echo "<li>$error</li>";

    }

    echo "</ul>";

} else {

    $email_check = "SELECT student_id FROM students WHERE email = ?";

    $stmt = mysqli_prepare($conn, $email_check);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {

        die("Email already exists.");

    }

    $roll_check = "SELECT student_id FROM students WHERE roll_number = ?";

    $stmt = mysqli_prepare($conn, $roll_check);

    mysqli_stmt_bind_param($stmt, "s", $roll_number);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {

        die("Roll Number already exists.");

    }
     $hashed_password = password_hash($password, PASSWORD_DEFAULT);

     $insert_query = "INSERT INTO students
        (
            roll_number,
            full_name,
            email,
            phone,
            password,
            gender,
            department_id,
            semester
        )

        VALUES
        (
            ?,?,?,?,?,?,?,?
        )";

        $stmt = mysqli_prepare($conn, $insert_query);

        mysqli_stmt_bind_param(
        $stmt,
        "ssssssii",
        $roll_number,
        $full_name,
        $email,
        $phone,
        $hashed_password,
        $gender,
        $department_id,
        $semester
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../../index.php");
        exit();

    } else {

        echo "Registration Failed.";

    }

}

}