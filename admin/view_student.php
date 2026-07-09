<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: students.php");
    exit();
}

$student_id = intval($_GET['id']);

if ($student_id <= 0) {
    header("Location: students.php");
    exit();
}

$query = "SELECT
            students.*,
            departments.department_name
          FROM students
          LEFT JOIN departments
          ON students.department_id = departments.department_id
          WHERE students.student_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    header("Location: students.php");
    exit();
}

$photo_name = !empty($student['profile_photo']) ? basename($student['profile_photo']) : '';
$profile_photo = !empty($photo_name)
    ? '../uploads/profile_photos/' . $photo_name
    : 'https://ui-avatars.com/api/?name=' . urlencode($student['full_name']) . '&background=0D6EFD&color=fff&size=180';

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4">

<h2 class="mb-4">Student Details</h2>

<div class="card shadow border-0">

<div class="card-body">

<div class="row align-items-center">

<div class="col-md-3 text-center">

<img src="<?php echo htmlspecialchars($profile_photo); ?>"
     class="rounded-circle img-fluid mb-3"
     alt="Profile Photo"
     style="width: 180px; height: 180px; object-fit: cover;">

<h4><?php echo htmlspecialchars($student['full_name']); ?></h4>

<p class="text-muted mb-0">
<?php echo htmlspecialchars($student['department_name'] ?: 'N/A'); ?>
</p>

</div>

<div class="col-md-9">

<table class="table table-borderless">

<tr>
<th width="30%">Roll Number</th>
<td><?php echo htmlspecialchars($student['roll_number']); ?></td>
</tr>

<tr>
<th>Full Name</th>
<td><?php echo htmlspecialchars($student['full_name']); ?></td>
</tr>

<tr>
<th>Email</th>
<td><?php echo htmlspecialchars($student['email']); ?></td>
</tr>

<tr>
<th>Phone</th>
<td><?php echo htmlspecialchars($student['phone'] ?: 'N/A'); ?></td>
</tr>

<tr>
<th>Gender</th>
<td><?php echo htmlspecialchars($student['gender']); ?></td>
</tr>

<tr>
<th>Department</th>
<td><?php echo htmlspecialchars($student['department_name'] ?: 'N/A'); ?></td>
</tr>

<tr>
<th>Semester</th>
<td><?php echo htmlspecialchars($student['semester']); ?></td>
</tr>

<tr>
<th>Created Date</th>
<td><?php echo !empty($student['created_at']) ? htmlspecialchars($student['created_at']) : 'N/A'; ?></td>
</tr>

</table>

<a href="students.php" class="btn btn-secondary">

Back

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include("admin_footer.php"); ?>
