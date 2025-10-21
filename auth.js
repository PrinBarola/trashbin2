(function($){
  $(function(){
    // Utility helpers
    function showInlineError($el, message) {
      var id = $el.attr('id') || 'input-' + Math.random().toString(36).slice(2);
      $el.attr('id', id);
      var $feedback = $('#' + id + '-feedback');
      
      if ($feedback.length === 0) {
        $feedback = $('<div/>', { 
          id: id + '-feedback', 
          class: 'invalid-feedback d-block mt-1' 
        }).insertAfter($el);
      }
      
      $feedback.text(message);
      $el.addClass('is-invalid');
      
      // Add red border to parent input group if it exists
      $el.closest('.input-group').css('border', '1px solid #dc3545').css('border-radius', '0.25rem');
    }

    function clearInlineError($el) {
      $el.removeClass('is-invalid');
      var $feedback = $('#' + $el.attr('id') + '-feedback');
      if ($feedback.length) {
        $feedback.remove();
      }
      // Remove red border from parent input group
      $el.closest('.input-group').css('border', '');
    }

    function showAlert($container, message, type = 'danger') {
      $('.auth-alert').remove();
      var $alert = $(`
        <div class="alert alert-${type} auth-alert alert-dismissible fade show" role="alert">
          ${message}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      `);
      $container.prepend($alert);
      return $alert;
    }

    // Check if user is logged in (for protected pages)
    function checkAuth() {
      const protectedPages = ['admin-dashboard.php', 'bins.php', 'janitors.php', 'reports.php', 'notifications.php', 'settings.php', 'profile.php'];
      const currentPage = window.location.pathname.split('/').pop();
      
      if (protectedPages.includes(currentPage) && !localStorage.getItem('isAuthenticated')) {
        window.location.href = 'login.php';
        return false;
      }
      return true;
    }

    // Display username in the dashboard if logged in
    function displayUsername() {
      const username = localStorage.getItem('username');
      if (username && $('.welcome-username').length) {
        $('.welcome-username').text(username);
      }
    }

    // Get users from localStorage or initialize empty array
    function getUsers() {
      return JSON.parse(localStorage.getItem('users') || '[]');
    }

    // Save user to localStorage
    function saveUser(user) {
      const users = getUsers();
      // Check if user already exists
      const existingUser = users.find(u => u.email === user.email);
      if (existingUser) {
        return { success: false, message: 'Email already registered' };
      }
      users.push(user);
      localStorage.setItem('users', JSON.stringify(users));
      return { success: true };
    }

    // Find user by email and password
    function findUser(email, password) {
      const users = getUsers();
      return users.find(user => 
        (user.email === email || user.username === email) && 
        user.password === password
      );
    }

    if ($('#loginForm').length) {
      $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $username = $('#email');
        const $password = $('#password');
        const $role = $('button[data-role].active').attr('data-role') || 'admin';
        
        let valid = true;
        clearInlineError($username);
        clearInlineError($password);

        // Validate username/email
        if (!$username.val() || !$username.val().trim()) {
          showInlineError($username, 'Please enter your email address.');
          valid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($username.val().trim())) {
          showInlineError($username, 'Please enter a valid email address.');
          valid = false;
        }

        // Validate password
        if (!$password.val()) {
          showInlineError($password, 'Please enter your password.');
          valid = false;
        }

        if (!valid) return;

        // Check credentials
        const username = $username.val().trim();
        const password = $password.val();
        const isRemember = $('#rememberMe').is(':checked');

        // Check against static credentials first (for backward compatibility)
        const staticCredentials = {
          'admin': '12345',
          'admin@trashbin.com': '12345',
          'janitor': '12345',
          'janitor@trashbin.com': '12345'
        };

        const user = findUser(username, password) || 
                    (staticCredentials[username] === password ? 
                      { username: username.split('@')[0], role: $role } : null);

        if (user) {
          // Store login state
          const storage = isRemember ? localStorage : sessionStorage;
          storage.setItem('isAuthenticated', 'true');
          storage.setItem('username', user.username || username.split('@')[0]);
          storage.setItem('userRole', user.role || $role);

          // Show success message and redirect
          const $alert = showAlert($form, 'Login successful! Redirecting to dashboard...', 'success');
          setTimeout(() => {
            window.location.href = $role === 'admin' ? 'admin-dashboard.php' : 'janitor-dashboard.php';
          }, 1000);
        } else {
          showAlert($form, 'Invalid email or password. Please try again.');
          $password.val('');
        }
      });
    }

    // Registration Validation
    if ($('#registrationForm').length) {
      $('#registrationForm').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $name = $('#regName');
        const $email = $('#regEmail');
        const $pass = $('#regPassword');
        const $confirm = $('#regConfirm');
        
        let valid = true;
        [$name, $email, $pass, $confirm].forEach(clearInlineError);

        // Validate name
        if (!$name.val() || $name.val().trim().length < 2) {
          showInlineError($name, 'Please enter your full name (at least 2 characters).');
          valid = false;
        }

        // Validate email
        const email = ($email.val() || '').trim();
        if (!email) {
          showInlineError($email, 'Please enter your email address.');
          valid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
          showInlineError($email, 'Please enter a valid email address.');
          valid = false;
        }

        // Validate password
        const pwd = $pass.val();
        if (!pwd) {
          showInlineError($pass, 'Please enter a password.');
          valid = false;
        } else if (pwd.length < 5) {
          showInlineError($pass, 'Password must be at least 5 characters long.');
          valid = false;
        }

        // Validate password confirmation
        if ($confirm.val() !== pwd) {
          showInlineError($confirm, 'Passwords do not match.');
          valid = false;
        }

        if (!valid) return;

        // Save user data
        const user = {
          name: $name.val().trim(),
          email: $email.val().trim(),
          password: $pass.val(),
          username: $email.val().trim().split('@')[0],
          role: 'user',
          createdAt: new Date().toISOString()
        };

        const result = saveUser(user);
        
        if (result.success) {
          const $alert = showAlert($form, 'Registration successful! Redirecting to login...', 'success');
          setTimeout(() => {
            window.location.href = 'login.php?registered=true&email=' + encodeURIComponent(user.email);
          }, 1500);
        } else {
          showAlert($form, result.message, 'danger');
        }
      });

      // Password strength indicator
      $('#regPassword').on('input', function() {
        const $password = $(this);
        const password = $password.val();
        let strength = 0;
        let message = '';
        
        if (password.length === 0) {
          $('.password-strength').remove();
          return;
        }

        // Check password strength
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]+/)) strength++;
        if (password.match(/[A-Z]+/)) strength++;
        if (password.match(/[0-9]+/)) strength++;
        if (password.match(/[!@#$%^&*(),.?":{}|<>]+/)) strength++;

        // Set message based on strength
        if (strength <= 2) {
          message = 'Weak';
          color = '#dc3545';
        } else if (strength <= 4) {
          message = 'Moderate';
          color = '#fd7e14';
        } else {
          message = 'Strong';
          color = '#198754';
        }

        // Update or create strength indicator
        let $indicator = $('.password-strength');
        if ($indicator.length === 0) {
          $indicator = $('<div class="password-strength mt-1"></div>');
          $password.after($indicator);
        }
        $indicator.html(`<small>Strength: <strong style="color: ${color}">${message}</strong></small>`);
      });
    }

    // Logout functionality
    $(document).on('click', '#logoutBtn, a[href="login.php"]', function(e) {
      if ($(this).attr('id') === 'logoutBtn' || $(this).attr('href') === 'login.php') {
        e.preventDefault();
        localStorage.removeItem('isAuthenticated');
        localStorage.removeItem('username');
        localStorage.removeItem('userRole');
        sessionStorage.removeItem('isAuthenticated');
        sessionStorage.removeItem('username');
        sessionStorage.removeItem('userRole');
        window.location.href = 'login.php';
      }
    });

    // Check authentication on page load
    checkAuth();
    displayUsername();

    // Show welcome message if redirected from registration
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('registered') && urlParams.get('registered') === 'true') {
      const email = urlParams.get('email');
      const message = email ? 
        `Registration successful! Please log in with your email: ${email}` : 
        'Registration successful! Please log in with your credentials.';
      
      showAlert($('.container-auth'), message, 'success');
      
      // Auto-fill email if available
      if (email && $('#email').length) {
        $('#email').val(email);
      }
      
      // Clean URL
      window.history.replaceState({}, document.title, window.location.pathname);
    }

    // Remove error state on input
    $(document).on('input change', 'input', function() {
      clearInlineError($(this));
    });

    // Role selection
    $('[data-role]').on('click', function() {
      $('[data-role]').removeClass('active');
      $(this).addClass('active');
    });
  });
})(jQuery);


