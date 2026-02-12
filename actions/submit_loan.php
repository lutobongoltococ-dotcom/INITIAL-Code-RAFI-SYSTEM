<?php
session_start();
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
  header("Location: ../login.php");
  exit;
}

// Get form data
$clientName = trim($_POST["client_name"]);
$clientEmail = trim($_POST["client_email"]);
$clientPhone = trim($_POST["client_phone"]);
$loanAmount = floatval($_POST["loan_amount"]);
$loanType = trim($_POST["loan_type"]);
$loanTerm = intval($_POST["loan_term"]);
$interestRate = floatval($_POST["interest_rate"]);
$applicationDate = trim($_POST["application_date"]);

// Validate data
if (empty($clientName) || empty($clientEmail) || empty($clientPhone) || $loanAmount < 1000 || empty($loanType) || $loanTerm < 1 || $interestRate < 0) {
  die("Invalid data provided.");
}

// Calculate monthly payment using loan formula
// M = P[r(1+r)^n]/[(1+r)^n-1]
$monthlyRate = ($interestRate / 100) / 12;
$monthlyPayment = 0;

if ($monthlyRate > 0) {
  $monthlyPayment = $loanAmount * ($monthlyRate * pow(1 + $monthlyRate, $loanTerm)) / (pow(1 + $monthlyRate, $loanTerm) - 1);
} else {
  $monthlyPayment = $loanAmount / $loanTerm;
}

// Load existing loans
$loansFile = '../data/loans.json';
$loans = [];
if (file_exists($loansFile)) {
  $loans = json_decode(file_get_contents($loansFile), true) ?? [];
}

// Generate unique loan ID
$loanId = 'L' . date('Y') . str_pad(count($loans) + 1, 4, '0', STR_PAD_LEFT);

// Create new loan record
$newLoan = [
  'id' => $loanId,
  'client_name' => $clientName,
  'client_email' => $clientEmail,
  'client_phone' => $clientPhone,
  'loan_amount' => $loanAmount,
  'loan_type' => $loanType,
  'loan_term' => $loanTerm,
  'interest_rate' => $interestRate,
  'monthly_payment' => round($monthlyPayment, 2),
  'status' => 'Pending',
  'application_date' => $applicationDate,
  'created_at' => date('Y-m-d H:i:s')
];

// Add to loans array
$loans[] = $newLoan;

// Save to file
if (file_put_contents($loansFile, json_encode($loans, JSON_PRETTY_PRINT))) {
  // Redirect to loans list with success message
  header("Location: ../loans_list.php?success=1");
  exit;
} else {
  die("Error saving loan application.");
}
?>
