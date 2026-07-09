<div class="bg-dark text-white p-3 vh-100" style="width:250px;">

    <div class="text-center mb-4">

        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name']); ?>&background=0D6EFD&color=fff&size=100"
             class="rounded-circle mb-3"
             alt="Profile">

        <h5>

            <?php echo htmlspecialchars($_SESSION['full_name']); ?>

        </h5>

        <small>

            Student

        </small>

    </div>

    <ul class="nav flex-column">

        <li class="nav-item mb-2">

            <a class="nav-link text-white"
               href="<?= BASE_URL ?>student/dashboard.php">

                <i class="bi bi-speedometer2"></i>

                Dashboard

            </a>

        </li>

        <li class="nav-item mb-2">

            <a class="nav-link text-white"
               href="<?= BASE_URL ?>student/profile.php">

                <i class="bi bi-person-circle"></i>

                Profile

            </a>

        </li>

        <li class="nav-item mb-2">

            <a class="nav-link text-white"
               href="<?= BASE_URL ?>student/achievements.php">

                <i class="bi bi-trophy"></i>

                Achievements

            </a>

        </li>

        <li class="nav-item mb-2">

            <a class="nav-link text-white"
               href="<?= BASE_URL ?>student/notifications.php">

                <i class="bi bi-bell"></i>

                Notifications

            </a>

        </li>

        <li class="nav-item mt-4">

            <a class="nav-link text-warning"
               href="<?= BASE_URL ?>auth/logout.php">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </a>

        </li>

    </ul>

</div>