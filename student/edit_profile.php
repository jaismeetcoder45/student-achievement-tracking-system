<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");

// Get logged-in student data
$student_id = $_SESSION['student_id'];

$query = "SELECT * FROM students WHERE student_id = ?";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $student_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$student = mysqli_fetch_assoc($result);

include("../includes/dashboard/dashboard_header.php");

?>

<div class="d-flex">

    <?php include("../includes/dashboard/sidebar.php"); ?>

    <div class="container-fluid p-4">

        <h2 class="mb-4">
            Edit Profile
        </h2>

        <div class="card shadow border-0">

            <div class="card-body">

                <form action="process/update_profile.php" method="POST">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="full_name"
                                class="form-control"
                                value="<?php echo htmlspecialchars($student['full_name']); ?>"
                                required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Phone Number
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                value="<?php echo htmlspecialchars($student['phone']); ?>">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Gender
                            </label>

                            <select
                                name="gender"
                                class="form-select">

                                <option value="Male"
                                    <?php if($student['gender']=="Male") echo "selected"; ?>>
                                    Male
                                </option>

                                <option value="Female"
                                    <?php if($student['gender']=="Female") echo "selected"; ?>>
                                    Female
                                </option>

                                <option value="Other"
                                    <?php if($student['gender']=="Other") echo "selected"; ?>>
                                    Other
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Semester
                            </label>

                            <select
                                name="semester"
                                class="form-select">

                                <?php
                                for($i=1;$i<=8;$i++){
                                ?>

                                    <option
                                        value="<?php echo $i; ?>"
                                        <?php if($student['semester']==$i) echo "selected"; ?>>

                                        Semester <?php echo $i; ?>

                                    </option>

                                <?php
                                }
                                ?>

                            </select>

                        </div>

                    </div>

                    <button
                        type="submit"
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