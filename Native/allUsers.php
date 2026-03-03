<?php
include 'connection.php';
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM students ORDER BY id ASC");
$stmt->execute();
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Students - Native</title>
    <?php include 'bootstrapCss.php'; ?>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <div class="card p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">
                <i class="bi bi-people-fill"></i> All Students
                <span class="badge bg-dark ms-1">Native</span>
            </h3>
            <span class="badge bg-secondary fs-6">
                Total: <?php echo count($students); ?>
            </span>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i>
                <?php echo htmlspecialchars($_GET['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <?php echo htmlspecialchars($_GET['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>ID</th>
                        <th><i class="bi bi-person"></i> Name</th>
                        <th><i class="bi bi-envelope"></i> Email</th>
                        <th><i class="bi bi-gear"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $index => $student): ?>
                    <tr class="<?php echo $student['id'] == $_SESSION['student_id'] ? 'table-info' : ''; ?>">
                        <td><?php echo $index + 1; ?></td>
                        <td>
                            <span class="badge bg-secondary">
                                #<?php echo $student['id']; ?>
                            </span>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($student['name']); ?>
                            <?php if ($student['id'] == $_SESSION['student_id']): ?>
                                <span class="badge bg-info ms-1">You</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                        <td>
                            <a href="update.php?id=<?php echo $student['id']; ?>"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <a href="server.php?action=delete&id=<?php echo $student['id']; ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this student?')">
                                <i class="bi bi-trash-fill"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php include 'bootstrapJs.php'; ?>
</body>
</html>