<?php

session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../auth/teacher_login.php");
    exit();
}

include("../config/database.php");
include("teacher_header.php");

$query = "SELECT
            achievements.*,
            students.full_name,
            achievement_categories.category_name
          FROM achievements
          INNER JOIN students
          ON achievements.student_id = students.student_id
          INNER JOIN achievement_categories
          ON achievements.category_id = achievement_categories.category_id
          WHERE achievements.status='Pending'
          ORDER BY achievements.created_at DESC";

$result = mysqli_query($conn, $query);

?>

<div class="d-flex">

<?php include("teacher_sidebar.php"); ?>

<div class="container-fluid p-4">

<h2 class="mb-4">

Pending Achievements

</h2>

<div class="card shadow border-0">

<div class="card-body">

<?php

if(mysqli_num_rows($result)>0){

?>

<table class="table table-hover">

<thead class="table-dark">

<tr>

<th>Student</th>

<th>Achievement</th>

<th>Category</th>

<th>Date</th>

<th>Certificate</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td>

<?php echo htmlspecialchars($row['full_name']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['title']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['category_name']); ?>

</td>

<td>

<?php echo date("d M Y",strtotime($row['achievement_date'])); ?>

</td>

<td>

<a
href="../uploads/certificates/<?php echo $row['certificate']; ?>"
target="_blank"
class="btn btn-sm btn-primary">

View

</a>

</td>

<td>

<a
href="process/verify_achievement.php?id=<?php echo $row['achievement_id']; ?>"
class="btn btn-success btn-sm"
onclick="return confirm('Verify this achievement?');">

Verify

</a>

<a
href="reject_achievement.php?id=<?php echo $row['achievement_id']; ?>"
class="btn btn-danger btn-sm">

Reject

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<?php

}else{

?>

<div class="alert alert-success">

No pending achievements found.

</div>

<?php

}

?>

</div>

</div>

</div>

</div>

<?php

include("teacher_footer.php");

?>