<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

$id = $_GET['id'];

$stmt = mysqli_prepare($conn,"SELECT * FROM achievement_categories WHERE category_id=?");
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$category = mysqli_fetch_assoc($result);

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Category</h3>

</div>

<div class="card-body">

<form action="process/edit_category.php" method="POST">

<input
type="hidden"
name="category_id"
value="<?php echo $category['category_id']; ?>">

<div class="mb-3">

<label class="form-label">

Category Name

</label>

<input
type="text"
name="category_name"
class="form-control"
value="<?php echo htmlspecialchars($category['category_name']); ?>"
required>

</div>

<button class="btn btn-warning">

Update Category

</button>

<a href="categories.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

<?php include("admin_footer.php"); ?>