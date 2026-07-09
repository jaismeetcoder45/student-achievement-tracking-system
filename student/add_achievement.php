<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");
include("../includes/dashboard/dashboard_header.php");

// Fetch Achievement Categories
$query = "SELECT * FROM achievement_categories ORDER BY category_name";

$result = mysqli_query($conn, $query);

?>

<div class="d-flex">

<?php include("../includes/dashboard/sidebar.php"); ?>

<div class="container-fluid p-4">

<h2 class="mb-4">
🏆 Add Achievement
</h2>

<div class="card shadow border-0">

<div class="card-body">

<form action="process/add_achievement.php"
      method="POST"
      enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">

Achievement Title

</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Category

</label>

<select
name="category_id"
class="form-select"
required>

<option value="">Select Category</option>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<option value="<?php echo $row['category_id']; ?>">

<?php echo htmlspecialchars($row['category_name']); ?>

</option>

<?php

}

?>

</select>

</div>

<div class="mb-3">

<label class="form-label">

Achievement Date

</label>

<input
type="date"
name="achievement_date"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Description

</label>

<textarea
name="description"
rows="5"
class="form-control"></textarea>

</div>

<div class="mb-4">

<label class="form-label">

Certificate (PDF / JPG / PNG)

</label>

<input
type="file"
name="certificate"
class="form-control"
accept=".pdf,.jpg,.jpeg,.png"
required>

</div>

<button
class="btn btn-primary">

Submit Achievement

</button>

</form>

</div>

</div>

</div>

</div>

<?php

include("../includes/dashboard/dashboard_footer.php");

?>