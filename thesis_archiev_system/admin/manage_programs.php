<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch departments for dropdown
$departments = $conn->query("SELECT * FROM departments");

// Add Program
if(isset($_POST['add_program'])) {
    $name = trim($_POST['name']);
    $department_id = intval($_POST['department_id']);

    if(empty($name)) {
        $error = "Program name is required.";
    } elseif($department_id == 0) {
        $error = "Please select a valid department.";
    } else {
        $stmt = $conn->prepare("INSERT INTO programs (name, department_id) VALUES (?, ?)");
        $stmt->bind_param("si", $name, $department_id);
        if($stmt->execute()) {
            $success = "Program added successfully.";
        } else {
            $error = "Failed to add program: " . $conn->error;
        }
    }
}

// Delete Program
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM programs WHERE id=$id");
    $success = "Program deleted successfully.";
}

// Fetch all programs with department name
$programs = $conn->query("SELECT p.*, d.name as dept_name 
                          FROM programs p 
                          LEFT JOIN departments d ON p.department_id = d.id
                          ORDER BY p.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Programs | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f7f9fc;
            font-family: "Segoe UI", sans-serif;
        }
        .container { max-width: 900px; margin-top: 50px; }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            padding: 20px;
        }
        .btn { border-radius: 50px; margin: 2px; }
        .form-control, .form-select { border-radius: 8px; padding: 10px; }
        .btn-primary { font-weight: 500; padding: 10px 20px; }
        table thead { background-color: #e0f2fe; }
        table tbody tr:hover { background-color: #f1f5f9; }
        h2, h4 { font-weight: 600; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">Manage Programs</h2>

    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <!-- Add Program Card -->
    <div class="card">
        <h4 class="mb-3"><i class="bi bi-mortarboard-fill"></i> Add New Program</h4>
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Program Name" required>
            </div>
            <div class="col-md-6">
                <select name="department_id" class="form-select" required>
                    <option value="">Select Department</option>
                    <?php 
                    $departments->data_seek(0); // reset pointer
                    while($d = $departments->fetch_assoc()): ?>
                        <option value="<?php echo $d['id']; ?>"><?php echo $d['name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-12 text-center">
                <button type="submit" name="add_program" class="btn btn-primary mt-2"><i class="bi bi-plus-circle"></i> Add Program</button>
            </div>
        </form>
    </div>

    <!-- Programs Table Card -->
    <div class="card">
        <h4 class="mb-3"><i class="bi bi-list-ul"></i> All Programs</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Program Name</th>
                        <th>Department</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = $programs->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $p['id']; ?></td>
                            <td><?php echo $p['name']; ?></td>
                            <td><?php echo $p['dept_name']; ?></td>
                            <td>
                                <a href="manage_programs.php?delete=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this program?')">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <div class="text-center mt-3">
            <a href="dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left-circle"></i> Back to Dashboard</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
