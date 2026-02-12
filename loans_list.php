<?php
session_start();
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
  header("Location: login.php");
  exit;
}

// Load loans data
$loansFile = 'data/loans.json';
$collectionsFile = 'data/collections.json';
$loans = [];
$collections = [];
if (file_exists($loansFile)) {
  $loans = json_decode(file_get_contents($loansFile), true) ?? [];
}
if (file_exists($collectionsFile)) {
  $collections = json_decode(file_get_contents($collectionsFile), true) ?? [];
}

// Get success message
$success = isset($_GET['success']) ? $_GET['success'] : "";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Loan Applications — RAFI Microfinance</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .loans-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .loans-table th, .loans-table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    .loans-table th { background-color: #f2f2f2; font-weight: bold; }
    .loans-table tr:hover { background-color: #f5f5f5; }
    .status-pending { color: #f39c12; font-weight: bold; }
    .status-approved { color: #27ae60; font-weight: bold; }
    .status-rejected { color: #e74c3c; font-weight: bold; }
    .success-message { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
    .btn-new-loan { background: #3c7dbf; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 20px; }
    .btn-new-loan:hover { background: #2b6fb7; }
    .dropdown {
      position: relative;
      display: inline-block;
    }
    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 120px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
      border-radius: 4px;
    }
    .dropdown-content a {
      color: black;
      padding: 8px 12px;
      text-decoration: none;
      display: block;
      border-radius: 4px;
    }
    .dropdown-content a:hover { background-color: #f1f1f1; }
    .dropdown:hover .dropdown-content { display: block; }
    .three-dots {
      cursor: pointer;
      font-size: 18px;
      padding: 5px;
    }
    .header-dropdown {
      position: relative;
      float: right;
    }
    .header-dropdown-content {
      display: none;
      position: absolute;
      right: 0;
      background-color: #f9f9f9;
      min-width: 120px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
      border-radius: 4px;
    }
    .header-dropdown-content a {
      color: black;
      padding: 8px 12px;
      text-decoration: none;
      display: block;
      border-radius: 4px;
    }
    .header-dropdown-content a:hover { background-color: #f1f1f1; }
    /* Removed hover for header dropdown, now handled by JS */
    .btn-approve { background: #27ae60; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; margin-right: 5px; }
    .btn-approve:hover { background: #229954; }
    .btn-reject { background: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
    .btn-reject:hover { background: #c0392b; }
  </style>
</head>
<body class="dashboard">
  <div class="container">
    <header class="header">
      <a class="brand" href="dashboard.php">
        <div style="display: flex; align-items: center;">
          <img src="img/bg-logo.png" alt="Logo" style="height: 40px; margin-right: 10px;">
          <div style="font-weight:700">RAFI Microfinance System</div>
        </div>
      </a>
      <nav class="nav">
        <span class="admin-label">Admin</span>
        <div class="header-dropdown">
          <span class="three-dots">⋮</span>
          <div class="header-dropdown-content">
            <a href="actions/logout.php">Logout</a>
          </div>
        </div>
      </nav>
    </header>

    <main class="dashboard-layout">
      <aside class="sidebar">
        <div class="sidebar-panel">
          <a class="side-link" href="dashboard.php" onclick="event.stopPropagation()">Dashboard</a>
          <a class="side-link" href="client_records.php" onclick="event.stopPropagation()">Client Records</a>
          <a class="side-link active" href="loans_list.php" onclick="event.stopPropagation()">Loan Applications</a>
          <a class="side-link" href="collection.php" onclick="event.stopPropagation()">Daily Collections</a>
          <a class="side-link" href="reports.php" onclick="event.stopPropagation()">Reports</a>
          <a class="side-link" href="loan_formula_verification.php" onclick="event.stopPropagation()">Formula Verification</a>
          <div class="sidebar-section">Payroll Management</div>
        </div>
      </aside>

      <section class="content">
        <h2>Loan Applications</h2>

        <?php if ($success): ?>
          <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <a href="loan.php" class="btn-new-loan">+ New Loan Application</a>

        <?php if (empty($loans)): ?>
          <p>No loan applications found. <a href="loan.php">Create your first application</a>.</p>
        <?php else: ?>
          <table class="loans-table">
            <thead>
              <tr>
                <th>Loan ID</th>
                <th>Client Name</th>
                <th>Loan Type</th>
                <th>Amount (₱)</th>
                <th>Term (Months)</th>
                <th>Monthly Payment (₱)</th>
                <th>Amount to be Paid (₱)</th>
                <th>Total Paid (₱)</th>
                <th>Remaining Balance (₱)</th>
                <th>Status</th>
                <th>Application Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (array_reverse($loans) as $loan): ?>
                <tr>
                  <td><?php echo htmlspecialchars($loan['id']); ?></td>
                  <td><?php echo htmlspecialchars($loan['client_name']); ?></td>
                  <td><?php echo htmlspecialchars($loan['loan_type']); ?></td>
                  <td><?php echo number_format($loan['loan_amount'], 2); ?></td>
                  <td><?php echo $loan['loan_term']; ?></td>
                  <td><?php echo number_format($loan['monthly_payment'], 2); ?></td>
                  <td>
                    <?php
                    // Calculate amount to be paid using standard loan formula with 10% annual interest
                    $loanAmount = $loan['loan_amount'];
                    $termMonths = $loan['loan_term'];
                    $annualRate = 0.10;
                    $monthlyRate = $annualRate / 12;
                    $monthlyPayment = ($monthlyRate * $loanAmount) / (1 - pow(1 + $monthlyRate, -$termMonths));
                    $amountToBePaid = $monthlyPayment * $termMonths;
                    echo number_format($amountToBePaid, 2);
                    ?>
                  </td>
                  <td>
                    <?php
                    // Calculate total paid for this loan
                    $totalPaid = 0;
                    foreach ($collections as $collection) {
                      if ($collection['loan_id'] === $loan['id']) {
                        $totalPaid += $collection['amount_paid'];
                      }
                    }
                    echo number_format($totalPaid, 2);
                    ?>
                  </td>
                  <td>
                    <?php
                    // Calculate remaining balance
                    $remainingBalance = $amountToBePaid - $totalPaid;
                    echo number_format(max(0, $remainingBalance), 2);
                    ?>
                  </td>
                  <td class="status-<?php echo strtolower($loan['status']); ?>"><?php echo htmlspecialchars($loan['status']); ?></td>
                  <td><?php echo htmlspecialchars($loan['application_date']); ?></td>
                  <td>
                    <?php if ($loan['status'] === 'Pending'): ?>
                      <div class="dropdown">
                        <span class="three-dots">⋮</span>
                        <div class="dropdown-content">
                          <a href="actions/approve_loan.php?id=<?php echo urlencode($loan['id']); ?>&action=approve" onclick="return confirm('Are you sure you want to approve this loan?')">Approve</a>
                          <a href="actions/approve_loan.php?id=<?php echo urlencode($loan['id']); ?>&action=reject" onclick="return confirm('Are you sure you want to reject this loan?')">Reject</a>
                        </div>
                      </div>
                    <?php else: ?>
                      N/A
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </section>
    </main>

    <footer class="footer">© RAFI Microfinance</footer>
  </div>

  <script>
    // Toggle header dropdown on click (three-dots or sidebar)
    function toggleHeaderDropdown() {
      var content = document.querySelector('.header-dropdown-content');
      content.style.display = content.style.display === 'block' ? 'none' : 'block';
    }

    // Toggle on three-dots click
    document.querySelector('.header-dropdown .three-dots').addEventListener('click', toggleHeaderDropdown);

    // Toggle on sidebar panel click
    document.querySelector('.sidebar-panel').addEventListener('click', toggleHeaderDropdown);

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
      var dropdown = document.querySelector('.header-dropdown');
      var sidebar = document.querySelector('.sidebar-panel');
      var content = document.querySelector('.header-dropdown-content');
      if (!dropdown.contains(event.target) && !sidebar.contains(event.target)) {
        content.style.display = 'none';
      }
    });
  </script>
</body>
</html>
