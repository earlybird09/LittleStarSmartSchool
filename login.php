<?php
require 'includes/db.php';
require 'includes/auth.php';

if (isLoggedIn()) {
    if ($_SESSION['role'] === 'admin') header("Location: admin/");
    elseif ($_SESSION['role'] === 'teacher') header("Location: teacher/");
    elseif ($_SESSION['role'] === 'student') header("Location: student/");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];
    $role = sanitizeInput($_POST['role']);

    if ($role == 'admin') {
        $stmt = $conn->prepare("SELECT id, password, name FROM admins WHERE username = ?");
    } elseif ($role == 'teacher') {
        $stmt = $conn->prepare("SELECT id, password, name FROM teachers WHERE username = ?");
    } else {
        $stmt = $conn->prepare("SELECT id, password, name FROM students WHERE username = ?");
    }
    
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $role;
            $_SESSION['name'] = $row['name'];
            
            if ($role == 'admin') header("Location: admin/");
            elseif ($role == 'teacher') header("Location: teacher/");
            else header("Location: student/");
            exit;
        } else {
            $error = "Invalid Password!";
        }
    } else {
        $error = "User Not Found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Little Star Smart School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #5856D6 0%, #6B63D6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
        }
        .login-header {
            background: #fff;
            padding: 30px 20px;
            text-align: center;
            border-bottom: 2px solid #f0f0f0;
        }
        .login-header img {
            width: 80px;
            margin-bottom: 10px;
        }
        .login-body {
            padding: 40px 30px;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(88, 86, 214, 0.25);
            border-color: #6B63D6;
        }
        .btn-primary {
            background-color: #6B63D6;
            border-color: #6B63D6;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-primary:hover {
            background-color: #5856D6;
            border-color: #5856D6;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 d-flex justify-content-center">
            <div class="login-card">
                <div class="login-header">
                    <i class="fas fa-graduation-cap fa-4x text-primary mb-3" style="color: #5856D6 !important;"></i>
                    <h3 class="mb-0 fw-bold" style="color: #5856D6;">Little Star Smart School</h3>
                    <p class="text-muted mb-0">Management System</p>
                </div>
                <div class="login-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger shadow-sm"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
                    <?php endif; ?>
                    
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Login As</label>
                            <select name="role" class="form-select" required>
                                <option value="admin">Admin (Principal)</option>
                                <option value="teacher">Teacher</option>
                                <option value="student">Student</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                            </div>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100"><i class="fas fa-sign-in-alt me-2"></i> Login Securely</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
