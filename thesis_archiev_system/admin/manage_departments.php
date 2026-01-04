<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Add Department
if(isset($_POST['add_department'])) {
    $name = $_POST['name'];
    $conn->query("INSERT INTO departments (name) VALUES ('$name')");
    $success = "Department added successfully.";
}

// Delete Department
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM departments WHERE id=$id");
    $success = "Department deleted successfully.";
}

// Fetch Departments
$departments = $conn->query("SELECT * FROM departments");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Departments | Admin</title>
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
        }
        .btn { 
            border-radius: 50px; 
        }
        .form-control { 
            border-radius: 8px; 
            padding: 10px; 
        }
        .btn-primary { 
            font-weight: 500; 
            padding: 10px 20px; 
        }
        .table thead { 
            background-color: #e0f2fe; 
        }
        .table tbody tr:hover { 
            background-color: #f1f5f9; 
        }
        h2, h5 { 
            font-weight: 600; 
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">Manage Departments</h2>

    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

    <!-- Add Department Card -->
    <div class="card p-4 mb-4">
        <h5 class="mb-3"><i class="bi bi-building"></i> Add New Department</h5>
        <form method="POST" class="d-flex gap-2">
            <input type="text" name="name" class="form-control" placeholder="Department Name" required>
            <button type="submit" name="add_department" class="btn btn-primary"> Add</button>
        </form>
    </div>

    <!-- Departments Table Card -->
    <div class="card p-4">
        <h5 class="mb-3"><i class="bi bi-list-ul"></i> Departments List</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Department Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $departments->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td>
                                <a href="manage_departments.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this department?')">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mb-5">
        <a href="dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left-circle"></i> Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
