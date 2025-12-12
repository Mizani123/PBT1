<?php
// ========================== LOGOUT PAGE ==========================

// Start session (required to access & destroy session data)
session_start();

// Remove all session variables
session_unset();

// Destroy the session completely
session_destroy();

// Remove the lastVisit cookie by setting expiry time to the past
setcookie("lastVisit", "", time() - 3600, "/");

// Redirect user back to login page after logout
header("Location: login.php");
exit;
?>
