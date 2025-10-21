<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TrashBin - Login</title>
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <link rel="stylesheet" href="styles.css" />
  <style>
    body { background-color: #0f1729; }
  </style>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Placeholder: behavior now handled by jQuery at the bottom of body
    });
  </script>
  <style>
    .container-auth { background:rgba(26,31,58,0.6); border-radius: 1rem; padding: 2rem; backdrop-filter: blur(12px) saturate(120%); -webkit-backdrop-filter: blur(12px) saturate(120%); border:1px solid rgba(255,255,255,0.08); box-shadow: 0 20px 40px rgba(0,0,0,0.35); }
    .text-muted-tn { color:#8b8b8b; }
    .brand-circle { width:64px; height:64px; border-radius:9999px; display:flex; align-items:center; justify-content:center; margin-bottom:1rem; background:linear-gradient(135deg,#2a7bff,#0066ff); position:relative; border:2px solid rgba(255,255,255,0.12); box-shadow:0 12px 28px rgba(0,102,255,0.35), inset 0 0 0 1px rgba(255,255,255,0.06); }
    .brand-circle::after { content:""; position:absolute; inset:-6px; border-radius:9999px; border:2px solid rgba(0,102,255,0.45); opacity:.7; pointer-events:none; }
    .brand-icon { color:#fff; font-weight:700; font-size:26px; filter:drop-shadow(0 2px 4px rgba(0,0,0,0.4)); }
    .btn-main { background-color:#0066ff; color:#fff; }
    .btn-main:hover { opacity:.9; }
    .divider { display:flex; align-items:center; gap:.75rem; margin-bottom:1rem; }
    .divider .line { flex:1; height:1px; background:#2a2f4a; }
  </style>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body style="font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;">
  <div class="min-h-screen d-flex align-items-center justify-content-center p-3">
    <div class="container-auth w-100" style="max-width: 480px;">
      <div class="d-flex flex-column align-items-center mb-4">
        <div class="brand-circle">
          <span class="brand-icon"><i class="fa-solid fa-trash-can"></i></span>
        </div>
        <h1 class="text-center mb-1" style="color:#0066ff; font-weight:700; font-size:1.75rem;">Welcome</h1>
        <p class="text-center text-muted-tn" style="font-size:.9rem;">Sign in to your TrashBin Management account</p>
      </div>

      <div class="mb-4">
        <label class="d-block mb-2" style="color:#e0e0e0; font-weight:600; font-size:.9rem;">Select Your Role</label>
        <div class="row g-2">
          <div class="col-6">
            <button type="button" data-role="admin" class="w-100 p-3 rounded" style="border:2px solid; background:transparent;">
              <div class="mb-2" style="color:#9bb4ff; font-size:1.25rem;"><i class="fa-solid fa-user-gear"></i></div>
              <div class="role-title" style="font-weight:600; color:#e0e0e0;">Admin</div>
              <div class="text-muted-tn" style="font-size:.8rem;">System Administrator</div>
            </button>
          </div>
          <div class="col-6">
            <button type="button" data-role="janitor" class="w-100 p-3 rounded" style="border:2px solid; background:transparent;">
              <div class="mb-2" style="color:#9bb4ff; font-size:1.25rem;"><i class="fa-solid fa-broom"></i></div>
              <div class="role-title" style="font-weight:600; color:#e0e0e0;">Janitor</div>
              <div class="text-muted-tn" style="font-size:.8rem;">Field Worker</div>
            </button>
          </div>
        </div>
      </div>

      <form id="loginForm" novalidate>
        <div class="mb-3">
          <label class="d-block mb-2" style="color:#e0e0e0; font-weight:600; font-size:.9rem;">Email Address</label>
          <div class="input-group">
            <span class="input-group-text" style="background:#1a1f3a; border-color:#2a2f4a; color:#9bb4ff;">
              <i class="fa-solid fa-envelope"></i>
            </span>
            <input type="email" id="email" value="ourgroup@gmail.com" class="form-control" style="background:#fff; color:#1a1f3a; border-color:#2a2f4a;" />
          </div>
        </div>

        <div class="mb-3">
          <label class="d-block mb-2" style="color:#e0e0e0; font-weight:600; font-size:.9rem;">Password</label>
          <div class="input-group">
            <span class="input-group-text" style="background:#1a1f3a; border-color:#2a2f4a; color:#9bb4ff;">
              <i class="fa-solid fa-lock"></i>
            </span>
            <input type="password" id="password" placeholder="••••••••" class="form-control" style="background:#fff; color:#1a1f3a; border-color:#2a2f4a;" />
            <button id="togglePassword" class="btn btn-outline-secondary" type="button" style="border-color:#2a2f4a; color:#9bb4ff;">
              <i class="fa-solid fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4" style="font-size:.9rem;">
          <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
            <input type="checkbox" id="rememberMe" class="form-check-input" />
            <span class="text-muted-tn">Remember me</span>
          </label>
          <a href="forgot-password.php" class="text-decoration-none" style="color:#0066ff;">Forgot Password?</a>
        </div>

        <button type="submit" class="w-100 btn btn-main mb-3" style="padding:.6rem 1rem; font-weight:600;">Sign in</button>
      </form>

      <div class="divider">
        <div class="line"></div>
        <span class="text-muted-tn">or</span>
        <div class="line"></div>
      </div>

      <button class="w-100 btn mb-2 d-flex align-items-center justify-content-center gap-2" style="background:#fff; color:#1a1f3a; padding:.6rem 1rem; font-weight:600;">
        <i class="fa-brands fa-google" style="color:#4285F4;"></i>
        Continue with Google
      </button>      <div class="mt-4 text-center" style="font-size:.95rem;">
        <span class="text-muted-tn">Don't have an account? </span>
        <a href="registration.php" class="text-decoration-none" style="color:#0066ff; font-weight:600;">Create one here</a>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="auth.js"></script>
  <script>
    (function($){
      $(function(){
        // Role selection toggle styles
        var selectedRole = 'admin';
        function updateRoleStyles(){
          $('[data-role]').each(function(){
            var isActive = $(this).attr('data-role') === selectedRole;
            $(this).css({
              borderColor: isActive ? '#0066ff' : '#2a2f4a',
              backgroundColor: isActive ? 'rgba(0, 102, 255, 0.1)' : 'transparent'
            });
            $(this).find('.role-title').css('color', isActive ? '#0066ff' : '#e0e0e0');
          });
        }
        $('[data-role]').on('click', function(){
          selectedRole = $(this).attr('data-role');
          updateRoleStyles();
        });
        updateRoleStyles();

        // Password toggle
        $('#togglePassword').on('click', function(){
          var input = $('#password');
          var isText = input.attr('type') === 'text';
          input.attr('type', isText ? 'password' : 'text');
          var icon = $(this).find('i');
          icon.toggleClass('fa-eye fa-eye-slash');
        });
      });
    })(jQuery);
  </script>
</body>
</html>