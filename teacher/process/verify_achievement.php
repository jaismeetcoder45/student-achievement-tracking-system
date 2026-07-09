<?php

session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../../auth/teacher_login.php");
    exit();
}

include("../../config/database.php");

if (!isset($_GET['id'])) {
    die("Achievement not found.");
}

$achievement_id = $_GET['id'];

$teacher_id = $_SESSION['teacher_id'];

$query = "UPDATE achievements
          SET
              status='Verified',
              remarks='Verified Successfully',
              verified_by=?
          WHERE achievement_id=?";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $teacher_id,
    $achievement_id
);

if(mysqli_stmt_execute($stmt)){

    header("Location: ../dashboard.php");
    exit();

}else{

    echo "Verification failed.";

}

?>