<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

    <div class="container">

        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>">

            <i class="bi bi-mortarboard-fill"></i>

            Student Achievement Tracking System

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link active" href="#home">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#features">
                        Features
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contact">
                        Contact
                    </a>
                </li>

                <?php if(isset($_SESSION['student_id'])) { ?>

                    <li class="nav-item ms-3">

                        <a class="btn btn-light btn-sm"
                           href="<?= BASE_URL ?>student/dashboard.php">

                            <i class="bi bi-speedometer2"></i>

                            Dashboard

                        </a>

                    </li>

                    <li class="nav-item ms-2">

                        <a class="btn btn-warning btn-sm"
                           href="<?= BASE_URL ?>auth/logout.php">

                            <i class="bi bi-box-arrow-right"></i>

                            Logout

                        </a>

                    </li>

                <?php } else { ?>

                    <li class="nav-item ms-3">

                        <a class="btn btn-outline-light btn-sm"
                           href="<?= BASE_URL ?>auth/login.php">

                            <i class="bi bi-person"></i>

                            Student Login

                        </a>

                    </li>

                    <li class="nav-item ms-2">

                        <a class="btn btn-outline-warning btn-sm"
                           href="<?= BASE_URL ?>auth/teacher_login.php">

                            <i class="bi bi-person-workspace"></i>

                            Teacher Login

                        </a>

                    </li>

                    <li class="nav-item ms-2">

                        <a class="btn btn-light btn-sm"
                           href="<?= BASE_URL ?>auth/register.php">

                            <i class="bi bi-person-plus-fill"></i>

                            Register

                        </a>

                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>

</nav>