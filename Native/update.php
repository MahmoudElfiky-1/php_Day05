<?php
include 'connection.php';
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$id   = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: allUsers.php?error=Student not found");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student - Native</title>
    <?php include 'bootstrapCss.php'; ?>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">

                <h3 class="mb-4">
                    <i class="bi bi-pencil-square"></i> Update Student
                    <span class="badge bg-dark ms-1">Native</span>
                </h3>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="server.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id"
                           value="<?php echo $student['id']; ?>">

                    <!-- NAME -->
                    <div class="mb-3">
                        <label for="name" class="form-label">User Name</label>
                        <input
                            class="form-control"
                            type="text"
                            name="name"
                            id="name"
                            value="<?php echo htmlspecialchars($student['name']); ?>"
                            required
                        >
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label class="form-label" for="email">User Email</label>
                        <input
                            class="form-control"
                            type="email"
                            name="email"
                            id="email"
                            value="<?php echo htmlspecialchars($student['email']); ?>"
                            required
                        >
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning flex-grow-1">
                            <i class="bi bi-save-fill"></i> Save Changes
                        </button>
                        <a href="allUsers.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include 'bootstrapJs.php'; ?>
</body>
</html>