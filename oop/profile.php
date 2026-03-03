<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'User.php';

$userObj = new User();
$student = $userObj->getStudentById((int)$_SESSION['student_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - OOP</title>
    <?php include 'bootstrapCss.php'; ?>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4 text-center">

                <i class="bi bi-person-circle text-oop" style="font-size:6rem;"></i>

                <h3 class="mt-3">
                    <?php echo htmlspecialchars($student['name']); ?>
                </h3>

                <p class="text-muted">
                    <i class="bi bi-envelope-fill"></i>
                    <?php echo htmlspecialchars($student['email']); ?>
                </p>

                <p class="text-muted">
                    <i class="bi bi-hash"></i> Student ID:
                    <strong>#<?php echo $student['id']; ?></strong>
                </p>

                <div class="alert alert-info">
                    <i class="bi bi-shield-check-fill"></i>
                    Protected by <strong>Singleton + PDO Prepared Statements</strong>
                </div>

                <div class="d-flex gap-2 justify-content-center">
                    <a href="update.php?id=<?php echo $student['id']; ?>"
                       class="btn btn-oop">
                        <i class="bi bi-pencil-fill"></i> Edit Profile
                    </a>
                    <a href="server.php?action=delete&id=<?php echo $student['id']; ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Delete account permanently?')">
                        <i class="bi bi-trash-fill"></i> Delete Account
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'bootstrapJs.php'; ?>
</body>
</html>