  <!-- [ Main Content ] end -->
  <?php include '../views/layouts/footer.php'; ?>

  <?php if (isset($page_scripts) && !empty($page_scripts)): ?>
    <!-- [Page Specific JS] start -->
    <?php echo $page_scripts; ?>
    <!-- [Page Specific JS] end -->
  <?php endif; ?>

  <!-- Required Js -->
  <script src="assets/js/plugins/popper.min.js"></script>
  <script src="assets/js/plugins/simplebar.min.js"></script>
  <script src="assets/js/plugins/bootstrap.min.js"></script>
  <script src="assets/js/fonts/custom-font.js"></script>
  <script src="assets/js/pcoded.js"></script>
  <script src="assets/js/plugins/feather.min.js"></script>

  <script>layout_change('light');</script>
  <script>change_box_container('false');</script>
  <script>layout_rtl_change('false');</script>
  <script>preset_change("preset-1");</script>
  <script>font_change("Public-Sans");</script>

  <script>
    (function () {
      var modalEl = document.getElementById('logoutConfirmModal');
      if (!modalEl || typeof bootstrap === 'undefined') return;

      var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      var confirmBtn = document.getElementById('logoutConfirmBtn');
      if (!confirmBtn) return;

      function onLogoutClick(e) {
        e.preventDefault();
        var href = this.getAttribute('href') || 'logout.php';
        confirmBtn.setAttribute('href', href);
        modal.show();
      }

      var triggers = document.querySelectorAll('a.js-logout');
      for (var i = 0; i < triggers.length; i++) {
        triggers[i].addEventListener('click', onLogoutClick);
      }
    })();
  </script>

</body>
<!-- [Body] end -->

</html>

