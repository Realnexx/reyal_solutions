<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
  <title><?php echo isset($page_title) ? $page_title : 'School Management System'; ?> | School Management System</title>
  <!-- [Meta] -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'School Management System'; ?>">
  <meta name="keywords" content="<?php echo isset($page_keywords) ? $page_keywords : 'School Management, Admin Dashboard'; ?>">
  <meta name="author" content="School Management System">

  <!-- [Base URL] -->
  <base href="<?php echo rtrim(str_replace('\\', '/', dirname($_SERVER['PHP_SELF'])), '/') . '/'; ?>">

  <!-- [Favicon] icon -->
  <link rel="icon" href="assets/images/favicon.svg" type="image/x-icon">
  <!-- [Google Font] Family -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
  <!-- [Tabler Icons] https://tablericons.com -->
  <link rel="stylesheet" href="assets/fonts/tabler-icons.min.css">
  <!-- [Feather Icons] https://feathericons.com -->
  <link rel="stylesheet" href="assets/fonts/feather.css">
  <!-- [Font Awesome Icons] https://fontawesome.com/icons -->
  <link rel="stylesheet" href="assets/fonts/fontawesome.css">
  <!-- [Material Icons] https://fonts.google.com/icons -->
  <link rel="stylesheet" href="assets/fonts/material.css">
  <!-- [Template CSS Files] -->
  <link rel="stylesheet" href="assets/css/style.css" id="main-style-link">
  <link rel="stylesheet" href="assets/css/style-preset.css">
  <?php if (isset($additional_css) && is_array($additional_css)): ?>
    <?php foreach ($additional_css as $css): ?>
      <link rel="stylesheet" href="<?php echo htmlspecialchars($css); ?>">
    <?php endforeach; ?>
  <?php endif; ?>

  <!-- [Loader Animation CSS] -->
  <style>
    .loader-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.95);
      z-index: 99999;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    .loader-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 20px;
    }

    .loader-text {
      color: #6366f1;
      font-size: 16px;
      font-weight: 500;
      letter-spacing: 0.5px;
      animation: loader-pulse 1.5s ease-in-out infinite;
    }

    @keyframes loader-pulse {
      0%, 100% {
        opacity: 1;
      }
      50% {
        opacity: 0.6;
      }
    }

    .loader-track {
      width: 200px;
      height: 4px;
      background: #e9ecef;
      border-radius: 2px;
      overflow: hidden;
      position: relative;
    }

    .loader-fill {
      height: 100%;
      background: linear-gradient(90deg, #6366f1 0%, #8b5cf6 50%, #6366f1 100%);
      background-size: 200% 100%;
      border-radius: 2px;
      animation: loader-progress 1.5s ease-in-out infinite;
      position: relative;
    }

    .loader-fill::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
      animation: loader-shine 1.5s ease-in-out infinite;
    }

    @keyframes loader-progress {
      0% {
        width: 0%;
        background-position: 0% 0%;
      }
      50% {
        width: 70%;
        background-position: 100% 0%;
      }
      100% {
        width: 100%;
        background-position: 0% 0%;
      }
    }

    @keyframes loader-shine {
      0% {
        transform: translateX(-100%);
      }
      100% {
        transform: translateX(100%);
      }
    }

    /* Spinner alternative animation */
    .loader-spinner {
      width: 50px;
      height: 50px;
      border: 4px solid #e9ecef;
      border-top-color: #6366f1;
      border-radius: 50%;
      animation: loader-spin 0.8s linear infinite;
    }

    @keyframes loader-spin {
      to {
        transform: rotate(360deg);
      }
    }
  </style>

  <!-- [Page Loader Script] - Inline for immediate execution -->
  <script>
    (function() {
      'use strict';
      
      // Create or get loader element
      function getOrCreateLoader() {
        var loader = document.querySelector('.loader-bg');
        if (!loader) {
          loader = document.createElement('div');
          loader.className = 'loader-bg';
          // Use progress bar animation with redirecting text
          loader.innerHTML = '<div class="loader-content"><div class="loader-text">Redirecting...</div><div class="loader-track"><div class="loader-fill"></div></div></div>';
          if (document.body) {
            document.body.appendChild(loader);
          } else {
            document.addEventListener('DOMContentLoaded', function() {
              document.body.appendChild(loader);
            });
          }
        }
        return loader;
      }

      // Show loader
      function showLoader() {
        var loader = getOrCreateLoader();
        if (loader) {
          loader.style.display = 'flex';
          loader.style.opacity = '1';
          loader.style.visibility = 'visible';
          loader.style.zIndex = '99999';
        }
      }

      // Hide loader
      function hideLoader() {
        var loader = document.querySelector('.loader-bg');
        if (loader) {
          loader.style.opacity = '0';
          setTimeout(function() {
            if (loader && loader.parentNode) {
              loader.style.display = 'none';
              loader.style.visibility = 'hidden';
            }
          }, 300);
        }
      }

      // Prevent pcoded.js from removing loader
      var originalRemove = Element.prototype.remove;
      Element.prototype.remove = function() {
        if (this && this.classList && this.classList.contains('loader-bg')) {
          this.style.display = 'none';
          this.style.opacity = '0';
          this.style.visibility = 'hidden';
          return;
        }
        return originalRemove.call(this);
      };

      // Use event delegation on document for all link clicks
      document.addEventListener('click', function(e) {
        var target = e.target;
        // Find the closest link element
        while (target && target.tagName !== 'A') {
          target = target.parentElement;
        }
        
        if (target && target.tagName === 'A') {
          // Allow specific links to opt-out of loader
          // (important for logout confirmation modal triggers / actions)
          if (
            (target.classList && target.classList.contains('js-logout')) ||
            target.id === 'logoutConfirmBtn' ||
            target.getAttribute('data-no-loader') === 'true'
          ) {
            return;
          }

          var href = target.getAttribute('href');
          
          // Show loader for internal navigation links
          if (href && 
              href !== '#' && 
              href !== 'javascript:void(0)' && 
              !href.startsWith('javascript:') &&
              !href.startsWith('http://') && 
              !href.startsWith('https://') &&
              !href.startsWith('mailto:') &&
              !href.startsWith('tel:') &&
              !href.startsWith('#')) {
            // Small delay to ensure loader shows before navigation
            setTimeout(function() {
              showLoader();
            }, 10);
          }
        }
      }, true); // Use capture phase

      // Hide loader when page loads
      if (document.readyState === 'complete') {
        setTimeout(hideLoader, 500);
      } else {
        window.addEventListener('load', function() {
          setTimeout(hideLoader, 500);
        });
        document.addEventListener('DOMContentLoaded', function() {
          setTimeout(hideLoader, 500);
        });
      }

      // Handle browser navigation
      window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
          hideLoader();
        }
      });
    })();
  </script>

</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
  <!-- [ Pre-loader ] start -->
  <div class="loader-bg">
    <div class="loader-content">
      <div class="loader-text">Redirecting...</div>
      <div class="loader-track">
        <div class="loader-fill"></div>
      </div>
    </div>
  </div>
  <!-- [ Pre-loader ] End -->
  <?php include '../views/layouts/sidebar.php'; ?>
  <?php include '../views/layouts/header.php'; ?>

