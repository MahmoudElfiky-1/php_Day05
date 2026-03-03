<?php
session_start();
if (isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Native</title>
    <?php include 'bootstrapCss.php'; ?>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">

                <h3 class="text-center mb-4">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                    <span class="badge bg-dark ms-1">Native</span>
                </h3>

                <!-- ERROR -->
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <?php echo htmlspecialchars($_GET['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- SUCCESS -->
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle-fill"></i>
                        <?php echo htmlspecialchars($_GET['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="server.php" method="POST">
                    <input type="hidden" name="action" value="login">

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label class="form-label" for="email">User Email</label>
                        <input 
                            class="form-control" 
                            type="email" 
                            name="email" 
                            id="email" 
                            required
                        >
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label class="form-label" for="password">User Password</label>
                        <input 
                            class="form-control" 
                            type="password" 
                            name="password" 
                            id="password" 
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                </form>

                <hr>
                <p class="text-center mb-0">
                    No account?
                    <a href="register.php">Register here</a>
                </p>

            </div>
        </div>
    </div>
</div>

<?php include 'bootstrapJs.php'; ?>
</body>
</html>