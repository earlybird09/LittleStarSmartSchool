<?php
require '../includes/db.php';
require '../includes/auth.php';

checkRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Little Star Smart School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --sidebar-bg: #5856D6;
            --sidebar-color: #fff;
            --sidebar-hover: #6B63D6;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
        }
        .wrapper {
            display: flex;
            width: 100%;
            height: 100vh;
        }
        #sidebar {
            width: 250px;
            background: var(--sidebar-bg);
            color: var(--sidebar-color);
            transition: all 0.3s;
            position: fixed;
            height: 100%;
            overflow-y: auto;
            z-index: 999;
        }
        #sidebar .sidebar-header {
            padding: 20px;
            background: rgba(0,0,0,0.1);
        }
        #sidebar ul.components {
            padding: 20px 0;
            border-bottom: 1px solid #7B73D6;
        }
        #sidebar ul p {
            color: #fff;
            padding: 10px;
        }
        #sidebar ul li a {
            padding: 15px 25px;
            font-size: 1.1em;
            display: block;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        #sidebar ul li a:hover, #sidebar ul li.active > a {
            color: #fff;
            background: var(--sidebar-hover);
        }
        #sidebar ul li a i {
            margin-right: 10px;
        }
        #content {
            width: calc(100% - 250px);
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s;
        }
        .navbar {
            padding: 15px 10px;
            background: #fff;
            border: none;
            border-radius: 5px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .card-stat {
            padding: 25px;
            border-left: 5px solid #6B63D6;
        }
        .table-responsive {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Sidebar  -->
    <nav id="sidebar">
        <div class="sidebar-header text-center">
            <h4><i class="fas fa-school"></i> Little Star School</h4>
        </div>

        <ul class="list-unstyled components">
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'students.php' ? 'active' : '' ?>">
                <a href="students.php"><i class="fas fa-user-graduate"></i> Students</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'teachers.php' ? 'active' : '' ?>">
                <a href="teachers.php"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'classes.php' ? 'active' : '' ?>">
                <a href="classes.php"><i class="fas fa-chalkboard"></i> Classes</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'subjects.php' ? 'active' : '' ?>">
                <a href="subjects.php"><i class="fas fa-book"></i> Subjects</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'attendance.php' ? 'active' : '' ?>">
                <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'exams.php' ? 'active' : '' ?>">
                <a href="exams.php"><i class="fas fa-award"></i> Exams & Marks</a>
            </li>
        </ul>
        <div class="p-4 text-center">
            <a href="logout.php" class="btn btn-danger w-100"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <!-- Page Content  -->
    <div id="content">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <h4 class="mb-0 text-dark fw-bold">Admin Panel</h4>
                <div class="d-flex align-items-center">
                    <span class="text-muted fw-bold me-3">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></span>
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['name']) ?>&background=random" class="rounded-circle" width="40" alt="Avatar">
                </div>
            </div>
        </nav>
        <div class="container-fluid p-0">
