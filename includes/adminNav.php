<?php
// Start session if not already initialized
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Security Guard: Kick out users who are not logged in or are not admins
if (!isset($_SESSION['user_logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<div class="mobile-toggle-header">
    <strong>[ ADMIN PORTAL ]</strong>
    <button class="menu-toggle-btn" onclick="toggleMobileMenu()">☰ Menu</button>
</div>

<nav id="sidebarNavigation">
    <div class="sidebar-brand-title">[ ADMIN PORTAL ]</div>
    
    <a href="../dashboards/adminDashboard.php">Dashboard</a>
    <a href="../students/manageStudent.php">Student Management</a>
    <a href="../attendance/manage_attendance.php">Attendance</a>
    <a href="../marks/manage_marks.php">Marks Management</a>
    <a href="../courses/manage_courses.php">Course Management</a>
    <a href="../fees/manage_fees.php">Fee Management</a>
    <a href="../reports/generate_reports.php">Reports</a>
    
    <a href="../auth/logout.php" class="logout-action-item">Logout (<?php echo $_SESSION['username']; ?>)</a>
</nav>

<script>
function toggleMobileMenu() {
    var sidebar = document.getElementById("sidebarNavigation");
    if (sidebar.classList.contains("show-mobile-sidebar")) {
        sidebar.classList.remove("show-mobile-sidebar");
    } else {
        sidebar.classList.add("show-mobile-sidebar");
    }
}
</script>