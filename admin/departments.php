<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

$search = "";

if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}

$query = "SELECT * FROM departments
          WHERE department_name LIKE ?
          ORDER BY department_name";

$stmt = mysqli_prepare($conn,$query);

$search_term = "%".$search."%";

mysqli_stmt_bind_param($stmt,"s",$search_term);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Manage Departments</h2>

<a href="add_department.php"
class="btn btn-success">

<i class="bi bi-plus-circle"></i>

Add Department

</a>

</div>

<form method="GET" class="row mb-4">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Department..."
value="<?php echo htmlspecialchars($search); ?>">

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">

Search

</button>

</div>

</form>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Department</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['department_id']; ?></td>

<td><?php echo htmlspecialchars($row['department_name']); ?></td>

<td>

<a
href="edit_department.php?id=<?php echo $row['department_id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="process/delete_department.php?id=<?php echo $row['department_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete department?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include("admin_footer.php"); ?>