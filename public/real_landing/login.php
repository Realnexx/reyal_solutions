<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Reyal Solutions</title>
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
            max-width: 450px;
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
                        <i class="fas fa-fingerprint"></i>
                    </div>
                    <h2 class="fw-bold mb-1">Welcome Back</h2>
                    <p class="text-primary mb-4 small">Sign in to access your dashboard</p>
                    
                    <form action="#" method="POST" class="text-start">
                        <div class="mb-3">
                            <label for="username" class="form-label small text-white">Username</label>
                            <div class="input-icon-wrapper">
                                <input type="text" class="form-control form-control-custom with-icon w-100" id="username" placeholder="Enter your username" required>
                                <i class="fas fa-user input-icon-left"></i>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label for="password" class="form-label small text-white">Password</label>
                                <a href="forgot-password.php" class="small text-primary text-decoration-none hover-white">Forgot Password?</a>
                            </div>
                            <div class="input-icon-wrapper">
                                <input type="password" class="form-control form-control-custom with-icon w-100" id="password" placeholder="••••••••" required style="padding-right: 45px;">
                                <i class="fas fa-lock input-icon-left"></i>
                                <i class="fas fa-eye toggle-password" id="togglePasswordBtn"></i>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary cta-glow w-100 rounded-pill py-2 fw-semibold mb-4">
                            Sign In <i class="fas fa-arrow-right ms-2 btn-icon-transition"></i>
                        </button>
                    </form>
                    
                    <p class="text-white small mb-0">
                        Don't have an account? <a href="signup.php" class="text-primary fw-semibold text-decoration-none hover-white">Sign up</a>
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
