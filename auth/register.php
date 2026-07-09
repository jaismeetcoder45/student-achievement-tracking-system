<?php
include("../config/database.php");
include("../includes/header.php");
?>

<div class="container my-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white text-center">

                    <h3>Student Registration</h3>

                </div>

                <div class="card-body">

                    <form action="process/register_process.php" method="POST">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Full Name</label>

                                <input type="text"
                                       name="full_name"
                                       class="form-control"
                                       required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Roll Number</label>

                                <input type="text"
                                       name="roll_number"
                                       class="form-control"
                                       required>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Email</label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Phone Number</label>

                            <input type="text"
                                   name="phone"
                                   class="form-control">

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Gender</label>

                                <select name="gender"
                                        class="form-select"
                                        required>

                                    <option value="">Choose...</option>

                                    <option>Male</option>

                                    <option>Female</option>

                                    <option>Other</option>

                                </select>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Semester</label>

                                <select name="semester"
                                        class="form-select"
                                        required>

                                    <option value="">Choose...</option>

                                    <?php
                                    for($i=1;$i<=8;$i++){
                                        echo "<option>$i</option>";
                                    }
                                    ?>

                                </select>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Department</label>

                            <select class="form-select" name="department_id" required>

                                <option value="">Select Department</option>

                                <?php

                                $query = "SELECT * FROM departments ORDER BY department_name";

                                $result = mysqli_query($conn, $query);

                                while($row = mysqli_fetch_assoc($result))
                                {
                                ?>

                                    <option value="<?php echo $row['department_id']; ?>">

                                        <?php echo $row['department_name']; ?>

                                    </option>

                                <?php
                                }
                                ?>

                            </select>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label>Password</label>

                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Confirm Password</label>

                                <input type="password"
                                       name="confirm_password"
                                       class="form-control"
                                       required>

                            </div>

                        </div>

                        <button class="btn btn-primary w-100">

                            Register

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php
include("../includes/footer.php");
?>