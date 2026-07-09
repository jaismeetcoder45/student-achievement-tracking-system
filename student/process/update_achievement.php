<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include("../../config/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $achievement_id = $_POST['achievement_id'];
    $student_id = $_SESSION['student_id'];

    $title = trim($_POST['title']);
    $category_id = $_POST['category_id'];
    $description = trim($_POST['description']);
    $achievement_date = $_POST['achievement_date'];

    // Get current certificate
    $query = "SELECT certificate
              FROM achievements
              WHERE achievement_id = ?
              AND student_id = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $achievement_id, $student_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $achievement = mysqli_fetch_assoc($result);

    if (!$achievement) {
        die("Achievement not found.");
    }

    $certificate_name = $achievement['certificate'];

    // Check if a new certificate was uploaded
    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] == 0) {

        $allowed_extensions = array("pdf","jpg","jpeg","png");

        $extension = strtolower(pathinfo($_FILES['certificate']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed_extensions)) {
            die("Invalid file type.");
        }

        $new_file_name = "cert_" . time() . "." . $extension;

        $upload_directory = "../../uploads/certificates/";

        if (!file_exists($upload_directory)) {
            mkdir($upload_directory, 0777, true);
        }

        $upload_path = $upload_directory . $new_file_name;

        if (!move_uploaded_file($_FILES['certificate']['tmp_name'], $upload_path)) {
            die("Failed to upload new certificate.");
        }

        // Delete old certificate
        if (file_exists($upload_directory . $certificate_name)) {
            unlink($upload_directory . $certificate_name);
        }

        $certificate_name = $new_file_name;
    }

    // Update database
    $query = "UPDATE achievements
              SET
                  category_id = ?,
                  title = ?,
                  description = ?,
                  achievement_date = ?,
                  certificate = ?
              WHERE achievement_id = ?
              AND student_id = ?";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "issssii",
        $category_id,
        $title,
        $description,
        $achievement_date,
        $certificate_name,
        $achievement_id,
        $student_id
    );

    if (mysqli_stmt_execute($stmt)) {

       $_SESSION['success'] = "Achievement updated successfully.";

        header("Location: ../achievements.php");
        exit();

    } else {

        echo "Failed to update achievement.";

    }

}
?>