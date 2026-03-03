<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'User.php';

// GET STUDENT DATA USING OOP
$userObj = new User();
$student = $userObj->getStudentById((int)$_SESSION['student_id']);

if (!$student) {
    header("Location: login.php");
    exit();
}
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
        <div class="col-md-6">

            <!-- SUCCESS -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill"></i>
                    <?php echo htmlspecialchars($_GET['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- ERROR -->
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <?php echo htmlspecialchars($_GET['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- PROFILE CARD -->
            <div class="card p-4 text-center">

                <!-- AVATAR -->
                <div class="mb-3">
                    <i class="bi bi-person-circle text-oop"
                       style="font-size: 6rem;"></i>
                </div>

                <!-- NAME -->
                <h3 class="fw-bold">
                    <?php echo htmlspecialchars($student['name']); ?>
                </h3>

                <!-- EMAIL -->
                <p class="text-muted">
                    <i class="bi bi-envelope-fill"></i>
                    <?php echo htmlspecialchars($student['email']); ?>
                </p>

                <!-- ID -->
                <p class="text-muted">
                    <i class="bi bi-hash"></i> Student ID:
                    <strong>#<?php echo $student['id']; ?></strong>
                </p>

                <hr>

                <!-- INFO TABLE -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered text-start">
                        <tr>
                            <th class="bg-light" width="40%">
                                <i class="bi bi-person-fill"></i> Name
                            </th>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">
                                <i class="bi bi-envelope-fill"></i> Email
                            </th>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">
                                <i class="bi bi-hash"></i> ID
                            </th>
                            <td>#<?php echo $student['id']; ?></td>
                        </tr>
                    </table>
                </div>

                <!-- OOP BADGE -->
                <div class="alert alert-info mb-4">
                    <i class="bi bi-shield-check-fill"></i>
                    Protected by
                    <strong>Singleton + PDO Prepared Statements</strong>
                </div>

                <!-- BUTTONS -->
                <div class="d-flex gap-2 justify-content-center">
                    <a href="update.php?id=<?php echo $student['id']; ?>"
                       class="btn btn-oop">
                        <i class="bi bi-pencil-fill"></i> Edit Profile
                    </a>
                    <a href="server.php?action=delete&id=<?php echo $student['id']; ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Delete your account permanently?')">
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