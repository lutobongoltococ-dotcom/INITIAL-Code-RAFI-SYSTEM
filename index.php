<?php
session_start();

// If already logged in, go to dashboard
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
  header("Location: dashboard.php");
  exit;
}

// If not logged in, redirect to login page
header("Location: login.php");
exit;
?>
