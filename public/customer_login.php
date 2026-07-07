<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// If user is already logged in, redirect to the appropriate dashboard
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['user_role']) && strtolower($_SESSION['user_role']) === 'customer') {
        header("Location: client-dashboard.php");
    } else {
        header("Location: ../admin/index.php");
    }
    exit();
}

require_once __DIR__ . '/../core/helpers/functions.php';
$siteName = getSystemSetting('site_name', 'Reyal Solutions');

// Fetch site logo dynamically from database
$dbLogo = getSystemSetting('site_logo', '');
$logoPath = !empty($dbLogo) ? '../' . $dbLogo : '../admin/assets/images/logos/reyal.jpg';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login | <?= htmlspecialchars($siteName) ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome & SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .customer-login-main {
            height: 100vh;
            background-color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .customer-login-card {
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 16px;
            background-color: #ffffff;
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
            width: 100%;
            max-width: 440px;
            z-index: 10;
        }

        .customer-login-logo {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0f62fe 0%, #7c3aed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.5rem;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(15, 98, 254, 0.2);
        }

        .toggle-password-btn {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            cursor: pointer;
            z-index: 10;
            transition: color 0.2s ease;
        }

        .toggle-password-btn:hover {
            color: #0f62fe;
        }
    </style>
</head>

<body class="bg-light-wizard" style="overflow: hidden; height: 100vh;">



    <main class="customer-login-main">

        <div class="card p-4 p-md-5 customer-login-card">
            <div class="text-center">
                <img src="<?= htmlspecialchars($logoPath) ?>" alt="<?= htmlspecialchars($siteName) ?> Logo" class="mb-3"
                    style="height: 120px; width: auto; object-fit: contain;">
                <h3 class="fw-bold text-dark mb-1">Customer Login</h3>
                <p class="text-muted small mb-4">Access your customized portal dashboard.</p>
            </div>

            <form id="customerLoginForm">
                <div class="consult-input-wrapper mb-3">
                    <label for="usernameInput">Username</label>
                    <div class="consult-input-inner">
                        <input type="text" class="consult-input-field light-input" id="usernameInput" required
                            placeholder="Enter your username">
                        <i class="fa-solid fa-user consult-input-icon"></i>
                    </div>
                </div>

                <div class="consult-input-wrapper mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="mb-0" for="passwordInput">Password</label>
                        <a href="#" class="small text-decoration-none text-primary fw-semibold">Forgot Password?</a>
                    </div>
                    <div class="consult-input-inner">
                        <input type="password" class="consult-input-field light-input" id="passwordInput" required
                            placeholder="••••••••" style="padding-right: 45px;">
                        <i class="fa-solid fa-lock consult-input-icon"></i>
                        <i class="fa-regular fa-eye toggle-password-btn" id="togglePasswordBtn"></i>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold mb-3"
                    style="border-radius: 12px; font-size: 0.95rem; box-shadow: 0 4px 12px rgba(15, 98, 254, 0.15);">
                    Sign In <i class="fa-solid fa-arrow-right-to-bracket ms-1"></i>
                </button>

                <div class="text-center mt-2">
                    <span class="small text-muted">Need a customized quote? <a href="get-started.php"
                            class="text-primary fw-bold text-decoration-none">Get Started</a></span>
                </div>
            </form>
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function () {
            // Password toggle
            $('#togglePasswordBtn').on('click', function () {
                const input = $('#passwordInput');
                const isPass = input.attr('type') === 'password';
                input.attr('type', isPass ? 'text' : 'password');
                $(this).toggleClass('fa-eye fa-eye-slash');
            });

            // Form Submit handler
            $('#customerLoginForm').on('submit', function (e) {
                e.preventDefault();

                const username = $('#usernameInput').val().trim();
                const password = $('#passwordInput').val();

                if (!username || !password) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Fields Required',
                        text: 'Please enter both username and password.',
                        confirmButtonColor: '#0f62fe'
                    });
                    return;
                }

                const submitBtn = $(this).find('button[type="submit"]');
                const originalHtml = submitBtn.html();

                submitBtn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Signing In...').prop('disabled', true);

                $.ajax({
                    url: '../admin/actions/admin_action_login.php',
                    type: 'POST',
                    data: {
                        action: 'login',
                        username: username,
                        password: password,
                        role: 16 // Customer/Client role
                    },
                    dataType: 'json',
                    success: function (response) {
                        submitBtn.html(originalHtml).prop('disabled', false);
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Login Successful',
                                text: 'Welcome to your portal dashboard!',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(function () {
                                if (response.role && response.role.toLowerCase() === 'customer') {
                                    window.location.href = 'client-dashboard.php';
                                } else {
                                    window.location.href = '../admin/index.php';
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Login Failed',
                                text: response.message || 'Invalid username or password.',
                                confirmButtonColor: '#0f62fe'
                            });
                        }
                    },
                    error: function () {
                        submitBtn.html(originalHtml).prop('disabled', false);
                        Swal.fire({
                            icon: 'error',
                            title: 'System Error',
                            text: 'Failed to connect to the server. Please try again later.',
                            confirmButtonColor: '#0f62fe'
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>