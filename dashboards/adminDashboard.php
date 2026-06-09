<?php
// Include the database connection file
require_once '../config/db.php';

// Include the admin navbar file (handles security and core session verification checks)
require_once '../includes/adminNav.php';

// Initialize count metrics variables
$total_students = 0;
$total_courses = 0;
$total_collected_fees = 0.00;

// 1. Fetch total registered students count metric
$student_count_res = $conn->query("SELECT COUNT(*) as total FROM students");
if ($student_count_res) {
    $total_students = $student_count_res->fetch_assoc()['total'];
}

// 2. Fetch total active courses count metric
$course_count_res = $conn->query("SELECT COUNT(*) as total FROM courses");
if ($course_count_res) {
    $total_courses = $course_count_res->fetch_assoc()['total'];
}

// 3. Fetch total collected fee financial summation metrics
$fee_sum_res = $conn->query("SELECT SUM(amount_paid) as total_collected FROM fees");
if ($fee_sum_res) {
    $fee_data = $fee_sum_res->fetch_assoc();
    $total_collected_fees = $fee_data['total_collected'] ?? 0.00;
}

// 4. Logic to determine a simple contextual greeting string based on the current system time
$hour = date('H');
if ($hour < 12) {
    $greeting = "Good Morning";
} elseif ($hour < 18) {
    $greeting = "Good Afternoon";
} else {
    $greeting = "Good Evening";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Workspace Panel</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        
        <div class="main-content-pane">
            
            <div class="top-header-ribbon">
                <div>
                    <h2><?php echo $greeting; ?>, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                    <span>System Operational Date: <strong><?php echo date('l, F j, Y'); ?></strong></span>
                </div>
                <div>
                    <span class="server-status-tag">Status: Server Connected</span>
                </div>
            </div>

            <div class="metrics-summary-grid">
                
                <div class="metric-card-box">
                    <h4>Total Enrolled Students</h4>
                    <p class="metric-value-text"><?php echo $total_students; ?></p>
                </div>

                <div class="metric-card-box courses-card">
                    <h4>Active Subjects/Courses</h4>
                    <p class="metric-value-text"><?php echo $total_courses; ?></p>
                </div>

                <div class="metric-card-box finance-card">
                    <h4>Aggregated Fees Collected</h4>
                    <p class="metric-value-text">$<?php echo number_format($total_collected_fees, 2); ?></p>
                </div>

            </div>

            <div class="content-card-panel">
                <h3>Administrative Operational Guidelines</h3>
                <p>
                    Welcome to the system management operational workspace interface. From this centralized core pane view, you hold total operational control capabilities over student accounts registry lifecycles, structural parameters mappings, performance logs computation engines, and transactional financial audits tracking pipelines.
                </p>
                
                <div class="instruction-highlight-box">
                    <strong>💡 Operational Tip:</strong> Always verify date filters parameters before committing collective mass data modifications onto attendance and grades storage engines rows.
                </div>
            </div>

        </div>
    </div>

</body>
</html>