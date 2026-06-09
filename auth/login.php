<?php
// Start the session to track user login status
session_start();

// Include the database connection file
require_once '../config/db.php';

$error = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // SQL query to find user matching both username and password
    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    // If a matching user record is found
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // Store user identity data in session variables
        $_SESSION['user_logged_in'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect user based on their specific access role
        if ($user['role'] == 'admin') {
            header("Location: ../dashboards/adminDashboard.php");
        } else if ($user['role'] == 'student') {
            header("Location: ../dashboards/studentDashboard.php");
        }
        exit();
    } else {
        // Set error message for invalid credentials
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="auth-screen-wrapper">
        
        <div class="auth-card-panel">
            <h2>System Login</h2>
            
            <?php if(!empty($error)): ?>
                <div class="alert-msg error" style="margin-bottom: 20px;"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                
                <div class="auth-form-group">
                    <label>Username:</label>
                    <input type="text" name="username" placeholder="Enter your username" required>
                </div>
                
                <div class="auth-form-group">
                    <label>Password:</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">Login</button>
            </form>
            
            <a href="signup.php" class="auth-footer-link">Don't have an account? Signup here</a>
        </div>
        
    </div>

</body>
</html>