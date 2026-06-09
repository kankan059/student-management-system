<?php
// Include the database connection file
require_once '../config/db.php';

// Include the admin navbar for authentication and security validation
require_once '../includes/adminNav.php';

$message = "";
$error = "";

// Check if username is passed in the URL
if (!isset($_GET['username']) || empty($_GET['username'])) {
    header("Location: manageStudent.php");
    exit();
}

$target_username = $_GET['username'];

// 1. HANDLE UPDATE FORM SUBMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_student'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Update the record in the students profile table
    $update_sql = "UPDATE students SET name = ?, email = ?, phone = ? WHERE username = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssss", $name, $email, $phone, $target_username);

    if ($update_stmt->execute()) {
        $message = "Student information updated successfully!";
    } else {
        $error = "Failed to update student information.";
    }
}

// 2. FETCH CURRENT STUDENT DATA TO PRE-FILL THE FORM
$fetch_sql = "SELECT * FROM students WHERE username = ?";
$fetch_stmt = $conn->prepare($fetch_sql);
$fetch_stmt->bind_param("s", $target_username);
$fetch_stmt->execute();
$result = $fetch_stmt->get_result();

if ($result->num_rows == 1) {
    $student = $result->fetch_assoc();
} else {
    // Redirect back if the student record doesn't exist
    header("Location: manageStudent.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student Info</title>
</head>
<body>
    <h2>Edit Student Information</h2>

    <a href="manageStudent.php">Back to Student Directory</a>
    <br><br>

    <?php if(!empty($message)) { echo "<p style='color:green;'>$message</p>"; } ?>
    <?php if(!empty($error)) { echo "<p style='color:red;'>$error</p>"; } ?>

    <fieldset>
        <legend>Modify Profile for Account: <?php echo htmlspecialchars($target_username); ?></legend>
        <form action="edit_student.php?username=<?php echo urlencode($target_username); ?>" method="POST">
            
            <label>Full Name:</label><br>
            <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required><br><br>
            
            <label>Email Address:</label><br>
            <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required><br><br>
            
            <label>Phone Number:</label><br>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>" required><br><br>
            
            <button type="submit" name="update_student">Update Records</button>
        </form>
    </fieldset>
</body>
</html>