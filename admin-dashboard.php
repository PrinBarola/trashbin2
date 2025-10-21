<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Trashbin Management</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="admin-dashboard.css">
</head>
<body style="font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;">
  <nav class="navbar navbar-expand-lg navbar-dark bg-navy fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <span class="brand-circle me-2"><i class="fa-solid fa-trash-can"></i></span>
        <span>Trashbin Admin</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="topNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item me-2">
            <a class="nav-link position-relative" href="#" id="notificationsBtn">
              <i class="fa-solid fa-bell"></i>
              <span class="badge rounded-pill bg-danger position-absolute translate-middle" id="notificationCount" style="top:8px; left:18px;">0</span>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fa-solid fa-user-circle me-1"></i><span id="userName">Admin User</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="profile.php"><i class="fa-solid fa-user me-2"></i>Profile</a></li>
              <li><a class="dropdown-item" href="settings.php"><i class="fa-solid fa-gear me-2"></i>Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="login.php" id="logoutBtn"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="dashboard d-flex">
    <aside class="sidebar" id="sidebar">
      <a href="admin-dashboard.php" class="sidebar-item active"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a>
      <a href="bins.php" class="sidebar-item"><i class="fa-solid fa-trash-can"></i><span>Bins</span></a>
      <a href="janitors.php" class="sidebar-item"><i class="fa-solid fa-users"></i><span>Janitors</span></a>
      <a href="reports.php" class="sidebar-item"><i class="fa-solid fa-chart-line"></i><span>Reports</span></a>
      <a href="notifications.php" class="sidebar-item"><i class="fa-solid fa-bell"></i><span>Notifications</span></a>
      <a href="settings.php" class="sidebar-item"><i class="fa-solid fa-gear"></i><span>Settings</span></a>
    </aside>

    <main class="content" id="mainContent">
      <section id="dashboardSection" class="content-section">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Dashboard</h1>
          <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
              <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
              <button type="button" class="btn btn-sm btn-outline-secondary">Print</button>
            </div>
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addBinModal">
              <i class="fas fa-plus me-1"></i> Add New Bin
            </button>
          </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
          <div class="col-md-3 mb-4">
            <div class="card h-100 border-start border-primary border-4">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h6 class="text-muted mb-2">Total Bins</h6>
                    <h3 class="mb-0" id="totalBins">0</h3>
                  </div>
                  <div class="bg-primary bg-opacity-10 p-3 rounded">
                    <i class="fas fa-trash-alt text-primary fa-2x"></i>
                  </div>
                </div>
                <div class="mt-3">
                  <span class="text-success"><i class="fas fa-caret-up"></i> 12% from last month</span>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-3 mb-4">
            <div class="card h-100 border-start border-danger border-4">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h6 class="text-muted mb-2">Full Bins</h6>
                    <h3 class="mb-0" id="fullBins">0</h3>
                  </div>
                  <div class="bg-danger bg-opacity-10 p-3 rounded">
                    <i class="fas fa-exclamation-triangle text-danger fa-2x"></i>
                  </div>
                </div>
                <div class="mt-3">
                  <a href="#bins" class="text-danger">View all <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-3 mb-4">
            <div class="card h-100 border-start border-success border-4">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h6 class="text-muted mb-2">Active Janitors</h6>
                    <h3 class="mb-0" id="activeJanitors">0</h3>
                  </div>
                  <div class="bg-success bg-opacity-10 p-3 rounded">
                    <i class="fas fa-users text-success fa-2x"></i>
                  </div>
                </div>
                <div class="mt-3">
                  <a href="#janitors" class="text-success">View all <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-3 mb-4">
            <div class="card h-100 border-start border-warning border-4">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h6 class="text-muted mb-2">Collections Today</h6>
                    <h3 class="mb-0" id="collectionsToday">0</h3>
                  </div>
                  <div class="bg-warning bg-opacity-10 p-3 rounded">
                    <i class="fas fa-truck text-warning fa-2x"></i>
                  </div>
                </div>
                <div class="mt-3">
                  <a href="#reports" class="text-warning">View report <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <!-- Bin Status Chart -->
          <div class="col-md-8 mb-4">
            <div class="card h-100">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Bin Status Overview</h6>
                <div class="dropdown">
                  <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="chartDropdown" data-bs-toggle="dropdown">
                    This Week
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="chartDropdown">
                    <li><a class="dropdown-item active" href="#">This Week</a></li>
                    <li><a class="dropdown-item" href="#">This Month</a></li>
                    <li><a class="dropdown-item" href="#">This Year</a></li>
                  </ul>
                </div>
              </div>
              <div class="card-body">
                <canvas id="binStatusChart" height="300"></canvas>
              </div>
            </div>
          </div>
          
          <!-- Recent Activities -->
          <div class="col-md-4 mb-4">
            <div class="card h-100">
              <div class="card-header">
                <h6 class="mb-0">Recent Activities</h6>
              </div>
              <div class="card-body p-0">
                <div class="list-group list-group-flush" id="recentActivity">
                  <!-- Filled by JavaScript -->
                </div>
              </div>
              <div class="card-footer bg-transparent">
                <a href="#notifications" class="btn btn-sm btn-link text-primary">View All Activities</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Bins Table -->
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Bins Overview</h6>
            <div class="input-group" style="width: 250px;">
              <input type="text" class="form-control form-control-sm" placeholder="Search bins..." id="searchBins">
              <button class="btn btn-sm btn-outline-secondary" type="button" id="searchBinsBtn">
                <i class="fas fa-search"></i>
              </button>
            </div>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead>
                  <tr>
                    <th>Bin ID</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Last Emptied</th>
                    <th>Assigned To</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="binsTableBody">
                  <!-- Filled by JavaScript -->
                </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer bg-transparent">
            <nav aria-label="Page navigation">
              <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled">
                  <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                  <a class="page-link" href="#">Next</a>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </section>

      <section id="binsSection" class="content-section" style="display:none;">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h1 class="h4 mb-0">Bin Management</h1>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBinModal"><i class="fa-solid fa-plus me-1"></i>Add New Bin</button>
        </div>
        <div class="dashboard-card">
          <div class="table-responsive">
            <table class="table table-dark">
              <thead><tr><th>Bin ID</th><th>Location</th><th>Status</th><th>Last Collection</th><th>Janitor</th><th>Actions</th></tr></thead>
              <tbody id="binsTableBody"></tbody>
            </table>
          </div>
        </div>
      </section>

      <section id="janitorsSection" class="content-section" style="display:none;">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h1 class="h4 mb-0">Janitor Management</h1>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addJanitorModal"><i class="fa-solid fa-plus me-1"></i>Add New Janitor</button>
        </div>
        <div class="dashboard-card">
          <div class="table-responsive">
            <table class="table table-dark">
              <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Zone</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody id="janitorsTableBody"></tbody>
            </table>
          </div>
        </div>
      </section>

      <section id="reportsSection" class="content-section" style="display:none;">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h1 class="h4 mb-0">Reports & Analytics</h1>
          <div>
            <button class="btn btn-outline-light me-2" id="exportReport"><i class="fa-solid fa-download me-1"></i>Export</button>
            <button class="btn btn-primary" id="generateReport"><i class="fa-solid fa-chart-line me-1"></i>Generate Report</button>
          </div>
        </div>
        <div class="row g-3">
          <div class="col-lg-6">
            <div class="dashboard-card">
              <div class="card-header"><h5 class="card-title mb-0">Collection Trends</h5></div>
              <canvas id="collectionTrendsChart" height="200"></canvas>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="dashboard-card">
              <div class="card-header"><h5 class="card-title mb-0">Janitor Performance</h5></div>
              <canvas id="janitorPerformanceChart" height="200"></canvas>
            </div>
          </div>
        </div>
      </section>

      <section id="notificationsSection" class="content-section" style="display:none;">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h1 class="h4 mb-0">Notifications & Logs</h1>
          <button class="btn btn-outline-light" id="markAllRead"><i class="fa-solid fa-check-double me-1"></i>Mark All Read</button>
        </div>
        <div class="row g-3">
          <div class="col-lg-8">
            <div class="dashboard-card">
              <div class="card-header"><h5 class="card-title mb-0">System Notifications</h5></div>
              <div id="notificationsList" class="p-2"></div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="dashboard-card">
              <div class="card-header"><h5 class="card-title mb-0">System Logs</h5></div>
              <div id="systemLogs" class="p-2"></div>
            </div>
          </div>
        </div>
      </section>

      <section id="settingsSection" class="content-section" style="display:none;">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h1 class="h4 mb-0">System Settings</h1>
        </div>
        <div class="row g-3">
          <div class="col-lg-6">
            <div class="dashboard-card">
              <div class="card-header"><h5 class="card-title mb-0">General Settings</h5></div>
              <form id="generalSettingsForm" class="p-3">
                <div class="mb-3">
                  <label for="systemName" class="form-label">System Name</label>
                  <input type="text" class="form-control" id="systemName" value="Trashbin Management System">
                </div>
                <div class="mb-3">
                  <label for="notificationInterval" class="form-label">Notification Interval (minutes)</label>
                  <input type="number" class="form-control" id="notificationInterval" value="5">
                </div>
                <div class="mb-3">
                  <label for="autoRefresh" class="form-label">Auto Refresh Interval (seconds)</label>
                  <input type="number" class="form-control" id="autoRefresh" value="30">
                </div>
                <button type="submit" class="btn btn-primary">Save Settings</button>
              </form>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="dashboard-card">
              <div class="card-header"><h5 class="card-title mb-0">User Preferences</h5></div>
              <form id="userPreferencesForm" class="p-3">
                <div class="mb-3">
                  <label for="theme" class="form-label">Theme</label>
                  <select class="form-control" id="theme">
                    <option value="admin">Admin Theme</option>
                    <option value="janitor">Janitor Theme</option>
                  </select>
                </div>
                <div class="form-check mb-2">
                  <input class="form-check-input" type="checkbox" id="soundNotifications" checked>
                  <label class="form-check-label" for="soundNotifications">Sound Notifications</label>
                </div>
                <div class="form-check mb-3">
                  <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                  <label class="form-check-label" for="emailNotifications">Email Notifications</label>
                </div>
                <button type="submit" class="btn btn-primary">Save Preferences</button>
              </form>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <!-- Modals -->
  <div class="modal fade" id="addBinModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New Bin</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="addBinForm">
            <div class="mb-3">
              <label for="binId" class="form-label">Bin ID</label>
              <input type="text" class="form-control" id="binId" required>
            </div>
            <div class="mb-3">
              <label for="binLocation" class="form-label">Location</label>
              <input type="text" class="form-control" id="binLocation" required>
            </div>
            <div class="mb-3">
              <label for="binType" class="form-label">Bin Type</label>
              <select class="form-control" id="binType" required>
                <option value="general">General Waste</option>
                <option value="recyclable">Recyclable</option>
                <option value="organic">Organic</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="assignedJanitor" class="form-label">Assigned Janitor</label>
              <select class="form-control" id="assignedJanitor">
                <option value="">Select Janitor</option>
                <option value="john">John Doe</option>
                <option value="jane">Jane Smith</option>
                <option value="bob">Bob Johnson</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="saveBin">Save Bin</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="addJanitorModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New Janitor</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="addJanitorForm">
            <div class="mb-3">
              <label for="janitorName" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="janitorName" required>
            </div>
            <div class="mb-3">
              <label for="janitorEmail" class="form-label">Email</label>
              <input type="email" class="form-control" id="janitorEmail" required>
            </div>
            <div class="mb-3">
              <label for="janitorPhone" class="form-label">Phone</label>
              <input type="tel" class="form-control" id="janitorPhone" required>
            </div>
            <div class="mb-3">
              <label for="assignedZone" class="form-label">Assigned Zone</label>
              <select class="form-control" id="assignedZone" required>
                <option value="zone-a">Zone A</option>
                <option value="zone-b">Zone B</option>
                <option value="zone-c">Zone C</option>
                <option value="zone-d">Zone D</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="saveJanitor">Save Janitor</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="dashboard.js"></script>
</body>
</html>

