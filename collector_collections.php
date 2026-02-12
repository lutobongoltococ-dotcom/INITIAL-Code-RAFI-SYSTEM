<?php
session_start();
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true || $_SESSION["role"] !== "collector") {
  header("Location: login.php");
  exit;
}

// Handle form submission
$success = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $loanId = trim($_POST["loan_id"]);
  $clientName = trim($_POST["client_name"]);
  $amountPaid = floatval($_POST["amount_paid"]);
  $paymentDate = trim($_POST["payment_date"]);
  $paymentMethod = trim($_POST["payment_method"]);
  $notes = trim($_POST["notes"] ?? "");

  // Validate
  if (!empty($loanId) && !empty($clientName) && $amountPaid > 0 && !empty($paymentDate) && !empty($paymentMethod)) {
    // Load existing collections
    $collectionsFile = 'data/collections.json';
    $collections = [];
    if (file_exists($collectionsFile)) {
      $collections = json_decode(file_get_contents($collectionsFile), true) ?? [];
    }

    // Generate payment ID
    $paymentId = 'P' . date('Y') . str_pad(count($collections) + 1, 4, '0', STR_PAD_LEFT);

    // Create record
    $newCollection = [
      'id' => $paymentId,
      'loan_id' => $loanId,
      'client_name' => $clientName,
      'amount_paid' => $amountPaid,
      'payment_date' => $paymentDate,
      'payment_method' => $paymentMethod,
      'notes' => $notes,
      'recorded_at' => date('Y-m-d H:i:s'),
      'recorded_by' => $_SESSION["username"]
    ];

    // Save
    $collections[] = $newCollection;
    if (file_put_contents($collectionsFile, json_encode($collections, JSON_PRETTY_PRINT))) {
      $success = "Payment recorded successfully!";
    }
  }
}

// Load loans for dropdown
$loansFile = 'data/loans.json';
$loans = [];
if (file_exists($loansFile)) {
  $loans = json_decode(file_get_contents($loansFile), true) ?? [];
}

// Load collections to calculate remaining balances
$collectionsFile = 'data/collections.json';
$collections = [];
if (file_exists($collectionsFile)) {
  $collections = json_decode(file_get_contents($collectionsFile), true) ?? [];
}

// Calculate remaining balance for each loan
foreach ($loans as &$loan) {
  $loanId = $loan['id'];
  $totalPaid = 0;
  foreach ($collections as $collection) {
    if ($collection['loan_id'] === $loanId) {
      $totalPaid += $collection['amount_paid'];
    }
  }
  $loan['remaining_balance'] = $loan['loan_amount'] - $totalPaid;
}
unset($loan);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Record Collections — RAFI Microfinance</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .collection-form { max-width: 600px; margin: 20px auto; padding: 20px; background: #f9f9f9; border-radius: 8px; }
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; font-weight: bold; }
    input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
    .btn-submit { background: #3c7dbf; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
    .btn-submit:hover { background: #2b6fb7; }
    .success-message { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
  </style>
</head>
<body class="dashboard">
  <div class="container">
    <header class="header">
      <a class="brand" href="collector_dashboard.php">
        <div style="display: flex; align-items: center;">
          <img src="img/bg-logo.png" alt="Logo" style="height: 40px; margin-right: 10px;">
          <div style="font-weight:700">RAFI Collections</div>
        </div>
      </a>
      <nav class="nav">
        <span class="admin-label">Collector</span>
        <a href="actions/logout.php" class="primary">Logout</a>
      </nav>
    </header>

    <main class="dashboard-layout">
      <aside class="sidebar">
        <div class="sidebar-panel">
          <a class="side-link" href="collector_dashboard.php">Dashboard</a>
          <a class="side-link active" href="collector_collections.php">Record Collections</a>
          <a class="side-link" href="collector_history.php">My Collection History</a>
        </div>
      </aside>

      <section class="content">
        <h2>Record Payment Collection</h2>

        <?php if ($success): ?>
          <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="collection-form">
          <form method="POST" onsubmit="return validateForm()">
            <div class="form-group">
              <label for="loan_id">Select Loan:</label>
              <select id="loan_id" name="loan_id" required onchange="updateClientInfo()">
                <option value="">Choose a loan...</option>
                <?php foreach ($loans as $loan): ?>
                  <option value="<?php echo $loan['id']; ?>" data-client="<?php echo htmlspecialchars($loan['client_name']); ?>" data-amount="<?php echo $loan['monthly_payment']; ?>" data-balance="<?php echo $loan['remaining_balance']; ?>">
                    <?php echo $loan['id'] . ' - ' . htmlspecialchars($loan['client_name']) . ' (₱' . number_format($loan['monthly_payment'], 2) . '/month)'; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label for="client_name">Client Name:</label>
              <input type="text" id="client_name" name="client_name" readonly>
            </div>

            <div class="form-group">
              <label for="amount_paid">Amount Paid (₱):</label>
              <input type="number" id="amount_paid" name="amount_paid" min="0.01" step="0.01" required>
            </div>

            <div class="form-group">
              <label for="payment_date">Payment Date:</label>
              <input type="date" id="payment_date" name="payment_date" required>
            </div>

            <div class="form-group">
              <label for="payment_method">Payment Method:</label>
              <select id="payment_method" name="payment_method" required>
                <option value="">Select method</option>
                <option value="Cash">Cash</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Check">Check</option>
                <option value="Online Payment">Online Payment</option>
              </select>
            </div>

            <div class="form-group">
              <label for="notes">Notes (Optional):</label>
              <input type="text" id="notes" name="notes" placeholder="Additional notes...">
            </div>

            <button type="submit" class="btn-submit">Record Payment</button>
          </form>
        </div>
      </section>
    </main>

    <footer class="footer">© RAFI Microfinance</footer>
  </div>

  <script>
    function validateForm() {
      const amount = parseFloat(document.getElementById('amount_paid').value);
      const select = document.getElementById('loan_id');
      const selectedOption = select.options[select.selectedIndex];

      if (amount <= 0) {
        alert('Amount paid must be greater than 0');
        return false;
      }

      if (selectedOption.value) {
        const remainingBalance = parseFloat(selectedOption.getAttribute('data-balance'));
        if (amount > remainingBalance) {
          alert('Amount paid (₱' + amount.toFixed(2) + ') cannot exceed remaining balance (₱' + remainingBalance.toFixed(2) + ')');
          return false;
        }
      }

      return true;
    }

    function updateClientInfo() {
      const select = document.getElementById('loan_id');
      const clientInput = document.getElementById('client_name');
      const amountInput = document.getElementById('amount_paid');
      const selectedOption = select.options[select.selectedIndex];

      if (selectedOption.value) {
        clientInput.value = selectedOption.getAttribute('data-client');
        const remainingBalance = parseFloat(selectedOption.getAttribute('data-balance'));

        // Set max attribute to prevent overpayment
        amountInput.max = remainingBalance;
        amountInput.placeholder = 'Max: ₱' + remainingBalance.toFixed(2);
      } else {
        clientInput.value = '';
        amountInput.max = '';
        amountInput.placeholder = '';
      }
    }

    // Set default payment date to today
    document.getElementById('payment_date').valueAsDate = new Date();
  </script>
</body>
</html>
