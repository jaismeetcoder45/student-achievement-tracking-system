<?php

include(__DIR__ . "/../config/database.php");

$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"))['total'];
$total_teachers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM teachers"))['total'];
$total_achievements = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM achievements"))['total'];
$total_departments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM departments"))['total'];

?>

<section class="py-5 bg-light">

    <div class="container">

        <div class="row text-center">

            <div class="col-md-3 mb-4">

                <div class="card shadow border-0 p-4">

                    <i class="bi bi-people-fill display-4 text-primary"></i>

                    <h2 class="mt-3"><?php echo htmlspecialchars($total_students); ?></h2>

                    <p>Total Students</p>

                </div>

            </div>

            <div class="col-md-3 mb-4">

                <div class="card shadow border-0 p-4">

                    <i class="bi bi-trophy-fill display-4 text-warning"></i>

                    <h2 class="mt-3"><?php echo htmlspecialchars($total_achievements); ?></h2>

                    <p>Achievements</p>

                </div>

            </div>

            <div class="col-md-3 mb-4">

                <div class="card shadow border-0 p-4">

                    <i class="bi bi-person-workspace display-4 text-success"></i>

                    <h2 class="mt-3"><?php echo htmlspecialchars($total_teachers); ?></h2>

                    <p>Teachers</p>

                </div>

            </div>

            <div class="col-md-3 mb-4">

                <div class="card shadow border-0 p-4">

                    <i class="bi bi-building display-4 text-danger"></i>

                    <h2 class="mt-3"><?php echo htmlspecialchars($total_departments); ?></h2>

                    <p>Departments</p>

                </div>

            </div>

        </div>

    </div>

</section>
