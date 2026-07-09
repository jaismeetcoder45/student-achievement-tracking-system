<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");
include("../includes/dashboard/dashboard_header.php");

$student_id = $_SESSION['student_id'];

$search = "";
$category = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if (isset($_GET['category'])) {
    $category = trim($_GET['category']);
}

$query = "SELECT
            achievements.*,
            achievement_categories.category_name
          FROM achievements
          INNER JOIN achievement_categories
          ON achievements.category_id = achievement_categories.category_id
          WHERE achievements.student_id = ?
          AND achievements.title LIKE ?
          AND achievement_categories.category_name LIKE ?
          ORDER BY achievements.created_at DESC";

$stmt = mysqli_prepare($conn, $query);

$search_term = "%" . $search . "%";
$category_term = "%" . $category . "%";

mysqli_stmt_bind_param(
    $stmt,
    "iss",
    $student_id,
    $search_term,
    $category_term
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<div class="d-flex">

    <?php include("../includes/dashboard/sidebar.php"); ?>

    <div class="container-fluid p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>My Achievements</h2>

            <a href="add_achievement.php" class="btn btn-primary">
                + Add Achievement
            </a>

        </div>

        <?php
        if (isset($_SESSION['success'])) {
        ?>

            <div class="alert alert-success alert-dismissible fade show">

                <?php
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

        <?php
        }
        ?>

        <form method="GET" class="row g-3 mb-4">

    <div class="col-md-5">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Search achievement..."
            value="<?php echo htmlspecialchars($search); ?>">

    </div>

    <div class="col-md-5">

        <select
            name="category"
            class="form-select">

            <option value="">All Categories</option>

            <?php

            $category_query = "SELECT * FROM achievement_categories ORDER BY category_name";

            $category_result = mysqli_query($conn, $category_query);

            while($cat = mysqli_fetch_assoc($category_result)){

            ?>

            <option
                value="<?php echo $cat['category_name']; ?>"
                <?php if($category == $cat['category_name']) echo "selected"; ?>>

                <?php echo htmlspecialchars($cat['category_name']); ?>

            </option>

            <?php } ?>

        </select>

    </div>

    <div class="col-md-2">

        <button class="btn btn-success w-100">

            Search

        </button>

    </div>

</form>

        <div class="card shadow border-0">

            <div class="card-body">

                <?php if(mysqli_num_rows($result) > 0){ ?>

                    <table class="table table-hover">

                        <thead class="table-dark">

                            <tr>

                                <th>Title</th>
                                <th>Category</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Certificate</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php while($row = mysqli_fetch_assoc($result)){ ?>

                            <tr>

                                <td><?php echo htmlspecialchars($row['title']); ?></td>

                                <td><?php echo htmlspecialchars($row['category_name']); ?></td>

                                <td><?php echo date("d M Y", strtotime($row['achievement_date'])); ?></td>

                                <td>

                                    <?php

                                    if($row['status']=="Pending"){

                                        echo '<span class="badge bg-warning text-dark">Pending</span>';

                                    }elseif($row['status']=="Verified"){

                                        echo '<span class="badge bg-success">Verified</span>';

                                    }else{

                                        echo '<span class="badge bg-danger">Rejected</span>';

                                    }

                                    ?>

                                </td>

                                <td>

                                    <a href="../uploads/certificates/<?php echo $row['certificate']; ?>"
                                       target="_blank"
                                       class="btn btn-sm btn-primary">

                                        View

                                    </a>

                                </td>

                                <td>

                                    <a href="edit_achievement.php?id=<?php echo $row['achievement_id']; ?>"
                                       class="btn btn-sm btn-warning">

                                        Edit

                                    </a>

                                    <a href="process/delete_achievement.php?id=<?php echo $row['achievement_id']; ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this achievement?');">

                                        Delete

                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                <?php } else { ?>

                    <div class="alert alert-info">

                        No achievements found.

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

<?php

include("../includes/dashboard/dashboard_footer.php");

?>