<?php
// Include the database connection file
require_once '../config/db.php';

// Include the student navbar which handles session validation and security checks
require_once '../includes/studentNav.php';

// Fetch the logged-in student's username from the active session
$current_user = $_SESSION['username'];

// Initialize default fallback values for the profile fields
$student_id = "Not Assigned";
$student_name = "Not Available";
$student_email = "Not Available";
$student_phone = "Not Available";
$course_name = "Not Enrolled";

// SQL query to fetch student profile data along with their course assignment using a LEFT JOIN
$sql = "SELECT s.id, s.name, s.email, s.phone, c.course_name 
        FROM students s 
        LEFT JOIN courses c ON s.course_id = c.id 
        WHERE s.username = ?";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $current_user);
$stmt->execute();
$result = $stmt->get_result();

// If the profile record is found, map the values to our variables
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $student_id = $row['id'];
    $student_name = $row['name'];
    $student_email = $row['email'];
    $student_phone = $row['phone'];
    if (!empty($row['course_name'])) {
        $course_name = $row['course_name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="main-content-pane">
            
            <h2>My Personal Profile</h2>

            <fieldset>
                <legend>Profile Details Account: <?php echo htmlspecialchars($current_user); ?></legend>
                
                <table class="profile-info-table">
                    <tr>
                        <td><strong>System Student ID:</strong></td>
                        <td><?php echo $student_id; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Full Name:</strong></td>
                        <td><?php echo htmlspecialchars($student_name); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Email Address:</strong></td>
                        <td><?php echo htmlspecialchars($student_email); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Phone Number:</strong></td>
                        <td><?php echo htmlspecialchars($student_phone); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Enrolled Course Track:</strong></td>
                        <td><strong><?php echo htmlspecialchars($course_name); ?></strong></td>
                    </tr>
                </table>
            </fieldset>

            <div class="instruction-highlight-box">
                <strong>💡 Note:</strong> If any information is incorrect or your course track is unassigned, please contact the system administrator to update your profile data.
            </div>

        </div>
    </div>

</body>
</html>