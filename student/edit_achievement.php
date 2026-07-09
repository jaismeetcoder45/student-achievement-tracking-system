<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");

if (!isset($_GET['id'])) {
    die("Achievement ID not found.");
}

$achievement_id = $_GET['id'];
$student_id = $_SESSION['student_id'];

// Fetch Achievement
$query = "SELECT * FROM achievements
          WHERE achievement_id = ?
          AND student_id = ?";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "ii", $achievement_id, $student_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$achievement = mysqli_fetch_assoc($result);

if (!$achievement) {
    die("Achievement not found.");
}

// Fetch Categories
$category_query = "SELECT * FROM achievement_categories ORDER BY category_name";

$categories = mysqli_query($conn, $category_query);

include("../includes/dashboard/dashboard_header.php");

?>

<div class="d-flex">

<?php include("../includes/dashboard/sidebar.php"); ?>

<div class="container-fluid p-4">

<h2 class="mb-4">
Edit Achievement
</h2>

<div class="card shadow border-0">

<div class="card-body">

<form action="process/update_achievement.php"
      method="POST"
      enctype="multipart/form-data">

<input
type="hidden"
name="achievement_id"
value="<?php echo $achievement['achievement_id']; ?>">

<div class="mb-3">

<label class="form-label">

Achievement Title

</label>

<input
type="text"
name="title"
class="form-control"
value="<?php echo htmlspecialchars($achievement['title']); ?>"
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

<?php

while($row = mysqli_fetch_assoc($categories)){

?>

<option
value="<?php echo $row['category_id']; ?>"
<?php if($row['category_id']==$achievement['category_id']) echo "selected"; ?>>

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
value="<?php echo $achievement['achievement_date']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Description

</label>

<textarea
name="description"
rows="5"
class="form-control"><?php echo htmlspecialchars($achievement['description']); ?></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Current Certificate

</label>

<br>

<a
href="../uploads/certificates/<?php echo $achievement['certificate']; ?>"
target="_blank">

View Current Certificate

</a>

</div>

<div class="mb-4">

<label class="form-label">

Upload New Certificate (Optional)

</label>

<input
type="file"
name="certificate"
class="form-control"
accept=".pdf,.jpg,.jpeg,.png">

</div>

<button
class="btn btn-primary">

Save Changes

</button>

</form>

</div>

</div>

</div>

</div>

<?php

include("../includes/dashboard/dashboard_footer.php");

?>