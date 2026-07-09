<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");
include("../includes/dashboard/dashboard_header.php");

$student_id = $_SESSION['student_id'];

$query = "SELECT
            title,
            status,
            remarks,
            created_at
          FROM achievements
          WHERE student_id = ?
          ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $student_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<div class="d-flex">

<?php include("../includes/dashboard/sidebar.php"); ?>

<div class="container-fluid p-4">

<h2 class="mb-4">

Notifications

</h2>

<div class="card shadow border-0">

<div class="card-body">

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

if($row['status']=="Verified"){

?>

<div class="alert alert-success">

<strong>✅ Achievement Verified</strong><br>

<b><?php echo htmlspecialchars($row['title']); ?></b><br>

<?php

if(!empty($row['remarks'])){

echo htmlspecialchars($row['remarks']);

}else{

echo "Your achievement has been verified successfully.";

}

?>

</div>

<?php

}elseif($row['status']=="Rejected"){

?>

<div class="alert alert-danger">

<strong>❌ Achievement Rejected</strong><br>

<b><?php echo htmlspecialchars($row['title']); ?></b><br>

<?php

if(!empty($row['remarks'])){

echo htmlspecialchars($row['remarks']);

}else{

echo "Your achievement was rejected.";

}

?>

</div>

<?php

}

}

}else{

?>

<div class="alert alert-info">

No notifications available.

</div>

<?php

}

?>

</div>

</div>

</div>

</div>

<?php

include("../includes/dashboard/dashboard_footer.php");

?>