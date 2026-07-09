<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4">

<div class="card shadow border-0">

<div class="card-header bg-success text-white">

<h3>Add Department</h3>

</div>

<div class="card-body">

<form action="process/add_department.php" method="POST">

<div class="mb-3">

<label class="form-label">

Department Name

</label>

<input
type="text"
name="department_name"
class="form-control"
required>

</div>

<button
class="btn btn-success">

Add Department

</button>

<a
href="departments.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

<?php include("admin_footer.php"); ?>