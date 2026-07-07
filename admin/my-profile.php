<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - My Profile</title>
<?php
require_once '../core/auth/auth.php';
requireLogin(); // This will redirect to login if not logged in
include('components/links.php'); ?>
  <style>
    .profile-card {
      transition: all 0.3s ease;
    }
    .profile-card:hover {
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
    .avatar-upload {
      position: relative;
      display: inline-block;
    }
    .avatar-upload .avatar-edit {
      position: absolute;
      right: 10px;
      bottom: 10px;
      background: #5d87ff;
      width: 34px;
      height: 34px;
      border-radius: 100%;
      border: 1px solid #fff;
      cursor: pointer;
      overflow: hidden;
    }
    .avatar-upload .avatar-edit input {
      display: none;
    }
    .avatar-upload .avatar-edit i {
      color: #fff;
      font-size: 14px;
      line-height: 34px;
      display: block;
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
                    <h3 class="card-title mb-0">My Profile</h3>
                    <p class="text-muted mb-0">Manage your personal information and preferences</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" id="saveProfile">
                      <i class="ti ti-device-floppy me-1"></i> Save Profile
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row mt-4">
          <div class="col-lg-4">
            <!-- Profile Card -->
            <div class="card profile-card">
              <div class="card-body text-center">
                <div class="avatar-upload mb-4">
                  <div class="position-relative d-inline-block">
                    <img src="assets/images/profile/user-1.jpg" alt="User Avatar" class="rounded-circle" width="120" height="120">
                    <div class="avatar-edit">
                      <input type="file" id="profileImage" accept="image/*">
                      <label for="profileImage">
                        <i class="ti ti-edit"></i>
                      </label>
                    </div>
                  </div>
                </div>
                <h5 class="card-title mb-0">Mathew</h5>
                <p class="text-muted mb-2">Administrator</p>
                <p class="text-muted">admin@reyalsolutions.com</p>
                
                <div class="d-flex justify-content-center gap-2 mt-3">
                  <button class="btn btn-outline-primary btn-sm">
                    <i class="ti ti-mail me-1"></i> Message
                  </button>
                  <button class="btn btn-outline-primary btn-sm">
                    <i class="ti ti-settings me-1"></i> Settings
                  </button>
                </div>
                
                <hr class="my-4">
                
                <div class="text-start">
                  <h6 class="mb-3">About Me</h6>
                  <p class="text-muted">Senior administrator with over 5 years of experience managing enterprise systems. Specialized in security and user management.</p>
                  
                  <h6 class="mb-3">Contact Information</h6>
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-phone me-2 text-muted"></i>
                    <span>+1 (555) 123-4567</span>
                  </div>
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-mail me-2 text-muted"></i>
                    <span>admin@reyalsolutions.com</span>
                  </div>
                  <div class="d-flex align-items-center">
                    <i class="ti ti-map-pin me-2 text-muted"></i>
                    <span>New York, USA</span>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Personal Information -->
            <div class="card mt-4">
              <div class="card-body">
                <h5 class="card-title mb-4">Personal Information</h5>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="text-muted">Full Name</span>
                  <span class="fw-semibold">Mathew Anderson</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="text-muted">Email</span>
                  <span class="fw-semibold">admin@reyalsolutions.com</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="text-muted">Phone</span>
                  <span class="fw-semibold">+1 (555) 123-4567</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="text-muted">Location</span>
                  <span class="fw-semibold">New York, USA</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="text-muted">Join Date</span>
                  <span class="fw-semibold">Jan 15, 2020</span>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-lg-8">
            <!-- Profile Details Form -->
            <div class="card profile-card">
              <div class="card-body">
                <h5 class="card-title mb-4">Profile Details</h5>
                <form>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="firstName" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="firstName" value="Mathew">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="lastName" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="lastName" value="Anderson">
                      </div>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" value="admin@reyalsolutions.com">
                  </div>
                  <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" value="+1 (555) 123-4567">
                  </div>
                  <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" value="New York, USA">
                  </div>
                  <div class="mb-3">
                    <label for="bio" class="form-label">Bio</label>
                    <textarea class="form-control" id="bio" rows="4">Senior administrator with over 5 years of experience managing enterprise systems. Specialized in security and user management.</textarea>
                  </div>
                  <div class="mb-3">
                    <label for="timezone" class="form-label">Timezone</label>
                    <select class="form-select" id="timezone">
                      <option value="UTC">UTC</option>
                      <option value="EST" selected>Eastern Time (EST)</option>
                      <option value="PST">Pacific Time (PST)</option>
                      <option value="GMT">Greenwich Mean Time (GMT)</option>
                      <option value="CET">Central European Time (CET)</option>
                    </select>
                  </div>
                </form>
              </div>
            </div>
            
            <!-- Security Settings -->
            <div class="card mt-4">
              <div class="card-body">
                <h5 class="card-title mb-4">Security Settings</h5>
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
                    <div class="mb-3 form-check">
                      <input type="checkbox" class="form-check-input" id="emailNotifications" checked>
                      <label class="form-check-label" for="emailNotifications">Email Notifications</label>
                    </div>
                    <div class="mb-3 form-check">
                      <input type="checkbox" class="form-check-input" id="smsNotifications">
                      <label class="form-check-label" for="smsNotifications">SMS Notifications</label>
                    </div>
                    <div class="mb-3 form-check">
                      <input type="checkbox" class="form-check-input" id="loginAlerts" checked>
                      <label class="form-check-label" for="loginAlerts">Login Alerts</label>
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
 <script>
   $(document).ready(function() {
     // Save profile button
     $('#saveProfile').on('click', function() {
       // In a real implementation, this would save the profile
       // For now, just show a success message
       alert('Profile updated successfully!');
     });
     
     // Profile image upload
     $('#profileImage').on('change', function() {
       // In a real implementation, this would upload the new profile image
       // For now, just show a message
       if (this.files && this.files[0]) {
         alert('Profile image selected. In a real implementation, this would be uploaded.');
       }
     });
   });
 </script>
</body>

</html>