<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Thesis Archive System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", sans-serif;
            background-color: #f7f9fc;
        }
        .sidebar {
            width: 220px;
            background-color: #1f2937;
            color: #fff;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 0;
        }
        .sidebar h2 {
            text-align: center;
            font-weight: 600;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            color: #fff;
            text-decoration: none;
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            font-weight: 500;
        }
        .sidebar a:hover {
            background-color: #2563eb;
        }
        .main-content {
            margin-left: 240px;
            padding: 40px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
            transition: transform 0.2s;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card h4 {
            margin-top: 15px;
            font-weight: 600;
        }
        .row.g-4 {
            margin-top: 30px;
        }
        .logout-btn {
            background-color: #ef4444 !important;
            border: none;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="manage_user.php">Manage Users</a>
    <a href="manage_departments.php">Manage Departments</a>
    <a href="manage_programs.php">Manage Programs</a>
    <a href="activity_logs.php">Activity Logs</a>
    <a href="../auth/logout.php" class="logout-btn">Logout</a>
</div>

<!-- Main content -->
<div class="main-content">
    <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    <p>Use the options on the left sidebar to manage the system.</p>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card" onclick="location.href='manage_user.php'">
                <img src="https://img.icons8.com/ios-filled/80/2563eb/user.png" alt="Users">
                <h4>Manage Users</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card" onclick="location.href='manage_departments.php'">
                <img src="https://img.icons8.com/ios-filled/80/10b981/department.png" alt="Departments">
                <h4>Manage Departments</h4>
            </div>
        </div>
        <div class="col-md-3">
        <div class="card" onclick="location.href='manage_programs.php'">
                <img src="https://img.icons8.com/ios-filled/80/06b6d4/project.png" alt="Programs">
                <h4>Manage Programs</h4>
         </div>
        </div>

        <div class="col-md-3">
            <div class="card" onclick="location.href='activity_logs.php'">
                <img src="https://img.icons8.com/ios-filled/80/f59e0b/activity-history.png" alt="Logs">
                <h4>Activity Logs</h4>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
