<?php require_once 'components/auth_check.php'; ?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Integrations</title>
<?php include('components/links.php'); ?>
  <style>
    .integration-card {
      transition: all 0.3s ease;
    }
    .integration-card:hover {
      box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
    }
    .integration-status {
      display: inline-block;
      padding: 0.25rem 0.5rem;
      border-radius: 0.375rem;
      font-size: 0.75rem;
      font-weight: 500;
    }
    .integration-status.connected {
      background-color: rgba(40, 167, 69, 0.1);
      color: #28a745;
    }
    .integration-status.disconnected {
      background-color: rgba(220, 53, 69, 0.1);
      color: #dc3545;
    }
    .integration-status.pending {
      background-color: rgba(255, 193, 7, 0.1);
      color: #ffc107;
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
                    <h3 class="card-title mb-0">System Integrations</h3>
                    <p class="text-muted mb-0">Manage third-party service connections</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addIntegrationModal">
                      <i class="ti ti-plug-plus me-1"></i> Add Integration
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row mt-4">
          <div class="col-12">
            <!-- Available Integrations -->
            <div class="card">
              <div class="card-header">
                <h5 class="card-title mb-0">Available Integrations</h5>
              </div>
              <div class="card-body">
                <div class="row">
                  <?php
                  require_once '../models/integrations_model.php';
                  $integrations = getAllIntegrations();
                  
                  function getIntegrationIcon($type) {
                      $icons = [
                          'google' => ['icon' => 'ti-brand-google', 'color' => 'primary'],
                          'facebook' => ['icon' => 'ti-brand-facebook', 'color' => 'primary'],
                          'payment' => ['icon' => 'ti-credit-card', 'color' => 'success'],
                          'email' => ['icon' => 'ti-mail', 'color' => 'info'],
                          'social' => ['icon' => 'ti-brand-twitter', 'color' => 'secondary'],
                          'crm' => ['icon' => 'ti-users', 'color' => 'warning'],
                          'slack' => ['icon' => 'ti-brand-slack', 'color' => 'warning'],
                          'other' => ['icon' => 'ti-plug', 'color' => 'dark']
                      ];
                      return $icons[$type] ?? $icons['other'];
                  }
                  
                  if (empty($integrations)) {
                      echo '<div class="col-12 text-center py-5">
                              <i class="ti ti-plug-connected fs-1 text-muted mb-3 d-block"></i>
                              <h5 class="text-muted">No Integrations Connected</h5>
                              <p class="text-muted">Start by adding your first third-party integration.</p>
                            </div>';
                  } else {
                      foreach ($integrations as $int) {
                          $iconData = getIntegrationIcon($int['type']);
                          $statusClass = $int['is_active'] ? 'connected' : 'disconnected';
                          $statusText = $int['is_active'] ? 'Connected' : 'Disconnected';
                          $checked = $int['is_active'] ? 'checked' : '';
                          
                          echo '
                          <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card integration-card h-100">
                              <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                  <div class="d-flex align-items-center">
                                    <div class="bg-light-'.$iconData['color'].' rounded-circle p-2 me-3">
                                      <i class="ti '.$iconData['icon'].' fs-4 text-'.$iconData['color'].'"></i>
                                    </div>
                                    <div>
                                      <h6 class="card-title mb-0">'.htmlspecialchars($int['name']).'</h6>
                                      <span class="integration-status id-'.$int['id'].' '.$statusClass.'">'.$statusText.'</span>
                                    </div>
                                  </div>
                                  <div class="dropdown">
                                    <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="actions-'.$int['id'].'" data-bs-toggle="dropdown" aria-expanded="false">
                                      Actions
                                    </button>
                                    <ul class="dropdown-menu shadow-sm" aria-labelledby="actions-'.$int['id'].'">
                                      <li><a class="dropdown-item edit-integration" href="#" data-id="'.$int['id'].'" data-type="'.htmlspecialchars($int['type']).'" data-name="'.htmlspecialchars($int['name']).'" data-desc="'.htmlspecialchars($int['description']).'" data-active="'.$int['is_active'].'"><i class="ti ti-edit me-2"></i>Edit Config</a></li>
                                      <li><hr class="dropdown-divider"></li>
                                      <li><a class="dropdown-item text-danger delete-integration" href="#" data-id="'.$int['id'].'" data-name="'.htmlspecialchars($int['name']).'"><i class="ti ti-trash me-2"></i>Remove</a></li>
                                    </ul>
                                  </div>
                                </div>
                                <p class="card-text text-muted flex-grow-1">'.htmlspecialchars($int['description']).'</p>
                                <div class="mt-auto d-flex align-items-center justify-content-between border-top pt-3">
                                  <span class="text-muted small">Status toggle</span>
                                  <div class="form-check form-switch mb-0">
                                    <input class="form-check-input toggle-integration" type="checkbox" data-id="'.$int['id'].'" '.$checked.'>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>';
                      }
                  }
                  ?>
                  
                  <!-- More integrations placeholder -->
                  <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card integration-card h-100 d-flex align-items-center justify-content-center" style="min-height: 200px; border: 2px dashed #e0e6ed; background: transparent;">
                      <div class="text-center">
                        <i class="ti ti-plus fs-1 text-primary mb-2"></i>
                        <h6 class="text-primary">Add New Integration</h6>
                        <button class="btn btn-sm btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addIntegrationModal">
                          <i class="ti ti-plug-plus me-1"></i> Connect Service
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row mt-4">
          <div class="col-12">
            <!-- API Settings -->
            <div class="card">
              <div class="card-header">
                <h5 class="card-title mb-0">API Settings</h5>
              </div>
              <div class="card-body">
                <form>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="apiRateLimit" class="form-label">API Rate Limit (requests/minute)</label>
                        <input type="number" class="form-control" id="apiRateLimit" value="1000">
                        <div class="form-text">Maximum number of API requests per minute per client</div>
                      </div>
                      <div class="mb-3">
                        <label for="apiTimeout" class="form-label">API Timeout (seconds)</label>
                        <input type="number" class="form-control" id="apiTimeout" value="30">
                        <div class="form-text">Maximum time to wait for API responses</div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="enableApiLogging" checked>
                        <label class="form-check-label" for="enableApiLogging">Enable API Logging</label>
                        <div class="form-text">Log all API requests for monitoring and debugging</div>
                      </div>
                      <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="enableApiCORS" checked>
                        <label class="form-check-label" for="enableApiCORS">Enable Cross-Origin Requests</label>
                        <div class="form-text">Allow API requests from external domains</div>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Add/Edit Integration Modal -->
      <div class="modal fade" id="addIntegrationModal" tabindex="-1" aria-labelledby="addIntegrationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="addIntegrationModalLabel">Add New Integration</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="integrationForm">
              <div class="modal-body">
                <input type="hidden" id="integrationId" name="integration_id" value="">
                
                <div class="mb-3">
                  <label for="integrationType" class="form-label">Integration Type</label>
                  <select class="form-select" id="integrationType" name="integration_type" required>
                    <option value="">Select an integration</option>
                    <option value="google">Google Services</option>
                    <option value="facebook">Facebook</option>
                    <option value="payment">Payment Gateway</option>
                    <option value="email">Email Marketing</option>
                    <option value="social">Social Media</option>
                    <option value="crm">CRM System</option>
                    <option value="slack">Slack</option>
                    <option value="other">Other</option>
                  </select>
                </div>
                
                <div class="mb-3">
                  <label for="integrationName" class="form-label">Integration Name</label>
                  <input type="text" class="form-control" id="integrationName" name="integration_name" placeholder="Enter a name for this integration" required>
                </div>
                
                <div class="mb-3">
                  <label for="integrationDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="integrationDescription" name="integration_description" rows="3" placeholder="Describe the purpose of this integration"></textarea>
                </div>
                
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="apiKey" class="form-label">API Key <span class="text-muted fw-normal small fw-light">(Leave blank to keep existing)</span></label>
                      <input type="password" class="form-control" id="apiKey" name="api_key" placeholder="Enter API key">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="apiSecret" class="form-label">API Secret <span class="text-muted fw-normal small fw-light">(Leave blank to keep existing)</span></label>
                      <input type="password" class="form-control" id="apiSecret" name="api_secret" placeholder="Enter API secret">
                    </div>
                  </div>
                </div>
                
                <div class="mb-3 form-check">
                  <input type="checkbox" class="form-check-input" id="enableIntegration" name="enable_integration" checked>
                  <label class="form-check-label" for="enableIntegration">Enable Integration</label>
                </div>
              </div>
              <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveIntegrationBtn">Save Integration</button>
              </div>
            </form>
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
     const modal = new bootstrap.Modal(document.getElementById('addIntegrationModal'));
     
     // Reset modal on hidden
     $('#addIntegrationModal').on('hidden.bs.modal', function () {
       $('#integrationForm')[0].reset();
       $('#integrationId').val('');
       $('#addIntegrationModalLabel').text('Add New Integration');
       $('#apiKey').prop('required', true); // Reset to required
       $('.text-muted.fw-normal').hide(); // Hide the leave blank warning
     });
     
     // Open Add Modal explicitly
     $('[data-bs-target="#addIntegrationModal"]').on('click', function() {
       $('#apiKey').prop('required', true); // Require keys on new ones generally
       $('.text-muted.fw-normal').hide();
       $('#addIntegrationModalLabel').text('Add New Integration');
     });

     // Edit integration
     $('.edit-integration').on('click', function(e) {
       e.preventDefault();
       const id = $(this).data('id');
       const type = $(this).data('type');
       const name = $(this).data('name');
       const desc = $(this).data('desc');
       const isActive = $(this).data('active') == 1;

       $('#integrationId').val(id);
       $('#integrationType').val(type);
       $('#integrationName').val(name);
       $('#integrationDescription').val(desc);
       $('#enableIntegration').prop('checked', isActive);
       
       $('#addIntegrationModalLabel').text('Edit Integration Config');
       $('#apiKey').prop('required', false); // Not required when editing
       $('.text-muted.fw-normal').show(); // Show 'Leave blank' text
       
       modal.show();
     });

     // Save integration
     $('#integrationForm').on('submit', function(e) {
       e.preventDefault();
       
       const form = $(this);
       const btn = $('#saveIntegrationBtn');
       const origText = btn.html();
       
       const isUpdate = $('#integrationId').val() !== '';
       const action = isUpdate ? 'update_integration' : 'add_integration';
       
       // Serialize form data and append action
       const formData = form.serialize() + '&action=' + action;

       btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...').prop('disabled', true);

       $.ajax({
         url: 'actions/admin_actions.php',
         type: 'POST',
         data: formData,
         dataType: 'json',
         success: function(response) {
           if (response.success) {
             modal.hide();
             Swal.fire({
               icon: 'success',
               title: 'Success!',
               text: response.message,
               timer: 1500,
               showConfirmButton: false
             }).then(() => {
               location.reload();
             });
           } else {
             Swal.fire({ icon: 'error', title: 'Error', text: response.message });
           }
         },
         error: function() {
           Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong.' });
         },
         complete: function() {
           btn.html(origText).prop('disabled', false);
         }
       });
     });
     
     // Toggle integration status
     $('.toggle-integration').on('change', function() {
       const toggle = $(this);
       const id = toggle.data('id');
       const isChecked = toggle.is(':checked');
       const statusSpan = $('.integration-status.id-' + id);
       
       toggle.prop('disabled', true);
       
       $.ajax({
           url: 'actions/admin_actions.php',
           type: 'POST',
           dataType: 'json',
           data: {
               action: 'toggle_integration',
               id: id,
               is_active: isChecked
           },
           success: function(response) {
               if (response.success) {
                   if (isChecked) {
                       statusSpan.removeClass('disconnected').addClass('connected').text('Connected');
                   } else {
                       statusSpan.removeClass('connected').addClass('disconnected').text('Disconnected');
                   }
               } else {
                   // revert
                   toggle.prop('checked', !isChecked);
                   Swal.fire({ icon: 'error', title: 'Error', text: response.message });
               }
           },
           error: function() {
               toggle.prop('checked', !isChecked);
               Swal.fire({ icon: 'error', title: 'Error', text: 'A server error occurred.' });
           },
           complete: function() {
               toggle.prop('disabled', false);
           }
       });
     });

     // Delete integration
     $('.delete-integration').on('click', function(e) {
         e.preventDefault();
         const id = $(this).data('id');
         const name = $(this).data('name');

         Swal.fire({
             title: 'Remove Integration?',
             text: `Are you sure you want to remove the ${name} integration? This cannot be undone.`,
             icon: 'warning',
             showCancelButton: true,
             confirmButtonColor: '#d33',
             cancelButtonColor: '#3085d6',
             confirmButtonText: 'Yes, remove it!'
         }).then((result) => {
             if (result.isConfirmed) {
                 $.post('actions/admin_actions.php', { action: 'delete_integration', id: id }, function(response) {
                     response = JSON.parse(response);
                     if (response.success) {
                         Swal.fire({
                             icon: 'success',
                             title: 'Deleted!',
                             text: 'The integration has been removed.',
                             timer: 1500,
                             showConfirmButton: false
                         }).then(() => location.reload());
                     } else {
                         Swal.fire('Error', response.message, 'error');
                     }
                 });
             }
         });
     });
   });
 </script>
</body>

</html>