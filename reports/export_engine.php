<?php
// Start the session
session_start();

// Security Guard: Prevent non-admins from running database exports
if (!isset($_SESSION['user_logged_in']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized Access: Export action terminated.");
}

// Include the database connection file
require_once '../config/db.php';

// Check if an export target type is specified
if (!isset($_GET['type']) || empty($_GET['type'])) {
    die("Invalid Export Routing Context.");
}

$export_type = $_GET['type'];
$filename = $export_type . "_report_" . date('Ymd_His') . ".csv";

// 1. SET FILE TRANSFER SYSTEM HEADERS FOR INLINE STREAMING
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// Open a clean connection pointer to the PHP output stream system
$output = fopen('php://output', 'w');

// 2. PROCESS AND GENERATE TARGET REPORT LOGIC
if ($export_type === 'students') {
    // Write CSV Column Headers
    fputcsv($output, array('System ID', 'Username Reference', 'Full Name', 'Email Address', 'Phone Number'));
    
    // Fetch Data
    $query = "SELECT id, username, name, email, phone FROM students";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
} 
else if ($export_type === 'marks') {
    // Write CSV Column Headers
    fputcsv($output, array('Student ID', 'Student Name', 'Subject Name', 'Marks Obtained', 'Max Total'));
    
    // Fetch Data using JOIN to display meaningful names
    $query = "SELECT s.id, s.name, m.subject_name, m.marks_obtained, m.total_marks 
              FROM marks m 
              INNER JOIN students s ON m.student_id = s.id";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
} 
else if ($export_type === 'fees') {
    // Write CSV Column Headers
    fputcsv($output, array('Student ID', 'Student Name', 'Total Fee Invoiced', 'Amount Paid', 'Outstanding Due Balance', 'Last Payment Date'));
    
    // Fetch Data with calculated pending balance fields
    $query = "SELECT s.id, s.name, f.total_fee, f.amount_paid, (f.total_fee - f.amount_paid) as pending, f.payment_date 
              FROM fees f 
              INNER JOIN students s ON f.student_id = s.id";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

// Close the streaming pipeline resource
fclose($output);
exit();
?>