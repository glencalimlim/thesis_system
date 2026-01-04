<?php
session_start();
include('config/db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: auth/login.php");
    exit();
}

// Fetch Student Theses counts
$user_id = $_SESSION['user_id'];
$theses_counts = $conn->query("
    SELECT status, COUNT(*) as total 
    FROM theses 
    WHERE author_id=$user_id
    GROUP BY status
")->fetch_all(MYSQLI_ASSOC);

// Prepare counts
$approved = 0; $submitted = 0; $rejected = 0;
foreach($theses_counts as $row){
    if($row['status']=='approved') $approved = $row['total'];
    if($row['status']=='submitted') $submitted = $row['total'];
    if($row['status']=='rejected') $rejected = $row['total'];
}

// Fetch theses details
$approved_theses = $conn->query("SELECT * FROM theses WHERE author_id=$user_id AND status='approved' ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$pending_theses  = $conn->query("SELECT * FROM theses WHERE author_id=$user_id AND status='submitted' ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$rejected_theses = $conn->query("SELECT * FROM theses WHERE author_id=$user_id AND status='rejected' ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Fetch current user info
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
.container { max-width: 1200px; margin-top: 50px; }

/* Profile Card */
.card-profile {
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    background-color: #fff;
    padding: 30px;
    margin-bottom: 30px;
    text-align: center;
}
.profile-img { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 4px solid #0d6efd; margin-bottom: 15px; }

/* Panels */
.card-panel {
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    padding: 25px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}
.card-panel h5 { margin-bottom: 5px; font-weight: 600; }
.card-panel .panel-count { font-size: 28px; font-weight: 700; }
.card-panel i { font-size: 40px; }

/* Colors */
.bg-approved { background: linear-gradient(135deg, #28a745, #218838); }
.bg-pending { background: linear-gradient(135deg, #ffc107, #e0a800); color:#212529; }
.bg-rejected { background: linear-gradient(135deg, #dc3545, #c82333); }

/* Buttons */
.btn-custom { border-radius: 50px; font-weight: 500; padding: 8px 20px; margin-top: 10px; }

.top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.top-bar h2 { font-weight: 600; }

.list-group-item { font-size: 14px; }
</style>
</head>
<body>

<div class="container">

    <!-- Top Bar -->
    <div class="top-bar">
        <h2>Welcome, <?= htmlspecialchars($user['full_name']) ?></h2>
        <a href="auth/logout.php" class="btn btn-danger btn-custom">Logout</a>
    </div>

    <!-- Profile Card -->
    <div class="card-profile">
        <img src="<?= $user['profile_picture'] ?? 'https://via.placeholder.com/120'; ?>" alt="Profile Picture" class="profile-img">
        <h4><?= htmlspecialchars($user['full_name']) ?></h4>
        <p class="text-muted">Username: <?= htmlspecialchars($user['username']) ?></p>

        <!-- View Signature Button -->
        <?php if(!empty($user['signature'])): ?>
            <button type="button" class="btn btn-info btn-custom mt-2 w-50" data-bs-toggle="modal" data-bs-target="#signatureModal">
                View Signature
            </button>
        <?php endif; ?>
    </div>

    <!-- Theses Panels -->
    <div class="row g-4">

        <!-- Approved Theses -->
        <div class="col-md-4">
            <div class="card-panel bg-approved">
                <div>
                    <h5>Approved Theses</h5>
                    <div class="panel-count"><?= $approved ?></div>
                </div>
                <i class="bi bi-check-circle"></i>
            </div>
            <?php if($approved > 0): ?>
                <ul class="list-group mb-4">
                    <?php foreach($approved_theses as $thesis): ?>
                        <li class="list-group-item">
                            <strong><?= htmlspecialchars($thesis['title']) ?></strong> - <?= htmlspecialchars($thesis['adviser']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Pending Theses -->
        <div class="col-md-4">
            <div class="card-panel bg-pending">
                <div>
                    <h5>Pending Theses</h5>
                    <div class="panel-count"><?= $submitted ?></div>
                </div>
                <i class="bi bi-hourglass-split"></i>
            </div>
            <?php if($submitted > 0): ?>
                <ul class="list-group mb-4">
                    <?php foreach($pending_theses as $thesis): ?>
                        <li class="list-group-item">
                            <strong><?= htmlspecialchars($thesis['title']) ?></strong> - <?= htmlspecialchars($thesis['adviser']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Rejected Theses -->
        <div class="col-md-4">
            <div class="card-panel bg-rejected">
                <div>
                    <h5>Rejected Theses</h5>
                    <div class="panel-count"><?= $rejected ?></div>
                </div>
                <i class="bi bi-x-circle"></i>
            </div>
            <?php if($rejected > 0): ?>
                <ul class="list-group mb-4">
                    <?php foreach($rejected_theses as $thesis): ?>
                        <li class="list-group-item">
                            <strong><?= htmlspecialchars($thesis['title']) ?></strong> - <?= htmlspecialchars($thesis['adviser']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

    </div>

    <div class="text-center mt-4">
        <a href="submit_thesis.php" class="btn btn-primary btn-custom">Submit New Thesis</a>
    </div>

</div>

<!-- Signature Modal -->
<div class="modal fade" id="signatureModal" tabindex="-1" aria-labelledby="signatureModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="signatureModalLabel">Your Signature</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="<?= $user['signature'] ?>" alt="Signature" style="max-width:100%; height:auto; border:1px solid #ccc; border-radius:10px;">
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
