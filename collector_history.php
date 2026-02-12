<?php
session_start();
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true || $_SESSION["role"] !== "collector") {
  header("Location: login.php");
  exit;
}

// Load collections for this collector
$collectionsFile = 'data/collections.json';
$collections = [];
if (file_exists($collectionsFile)) {
  $collections = json_decode(file_get_contents($collectionsFile), true) ?? [];
}

// Filter collections by this collector
$myCollections = array_filter($collections, function($collection) {
  return $collection['recorded_by'] === $_SESSION['username'];
});

// Sort by date descending
usort($myCollections, function($a, $b) {
  return strtotime($b['payment_date']) - strtotime($a['payment_date']);
});

// Calculate totals
$totalCollected = array_sum(array_column($myCollections, 'amount_paid'));
$thisMonthCollections = array_filter($myCollections, function($collection) {
  return date('Y-m', strtotime($collection['payment_date'])) === date('Y-m');
});
$thisMonthTotal = array_sum(array_column($thisMonthCollections, 'amount_paid'));
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>My Collection History — RAFI Microfinance</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 20px 0; }
    .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .stat-value { font-size: 2em; font-weight: bold; color: #3c7dbf; margin: 10px 0; }
    .stat-label { color: #666; font-size: 0.9em; }
    .history-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-top: 20px; }
    .history-table th, .history-table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
    .history-table th { background: #f8f9fa; font-weight: bold; }
    .history-table tr:hover { background: #f8f9fa; }
    .filter-section { margin: 20px 0; padding: 15px; background: #f9f9f9; border-radius: 8px; }
    .filter-group { display: inline-block; margin-right: 15px; }
    .filter-group label { margin-right: 5px; }
    .filter-group input, .filter-group select { padding: 5px; border: 1px solid #ddd; border-radius: 4px; }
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
          <a class="side-link" href="collector_collections.php">Record Collections</a>
          <a class="side-link active" href="collector_history.php">My Collection History</a>
        </div>
      </aside>

      <section class="content">
        <h2>My Collection History</h2>

        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-label">Total Collected</div>
            <div class="stat-value">₱<?php echo number_format($totalCollected, 2); ?></div>
            <div>All time</div>
          </div>

          <div class="stat-card">
            <div class="stat-label">This Month</div>
            <div class="stat-value">₱<?php echo number_format($thisMonthTotal, 2); ?></div>
            <div><?php echo count($thisMonthCollections); ?> payments</div>
          </div>

          <div class="stat-card">
            <div class="stat-label">Total Payments</div>
            <div class="stat-value"><?php echo count($myCollections); ?></div>
            <div>All time</div>
          </div>
        </div>

        <div class="filter-section">
          <div class="filter-group">
            <label for="date-filter">Filter by Date:</label>
            <input type="date" id="date-filter">
          </div>
          <div class="filter-group">
            <label for="method-filter">Payment Method:</label>
            <select id="method-filter">
              <option value="">All Methods</option>
              <option value="Cash">Cash</option>
              <option value="Bank Transfer">Bank Transfer</option>
              <option value="Check">Check</option>
              <option value="Online Payment">Online Payment</option>
            </select>
          </div>
          <button onclick="clearFilters()" style="padding: 5px 10px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">Clear Filters</button>
        </div>

        <table class="history-table" id="history-table">
          <thead>
            <tr>
              <th>Payment ID</th>
              <th>Date</th>
              <th>Client</th>
              <th>Amount</th>
              <th>Method</th>
              <th>Loan ID</th>
              <th>Notes</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($myCollections as $collection): ?>
              <tr data-date="<?php echo $collection['payment_date']; ?>" data-method="<?php echo $collection['payment_method']; ?>">
                <td><?php echo htmlspecialchars($collection['id']); ?></td>
                <td><?php echo htmlspecialchars($collection['payment_date']); ?></td>
                <td><?php echo htmlspecialchars($collection['client_name']); ?></td>
                <td>₱<?php echo number_format($collection['amount_paid'], 2); ?></td>
                <td><?php echo htmlspecialchars($collection['payment_method']); ?></td>
                <td><?php echo htmlspecialchars($collection['loan_id']); ?></td>
                <td><?php echo htmlspecialchars($collection['notes'] ?? ''); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>


      </section>
    </main>

    <footer class="footer">© RAFI Microfinance</footer>
  </div>

  <script>
    function filterTable() {
      const dateFilter = document.getElementById('date-filter').value;
      const methodFilter = document.getElementById('method-filter').value;
      const rows = document.querySelectorAll('#history-table tbody tr');

      rows.forEach(row => {
        const rowDate = row.getAttribute('data-date');
        const rowMethod = row.getAttribute('data-method');

        const dateMatch = !dateFilter || rowDate === dateFilter;
        const methodMatch = !methodFilter || rowMethod === methodFilter;

        row.style.display = dateMatch && methodMatch ? '' : 'none';
      });
    }

    function clearFilters() {
      document.getElementById('date-filter').value = '';
      document.getElementById('method-filter').value = '';
      filterTable();
    }

    // Add event listeners
    document.getElementById('date-filter').addEventListener('change', filterTable);
    document.getElementById('method-filter').addEventListener('change', filterTable);
  </script>
</body>
</html>
