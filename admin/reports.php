<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

function get_count($conn, $query)
{
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    return $count;
}

$total_students = get_count($conn, "SELECT COUNT(*) FROM students");
$total_teachers = get_count($conn, "SELECT COUNT(*) FROM teachers");
$total_achievements = get_count($conn, "SELECT COUNT(*) FROM achievements");
$pending = get_count($conn, "SELECT COUNT(*) FROM achievements WHERE status = 'Pending'");
$verified = get_count($conn, "SELECT COUNT(*) FROM achievements WHERE status = 'Verified'");
$rejected = get_count($conn, "SELECT COUNT(*) FROM achievements WHERE status = 'Rejected'");

$department_query = "SELECT
                        departments.department_name,
                        COUNT(achievements.achievement_id) AS total_achievements
                    FROM departments
                    LEFT JOIN students
                        ON students.department_id = departments.department_id
                    LEFT JOIN achievements
                        ON achievements.student_id = students.student_id
                    GROUP BY departments.department_id, departments.department_name
                    ORDER BY departments.department_name";

$department_stmt = mysqli_prepare($conn, $department_query);
mysqli_stmt_execute($department_stmt);
$department_result = mysqli_stmt_get_result($department_stmt);

$category_query = "SELECT
                        achievement_categories.category_name,
                        COUNT(achievements.achievement_id) AS total_achievements
                    FROM achievement_categories
                    LEFT JOIN achievements
                        ON achievements.category_id = achievement_categories.category_id
                    GROUP BY achievement_categories.category_id, achievement_categories.category_name
                    ORDER BY achievement_categories.category_name";

$category_stmt = mysqli_prepare($conn, $category_query);
mysqli_stmt_execute($category_stmt);
$category_result = mysqli_stmt_get_result($category_stmt);

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4">

<h2 class="mb-4">Admin Reports</h2>

<div class="row">

<div class="col-md-4 mb-3">
    <div class="card shadow border-0">
        <div class="card-body text-center">
            <h3><?php echo $total_students; ?></h3>
            <p class="mb-0">Total Students</p>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card shadow border-0">
        <div class="card-body text-center">
            <h3><?php echo $total_teachers; ?></h3>
            <p class="mb-0">Total Teachers</p>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card shadow border-0">
        <div class="card-body text-center">
            <h3><?php echo $total_achievements; ?></h3>
            <p class="mb-0">Total Achievements</p>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card shadow border-0">
        <div class="card-body text-center">
            <h3><?php echo $pending; ?></h3>
            <p class="mb-0">Pending Achievements</p>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card shadow border-0">
        <div class="card-body text-center">
            <h3><?php echo $verified; ?></h3>
            <p class="mb-0">Verified Achievements</p>
        </div>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card shadow border-0">
        <div class="card-body text-center">
            <h3><?php echo $rejected; ?></h3>
            <p class="mb-0">Rejected Achievements</p>
        </div>
    </div>
</div>

</div>

<div class="row mt-4">

<div class="col-lg-6 mb-4">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Achievements by Department</h5>
        </div>
        <div class="card-body">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Department Name</th>
                        <th>Number of Achievements</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($department_result)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                            <td><?php echo $row['total_achievements']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="col-lg-6 mb-4">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Achievements by Category</h5>
        </div>
        <div class="card-body">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Category Name</th>
                        <th>Number of Achievements</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($category_result)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                            <td><?php echo $row['total_achievements']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>

</div>

</div>

<?php include("admin_footer.php"); ?>
