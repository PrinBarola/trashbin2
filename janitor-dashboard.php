<?php
session_start();
// Development mode - bypass login verification
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'dev_user';
}
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'janitor';
}
// Original code (commented out for development):
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'janitor') {
//     header('Location: login.php');
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Janitor Dashboard - Trashbin Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="janitor-dashboard.css">
</head>
<body style="font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;">
  <!-- Top Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-navy fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <span class="brand-circle me-2"><i class="fa-solid fa-trash-can"></i></span>
        <span>Trashbin Janitor</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="topNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item me-2">
            <a class="nav-link position-relative" href="#alerts" data-bs-toggle="tab">
              <i class="fa-solid fa-bell"></i>
              <span class="badge rounded-pill bg-danger position-absolute translate-middle" id="notificationBadge" style="top:8px; left:18px; display: none;">0</span>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fa-solid fa-user-circle me-1"></i><span id="userName">Janitor</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="janitor-profile.php"><i class="fa-solid fa-user me-2"></i>Profile</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php" id="logoutBtn"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="dashboard d-flex">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
      <a href="#dashboard" class="sidebar-item active" data-bs-toggle="tab">
        <i class="fa-solid fa-chart-pie"></i><span>Dashboard</span>
      </a>
      <a href="#assigned-bins" class="sidebar-item" data-bs-toggle="tab">
        <i class="fa-solid fa-trash-alt"></i><span>Assigned Bins</span>
      </a>
      <a href="#task-history" class="sidebar-item" data-bs-toggle="tab">
        <i class="fa-solid fa-history"></i><span>Task History</span>
      </a>
      <a href="#alerts" class="sidebar-item" data-bs-toggle="tab">
        <i class="fa-solid fa-bell"></i><span>Alerts</span>
      </a>
    </aside>

    <!-- Main Content -->
    <main class="content" id="mainContent">
      <section id="dashboardSection" class="content-section">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
          <h1 class="h4 mb-0">Janitor Dashboard</h1>
          <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
              <button type="button" class="btn btn-sm btn-outline-secondary">Today</button>
              <button type="button" class="btn btn-sm btn-outline-secondary">Week</button>
              <button type="button" class="btn btn-sm btn-outline-secondary">Month</button>
            </div>
            <button type="button" class="btn btn-sm btn-primary">
              <i class="fas fa-download me-1"></i> Export
            </button>
          </div>
        </div>

                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                  <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                          <div>
                            <h6 class="text-muted mb-2">Assigned Bins</h6>
                            <h2 class="mb-0" id="assignedBinsCount">0</h2>
                          </div>
                          <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                            <i class="fas fa-trash-alt text-primary fs-4"></i>
                          </div>
                        </div>
                        <div class="mt-3">
                          <a href="#assigned-bins" class="text-decoration-none" data-bs-toggle="tab">
                            View all <i class="fas fa-arrow-right ms-1"></i>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                          <div>
                            <h6 class="text-muted mb-2">Pending Tasks</h6>
                            <h2 class="mb-0 text-warning" id="pendingTasksCount">0</h2>
                          </div>
                          <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                            <i class="fas fa-tasks text-warning fs-4"></i>
                          </div>
                        </div>
                        <div class="mt-3">
                          <a href="#alerts" class="text-decoration-none" data-bs-toggle="tab">
                            View all <i class="fas fa-arrow-right ms-1"></i>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                          <div>
                            <h6 class="text-muted mb-2">Completed Today</h6>
                            <h2 class="mb-0 text-success" id="completedTodayCount">0</h2>
                          </div>
                          <div class="bg-success bg-opacity-10 p-3 rounded-3">
                            <i class="fas fa-check-circle text-success fs-4"></i>
                          </div>
                        </div>
                        <div class="mt-3">
                          <a href="#task-history" class="text-decoration-none" data-bs-toggle="tab">
                            View history <i class="fas fa-arrow-right ms-1"></i>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Recent Alerts -->
                <div class="card border-0 shadow-sm mb-4">
                  <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                      <h5 class="mb-0"><i class="fas fa-bell text-primary me-2"></i> Recent Alerts</h5>
                      <a href="#alerts" class="btn btn-sm btn-outline-primary" data-bs-toggle="tab">View All</a>
                    </div>
                  </div>
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                          <tr>
                            <th class="border-0">Time</th>
                            <th class="border-0">Bin ID</th>
                            <th class="border-0">Location</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 text-end">Action</th>
                          </tr>
                        </thead>
                        <tbody id="recentAlertsBody">
                          <!-- Filled by JavaScript -->
                          <tr>
                            <td colspan="5" class="text-center py-4">
                              <div class="text-muted">No recent alerts</div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </section>

              <!-- Assigned Bins Tab -->
              <section id="assignedBinsSection" class="content-section" style="display:none;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h1 class="h4 mb-0">Assigned Bins</h1>
                  <div class="d-flex
                  ">
                    <div class="input-group me-2" style="max-width: 300px;">
                      <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                      <input type="text" class="form-control border-start-0 ps-0" id="searchBinsInput" placeholder="Search bins...">
                    </div>
                    <div class="dropdown">
                      <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="filterBinsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-filter me-1"></i> Filter
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="filterBinsDropdown">
                        <li><a class="dropdown-item" href="#" data-filter="all">All Bins</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" data-filter="needs_attention">Needs Attention</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="full">Full</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="in_progress">In Progress</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="empty">Empty</a></li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="card border-0 shadow-sm">
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table table-hover align-middle mb-0" id="assignedBinsTable">
                        <thead class="bg-light">
                          <tr>
                            <th class="border-0">Bin ID</th>
                            <th class="border-0">Location</th>
                            <th class="border-0">Type</th>
                            <th class="border-0">Status</th>
                            <th class="border-0">Last Emptied</th>
                            <th class="border-0 text-end">Action</th>
                          </tr>
                        </thead>
                        <tbody id="assignedBinsBody">
                          <!-- Filled by JavaScript -->
                          <tr>
                            <td colspan="6" class="text-center py-4">
                              <div class="text-muted">No bins assigned</div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="card-footer bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="text-muted small">
                        Showing <span id="showingBinsCount">0</span> of <span id="totalBinsCount">0</span> bins
                      </div>
                      <nav>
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
                </div>
              </section>

              <!-- Task History Tab -->
              <section id="taskHistorySection" class="content-section" style="display:none;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h1 class="h4 mb-0">Task History</h1>
                  <div class="d-flex">
                    <div class="input-group me-2" style="max-width: 200px;">
                      <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-muted"></i></span>
                      <input type="date" class="form-control" id="historyDateFilter" value="">
                    </div>
                    <div class="dropdown me-2">
                      <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="filterStatusDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-filter me-1"></i> Status
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="filterStatusDropdown">
                        <li><a class="dropdown-item active" href="#" data-status="all">All Status</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" data-status="completed">Completed</a></li>
                        <li><a class="dropdown-item" href="#" data-status="in_progress">In Progress</a></li>
                        <li><a class="dropdown-item" href="#" data-status="pending">Pending</a></li>
                      </ul>
                    </div>
                    <button class="btn btn-primary" id="filterHistoryBtn">
                      <i class="fas fa-filter me-1"></i> Apply Filters
                    </button>
                  </div>
                </div>

                <div class="card border-0 shadow-sm">
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table table-hover align-middle mb-0" id="taskHistoryTable">
                        <thead class="bg-light">
                          <tr>
                            <th class="border-0">Date & Time</th>
                            <th class="border-0">Bin ID</th>
                            <th class="border-0">Location</th>
                            <th class="border-0">Action</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 text-end">Details</th>
                          </tr>
                        </thead>
                        <tbody id="taskHistoryBody">
                          <!-- Filled by JavaScript -->
                          <tr>
                            <td colspan="6" class="text-center py-4">
                              <div class="text-muted">No task history found</div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="card-footer bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="text-muted small">
                        Showing <span id="showingTasksCount">0</span> of <span id="totalTasksCount">0</span> tasks
                      </div>
                      <nav>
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
                </div>
              </section>

              <!-- Alerts Tab -->
              <section id="alertsSection" class="content-section" style="display:none;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h1 class="h4 mb-0">Alerts Dashboard</h1>
                  <div class="d-flex align-items-center">
                    <div class="form-check form-switch me-3">
                      <input class="form-check-input" type="checkbox" id="alertSoundSwitch" checked>
                      <label class="form-check-label" for="alertSoundSwitch">Alert Sound</label>
                    </div>
                    <div class="dropdown">
                      <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="filterAlertsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-filter me-1"></i> Filter
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="filterAlertsDropdown">
                        <li><a class="dropdown-item active" href="#" data-filter="all">All Alerts</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" data-filter="critical">Critical</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="warning">Warning</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="info">Info</a></li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="card border-0 shadow-sm">
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table table-hover align-middle mb-0" id="alertsTable">
                        <thead class="bg-light">
                          <tr>
                            <th class="border-0">Time</th>
                            <th class="border-0">Bin ID</th>
                            <th class="border-0">Location</th>
                            <th class="border-0">Alert Type</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 text-end">Action</th>
                          </tr>
                        </thead>
                        <tbody id="alertsTableBody">
                          <!-- Filled by JavaScript -->
                          <tr>
                            <td colspan="6" class="text-center py-4">
                              <div class="text-muted">No alerts found</div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="card-footer bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="text-muted small">
                        Showing <span id="showingAlertsCount">0</span> of <span id="totalAlertsCount">0</span> alerts
                      </div>
                      <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="markAllReadBtn">
                          <i class="fas fa-check-double me-1"></i> Mark All as Read
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="clearAlertsBtn">
                          <i class="fas fa-trash-alt me-1"></i> Clear All
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </section>
                </div>
            </main>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div class="modal fade" id="statusUpdateModal" tabindex="-1" aria-labelledby="statusUpdateModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
          <div class="modal-header border-0">
            <h5 class="modal-title fw-bold" id="statusUpdateModalLabel">Update Bin Status</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="statusUpdateForm">
              <input type="hidden" id="binIdInput">
              <div class="mb-3">
                <label for="statusSelect" class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                <select class="form-select form-select-lg" id="statusSelect" required>
                  <option value="" disabled selected>Select status...</option>
                  <option value="empty">Empty</option>
                  <option value="in_progress">In Progress</option>
                  <option value="full">Full</option>
                  <option value="needs_attention">Needs Attention</option>
                  <option value="out_of_service">Out of Service</option>
                </select>
              </div>
              <div class="mb-4">
                <label for="notesInput" class="form-label fw-medium">Notes <small class="text-muted">(Optional)</small></label>
                <textarea class="form-control" id="notesInput" rows="3" placeholder="Add any additional notes..."></textarea>
              </div>
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                  <i class="fas fa-save me-2"></i> Update Status
                </button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                  Cancel
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Scripts -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/janitor-dashboard.js"></script>
    
    <script>
      // Tab navigation
      document.addEventListener('DOMContentLoaded', function() {
        // Show the active tab based on URL hash or default to dashboard
        const urlHash = window.location.hash;
        const defaultTab = 'dashboard';
        const activeTab = urlHash ? urlHash.substring(1) : defaultTab;
        
        // Show the active section
        showSection(activeTab);
        
        // Set active tab in sidebar
        document.querySelectorAll('.sidebar-item').forEach(item => {
          if (item.getAttribute('href') === `#${activeTab}`) {
            item.classList.add('active');
          } else {
            item.classList.remove('active');
          }
        });
        
        // Handle sidebar navigation
        document.querySelectorAll('.sidebar-item').forEach(item => {
          item.addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.getAttribute('href').substring(1);
            
            // Update URL
            window.location.hash = target;
            
            // Show the selected section
            showSection(target);
            
            // Update active state
            document.querySelectorAll('.sidebar-item').forEach(i => i.classList.remove('active'));
            this.classList.add('active');
          });
        });
        
        // Handle browser back/forward buttons
        window.addEventListener('popstate', function() {
          const hash = window.location.hash.substring(1);
          showSection(hash || defaultTab);
        });
      });
      
      // Function to show the selected section
      function showSection(sectionId) {
        // Hide all sections
        document.querySelectorAll('.content-section').forEach(section => {
          section.style.display = 'none';
        });
        
        // Show the selected section
        const activeSection = document.getElementById(`${sectionId}Section`);
        if (activeSection) {
          activeSection.style.display = 'block';
        } else {
          // Default to dashboard if section not found
          document.getElementById('dashboardSection').style.display = 'block';
        }
      }
      
      // Initialize tooltips
      var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
      });
    </script>
  </body>
</html>
