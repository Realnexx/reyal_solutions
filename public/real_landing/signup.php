<?php
session_start();
// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Reyal Solutions</title>
    <?php include 'templates/links.php'; ?>
    <style>
        .login-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background: radial-gradient(circle at top right, #1a233a 0%, var(--dark-bg) 60%);
            padding-top: 80px;
            padding-bottom: 80px;
            overflow: hidden;
        }

        .login-card {
            background: rgba(10, 14, 23, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5), 0 0 40px rgba(0, 212, 255, 0.05);
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 600px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6), 0 0 40px rgba(0, 212, 255, 0.1);
        }

        .form-control-custom {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 12px 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .form-control-custom:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--primary-color);
            box-shadow: 0 0 15px rgba(0, 212, 255, 0.3);
            color: #fff;
            outline: none;
        }

        .form-control-custom::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .login-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            background: rgba(0, 212, 255, 0.1);
            width: 80px;
            height: 80px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.2);
            border: 1px solid rgba(0, 212, 255, 0.2);
        }

        .orb-1 {
            position: absolute;
            width: 300px;
            height: 300px;
            background: var(--primary-color);
            filter: blur(100px);
            border-radius: 50%;
            opacity: 0.15;
            top: 20%;
            left: 10%;
            animation: floating 8s ease-in-out infinite;
        }

        .orb-2 {
            position: absolute;
            width: 250px;
            height: 250px;
            background: var(--secondary-color);
            filter: blur(90px);
            border-radius: 50%;
            opacity: 0.15;
            bottom: 20%;
            right: 10%;
            animation: floating 10s ease-in-out infinite reverse;
        }

        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper .input-icon-left {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
            opacity: 0.6;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .form-control-custom.with-icon {
            padding-left: 45px !important;
        }

        .form-control-custom.with-icon:focus + .input-icon-left {
            color: #fff;
            opacity: 1;
            text-shadow: 0 0 10px rgba(0, 212, 255, 0.8);
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .toggle-password:hover {
            color: var(--primary-color);
        }

        /* Password Strength Indicator */
        .password-strength-wrapper {
            margin-top: 8px;
        }

        .password-strength-bar {
            height: 4px;
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 4px;
        }

        .strength-progress {
            height: 100%;
            width: 0;
            transition: all 0.3s ease;
        }

        .strength-text {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
            text-align: right;
        }

        .bg-weak { background: #ff4d6d !important; }
        .bg-fair { background: #ffb703 !important; }
        .bg-good { background: #00d4ff !important; }
        .bg-strong { background: #2ec4b6 !important; }
        
        .text-weak { color: #ff4d6d !important; }
        .text-fair { color: #ffb703 !important; }
        .text-good { color: #00d4ff !important; }
        .text-strong { color: #2ec4b6 !important; }

        /* Password Requirements Breakdown */
        .password-requirements {
            list-style: none;
            padding: 0;
            margin: 15px 0 0 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .requirement-item {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.5);
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .requirement-item i {
            margin-right: 6px;
            font-size: 10px;
        }

        .requirement-item.met {
            color: #2ec4b6;
        }

        .requirement-item.met i {
            color: #2ec4b6;
        }
    </style>
</head>

<body class="bg-dark text-white">

    <?php include 'templates/navbar.php'; ?>

    <main>
        <section class="login-section">
            <div id="particles-js"></div>
            <div class="orb-1"></div>
            <div class="orb-2"></div>
            
            <div class="container d-flex justify-content-center">
                <div class="login-card text-center" data-aos="zoom-in" data-aos-duration="800">
                    <div class="login-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div id="signupAlert" class="alert d-none mb-4 rounded-3 animate__animated animate__fadeIn"></div>
                    
                    <form id="signupForm" action="#" method="POST" class="text-start">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="firstname" class="form-label small text-white">First Name</label>
                                <div class="input-icon-wrapper">
                                    <input type="text" class="form-control form-control-custom with-icon w-100" id="firstname" name="first_name" placeholder="First Name" required>
                                    <i class="fas fa-id-badge input-icon-left"></i>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="middlename" class="form-label small text-white">Middle Name</label>
                                <div class="input-icon-wrapper">
                                    <input type="text" class="form-control form-control-custom with-icon w-100" id="middlename" name="middle_name" placeholder="Middle Name">
                                    <i class="fas fa-id-badge input-icon-left" style="opacity: 0.4;"></i>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="lastname" class="form-label small text-white">Last Name</label>
                                <div class="input-icon-wrapper">
                                    <input type="text" class="form-control form-control-custom with-icon w-100" id="lastname" name="last_name" placeholder="Last Name" required>
                                    <i class="far fa-id-badge input-icon-left"></i>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label small text-white">Email Address</label>
                            <div class="input-icon-wrapper">
                                <input type="email" class="form-control form-control-custom with-icon w-100" id="email" name="email" placeholder="name@company.com" required>
                                <i class="fas fa-envelope input-icon-left"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label small text-white">Username</label>
                            <div class="input-icon-wrapper">
                                <input type="text" class="form-control form-control-custom with-icon w-100" id="username" name="username" placeholder="Choose a username" required>
                                <i class="fas fa-user input-icon-left"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label small text-white">Password</label>
                            <div class="input-icon-wrapper">
                                <input type="password" class="form-control form-control-custom with-icon w-100" id="password" name="password" placeholder="••••••••" required style="padding-right: 45px;">
                                <i class="fas fa-lock input-icon-left"></i>
                                <i class="fas fa-eye toggle-password" id="togglePasswordBtn"></i>
                            </div>
                            <div class="password-strength-wrapper d-none" id="strengthWrapper">
                                <div class="password-strength-bar">
                                    <div class="strength-progress" id="strengthBar"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <ul class="password-requirements w-100" id="passwordRequirements">
                                        <li class="requirement-item" data-requirement="length"><i class="fas fa-circle"></i> 8+ chars</li>
                                        <li class="requirement-item" data-requirement="upper"><i class="fas fa-circle"></i> Uppercase</li>
                                        <li class="requirement-item" data-requirement="lower"><i class="fas fa-circle"></i> Lowercase</li>
                                        <li class="requirement-item" data-requirement="number"><i class="fas fa-circle"></i> Number</li>
                                        <li class="requirement-item" data-requirement="special"><i class="fas fa-circle"></i> Special</li>
                                    </ul>
                                    <span class="strength-text ms-2" id="strengthText"></span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="confirm_password" class="form-label small text-white">Confirm Password</label>
                            <div class="input-icon-wrapper">
                                <input type="password" class="form-control form-control-custom with-icon w-100" id="confirm_password" name="confirm_password" placeholder="••••••••" required style="padding-right: 45px;">
                                <i class="fas fa-check-double input-icon-left"></i>
                            </div>
                            <div id="passwordMismatch" class="text-danger small mt-1 d-none animate__animated animate__headShake">
                                Passwords do not match
                            </div>
                        </div>
                        
                        <button type="submit" id="signupBtn" class="btn btn-primary cta-glow w-100 rounded-pill py-2 fw-semibold mb-4">
                            <span class="btn-text">Sign Up <i class="fas fa-arrow-right ms-2 btn-icon-transition"></i></span>
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </form>
                    
                    <p class="text-white small mb-0">
                        Already have an account? <a href="login.php" class="text-primary fw-semibold text-decoration-none hover-white">Sign in</a>
                    </p>
                </div>
            </div>
        </section>
    </main>

    <?php include 'templates/footer.php'; ?>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        $(document).ready(function() {
            // Toggle Password Visibility
            $('#togglePasswordBtn').click(function() {
                const passwordInput = $('#password');
                const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
                passwordInput.attr('type', type);
                $(this).toggleClass('fa-eye fa-eye-slash');
            });

            // Password Strength Checker
            $('#password').on('input', function() {
                const password = $(this).val();
                const wrapper = $('#strengthWrapper');
                const bar = $('#strengthBar');
                const text = $('#strengthText');
                
                if (password.length === 0) {
                    wrapper.addClass('d-none');
                    return;
                }
                
                wrapper.removeClass('d-none');
                
                let strength = 0;
                
                // Requirement checks
                const requirements = {
                    length: password.length >= 8,
                    upper: /[A-Z]/.test(password),
                    lower: /[a-z]/.test(password),
                    number: /\d/.test(password),
                    special: /[^A-Za-z0-9]/.test(password)
                };

                // Update UI indicators
                Object.keys(requirements).forEach(req => {
                    const item = $(`.requirement-item[data-requirement="${req}"]`);
                    const icon = item.find('i');
                    
                    if (requirements[req]) {
                        item.addClass('met');
                        icon.removeClass('fa-circle').addClass('fa-check-circle');
                        strength++;
                    } else {
                        item.removeClass('met');
                        icon.removeClass('fa-check-circle').addClass('fa-circle');
                    }
                });
                
                bar.removeClass('bg-weak bg-fair bg-good bg-strong');
                text.removeClass('text-weak text-fair text-good text-strong');
                
                if (strength <= 1) {
                    bar.css('width', '25%').addClass('bg-weak');
                    text.text('Weak').addClass('text-weak');
                } else if (strength === 2 || strength === 3) {
                    bar.css('width', '50%').addClass('bg-fair');
                    text.text('Fair').addClass('text-fair');
                } else if (strength === 4) {
                    bar.css('width', '75%').addClass('bg-good');
                    text.text('Good').addClass('text-good');
                } else if (strength === 5) {
                    bar.css('width', '100%').addClass('bg-strong');
                    text.text('Strong').addClass('text-strong');
                }
            });

            // Password Match Checker
            $('#confirm_password, #password').on('input', function() {
                const password = $('#password').val();
                const confirm = $('#confirm_password').val();
                const mismatch = $('#passwordMismatch');
                
                if (confirm.length > 0 && password !== confirm) {
                    mismatch.removeClass('d-none');
                } else {
                    mismatch.addClass('d-none');
                }
            });

            // AJAX Form Submission
            $('#signupForm').on('submit', function(e) {
                e.preventDefault();
                
                const form = $(this);
                const btn = $('#signupBtn');
                const alert = $('#signupAlert');
                const btnText = btn.find('.btn-text');
                const spinner = btn.find('.spinner-border');
                
                // Reset alert
                alert.addClass('d-none').removeClass('alert-success alert-danger animate__shakeX');
                
                // Show loading state
                btn.prop('disabled', true);
                btnText.addClass('opacity-50');
                spinner.removeClass('d-none');

                // Client-side validation for password match
                const password = $('#password').val();
                const confirm = $('#confirm_password').val();
                
                if (password !== confirm) {
                    alert.removeClass('d-none').addClass('alert-danger animate__shakeX').text('Passwords do not match.');
                    btn.prop('disabled', false);
                    btnText.removeClass('opacity-50');
                    spinner.addClass('d-none');
                    $('#confirm_password').focus();
                    return;
                }
                
                $.ajax({
                    url: 'actions/register.php',
                    type: 'POST',
                    data: form.serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showToast(response.message, 'success');
                            form[0].reset();
                            
                            // Redirect after 2 seconds
                            setTimeout(function() {
                                window.location.href = 'login.php';
                            }, 2000);
                        } else {
                            alert.removeClass('d-none').addClass('alert-danger animate__shakeX').text(response.message);
                            btn.prop('disabled', false);
                            btnText.removeClass('opacity-50');
                            spinner.addClass('d-none');
                        }
                    },
                    error: function() {
                        alert.removeClass('d-none').addClass('alert-danger animate__shakeX').text('An error occurred. Please try again.');
                        btn.prop('disabled', false);
                        btnText.removeClass('opacity-50');
                        spinner.addClass('d-none');
                    }
                });
            });
        });

        if(typeof particlesJS !== 'undefined') {
            particlesJS('particles-js', {
                "particles": {
                    "number": { "value": 60, "density": { "enable": true, "value_area": 800 } },
                    "color": { "value": "#00d4ff" },
                    "shape": { "type": "circle" },
                    "opacity": { "value": 0.4, "random": true },
                    "size": { "value": 3, "random": true },
                    "line_linked": {
                        "enable": true,
                        "distance": 150,
                        "color": "#00d4ff",
                        "opacity": 0.15,
                        "width": 1
                    },
                    "move": {
                        "enable": true,
                        "speed": 1.5,
                        "direction": "none",
                        "random": true,
                        "straight": false,
                        "out_mode": "out",
                        "bounce": false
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
                        "grab": { "distance": 180, "line_linked": { "opacity": 0.5 } },
                        "push": { "particles_nb": 3 }
                    }
                },
                "retina_detect": true
            });
        }
    </script>
</body>

</html>
