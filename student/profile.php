<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");
include("../includes/dashboard/dashboard_header.php");

$student_id = $_SESSION['student_id'];

$query = "SELECT students.*, departments.department_name
          FROM students
          INNER JOIN departments
          ON students.department_id = departments.department_id
          WHERE students.student_id = ?";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $student_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$student = mysqli_fetch_assoc($result);
?>

<div class="d-flex">

    <?php include("../includes/dashboard/sidebar.php"); ?>

    <div class="container-fluid p-4">

        <h2 class="mb-4">
    My Profile
</h2>

<div class="card shadow border-0">

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-md-3 text-center">

                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($student['full_name']); ?>&background=0D6EFD&color=fff&size=180"
                     class="rounded-circle img-fluid mb-3"
                     alt="Profile Photo">

                <h4><?php echo htmlspecialchars($student['full_name']); ?></h4>

                <p class="text-muted">
                    <?php echo htmlspecialchars($student['department_name']); ?>
                </p>

                <span class="badge bg-primary">
                    Semester <?php echo htmlspecialchars($student['semester']); ?>
                </span>

            </div>

            <div class="col-md-9">

                <table class="table table-borderless">

                    <tr>
                        <th width="30%">Roll Number</th>
                        <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                    </tr>

                    <tr>
                        <th>Phone</th>
                        <td><?php echo htmlspecialchars($student['phone']); ?></td>
                    </tr>

                    <tr>
                        <th>Gender</th>
                        <td><?php echo htmlspecialchars($student['gender']); ?></td>
                    </tr>

                </table>

                <a href="edit_profile.php"
                   class="btn btn-primary">

                    <i class="bi bi-pencil-square"></i>

                    Edit Profile

                </a>

            </div>

        </div>

    </div>

</div>

    </div>

</div>

<?php
include("../includes/dashboard/dashboard_footer.php");
?>