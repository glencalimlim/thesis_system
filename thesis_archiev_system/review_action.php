<?php
session_start();
include('config/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'reviewer') {
    header("Location: auth/login.php");
    exit();
}

if (!isset($_GET['id']) || !isset($_GET['action'])) {
    header("Location: reviewer_dashboard.php");
    exit();
}

$thesis_id = intval($_GET['id']);
$action = $_GET['action'];

if ($action === 'approve') {
    $stmt = $conn->prepare("UPDATE theses SET status='approved' WHERE id=?");
    $stmt->bind_param("i", $thesis_id);
    $stmt->execute();

} elseif ($action === 'reject') {
    $stmt = $conn->prepare("UPDATE theses SET status='rejected' WHERE id=?");
    $stmt->bind_param("i", $thesis_id);
    $stmt->execute();

} elseif ($action === 'remove') {
    // Optional: delete the uploaded file as well
    $file = $conn->query("SELECT file_path FROM files WHERE thesis_id=$thesis_id")->fetch_assoc();
    if ($file && file_exists($file['file_path'])) {
        unlink($file['file_path']); // delete the file
    }

    // Delete file record
    $conn->query("DELETE FROM files WHERE thesis_id=$thesis_id");

    // Delete thesis record
    $stmt = $conn->prepare("DELETE FROM theses WHERE id=?");
    $stmt->bind_param("i", $thesis_id);
    $stmt->execute();
}

// Redirect back to rejected theses page
header("Location: rejected_theses.php");
exit();
?>
