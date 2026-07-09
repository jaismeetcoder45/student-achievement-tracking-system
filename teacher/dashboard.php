<?php

session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../auth/teacher_login.php");
    exit();
}

include("../config/database.php");
include("teacher_header.php");

$teacher_id = $_SESSION['teacher_id'];

/* ---------------- Dashboard Counts ---------------- */

// Pending
$query = "SELECT COUNT(*) AS total FROM achievements WHERE status='Pending'";
$result = mysqli_query($conn, $query);
$pending = mysqli_fetch_assoc($result)['total'];

// Verified
$query = "SELECT COUNT(*) AS total FROM achievements WHERE status='Verified'";
$result = mysqli_query($conn, $query);
$verified = mysqli_fetch_assoc($result)['total'];

// Rejected
$query = "SELECT COUNT(*) AS total FROM achievements WHERE status='Rejected'";
$result = mysqli_query($conn, $query);
$rejected = mysqli_fetch_assoc($result)['total'];

// Total
$query = "SELECT COUNT(*) AS total FROM achievements";
$result = mysqli_query($conn, $query);
$total = mysqli_fetch_assoc($result)['total'];

/* ---------------- Pending Achievements ---------------- */

$query = "SELECT
            achievements.*,
            students.full_name,
            achievement_categories.category_name
          FROM achievements
          INNER JOIN students
          ON achievements.student_id = students.student_id
          INNER JOIN achievement_categories
          ON achievements.category_id = achievement_categories.category_id
          WHERE achievements.status='Pending'
          ORDER BY achievements.created_at DESC";

$result = mysqli_query($conn, $query);

?>

<div class="d-flex">

<?php include("teacher_sidebar.php"); ?>

<div class="container-fluid p-4 bg-light">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                Welcome back, <?php echo htmlspecialchars($_SESSION['teacher_name']); ?> 👋
            </h2>
            <p class="text-muted mb-0">
                Manage and review student achievements with a clearer overview of current activity.
            </p>
        </div>
        <div class="badge bg-primary rounded-pill px-3 py-2 mt-3 mt-md-0">
            <i class="bi bi-calendar3 me-2"></i>
            <?php echo date("F j, Y"); ?>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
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

        <div class="col-md-4">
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

        <div class="col-md-4">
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
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-semibold mb-0">Pending Achievements</h4>
                        <span class="badge bg-primary-subtle text-primary">Needs Review</span>
                    </div>

                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Achievement</th>
                                        <th>Category</th>
                                        <th>Date</th>
                                        <th>Certificate</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                                            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                                            <td><?php echo date("d M Y", strtotime($row['achievement_date'])); ?></td>
                                            <td>
                                                <a href="../uploads/certificates/<?php echo $row['certificate']; ?>" target="_blank" class="btn btn-sm btn-primary">
                                                    View
                                                </a>
                                            </td>
                                            <td>
                                                <a href="process/verify_achievement.php?id=<?php echo $row['achievement_id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Verify this achievement?');">
                                                    Verify
                                                </a>
                                                <a href="reject_achievement.php?id=<?php echo $row['achievement_id']; ?>" class="btn btn-danger btn-sm">
                                                    Reject
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success mb-0">
                            No pending achievements.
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
                        <a href="pending_achievements.php" class="btn btn-primary rounded-pill">
                            <i class="bi bi-hourglass-split me-2"></i> View Pending
                        </a>
                        <a href="verified_achievements.php" class="btn btn-success rounded-pill">
                            <i class="bi bi-patch-check-fill me-2"></i> View Verified
                        </a>
                        <a href="rejected_achievements.php" class="btn btn-danger rounded-pill">
                            <i class="bi bi-x-circle-fill me-2"></i> View Rejected
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

</div>

<?php

include("teacher_footer.php");

?>