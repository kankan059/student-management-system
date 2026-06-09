<?php
// Include the database connection file
require_once '../config/db.php';

// Include the admin navbar for authentication validation
require_once '../includes/adminNav.php';

$message = "";
$error = "";

// 1. HANDLE ADD NEW COURSE OPERATION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_course'])) {
    $course_name = $_POST['course_name'];
    $course_code = $_POST['course_code'];

    $insert_sql = "INSERT INTO courses (course_name, course_code) VALUES (?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ss", $course_name, $course_code);

    if ($stmt->execute()) {
        $message = "New course added successfully!";
    } else {
        $error = "Failed to add course. Course Code or Name might already exist.";
    }
}

// 2. HANDLE ASSIGN COURSE TO STUDENT OPERATION (WITH ONE-TIME RESTRICTION)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['assign_course'])) {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];

    // CHECK LOGIC: Verify if the student already has an assigned course
    $check_sql = "SELECT course_id FROM students WHERE id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $student_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result()->fetch_assoc();

    if ($check_result['course_id'] !== NULL) {
        // Block action if course_id is already set
        $error = "Access Denied: This student is already enrolled in a course. Course assignment cannot be modified!";
    } else {
        // Proceed with allocation if no course is currently assigned
        $assign_sql = "UPDATE students SET course_id = ? WHERE id = ?";
        $stmt = $conn->prepare($assign_sql);
        $stmt->bind_param("ii", $course_id, $student_id);

        if ($stmt->execute()) {
            $message = "Course successfully assigned to the student profile!";
        } else {
            $error = "Failed to complete course assignment mapping.";
        }
    }
}

// Fetch lists to populate form inputs
$courses_list = $conn->query("SELECT * FROM courses");
$students_list = $conn->query("SELECT id, name FROM students");

// 3. FETCH COMPREHENSIVE STUDENT ENROLLMENT LOG INDEX
$enrollment_sql = "SELECT s.id as student_id, s.name as student_name, c.course_name, c.course_code 
                   FROM students s 
                   INNER JOIN courses c ON s.course_id = c.id";
$enrollment_result = $conn->query($enrollment_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Courses</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="main-content-pane">
            
            <h2>Course Management Module</h2>

            <?php if(!empty($message)): ?>
                <div class="alert-msg success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($error)): ?>
                <div class="alert-msg error"><?php echo $error; ?></div>
            <?php endif; ?>

            <fieldset>
                <legend>Create New Course Curriculum</legend>
                <form action="manage_courses.php" method="POST" class="crud-form">
                    <input type="text" name="course_name" placeholder="Course Title (e.g., BSc IT)" required>
                    <input type="text" name="course_code" placeholder="Unique Course Code" required>
                    <button type="submit" name="add_course" class="btn-primary">Save Course</button>
                </form>
            </fieldset>

            <fieldset>
                <legend>Assign Course Curriculum to Student (One-time Action)</legend>
                <form action="manage_courses.php" method="POST" class="crud-form">
                    
                    <div class="form-label-group">
                        <label>Select Student:</label>
                        <select name="student_id" required>
                            <option value="">-- Choose Student --</option>
                            <?php 
                            $students_list->data_seek(0); // Reset query result pointer
                            while($st = $students_list->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $st['id']; ?>"><?php echo $st['id'] . " - " . htmlspecialchars($st['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-label-group">
                        <label>Select Track Assignment:</label>
                        <select name="course_id" required>
                            <option value="">-- Choose Course --</option>
                            <?php 
                            $courses_list->data_seek(0); // Reset query result pointer
                            while($crs = $courses_list->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $crs['id']; ?>"><?php echo htmlspecialchars($crs['course_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <button type="submit" name="assign_course" class="btn-primary" style="margin-top: 22px;">Map Enrollment</button>
                </form>
            </fieldset>

            <h3>Active Enrolled Student Rosters</h3>
            
            <div class="data-table-container">
                <table class="custom-grid-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Enrolled Course Title</th>
                            <th>Course Reference Code</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($enrollment_result && $enrollment_result->num_rows > 0): ?>
                            <?php while($row = $enrollment_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['student_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['course_code']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" align="center">No active course tracks have been mapped to any student profiles yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>