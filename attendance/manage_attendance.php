<?php
// Include the database connection file
require_once '../config/db.php';

// Include the admin navbar for authentication validation
require_once '../includes/adminNav.php';

$message = "";
$error = "";
$selected_date = date('Y-m-d'); // Default to today's date

// 1. HANDLE ATTENDANCE SUBMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_attendance'])) {
    $selected_date = $_POST['attendance_date'];
    $attendance_data = isset($_POST['status']) ? $_POST['status'] : [];

    // Fetch all student system IDs to process status loops
    $all_students_query = "SELECT id FROM students";
    $all_students_result = $conn->query($all_students_query);

    if ($all_students_result->num_rows > 0) {
        $success_flag = true;

        while ($student = $all_students_result->fetch_assoc()) {
            $sid = $student['id'];
            // If checked in form, mark as Present, otherwise Absent
            $status = isset($attendance_data[$sid]) ? 'Present' : 'Absent';

            // Insert or update attendance records on duplicate constraint match
            $upsert_sql = "INSERT INTO attendance (student_id, attendance_date, status) 
                           VALUES (?, ?, ?) 
                           ON DUPLICATE KEY UPDATE status = ?";
            $stmt = $conn->prepare($upsert_sql);
            $stmt->bind_param("isss", $sid, $selected_date, $status, $status);
            
            if (!$stmt->execute()) {
                $success_flag = false;
            }
        }

        if ($success_flag) {
            $message = "Attendance saved successfully for date: " . $selected_date;
        } else {
            $error = "Some errors occurred while saving attendance.";
        }
    }
}

// 2. FETCH ATTENDANCE DATA MAP FOR THE CHOSEN DATE
if (isset($_GET['filter_date'])) {
    $selected_date = $_GET['attendance_date'];
}

// Query to get all students along with their attendance status for the selected date
$display_sql = "SELECT s.id, s.name, a.status 
                FROM students s 
                LEFT JOIN attendance a ON s.id = a.student_id AND a.attendance_date = ?";
$display_stmt = $conn->prepare($display_sql);
$display_stmt->bind_param("s", $selected_date);
$display_stmt->execute();
$students_attendance = $display_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Attendance</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="main-content-pane">
            
            <h2>Attendance Management Module</h2>

            <?php if(!empty($message)): ?>
                <div class="alert-msg success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($error)): ?>
                <div class="alert-msg error"><?php echo $error; ?></div>
            <?php endif; ?>

            <fieldset>
                <legend>Select Operational Date</legend>
                <form action="manage_attendance.php" method="GET" class="crud-form">
                    <label>Date:</label>
                    <input type="date" name="attendance_date" value="<?php echo $selected_date; ?>" required>
                    <button type="submit" name="filter_date" class="btn-primary">Change Date</button>
                </form>
            </fieldset>

            <form action="manage_attendance.php" method="POST">
                <input type="hidden" name="attendance_date" value="<?php echo $selected_date; ?>">
                
                <h3>Mark Attendance Sheet for: <?php echo $selected_date; ?></h3>
                
                <div class="instruction-highlight-box" style="margin-top: 0; margin-bottom: 20px;">
                    <strong>Notice:</strong> Leave the box unchecked to mark a student as 'Absent'.
                </div>
                
                <div class="data-table-container">
                    <table class="custom-grid-table">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Status Flag (Check for Present)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($students_attendance->num_rows > 0): ?>
                                <?php while($row = $students_attendance->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                                        <td>
                                            <label class="checkbox-container">
                                                <input type="checkbox" name="status[<?php echo $row['id']; ?>]" value="Present" <?php echo ($row['status'] == 'Present') ? 'checked' : ''; ?>>
                                                <strong>Present</strong>
                                            </label>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" align="center">No student profile records exist to track.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <br>
                <?php if ($students_attendance->num_rows > 0): ?>
                    <button type="submit" name="save_attendance" class="btn-primary">Save Sheets</button>
                <?php endif; ?>
            </form>

        </div>
    </div>

</body>
</html>