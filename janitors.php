<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Janitors - Admin | Trashbin</title>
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
      <a class="navbar-brand d-flex align-items-center" href="admin-dashboard.php">
        <span class="brand-circle me-2"><i class="fa-solid fa-trash-can"></i></span>
        <span>Trashbin Admin</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="topNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item me-2">
            <a class="nav-link position-relative" href="notifications.php">
              <i class="fa-solid fa-bell"></i>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fa-solid fa-user-circle me-1"></i><span>Admin User</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="profile.php"><i class="fa-solid fa-user me-2"></i>Profile</a></li>
              <li><a class="dropdown-item" href="settings.php"><i class="fa-solid fa-gear me-2"></i>Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="login.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="dashboard d-flex">
    <aside class="sidebar" id="sidebar">
      <a href="admin-dashboard.php" class="sidebar-item"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a>
      <a href="bins.php" class="sidebar-item"><i class="fa-solid fa-trash-can"></i><span>Bins</span></a>
      <a href="janitors.php" class="sidebar-item active"><i class="fa-solid fa-users"></i><span>Janitors</span></a>
      <a href="reports.php" class="sidebar-item"><i class="fa-solid fa-chart-line"></i><span>Reports</span></a>
      <a href="notifications.php" class="sidebar-item"><i class="fa-solid fa-bell"></i><span>Notifications</span></a>
      <a href="settings.php" class="sidebar-item"><i class="fa-solid fa-gear"></i><span>Settings</span></a>
    </aside>

    <main class="content">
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
    </main>
  </div>

  <!-- Modal reuse -->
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

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="dashboard.js"></script>
</body>
</html>

