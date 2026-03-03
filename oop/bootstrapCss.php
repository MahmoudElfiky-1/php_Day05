<?php if (isset($_SESSION['student_id'])): ?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-oop mb-4">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <i class="bi bi-mortarboard-fill"></i> ITI_46 OOP
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="bi bi-house-fill"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="allUsers.php">
                        <i class="bi bi-people-fill"></i> All Students
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="profile.php">
                        <i class="bi bi-person-circle"></i> Profile
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <span class="nav-link text-white">
                        <i class="bi bi-person-fill"></i>
                        <?php echo htmlspecialchars($_SESSION['student_name']); ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning" href="server.php?action=logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

    </div>
</nav>
<?php endif; ?>