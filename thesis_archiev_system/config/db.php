<?php
$host = "localhost";
$user = "root";       // change if needed
$password = "";       // change if you have a password
$dbname = "thesis_archive";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
