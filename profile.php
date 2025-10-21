<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile - Admin | Trashbin</title>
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
              <li><a class="dropdown-item active" href="profile.php"><i class="fa-solid fa-user me-2"></i>Profile</a></li>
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
      <a href="janitors.php" class="sidebar-item"><i class="fa-solid fa-users"></i><span>Janitors</span></a>
      <a href="reports.php" class="sidebar-item"><i class="fa-solid fa-chart-line"></i><span>Reports</span></a>
      <a href="notifications.php" class="sidebar-item"><i class="fa-solid fa-bell"></i><span>Notifications</span></a>
      <a href="settings.php" class="sidebar-item"><i class="fa-solid fa-gear"></i><span>Settings</span></a>
    </aside>

    <main class="content">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">My Profile</h1>
      </div>
      
      <div class="row">
        <div class="col-lg-4">
          <div class="dashboard-card">
            <div class="text-center mb-4">
              <div class="profile-picture mb-3">
                <img src="https://ui-avatars.com/api/?name=Admin+User&background=0D6EFD&color=fff&size=150" 
                     alt="Profile Picture" class="rounded-circle" width="150" height="150">
                <button class="btn btn-sm btn-outline-primary mt-3">
                  <i class="fa-solid fa-camera me-1"></i> Change Photo
                </button>
              </div>
              <h5 class="mb-1">Admin User</h5>
              <p class="text-muted mb-0">Administrator</p>
            </div>
            <div class="list-group list-group-flush">
              <a href="#personal-info" class="list-group-item list-group-item-action active" data-bs-toggle="list">
                <i class="fa-solid fa-user me-2"></i> Personal Information
              </a>
              <a href="#change-password" class="list-group-item list-group-item-action" data-bs-toggle="list">
                <i class="fa-solid fa-key me-2"></i> Change Password
              </a>
            </div>
          </div>
        </div>
        
        <div class="col-lg-8">
          <div class="tab-content">
            <div class="tab-pane fade show active" id="personal-info">
              <div class="dashboard-card">
                <h5 class="card-title mb-4">Personal Information</h5>
                <form>
                  <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                      <label class="form-label">First Name</label>
                      <input type="text" class="form-control" value="Admin" required>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Last Name</label>
                      <input type="text" class="form-control" value="User" required>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="admin@trashbin.com" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" value="+1 (555) 123-4567">
                  </div>
                  <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
              </div>
            </div>
            
            <div class="tab-pane fade" id="change-password">
              <div class="dashboard-card">
                <h5 class="card-title mb-4">Change Password</h5>
                <form>
                  <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" class="form-control" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" class="form-control" required>
                  </div>
                  <div class="mb-4">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" required>
                  </div>
                  <button type="submit" class="btn btn-primary">Update Password</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="dashboard.js"></script>
  <script>
    // Activate the current tab in the URL hash
    document.addEventListener('DOMContentLoaded', function() {
      const urlHash = window.location.hash;
      if (urlHash) {
        const tabTrigger = document.querySelector(`[href="${urlHash}"]`);
        if (tabTrigger) {
          const tab = new bootstrap.Tab(tabTrigger);
          tab.show();
        }
      }
    });
  </script>
</body>
</html>
