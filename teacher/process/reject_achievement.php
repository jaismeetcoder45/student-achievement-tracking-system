<?php

session_start();

if(!isset($_SESSION['teacher_id'])){
    header("Location: ../../auth/teacher_login.php");
    exit();
}

include("../../config/database.php");

$achievement_id=$_POST['achievement_id'];

$remarks=trim($_POST['remarks']);

$teacher_id=$_SESSION['teacher_id'];

$query="UPDATE achievements
SET
status='Rejected',
remarks=?,
verified_by=?
WHERE achievement_id=?";

$stmt=mysqli_prepare($conn,$query);

mysqli_stmt_bind_param(
$stmt,
"sii",
$remarks,
$teacher_id,
$achievement_id
);

if(mysqli_stmt_execute($stmt)){

header("Location: ../dashboard.php");
exit();

}else{

echo "Failed.";

}

?>