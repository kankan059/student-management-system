<?php
// Include the database connection file
require_once '../config/db.php';

// Include the admin navbar for authentication and security validation
require_once '../includes/adminNav.php';

$message = "";
$error = "";

// 1. HANDLE ADD NEW STUDENT OPERATION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; // Account password
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Start database transaction to ensure both account and profile are created together
    $conn->begin_transaction();

    try {
        // Insert account credentials into users table
        $user_sql = "INSERT INTO users (username, password, role) VALUES (?, ?, 'student')";
        $user_stmt = $conn->prepare($user_sql);
        $user_stmt->bind_param("ss", $username, $password);
        $user_stmt->execute();

        // Insert personal details into students profile table
        $student_sql = "INSERT INTO students (username, name, email, phone) VALUES (?, ?, ?, ?)";
        $student_stmt = $conn->prepare($student_sql);
        $student_stmt->bind_param("ssss", $username, $name, $email, $phone);
        $student_stmt->execute();

        $conn->commit();
        $message = "Student account and profile added successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Failed to add student. Username might already exist.";
    }
}

// 2. HANDLE DELETE STUDENT OPERATION
if (isset($_GET['delete_username'])) {
    $del_username = $_GET['delete_username'];

    // Deleting from 'users' table automatically removes 'students' row due to CASCADE constraint
    $delete_sql = "DELETE ... FROM users WHERE username = ?";
    $delete_sql = "DELETE FROM users WHERE username = ?";
    $del_stmt = $conn->prepare($delete_sql);
    $del_stmt->bind_param("s", $del_username);
    
    if ($del_stmt->execute()) {
        $message = "Student record deleted successfully!";
    } else {
        $error = "Failed to delete student record.";
    }
}

// 3. HANDLE SEARCH FILTER LOGIC
$search = "";
$search_query = "SELECT * FROM students";

if (isset($_GET['search_btn']) && !empty($_GET['search_keyword'])) {
    $search = $_GET['search_keyword'];
    // Filter records by match with ID or Name
    $search_query = "SELECT * FROM students WHERE id LIKE '%$search%' OR name LIKE '%$search%'";
}

$students_result = $conn->query($search_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="main-content-pane">
            
            <h2>Student Management Module</h2>

            <?php if(!empty($message)): ?>
                <div class="alert-msg success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($error)): ?>
                <div class="alert-msg error"><?php echo $error; ?></div>
            <?php endif; ?>

            <fieldset>
                <legend>Add New Student Account</legend>
                <form action="manageStudent.php" method="POST" class="crud-form">
                    <input type="text" name="username" placeholder="Login Username" required>
                    <input type="password" name="password" placeholder="Login Password" required>
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email Address" required>
                    <input type="text" name="phone" placeholder="Phone Number" required>
                    <button type="submit" name="add_student" class="btn-primary">Save Student</button>
                </form>
            </fieldset>

            <fieldset>
                <legend>Search Student Records</legend>
                <form action="manageStudent.php" method="GET" class="crud-form">
                    <input type="text" name="search_keyword" placeholder="Enter ID or Name" value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" name="search_btn" class="btn-primary">Search</button>
                    <a href="manageStudent.php" class="btn-secondary">Reset</a>
                </form>
            </fieldset>

            <h3>Registered Students Directory</h3>
            
            <div class="data-table-container">
                <table class="custom-grid-table">
                    <thead>
                        <tr>
                            <th>System ID</th>
                            <th>Username Reference</th>
                            <th>Full Name</th>
                            <th>Email Address</th>
                            <th>Phone Number</th>
                            <th>Action Panel</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($students_result->num_rows > 0): ?>
                            <?php while($row = $students_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                    <td>
                                        <a href="edit_student.php?username=<?php echo urlencode($row['username']); ?>" class="table-action-link">Edit Info</a>
                                        <span style="color: var(--accent-warm);"> | </span>
                                        <a href="manageStudent.php?delete_username=<?php echo urlencode($row['username']); ?>" class="table-action-link delete-link" onclick="return confirm('Are you sure you want to completely remove this student record?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" align="center">No student records found in the system.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>