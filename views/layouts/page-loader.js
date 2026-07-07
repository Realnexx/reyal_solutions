/**
 * Page Loader - Reusable loader animation for page navigation
 * Shows loader when sidebar links are clicked and hides when page loads
 */

(function() {
  'use strict';

  // Create or get loader element
  function getOrCreateLoader() {
    var loader = document.querySelector('.loader-bg');
    if (!loader) {
      // Create loader if it doesn't exist (in case it was removed by pcoded.js)
      loader = document.createElement('div');
      loader.className = 'loader-bg';
      loader.innerHTML = '<div class="loader-track"><div class="loader-fill"></div></div>';
      // Set initial styles
      loader.style.position = 'fixed';
      loader.style.top = '0';
      loader.style.left = '0';
      loader.style.width = '100%';
      loader.style.height = '100%';
      loader.style.zIndex = '9999';
      loader.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
      loader.style.display = 'flex';
      loader.style.alignItems = 'center';
      loader.style.justifyContent = 'center';
      loader.style.transition = 'opacity 0.3s ease, visibility 0.3s ease';
      document.body.appendChild(loader);
    }
    return loader;
  }

  // Show loader
  function showLoader() {
    var loader = getOrCreateLoader();
    if (loader) {
      // Ensure loader has proper styling
      loader.style.display = 'flex';
      loader.style.opacity = '1';
      loader.style.visibility = 'visible';
      loader.style.zIndex = '9999';
      loader.style.position = 'fixed';
      loader.style.top = '0';
      loader.style.left = '0';
      loader.style.width = '100%';
      loader.style.height = '100%';
      loader.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
      loader.style.alignItems = 'center';
      loader.style.justifyContent = 'center';
      loader.style.transition = 'opacity 0.3s ease, visibility 0.3s ease';
      
      // Force reflow to ensure display change takes effect
      loader.offsetHeight;
    }
  }

  // Hide loader
  function hideLoader() {
    var loader = document.querySelector('.loader-bg');
    if (loader) {
      loader.style.opacity = '0';
      setTimeout(function() {
        loader.style.display = 'none';
        loader.style.visibility = 'hidden';
      }, 300);
    }
  }

  // Initialize loader immediately (before DOMContentLoaded)
  // This ensures we catch link clicks as early as possible
  (function initLoader() {
    // Hide loader when page is fully loaded
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
      setTimeout(function() {
        hideLoader();
      }, 500);
    } else {
      window.addEventListener('load', function() {
        setTimeout(function() {
          hideLoader();
        }, 500);
      });
    }
  })();

  // Prevent pcoded.js from removing the loader
  // Intercept the remove call for loader-bg elements
  var originalRemove = Element.prototype.remove;
  Element.prototype.remove = function() {
    if (this && this.classList && this.classList.contains('loader-bg')) {
      // Don't remove, just hide it so we can show it again later
      this.style.display = 'none';
      this.style.opacity = '0';
      this.style.visibility = 'hidden';
      return;
    }
    return originalRemove.call(this);
  };

  // Handle sidebar link clicks - attach immediately
  function attachLinkListeners() {
    // Handle sidebar link clicks
    var sidebarLinks = document.querySelectorAll('.pc-sidebar .pc-link[href]');
    sidebarLinks.forEach(function(link) {
      // Check if listener already attached
      if (link.hasAttribute('data-loader-attached')) {
        return;
      }
      link.setAttribute('data-loader-attached', 'true');
      
      link.addEventListener('click', function(e) {
        var href = this.getAttribute('href');
        
        // Only show loader for internal links (not javascript:void(0), #, or external links)
        if (href && 
            href !== '#' && 
            href !== 'javascript:void(0)' && 
            !href.startsWith('javascript:') &&
            !href.startsWith('http://') && 
            !href.startsWith('https://') &&
            !href.startsWith('mailto:') &&
            !href.startsWith('tel:')) {
          showLoader();
          // Don't prevent default - let the link navigate naturally
        }
      }, true); // Use capture phase to run before other handlers
    });

    // Handle any other navigation links in the page
    var navLinks = document.querySelectorAll('a[href]:not(.pc-link):not([href^="#"]):not([href^="javascript:"]):not([href^="http"]):not([href^="mailto:"]):not([href^="tel:"])');
    navLinks.forEach(function(link) {
      if (link.hasAttribute('data-loader-attached')) {
        return;
      }
      link.setAttribute('data-loader-attached', 'true');
      link.addEventListener('click', function(e) {
        var href = this.getAttribute('href');
        if (href && href !== '#') {
          showLoader();
        }
      }, true);
    });
  }

  // Initialize when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      attachLinkListeners();
    });
  } else {
    // DOM is already ready
    attachLinkListeners();
  }

  // Also handle browser back/forward buttons
  window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
      // Page was loaded from cache, hide loader immediately
      hideLoader();
    }
  });

  // Handle beforeunload to show loader when navigating away
  window.addEventListener('beforeunload', function() {
    showLoader();
  });

})();

