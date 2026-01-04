<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Backup Database
if(isset($_POST['backup'])) {
    $dbHost = "localhost";
    $dbUser = "root";          // Change if needed
    $dbPass = "";              // Change if needed
    $dbName = "thesis_archive";
    
    $backupFile = "../backups/thesis_backup_" . date("Y-m-d_H-i-s") . ".sql";
    $command = "mysqldump -h $dbHost -u $dbUser ";
    if($dbPass) $command .= "-p$dbPass ";
    $command .= "$dbName > $backupFile";

    system($command, $result);
    $success = "Database backup created: " . basename($backupFile);
}

// Restore Database
if(isset($_POST['restore'])) {
    if($_FILES['sql_file']['error'] === 0) {
        $fileTmp = $_FILES['sql_file']['tmp_name'];
        $dbHost = "localhost";
        $dbUser = "root";
        $dbPass = "";
        $dbName = "thesis_archive";
        $command = "mysql -h $dbHost -u $dbUser ";
        if($dbPass) $command .= "-p$dbPass ";
        $command .= "$dbName < $fileTmp";

        system($command, $result);
        $success = "Database restored successfully.";
    } else {
        $error = "Failed to upload SQL file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Backup & Restore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7f9fc; }
        .card { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .btn { border-radius: 50px; }
        .container { max-width: 700px; margin-top: 50px; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">Backup & Restore Database</h2>

    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <!-- Backup Form -->
    <div class="card p-4 mb-4">
        <h5>Backup Database</h5>
        <form method="POST">
            <button type="submit" name="backup" class="btn btn-primary">Create Backup</button>
        </form>
    </div>

    <!-- Restore Form -->
    <div class="card p-4">
        <h5>Restore Database</h5>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="sql_file" class="form-control mb-3" required>
            <button type="submit" name="restore" class="btn btn-success">Restore Database</button>
        </form>
    </div>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-secondary">Back to Admin Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
