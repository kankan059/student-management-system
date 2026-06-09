<?php
// Start the session
session_start();

// Include the database connection file
require_once '../config/db.php';

$error = "";
$success = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Check if the username already exists in the database
    $check_sql = "SELECT id FROM users WHERE username = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $error = "Username is already taken. Choose another one.";
    } else {
        // Start a database transaction to ensure both queries execute successfully together
        $conn->begin_transaction();

        try {
            // 1. Insert credentials into the users table with 'student' role
            $user_sql = "INSERT INTO users (username, password, role) VALUES (?, ?, 'student')";
            $user_stmt = $conn->prepare($user_sql);
            $user_stmt->bind_param("ss", $username, $password);
            $user_stmt->execute();

            // 2. Insert profile details into the students table linked via username
            $student_sql = "INSERT INTO students (username, name, email, phone) VALUES (?, ?, ?, ?)";
            $student_stmt = $conn->prepare($student_sql);
            $student_stmt->bind_param("ssss", $username, $name, $email, $phone);
            $student_stmt->execute();

            // Commit transaction if both queries work perfectly
            $conn->commit();
            $success = "Registration successful! You can now log in.";
        } catch (Exception $e) {
            // Rollback database changes if any query fails
            $conn->rollback();
            $error = "Something went wrong during registration. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Signup</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="auth-screen-wrapper">
        
        <div class="auth-card-panel" style="max-width: 480px;">
            <h2>Student Registration</h2>
            
            <?php if(!empty($error)): ?>
                <div class="alert-msg error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($success)): ?>
                <div class="alert-msg success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="signup.php" method="POST">
                
                <h3 style="color: var(--primary-dark); font-size: 16px; border-bottom: 1px solid var(--accent-warm); padding-bottom: 6px; margin-bottom: 15px;">Account Credentials</h3>
                
                <div class="auth-form-group">
                    <label>Username:</label>
                    <input type="text" name="username" placeholder="Choose a unique username" required>
                </div>
                
                <div class="auth-form-group" style="margin-bottom: 25px;">
                    <label>Password:</label>
                    <input type="password" name="password" placeholder="Create a strong password" required>
                </div>
                
                <h3 style="color: var(--primary-dark); font-size: 16px; border-bottom: 1px solid var(--accent-warm); padding-bottom: 6px; margin-bottom: 15px;">Personal Details</h3>
                
                <div class="auth-form-group">
                    <label>Full Name:</label>
                    <input type="text" name="name" placeholder="Enter your full name" required>
                </div>
                
                <div class="auth-form-group">
                    <label>Email Address:</label>
                    <input type="email" name="email" placeholder="name@example.com" required>
                </div>
                
                <div class="auth-form-group">
                    <label>Phone Number:</label>
                    <input type="text" name="phone" placeholder="Enter mobile number" required>
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; margin-top: 20px;">Sign Up</button>
            </form>
            
            <a href="login.php" class="auth-footer-link">Already have an account? Login here</a>
        </div>
        
    </div>

</body>
</html>