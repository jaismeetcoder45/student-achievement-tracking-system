<?php

session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: ../auth/admin_login.php");
    exit();
}

include("../config/database.php");
include("admin_header.php");

$total_students=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM students"))[0];

$total_teachers=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM teachers"))[0];

$total_achievements=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM achievements"))[0];

$pending=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM achievements WHERE status='Pending'"))[0];

$verified=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM achievements WHERE status='Verified'"))[0];

$rejected=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM achievements WHERE status='Rejected'"))[0];

$total_departments=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM departments"))[0];

$total_categories=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM achievement_categories"))[0];

$recent_activity = mysqli_query($conn, "SELECT title, status, created_at FROM achievements ORDER BY created_at DESC LIMIT 5");

?>

<div class="d-flex">

<?php include("admin_sidebar.php"); ?>

<div class="container-fluid p-4 bg-light">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?> 👋
            </h2>
            <p class="text-muted mb-0">
                A quick overview of your student, teacher, and achievement data.
            </p>
        </div>
        <div class="badge bg-primary rounded-pill px-3 py-2 mt-3 mt-md-0">
            <i class="bi bi-calendar3 me-2"></i>
            <?php echo date("F j, Y"); ?>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Students</p>
                        <h3 class="fw-bold mb-0"><?php echo $total_students; ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-people-fill fs-3 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Teachers</p>
                        <h3 class="fw-bold mb-0"><?php echo $total_teachers; ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-person-badge-fill fs-3 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Departments</p>
                        <h3 class="fw-bold mb-0"><?php echo $total_departments; ?></h3>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-building fs-3 text-info"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Categories</p>
                        <h3 class="fw-bold mb-0"><?php echo $total_categories; ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-tags-fill fs-3 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Achievements</p>
                        <h3 class="fw-bold mb-0"><?php echo $total_achievements; ?></h3>
                    </div>
                    <div class="bg-secondary bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-trophy-fill fs-3 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Pending Achievements</p>
                        <h3 class="fw-bold mb-0"><?php echo $pending; ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-hourglass-split fs-3 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Verified Achievements</p>
                        <h3 class="fw-bold mb-0"><?php echo $verified; ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-patch-check-fill fs-3 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Rejected Achievements</p>
                        <h3 class="fw-bold mb-0"><?php echo $rejected; ?></h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-x-circle-fill fs-3 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-semibold mb-0">Recent Activity</h4>
                        <span class="badge bg-primary-subtle text-primary">Latest updates</span>
                    </div>

                    <?php if (mysqli_num_rows($recent_activity) > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php while ($row = mysqli_fetch_assoc($recent_activity)): ?>
                                <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($row['title']); ?></h6>
                                        <small class="text-muted">
                                            <?php echo date("d M Y", strtotime($row['created_at'])); ?>
                                        </small>
                                    </div>
                                    <?php if ($row['status'] == 'Pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif ($row['status'] == 'Verified'): ?>
                                        <span class="badge bg-success">Verified</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Rejected</span>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 border rounded-3 bg-light">
                            <i class="bi bi-clipboard2-check fs-1 text-muted"></i>
                            <h6 class="mt-3 mb-1">No recent activity yet</h6>
                            <p class="text-muted mb-0">Achievement updates will appear here as they are submitted.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body">
                    <h4 class="fw-semibold mb-3">Quick Actions</h4>
                    <div class="d-grid gap-2">
                        <a href="students.php" class="btn btn-primary rounded-pill">
                            <i class="bi bi-people me-2"></i> Manage Students
                        </a>
                        <a href="teachers.php" class="btn btn-success rounded-pill">
                            <i class="bi bi-person-badge me-2"></i> Manage Teachers
                        </a>
                        <a href="departments.php" class="btn btn-info rounded-pill text-white">
                            <i class="bi bi-building me-2"></i> Manage Departments
                        </a>
                        <a href="categories.php" class="btn btn-warning rounded-pill text-dark">
                            <i class="bi bi-tags me-2"></i> Manage Categories
                        </a>
                        <a href="reports.php" class="btn btn-secondary rounded-pill">
                            <i class="bi bi-bar-chart-line me-2"></i> View Reports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

</div>

<?php

include("admin_footer.php");

?>