<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$query = "SELECT
            teachers.*,
            departments.department_name
          FROM teachers
          LEFT JOIN departments
          ON teachers.department_id = departments.department_id
          WHERE teachers.full_name LIKE ?
             OR teachers.email LIKE ?
          ORDER BY teachers.teacher_id DESC";

$stmt = mysqli_prepare($conn, $query);

$search_term = "%" . $search . "%";

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $search_term,
    $search_term
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

Manage Teachers

</h2>

<a
href="add_teacher.php"
class="btn btn-success">

<i class="bi bi-plus-circle"></i>

Add Teacher

</a>

</div>

<form method="GET" class="row mb-4">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by teacher name or email..."
value="<?php echo htmlspecialchars($search); ?>">

</div>

<div class="col-md-2">

<button
class="btn btn-primary w-100">

Search

</button>

</div>

</form>

<div class="card shadow border-0">

<div class="card-body">

<?php if(mysqli_num_rows($result)>0){ ?>

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Department</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['teacher_id']; ?></td>

<td><?php echo htmlspecialchars($row['full_name']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['phone']); ?></td>

<td>

<?php

echo $row['department_name']
? htmlspecialchars($row['department_name'])
: "N/A";

?>

</td>

<td>

<a
href="edit_teacher.php?id=<?php echo $row['teacher_id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="process/delete_teacher.php?id=<?php echo $row['teacher_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this teacher?');">

Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<?php } else { ?>

<div class="alert alert-info">

No teachers found.

</div>

<?php } ?>

</div>

</div>

</div>

</div>

<?php

include("admin_footer.php");

?>