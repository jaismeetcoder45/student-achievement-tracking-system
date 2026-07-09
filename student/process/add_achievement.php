<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include("../../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_SESSION['student_id'];

    $title = trim($_POST['title']);
    $category_id = $_POST['category_id'];
    $description = trim($_POST['description']);
    $achievement_date = $_POST['achievement_date'];

    // Check if file is selected
    if (!isset($_FILES['certificate']) || $_FILES['certificate']['error'] != 0) {
        die("Please select a certificate file.");
    }

    $certificate = $_FILES['certificate'];

    $allowed_extensions = array("pdf", "jpg", "jpeg", "png");

    $file_name = $certificate['name'];
    $file_tmp = $certificate['tmp_name'];

    $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed_extensions)) {
        die("Only PDF, JPG, JPEG and PNG files are allowed.");
    }

    // Create unique filename
    $new_file_name = "cert_" . time() . "." . $extension;

    // Upload folder
    $upload_directory = "../../uploads/certificates/";

    // Create folder if it doesn't exist
    if (!file_exists($upload_directory)) {
        mkdir($upload_directory, 0777, true);
    }

    $upload_path = $upload_directory . $new_file_name;

    // Upload file
    if (!move_uploaded_file($file_tmp, $upload_path)) {
        die("Certificate upload failed.");
    }

    // Insert into database
    $query = "INSERT INTO achievements
    (
        student_id,
        category_id,
        title,
        description,
        achievement_date,
        certificate
    )
    VALUES
    (
        ?, ?, ?, ?, ?, ?
    )";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "iissss",
        $student_id,
        $category_id,
        $title,
        $description,
        $achievement_date,
        $new_file_name
    );

    if (mysqli_stmt_execute($stmt)) {

        $_SESSION['success'] = "Achievement added successfully.";

        header("Location: ../achievements.php");
        exit();

    } else {

        echo "Failed to save achievement.";

    }

}

?>