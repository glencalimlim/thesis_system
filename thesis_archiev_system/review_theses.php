<?php
session_start();
include('config/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'reviewer') {
    header("Location: auth/login.php");
    exit();
}

// Pending = submitted
$theses = $conn->query("
    SELECT t.*, u.full_name
    FROM theses t
    JOIN users u ON t.author_id = u.id
    WHERE t.status = 'submitted'
    ORDER BY t.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pending Theses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            max-width: 1100px;
            margin-top: 50px;
        }
        .card-table {
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            background-color: #fff;
            padding: 20px;
            margin-bottom: 30px;
        }
        .card-table table {
            margin-bottom: 0;
        }
        .btn-action {
            border-radius: 50px;
            font-weight: 500;
            padding: 5px 15px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .top-bar h3 {
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Top Bar -->
    <div class="top-bar">
        <h3>Pending Theses</h3>
        <a href="reviewer_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <?php if ($theses->num_rows == 0): ?>
        <div class="alert alert-info">No pending theses.</div>
    <?php else: ?>
        <div class="card-table">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Adviser</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($t = $theses->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['title']) ?></td>
                        <td><?= htmlspecialchars($t['full_name']) ?></td>
                        <td><?= htmlspecialchars($t['adviser']) ?></td>
                        <td>
                            <a href="review_action.php?id=<?= $t['id'] ?>&action=approve" 
                               class="btn btn-success btn-sm btn-action"
                               onclick="return confirm('Approve this thesis?')">
                                Approve
                            </a>

                            <a href="review_action.php?id=<?= $t['id'] ?>&action=reject" 
                               class="btn btn-danger btn-sm btn-action"
                               onclick="return confirm('Reject this thesis?')">
                                Reject
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
