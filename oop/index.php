<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - OOP</title>
    <?php include 'bootstrapCss.php'; ?>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <div class="card p-4 mb-4">
        <h2>
            <i class="bi bi-speedometer2 text-oop"></i> Dashboard
            <span class="badge-oop ms-2">OOP</span>
        </h2>
        <p class="text-muted mb-0">
            Welcome, <strong><?php echo htmlspecialchars($_SESSION['student_name']); ?></strong>! 👋
        </p>
        <p class="text-muted">
            <i class="bi bi-envelope"></i>
            <?php echo htmlspecialchars($_SESSION['student_email']); ?>
        </p>
    </div>

    <div class="alert alert-info">
        <i class="bi bi-shield-check-fill"></i>
        <strong>OOP:</strong> Singleton Pattern + PDO Prepared Statements
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <i class="bi bi-people-fill text-oop" style="font-size:3rem;"></i>
                <h5 class="mt-3">All Students</h5>
                <p class="text-muted">View & manage all students</p>
                <a href="allUsers.php" class="btn btn-oop mt-auto">
                    <i class="bi bi-arrow-right-circle"></i> View All
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <i class="bi bi-person-circle text-oop" style="font-size:3rem;"></i>
                <h5 class="mt-3">My Profile</h5>
                <p class="text-muted">View your profile details</p>
                <a href="profile.php" class="btn btn-oop mt-auto">
                    <i class="bi bi-arrow-right-circle"></i> View Profile
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <i class="bi bi-pencil-square text-oop" style="font-size:3rem;"></i>
                <h5 class="mt-3">Edit Profile</h5>
                <p class="text-muted">Update your information</p>
                <a href="update.php?id=<?php echo $_SESSION['student_id']; ?>"
                   class="btn btn-oop mt-auto">
                    <i class="bi bi-arrow-right-circle"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'bootstrapJs.php'; ?>
</body>
</html>