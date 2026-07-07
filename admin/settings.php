<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Settings</title>
<?php 
require_once 'components/auth_check.php';
require_once '../models/setting_model.php';
require_once '../core/helpers/functions.php';

// Fetch all system settings
$settings = getAllSystemSettings();

include('components/links.php'); 
?>
  <style>
    :root {
      --primary-color: #1f52faff;
      --secondary-color: #49beff;
      --bg-light: #f4f6f9;
      --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      --glass-bg: rgba(255, 255, 255, 0.9);
      --transition: all 0.3s ease;
    }

    body {
      background-color: var(--bg-light);
    }

    .card {
      border: none;
      border-radius: 20px;
      box-shadow: var(--card-shadow);
      background: var(--glass-bg);
      backdrop-filter: blur(10px);
      transition: var(--transition);
      margin-bottom: 24px;
    }

    .card:hover {
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    }

    .page-header-card {
      background: linear-gradient(135deg, var(--primary-color), #4e62ff);
      color: white;
      padding: 2rem;
    }
    
    .page-header-card .text-muted {
      color: rgba(255, 255, 255, 0.8) !important;
    }

    /* Vertical Navigation Styling */
    .settings-nav {
      background: transparent;
      padding: 0;
    }

    .settings-nav .list-group-item {
      border: none;
      background: transparent;
      padding: 5px 10px;
      margin-bottom: 8px;
    }

    .settings-nav .nav-link-custom {
      display: flex;
      align-items: center;
      padding: 12px 20px;
      border-radius: 14px;
      color: #777;
      font-weight: 600;
      transition: var(--transition);
      width: 100%;
    }

    .settings-nav .nav-link-custom i {
      font-size: 1.25rem;
      margin-right: 12px;
      transition: var(--transition);
    }

    .settings-nav .nav-link-custom.active {
      background: white;
      color: var(--primary-color);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .settings-nav .nav-link-custom.active i {
      color: var(--primary-color);
      transform: scale(1.1);
    }

    .settings-nav .nav-link-custom:hover:not(.active) {
      background: rgba(255, 255, 255, 0.5);
      color: #555;
      transform: translateX(5px);
    }

    /* Settings section containers */
    .setting-section {
      display: none;
      animation: fadeIn 0.4s ease-out;
    }

    .setting-section.active {
      display: block;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Form Controls */
    .form-label {
      font-weight: 600;
      font-size: 0.85rem;
      color: #555;
      margin-bottom: 8px;
    }

    .form-control, .form-select {
      border-radius: 12px;
      border: 1px solid #e1e4e8;
      padding: 12px 15px;
      font-size: 0.95rem;
      transition: var(--transition);
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 4px rgba(93, 135, 255, 0.1);
    }

    .btn {
      border-radius: 12px;
      padding: 12px 24px;
      font-weight: 600;
      transition: var(--transition);
    }

    .btn-primary {
      box-shadow: 0 4px 12px rgba(93, 135, 255, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(93, 135, 255, 0.4);
    }

    .card-header {
      background: transparent;
      border-bottom: 1px solid #f1f4f8;
      padding: 20px 25px;
    }

    .card-header h5 {
      font-weight: 700;
      color: #333;
    }

    /* Custom form switch */
    .form-check-input {
      width: 2.5em;
      height: 1.25em;
      margin-top: 0.25em;
      cursor: pointer;
    }

    .form-check-input:checked {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }
  </style>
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
            <div class="card page-header-card">
              <div class="card-body p-0">
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h3 class="fw-bold mb-1 text-white">System Settings</h3>
                    <p class="text-white opacity-75 mb-0">Manage your system configuration and global preferences</p>
                  </div>
                  <div>
                    <button class="btn btn-white text-primary bg-white px-4" id="saveSettings">
                      <i class="ti ti-device-floppy me-2"></i> Save Changes
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row mt-4">
          <div class="col-lg-3">
            <div class="card shadow-none bg-transparent">
              <div class="card-body p-0">
                <ul class="list-group settings-nav" id="settingsSidebar">
                  <li class="list-group-item">
                    <a href="#general" class="nav-link-custom active">
                      <i class="ti ti-settings"></i>
                      <span>General</span>
                    </a>
                  </li>
                  <li class="list-group-item">
                    <a href="#company" class="nav-link-custom">
                      <i class="ti ti-building"></i>
                      <span>Company</span>
                    </a>
                  </li>
                  <li class="list-group-item">
                    <a href="#email" class="nav-link-custom">
                      <i class="ti ti-mail"></i>
                      <span>Email</span>
                    </a>
                  </li>
                  <li class="list-group-item">
                    <a href="#security" class="nav-link-custom">
                      <i class="ti ti-shield-lock"></i>
                      <span>Security</span>
                    </a>
                  </li>
                  <li class="list-group-item">
                    <a href="#payment" class="nav-link-custom">
                      <i class="ti ti-credit-card"></i>
                      <span>Payment</span>
                    </a>
                  </li>
                  <li class="list-group-item">
                    <a href="#notifications" class="nav-link-custom">
                      <i class="ti ti-bell"></i>
                      <span>Notifications</span>
                    </a>
                  </li>
                  <li class="list-group-item">
                    <a href="#integrations" class="nav-link-custom">
                      <i class="ti ti-plug"></i>
                      <span>Integrations</span>
                    </a>
                  </li>
                  <li class="list-group-item">
                    <a href="#backup" class="nav-link-custom">
                      <i class="ti ti-database"></i>
                      <span>Backup</span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          
          <div class="col-lg-9">
            <!-- General Settings -->
            <div class="setting-section active" id="general">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">General Settings</h5>
                </div>
                <div class="card-body">
                  <form id="generalSettingsForm" enctype="multipart/form-data">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="siteName" class="form-label">Site Name</label>
                          <input type="text" class="form-control" id="siteName" value="<?php echo htmlspecialchars($settings['site_name'] ?? 'Reyal Solutions'); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="siteDescription" class="form-label">Site Description</label>
                          <textarea class="form-control" id="siteDescription" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-3">
                          <label for="timezone" class="form-label">Timezone</label>
                          <select class="form-select" id="timezone">
                            <option value="UTC" <?php echo ($settings['timezone'] ?? '') === 'UTC' ? 'selected' : ''; ?>>UTC</option>
                            <option value="EST" <?php echo ($settings['timezone'] ?? '') === 'EST' ? 'selected' : ''; ?>>Eastern Time (EST)</option>
                            <option value="PST" <?php echo ($settings['timezone'] ?? '') === 'PST' ? 'selected' : ''; ?>>Pacific Time (PST)</option>
                            <option value="GMT" <?php echo ($settings['timezone'] ?? '') === 'GMT' ? 'selected' : ''; ?>>Greenwich Mean Time (GMT)</option>
                            <option value="CET" <?php echo ($settings['timezone'] ?? '') === 'CET' ? 'selected' : ''; ?>>Central European Time (CET)</option>
                          </select>
                        </div>
                        <div class="mb-3">
                          <label for="dateFormat" class="form-label">Date Format</label>
                          <select class="form-select" id="dateFormat">
                            <option value="Y-m-d" <?php echo ($settings['date_format'] ?? '') === 'Y-m-d' ? 'selected' : ''; ?>>YYYY-MM-DD</option>
                            <option value="m/d/Y" <?php echo ($settings['date_format'] ?? '') === 'm/d/Y' ? 'selected' : ''; ?>>MM/DD/YYYY</option>
                            <option value="d/m/Y" <?php echo ($settings['date_format'] ?? '') === 'd/m/Y' ? 'selected' : ''; ?>>DD/MM/YYYY</option>
                            <option value="F j, Y" <?php echo ($settings['date_format'] ?? '') === 'F j, Y' ? 'selected' : ''; ?>>Month DD, YYYY</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="currency" class="form-label">Currency</label>
                          <select class="form-select" id="currency">
                            <option value="USD" <?php echo ($settings['currency'] ?? '') === 'USD' ? 'selected' : ''; ?>>US Dollar (USD)</option>
                            <option value="EUR" <?php echo ($settings['currency'] ?? '') === 'EUR' ? 'selected' : ''; ?>>Euro (EUR)</option>
                            <option value="GBP" <?php echo ($settings['currency'] ?? '') === 'GBP' ? 'selected' : ''; ?>>British Pound (GBP)</option>
                            <option value="JPY" <?php echo ($settings['currency'] ?? '') === 'JPY' ? 'selected' : ''; ?>>Japanese Yen (JPY)</option>
                            <option value="PHP" <?php echo ($settings['currency'] ?? '') === 'PHP' ? 'selected' : ''; ?>>Philippine Peso (PHP)</option>
                            <option value="SGD" <?php echo ($settings['currency'] ?? '') === 'SGD' ? 'selected' : ''; ?>>Singapore Dollar (SGD)</option>
                            <option value="AUD" <?php echo ($settings['currency'] ?? '') === 'AUD' ? 'selected' : ''; ?>>Australian Dollar (AUD)</option>
                            <option value="CAD" <?php echo ($settings['currency'] ?? '') === 'CAD' ? 'selected' : ''; ?>>Canadian Dollar (CAD)</option>
                            <option value="HKD" <?php echo ($settings['currency'] ?? '') === 'HKD' ? 'selected' : ''; ?>>Hong Kong Dollar (HKD)</option>
                          </select>
                        </div>
                        <div class="mb-4">
                          <label class="form-label d-block">Site Logo</label>
                          <div class="d-flex align-items-start gap-3">
                            <div class="p-2 border rounded-3 bg-light d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; overflow: hidden;">
                                <img src="<?php echo !empty($settings['site_logo']) ? '../' . $settings['site_logo'] : '../assets/images/logos/dark-logo.svg'; ?>" alt="Logo Preview" id="logoPreview" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            </div>
                            <div class="flex-grow-1">
                                <input type="file" class="form-control mb-1" id="logoUpload" name="site_logo" accept="image/*">
                                <small class="text-muted d-block">Recommended: 200x60px, Transparent PNG</small>
                            </div>
                          </div>
                        </div>
                        <div class="mb-4">
                          <label class="form-label d-block">Favicon</label>
                          <div class="d-flex align-items-start gap-3">
                            <div class="p-2 border rounded-3 bg-light d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <img src="<?php echo !empty($settings['site_favicon']) ? '../' . $settings['site_favicon'] : '../assets/images/logos/favicon.png'; ?>" alt="Favicon Preview" id="faviconPreview" style="width: 32px; height: 32px; object-fit: contain;">
                            </div>
                            <div class="flex-grow-1">
                                <input type="file" class="form-control mb-1" id="faviconUpload" name="site_favicon" accept="image/*">
                                <small class="text-muted d-block">Recommended: 32x32px, PNG or ICO</small>
                            </div>
                          </div>
                        </div>
                        <div class="mb-4 form-check form-switch">
                          <input type="checkbox" class="form-check-input" id="maintenanceMode" <?php echo ($settings['maintenance_mode'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-2" for="maintenanceMode">Enable Maintenance Mode</label>
                        </div>
                        <div class="mb-3 form-check form-switch">
                          <input type="checkbox" class="form-check-input" id="registrationEnabled" <?php echo ($settings['registration_enabled'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-2" for="registrationEnabled">Enable User Registration</label>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            
            <!-- Company Settings -->
            <div class="setting-section" id="company">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">Company Settings</h5>
                </div>
                <div class="card-body">
                  <form id="companySettingsForm">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="companyName" class="form-label">Company Name</label>
                          <input type="text" class="form-control" id="companyName" name="company_name" value="<?php echo htmlspecialchars($settings['company_name'] ?? 'Reyal Solutions Inc.'); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="companyEmail" class="form-label">Company Email</label>
                          <input type="email" class="form-control" id="companyEmail" name="company_email" value="<?php echo htmlspecialchars($settings['company_email'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="companyPhone" class="form-label">Company Phone</label>
                          <input type="tel" class="form-control" id="companyPhone" name="company_phone" value="<?php echo htmlspecialchars($settings['company_phone'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="taxId" class="form-label">Tax ID / VAT Number</label>
                          <input type="text" class="form-control" id="taxId" name="tax_id" value="<?php echo htmlspecialchars($settings['tax_id'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="companyWebsite" class="form-label">Website</label>
                          <input type="url" class="form-control" id="companyWebsite" name="company_website" value="<?php echo htmlspecialchars($settings['company_website'] ?? ''); ?>">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="companyAddress" class="form-label">Address</label>
                          <textarea class="form-control" id="companyAddress" name="company_address" rows="3"><?php echo htmlspecialchars($settings['company_address'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-3">
                          <label for="companyCity" class="form-label">City</label>
                          <input type="text" class="form-control" id="companyCity" name="company_city" value="<?php echo htmlspecialchars($settings['company_city'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="companyState" class="form-label">State/Province</label>
                          <input type="text" class="form-control" id="companyState" name="company_state" value="<?php echo htmlspecialchars($settings['company_state'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="companyZip" class="form-label">ZIP / Postal Code</label>
                          <input type="text" class="form-control" id="companyZip" name="company_zip" value="<?php echo htmlspecialchars($settings['company_zip'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="companyCountry" class="form-label">Country</label>
                          <select class="form-select" id="companyCountry" name="company_country">
                            <?php
                              $countries = [
                                'PH' => 'Philippines', 'US' => 'United States', 'CA' => 'Canada',
                                'GB' => 'United Kingdom', 'AU' => 'Australia', 'SG' => 'Singapore',
                                'JP' => 'Japan', 'DE' => 'Germany', 'FR' => 'France', 'IN' => 'India',
                              ];
                              $currentCountry = $settings['company_country'] ?? 'PH';
                              foreach ($countries as $code => $label) {
                                $selected = $currentCountry === $code ? 'selected' : '';
                                echo "<option value=\"$code\" $selected>$label</option>";
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            
            <!-- Email Settings -->
            <div class="setting-section" id="email">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">Email Settings</h5>
                </div>
                <div class="card-body">
                  <form id="emailSettingsForm">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="smtpHost" class="form-label">SMTP Host</label>
                          <input type="text" class="form-control" id="smtpHost" name="smtp_host" value="<?php echo htmlspecialchars($settings['smtp_host'] ?? ''); ?>" placeholder="e.g. smtp.gmail.com">
                        </div>
                        <div class="mb-3">
                          <label for="smtpPort" class="form-label">SMTP Port</label>
                          <input type="number" class="form-control" id="smtpPort" name="smtp_port" value="<?php echo htmlspecialchars($settings['smtp_port'] ?? '587'); ?>" placeholder="587">
                        </div>
                        <div class="mb-3">
                          <label for="smtpUsername" class="form-label">SMTP Username</label>
                          <input type="text" class="form-control" id="smtpUsername" name="smtp_username" value="<?php echo htmlspecialchars($settings['smtp_username'] ?? ''); ?>" placeholder="your-email@example.com">
                        </div>
                        <div class="mb-3">
                          <label for="smtpPassword" class="form-label">SMTP Password</label>
                          <input type="password" class="form-control" id="smtpPassword" name="smtp_password" value="<?php echo htmlspecialchars($settings['smtp_password'] ?? ''); ?>" placeholder="••••••••">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="emailFrom" class="form-label">From Email</label>
                          <input type="email" class="form-control" id="emailFrom" name="email_from" value="<?php echo htmlspecialchars($settings['email_from'] ?? ''); ?>" placeholder="noreply@example.com">
                        </div>
                        <div class="mb-3">
                          <label for="emailName" class="form-label">From Name</label>
                          <input type="text" class="form-control" id="emailName" name="email_from_name" value="<?php echo htmlspecialchars($settings['email_from_name'] ?? ''); ?>" placeholder="Reyal Solutions">
                        </div>
                        <div class="mb-3">
                          <label for="emailEncryption" class="form-label">Encryption</label>
                          <select class="form-select" id="emailEncryption" name="smtp_encryption">
                            <option value="tls" <?php echo ($settings['smtp_encryption'] ?? 'tls') === 'tls' ? 'selected' : ''; ?>>TLS</option>
                            <option value="ssl" <?php echo ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                            <option value="" <?php echo ($settings['smtp_encryption'] ?? 'tls') === '' ? 'selected' : ''; ?>>None</option>
                          </select>
                        </div>
                        <div class="mb-3 form-check form-switch">
                          <input type="checkbox" class="form-check-input" id="emailAuth" name="smtp_auth" <?php echo ($settings['smtp_auth'] ?? '1') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-2" for="emailAuth">Require Authentication</label>
                        </div>
                        <div class="mb-3">
                          <button type="button" class="btn btn-outline-primary" id="testEmail">
                            <i class="ti ti-send me-1"></i> Test Email Configuration
                          </button>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            
            <!-- Security Settings -->
            <div class="setting-section" id="security">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">Security Settings</h5>
                </div>
                <div class="card-body">
                  <form id="securitySettingsForm">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="passwordMinLength" class="form-label">Minimum Password Length</label>
                          <input type="number" class="form-control" id="passwordMinLength" name="password_min_length" min="6" max="32" value="<?php echo htmlspecialchars($settings['password_min_length'] ?? '8'); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="maxLoginAttempts" class="form-label">Max Login Attempts</label>
                          <input type="number" class="form-control" id="maxLoginAttempts" name="max_login_attempts" min="1" max="20" value="<?php echo htmlspecialchars($settings['max_login_attempts'] ?? '5'); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="lockoutDuration" class="form-label">Lockout Duration (minutes)</label>
                          <input type="number" class="form-control" id="lockoutDuration" name="lockout_duration" min="1" value="<?php echo htmlspecialchars($settings['lockout_duration'] ?? '30'); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="sessionTimeout" class="form-label">Session Timeout (minutes)</label>
                          <input type="number" class="form-control" id="sessionTimeout" name="session_timeout" min="5" value="<?php echo htmlspecialchars($settings['session_timeout'] ?? '60'); ?>">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3 form-check form-switch">
                          <input type="checkbox" class="form-check-input" id="twoFactorAuth" name="two_factor_auth" <?php echo ($settings['two_factor_auth'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-2" for="twoFactorAuth">Enable Two-Factor Authentication</label>
                        </div>
                        <div class="mb-3 form-check form-switch">
                          <input type="checkbox" class="form-check-input" id="forceHttps" name="force_https" <?php echo ($settings['force_https'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-2" for="forceHttps">Force HTTPS</label>
                        </div>
                        <div class="mb-3 form-check form-switch">
                          <input type="checkbox" class="form-check-input" id="loginCaptcha" name="login_captcha" <?php echo ($settings['login_captcha'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-2" for="loginCaptcha">Enable Login Captcha</label>
                        </div>
                        <div class="mb-3 form-check form-switch">
                          <input type="checkbox" class="form-check-input" id="passwordHistory" name="password_history" <?php echo ($settings['password_history'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-2" for="passwordHistory">Enforce Password History (Last 5)</label>
                        </div>
                        <div class="mb-3">
                          <button type="button" class="btn btn-outline-danger" id="resetSecurity">
                            <i class="ti ti-shield-x me-1"></i> Reset to Defaults
                          </button>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            
            <!-- Payment Settings -->
            <div class="setting-section" id="payment">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">Payment Settings</h5>
                </div>
                <div class="card-body">
                  <form id="paymentSettingsForm">

                    <!-- General -->
                    <div class="mb-4">
                      <h6 class="fw-semibold text-muted text-uppercase mb-3" style="font-size:0.75rem; letter-spacing:0.08em;">General</h6>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="defaultPaymentMethod" class="form-label">Default Payment Method</label>
                            <select class="form-select" id="defaultPaymentMethod" name="default_payment_method">
                              <option value="stripe" <?php echo ($settings['default_payment_method'] ?? '') === 'stripe' ? 'selected' : ''; ?>>Stripe</option>
                              <option value="paypal" <?php echo ($settings['default_payment_method'] ?? '') === 'paypal' ? 'selected' : ''; ?>>PayPal</option>
                              <option value="gcash" <?php echo ($settings['default_payment_method'] ?? '') === 'gcash' ? 'selected' : ''; ?>>GCash</option>
                              <option value="paymaya" <?php echo ($settings['default_payment_method'] ?? '') === 'paymaya' ? 'selected' : ''; ?>>PayMaya</option>
                              <option value="bank" <?php echo ($settings['default_payment_method'] ?? '') === 'bank' ? 'selected' : ''; ?>>Bank Transfer</option>
                              <option value="cash" <?php echo ($settings['default_payment_method'] ?? '') === 'cash' ? 'selected' : ''; ?>>Cash on Delivery</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3 form-check form-switch mt-4">
                            <input type="checkbox" class="form-check-input" id="enableSandbox" name="payment_sandbox" <?php echo ($settings['payment_sandbox'] ?? '1') === '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label ms-2" for="enableSandbox">Enable Sandbox / Test Mode</label>
                          </div>
                        </div>
                      </div>
                    </div>

                    <hr class="my-3">

                    <!-- Stripe -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-semibold text-muted text-uppercase mb-0" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-credit-card me-1"></i> Stripe</h6>
                        <div class="form-check form-switch mb-0">
                          <input type="checkbox" class="form-check-input" id="enableStripe" name="enable_stripe" <?php echo ($settings['enable_stripe'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-1" for="enableStripe">Enable</label>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="stripePublicKey" class="form-label">Public Key</label>
                            <input type="text" class="form-control" id="stripePublicKey" name="stripe_public_key" value="<?php echo htmlspecialchars($settings['stripe_public_key'] ?? ''); ?>" placeholder="pk_test_...">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="stripeSecretKey" class="form-label">Secret Key</label>
                            <input type="password" class="form-control" id="stripeSecretKey" name="stripe_secret_key" value="<?php echo htmlspecialchars($settings['stripe_secret_key'] ?? ''); ?>" placeholder="sk_test_...">
                          </div>
                        </div>
                      </div>
                    </div>

                    <hr class="my-3">

                    <!-- PayPal -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-semibold text-muted text-uppercase mb-0" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-brand-paypal me-1"></i> PayPal</h6>
                        <div class="form-check form-switch mb-0">
                          <input type="checkbox" class="form-check-input" id="enablePaypal" name="enable_paypal" <?php echo ($settings['enable_paypal'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-1" for="enablePaypal">Enable</label>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="paypalEmail" class="form-label">PayPal Email</label>
                            <input type="email" class="form-control" id="paypalEmail" name="paypal_email" value="<?php echo htmlspecialchars($settings['paypal_email'] ?? ''); ?>" placeholder="paypal@example.com">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="paypalClientId" class="form-label">Client ID</label>
                            <input type="text" class="form-control" id="paypalClientId" name="paypal_client_id" value="<?php echo htmlspecialchars($settings['paypal_client_id'] ?? ''); ?>" placeholder="Client ID">
                          </div>
                        </div>
                      </div>
                    </div>

                    <hr class="my-3">

                    <!-- Bank Transfer -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-semibold text-muted text-uppercase mb-0" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-building-bank me-1"></i> Bank Transfer</h6>
                        <div class="form-check form-switch mb-0">
                          <input type="checkbox" class="form-check-input" id="enableBank" name="enable_bank" <?php echo ($settings['enable_bank'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-1" for="enableBank">Enable</label>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-4">
                          <div class="mb-3">
                            <label for="bankName" class="form-label">Bank Name</label>
                            <input type="text" class="form-control" id="bankName" name="bank_name" value="<?php echo htmlspecialchars($settings['bank_name'] ?? ''); ?>" placeholder="e.g. BDO, BPI, Metrobank">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="mb-3">
                            <label for="accountNumber" class="form-label">Account Number</label>
                            <input type="text" class="form-control" id="accountNumber" name="bank_account_number" value="<?php echo htmlspecialchars($settings['bank_account_number'] ?? ''); ?>" placeholder="XXXXXXXXXX">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="mb-3">
                            <label for="accountName" class="form-label">Account Name</label>
                            <input type="text" class="form-control" id="accountName" name="bank_account_name" value="<?php echo htmlspecialchars($settings['bank_account_name'] ?? ''); ?>" placeholder="Account holder name">
                          </div>
                        </div>
                      </div>
                    </div>

                    <hr class="my-3">

                    <!-- E-Wallets -->
                    <div class="mb-4">
                      <h6 class="fw-semibold text-muted text-uppercase mb-3" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-wallet me-1"></i> Philippine E-Wallets</h6>
                      <div class="row g-3">

                        <!-- GCash -->
                        <div class="col-md-6">
                          <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                              <span class="fw-semibold" style="color:#0071CE;">GCash</span>
                              <div class="form-check form-switch mb-0">
                                <input type="checkbox" class="form-check-input" id="enableGcash" name="enable_gcash" <?php echo ($settings['enable_gcash'] ?? '0') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="enableGcash">Enable</label>
                              </div>
                            </div>
                            <input type="tel" class="form-control form-control-sm" name="gcash_number" placeholder="GCash number (09XXXXXXXXX)" value="<?php echo htmlspecialchars($settings['gcash_number'] ?? ''); ?>">
                            <input type="text" class="form-control form-control-sm mt-2" name="gcash_name" placeholder="Account name" value="<?php echo htmlspecialchars($settings['gcash_name'] ?? ''); ?>">
                          </div>
                        </div>

                        <!-- PayMaya -->
                        <div class="col-md-6">
                          <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                              <span class="fw-semibold" style="color:#6633CC;">PayMaya / Maya</span>
                              <div class="form-check form-switch mb-0">
                                <input type="checkbox" class="form-check-input" id="enablePaymaya" name="enable_paymaya" <?php echo ($settings['enable_paymaya'] ?? '0') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="enablePaymaya">Enable</label>
                              </div>
                            </div>
                            <input type="text" class="form-control form-control-sm" name="paymaya_public_key" placeholder="Maya Public API Key" value="<?php echo htmlspecialchars($settings['paymaya_public_key'] ?? ''); ?>">
                            <input type="tel" class="form-control form-control-sm mt-2" name="paymaya_number" placeholder="Maya number (09XXXXXXXXX)" value="<?php echo htmlspecialchars($settings['paymaya_number'] ?? ''); ?>">
                          </div>
                        </div>

                        <!-- ShopeePay -->
                        <div class="col-md-6">
                          <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                              <span class="fw-semibold" style="color:#EE4D2D;">ShopeePay</span>
                              <div class="form-check form-switch mb-0">
                                <input type="checkbox" class="form-check-input" id="enableShopeepay" name="enable_shopeepay" <?php echo ($settings['enable_shopeepay'] ?? '0') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="enableShopeepay">Enable</label>
                              </div>
                            </div>
                            <input type="text" class="form-control form-control-sm" name="shopeepay_merchant_id" placeholder="Merchant ID" value="<?php echo htmlspecialchars($settings['shopeepay_merchant_id'] ?? ''); ?>">
                          </div>
                        </div>

                        <!-- GrabPay -->
                        <div class="col-md-6">
                          <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                              <span class="fw-semibold" style="color:#00B14F;">GrabPay</span>
                              <div class="form-check form-switch mb-0">
                                <input type="checkbox" class="form-check-input" id="enableGrabpay" name="enable_grabpay" <?php echo ($settings['enable_grabpay'] ?? '0') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="enableGrabpay">Enable</label>
                              </div>
                            </div>
                            <input type="text" class="form-control form-control-sm" name="grabpay_merchant_id" placeholder="GrabPay Merchant ID" value="<?php echo htmlspecialchars($settings['grabpay_merchant_id'] ?? ''); ?>">
                          </div>
                        </div>

                        <!-- Coins.ph -->
                        <div class="col-md-6">
                          <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                              <span class="fw-semibold" style="color:#F7A600;">Coins.ph</span>
                              <div class="form-check form-switch mb-0">
                                <input type="checkbox" class="form-check-input" id="enableCoinsph" name="enable_coinsph" <?php echo ($settings['enable_coinsph'] ?? '0') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="enableCoinsph">Enable</label>
                              </div>
                            </div>
                            <input type="text" class="form-control form-control-sm" name="coinsph_api_key" placeholder="Coins.ph API Key" value="<?php echo htmlspecialchars($settings['coinsph_api_key'] ?? ''); ?>">
                          </div>
                        </div>

                        <!-- OTC / Remittance -->
                        <div class="col-md-6">
                          <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                              <span class="fw-semibold" style="color:#4a4a4a;">OTC / Remittance</span>
                              <div class="form-check form-switch mb-0">
                                <input type="checkbox" class="form-check-input" id="enableOtc" name="enable_otc" <?php echo ($settings['enable_otc'] ?? '0') === '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="enableOtc">Enable</label>
                              </div>
                            </div>
                            <input type="text" class="form-control form-control-sm" name="otc_instructions" placeholder="Instructions (e.g. 7-Eleven, Cebuana, Palawan)" value="<?php echo htmlspecialchars($settings['otc_instructions'] ?? ''); ?>">
                          </div>
                        </div>

                        <!-- Paymongo -->
                        <div class="col-12 mt-4">
                          <div class="card border shadow-none mb-0">
                            <div class="card-header py-3" style="background-color: rgba(31, 82, 250, 0.05);">
                              <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                  <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="ti ti-wallet fs-5"></i>
                                  </div>
                                  <div>
                                    <h6 class="mb-0 fw-bold">Paymongo Integration</h6>
                                    <small class="text-muted">Accept GCash, Maya, QRPh, GrabPay, and Cards via Paymongo</small>
                                  </div>
                                </div>

                                <div class="form-check form-switch">
                                  <input type="checkbox" class="form-check-input" id="enablePaymongo" name="enable_paymongo" <?php echo ($settings['enable_paymongo'] ?? '0') === '1' ? 'checked' : ''; ?>>
                                  <label class="form-check-label fw-semibold" for="enablePaymongo">Enable Paymongo</label>
                                </div>
                              </div>
                            </div>
                            <div class="card-body">
                              <div class="row g-3">
                                <div class="col-md-6">
                                  <label for="paymongoPublicKey" class="form-label">Public Key</label>
                                  <input type="text" class="form-control" id="paymongoPublicKey" name="paymongo_public_key" value="<?php echo htmlspecialchars($settings['paymongo_public_key'] ?? ''); ?>" placeholder="pk_test_...">
                                </div>
                                <div class="col-md-6">
                                  <label for="paymongoSecretKey" class="form-label">Secret Key</label>
                                  <div class="input-group">
                                    <input type="password" class="form-control" id="paymongoSecretKey" name="paymongo_secret_key" value="<?php echo htmlspecialchars($settings['paymongo_secret_key'] ?? ''); ?>" placeholder="sk_test_...">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePaymongoSecret"><i class="ti ti-eye"></i></button>
                                  </div>
                                </div>
                                <div class="col-12 text-end">
                                  <button type="button" class="btn btn-primary" id="generatePaymongoMethods">
                                    <i class="ti ti-refresh me-1"></i> Generate Payment Methods
                                  </button>
                                </div>
                              </div>

                              <div id="paymongoMethodsContainer" class="mt-4" style="<?php echo empty($settings['paymongo_methods']) ? 'display:none;' : ''; ?>">
                                <h6 class="fw-bold mb-3 border-bottom pb-2">Available Payment Methods</h6>
                                <div class="row g-3" id="paymongoMethodsList">
                                  <?php 
                                    $paymongoMethods = json_decode($settings['paymongo_methods'] ?? '[]', true);
                                    if (!empty($paymongoMethods)) {
                                      foreach ($paymongoMethods as $method) {
                                        $methodId = $method['id'];
                                        $methodName = $method['name'];
                                        $methodEnabled = $method['enabled'] ?? false;
                                        $icon = $method['icon'] ?? 'ti-credit-card';
                                        $color = $method['color'] ?? '#666';
                                        
                                        echo '
                                        <div class="col-md-4">
                                          <div class="border rounded-3 p-3">
                                            <div class="d-flex align-items-center justify-content-between">
                                              <div class="d-flex align-items-center">
                                                <i class="ti ' . $icon . ' fs-5 me-2" style="color: ' . $color . ';"></i>
                                                <span class="fw-semibold">' . $methodName . '</span>
                                              </div>
                                              <div class="form-check form-switch mb-0">
                                                <input type="checkbox" class="form-check-input paymongo-method-toggle" data-method-id="' . $methodId . '" ' . ($methodEnabled ? 'checked' : '') . '>
                                              </div>
                                            </div>
                                          </div>
                                        </div>';
                                      }
                                    }
                                  ?>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>


                      </div>
                    </div>

                  </form>
                </div>
              </div>
            </div>
            
            <!-- Notifications Settings -->
            <div class="setting-section" id="notifications">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">Notification Settings</h5>
                </div>
                <div class="card-body">
                  <form id="notificationsSettingsForm">
                    <div class="row">
                      <div class="col-md-6">
                        <h6 class="fw-semibold text-muted text-uppercase mb-3" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-mail me-1"></i> Email Notifications</h6>
                        <?php
                          $emailNotifFields = [
                            'notif_email_new_order'   => 'New Order',
                            'notif_email_payment'     => 'Payment Received',
                            'notif_email_new_client'  => 'New Client Registered',
                            'notif_email_invoice'     => 'New Invoice',
                            'notif_email_report'      => 'Report Generated',
                            'notif_email_user_login'  => 'User Login Alert',
                          ];
                          foreach ($emailNotifFields as $key => $label) {
                            $checked = ($settings[$key] ?? '1') === '1' ? 'checked' : '';
                            $id = str_replace('_', '-', $key);
                            echo "<div class='mb-3 form-check form-switch'>
                              <input type='checkbox' class='form-check-input' id='$id' name='$key' $checked>
                              <label class='form-check-label ms-2' for='$id'>$label</label>
                            </div>";
                          }
                        ?>
                      </div>
                      <div class="col-md-6">
                        <h6 class="fw-semibold text-muted text-uppercase mb-3" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-bell me-1"></i> System Notifications</h6>
                        <?php
                          $systemNotifFields = [
                            'notif_system_new_order'  => 'New Order',
                            'notif_system_payment'    => 'Payment Received',
                            'notif_system_new_client' => 'New Client Registered',
                            'notif_system_invoice'    => 'New Invoice',
                            'notif_system_security'   => 'Security Alerts',
                            'notif_system_backup'     => 'Backup Completed',
                          ];
                          foreach ($systemNotifFields as $key => $label) {
                            $checked = ($settings[$key] ?? '1') === '1' ? 'checked' : '';
                            $id = str_replace('_', '-', $key);
                            echo "<div class='mb-3 form-check form-switch'>
                              <input type='checkbox' class='form-check-input' id='$id' name='$key' $checked>
                              <label class='form-check-label ms-2' for='$id'>$label</label>
                            </div>";
                          }
                        ?>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            
            <!-- Integrations Settings -->
            <div class="setting-section" id="integrations">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">Integration Settings</h5>
                </div>
                <div class="card-body">
                  <form id="integrationsSettingsForm">

                    <!-- Google Analytics -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-semibold text-muted text-uppercase mb-0" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-brand-google me-1"></i> Google Analytics</h6>
                        <div class="form-check form-switch mb-0">
                          <input type="checkbox" class="form-check-input" id="enableGoogleAnalytics" name="enable_google_analytics" <?php echo ($settings['enable_google_analytics'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-1" for="enableGoogleAnalytics">Enable</label>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="googleAnalyticsId" class="form-label">Measurement ID</label>
                            <input type="text" class="form-control" id="googleAnalyticsId" name="google_analytics_id" value="<?php echo htmlspecialchars($settings['google_analytics_id'] ?? ''); ?>" placeholder="G-XXXXXXXXXX or UA-XXXXXXX-X">
                          </div>
                        </div>
                      </div>
                    </div>

                    <hr class="my-3">

                    <!-- Facebook Pixel -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-semibold text-muted text-uppercase mb-0" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-brand-facebook me-1"></i> Facebook Pixel</h6>
                        <div class="form-check form-switch mb-0">
                          <input type="checkbox" class="form-check-input" id="enableFacebookPixel" name="enable_facebook_pixel" <?php echo ($settings['enable_facebook_pixel'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-1" for="enableFacebookPixel">Enable</label>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="facebookPixelId" class="form-label">Pixel ID</label>
                            <input type="text" class="form-control" id="facebookPixelId" name="facebook_pixel_id" value="<?php echo htmlspecialchars($settings['facebook_pixel_id'] ?? ''); ?>" placeholder="123456789012345">
                          </div>
                        </div>
                      </div>
                    </div>

                    <hr class="my-3">

                    <!-- reCAPTCHA -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-semibold text-muted text-uppercase mb-0" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-shield-check me-1"></i> Google reCAPTCHA v2</h6>
                        <div class="form-check form-switch mb-0">
                          <input type="checkbox" class="form-check-input" id="enableRecaptcha" name="enable_recaptcha" <?php echo ($settings['enable_recaptcha'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-1" for="enableRecaptcha">Enable</label>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="recaptchaSiteKey" class="form-label">Site Key</label>
                            <input type="text" class="form-control" id="recaptchaSiteKey" name="recaptcha_site_key" value="<?php echo htmlspecialchars($settings['recaptcha_site_key'] ?? ''); ?>" placeholder="Site key">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="recaptchaSecretKey" class="form-label">Secret Key</label>
                            <input type="password" class="form-control" id="recaptchaSecretKey" name="recaptcha_secret_key" value="<?php echo htmlspecialchars($settings['recaptcha_secret_key'] ?? ''); ?>" placeholder="Secret key">
                          </div>
                        </div>
                      </div>
                    </div>

                    <hr class="my-3">

                    <!-- Google Maps -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-semibold text-muted text-uppercase mb-0" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-map-pin me-1"></i> Google Maps</h6>
                        <div class="form-check form-switch mb-0">
                          <input type="checkbox" class="form-check-input" id="enableGoogleMaps" name="enable_google_maps" <?php echo ($settings['enable_google_maps'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-1" for="enableGoogleMaps">Enable</label>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="googleMapsApiKey" class="form-label">Maps API Key</label>
                            <input type="password" class="form-control" id="googleMapsApiKey" name="google_maps_api_key" value="<?php echo htmlspecialchars($settings['google_maps_api_key'] ?? ''); ?>" placeholder="AIzaSy...">
                          </div>
                        </div>
                      </div>
                    </div>

                    <hr class="my-3">

                    <!-- Pusher (Real-time) -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-semibold text-muted text-uppercase mb-0" style="font-size:0.75rem; letter-spacing:0.08em;"><i class="ti ti-bolt me-1"></i> Pusher (Real-time)</h6>
                        <div class="form-check form-switch mb-0">
                          <input type="checkbox" class="form-check-input" id="enablePusher" name="enable_pusher" <?php echo ($settings['enable_pusher'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-1" for="enablePusher">Enable</label>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-3">
                          <div class="mb-3">
                            <label for="pusherAppId" class="form-label">App ID</label>
                            <input type="text" class="form-control" id="pusherAppId" name="pusher_app_id" value="<?php echo htmlspecialchars($settings['pusher_app_id'] ?? ''); ?>" placeholder="App ID">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="mb-3">
                            <label for="pusherKey" class="form-label">Key</label>
                            <input type="text" class="form-control" id="pusherKey" name="pusher_key" value="<?php echo htmlspecialchars($settings['pusher_key'] ?? ''); ?>" placeholder="Key">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="mb-3">
                            <label for="pusherSecret" class="form-label">Secret</label>
                            <input type="password" class="form-control" id="pusherSecret" name="pusher_secret" value="<?php echo htmlspecialchars($settings['pusher_secret'] ?? ''); ?>" placeholder="Secret">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="mb-3">
                            <label for="pusherCluster" class="form-label">Cluster</label>
                            <input type="text" class="form-control" id="pusherCluster" name="pusher_cluster" value="<?php echo htmlspecialchars($settings['pusher_cluster'] ?? 'ap1'); ?>" placeholder="e.g. ap1">
                          </div>
                        </div>
                      </div>
                    </div>

                  </form>
                </div>
              </div>
            </div>
            
            <!-- Backup Settings -->
            <div class="setting-section" id="backup">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">Backup Settings</h5>
                </div>
                <div class="card-body">
                  <form id="backupSettingsForm">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="backupSchedule" class="form-label">Backup Schedule</label>
                          <select class="form-select" id="backupSchedule" name="backup_schedule">
                            <option value="daily" <?php echo ($settings['backup_schedule'] ?? 'weekly') === 'daily' ? 'selected' : ''; ?>>Daily</option>
                            <option value="weekly" <?php echo ($settings['backup_schedule'] ?? 'weekly') === 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                            <option value="monthly" <?php echo ($settings['backup_schedule'] ?? 'weekly') === 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                            <option value="manual" <?php echo ($settings['backup_schedule'] ?? 'weekly') === 'manual' ? 'selected' : ''; ?>>Manual Only</option>
                          </select>
                        </div>
                        <div class="mb-3">
                          <label for="backupRetention" class="form-label">Backup Retention (days)</label>
                          <input type="number" class="form-control" id="backupRetention" name="backup_retention" min="1" value="<?php echo htmlspecialchars($settings['backup_retention'] ?? '30'); ?>">
                        </div>
                        <div class="mb-3">
                          <label for="backupLocation" class="form-label">Backup Storage Location</label>
                          <select class="form-select" id="backupLocation" name="backup_location">
                            <option value="local" <?php echo ($settings['backup_location'] ?? 'local') === 'local' ? 'selected' : ''; ?>>Local Server</option>
                            <option value="ftp" <?php echo ($settings['backup_location'] ?? '') === 'ftp' ? 'selected' : ''; ?>>FTP Server</option>
                            <option value="s3" <?php echo ($settings['backup_location'] ?? '') === 's3' ? 'selected' : ''; ?>>Amazon S3</option>
                            <option value="dropbox" <?php echo ($settings['backup_location'] ?? '') === 'dropbox' ? 'selected' : ''; ?>>Dropbox</option>
                          </select>
                        </div>
                        <div class="mb-3 form-check form-switch">
                          <input type="checkbox" class="form-check-input" id="backupIncludeFiles" name="backup_include_files" <?php echo ($settings['backup_include_files'] ?? '0') === '1' ? 'checked' : ''; ?>>
                          <label class="form-check-label ms-2" for="backupIncludeFiles">Include Uploaded Files</label>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Manual Backup</label>
                          <div>
                            <button type="button" class="btn btn-primary" id="backupNow">
                              <i class="ti ti-database-export me-1"></i> Create Backup Now
                            </button>
                          </div>
                          <small class="text-muted d-block mt-1">Backups are saved to <code>backups/</code> folder.</small>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                          <label class="form-label mb-0">Recent Backups</label>
                          <button type="button" class="btn btn-sm btn-outline-secondary" id="refreshBackupList">
                            <i class="ti ti-refresh me-1"></i> Refresh
                          </button>
                        </div>
                        <div id="backupListContainer">
                          <?php
                            $backupDir = $_SERVER['DOCUMENT_ROOT'] . '/reyal_solutions/backups/';
                            $backupFiles = [];
                            if (is_dir($backupDir)) {
                              $files = glob($backupDir . '*.sql');
                              if ($files) {
                                usort($files, fn($a, $b) => filemtime($b) - filemtime($a));
                                $backupFiles = array_slice($files, 0, 5);
                              }
                            }
                            if (!empty($backupFiles)):
                          ?>
                          <div class="list-group">
                            <?php foreach ($backupFiles as $file):
                              $fname = basename($file);
                              $fsize = round(filesize($file) / 1024, 1) . ' KB';
                              $fdate = date('M d, Y H:i', filemtime($file));
                            ?>
                            <div class="list-group-item">
                              <div class="d-flex w-100 justify-content-between align-items-center">
                                <div>
                                  <h6 class="mb-0 text-truncate" style="max-width:200px;" title="<?php echo $fname; ?>"><?php echo $fname; ?></h6>
                                  <small class="text-muted"><?php echo $fdate; ?> &bull; <?php echo $fsize; ?></small>
                                </div>
                                <a href="../backups/<?php echo urlencode($fname); ?>" class="btn btn-sm btn-outline-primary" download>
                                  <i class="ti ti-download"></i>
                                </a>
                              </div>
                            </div>
                            <?php endforeach; ?>
                          </div>
                          <?php else: ?>
                          <div class="text-center text-muted py-4">
                            <i class="ti ti-database-off fs-2 mb-2 d-block"></i>
                            <small>No backups found. Create your first backup!</small>
                          </div>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  </form>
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
 <script>
   $(document).ready(function() {
     // Settings navigation
     $('#settingsSidebar a').on('click', function(e) {
       e.preventDefault();
       
       var target = $(this).attr('href');
       
      // Update active state in sidebar
      $('#settingsSidebar .nav-link-custom').removeClass('active');
      $(this).addClass('active');
      
      // Hide all sections, then show the selected one with fade-in
      $('.setting-section').removeClass('active');
      setTimeout(function() { // Small delay to ensure removeClass completes before addClass for transition
        $(target).addClass('active');
      }, 10);
     });

     // Initialize first section as active
     $('#settingsSidebar .nav-link-custom.active').trigger('click');
     
     // Image previews
     function handleImagePreview(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $(`#${previewId}`).attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
     }

     $('#logoUpload').on('change', function() {
        handleImagePreview(this, 'logoPreview');
     });

     $('#faviconUpload').on('change', function() {
        handleImagePreview(this, 'faviconPreview');
     });
     
      // Save settings button
      $('#saveSettings').on('click', function() {
        const btn = $(this);
        const originalText = btn.html();
        
        // Determine which section is currently active
        const activeSection = $('.setting-section.active').attr('id');
        
        if (activeSection === 'general') {
          const form = $('#generalSettingsForm')[0];
          const formData = new FormData(form);
          
          formData.append('action', 'update_general_settings');
          formData.append('site_name', $('#siteName').val());
          formData.append('site_description', $('#siteDescription').val());
          formData.append('timezone', $('#timezone').val());
          formData.append('date_format', $('#dateFormat').val());
          formData.append('currency', $('#currency').val());
          formData.append('maintenance_mode', $('#maintenanceMode').is(':checked') ? '1' : '0');
          formData.append('registration_enabled', $('#registrationEnabled').is(':checked') ? '1' : '0');
          
          btn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Saving...').prop('disabled', true);
          
          $.ajax({
            url: 'actions/admin_actions.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
              if (response.success) {
                Swal.fire({
                  icon: 'success',
                  title: 'Success!',
                  text: response.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(() => {
                    if (response.refresh) {
                        location.reload();
                    }
                });
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: response.message
                });
              }
            },
            error: function() {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Something went wrong. Please try again.'
              });
            },
            complete: function() {
              btn.html(originalText).prop('disabled', false);
            }
          });
        } else if (activeSection === 'company') {
          const formData = new FormData($('#companySettingsForm')[0]);
          formData.append('action', 'update_company_settings');
          
          btn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Saving...').prop('disabled', true);
          
          $.ajax({
            url: 'actions/admin_actions.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
              if (response.success) {
                Swal.fire({
                  icon: 'success',
                  title: 'Success!',
                  text: response.message,
                  showConfirmButton: false,
                  timer: 1500
                });
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: response.message
                });
              }
            },
            error: function() {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Something went wrong. Please try again.'
              });
            },
            complete: function() {
              btn.html(originalText).prop('disabled', false);
            }
          });
        } else if (activeSection === 'email') {
          const formData = new FormData($('#emailSettingsForm')[0]);
          formData.append('action', 'update_email_settings');
          if ($('#emailAuth').is(':checked')) formData.append('smtp_auth', '1');

          btn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Saving...').prop('disabled', true);

          $.ajax({
            url: 'actions/admin_actions.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
              Swal.fire({ icon: response.success ? 'success' : 'error', title: response.success ? 'Success!' : 'Error!', text: response.message, showConfirmButton: !response.success, timer: response.success ? 1500 : undefined });
            },
            error: function() { Swal.fire({ icon: 'error', title: 'Error!', text: 'Something went wrong. Please try again.' }); },
            complete: function() { btn.html(originalText).prop('disabled', false); }
          });
        } else if (activeSection === 'security') {
          const formData = new FormData($('#securitySettingsForm')[0]);
          formData.append('action', 'update_security_settings');
          // Manually append checkboxes since unchecked ones are not included in FormData
          ['two_factor_auth', 'force_https', 'login_captcha', 'password_history'].forEach(id => {
            if (!$('#' + id.replace(/_([a-z])/g, (m, c) => c.toUpperCase()).replace('two_factor_auth','twoFactorAuth').replace('force_https','forceHttps').replace('login_captcha','loginCaptcha').replace('password_history','passwordHistory')).is(':checked')) {
              formData.delete(id);
            }
          });
          
          btn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Saving...').prop('disabled', true);
          
          $.ajax({
            url: 'actions/admin_actions.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
              Swal.fire({ icon: response.success ? 'success' : 'error', title: response.success ? 'Success!' : 'Error!', text: response.message, showConfirmButton: !response.success, timer: response.success ? 1500 : undefined });
            },
            error: function() { Swal.fire({ icon: 'error', title: 'Error!', text: 'Something went wrong. Please try again.' }); },
            complete: function() { btn.html(originalText).prop('disabled', false); }
          });
        } else {
          Swal.fire({
            icon: 'info',
            title: 'Coming Soon!',
            text: 'Functionality for this section is currently under development.'
          });
        }
      });
     
     // Test email button
     $('#testEmail').on('click', function() {
       Swal.fire({
         icon: 'info',
         title: 'Test Email',
         text: 'Save your email settings first, then use your mail client to verify the configuration.',
         confirmButtonText: 'Got it'
       });
     });
     
   
     
     // Reset security button
     $('#resetSecurity').on('click', function() {
       Swal.fire({
         icon: 'warning',
         title: 'Reset Security Settings?',
         text: 'This will reset all security settings to their default values.',
         showCancelButton: true,
         confirmButtonText: 'Yes, reset',
         confirmButtonColor: '#d33',
         cancelButtonText: 'Cancel'
       }).then((result) => {
         if (result.isConfirmed) {
           $('#passwordMinLength').val('8');
           $('#maxLoginAttempts').val('5');
           $('#lockoutDuration').val('30');
           $('#sessionTimeout').val('60');
           $('#twoFactorAuth').prop('checked', false);
           $('#forceHttps').prop('checked', false);
           $('#loginCaptcha').prop('checked', false);
           $('#passwordHistory').prop('checked', false);
           Swal.fire({ icon: 'success', title: 'Reset!', text: 'Fields reset to defaults. Click Save to apply.', timer: 1800, showConfirmButton: false });
         }
       });
     });

     // Helper: generic AJAX settings saver (used for payment & notifications)
     function saveSettingsForm(formSelector, actionName, btn, originalText) {
       const formData = new FormData($(formSelector)[0]);
       formData.append('action', actionName);

       btn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Saving...').prop('disabled', true);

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
             title: response.success ? 'Success!' : 'Error!',
             text: response.message,
             showConfirmButton: !response.success,
             timer: response.success ? 1500 : undefined
           });
         },
         error: function() {
           Swal.fire({ icon: 'error', title: 'Error!', text: 'Something went wrong. Please try again.' });
         },
         complete: function() {
           btn.html(originalText).prop('disabled', false);
         }
       });
     }

     // Save Settings button — payment, notifications, integrations & backup sections
     $(document).on('click', '#saveSettings', function() {
       const btn = $(this);
       const activeSection = $('.setting-section.active').attr('id');
       if (activeSection === 'payment') {
         saveSettingsForm('#paymentSettingsForm', 'update_payment_settings', btn, btn.html());
       } else if (activeSection === 'notifications') {
         saveSettingsForm('#notificationsSettingsForm', 'update_notifications_settings', btn, btn.html());
       } else if (activeSection === 'integrations') {
         saveSettingsForm('#integrationsSettingsForm', 'update_integrations_settings', btn, btn.html());
       } else if (activeSection === 'backup') {
         saveSettingsForm('#backupSettingsForm', 'update_backup_settings', btn, btn.html());
       }
     });

     // Backup Now button — real backup generation
     $('#backupNow').on('click', function() {
       const btn = $(this);
       const origText = btn.html();
       btn.html('<span class="spinner-border spinner-border-sm me-2" role="status"></span> Creating...').prop('disabled', true);

       $.ajax({
         url: 'actions/admin_actions.php',
         type: 'POST',
         data: { action: 'create_backup_now' },
         dataType: 'json',
         success: function(response) {
           if (response.success) {
             Swal.fire({ icon: 'success', title: 'Backup Created!', html: '<b>' + response.message + '</b>', timer: 2500, showConfirmButton: false });
             // Prepend the new backup entry to the list dynamically
             const noBackup = $('#backupListContainer .text-center');
             if (noBackup.length) noBackup.remove();
             let listGroup = $('#backupListContainer .list-group');
             if (!listGroup.length) {
               $('#backupListContainer').html('<div class="list-group"></div>');
               listGroup = $('#backupListContainer .list-group');
             }
             const newEntry = `<div class="list-group-item">
               <div class="d-flex w-100 justify-content-between align-items-center">
                 <div>
                   <h6 class="mb-0 text-truncate" style="max-width:200px;" title="${response.filename}">${response.filename}</h6>
                   <small class="text-muted">${response.date} &bull; ${response.filesize}</small>
                 </div>
                 <a href="../backups/${response.filename}" class="btn btn-sm btn-outline-primary" download>
                   <i class="ti ti-download"></i>
                 </a>
               </div>
             </div>`;
             listGroup.prepend(newEntry);
           } else {
             Swal.fire({ icon: 'error', title: 'Backup Failed', text: response.message });
           }
         },
         error: function() {
           Swal.fire({ icon: 'error', title: 'Error!', text: 'Could not create backup. Please try again.' });
         },
         complete: function() { btn.html(origText).prop('disabled', false); }
       });
     });

      // Refresh backup list
      $('#refreshBackupList').on('click', function() {
        location.reload();
      });

      // Paymongo Specific Logic
      $('#togglePaymongoSecret').on('click', function() {
        const input = $('#paymongoSecretKey');
        const type = input.attr('type') === 'password' ? 'text' : 'password';
        input.attr('type', type);
        $(this).find('i').toggleClass('ti-eye ti-eye-off');
      });

      $('#generatePaymongoMethods').on('click', function() {
        const btn = $(this);
        const originalText = btn.html();
        const publicKey = $('#paymongoPublicKey').val().trim();
        const secretKey = $('#paymongoSecretKey').val().trim();

        if (!publicKey || !secretKey) {
          Swal.fire({
            icon: 'warning',
            title: 'Missing Keys',
            text: 'Please enter both Paymongo Public and Secret keys first.'
          });
          return;
        }

        btn.html('<span class="spinner-border spinner-border-sm me-2" role="status"></span> Verifying &amp; Saving...').prop('disabled', true);

        $.ajax({
          url: 'actions/admin_actions.php',
          type: 'POST',
          data: {
            action: 'generate_paymongo_methods',
            public_key: publicKey,
            secret_key: secretKey
          },
          dataType: 'json',
          success: function(response) {
            if (response.success) {
              $('#paymongoMethodsList').html(response.html);
              $('#paymongoMethodsContainer').fadeIn();

              // Show "Saved" badge on both key fields to confirm they were persisted
              function showSavedBadge(inputId) {
                const input = $('#' + inputId);
                let badge = input.closest('.mb-3, .col-md-6').find('.paymongo-saved-badge');
                if (!badge.length) {
                  badge = $('<span class="badge bg-success ms-2 paymongo-saved-badge" style="font-size:0.72rem;vertical-align:middle;"><i class="ti ti-check me-1"></i>Saved</span>');
                  input.closest('.mb-3, .col-md-6').find('label').first().append(badge);
                }
                badge.fadeIn(200);
              }
              showSavedBadge('paymongoPublicKey');
              showSavedBadge('paymongoSecretKey');

              Swal.fire({
                icon: response.api_verified ? 'success' : 'warning',
                title: response.api_verified ? 'Keys Verified!' : 'Loaded (Fallback)',
                text: response.message,
                timer: response.api_verified ? 2500 : undefined,
                showConfirmButton: !response.api_verified
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Generation Failed',
                text: response.message || 'Could not fetch methods from Paymongo.'
              });
            }
          },
          error: function() {
            Swal.fire({ icon: 'error', title: 'Error!', text: 'Something went wrong. Please check your keys and try again.' });
          },
          complete: function() {
            btn.html(originalText).prop('disabled', false);
          }
        });
      });

      $(document).on('change', '.paymongo-method-toggle', function() {
        const checkbox = $(this);
        const methodId = checkbox.data('method-id');
        const enabled = checkbox.is(':checked') ? 1 : 0;

        $.ajax({
          url: 'actions/admin_actions.php',
          type: 'POST',
          data: {
            action: 'toggle_paymongo_method',
            method_id: methodId,
            enabled: enabled
          },
          dataType: 'json',
          success: function(response) {
            if (!response.success) {
              checkbox.prop('checked', !enabled); // Revert
              Swal.fire({ icon: 'error', title: 'Error!', text: response.message });
            }
          }
        });
      });
    });

 </script>
</body>

</html>