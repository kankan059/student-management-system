<?php
// Database connection variables
$host = "localhost";
$user = "root";
$password = "";
$dbname = "student_db";

$conn = new mysqli($host, $user, $password, $dbname);

// Connection check 
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>