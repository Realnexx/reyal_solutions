<?php
require_once 'components/auth_check.php';
require_once '../core/helpers/functions.php';
require_once '../models/setting_model.php';
$settings = getAllSystemSettings();
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Security</title>
<?php include('components/links.php'); ?>
  <style>
    .security-card {
      transition: all 0.3s ease;
    }
    .security-card:hover {
      box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
    }
    .form-control:focus,
    .form-select:focus {
      border-color: #5d87ff;
      box-shadow: 0 0 0 0.2rem rgba(93, 135, 255, 0.25);
    }
    .form-check-input:checked {
      background-color: #5d87ff;
      border-color: #5d87ff;
    }
    .form-check-input:checked[type=checkbox] {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
    }
    
    /* Select2 custom styling for Blocked Countries */
    .select2-container--bootstrap-5 .select2-selection--multiple {
      border: 1px solid #dfe5ef;
      border-radius: 7px;
      min-height: 42px;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
      background-color: #ffe2e5;
      border: 1px solid #ff5a6e;
      color: #ff5a6e;
      border-radius: 5px;
      padding: 0px 8px;
      font-size: 0.85rem;
      margin-top: 6px;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
      color: #ff5a6e;
      margin-right: 5px;
      border-right: none;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove:hover {
      background-color: transparent;
      color: #dc3545;
    }
    
    /* Enhanced Action Cards */
    .security-action-card {
      border-radius: 12px;
      border: none;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
    }
    .security-action-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    }
  </style>
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <?php include 'components/sidebar.php'; ?>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
     <?php include 'components/header.php'; ?>
      <!--  Header End -->
      <div class="container-fluid">
        <!-- Page Header -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h3 class="card-title mb-0">Security Settings</h3>
                    <p class="text-muted mb-0">Manage your system security configuration</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" id="saveSecuritySettings">
                      <i class="ti ti-device-floppy me-1"></i> Save Security Settings
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <form id="advancedSecurityForm">
        <div class="row mt-4">
          <div class="col-12">
            <!-- Security Settings -->
            <div class="card">
              <div class="card-header">
                <h5 class="card-title mb-0">Security Configuration</h5>
              </div>
              <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="passwordMinLength" class="form-label">Minimum Password Length</label>
                        <input type="number" class="form-control" id="passwordMinLength" name="password_min_length" value="<?php echo htmlspecialchars($settings['password_min_length'] ?? '8'); ?>">
                        <div class="form-text">Minimum number of characters required for passwords</div>
                      </div>
                      <div class="mb-3">
                        <label for="maxLoginAttempts" class="form-label">Max Login Attempts</label>
                        <input type="number" class="form-control" id="maxLoginAttempts" name="max_login_attempts" value="<?php echo htmlspecialchars($settings['max_login_attempts'] ?? '5'); ?>">
                        <div class="form-text">Number of failed login attempts before lockout</div>
                      </div>
                      <div class="mb-3">
                        <label for="lockoutDuration" class="form-label">Lockout Duration (minutes)</label>
                        <input type="number" class="form-control" id="lockoutDuration" name="lockout_duration" value="<?php echo htmlspecialchars($settings['lockout_duration'] ?? '30'); ?>">
                        <div class="form-text">Duration to lock account after max failed attempts</div>
                      </div>
                      <div class="mb-3">
                        <label for="sessionTimeout" class="form-label">Session Timeout (minutes)</label>
                        <input type="number" class="form-control" id="sessionTimeout" name="session_timeout" value="<?php echo htmlspecialchars($settings['session_timeout'] ?? '60'); ?>">
                        <div class="form-text">Duration before session expires automatically</div>
                      </div>
                      <div class="mb-3">
                        <label for="passwordExpiry" class="form-label">Password Expiry (days)</label>
                        <input type="number" class="form-control" id="passwordExpiry" name="password_expiry" value="<?php echo htmlspecialchars($settings['password_expiry'] ?? '90'); ?>">
                        <div class="form-text">Days before password expires and requires change</div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3 form-check form-switch mt-3">
                        <input type="checkbox" class="form-check-input" id="twoFactorAuth" name="two_factor_auth" <?php echo ($settings['two_factor_auth'] ?? '0') === '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label ps-2" for="twoFactorAuth">Enable Two-Factor Authentication</label>
                        <div class="form-text ps-2">Require additional verification for login</div>
                      </div>
                      <div class="mb-3 form-check form-switch mt-3">
                        <input type="checkbox" class="form-check-input" id="forceHttps" name="force_https" <?php echo ($settings['force_https'] ?? '0') === '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label ps-2" for="forceHttps">Force HTTPS</label>
                        <div class="form-text ps-2">Redirect all HTTP traffic to HTTPS</div>
                      </div>
                      <div class="mb-3 form-check form-switch mt-3">
                        <input type="checkbox" class="form-check-input" id="loginCaptcha" name="login_captcha" <?php echo ($settings['login_captcha'] ?? '0') === '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label ps-2" for="loginCaptcha">Enable Login Captcha</label>
                        <div class="form-text ps-2">Prevent automated login attempts</div>
                      </div>
                      <div class="mb-3 form-check form-switch mt-3">
                        <input type="checkbox" class="form-check-input" id="passwordHistory" name="password_history" <?php echo ($settings['password_history'] ?? '0') === '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label ps-2" for="passwordHistory">Enforce Password History</label>
                        <div class="form-text ps-2">Prevent reuse of last 5 passwords</div>
                      </div>
                      <div class="mb-3 form-check form-switch mt-3">
                        <input type="checkbox" class="form-check-input" id="accountLockout" name="account_lockout" <?php echo ($settings['account_lockout'] ?? '1') === '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label ps-2" for="accountLockout">Enable Account Lockout</label>
                        <div class="form-text ps-2">Lock accounts after multiple failed attempts</div>
                      </div>
                      <div class="mb-3 form-check form-switch mt-3">
                        <input type="checkbox" class="form-check-input" id="passwordComplexity" name="password_complexity" <?php echo ($settings['password_complexity'] ?? '1') === '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label ps-2" for="passwordComplexity">Require Password Complexity</label>
                        <div class="form-text ps-2">Require uppercase, lowercase, number, and special character</div>
                      </div>
                    </div>
                  </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row mt-4">
          <div class="col-12">
            <!-- Security Policies -->
            <div class="card">
              <div class="card-header">
                <h5 class="card-title mb-0">Security Policies</h5>
              </div>
              <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="allowedIpRanges" class="form-label">Allowed IP Ranges</label>
                        <textarea class="form-control" id="allowedIpRanges" name="allowed_ip_ranges" rows="3"><?php echo htmlspecialchars($settings['allowed_ip_ranges'] ?? "192.168.1.0/24\n10.0.0.0/8"); ?></textarea>
                        <div class="form-text">IP ranges allowed to access the system (one per line)</div>
                      </div>
                      <div class="mb-3">
                        <?php 
                          $blockedCountries = isset($settings['blocked_countries']) ? explode(',', $settings['blocked_countries']) : ['CN', 'RU', 'KP', 'IR'];
                        ?>
                        <label for="blockedCountries" class="form-label">Blocked Countries</label>
                        <select class="form-select select2-blocked-countries" id="blockedCountries" name="blocked_countries[]" multiple="multiple">
                          <option value="AF" <?php echo in_array('AF', $blockedCountries) ? 'selected' : ''; ?>>Afghanistan</option>
                          <option value="BY" <?php echo in_array('BY', $blockedCountries) ? 'selected' : ''; ?>>Belarus</option>
                          <option value="CN" <?php echo in_array('CN', $blockedCountries) ? 'selected' : ''; ?>>China</option>
                          <option value="CU" <?php echo in_array('CU', $blockedCountries) ? 'selected' : ''; ?>>Cuba</option>
                          <option value="IR" <?php echo in_array('IR', $blockedCountries) ? 'selected' : ''; ?>>Iran</option>
                          <option value="IQ" <?php echo in_array('IQ', $blockedCountries) ? 'selected' : ''; ?>>Iraq</option>
                          <option value="KP" <?php echo in_array('KP', $blockedCountries) ? 'selected' : ''; ?>>North Korea</option>
                          <option value="RU" <?php echo in_array('RU', $blockedCountries) ? 'selected' : ''; ?>>Russia</option>
                          <option value="SO" <?php echo in_array('SO', $blockedCountries) ? 'selected' : ''; ?>>Somalia</option>
                          <option value="SY" <?php echo in_array('SY', $blockedCountries) ? 'selected' : ''; ?>>Syria</option>
                          <option value="UA" <?php echo in_array('UA', $blockedCountries) ? 'selected' : ''; ?>>Ukraine</option>
                          <option value="VE" <?php echo in_array('VE', $blockedCountries) ? 'selected' : ''; ?>>Venezuela</option>
                          <option value="YE" <?php echo in_array('YE', $blockedCountries) ? 'selected' : ''; ?>>Yemen</option>
                        </select>
                        <div class="form-text">Select countries to block access from. Items are highlighted in red.</div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="securityHeaders" class="form-label">Security Headers</label>
                        <div class="form-check form-switch mb-3 mt-2">
                          <input type="checkbox" class="form-check-input" id="enableHSTS" name="enable_hsts" <?php echo ($settings['enable_hsts'] ?? '1') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ps-2" for="enableHSTS">Enable HTTP Strict Transport Security (HSTS)</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                          <input type="checkbox" class="form-check-input" id="enableCSP" name="enable_csp" <?php echo ($settings['enable_csp'] ?? '1') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ps-2" for="enableCSP">Enable Content Security Policy (CSP)</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                          <input type="checkbox" class="form-check-input" id="enableXSS" name="enable_xss" <?php echo ($settings['enable_xss'] ?? '1') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ps-2" for="enableXSS">Enable XSS Protection</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                          <input type="checkbox" class="form-check-input" id="enableFrameOptions" name="enable_frame_options" <?php echo ($settings['enable_frame_options'] ?? '1') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ps-2" for="enableFrameOptions">Enable Frame Options (X-Frame-Options)</label>
                        </div>
                      </div>
                    </div>
                  </div>
              </div>
            </div>
          </div>
        </div>
        </form>
        
        <div class="row mt-4">
          <div class="col-12">
            <!-- Change My Password -->
            <div class="card">
              <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Change My Password</h5>
              </div>
              <div class="card-body pb-3">
                <form id="changePasswordForm">
                  <div class="row">
                    <div class="col-md-4">
                      <div class="mb-3">
                        <label for="currentPassword" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="currentPassword" name="current_password" required>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="mb-3">
                        <label for="newPassword" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="newPassword" name="new_password" required>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                      </div>
                    </div>
                  </div>
                  <div class="mb-2">
                      <button type="button" class="btn btn-primary" id="changePasswordBtn">
                        <i class="ti ti-lock me-1"></i> Update Password
                      </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row mt-4">
          <div class="col-12">
            <!-- Security Actions -->
            <div class="card">
              <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Security Actions</h5>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4">
                    <div class="card bg-light-primary border-primary security-action-card">
                      <div class="card-body text-center">
                        <i class="ti ti-shield-check fs-1 text-primary"></i>
                        <h6 class="card-title mt-2">Run Security Scan</h6>
                        <p class="card-text text-muted mb-3">Scan for vulnerabilities and security issues</p>
                        <button class="btn btn-primary" id="runSecurityScan">
                          <i class="ti ti-scan me-1"></i> Scan Now
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card bg-light-success border-success security-action-card">
                      <div class="card-body text-center">
                        <i class="ti ti-password fs-1 text-success"></i>
                        <h6 class="card-title mt-2">Reset All Passwords</h6>
                        <p class="card-text text-muted mb-1">Force all users to reset their passwords.</p>
                        <p class="text-danger small mb-3 fw-bold">Default Password: Password_123!</p>
                        <button class="btn btn-success" id="resetAllPasswords">
                          <i class="ti ti-refresh me-1"></i> Reset Passwords
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card bg-light-warning border-warning security-action-card">
                      <div class="card-body text-center">
                        <i class="ti ti-shield-x fs-1 text-warning"></i>
                        <h6 class="card-title mt-2">Security Audit</h6>
                        <p class="card-text text-muted mb-3">Review security logs and access history</p>
                        <button class="btn btn-warning" id="securityAudit">
                          <i class="ti ti-file-text me-1"></i> View Audit
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
     <?php include('components/footer.php'); ?>
      </div>
    </div>
  </div>
 <?php include('components/scripts.php'); ?>
 <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
 <script>
   $(document).ready(function() {
     // Initialize Select2 for Blocked Countries
     $('.select2-blocked-countries').select2({
       theme: 'bootstrap-5',
       placeholder: 'Select countries to block',
       allowClear: true,
       width: '100%'
     });

     // Save security settings button
     $('#saveSecuritySettings').on('click', function() {
       const btn = $(this);
       const origText = btn.html();
       const formData = new FormData($('#advancedSecurityForm')[0]);
       formData.append('action', 'update_advanced_security_settings');

       btn.html('<span class="spinner-border spinner-border-sm me-2" role="status"></span> Saving...').prop('disabled', true);

       $.ajax({
         url: 'actions/admin_actions.php',
         type: 'POST',
         data: formData,
         processData: false,
         contentType: false,
         dataType: 'json',
         success: function(response) {
           Swal.fire({
             icon: response.success ? 'success' : 'error',
             title: response.success ? 'Saved!' : 'Error!',
             text: response.message,
             timer: response.success ? 1500 : undefined,
             showConfirmButton: !response.success
           });
         },
         error: function() {
           Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong while saving.' });
         },
         complete: function() {
           btn.html(origText).prop('disabled', false);
         }
       });
     });
     
     // Change Password button
     $('#changePasswordBtn').on('click', function() {
       const btn = $(this);
       const origText = btn.html();
       
       const currentPassword = $('#currentPassword').val();
       const newPassword = $('#newPassword').val();
       const confirmPassword = $('#confirmPassword').val();
       
       if (!currentPassword || !newPassword || !confirmPassword) {
           Swal.fire({ icon: 'warning', title: 'Missing Fields', text: 'Please fill out all password fields.' });
           return;
       }
       
       if (newPassword !== confirmPassword) {
           Swal.fire({ icon: 'warning', title: 'Password Mismatch', text: 'New password and confirmation do not match.' });
           return;
       }

       btn.html('<span class="spinner-border spinner-border-sm me-2" role="status"></span> Updating...').prop('disabled', true);

       $.ajax({
         url: 'actions/admin_actions.php',
         type: 'POST',
         dataType: 'json',
         data: {
             action: 'change_my_password',
             current_password: currentPassword,
             new_password: newPassword
         },
         success: function(response) {
           Swal.fire({
             icon: response.success ? 'success' : 'error',
             title: response.success ? 'Updated!' : 'Error',
             text: response.message
           });
           
           if (response.success) {
               $('#changePasswordForm')[0].reset();
           }
         },
         error: function() {
           Swal.fire({ icon: 'error', title: 'Error', text: 'A server error occurred while updating the password.' });
         },
         complete: function() {
           btn.html(origText).prop('disabled', false);
         }
       });
     });

     // Run security scan button
     $('#runSecurityScan').on('click', function() {
       Swal.fire({
         title: 'Run Security Scan?',
         text: 'This will scan for vulnerabilities and mismatched hashes. This might take a moment.',
         icon: 'info',
         showCancelButton: true,
         confirmButtonText: 'Yes, run scan',
         showLoaderOnConfirm: true,
         preConfirm: () => {
           return $.post('actions/admin_actions.php', { action: 'run_security_scan' }, null, 'json')
             .catch(() => {
               Swal.showValidationMessage('Request failed');
             });
         },
         allowOutsideClick: () => !Swal.isLoading()
       }).then((result) => {
         if (result.isConfirmed && result.value) {
           Swal.fire({
             icon: result.value.success ? 'success' : 'warning',
             title: 'Scan Complete',
             text: result.value.message
           });
         }
       });
     });

     // Reset all passwords button
     $('#resetAllPasswords').on('click', function() {
       Swal.fire({
         title: 'Reset All Passwords?',
         text: 'Are you absolutely sure? All users will be forced to log in with the default credential system and reset their passwords. This action cannot be undone!',
         icon: 'warning',
         showCancelButton: true,
         confirmButtonColor: '#d33',
         cancelButtonColor: '#3085d6',
         confirmButtonText: 'Yes, force reset',
         showLoaderOnConfirm: true,
         preConfirm: () => {
           return $.post('actions/admin_actions.php', { action: 'reset_all_passwords' }, null, 'json')
             .catch(() => {
               Swal.showValidationMessage('Request failed');
             });
         },
         allowOutsideClick: () => !Swal.isLoading()
       }).then((result) => {
         if (result.isConfirmed && result.value) {
           Swal.fire({
             icon: result.value.success ? 'success' : 'error',
             title: result.value.success ? 'Passwords Reset' : 'Failed',
             text: result.value.message
           });
         }
       });
     });

     // Security audit button
     $('#securityAudit').on('click', function() {
       window.location.href = 'audit-logs.php';
     });
   });
 </script>
</body>

</html>