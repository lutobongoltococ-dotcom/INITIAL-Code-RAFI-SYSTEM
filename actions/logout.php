<?php
session_start();        // Start session
session_destroy();      // Remove all session data

// Redirect back to login page
header("Location: ../login.php");
exit;
?>
