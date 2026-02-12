<?php
session_start();
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true || $_SESSION["role"] !== "admin") {
  header("Location: login.php");
  exit;
}

// Load collections for summary
$collectionsFile = 'data/collections.json';
$collections = [];
if (file_exists($collectionsFile)) {
  $collections = json_decode(file_get_contents($collectionsFile), true) ?? [];
}

// Calculate summary stats
$totalCollected = array_sum(array_column($collections, 'amount_paid'));
$thisMonthCollections = array_filter($collections, function($collection) {
  return date('Y-m', strtotime($collection['payment_date'])) === date('Y-m');
});
$thisMonthTotal = array_sum(array_column($thisMonthCollections, 'amount_paid'));
$todayCollections = array_filter($collections, function($collection) {
  return $collection['payment_date'] === date('Y-m-d');
});
$todayTotal = array_sum(array_column($todayCollections, 'amount_paid'));

// Group by collector
$collectorStats = [];
foreach ($collections as $collection) {
  $collector = $collection['recorded_by'];
  if (!isset($collectorStats[$collector])) {
    $collectorStats[$collector] = ['total' => 0, 'count' => 0];
  }
  $collectorStats[$collector]['total'] += $collection['amount_paid'];
  $collectorStats[$collector]['count']++;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Daily Collections — RAFI Microfinance</title>
  <link rel="stylesheet" href="style.css">
  <style>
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
    .three-dots {
      cursor: pointer;
      font-size: 18px;
      padding: 5px;
    }
    .collection-form { max-width: 600px; margin: 20px auto; padding: 20px; background: #f9f9f9; border-radius: 8px; }
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; font-weight: bold; }
    input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
    .btn-submit { background: #3c7dbf; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
    .btn-submit:hover { background: #2b6fb7; }
    .collections-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .collections-table th, .collections-table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    .collections-table th { background-color: #f2f2f2; font-weight: bold; }
    .collections-table tr:hover { background-color: #f5f5f5; }
    .success-message { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
    .section { margin-bottom: 40px; }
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
          <a class="side-link" href="loans_list.php" onclick="event.stopPropagation()">Loan Applications</a>
          <a class="side-link active" href="collection.php" onclick="event.stopPropagation()">Daily Collections</a>
          <a class="side-link" href="reports.php" onclick="event.stopPropagation()">Reports</a>
          <div class="sidebar-section">Payroll Management</div>
        </div>
      </aside>

      <section class="content">
        <div class="section">
          <h2>Collections Summary</h2>

          <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 20px 0;">
            <div class="stat-card" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
              <div class="stat-label" style="color: #666; font-size: 0.9em;">Today's Collections</div>
              <div class="stat-value" style="font-size: 2em; font-weight: bold; color: #3c7dbf; margin: 10px 0;">₱<?php echo number_format($todayTotal, 2); ?></div>
              <div><?php echo count($todayCollections); ?> payments</div>
            </div>

            <div class="stat-card" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
              <div class="stat-label" style="color: #666; font-size: 0.9em;">This Month</div>
              <div class="stat-value" style="font-size: 2em; font-weight: bold; color: #3c7dbf; margin: 10px 0;">₱<?php echo number_format($thisMonthTotal, 2); ?></div>
              <div><?php echo count($thisMonthCollections); ?> payments</div>
            </div>

            <div class="stat-card" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
              <div class="stat-label" style="color: #666; font-size: 0.9em;">Total Collected</div>
              <div class="stat-value" style="font-size: 2em; font-weight: bold; color: #3c7dbf; margin: 10px 0;">₱<?php echo number_format($totalCollected, 2); ?></div>
              <div>All time</div>
            </div>
          </div>

          <h3>Collections by Collector</h3>
          <table class="collections-table">
            <thead>
              <tr>
                <th>Collector</th>
                <th>Total Amount</th>
                <th>Number of Payments</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($collectorStats as $collector => $stats): ?>
                <tr>
                  <td><?php echo htmlspecialchars($collector); ?></td>
                  <td>₱<?php echo number_format($stats['total'], 2); ?></td>
                  <td><?php echo $stats['count']; ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="section">
          <h2>All Payment History</h2>
          <?php if (!empty($collections)): ?>
            <table class="collections-table">
              <thead>
                <tr>
                  <th>Payment ID</th>
                  <th>Loan ID</th>
                  <th>Client Name</th>
                  <th>Amount Paid</th>
                  <th>Payment Date</th>
                  <th>Method</th>
                  <th>Notes</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (array_reverse($collections) as $collection): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($collection['id']); ?></td>
                    <td><?php echo htmlspecialchars($collection['loan_id']); ?></td>
                    <td><?php echo htmlspecialchars($collection['client_name']); ?></td>
                    <td>₱<?php echo number_format($collection['amount_paid'], 2); ?></td>
                    <td><?php echo htmlspecialchars($collection['payment_date']); ?></td>
                    <td><?php echo htmlspecialchars($collection['payment_method']); ?></td>
                    <td><?php echo htmlspecialchars($collection['notes'] ?? ''); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
      </section>
    </main>

    <footer class="footer">© RAFI Microfinance</footer>
  </div>

  <script>
    function validateForm() {
      const amount = document.getElementById('amount_paid').value;
      if (amount <= 0) {
        alert('Amount paid must be greater than 0');
        return false;
      }
      return true;
    }

    function updateClientInfo() {
      const select = document.getElementById('loan_id');
      const clientInput = document.getElementById('client_name');
      const selectedOption = select.options[select.selectedIndex];

      if (selectedOption.value) {
        clientInput.value = selectedOption.getAttribute('data-client');
      } else {
        clientInput.value = '';
      }
    }

    // Set default payment date to today
    document.getElementById('payment_date').valueAsDate = new Date();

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
