<?php
session_start();
include('config/db.php');

// Only logged-in users can view the library
if(!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

// Search & Filter
$where = "t.status='approved'";
$params = [];
$types = "";

if(!empty($_GET['title'])) {
    $where .= " AND t.title LIKE ?";
    $params[] = "%".$_GET['title']."%";
    $types .= "s";
}
if(!empty($_GET['author'])) {
    $where .= " AND u.full_name LIKE ?";
    $params[] = "%".$_GET['author']."%";
    $types .= "s";
}
if(!empty($_GET['adviser'])) {
    $where .= " AND t.adviser LIKE ?";
    $params[] = "%".$_GET['adviser']."%";
    $types .= "s";
}

// Prepare query
$sql = "SELECT t.*, u.full_name as author_name, d.name as department_name, p.name as program_name, f.file_path
        FROM theses t
        JOIN users u ON t.author_id = u.id
        LEFT JOIN departments d ON t.department_id = d.id
        LEFT JOIN programs p ON t.program_id = p.id
        LEFT JOIN files f ON t.id = f.thesis_id
        WHERE $where
        ORDER BY t.created_at DESC";

$stmt = $conn->prepare($sql);
if(!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thesis Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7f9fc; }
        .card { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .btn { border-radius: 50px; }
        .container { max-width: 1000px; margin-top: 50px; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">Thesis Library</h2>

    <!-- Search Form -->
    <div class="card p-4 mb-4">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="title" class="form-control" placeholder="Search by Title" value="<?php echo $_GET['title'] ?? ''; ?>">
            </div>
            <div class="col-md-3">
                <input type="text" name="author" class="form-control" placeholder="Search by Author" value="<?php echo $_GET['author'] ?? ''; ?>">
            </div>
            <div class="col-md-3">
                <input type="text" name="adviser" class="form-control" placeholder="Search by Adviser" value="<?php echo $_GET['adviser'] ?? ''; ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </form>
    </div>

    <!-- Thesis List -->
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="card p-3">
            <h5><?php echo $row['title']; ?></h5>
            <p><strong>Author:</strong> <?php echo $row['author_name']; ?></p>
            <p><strong>Adviser:</strong> <?php echo $row['adviser']; ?> | <strong>Course:</strong> <?php echo $row['course']; ?></p>
            <p><strong>Department:</strong> <?php echo $row['department_name']; ?> | <strong>Program:</strong> <?php echo $row['program_name']; ?></p>
            <p><strong>Keywords:</strong> <?php echo $row['keywords']; ?></p>
            <p><strong>Abstract:</strong> <?php echo $row['abstract']; ?></p>
            <?php if($row['file_path']): ?>
                <a href="<?php echo $row['file_path']; ?>" target="_blank" class="btn btn-primary">Download Thesis</a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>

    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
