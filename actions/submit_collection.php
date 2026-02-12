<?php
session_start();
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
  header("Location: ../login.php");
  exit;
}

// Check if user is collector
if ($_SESSION["role"] !== "collector") {
  header("Location: ../login.php");
  exit;
}

// Get form data
$loanId = trim($_POST["loan_id"]);
$clientName = trim($_POST["client_name"]);
$amountPaid = floatval($_POST["amount_paid"]);
$paymentDate = trim($_POST["payment_date"]);
$paymentMethod = trim($_POST["payment_method"]);
$notes = trim($_POST["notes"] ?? "");

// Validate data
if (empty($loanId) || empty($clientName) || $amountPaid <= 0 || empty($paymentDate) || empty($paymentMethod)) {
  die("Invalid data provided.");
}

// Load existing collections
$collectionsFile = '../data/collections.json';
$collections = [];
if (file_exists($collectionsFile)) {
  $collections = json_decode(file_get_contents($collectionsFile), true) ?? [];
}

// Generate unique payment ID
$paymentId = 'P' . date('Y') . str_pad(count($collections) + 1, 4, '0', STR_PAD_LEFT);

// Create new collection record
$newCollection = [
  'id' => $paymentId,
  'loan_id' => $loanId,
  'client_name' => $clientName,
  'amount_paid' => $amountPaid,
  'payment_date' => $paymentDate,
  'payment_method' => $paymentMethod,
  'notes' => $notes,
  'recorded_at' => date('Y-m-d H:i:s'),
  'recorded_by' => $_SESSION["username"] ?? 'admin'
];

// Add to collections array
$collections[] = $newCollection;

// Save to file
if (file_put_contents($collectionsFile, json_encode($collections, JSON_PRETTY_PRINT))) {
  // Redirect to collections page with success message
  header("Location: ../collection.php?success=1");
  exit;
} else {
  die("Error saving payment record.");
}
?>
