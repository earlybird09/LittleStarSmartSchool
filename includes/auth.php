<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

function checkRole($role) {
    if (!isLoggedIn()) {
        header("Location: /swastik/login.php");
        exit;
    }
    if ($_SESSION['role'] !== $role) {
        if ($_SESSION['role'] === 'admin') header("Location: /swastik/admin/");
        elseif ($_SESSION['role'] === 'teacher') header("Location: /swastik/teacher/");
        elseif ($_SESSION['role'] === 'student') header("Location: /swastik/student/");
        else {
            header("Location: /swastik/login.php");
        }
        exit;
    }
}

function sanitizeInput($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}
?>
