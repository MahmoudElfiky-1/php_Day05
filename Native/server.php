<?php
include 'connection.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // ============ REGISTER ============
    case 'register':
        $name            = trim($_POST['name']            ?? '');
        $email           = trim($_POST['email']           ?? '');
        $password        = trim($_POST['password']        ?? '');
        $confirmPassword = trim($_POST['confirm_password']?? '');

        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            header("Location: register.php?error=All fields are required");
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: register.php?error=Invalid email format");
            exit();
        }

        if ($password !== $confirmPassword) {
            header("Location: register.php?error=Passwords do not match");
            exit();
        }

        if (strlen($password) < 6) {
            header("Location: register.php?error=Password must be at least 6 characters");
            exit();
        }

        // Check email already exists
        $check = $conn->prepare("SELECT id FROM students WHERE email = :email");
        $check->execute([':email' => $email]);

        if ($check->rowCount() > 0) {
            header("Location: register.php?error=Email already registered");
            exit();
        }

        // Insert student
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO students (name, email, password) 
             VALUES (:name, :email, :password)"
        );
        $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => $hashedPassword
        ]);

        if ($stmt->rowCount() > 0) {
            header("Location: login.php?success=Registered successfully! Login now.");
        } else {
            header("Location: register.php?error=Registration failed");
        }
        exit();

    // ============ LOGIN ============
    case 'login':
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            header("Location: login.php?error=All fields are required");
            exit();
        }

        $stmt = $conn->prepare("SELECT * FROM students WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $student = $stmt->fetch();

        if ($student && password_verify($password, $student['password'])) {
            $_SESSION['student_id']    = $student['id'];
            $_SESSION['student_name']  = $student['name'];
            $_SESSION['student_email'] = $student['email'];
            header("Location: index.php");
        } else {
            header("Location: login.php?error=Invalid email or password");
        }
        exit();

    // ============ UPDATE ============
    case 'update':
        if (!isset($_SESSION['student_id'])) {
            header("Location: login.php");
            exit();
        }

        $id    = (int)($_POST['id']    ?? 0);
        $name  = trim($_POST['name']   ?? '');
        $email = trim($_POST['email']  ?? '');

        if (empty($name) || empty($email)) {
            header("Location: update.php?id=$id&error=All fields are required");
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: update.php?id=$id&error=Invalid email format");
            exit();
        }

        // Check email not used by another student
        $check = $conn->prepare(
            "SELECT id FROM students WHERE email = :email AND id != :id"
        );
        $check->execute([':email' => $email, ':id' => $id]);

        if ($check->rowCount() > 0) {
            header("Location: update.php?id=$id&error=Email already in use");
            exit();
        }

        $stmt = $conn->prepare(
            "UPDATE students 
             SET name = :name, email = :email 
             WHERE id = :id"
        );
        $stmt->execute([
            ':name'  => $name,
            ':email' => $email,
            ':id'    => $id
        ]);

        // Update session if own profile
        if ($_SESSION['student_id'] == $id) {
            $_SESSION['student_name']  = $name;
            $_SESSION['student_email'] = $email;
        }

        header("Location: allUsers.php?success=Student updated successfully");
        exit();

    // ============ DELETE ============
    case 'delete':
        if (!isset($_SESSION['student_id'])) {
            header("Location: login.php");
            exit();
        }

        $id = (int)($_GET['id'] ?? 0);

        $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);

        if ($_SESSION['student_id'] == $id) {
            session_destroy();
            header("Location: login.php?success=Account deleted successfully");
        } else {
            header("Location: allUsers.php?success=Student deleted successfully");
        }
        exit();

    // ============ LOGOUT ============
    case 'logout':
        session_destroy();
        header("Location: login.php?success=Logged out successfully");
        exit();

    default:
        header("Location: login.php");
        exit();
}
?>