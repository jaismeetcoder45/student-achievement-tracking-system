<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

if (!isset($_GET['id'])) {
    die("Teacher not found.");
}

$teacher_id = $_GET['id'];

$query = "SELECT * FROM teachers WHERE teacher_id = ?";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $teacher_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) != 1) {
    die("Teacher not found.");
}

$teacher = mysqli_fetch_assoc($result);

$departments = mysqli_query(
    $conn,
    "SELECT * FROM departments ORDER BY department_name"
);

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4">

<div class="card shadow border-0">

<div class="card-header bg-warning">

<h3>Edit Teacher</h3>

</div>

<div class="card-body">

<form action="process/edit_teacher.php" method="POST">

<input
type="hidden"
name="teacher_id"
value="<?php echo $teacher['teacher_id']; ?>">

<div class="mb-3">

<label class="form-label">

Full Name

</label>

<input
type="text"
name="full_name"
class="form-control"
value="<?php echo htmlspecialchars($teacher['full_name']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Email

</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($teacher['email']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Phone

</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo htmlspecialchars($teacher['phone']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Department

</label>

<select
name="department_id"
class="form-select"
required>

<?php while($row=mysqli_fetch_assoc($departments)){ ?>

<option
value="<?php echo $row['department_id']; ?>"
<?php if($teacher['department_id']==$row['department_id']) echo "selected"; ?>>

<?php echo htmlspecialchars($row['department_name']); ?>

</option>

<?php } ?>

</select>

</div>

<button
class="btn btn-warning">

Update Teacher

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

<?php include("admin_footer.php"); ?>