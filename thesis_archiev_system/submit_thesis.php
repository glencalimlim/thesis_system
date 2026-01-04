<?php
session_start();
include('config/db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: auth/login.php");
    exit();
}

if(isset($_POST['submit_thesis'])) {

    $title = $_POST['title'];
    $abstract = $_POST['abstract'];
    $keywords = $_POST['keywords'];
    $adviser = $_POST['adviser'];
    $course = $_POST['course'];
    $department_id = intval($_POST['department_id']);
    $program_id = intval($_POST['program_id']);

    $uploadDir = "uploads/theses/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $originalName = $_FILES['thesis_file']['name'];
    $tmpFile = $_FILES['thesis_file']['tmp_name'];
    $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if ($fileExt !== 'pdf') {
        $error = "Only PDF files are allowed.";
    } else {
        $newFileName = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", $originalName);
        $filePath = $uploadDir . $newFileName;

        if (move_uploaded_file($tmpFile, $filePath)) {

            $stmt = $conn->prepare("
                INSERT INTO theses 
                (title, abstract, keywords, author_id, adviser, course, department_id, program_id, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'submitted')
            ");
            $stmt->bind_param(
                "sssisiii",
                $title,
                $abstract,
                $keywords,
                $_SESSION['user_id'],
                $adviser,
                $course,
                $department_id,
                $program_id
            );

            if ($stmt->execute()) {
                $thesis_id = $stmt->insert_id;

                $stmt2 = $conn->prepare("
                    INSERT INTO files (thesis_id, file_name, file_path)
                    VALUES (?, ?, ?)
                ");
                $stmt2->bind_param("iss", $thesis_id, $newFileName, $filePath);
                $stmt2->execute();

                $success = "Thesis submitted successfully!";
            } else {
                $error = "Database error: " . $stmt->error;
            }

        } else {
            $error = "File upload failed. Check folder permissions.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Submit Thesis</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Segoe UI', sans-serif;
    }
    .container { max-width: 800px; margin-top: 50px; }
    .card { 
        border-radius: 20px; 
        box-shadow: 0 8px 25px rgba(0,0,0,0.1); 
        padding: 30px;
        background-color: #fff;
    }
    .form-label { font-weight: 500; }
    .btn-primary, .btn-secondary { 
        border-radius: 50px; 
        font-weight: 500; 
        padding: 10px 25px; 
        margin-right: 5px;
    }
    .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    h2 { font-weight: 600; margin-bottom: 30px; }
</style>
</head>
<body>

<div class="container">
    <div class="card">

        <div class="top-bar">
            <h2>Submit New Thesis</h2>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <?php 
        if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; 
        if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; 
        ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter thesis title" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Abstract</label>
                <textarea name="abstract" class="form-control" rows="5" placeholder="Write abstract here..." required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Keywords</label>
                <input type="text" name="keywords" class="form-control" placeholder="e.g. AI, Machine Learning" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Adviser</label>
                <input type="text" name="adviser" class="form-control" placeholder="Adviser name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Course</label>
                <input type="text" name="course" class="form-control" placeholder="Your course" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select" required>
                    <option value="">Select Department</option>
                    <?php
                    $dept = $conn->query("SELECT * FROM departments");
                    while($row = $dept->fetch_assoc()) {
                        echo "<option value='".$row['id']."'>".$row['name']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Program</label>
                <select name="program_id" class="form-select" required>
                    <option value="">Select Program</option>
                    <?php
                    $prog = $conn->query("SELECT * FROM programs");
                    while($row = $prog->fetch_assoc()) {
                        echo "<option value='".$row['id']."'>".$row['name']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Thesis File (PDF)</label>
                <input type="file" name="thesis_file" class="form-control" accept=".pdf" required>
            </div>

            <div class="text-center">
                <button type="submit" name="submit_thesis" class="btn btn-primary">Submit Thesis</button>
            </div>
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
