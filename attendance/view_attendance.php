<?php
// Include the database connection file
require_once '../config/db.php';

// Include the student navbar for session verification and validation
require_once '../includes/studentNav.php';

$current_user = $_SESSION['username'];

// 1. FETCH THE STUDENT ID BASED ON CURRENT SESSION USERNAME
$student_query = "SELECT id FROM students WHERE username = ?";
$stmt = $conn->prepare($student_query);
$stmt->bind_param("s", $current_user);
$stmt->execute();
$student_result = $stmt->get_result();

if ($student_result->num_rows == 1) {
    $student_row = $student_result->fetch_assoc();
    $student_id = $student_row['id'];

    // 2. FETCH COMPREHENSIVE ATTENDANCE LOG RECORDS
    $log_query = "SELECT attendance_date, status FROM attendance WHERE student_id = ? ORDER BY attendance_date DESC";
    $log_stmt = $conn->prepare($log_query);
    $log_stmt->bind_param("i", $student_id);
    $log_stmt->execute();
    $logs_result = $log_stmt->get_result();

    $total_days = $logs_result->num_rows;
    
    $count_query = "SELECT COUNT(*) as present_count FROM attendance WHERE student_id = ? AND status = 'Present'";
    $count_stmt = $conn->prepare($count_query);
    $count_stmt->bind_param("i", $student_id);
    $count_stmt->execute();
    $count_res = $count_stmt->get_result()->fetch_assoc();
    $present_days = $count_res['present_count'];

    $percentage = ($total_days > 0) ? round(($present_days / $total_days) * 100, 2) : 0;
} else {
    die("Error: Student record profile could not be localized.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Attendance</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="main-content-pane">
            
            <button class="btn-primary no-print-btn" onclick="window.print()" style="margin-bottom: 25px;">Print Attendance Record</button>

            <h2>My Attendance Portal Records</h2>

            <fieldset>
                <legend>Attendance Metric Scoreboard</legend>
                <div class="score-flex-box">
                    <p>Total Working Records Captured: <strong><?php echo $total_days; ?> Days</strong></p>
                    <p>Total Days Attended: <strong><?php echo $present_days; ?> Days</strong></p>
                    <p>Calculated Attendance Percentage: <strong><?php echo $percentage; ?>%</strong></p>
                </div>
            </fieldset>

            <h3>Detailed Logs</h3>
            
            <div class="data-table-container">
                <table class="custom-grid-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Status Record</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total_days > 0): ?>
                            <?php $logs_result->data_seek(0); // Reset tracking query pointer mapping ?>
                            <?php while($row = $logs_result->fetch_assoc()): 
                                $statusClass = (strtolower($row['status']) === 'present') ? 'present' : 'absent';
                            ?>
                                <tr>
                                    <td><?php echo $row['attendance_date']; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $statusClass; ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" align="center">No active attendance tracking records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>