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
    <title>Register - Native</title>
    <?php include 'bootstrapCss.php'; ?>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">

                <h3 class="text-center mb-4">
                    <i class="bi bi-person-plus-fill"></i> Register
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
                    <input type="hidden" name="action" value="register">

                    <!-- NAME -->
                    <div class="mb-3">
                        <label for="name" class="form-label">User Name</label>
                        <input 
                            class="form-control" 
                            type="text" 
                            name="name" 
                            id="name" 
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

                    <!-- CONFIRM PASSWORD -->
                    <div class="mb-3">
                        <label class="form-label" for="confirm_password">
                            Confirm Password
                        </label>
                        <input 
                            class="form-control" 
                            type="password" 
                            name="confirm_password" 
                            id="confirm_password" 
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-person-check-fill"></i> Register
                    </button>
                </form>

                <hr>
                <p class="text-center mb-0">
                    Already have account?
                    <a href="login.php">Login here</a>
                </p>

            </div>
        </div>
    </div>
</div>

<?php include 'bootstrapJs.php'; ?>
</body>
</html>