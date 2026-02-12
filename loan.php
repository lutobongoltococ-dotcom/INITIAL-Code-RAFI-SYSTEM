<?php
session_start();
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Loan Application — RAFI Microfinance</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .loan-form { max-width: 600px; margin: 20px auto; padding: 20px; background: #f9f9f9; border-radius: 8px; }
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; font-weight: bold; }
    input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
    .btn-submit { background: #3c7dbf; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
    .btn-submit:hover { background: #2b6fb7; }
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
        <a href="actions/logout.php" class="primary">Logout</a>
      </nav>
    </header>

    <main class="dashboard-layout">
      <aside class="sidebar">
        <div class="sidebar-panel">
          <a class="side-link" href="dashboard.php">Dashboard</a>
          <a class="side-link" href="#">Client Records</a>
          <a class="side-link active" href="loan.php">Loan Applications</a>
          <a class="side-link" href="collection.php">Daily Collections</a>
          <a class="side-link" href="reports.php">Reports</a>
          <div class="sidebar-section">Payroll Management</div>
        </div>
      </aside>

      <section class="content">
        <div class="loan-form">
          <h2>Loan Application</h2>
          <form method="POST" action="actions/submit_loan.php" onsubmit="return validateForm()">
            <div class="form-group">
              <label for="client_name">Client Name:</label>
              <input type="text" id="client_name" name="client_name" required>
            </div>

            <div class="form-group">
              <label for="client_email">Client Email:</label>
              <input type="email" id="client_email" name="client_email" required>
            </div>

            <div class="form-group">
              <label for="client_phone">Client Phone:</label>
              <input type="tel" id="client_phone" name="client_phone" required>
            </div>

            <div class="form-group">
              <label for="loan_amount">Loan Amount (₱):</label>
              <input type="number" id="loan_amount" name="loan_amount" min="1000" step="0.01" required>
            </div>

            <div class="form-group">
              <label for="loan_type">Loan Type:</label>
              <select id="loan_type" name="loan_type" required>
                <option value="">Select Type</option>
                <option value="Personal Loan">Personal Loan</option>
                <option value="Business Loan">Business Loan</option>
                <option value="Emergency Loan">Emergency Loan</option>
                <option value="Education Loan">Education Loan</option>
              </select>
            </div>

            <div class="form-group">
              <label for="loan_term">Loan Term (Months):</label>
              <input type="number" id="loan_term" name="loan_term" min="1" max="360" required>
            </div>

            <div class="form-group">
              <label for="interest_rate">Interest Rate (% per annum):</label>
              <input type="number" id="interest_rate" name="interest_rate" min="0" step="0.01" required>
            </div>

            <div class="form-group">
              <label for="application_date">Application Date:</label>
              <input type="date" id="application_date" name="application_date" required>
            </div>

            <button type="submit" class="btn-submit">Submit Loan Application</button>
          </form>
        </div>
      </section>
    </main>

    <footer class="footer">© RAFI Microfinance</footer>
  </div>

  <script>
    function validateForm() {
      const amount = document.getElementById('loan_amount').value;
      const term = document.getElementById('loan_term').value;
      const rate = document.getElementById('interest_rate').value;

      if (amount < 1000) {
        alert('Loan amount must be at least ₱1,000');
        return false;
      }
      if (term < 1 || term > 360) {
        alert('Loan term must be between 1 and 360 months');
        return false;
      }
      if (rate < 0 || rate > 50) {
        alert('Interest rate must be between 0% and 50%');
        return false;
      }
      return true;
    }

    // Set default application date to today
    document.getElementById('application_date').valueAsDate = new Date();
  </script>
</body>
</html>
