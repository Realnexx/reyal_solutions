<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - My Account</title>
<?php
require_once '../core/auth/auth.php';
requireLogin(); // This will redirect to login if not logged in
include('components/links.php'); ?>
  <style>
    .account-card {
      transition: all 0.3s ease;
    }
    .account-card:hover {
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
    .account-status {
      display: inline-block;
      padding: 0.25rem 0.5rem;
      border-radius: 0.375rem;
      font-size: 0.75rem;
      font-weight: 500;
    }
    .account-status.active {
      background-color: rgba(40, 167, 69, 0.1);
      color: #28a745;
    }
    .account-status.inactive {
      background-color: rgba(220, 53, 69, 0.1);
      color: #dc3545;
    }
    .account-status.pending {
      background-color: rgba(255, 193, 7, 0.1);
      color: #ffc107;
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
            <div class="card">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h3 class="card-title mb-0">My Account</h3>
                    <p class="text-muted mb-0">Manage your account settings and preferences</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" id="saveAccount">
                      <i class="ti ti-device-floppy me-1"></i> Save Account
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row mt-4">
          <div class="col-lg-4">
            <!-- Account Summary -->
            <div class="card account-card">
              <div class="card-body text-center">
                <img src="assets/images/profile/user-1.jpg" alt="User Avatar" class="rounded-circle mb-3" width="80" height="80">
                <h5 class="card-title mb-0">Mathew Anderson</h5>
                <p class="text-muted mb-2">Administrator</p>
                <span class="account-status active">Active</span>
                
                <hr class="my-4">
                
                <div class="text-start">
                  <h6 class="mb-3">Account Information</h6>
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Username</span>
                    <span class="fw-semibold">mathew_admin</span>
                  </div>
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Email</span>
                    <span class="fw-semibold">admin@reyalsolutions.com</span>
                  </div>
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Role</span>
                    <span class="fw-semibold">Administrator</span>
                  </div>
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Join Date</span>
                    <span class="fw-semibold">Jan 15, 2020</span>
                  </div>
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Last Login</span>
                    <span class="fw-semibold">Today, 10:30 AM</span>
                  </div>
                </div>
                
                <hr class="my-4">
                
                <div class="text-start">
                  <h6 class="mb-3">Security Status</h6>
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Password</span>
                    <span class="fw-semibold">Updated recently</span>
                  </div>
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">2FA</span>
                    <span class="fw-semibold text-success">Enabled</span>
                  </div>
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Login Alerts</span>
                    <span class="fw-semibold text-success">Active</span>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Account Actions -->
            <div class="card mt-4">
              <div class="card-body">
                <h5 class="card-title mb-4">Account Actions</h5>
                <div class="d-grid gap-2">
                  <button class="btn btn-outline-primary" id="changePassword">
                    <i class="ti ti-key me-1"></i> Change Password
                  </button>
                  <button class="btn btn-outline-success" id="enable2FA">
                    <i class="ti ti-shield-check me-1"></i> Manage 2FA
                  </button>
                  <button class="btn btn-outline-warning" id="exportData">
                    <i class="ti ti-download me-1"></i> Export Data
                  </button>
                  <button class="btn btn-outline-danger" id="deleteAccount">
                    <i class="ti ti-trash me-1"></i> Delete Account
                  </button>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-lg-8">
            <!-- Account Details -->
            <div class="card account-card">
              <div class="card-body">
                <h5 class="card-title mb-4">Account Details</h5>
                <form>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="accountUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="accountUsername" value="mathew_admin">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="accountEmail" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="accountEmail" value="admin@reyalsolutions.com">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="accountRole" class="form-label">Role</label>
                        <select class="form-select" id="accountRole">
                          <option value="admin" selected>Administrator</option>
                          <option value="manager">Manager</option>
                          <option value="editor">Editor</option>
                          <option value="user">User</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="accountStatus" class="form-label">Account Status</label>
                        <select class="form-select" id="accountStatus">
                          <option value="active" selected>Active</option>
                          <option value="inactive">Inactive</option>
                          <option value="pending">Pending</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label for="accountBio" class="form-label">Bio</label>
                    <textarea class="form-control" id="accountBio" rows="3">Senior administrator with over 5 years of experience managing enterprise systems. Specialized in security and user management.</textarea>
                  </div>
                </form>
              </div>
            </div>
            
            <!-- Notification Preferences -->
            <div class="card mt-4">
              <div class="card-body">
                <h5 class="card-title mb-4">Notification Preferences</h5>
                <form>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="emailNotifications" checked>
                        <label class="form-check-label" for="emailNotifications">Email Notifications</label>
                      </div>
                      <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="smsNotifications">
                        <label class="form-check-label" for="smsNotifications">SMS Notifications</label>
                      </div>
                      <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="pushNotifications" checked>
                        <label class="form-check-label" for="pushNotifications">Push Notifications</label>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="loginAlerts" checked>
                        <label class="form-check-label" for="loginAlerts">Login Alerts</label>
                      </div>
                      <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="securityAlerts" checked>
                        <label class="form-check-label" for="securityAlerts">Security Alerts</label>
                      </div>
                      <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="systemUpdates" checked>
                        <label class="form-check-label" for="systemUpdates">System Updates</label>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            
            <!-- Security Settings -->
            <div class="card mt-4">
              <div class="card-body">
                <h5 class="card-title mb-4">Security Settings</h5>
                <form>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="currentPassword" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="currentPassword">
                      </div>
                      <div class="mb-3">
                        <label for="newPassword" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="newPassword">
                      </div>
                      <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirmPassword">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="twoFactorAuth" checked>
                        <label class="form-check-label" for="twoFactorAuth">Enable Two-Factor Authentication</label>
                      </div>
                      <div class="mb-3">
                        <label for="twoFactorMethod" class="form-label">2FA Method</label>
                        <select class="form-select" id="twoFactorMethod">
                          <option value="email" selected>Email</option>
                          <option value="sms">SMS</option>
                          <option value="app">Authenticator App</option>
                        </select>
                      </div>
                      <div class="mb-3">
                        <label for="sessionTimeout" class="form-label">Session Timeout (minutes)</label>
                        <input type="number" class="form-control" id="sessionTimeout" value="60">
                      </div>
                    </div>
                  </div>
                </form>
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
     // Save account button
     $('#saveAccount').on('click', function() {
       // In a real implementation, this would save the account settings
       // For now, just show a success message
       alert('Account updated successfully!');
     });
     
     // Change password button
     $('#changePassword').on('click', function() {
       $('#currentPassword').focus();
     });
     
     // Enable 2FA button
     $('#enable2FA').on('click', function() {
       $('#twoFactorAuth').click();
     });
     
     // Export data button
     $('#exportData').on('click', function() {
       alert('Exporting account data...');
     });
     
     // Delete account button
     $('#deleteAccount').on('click', function() {
       if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
         alert('Account deletion initiated. In a real implementation, this would delete your account.');
       }
     });
   });
 </script>
</body>

</html>