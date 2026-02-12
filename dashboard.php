<?php
session_start();
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
  header("Location: login.php");
  exit;
}

// Load data for dynamic stats
$loansFile = 'data/loans.json';
$clientsFile = 'data/clients.json';
$collectionsFile = 'data/collections.json';

$loans = [];
$clients = [];
$collections = [];

if (file_exists($loansFile)) {
  $loans = json_decode(file_get_contents($loansFile), true) ?? [];
}

if (file_exists($clientsFile)) {
  $clients = json_decode(file_get_contents($clientsFile), true) ?? [];
}

if (file_exists($collectionsFile)) {
  $collections = json_decode(file_get_contents($collectionsFile), true) ?? [];
}

// Calculate stats
$totalLoans = count($loans);
$activeClients = count(array_filter($clients, function($client) {
  return $client['status'] === 'Active';
}));
$pendingApprovals = count(array_filter($loans, function($loan) {
  return $loan['status'] === 'Pending';
}));
$totalCollected = array_sum(array_column($collections, 'amount_paid'));
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard — RAFI Microfinance</title>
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
          <a class="side-link active" href="dashboard.php">Dashboard</a>
          <a class="side-link" href="client_records.php">Client Records</a>
          <a class="side-link" href="loans_list.php">Loan Applications</a>
          <a class="side-link" href="collection.php">Daily Collections</a>
          <a class="side-link" href="reports.php">Reports</a>
          <div class="sidebar-section">Payroll Management</div>
        </div>
      </aside>

      <section class="content">
        <h2>Dashboard Overview</h2>

        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 20px 0;">
          <div class="stat-card" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="stat-label" style="color: #666; font-size: 0.9em;">Total Loans</div>
            <div class="stat-value" style="font-size: 2em; font-weight: bold; color: #3c7dbf; margin: 10px 0;"><?php echo $totalLoans; ?></div>
            <div>Active applications</div>
          </div>

          <div class="stat-card" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="stat-label" style="color: #666; font-size: 0.9em;">Total Collections</div>
            <div class="stat-value" style="font-size: 2em; font-weight: bold; color: #27ae60; margin: 10px 0;">₱<?php echo number_format($totalCollected, 2); ?></div>
            <div>All time</div>
          </div>

          <div class="stat-card" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="stat-label" style="color: #666; font-size: 0.9em;">Active Clients</div>
            <div class="stat-value" style="font-size: 2em; font-weight: bold; color: #f39c12; margin: 10px 0;"><?php echo $activeClients; ?></div>
            <div>Registered users</div>
          </div>

          <div class="stat-card" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="stat-label" style="color: #666; font-size: 0.9em;">Pending Approvals</div>
            <div class="stat-value" style="font-size: 2em; font-weight: bold; color: #e74c3c; margin: 10px 0;"><?php echo $pendingApprovals; ?></div>
            <div>Require attention</div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px;">
          <div class="card">
            <h3>Recent Activities</h3>
            <div style="max-height: 300px; overflow-y: auto;">
              <?php
              // Get recent activities (last 5 loans)
              $recentLoans = array_slice(array_reverse($loans), 0, 5);
              if (empty($recentLoans)) {
                echo '<div style="padding: 10px; color: #666;">No recent activities</div>';
              } else {
                foreach ($recentLoans as $loan) {
                  $action = $loan['status'] === 'Approved' ? 'Loan Approved' : ($loan['status'] === 'Rejected' ? 'Loan Rejected' : 'Loan Submitted');
                  $color = $loan['status'] === 'Approved' ? '#27ae60' : ($loan['status'] === 'Rejected' ? '#e74c3c' : '#f39c12');
                  echo '<div style="padding: 10px; border-bottom: 1px solid #eee;">';
                  echo '<strong style="color: ' . $color . ';">' . htmlspecialchars($action) . ':</strong> ' . htmlspecialchars($loan['id']) . ' - ' . htmlspecialchars($loan['client_name']) . '<br>';
                  echo '<small style="color: #666;">' . htmlspecialchars($loan['application_date']) . '</small>';
                  echo '</div>';
                }
              }
              ?>
            </div>
          </div>

          <div class="card">
            <h3>Quick Actions</h3>
            <div style="display: flex; flex-direction: column; gap: 10px;">
              <a href="loan.php" class="btn primary" style="text-align: center;">+ New Loan Application</a>
              <a href="client_records.php" class="btn ghost" style="text-align: center;">View Client Records</a>
              <a href="collection.php" class="btn ghost" style="text-align: center;">Record Payment</a>
              <a href="reports.php" class="btn ghost" style="text-align: center;">Generate Report</a>
            </div>
          </div>
        </div>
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
