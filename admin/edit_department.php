<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

$id = $_GET['id'];

$stmt = mysqli_prepare($conn,"SELECT * FROM departments WHERE department_id=?");
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$department = mysqli_fetch_assoc($result);

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Department</h3>

</div>

<div class="card-body">

<form action="process/edit_department.php" method="POST">

<input
type="hidden"
name="department_id"
value="<?php echo $department['department_id']; ?>">

<div class="mb-3">

<label class="form-label">

Department Name

</label>

<input
type="text"
name="department_name"
class="form-control"
value="<?php echo htmlspecialchars($department['department_name']); ?>"
required>

</div>

<button class="btn btn-warning">

Update Department

</button>

<a href="departments.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

<?php include("admin_footer.php"); ?>