<?php
// Start session if not already initialized
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Security Guard: Kick out users who are not logged in or are not students
if (!isset($_SESSION['user_logged_in']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<div class="mobile-toggle-header">
    <strong>[ STUDENT PORTAL ]</strong>
    <button class="menu-toggle-btn" onclick="toggleStudentMenu()">☰ Menu</button>
</div>

<nav id="studentSidebarNavigation">
    <div class="sidebar-brand-title">[ STUDENT PORTAL ]</div>
    
    <a href="../dashboards/studentDashboard.php">My Profile</a> 
    <a href="../attendance/view_attendance.php">My Attendance</a> 
    <a href="../marks/view_marks.php">My Report Card</a> 
    <a href="../fees/view_fees.php">Fee Status</a>
    
    <a href="../auth/logout.php" class="logout-action-item">Logout (<?php echo $_SESSION['username']; ?>)</a>
</nav>

<script>
function toggleStudentMenu() {
    var sidebar = document.getElementById("studentSidebarNavigation");
    if (sidebar.classList.contains("show-mobile-sidebar")) {
        sidebar.classList.remove("show-mobile-sidebar");
    } else {
        sidebar.classList.add("show-mobile-sidebar");
    }
}
</script>