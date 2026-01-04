<?php
session_start();
include('config/db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: auth/login.php");
    exit();
}

// Export all theses
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=thesis_report.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID','Title','Author','Adviser','Course','Department','Program','Keywords','Status','Date Submitted']);

$theses = $conn->query("SELECT t.*, u.full_name as author_name, d.name as department_name, p.name as program_name 
                        FROM theses t 
                        JOIN users u ON t.author_id = u.id
                        LEFT JOIN departments d ON t.department_id = d.id
                        LEFT JOIN programs p ON t.program_id = p.id
                        ORDER BY t.created_at DESC");

while($row = $theses->fetch_assoc()) {
    fputcsv($output, [
        $row['id'],
        $row['title'],
        $row['author_name'],
        $row['adviser'],
        $row['course'],
        $row['department_name'],
        $row['program_name'],
        $row['keywords'],
        $row['status'],
        $row['created_at']
    ]);
}
fclose($output);
exit();
