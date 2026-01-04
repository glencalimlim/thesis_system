<?php
session_start();
include('config/db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get the status from the URL (approved, submitted, rejected)
$status = $_GET['status'] ?? 'submitted';

// Fetch theses for this student and status
$stmt = $conn->prepare("SELECT * FROM theses WHERE author_id = ? AND status = ?");
$stmt->bind_param("is", $user_id, $status);
$stmt->execute();
$result = $stmt->get_result();

$theses = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= ucfirst($status) ?> Theses</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2><?= ucfirst($status) ?> Theses</h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

    <?php if(count($theses) == 0): ?>
        <div class="alert alert-info">No <?= $status ?> theses found.</div>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Submitted At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($theses as $thesis): ?>
                <tr>
                    <td><?= htmlspecialchars($thesis['title']) ?></td>
                    <td><?= htmlspecialchars($thesis['description']) ?></td>
                    <td><?= ucfirst($thesis['status']) ?></td>
                    <td><?= date("F j, Y", strtotime($thesis['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
