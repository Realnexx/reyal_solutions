<?php
// Check if user is already logged in
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// If user is already logged in, redirect to admin dashboard
if (isset($_SESSION['user_id']) || isset($_SESSION['logged_in'])) {
  header("Location: ../admin/index.php");
  exit();
}

// Include system helpers for setting logo dynamically
include_once __DIR__ . '/../core/helpers/functions.php';
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Login</title>
  <link rel="shortcut icon" type="image/png" href="../admin/assets/images/logos/favicon.png" />

  <!-- Bootstrap / Base styling -->
  <link rel="stylesheet" href="../admin/assets/css/styles.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <!-- Modern / Minimalist Fonts and Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

  <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #0ea5e9 0%, #0d9488 100%);
      --body-bg: #090d16;
      --card-bg: rgba(255, 255, 255, 0.025);
      --card-border: rgba(255, 255, 255, 0.06);
      --input-bg: rgba(255, 255, 255, 0.03);
      --input-border: rgba(255, 255, 255, 0.06);
      --text-muted: rgba(255, 255, 255, 0.45);
    }

    html,
    body {
      height: 100%;
      margin: 0;
      padding: 0;
      overflow: hidden;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--body-bg);
      color: #f3f4f6;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    /* Ambient Blur Blobs */
    .blur-blob {
      position: absolute;
      border-radius: 50%;
      filter: blur(130px);
      z-index: 0;
      opacity: 0.4;
      pointer-events: none;
      animation: floatBlob 25s infinite alternate ease-in-out;
    }

    .blob-1 {
      width: 450px;
      height: 450px;
      background: radial-gradient(circle, rgba(14, 165, 233, 0.45) 0%, rgba(13, 148, 136, 0.2) 100%);
      top: -10%;
      left: -10%;
      animation-duration: 18s;
    }

    .blob-2 {
      width: 550px;
      height: 550px;
      background: radial-gradient(circle, rgba(16, 185, 129, 0.35) 0%, rgba(14, 165, 233, 0.15) 100%);
      bottom: -15%;
      right: -10%;
      animation-duration: 25s;
      animation-delay: -5s;
    }

    .blob-3 {
      width: 350px;
      height: 350px;
      background: radial-gradient(circle, rgba(45, 212, 191, 0.3) 0%, rgba(56, 189, 248, 0.1) 100%);
      top: 40%;
      left: 50%;
      animation-duration: 22s;
      animation-delay: -10s;
    }

    @keyframes floatBlob {
      0% {
        transform: translate(0, 0) scale(1);
      }

      50% {
        transform: translate(60px, -80px) scale(1.1);
      }

      100% {
        transform: translate(-40px, 50px) scale(0.95);
      }
    }

    /* Particles Background */
    #particles-js {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
      pointer-events: none;
    }

    /* Main wrapper to overlay on background elements */
    .auth-container {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 480px;
      padding: 16px;
    }

    /* Glassmorphism Card */
    .glass-card {
      background: var(--card-bg);
      backdrop-filter: blur(25px) saturate(130%);
      -webkit-backdrop-filter: blur(25px) saturate(130%);
      border: 1px solid var(--card-border);
      border-radius: 24px;
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
      overflow: hidden;
      position: relative;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      width: 100%;
    }

    .glass-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -150%;
      width: 50%;
      height: 100%;
      background: linear-gradient(to right,
          rgba(255, 255, 255, 0) 0%,
          rgba(255, 255, 255, 0.03) 50%,
          rgba(255, 255, 255, 0) 100%);
      transform: skewX(-25deg);
      transition: 0.85s;
    }

    .glass-card:hover::before {
      left: 150%;
    }

    .glass-card-body {
      padding: 36px 32px;
    }

    /* Logo area */
    .logo-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 24px;
    }

    .logo-img-wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
    }

    .logo-img-wrapper img {
      max-height: 120px;
      width: auto;
      object-fit: contain;
      filter: invert(1) hue-rotate(180deg);
      mix-blend-mode: screen;
    }

    .portal-subtitle {
      font-size: 14px;
      font-weight: 500;
      color: var(--text-muted);
      letter-spacing: 2px;
      text-transform: uppercase;
      margin: 0;
    }

    /* Form Fields Styling */
    .input-group-modern {
      position: relative;
      margin-bottom: 20px;
    }

    .input-group-modern input,
    .input-group-modern select {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--input-border);
      color: #f3f4f6;
      padding: 16px 16px 16px 48px;
      border-radius: 14px;
      font-size: 15px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      outline: none;
      appearance: none;
      -webkit-appearance: none;
    }

    /* Style the placeholder text */
    .input-group-modern input::placeholder {
      color: rgba(255, 255, 255, 0.25);
    }

    .input-group-modern select:invalid {
      color: rgba(255, 255, 255, 0.25);
    }

    .input-group-modern input:focus,
    .input-group-modern select:focus {
      border-color: rgba(14, 165, 233, 0.6);
      background: rgba(255, 255, 255, 0.06);
      box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15);
    }

    .input-group-modern .input-icon {
      position: absolute;
      left: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255, 255, 255, 0.35);
      font-size: 20px;
      transition: all 0.3s ease;
      pointer-events: none;
      display: flex;
      align-items: center;
    }

    .input-group-modern input:focus~.input-icon,
    .input-group-modern select:focus~.input-icon {
      color: #0ea5e9;
      transform: translateY(-50%) scale(1.05);
    }

    .input-group-modern label {
      position: absolute;
      left: 48px;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255, 255, 255, 0.4);
      font-size: 15px;
      pointer-events: none;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* When input is focused or has content, shrink and float label */
    .input-group-modern input:focus~label,
    .input-group-modern input:not(:placeholder-shown)~label {
      top: 0;
      left: 14px;
      font-size: 11px;
      color: #0ea5e9;
      background: #090d16;
      /* matches body background visually */
      padding: 0 6px;
      border-radius: 4px;
      transform: translateY(-50%);
    }

    /* Role Select dropdown - styling option elements */
    .input-group-modern select option {
      background-color: #110e21;
      color: #f3f4f6;
    }

    .input-group-modern select {
      cursor: pointer;
    }

    .input-group-modern .select-arrow {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255, 255, 255, 0.35);
      pointer-events: none;
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
    }

    .input-group-modern select:focus~.select-arrow {
      color: #0ea5e9;
      transform: translateY(-50%) rotate(180deg);
    }

    /* Forgot Password & Show Password */
    .form-check-input {
      background-color: rgba(255, 255, 255, 0.08);
      border-color: rgba(255, 255, 255, 0.15);
      cursor: pointer;
      width: 18px;
      height: 18px;
      border-radius: 6px !important;
    }

    .form-check-input:focus {
      box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15);
      border-color: rgba(14, 165, 233, 0.4);
    }

    .form-check-input:checked {
      background-color: #0d9488;
      border-color: #0d9488;
    }

    .custom-control-label {
      color: rgba(255, 255, 255, 0.6);
      font-size: 14px;
      cursor: pointer;
      user-select: none;
      transition: color 0.2s ease;
      margin-left: 6px;
    }

    .custom-control-label:hover {
      color: #ffffff;
    }

    .forgot-link {
      color: #0ea5e9;
      font-size: 14px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.2s ease;
    }

    .forgot-link:hover {
      color: #2dd4bf;
      text-shadow: 0 0 8px rgba(45, 212, 191, 0.3);
    }

    /* Buttons Styling */
    .btn-modern-primary {
      background: var(--primary-gradient);
      border: none;
      color: white;
      padding: 16px 28px;
      border-radius: 14px;
      font-weight: 600;
      font-size: 16px;
      letter-spacing: 0.5px;
      width: 100%;
      box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .btn-modern-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(13, 148, 136, 0.45);
      opacity: 0.95;
      color: white;
    }

    .btn-modern-primary:active {
      transform: translateY(1px);
    }

    .btn-modern-primary:disabled {
      background: linear-gradient(135deg, rgba(14, 165, 233, 0.4) 0%, rgba(13, 148, 136, 0.4) 100%) !important;
      box-shadow: none !important;
      transform: none !important;
      cursor: not-allowed;
      color: rgba(255, 255, 255, 0.5) !important;
    }

    /* Divider */
    .divider-text {
      color: rgba(255, 255, 255, 0.2);
      font-size: 13px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .border-top-custom {
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      flex-grow: 1;
    }

    /* Google Button */
    .btn-modern-google {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.08);
      color: #e5e7eb;
      padding: 14px 28px;
      border-radius: 14px;
      font-weight: 500;
      font-size: 15px;
      width: 100%;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .btn-modern-google:hover {
      background: rgba(255, 255, 255, 0.07);
      border-color: rgba(255, 255, 255, 0.15);
      color: white;
      transform: translateY(-1px);
    }

    .btn-modern-google svg {
      width: 20px;
      height: 20px;
    }

    /* SweetAlert2 Elegant Custom Styling */
    .swal2-popup {
      background: rgba(18, 15, 34, 0.95) !important;
      backdrop-filter: blur(20px) !important;
      -webkit-backdrop-filter: blur(20px) !important;
      border: 1px solid rgba(255, 255, 255, 0.1) !important;
      border-radius: 24px !important;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6) !important;
    }

    .swal2-title {
      font-family: 'Plus Jakarta Sans', sans-serif !important;
      color: #ffffff !important;
      font-weight: 600 !important;
    }

    .swal2-html-container {
      font-family: 'Plus Jakarta Sans', sans-serif !important;
      color: rgba(255, 255, 255, 0.7) !important;
    }

    .swal2-confirm {
      background: var(--primary-gradient) !important;
      font-family: 'Plus Jakarta Sans', sans-serif !important;
      border-radius: 12px !important;
      font-weight: 600 !important;
      padding: 12px 30px !important;
      box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3) !important;
    }

    .swal2-icon.swal2-success [class^=swal2-success-line] {
      background-color: #10b981 !important;
    }

    .swal2-icon.swal2-success .swal2-success-ring {
      border: .25em solid rgba(16, 185, 129, .2) !important;
    }

    .swal2-icon.swal2-error {
      border-color: #ef4444 !important;
    }

    .swal2-icon.swal2-error [class^=swal2-x-mark-line] {
      background-color: #ef4444 !important;
    }
  </style>
</head>

<body>
  <!-- Ambient background blobs -->
  <div class="blur-blob blob-1"></div>
  <div class="blur-blob blob-2"></div>
  <div class="blur-blob blob-3"></div>

  <!-- Interactive particles -->
  <div id="particles-js"></div>

  <div class="auth-container">
    <div class="glass-card">
      <div class="glass-card-body">
        <div class="logo-container">
          <div class="logo-img-wrapper">
            <img src="<?php echo '../' . getSetting('site_logo', 'assets/images/logos/reyal.jpg'); ?>" alt="Logo">
          </div>
          <h2 class="portal-subtitle">Admin Access Portal</h2>
        </div>

        <form id="loginForm" autocomplete="off">
          <!-- Username -->
          <div class="input-group-modern">
            <input type="text" name="username" id="exampleInputUsername" placeholder=" " required
              autocomplete="username">
            <span class="input-icon"><i class="ti ti-user"></i></span>
            <label for="exampleInputUsername">Username</label>
          </div>

          <!-- Password -->
          <div class="input-group-modern">
            <input type="password" name="password" id="exampleInputPassword1" placeholder=" " required
              autocomplete="current-password">
            <span class="input-icon"><i class="ti ti-lock"></i></span>
            <label for="exampleInputPassword1">Password</label>
          </div>

          <!-- Options -->
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="form-check d-flex align-items-center p-0">
              <input class="form-check-input primary m-0" type="checkbox" id="showPassword">
              <label class="custom-control-label" for="showPassword">
                Show Password
              </label>
            </div>
            <a class="forgot-link" href="#">Forgot Password?</a>
          </div>

          <!-- Role -->
          <div class="input-group-modern">
            <select id="roleSelect" name="role" required>
              <option value="" selected disabled>Select Role</option>
              <option value="1">Administrator</option>
              <option value="2">Manager</option>
              <option value="3">Staff</option>
            </select>
            <span class="input-icon"><i class="ti ti-shield"></i></span>
            <span class="select-arrow"><i class="ti ti-chevron-down"></i></span>
            <label for="roleSelect"
              style="top: 0; left: 14px; font-size: 11px; color: #0ea5e9; background: #090d16; padding: 0 6px; border-radius: 4px; transform: translateY(-50%);">Role</label>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn-modern-primary mb-3">
            <span>Sign In</span>
          </button>

          <!-- Divider -->
          <div class="d-flex align-items-center justify-content-center mb-3">
            <span class="border-top-custom"></span>
            <span class="divider-text px-3">or</span>
            <span class="border-top-custom"></span>
          </div>

          <!-- Google Button -->
          <button type="button" class="btn-modern-google">
            <svg viewBox="0 0 24 24" width="20" height="20" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                fill="#4285F4" />
              <path
                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                fill="#34A853" />
              <path
                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                fill="#FBBC05" />
              <path
                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"
                fill="#EA4335" />
            </svg>
            <span>Sign in with Google</span>
          </button>
        </form>
      </div>
    </div>
  </div>

  <script src="../admin/assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../admin/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    // Initialize Particles.js
    if (window.particlesJS) {
      particlesJS("particles-js", {
        "particles": {
          "number": {
            "value": 50,
            "density": { "enable": true, "value_area": 800 }
          },
          "color": { "value": "#0ea5e9" },
          "shape": { "type": "circle" },
          "opacity": {
            "value": 0.2,
            "random": true,
            "anim": { "enable": true, "speed": 0.8, "opacity_min": 0.05, "sync": false }
          },
          "size": {
            "value": 2.5,
            "random": true,
            "anim": { "enable": false }
          },
          "line_linked": {
            "enable": true,
            "distance": 140,
            "color": "#0ea5e9",
            "opacity": 0.12,
            "width": 1
          },
          "move": {
            "enable": true,
            "speed": 1.2,
            "direction": "none",
            "random": true,
            "straight": false,
            "out_mode": "out",
            "bounce": false,
          }
        },
        "interactivity": {
          "detect_on": "canvas",
          "events": {
            "onhover": { "enable": true, "mode": "grab" },
            "onclick": { "enable": true, "mode": "push" },
            "resize": true
          },
          "modes": {
            "grab": { "distance": 140, "line_linked": { "opacity": 0.3 } },
            "push": { "particles_nb": 3 }
          }
        },
        "retina_detect": true
      });
    }

    // Toggle password visibility based on checkbox
    $('#showPassword').on('change', function () {
      const passwordInput = $('#exampleInputPassword1');
      if ($(this).is(':checked')) {
        passwordInput.attr('type', 'text');
      } else {
        passwordInput.attr('type', 'password');
      }
      console.log('Password visibility toggled:', $(this).is(':checked') ? 'visible' : 'hidden');
    });

    // Function to disable form during cooldown
    function disableLoginForm(cooldownTime) {
      console.log('Disabling form for cooldown period:', cooldownTime, 'seconds');
      const submitBtn = $('.btn-modern-primary');
      submitBtn.prop('disabled', true);
      submitBtn.html('Please wait... ' + cooldownTime + 's');

      // Disable form fields
      $('#exampleInputUsername, #exampleInputPassword1, #roleSelect').prop('disabled', true);
      console.log('Form fields disabled');

      // Update the countdown
      const countdownInterval = setInterval(function () {
        console.log('Cooldown timer:', cooldownTime);
        cooldownTime--;
        if (cooldownTime <= 0) {
          console.log('Cooldown finished, re-enabling form');
          clearInterval(countdownInterval);
          submitBtn.html('Sign In');
          submitBtn.prop('disabled', false);
          $('#exampleInputUsername, #exampleInputPassword1, #roleSelect').prop('disabled', false);
          console.log('Form re-enabled');
        } else {
          submitBtn.html('Please wait... ' + cooldownTime + 's');
        }
      }, 1000);

      // Store the interval ID so it can be cleared if needed
      window.loginCooldownInterval = countdownInterval;
    }

    // Function to enable form
    function enableLoginForm() {
      console.log('Manually enabling form');
      const submitBtn = $('.btn-modern-primary');
      submitBtn.html('Sign In');
      submitBtn.prop('disabled', false);
      $('#exampleInputUsername, #exampleInputPassword1, #roleSelect').prop('disabled', false);

      // Clear any existing cooldown interval
      if (window.loginCooldownInterval) {
        console.log('Clearing existing cooldown interval');
        clearInterval(window.loginCooldownInterval);
      }
    }

    // Handle form submission with AJAX
    $('#loginForm').on('submit', function (e) {
      console.log('Login form submitted');
      e.preventDefault();

      // Check if form is disabled
      const isDisabled = $('.btn-modern-primary').prop('disabled');
      console.log('Submit button disabled:', isDisabled);
      if (isDisabled) {
        console.log('Form is disabled, returning without processing');
        return;
      }

      // Get form data
      const username = $('#exampleInputUsername').val();
      const password = $('#exampleInputPassword1').val();
      const role = $('#roleSelect').val();

      console.log('Form data:', { username, password: '***', role });

      // Show loading state and disable form fields
      const submitBtn = $('.btn-modern-primary');
      const originalText = submitBtn.html();
      submitBtn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Signing In...').prop('disabled', true);

      // Also disable form fields during submission to prevent duplicate submissions
      $('#exampleInputUsername, #exampleInputPassword1, #roleSelect').prop('disabled', true);
      console.log('Form submitted, UI updated to loading state');

      $.ajax({
        url: '../admin/actions/admin_action_login.php',
        type: 'POST',
        data: {
          action: 'login',
          username: username,
          password: password,
          role: role
        },
        success: function (response) {
          console.log('AJAX success:', response);
          // Handle response
          if (response.success) {
            console.log('Login successful, redirecting');
            // Show success message
            Swal.fire({
              icon: 'success',
              title: 'Login Successful!',
              text: 'Welcome back, redirecting to dashboard...',
              timer: 2000,
              showConfirmButton: false
            }).then(function () {
              window.location.href = '../admin/index.php';
            });
          } else {
            console.log('Login failed, re-enabling form');
            // Re-enable form fields after failed attempt
            $('#exampleInputUsername, #exampleInputPassword1, #roleSelect').prop('disabled', false);
            // Reset button to original state
            submitBtn.html(originalText).prop('disabled', false);

            // Check if there's a cooldown period
            if (response.cooldown) {
              console.log('Cooldown detected:', response.cooldown, 'seconds');
              // Show error message
              Swal.fire({
                icon: 'error',
                title: 'Login Blocked',
                text: response.message,
              });

              // Disable form for cooldown period
              disableLoginForm(response.cooldown);
            } else {
              console.log('Regular login failure, showing error');
              // Show error message
              Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: response.message || 'Invalid credentials or account error',
              });
            }
          }
        },
        error: function (xhr, status, error) {
          console.log('AJAX error:', { xhr, status, error });
          console.log('Response text:', xhr.responseText);

          // Reset button to original state
          submitBtn.html(originalText).prop('disabled', false);

          // Re-enable form fields
          $('#exampleInputUsername, #exampleInputPassword1, #roleSelect').prop('disabled', false);

          // Show error message
          Swal.fire({
            icon: 'error',
            title: 'Connection Error',
            text: 'Unable to connect to the server. Please try again later. Details: ' + error,
          });
        },
      });
    });

    // Handle Google login
    $('button:contains("Sign in with Google")').on('click', function () {
      console.log('Google login clicked');
      Swal.fire({
        title: 'Google Authentication',
        text: 'Google login functionality would be implemented here',
        icon: 'info',
        confirmButtonText: 'OK'
      });
    });
  </script>
</body>

</html>