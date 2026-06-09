<?php
// Include the database connection file
require_once '../config/db.php';

// Include the admin navbar for authentication validation
require_once '../includes/adminNav.php';

$message = "";
$error = "";

// Helper Function to calculate grade based on percentage score
function calculateGrade($percentage) {
    if ($percentage >= 90) return 'A+';
    if ($percentage >= 80) return 'A';
    if ($percentage >= 70) return 'B';
    if ($percentage >= 60) return 'C';
    if ($percentage >= 45) return 'D';
    return 'F';
}

// 1. HANDLE MARKS ENTRY SUBMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_marks'])) {
    $student_id = $_POST['student_id'];
    $subject_name = $_POST['subject_name'];
    $marks_obtained = $_POST['marks_obtained'];
    $total_marks = $_POST['total_marks'];

    // Insert subject marks into the database
    $insert_sql = "INSERT INTO marks (student_id, subject_name, marks_obtained, total_marks) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("isii", $student_id, $subject_name, $marks_obtained, $total_marks);

    if ($stmt->execute()) {
        $message = "Marks entry recorded successfully!";
    } else {
        $error = "Failed to record marks entry.";
    }
}

// Fetch all students to populate the selection dropdown
$students_list = $conn->query("SELECT id, name FROM students");

// 2. FETCH SYSTEM GROUPED MARKS FOR PERFORMANCE REPORT SUMMARY
// Combines raw rows using SQL grouping to make data processing simple
$summary_sql = "SELECT s.id, s.name, 
                       SUM(m.marks_obtained) as total_obtained, 
                       SUM(m.total_marks) as total_max,
                       COUNT(m.subject_name) as total_subjects
                FROM students s
                JOIN marks m ON s.id = m.student_id
                GROUP BY s.id";
$summary_result = $conn->query($summary_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Marks</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="main-content-pane">
            
            <h2>Marks Management Module</h2>

            <?php if(!empty($message)): ?>
                <div class="alert-msg success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($error)): ?>
                <div class="alert-msg error"><?php echo $error; ?></div>
            <?php endif; ?>

            <fieldset>
                <legend>Enter Student Subject Marks</legend>
                <form action="manage_marks.php" method="POST" class="crud-form">
                    
                    <div class="form-label-group">
                        <label>Select Student:</label>
                        <select name="student_id" required>
                            <option value="">-- Choose Student --</option>
                            <?php while($st = $students_list->fetch_assoc()): ?>
                                <option value="<?php echo $st['id']; ?>"><?php echo $st['id'] . " - " . htmlspecialchars($st['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <input type="text" name="subject_name" placeholder="Subject Name (e.g., Mathematics)" required>
                    <input type="number" name="marks_obtained" placeholder="Marks Obtained" min="0" required>
                    <input type="number" name="total_marks" placeholder="Total Max Marks" min="1" value="100" required>
                    
                    <button type="submit" name="add_marks" class="btn-primary" style="margin-top: 20px;">Submit Marks</button>
                </form>
            </fieldset>

            <h3>Student Performance Dashboard Summary</h3>
            
            <div class="data-table-container">
                <table class="custom-grid-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Subjects Recorded</th>
                            <th>Aggregated Score</th>
                            <th>Calculated Percentage</th>
                            <th>Assigned Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($summary_result && $summary_result->num_rows > 0): ?>
                            <?php while($row = $summary_result->fetch_assoc()): 
                                $pct = ($row['total_max'] > 0) ? round(($row['total_obtained'] / $row['total_max']) * 100, 2) : 0;
                                $grade = calculateGrade($pct);
                            ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo $row['total_subjects']; ?></td>
                                    <td><?php echo $row['total_obtained'] . " / " . $row['total_max']; ?></td>
                                    <td><?php echo $pct; ?>%</td>
                                    <td><strong><?php echo $grade; ?></strong></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" align="center">No academic marks entries recorded yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>