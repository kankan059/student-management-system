<?php
// Initialize the session to access active data
session_start();

// Clear all variables currently stored in the session
session_unset();

// Completely destroy the current session instance
session_destroy();

// Redirect back to the unified login page
header("Location: login.php");
exit();
?>