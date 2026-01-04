<?php
session_start();
include('config/db.php');

if(!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

// Fetch user info
$user = $conn->query("SELECT * FROM users WHERE id=".$_SESSION['user_id'])->fetch_assoc();

// Role-based redirection
$role = $user['role'];
if($role == 'student') {
    header("Location: student_dashboard.php");
    exit();
} elseif($role == 'reviewer') {
    header("Location: reviewer_dashboard.php");
    exit();
} elseif($role == 'admin') {
    header("Location: admin/dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thesis Archive System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7f9fc; }
        .container { max-width: 700px; margin-top: 100px; }
        .card { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 30px; text-align: center; }
        .btn { border-radius: 50px; padding: 10px 30px; margin-top: 15px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Welcome to Thesis Archive System</h2>
        <p class="lead">Hello, <?php echo htmlspecialchars($user['full_name']); ?>!</p>
        <p>Select an action below:</p>

        <?php if($role == 'student'): ?>
            <a href="student_dashboard.php" class="btn btn-primary">Go to Dashboard</a>
        <?php elseif($role == 'reviewer'): ?>
            <a href="reviewer_dashboard.php" class="btn btn-primary">Go to Dashboard</a>
        <?php elseif($role == 'admin'): ?>
            <a href="admin/dashboard.php" class="btn btn-primary">Go to Admin Dashboard</a>
        <?php endif; ?>

        <a href="library.php" class="btn btn-success">View Thesis Library</a>
        <a href="auth/logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
