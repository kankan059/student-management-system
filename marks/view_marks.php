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

    // 2. FETCH INDIVIDUAL SUBJECT MARKS RECORDS
    $marks_query = "SELECT subject_name, marks_obtained, total_marks FROM marks WHERE student_id = ?";
    $marks_stmt = $conn->prepare($marks_query);
    $marks_stmt->bind_param("i", $student_id);
    $marks_stmt->execute();
    $report_result = $marks_stmt->get_result();

    $sum_obtained = 0;
    $sum_max = 0;
    $subject_records = [];

    while ($row = $report_result->fetch_assoc()) {
        $sum_obtained += $row['marks_obtained'];
        $sum_max += $row['total_marks'];
        $subject_records[] = $row;
    }

    $final_percentage = ($sum_max > 0) ? round(($sum_obtained / $sum_max) * 100, 2) : 0;
    
    if ($final_percentage >= 90) $final_grade = 'A+';
    else if ($final_percentage >= 80) $final_grade = 'A';
    else if ($final_percentage >= 70) $final_grade = 'B';
    else if ($final_percentage >= 60) $final_grade = 'C';
    else if ($final_percentage >= 45) $final_grade = 'D';
    else $final_grade = 'F';

} else {
    die("Error: Student record profile could not be localized.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Report Card</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="main-content-pane">
            
            <button class="btn-primary no-print-btn" onclick="window.print()" style="margin-bottom: 25px;">Print Report Card</button>

            <h2>Official Student Report Card</h2>

            <fieldset>
                <legend>Cumulative Performance Summary</legend>
                <div class="score-flex-box">
                    <p>Aggregate Score: <strong><?php echo $sum_obtained . " / " . $sum_max; ?></strong></p>
                    <p>Final Cumulative Percentage: <strong><?php echo $final_percentage; ?>%</strong></p>
                    <p>Final Allocated Grade: <strong class="status-badge present"><?php echo $final_grade; ?></strong></p>
                </div>
            </fieldset>

            <h3>Subject Breakdown Sheets</h3>
            
            <div class="data-table-container">
                <table class="custom-grid-table">
                    <thead>
                        <tr>
                            <th>Subject Name</th>
                            <th>Marks Obtained</th>
                            <th>Maximum Marks</th>
                            <th>Subject Percentage Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($subject_records) > 0): ?>
                            <?php foreach($subject_records as $record): 
                                $sub_pct = round(($record['marks_obtained'] / $record['total_marks']) * 100, 2);
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($record['subject_name']); ?></td>
                                    <td><?php echo $record['marks_obtained']; ?></td>
                                    <td><?php echo $record['total_marks']; ?></td>
                                    <td><?php echo $sub_pct; ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" align="center">No subject marks statements have been published.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>