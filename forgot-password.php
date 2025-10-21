<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password - TrashBin Management</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #0066ff;
      --bg-color: #0f1423;
      --card-bg: #1a1f3a;
      --text-color: #e0e0e0;
      --text-muted: #8e94b3;
    }
    
    body {
      background-color: var(--bg-color);
      color: var(--text-color);
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      min-height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    
    .auth-card {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 2.5rem;
      width: 100%;
      max-width: 450px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.05);
      margin: 0;
      position: relative;
    }
    
    .brand-circle {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, var(--primary-color), #4d9eff);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      font-size: 1.5rem;
      color: white;
      box-shadow: 0 4px 15px rgba(0, 102, 255, 0.3);
    }
    
    .form-control {
      background-color: #252b4d;
      border: 1px solid #2a2f4a;
      color: var(--text-color);
      padding: 0.75rem 1rem;
      border-radius: 8px;
      transition: all 0.3s;
    }
    
    .form-control:focus {
      background-color: #2d3459;
      border-color: var(--primary-color);
      color: white;
      box-shadow: 0 0 0 0.25rem rgba(0, 102, 255, 0.25);
    }
    
    .btn-main {
      background: var(--primary-color);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 0.75rem;
      font-weight: 600;
      transition: all 0.3s;
    }
    
    .btn-main:hover {
      background: #0052cc;
      transform: translateY(-1px);
    }
    
    .text-muted-tn {
      color: var(--text-muted);
    }
    
    .divider {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 1.5rem 0;
      color: var(--text-muted);
      font-size: 0.9rem;
    }
    
    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid #2a2f4a;
    }
    
    .divider:not(:empty)::before {
      margin-right: 1rem;
    }
    
    .divider:not(:empty)::after {
      margin-left: 1rem;
    }
    
    .back-to-login {
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary-color);
      text-decoration: none;
      margin-top: 1.5rem;
      font-weight: 500;
    }
    
    .back-to-login i {
      margin-right: 0.5rem;
      transition: transform 0.3s;
    }
    
    .back-to-login:hover {
      color: #4d9eff;
    }
    
    .back-to-login:hover i {
      transform: translateX(-3px);
    }
    
    .success-message {
      display: none;
      text-align: center;
      padding: 1.5rem;
      background: rgba(16, 185, 129, 0.1);
      border-radius: 8px;
      margin-bottom: 1.5rem;
      border: 1px solid rgba(16, 185, 129, 0.2);
    }
    
    .success-message i {
      font-size: 2.5rem;
      color: #10b981;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <div class="auth-card">
      <div class="text-center mb-4">
        <div class="brand-circle" style="margin: 0 auto 1.5rem;">
          <i class="fa-solid fa-lock"></i>
        </div>
        <h1 class="h4 mb-2" style="color: var(--primary-color); font-weight: 700;">Reset Password</h1>
        <p class="text-muted-tn" style="font-size: .95rem; max-width: 350px; margin: 0 auto 1.5rem;">Enter your email and we'll send you a link to reset your password</p>
      </div>

      <!-- Success Message (initially hidden) -->
      <div class="success-message" id="successMessage">
        <i class="fa-solid fa-check-circle"></i>
        <h3 class="h5 mb-2">Email Sent!</h3>
        <p class="mb-0">We've sent a password reset link to your email address.</p>
      </div>

      <!-- Reset Password Form -->
      <form id="forgotPasswordForm">
        <div class="mb-4" style="max-width: 350px; margin: 0 auto;">
          <label for="email" class="form-label text-muted-tn mb-2 d-block text-center">Email Address</label>
          <input 
            type="email" 
            id="email" 
            class="form-control text-center" 
            placeholder="Enter your email address" 
            required
            style="margin: 0 auto;"
          />
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-main mb-3" style="padding: 0.75rem 2rem; font-weight: 600; min-width: 200px;">
            Send Reset Link
          </button>
        </div>
      </form>

      <div class="text-center mt-4" style="text-align: center;">
        <a href="login.php" class="back-to-login" style="display: inline-flex; align-items: center; justify-content: center;">
          <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i>
          Back to Login
        </a>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    $(document).ready(function() {
      // Handle form submission
      $('#forgotPasswordForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get email value
        const email = $('#email').val().trim();
        
        // Simple email validation
        if (!isValidEmail(email)) {
          alert('Please enter a valid email address');
          return;
        }
        
        // Here you would typically make an AJAX call to your backend
        // For this example, we'll just show the success message
        
        // Show success message and hide form
        $('#forgotPasswordForm').fadeOut(300, function() {
          $('#successMessage').fadeIn(300);
        });
      });
      
      // Email validation function
      function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
      }
    });
  </script>
</body>
</html>
