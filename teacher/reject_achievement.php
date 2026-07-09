<?php

session_start();

if(!isset($_SESSION['teacher_id'])){
    header("Location: ../auth/teacher_login.php");
    exit();
}

include("../config/database.php");
include("teacher_header.php");

if(!isset($_GET['id'])){
    die("Achievement not found.");
}

$achievement_id=$_GET['id'];

?>

<div class="d-flex">

<?php include("teacher_sidebar.php"); ?>

<div class="container-fluid p-4">

<h2 class="mb-4">

Reject Achievement

</h2>

<div class="card shadow">

<div class="card-body">

<form
action="process/reject_achievement.php"
method="POST">

<input
type="hidden"
name="achievement_id"
value="<?php echo $achievement_id; ?>">

<div class="mb-3">

<label class="form-label">

Reason

</label>

<textarea
name="remarks"
rows="5"
class="form-control"
required></textarea>

</div>

<button
class="btn btn-danger">

Reject Achievement

</button>

<a
href="dashboard.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

<?php

include("teacher_footer.php");

?>