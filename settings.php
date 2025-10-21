<!DOCTYPE php
  >
<php
   lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Settings - Admin | Trashbin</title>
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
      <a href="admin-dashboard.php
        " class="sidebar-item"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a>
      <a href="bins.php
        " class="sidebar-item"><i class="fa-solid fa-trash-can"></i><span>Bins</span></a>
      <a href="janitors.php
        " class="sidebar-item"><i class="fa-solid fa-users"></i><span>Janitors</span></a>
      <a href="reports.php
        " class="sidebar-item"><i class="fa-solid fa-chart-line"></i><span>Reports</span></a>
      <a href="notifications.php
        " class="sidebar-item"><i class="fa-solid fa-bell"></i><span>Notifications</span></a>
      <a href="settings.php
        " class="sidebar-item active"><i class="fa-solid fa-gear"></i><span>Settings</span></a>
    </aside>

    <main class="content">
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
    </main>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="dashboard.js"></script>
</body>
</php
  >

