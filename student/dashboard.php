<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");
include("../includes/dashboard/dashboard_header.php");

$student_id = $_SESSION['student_id'];

// Total Achievements
$query = "SELECT COUNT(*) AS total FROM achievements WHERE student_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$total = mysqli_fetch_assoc($result)['total'];

// Verified
$query = "SELECT COUNT(*) AS verified FROM achievements WHERE student_id = ? AND status='Verified'";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$verified = mysqli_fetch_assoc($result)['verified'];

// Pending
$query = "SELECT COUNT(*) AS pending FROM achievements WHERE student_id = ? AND status='Pending'";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pending = mysqli_fetch_assoc($result)['pending'];

// Rejected
$query = "SELECT COUNT(*) AS rejected FROM achievements WHERE student_id = ? AND status='Rejected'";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$rejected = mysqli_fetch_assoc($result)['rejected'];

// Recent Achievements
$query = "SELECT title, status
          FROM achievements
          WHERE student_id = ?
          ORDER BY created_at DESC
          LIMIT 5";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$recent = mysqli_stmt_get_result($stmt);

?>

<div class="d-flex">

<?php include("../includes/dashboard/sidebar.php"); ?>

<div class="container-fluid p-4 bg-light">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?> 👋
            </h2>
            <p class="text-muted mb-0">
                Here is a clear overview of your achievements and progress at a glance.
            </p>
        </div>
        <div class="badge bg-primary rounded-pill px-3 py-2 mt-3 mt-md-0">
            <i class="bi bi-calendar3 me-2"></i>
            <?php echo date("F j, Y"); ?>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Achievements</p>
                        <h3 class="fw-bold mb-0"><?php echo $total; ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-trophy-fill fs-3 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Verified</p>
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
                        <p class="text-muted mb-2">Pending</p>
                        <h3 class="fw-bold mb-0"><?php echo $pending; ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-hourglass-split fs-3 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Rejected</p>
                        <h3 class="fw-bold mb-0"><?php echo $rejected; ?></h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-x-circle-fill fs-3 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-semibold mb-0">Recent Activity</h4>
                        <a href="achievements.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>

                    <?php if (mysqli_num_rows($recent) > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php while ($row = mysqli_fetch_assoc($recent)): ?>
                                <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($row['title']); ?></h6>
                                        <small class="text-muted">Updated recently</small>
                                    </div>
                                    <?php if ($row['status'] == "Pending") { ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php } elseif ($row['status'] == "Verified") { ?>
                                        <span class="badge bg-success">Verified</span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger">Rejected</span>
                                    <?php } ?>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-light border-0 mb-0">
                            No achievements yet.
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
                        <a href="add_achievement.php" class="btn btn-primary rounded-pill">
                            <i class="bi bi-plus-circle me-2"></i> Add Achievement
                        </a>
                        <a href="achievements.php" class="btn btn-success rounded-pill">
                            <i class="bi bi-list-ul me-2"></i> View Achievements
                        </a>
                        <a href="edit_profile.php" class="btn btn-warning rounded-pill text-dark">
                            <i class="bi bi-person-gear me-2"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

</div>

<?php
include("../includes/dashboard/dashboard_footer.php");
?>