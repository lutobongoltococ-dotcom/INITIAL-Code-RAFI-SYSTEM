<?php
session_start();
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
  header("Location: login.php");
  exit;
}

// Load clients data
$clientsFile = 'data/clients.json';
$loansFile = 'data/loans.json';
$collectionsFile = 'data/collections.json';

$clients = [];
$loans = [];
$collections = [];

if (file_exists($clientsFile)) {
  $clients = json_decode(file_get_contents($clientsFile), true) ?? [];
}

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
  <title>Client Records — RAFI Microfinance</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .clients-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .clients-table th, .clients-table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    .clients-table th { background-color: #f2f2f2; font-weight: bold; }
    .clients-table tr:hover { background-color: #f5f5f5; }
    .status-active { color: #27ae60; font-weight: bold; }
    .status-inactive { color: #e74c3c; font-weight: bold; }
    .success-message { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
    .btn-new-client { background: #3c7dbf; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 20px; }
    .btn-new-client:hover { background: #2b6fb7; }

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
          <a class="side-link active" href="client_records.php" onclick="event.stopPropagation()">Client Records</a>
          <a class="side-link" href="loans_list.php" onclick="event.stopPropagation()">Loan Applications</a>
          <a class="side-link" href="collection.php" onclick="event.stopPropagation()">Daily Collections</a>
          <a class="side-link" href="reports.php" onclick="event.stopPropagation()">Reports</a>
          <a class="side-link" href="loan_formula_verification.php" onclick="event.stopPropagation()">Formula Verification</a>
          <div class="sidebar-section">Payroll Management</div>
        </div>
      </aside>

      <section class="content">
        <h2>Client Records</h2>

        <?php if ($success): ?>
          <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <a href="#" class="btn-new-client">+ Add New Client</a>

        <?php if (empty($clients)): ?>
          <p>No client records found. <a href="#">Add your first client</a>.</p>
        <?php else: ?>
          <table class="clients-table">
            <thead>
              <tr>
                <th>Client ID</th>
                <th>Name</th>
                <th>Client Email</th>
                <th>Phone</th>
                <th>Occupation</th>
                <th>Credit Score</th>
                <th>Status</th>
                <th>Registration Date</th>
                <th>Total Remaining Balance</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (array_reverse($clients) as $client): ?>
                <tr>
                  <td><?php echo htmlspecialchars($client['id']); ?></td>
                  <td><?php echo htmlspecialchars($client['name']); ?></td>
                  <td><?php echo htmlspecialchars($client['client_email']); ?></td>
                  <td><?php echo htmlspecialchars($client['phone']); ?></td>
                  <td><?php echo htmlspecialchars($client['occupation']); ?></td>
                  <td><?php echo $client['credit_score']; ?></td>
                  <td class="status-<?php echo strtolower($client['status']); ?>"><?php echo htmlspecialchars($client['status']); ?></td>
                  <td><?php echo htmlspecialchars($client['registration_date']); ?></td>
                  <td>
                    <?php
                    // Calculate total remaining balance for this client based on amount to be paid
                    $clientEmail = $client['client_email'];
                    $totalRemaining = 0;

                    // Find all approved loans for this client
                    foreach ($loans as $loan) {
                      if ($loan['client_email'] === $clientEmail && $loan['status'] === 'Approved') {
                        // Calculate amount to be paid using standard loan formula with 10% annual interest
                        $loanAmount = $loan['loan_amount'];
                        $termMonths = $loan['loan_term'];
                        $annualRate = 0.10;
                        $monthlyRate = $annualRate / 12;
                        $monthlyPayment = ($monthlyRate * $loanAmount) / (1 - pow(1 + $monthlyRate, -$termMonths));
                        $totalAmountToBePaid = $monthlyPayment * $termMonths;

                        $totalPaid = 0;

                        // Sum all payments made for this loan
                        foreach ($collections as $collection) {
                          if ($collection['loan_id'] === $loan['id']) {
                            $totalPaid += $collection['amount_paid'];
                          }
                        }

                        $totalRemaining += ($totalAmountToBePaid - $totalPaid);
                      }
                    }

                    echo '₱' . number_format($totalRemaining, 2);
                    ?>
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
