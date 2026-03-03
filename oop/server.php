<?php
session_start();
require_once 'User.php';

$action  = $_POST['action'] ?? $_GET['action'] ?? '';
$userObj = new User();

switch ($action) {

    // ============ REGISTER ============
    case 'register':
        $name            = trim($_POST['name']            ?? '');
        $email           = trim($_POST['email']           ?? '');
        $password        = trim($_POST['password']        ?? '');
        $confirmPassword = trim($_POST['confirm_password']?? '');

        if ($password !== $confirmPassword) {
            header("Location: register.php?error=Passwords do not match");
            exit();
        }

        $result = $userObj->register($name, $email, $password);

        if ($result['success']) {
            header("Location: login.php?success=" . urlencode($result['message']));
        } else {
            header("Location: register.php?error=" . urlencode($result['message']));
        }
        exit();

    // ============ LOGIN ============
    case 'login':
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        $result = $userObj->login($email, $password);

        if ($result['success']) {
            $_SESSION['student_id']    = $result['student']['id'];
            $_SESSION['student_name']  = $result['student']['name'];
            $_SESSION['student_email'] = $result['student']['email'];
            header("Location: index.php");
        } else {
            header("Location: login.php?error=" . urlencode($result['message']));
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

        $result = $userObj->update($id, $name, $email);

        if ($result['success']) {
            if ($_SESSION['student_id'] == $id) {
                $_SESSION['student_name']  = $name;
                $_SESSION['student_email'] = $email;
            }
            header("Location: allUsers.php?success=" . urlencode($result['message']));
        } else {
            header("Location: update.php?id=$id&error=" . urlencode($result['message']));
        }
        exit();

    // ============ DELETE ============
    case 'delete':
        if (!isset($_SESSION['student_id'])) {
            header("Location: login.php");
            exit();
        }

        $id     = (int)($_GET['id'] ?? 0);
        $result = $userObj->delete($id);

        if ($result['success']) {
            if ($_SESSION['student_id'] == $id) {
                session_destroy();
                header("Location: login.php?success=Account deleted successfully");
            } else {
                header("Location: allUsers.php?success=" . urlencode($result['message']));
            }
        } else {
            header("Location: allUsers.php?error=" . urlencode($result['message']));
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