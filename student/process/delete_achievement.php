<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include("../../config/database.php");

if (!isset($_GET['id'])) {
    die("Achievement ID not found.");
}

$achievement_id = $_GET['id'];
$student_id = $_SESSION['student_id'];

// Get certificate filename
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

// Delete certificate file
$file_path = "../../uploads/certificates/" . $achievement['certificate'];

if (file_exists($file_path)) {
    unlink($file_path);
}

// Delete database record
$query = "DELETE FROM achievements
          WHERE achievement_id = ?
          AND student_id = ?";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "ii", $achievement_id, $student_id);

if (mysqli_stmt_execute($stmt)) {

    $_SESSION['success'] = "Achievement deleted successfully.";

    header("Location: ../achievements.php");
    exit();

} else {

    echo "Failed to delete achievement.";

}

?>