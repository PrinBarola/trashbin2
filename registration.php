<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TrashBin - Registration</title>
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <link rel="stylesheet" href="styles.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body { background-color: #0f1729; }
    .container-auth { background:rgba(26,31,58,0.6); border-radius: 1rem; padding: 2rem; backdrop-filter: blur(12px) saturate(120%); -webkit-backdrop-filter: blur(12px) saturate(120%); border:1px solid rgba(255,255,255,0.08); box-shadow: 0 20px 40px rgba(0,0,0,0.35); }
    .text-muted-tn { color:#8b8b8b; }
    .btn-main { background-color:#0066ff; color:#fff; }
    .btn-main:hover { opacity:.9; }
    .brand-circle { width:64px; height:64px; border-radius: 9999px; display:flex; align-items:center; justify-content:center; margin-bottom:1rem; background: linear-gradient(135deg, #2a7bff, #0066ff); position: relative; border:2px solid rgba(255,255,255,0.12); box-shadow: 0 12px 28px rgba(0,102,255,0.35), inset 0 0 0 1px rgba(255,255,255,0.06); }
    .brand-circle::after { content:""; position:absolute; inset:-6px; border-radius:9999px; border:2px solid rgba(0,102,255,0.45); opacity:.7; pointer-events:none; }
    .brand-icon { color:#fff; font-weight:700; font-size:26px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.4)); }
  </style>
</head>
<body style="font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;">
  <div class="min-h-screen d-flex align-items-center justify-content-center p-3">
    <div class="container-auth w-100" style="max-width: 520px;">
      <div class="d-flex flex-column align-items-center mb-4">
        <div class="brand-circle">
          <span class="brand-icon"><i class="fa-solid fa-trash-can"></i></span>
        </div>
        <h1 class="text-center mb-1" style="color:#0066ff; font-weight:700; font-size:1.75rem;">Create Account</h1>
        <p class="text-center text-muted-tn" style="font-size:.9rem;">Register to access TrashBin Admin</p>
      </div>

      <form id="registrationForm" action="login.php" method="POST" novalidate>
        <div class="mb-3">
          <label class="d-block mb-2" style="color:#e0e0e0; font-weight:600; font-size:.9rem;">Full Name</label>
          <div class="input-group">
            <span class="input-group-text" style="background:#1a1f3a; border-color:#2a2f4a; color:#9bb4ff;"><i class="fa-solid fa-user"></i></span>
            <input type="text" id="regName" name="name" class="form-control" placeholder="Juan Dela Cruz" style="background:#fff; color:#1a1f3a; border-color:#2a2f4a;" />
          </div>
        </div>

        <div class="mb-3">
          <label class="d-block mb-2" style="color:#e0e0e0; font-weight:600; font-size:.9rem;">Email</label>
          <div class="input-group">
            <span class="input-group-text" style="background:#1a1f3a; border-color:#2a2f4a; color:#9bb4ff;"><i class="fa-solid fa-envelope"></i></span>
            <input type="email" id="regEmail" name="email" class="form-control" placeholder="you@example.com" style="background:#fff; color:#1a1f3a; border-color:#2a2f4a;" />
          </div>
        </div>

        <div class="mb-3">
          <label class="d-block mb-2" style="color:#e0e0e0; font-weight:600; font-size:.9rem;">Password</label>
          <div class="input-group">
            <span class="input-group-text" style="background:#1a1f3a; border-color:#2a2f4a; color:#9bb4ff;"><i class="fa-solid fa-lock"></i></span>
            <input type="password" id="regPassword" name="password" class="form-control" placeholder="At least 5 characters" style="background:#fff; color:#1a1f3a; border-color:#2a2f4a;" />
          </div>
        </div>

        <div class="mb-3">
          <label class="d-block mb-2" style="color:#e0e0e0; font-weight:600; font-size:.9rem;">Confirm Password</label>
          <div class="input-group">
            <span class="input-group-text" style="background:#1a1f3a; border-color:#2a2f4a; color:#9bb4ff;"><i class="fa-solid fa-lock"></i></span>
            <input type="password" id="regConfirm" name="confirm_password" class="form-control" placeholder="Re-enter password" style="background:#fff; color:#1a1f3a; border-color:#2a2f4a;" />
          </div>
        </div>

        <button type="submit" class="w-100 btn btn-main mb-3" style="padding:.6rem 1rem; font-weight:600;">Sign up</button>

        <div class="mt-2 text-center" style="font-size:.95rem;">
          <span class="text-muted-tn">Already have an account? </span>
          <a href="login.php" class="text-decoration-none" style="color:#0066ff; font-weight:600;">Sign in</a>
        </div>
      </form>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="auth.js"></script>
</body>
</html>

