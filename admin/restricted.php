<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Access Denied - Reyal Solutions</title>
<?php
require_once 'components/auth_check.php';
include('components/links.php'); 
?>
  <style>
    body {
      background-color: #f8f9fa;
    }
    .restricted-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 1rem;
    }
    .restricted-icon {
      font-size: 6rem;
      background: -webkit-linear-gradient(#ff6b6b, #c92a2a);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 2rem;
      animation: pulseAlert 2s infinite;
    }
    @keyframes pulseAlert {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }
    .restricted-box {
      max-width: 500px;
      padding: 4rem 3rem;
      border-radius: 1rem;
      background: white;
      box-shadow: 0 15px 35px rgba(0,0,0,0.05);
    }
  </style>
</head>

<body>
  <div class="restricted-container">
    <div class="restricted-box">
      <i class="ti ti-shield-lock restricted-icon"></i>
      <h1 class="fw-bolder mb-3 text-dark">Access Restricted</h1>
      <p class="text-muted mb-4 fs-4">
        It looks like you don't have permission to access this module. If you believe this is an error, please contact your system administrator to adjust your role privileges.
      </p>
      <a href="index.php" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
        <i class="ti ti-arrow-left me-2"></i> Return to Dashboard
      </a>
    </div>
  </div>
  <?php include('components/scripts.php'); ?>
</body>

</html>
