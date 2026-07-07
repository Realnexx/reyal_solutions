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
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Register</title>
  <link rel="shortcut icon" type="image/png" href="../admin/assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="../admin/assets/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a href="./index.html" class="text-nowrap logo-img text-center d-block py-3 w-100">
                  <img src="../admin/assets/images/logos/dark-logo.svg" width="180" alt="">
                </a>
                <p class="text-center">Create Your Account</p>
                <form id="registerForm">
                  <div class="mb-3">
                    <label for="exampleInputName" class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="name" id="exampleInputName" required>
                  </div>
                  <div class="mb-3">
                    <label for="exampleInputEmail" class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email" id="exampleInputEmail" required>
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="exampleInputPassword" required>
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputConfirmPassword" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" name="confirm_password" id="exampleInputConfirmPassword" required>
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox" value="" id="flexCheckAgreement" required>
                      <label class="form-check-label text-dark" for="flexCheckAgreement">
                        I agree to the <a href="#" class="text-primary">Terms and Conditions</a>
                      </label>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2">Sign Up</button>
                  <div class="d-flex align-items-center justify-content-center">
                    <p class="fs-4 mb-0 fw-bold">Already have an account?</p>
                    <a class="text-primary fw-bold ms-2" href="login.php">Sign in</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="../admin/assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../admin/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Get form data
      const name = document.getElementById('exampleInputName').value;
      const email = document.getElementById('exampleInputEmail').value;
      const password = document.getElementById('exampleInputPassword').value;
      const confirmPassword = document.getElementById('exampleInputConfirmPassword').value;
      const agreement = document.getElementById('flexCheckAgreement').checked;
      
      // Basic validation
      if (password !== confirmPassword) {
        alert('Passwords do not match!');
        return;
      }
      
      if (!agreement) {
        alert('You must agree to the terms and conditions!');
        return;
      }
      
      // In a real application, you would send this data to a server for registration
      // For now, we'll simulate a successful registration
      console.log('Registration attempt with:', { name, email, password });
      
      // Simulate successful registration
      alert('Registration successful! Please login to continue.');
      
      // Redirect to login page
      window.location.href = 'login.php';
    });
  </script>
</body>

</html>