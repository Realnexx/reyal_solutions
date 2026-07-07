<?php
require_once __DIR__ . '/../core/auth/auth.php';
require_once __DIR__ . '/../core/helpers/functions.php';

// Require customer login
if (!isLoggedIn() || !isset($_SESSION['user_role']) || strtolower($_SESSION['user_role']) !== 'customer') {
    header("Location: customer_login.php");
    exit();
}

$siteName = getSystemSetting('site_name', 'Reyal Solutions');
$dbLogo = getSystemSetting('site_logo', '');
$logoPath = !empty($dbLogo) ? '../' . $dbLogo : '../admin/assets/images/logos/reyal.jpg';
$passwordMinLength = (int)getSystemSetting('password_min_length', '8');

// Get current user info from session
$userId = $_SESSION['user_id'];
$username = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'] ?? '';

// Connect to database to fetch current details
$conn = getDBConnection();


// Fetch fresh details for input display
$userQuery = $conn->prepare("SELECT * FROM users WHERE id = ?");
$userQuery->bind_param("i", $userId);
$userQuery->execute();
$userData = $userQuery->get_result()->fetch_assoc();
$userQuery->close();

$displayName = !empty($userData['display_name']) ? $userData['display_name'] : (!empty($userData['first_name']) ? $userData['first_name'] . ' ' . $userData['last_name'] : $username);

// Get Client table company name
$clientQuery = $conn->prepare("SELECT * FROM clients WHERE email = ? LIMIT 1");
$clientQuery->bind_param("s", $userEmail);
$clientQuery->execute();
$clientData = $clientQuery->get_result()->fetch_assoc();
$companyName = $clientData ? $clientData['company_name'] : "Individual Client";
$clientQuery->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account Settings | <?= htmlspecialchars($siteName) ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS & FontAwesome & SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Custom styling inside public folder -->
    <style>
        :root {
            --primary: #0f62fe;
            --primary-hover: #0043ce;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --border-color: rgba(15, 23, 42, 0.08);
            --transition-smooth: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Portal Navbar */
        .portal-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-color);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .portal-brand img {
            height: 46px;
            object-fit: contain;
        }

        /* Container Layout */
        .portal-layout {
            display: flex;
            flex: 1;
        }

        /* Sidebar Navigation */
        .portal-sidebar {
            width: 260px;
            background-color: #ffffff;
            border-right: 1px solid var(--border-color);
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-shrink: 0;
        }

        .sidebar-menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition-smooth);
        }

        .sidebar-menu-link:hover {
            background-color: #f1f5f9;
            color: var(--primary);
        }

        .sidebar-menu-link.active {
            background-color: #eff6ff;
            color: var(--primary);
            font-weight: 600;
        }

        .portal-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        /* Cards & Widgets */
        .portal-card {
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            padding: 24px;
            height: 100%;
        }

        /* Forms */
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .form-control {
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.92rem;
            transition: var(--transition-smooth);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 98, 254, 0.15);
            outline: none;
        }

        .btn-save {
            background-color: var(--primary);
            color: #ffffff;
            font-weight: 600;
            padding: 10px 24px;
            border-radius: 10px;
            border: none;
            transition: var(--transition-smooth);
        }

        .btn-save:hover {
            background-color: var(--primary-hover);
        }

        @media (max-width: 991.98px) {
            .portal-layout {
                flex-direction: column;
            }

            .portal-sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
                padding: 16px;
            }

            .portal-content {
                padding: 20px;
            }
        }

        @media (max-width: 767.98px) {
            .portal-sidebar {
                display: none;
            }

            .portal-content {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

    <!-- Portal Top Navbar -->
    <?php include 'includes/client-header.php'; ?>

    <!-- Main Layout Container -->
    <div class="portal-layout">

        <!-- Sidebar Navigation -->
        <?php include 'includes/client-sidebar.php'; ?>

        <!-- Main Content Area -->
        <main class="portal-content">

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h3 class="fw-bold mb-1">My Account Settings</h3>
                    <p class="text-muted mb-0">Update your contact profile or change account security settings.</p>
                </div>
            </div>

            <!-- Status Alerts (Removed - now using SweetAlert2) -->

            <div class="row g-4">

                <!-- Left: Edit Settings Form -->
                <div class="col-lg-8">
                    <div class="portal-card">
                        <h5 class="fw-bold mb-4">Profile Information</h5>

                        <form id="profileForm" enctype="multipart/form-data">

                            <!-- Avatar Upload Section -->
                            <div class="d-flex align-items-center gap-4 mb-4 pb-4" style="border-bottom: 1px solid rgba(15,23,42,0.07);">
                                <div class="position-relative flex-shrink-0" style="width: 80px; height: 80px;">
                                    <?php
                                    $avatarSrc = !empty($userData['avatar_path'])
                                        ? '../' . htmlspecialchars($userData['avatar_path'])
                                        : null;
                                    ?>
                                    <?php if ($avatarSrc): ?>
                                        <img src="<?= $avatarSrc ?>" alt="Profile Photo"
                                            id="avatarPreview"
                                            class="rounded-circle object-fit-cover"
                                            style="width:80px;height:80px;border:3px solid #e2e8f0;">
                                    <?php else: ?>
                                        <div id="avatarInitial"
                                            class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                            style="width:80px;height:80px;background:linear-gradient(135deg,#0f62fe,#7c3aed);color:#fff;font-size:1.8rem;border:3px solid #e2e8f0;">
                                            <?= strtoupper(substr($username, 0, 1)) ?>
                                        </div>
                                        <img src="" alt="" id="avatarPreview"
                                            class="rounded-circle object-fit-cover d-none"
                                            style="width:80px;height:80px;border:3px solid #e2e8f0;">
                                    <?php endif; ?>
                                    <!-- Camera overlay trigger -->
                                    <label for="avatarInput" class="position-absolute bottom-0 end-0 d-flex align-items-center justify-content-center rounded-circle border border-2 border-white"
                                        style="width:28px;height:28px;background:#0f62fe;cursor:pointer;box-shadow:0 2px 8px rgba(15,98,254,0.3);">
                                        <i class="fa-solid fa-camera" style="font-size:0.65rem;color:#fff;"></i>
                                    </label>
                                    <input type="file" id="avatarInput" name="avatar" accept="image/*" class="d-none">
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1" style="font-size: 0.95rem;">Profile Photo</h6>
                                    <p class="text-muted mb-2" style="font-size: 0.78rem;">JPG, PNG, GIF or WEBP &middot; Max 2MB</p>
                                    <span id="avatarFileName" class="text-muted" style="font-size: 0.75rem; font-style: italic;">No file chosen</span>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="first_name" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name"
                                            value="<?= htmlspecialchars($userData['first_name'] ?? '') ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name"
                                            value="<?= htmlspecialchars($userData['last_name'] ?? '') ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control bg-light" id="email"
                                            value="<?= htmlspecialchars($userData['email'] ?? '') ?>" readonly disabled>
                                        <span class="text-muted small" style="font-size: 0.72rem;">Email cannot be
                                            updated. Please contact support.</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" id="phone" name="phone"
                                            value="<?= htmlspecialchars($userData['phone'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            <h5 class="fw-bold mb-3">Security & Password Update</h5>
                            <p class="text-muted small mb-4">Leave empty if you don't want to change your current
                            <p class="text-muted small mb-4">Leave empty if you don't want to change your current login password.</p>

                             <div class="row g-3">
                                 <div class="col-md-6">
                                     <div class="mb-3">
                                         <label for="new_password" class="form-label">New Password</label>
                                         <div class="input-group">
                                             <input type="password" class="form-control" id="new_password"
                                                 name="new_password" placeholder="••••••••">
                                             <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password">
                                                 <i class="fa-regular fa-eye"></i>
                                             </button>
                                         </div>
                                         <div class="form-text text-muted" style="font-size: 0.75rem;">Minimum <?= $passwordMinLength ?> characters required.</div>
                                     </div>
                                 </div>
                                 <div class="col-md-6">
                                     <div class="mb-3">
                                         <label for="confirm_password" class="form-label">Confirm New Password</label>
                                         <div class="input-group">
                                             <input type="password" class="form-control" id="confirm_password"
                                                 name="confirm_password" placeholder="••••••••">
                                             <button class="btn btn-outline-secondary toggle-password" type="button" data-target="confirm_password">
                                                 <i class="fa-regular fa-eye"></i>
                                             </button>
                                         </div>
                                     </div>
                                 </div>
                             </div>

                            <div class="mt-4 text-end">
                                <button type="submit" class="btn-save">Save Changes <i
                                        class="fa-regular fa-floppy-disk ms-1"></i></button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right: Profile Card Summary -->
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="portal-card text-center py-4">
                        <?php if (!empty($userData['avatar_path'])): ?>
                            <img src="../<?= htmlspecialchars($userData['avatar_path']) ?>"
                                alt="Profile Photo"
                                class="rounded-circle object-fit-cover mx-auto mb-3 d-block"
                                style="width:80px;height:80px;border:3px solid #e2e8f0;box-shadow:0 8px 24px rgba(15,98,254,0.15);">
                        <?php else: ?>
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold mx-auto mb-3"
                                style="width: 80px; height: 80px; font-size: 2.2rem; box-shadow: 0 8px 24px rgba(15, 98, 254, 0.2);">
                                <?= strtoupper(substr($username, 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($displayName) ?></h5>
                        <p class="text-muted small mb-2"><?= htmlspecialchars($companyName) ?></p>
                        <span
                            class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fw-bold text-uppercase"
                            style="font-size: 0.7rem; letter-spacing: 0.5px;">Active Client</span>

                        <hr class="my-4 text-muted opacity-25">

                        <div class="text-start px-2">
                            <span class="text-muted small d-block mb-1">Username:</span>
                            <span class="fw-semibold text-dark d-block mb-3"
                                style="font-size: 0.92rem;"><?= htmlspecialchars($userData['username'] ?? '') ?></span>

                            <span class="text-muted small d-block mb-1">Email:</span>
                            <span class="fw-semibold text-dark d-block mb-3"
                                style="font-size: 0.92rem;"><?= htmlspecialchars($userData['email'] ?? '') ?></span>

                            <span class="text-muted small d-block mb-1">Registered Since:</span>
                            <span class="fw-semibold text-dark d-block"
                                style="font-size: 0.92rem;"><?= date('M d, Y', strtotime($userData['created_at'])) ?></span>
                        </div>
                    </div>
                </div>

            </div>

        </main>
    </div>

    <!-- jQuery and SweetAlert2 -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Live avatar preview
        const avatarInput = document.getElementById('avatarInput');
        const avatarPreview = document.getElementById('avatarPreview');
        const avatarInitial = document.getElementById('avatarInitial');
        const avatarFileName = document.getElementById('avatarFileName');

        if (avatarInput) {
            avatarInput.addEventListener('change', function () {
                const file = this.files[0];
                if (!file) return;

                avatarFileName.textContent = file.name;

                const reader = new FileReader();
                reader.onload = function (e) {
                    avatarPreview.src = e.target.result;
                    avatarPreview.classList.remove('d-none');
                    if (avatarInitial) avatarInitial.classList.add('d-none');
                };
                reader.readAsDataURL(file);
            });
        }

        // AJAX Form Submission
        $(document).ready(function () {
            // Toggle password visibility
            $('.toggle-password').on('click', function () {
                const targetId = $(this).attr('data-target');
                const targetInput = $('#' + targetId);
                const icon = $(this).find('i');
                
                if (targetInput.attr('type') === 'password') {
                    targetInput.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    targetInput.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            $('#profileForm').on('submit', function (e) {
                e.preventDefault();

                const submitBtn = $(this).find('button[type="submit"]');
                const originalHtml = submitBtn.html();

                // Validate passwords match and length on client side
                const newPass = $('#new_password').val();
                const confirmPass = $('#confirm_password').val();
                const minLength = <?= $passwordMinLength ?>;
                const requireComplexity = <?= getSystemSetting('password_complexity', '1') === '1' ? 'true' : 'false' ?>;

                if (newPass) {
                    if (newPass.length < minLength) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Password Too Short',
                            text: `Password must be at least ${minLength} characters long.`,
                            confirmButtonColor: '#0f62fe'
                        });
                        return;
                    }
                    if (requireComplexity) {
                        const hasUppercase = /[A-Z]/.test(newPass);
                        const hasLowercase = /[a-z]/.test(newPass);
                        const hasNumber = /[0-9]/.test(newPass);
                        const hasSpecial = /[^A-Za-z0-9]/.test(newPass);

                        if (!hasUppercase || !hasLowercase || !hasNumber || !hasSpecial) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Weak Password',
                                text: 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
                                confirmButtonColor: '#0f62fe'
                            });
                            return;
                        }
                    }
                    if (newPass !== confirmPass) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Password Mismatch',
                            text: 'New passwords do not match.',
                            confirmButtonColor: '#0f62fe'
                        });
                        return;
                    }
                }

                // Show loading state
                submitBtn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Saving...').prop('disabled', true);

                // Build Form Data to handle files
                const formData = new FormData(this);
                formData.append('action', 'update_profile');

                $.ajax({
                    url: 'actions/account_actions.php',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function (response) {
                        submitBtn.html(originalHtml).prop('disabled', false);
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message || 'Profile updated successfully!',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(function () {
                                location.reload(); // Reload to refresh all PHP bindings & session state cleanly
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Update Failed',
                                text: response.message || 'Something went wrong.',
                                confirmButtonColor: '#0f62fe'
                            });
                        }
                    },
                    error: function () {
                        submitBtn.html(originalHtml).prop('disabled', false);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to communicate with the server.',
                            confirmButtonColor: '#0f62fe'
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>