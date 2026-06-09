<?php
session_start();

// Agar user logged in hai, to uske role ke mutabik dashboard par bhejo
if (isset($_SESSION['user_logged_in'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboards/admin_dashboard.php");
        exit();
    } else if ($_SESSION['role'] === 'student') {
        header("Location: dashboards/student_dashboard.php");
        exit();
    }
} else {
    // Agar logged in nahi hai, to seedhe login page par bhejo
    header("Location: auth/login.php");
    exit();
}
?>