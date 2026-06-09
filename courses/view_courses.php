<?php
// Include the database connection file
require_once '../config/db.php';

// Include the student navbar for session verification and validation
require_once '../includes/studentNav.php';

$current_user = $_SESSION['username'];

// Fetch course information for the logged-in student profile using a combined JOIN query
$course_query = "SELECT c.course_name, c.course_code 
                 FROM students s 
                 INNER JOIN courses c ON s.course_id = c.id 
                 WHERE s.username = ?";
$stmt = $conn->prepare($course_query);
$stmt->bind_param("s", $current_user);
$stmt->execute();
$result = $stmt->get_result();

$enrolled = false;
if ($result->num_rows == 1) {
    $course_data = $result->fetch_assoc();
    $enrolled = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Course Profile</title>
</head>
<body>
    <h2>My Enrollment Status</h2>

    <fieldset>
        <legend>Current Program Allocation</legend>
        <?php if ($enrolled): ?>
            <table border="0" cellpadding="6">
                <tr>
                    <td><strong>Assigned Program Title:</strong></td>
                    <td><?php echo htmlspecialchars($course_data['course_name']); ?></td>
                </tr>
                <tr>
                    <td><strong>Official Course Code:</strong></td>
                    <td><?php echo htmlspecialchars($course_data['course_code']); ?></td>
                </tr>
            </table>
        <?php else: ?>
            <p style="color: orange;"><strong>Notice:</strong> You have not been mapped to any active academic program course track yet. Please contact the administrator.</p>
        <?php endif; ?>
    </fieldset>
</body>
</html>