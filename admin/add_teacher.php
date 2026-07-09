<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

$departments = mysqli_query(
    $conn,
    "SELECT * FROM departments ORDER BY department_name"
);

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4">

<div class="card shadow border-0">

<div class="card-header bg-success text-white">

<h3>Add Teacher</h3>

</div>

<div class="card-body">

<form action="process/add_teacher.php" method="POST">

<div class="mb-3">

<label class="form-label">Full Name</label>

<input
type="text"
name="full_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Phone</label>

<input
type="text"
name="phone"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Department</label>

<select
name="department_id"
class="form-select"
required>

<option value="">Select Department</option>

<?php

while($row=mysqli_fetch_assoc($departments)){

?>

<option value="<?php echo $row['department_id']; ?>">

<?php echo htmlspecialchars($row['department_name']); ?>

</option>

<?php

}

?>

</select>

</div>

<button
class="btn btn-success">

Add Teacher

</button>

<a
href="teachers.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

<?php

include("admin_footer.php");

?>