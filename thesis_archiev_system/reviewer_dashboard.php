<?php
session_start();
include('config/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'reviewer') {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();



?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reviewer Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
.container { max-width: 1200px; margin-top: 50px; }

/* Top bar */
.top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.top-bar h2 { font-weight: 600; }

/* Profile card */
.card-profile {
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    background-color: #fff;
    padding: 30px;
    margin-bottom: 30px;
    text-align: center;
}
.profile-img {
    width: 120px; height: 120px; object-fit: cover;
    border-radius: 50%; border: 4px solid #0d6efd; margin-bottom: 15px;
}
.btn-custom { border-radius: 50px; font-weight: 500; padding: 8px 20px; margin: 5px; }

/* Dashboard cards */
.card-dashboard {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    text-align: center;
    padding: 40px 20px;
    background: #fff;
}
.card-dashboard:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}
.card-dashboard h4 { margin-bottom: 15px; font-weight: 600; }
.card-dashboard p { color: #6b7280; margin-bottom: 25px; }
.btn-dashboard { border-radius: 50px; padding: 10px 25px; font-weight: 500; }
.card-col { margin-bottom: 30px; }
</style>
</head>
<body>

<div class="container">

    <!-- Top Bar -->
    <div class="top-bar">
        <h2>Reviewer Dashboard</h2>
        <div>
            <button type="button" class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#profileModal">
                View Profile
            </button>
            <a href="auth/logout.php" class="btn btn-danger btn-custom">Logout</a>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">
          <div class="modal-header">
            <h5 class="modal-title" id="profileModalLabel">Profile of <?= htmlspecialchars($user['full_name']); ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">

            <!-- Profile Picture -->
            <img src="<?= !empty($user['profile_picture']) ? htmlspecialchars($user['profile_picture']) : 'uploads/profiles/default.png' ?>" 
                 alt="Profile Picture" style="width:150px; height:150px; object-fit:cover; border-radius:50%; border:4px solid #0d6efd; margin-bottom:15px;">

            <h5><?= htmlspecialchars($user['full_name']); ?></h5>
            <p class="text-muted">Username: <?= htmlspecialchars($user['username']); ?></p>

            <!-- Update Profile Picture -->
            <form method="POST" enctype="multipart/form-data" class="mb-2">
                <div class="input-group justify-content-center">
                    <input type="file" name="profile_picture" class="form-control" id="profileFile" hidden required>
                    <label class="btn btn-primary btn-custom" for="profileFile">Choose Profile Picture</label>
                    <span class="ms-2" id="profileFileName">No file chosen</span>
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary btn-custom mt-2 w-70">Update Profile Picture</button>
            </form>

            <!-- Update Signature -->
            <form method="POST" enctype="multipart/form-data" class="mb-2">
                <div class="input-group justify-content-center">
                    <input type="file" name="signature" class="form-control" id="signatureFile" hidden required>
                    <label class="btn btn-success btn-custom" for="signatureFile">Choose Signature</label>
                    <span class="ms-2" id="signatureFileName">No file chosen</span>
                </div>
                <button type="submit" name="update_signature" class="btn btn-success btn-custom mt-2 w-70">Update Signature</button>
            </form>

            <!-- Signature Display -->
            <h6 class="mt-3">Signature:</h6>
            <?php if(!empty($user['signature'])): ?>
                <img src="<?= htmlspecialchars($user['signature']) ?>" alt="Signature" style="max-width:100%; height:auto; border:1px solid #ccc; border-radius:10px;">
            <?php else: ?>
                <p class="text-muted">No signature uploaded.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <script>
        // Show selected file name
        document.getElementById('profileFile').addEventListener('change', function(){
            document.getElementById('profileFileName').textContent = this.files[0]?.name || 'No file chosen';
        });
        document.getElementById('signatureFile').addEventListener('change', function(){
            document.getElementById('signatureFileName').textContent = this.files[0]?.name || 'No file chosen';
        });
    </script>

    <!-- Dashboard Cards -->
    <div class="row">
        <!-- Pending Theses -->
        <div class="col-md-4 card-col">
            <div class="card-dashboard">
                <h4>Pending Theses</h4>
                <p>Review submitted theses that need your approval or feedback.</p>
                <a href="review_theses.php" class="btn btn-primary btn-dashboard">View</a>
            </div>
        </div>

        <!-- Approved Theses -->
        <div class="col-md-4 card-col">
            <div class="card-dashboard">
                <h4>Approved Theses</h4>
                <p>Check all theses you have approved and their details.</p>
                <a href="approved_theses.php" class="btn btn-success btn-dashboard">View</a>
            </div>
        </div>

        <!-- Rejected Theses -->
        <div class="col-md-4 card-col">
            <div class="card-dashboard">
                <h4>Rejected Theses</h4>
                <p>View theses you have rejected and leave feedback for students.</p>
                <a href="rejected_theses.php" class="btn btn-warning btn-dashboard">View</a>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
