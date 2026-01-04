<?php
session_start();
include('../config/db.php');

if(isset($_POST['register'])) {
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $department_id = $_POST['department_id'];
    $program_id = $_POST['program_id'];

    // --- File uploads with unique names ---
    $profile_picture = '';
    $signature = '';

    // Profile Picture
    if(isset($_FILES['profile_picture']) && $_FILES['profile_picture']['name'] != '') {
        $file = $_FILES['profile_picture'];
        if(!is_dir("../uploads/profiles")) mkdir("../uploads/profiles", 0777, true);
        $profile_picture = "uploads/profiles/" . time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", $file['name']);
        move_uploaded_file($file['tmp_name'], "../" . $profile_picture);
    }

    // Signature
    if(isset($_FILES['signature']) && $_FILES['signature']['name'] != '') {
        $file = $_FILES['signature'];
        if(!is_dir("../uploads/signatures")) mkdir("../uploads/signatures", 0777, true);
        $signature = "uploads/signatures/" . time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", $file['name']);
        move_uploaded_file($file['tmp_name'], "../" . $signature);
    }

    // --- Insert into database ---
    $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, role, department_id, program_id, profile_picture, signature) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssiiss", $username, $password, $full_name, $role, $department_id, $program_id, $profile_picture, $signature);

    if($stmt->execute()) {
        $_SESSION['success'] = "Registration successful. You can login now!";
        header("Location: login.php");
        exit();
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Thesis Archive System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body { height: 100%; margin: 0; font-family: "Segoe UI", sans-serif; background: #f7f9fc; }
        .auth-wrapper { display: flex; min-height: 100vh; }
        .auth-left {
            flex: 1;
            background: #1f2937;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }
        .auth-left h1 { font-weight: 600; }
        .auth-left p { color: #d1d5db; max-width: 420px; }
        .auth-right { flex: 1.2; background: #f9fafb; padding: 60px 40px; overflow-y: auto; }
        .auth-card { max-width: 520px; margin: auto; padding-bottom: 20px; }
        .form-control, .form-select { padding: 12px; }
        .btn-primary { padding: 12px; border-radius: 8px; font-weight: 500; }
        .link { color: #2563eb; font-weight: 500; text-decoration: none; }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-left">
        <div>
            <h1>Create Account</h1>
            <p>Register to submit, review, or manage academic theses within the institutional archive system.</p>
        </div>
    </div>
    <div class="auth-right">
        <div class="auth-card">
            <h3 class="mb-4 text-center">Registration</h3>
            <?php 
            if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; 
            if(isset($_SESSION['success'])) {
                echo "<div class='alert alert-success'>".$_SESSION['success']."</div>";
                unset($_SESSION['success']);
            }
            ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="student">Student</option>
                            <option value="reviewer">Reviewer</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>
                        <select name="department_id" class="form-select">
                            <?php
                            $dept = $conn->query("SELECT * FROM departments");
                            while($row = $dept->fetch_assoc()) {
                                echo "<option value='{$row['id']}'>{$row['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Program</label>
                    <select name="program_id" class="form-select">
                        <?php
                        $prog = $conn->query("SELECT * FROM programs");
                        while($row = $prog->fetch_assoc()) {
                            echo "<option value='{$row['id']}'>{$row['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Profile Picture</label>
                        <input type="file" name="profile_picture" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Signature</label>
                        <input type="file" name="signature" class="form-control" required>
                    </div>
                </div>
                <button type="submit" name="register" class="btn btn-primary w-100">Create Account</button>
            </form>
            <div class="text-center mt-4">
                <span class="text-muted">Already registered?</span>
                <a href="login.php" class="link">Sign in</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
