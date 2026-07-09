<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

$query = "SELECT
            students.*,
            departments.department_name
          FROM students
          LEFT JOIN departments
          ON students.department_id = departments.department_id
          ORDER BY students.student_id DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4">

<h2 class="mb-4">

Manage Students

</h2>

<div class="card shadow border-0">

<div class="card-body">

<?php if(mysqli_num_rows($result)>0){ ?>

<table class="table table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Roll No</th>

<th>Name</th>

<th>Email</th>

<th>Department</th>

<th>Semester</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['student_id']; ?></td>

<td><?php echo htmlspecialchars($row['roll_number']); ?></td>

<td><?php echo htmlspecialchars($row['full_name']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td>

<?php

echo $row['department_name']
    ? htmlspecialchars($row['department_name'])
    : "N/A";

?>

</td>

<td><?php echo htmlspecialchars($row['semester']); ?></td>

<td>

<a
href="view_student.php?id=<?php echo $row['student_id']; ?>"
class="btn btn-primary btn-sm">

View

</a>

<a
href="process/delete_student.php?id=<?php echo $row['student_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete student and all associated achievements?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<?php } else { ?>

<div class="alert alert-info">

No students found.

</div>

<?php } ?>

</div>

</div>

</div>

</div>

<?php

include("admin_footer.php");

?>