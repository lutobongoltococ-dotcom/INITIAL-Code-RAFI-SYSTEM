<?php
session_start();

// Only allow POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: ../login.php");
  exit;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

// Credentials for different roles
if ($username === "admin" && $password === "1234") {
  $_SESSION["logged_in"] = true;
  $_SESSION["username"] = $username;
  $_SESSION["role"] = "admin";

  header("Location: ../dashboard.php");
  exit;
} elseif ($username === "collector" && $password === "1234") {
  $_SESSION["logged_in"] = true;
  $_SESSION["username"] = $username;
  $_SESSION["role"] = "collector";

  header("Location: ../collector_dashboard.php");
  exit;
}

// Wrong login
header("Location: ../login.php?error=1");
exit;
