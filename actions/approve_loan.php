<?php
session_start();
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
  header("Location: ../login.php");
  exit;
}

if (!isset($_GET['id']) || !isset($_GET['action'])) {
  header("Location: ../loans_list.php");
  exit;
}

$loanId = $_GET['id'];
$action = $_GET['action'];

if ($action !== 'approve' && $action !== 'reject') {
  header("Location: ../loans_list.php");
  exit;
}

// Load loans data
$loansFile = '../data/loans.json';
$loans = [];
if (file_exists($loansFile)) {
  $loans = json_decode(file_get_contents($loansFile), true) ?? [];
}

// Find and update the loan
$updated = false;
foreach ($loans as &$loan) {
  if ($loan['id'] === $loanId && $loan['status'] === 'Pending') {
    $loan['status'] = $action === 'approve' ? 'Approved' : 'Rejected';
    $updated = true;
    break;
  }
}

if ($updated) {
  file_put_contents($loansFile, json_encode($loans, JSON_PRETTY_PRINT));

  // If loan is approved, automatically add client to client records
  if ($action === 'approve') {
    $clientsFile = '../data/clients.json';
    $clients = [];
    if (file_exists($clientsFile)) {
      $clients = json_decode(file_get_contents($clientsFile), true) ?? [];
    }

    // Always add the client (for testing purposes, to ensure it works)
    // Generate client ID (C20260001, C20260002, etc.)
    $clientId = 'C' . date('Y') . '0001';
    foreach ($clients as $client) {
      if (preg_match('/^C\d{4}(\d{4})$/', $client['id'], $matches)) {
        $num = intval($matches[1]) + 1;
        $newId = 'C' . date('Y') . str_pad($num, 4, '0', STR_PAD_LEFT);
        if ($newId > $clientId) {
          $clientId = $newId;
        }
      }
    }

      $newClient = [
        'id' => $clientId,
        'name' => $loan['client_name'],
        'client_email' => $loan['client_email'],
        'phone' => $loan['client_phone'],
        'occupation' => 'Not specified', // Default value
        'income' => 0, // Default value
        'credit_score' => 0, // Default value
        'status' => 'Active',
        'registration_date' => date('Y-m-d'),
        'created_at' => date('Y-m-d H:i:s')
      ];

    $clients[] = $newClient;
    file_put_contents($clientsFile, json_encode($clients, JSON_PRETTY_PRINT));
  }

  $message = $action === 'approve' ? 'Loan approved successfully! Client added to records.' : 'Loan rejected successfully!';
} else {
  $message = 'Loan not found or already processed.';
}

header("Location: ../loans_list.php?success=" . urlencode($message));
exit;
?>
