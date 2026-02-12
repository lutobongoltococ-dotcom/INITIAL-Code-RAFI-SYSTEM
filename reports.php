<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Reports & Analytics — RAFI Microfinance</title>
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
    .report-controls {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 20px;
    }
    .control-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .control-group label {
      font-size: 14px;
      font-weight: 600;
      color: var(--muted);
    }
    .report-actions {
      display: flex;
      gap: 12px;
      margin-top: 20px;
      flex-wrap: wrap;
    }
    .report-preview {
      margin-top: 24px;
      border-top: 1px solid #e6e9ef;
      padding-top: 24px;
      display: none; /* Hidden by default until generated */
    }
    .preview-placeholder {
      text-align: center;
      padding: 40px;
      color: var(--muted);
      background: #f9fafb;
      border-radius: 8px;
      border: 1px dashed #d1d5db;
    }
  </style>
</head>
<body>
  <div class="container">
    <header class="header">
      <a class="brand" href="dashboard.php">
        <div style="display: flex; align-items: center;">
          <img src="img/bg-logo.png" alt="Logo" style="height: 40px; margin-right: 10px;">
          <div>
            <div style="font-weight:700">RAFI Dashboard</div>
            <div style="font-size:12px;color:var(--muted)">Reports & Analytics</div>
          </div>
        </div>
      </a>
      <nav class="nav">
        <a href="index.php">Home</a>
        <a href="loan.php">Loans</a>
        <a href="collection.php">Collections</a>
        <a href="reports.php" class="primary">Reports</a>
        <div class="header-dropdown">
          <span class="three-dots">⋮</span>
          <div class="header-dropdown-content">
            <a href="actions/logout.php">Logout</a>
          </div>
        </div>
      </nav>
    </header>

    <main>
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
          <h2 style="margin:0">Reports & Analytics</h2>
        </div>

        <!-- Filters Section -->
        <div class="report-controls">
          <div class="control-group">
            <label>Report Type</label>
            <select id="reportType" class="input">
              <option value="collection">Collection Report</option>
              <option value="loan">Loan Report</option>
              <option value="payroll">Payroll Report</option>
              <option value="performance">Performance Report</option>
            </select>
          </div>
          
          <div class="control-group">
            <label>Date Range</label>
            <input type="date" class="input">
          </div>

          <div class="control-group">
            <label>Branch</label>
            <select class="input">
              <option value="all">All Branches</option>
              <option value="cebu">Cebu Main</option>
              <option value="mandaue">Mandaue</option>
              <option value="talisay">Talisay</option>
            </select>
          </div>

          <div class="control-group">
            <label>Employee</label>
            <select class="input">
              <option value="all">All Employees</option>
              <option value="emp1">John Doe</option>
              <option value="emp2">Jane Smith</option>
            </select>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="report-actions">
          <button class="btn primary" onclick="generateReport()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
              <polyline points="14 2 14 8 20 8"></polyline>
              <line x1="16" y1="13" x2="8" y2="13"></line>
              <line x1="16" y1="17" x2="8" y2="17"></line>
              <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            Generate Report
          </button>
          
          <button class="btn ghost" onclick="filterReport()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
            </svg>
            Apply Filters
          </button>
        </div>

        <!-- Report Preview Section -->
        <div id="reportPreview" class="report-preview">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <h3 style="margin:0" id="reportTitle">Generated Report</h3>
            <div style="display:flex;gap:8px">
              <button class="btn ghost" onclick="exportReport('pdf')">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                  <polyline points="14 2 14 8 20 8"></polyline>
                  <line x1="12" y1="18" x2="12" y2="12"></line>
                  <line x1="9" y1="15" x2="15" y2="15"></line>
                </svg>
                Export PDF
              </button>
              <button class="btn ghost" onclick="exportReport('excel')">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                  <line x1="9" y1="3" x2="9" y2="21"></line>
                  <line x1="3" y1="9" x2="21" y2="9"></line>
                </svg>
                Export Excel
              </button>
            </div>
          </div>
          
          <div class="preview-placeholder">
            <p>Report data will appear here based on your selection.</p>
          </div>
        </div>

      </div>
    </main>

    <footer class="footer">© RAFI Microfinance</footer>
  </div>

  <script>
    function generateReport() {
      const type = document.getElementById('reportType').options[document.getElementById('reportType').selectedIndex].text;
      document.getElementById('reportPreview').style.display = 'block';
      document.getElementById('reportTitle').innerText = type + ' Results';
      // In a real app, this would fetch data via AJAX
    }

    function filterReport() {
      alert('Filters applied! (Simulation)');
    }

    function exportReport(format) {
      alert('Downloading report as ' + format.toUpperCase() + '...');
    }

    // Toggle header dropdown on click (three-dots or sidebar)
    function toggleHeaderDropdown() {
      var content = document.querySelector('.header-dropdown-content');
      content.style.display = content.style.display === 'block' ? 'none' : 'block';
    }

    // Toggle on three-dots click
    document.querySelector('.header-dropdown .three-dots').addEventListener('click', toggleHeaderDropdown);

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
      var dropdown = document.querySelector('.header-dropdown');
      var content = document.querySelector('.header-dropdown-content');
      if (!dropdown.contains(event.target)) {
        content.style.display = 'none';
      }
    });
  </script>
</body>
</html>
