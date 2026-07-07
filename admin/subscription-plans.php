<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Subscription Plans</title>
  <?php 
include('components/links.php'); 
require_once '../core/auth/auth.php';
require_once '../models/subscription_plan_model.php';

// Check if user is logged in
requireLogin();
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <style>
    .table th {
      font-weight: 600;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      padding: 0.5em 1em;
    }
    .dataTables_wrapper .dataTables_length, 
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      color: #666;
    }
    .status-badge {
      font-size: 0.75rem;
      padding: 0.5em 0.75em;
    }
    .user-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      object-fit: cover;
    }
    .action-icon {
      margin-right: 0.5rem;
    }
    
    /* Fix dropdown z-index issue */
    .dropdown-menu {
      z-index: 99999 !important;
    }
    /* Ensure card body doesn't clip dropdowns */
    .card-body {
      overflow: visible;
    }
    /* Ensure table container doesn't block dropdowns */
    .dataTables_wrapper {
      overflow: visible;
      z-index: 1;
    }
    /* Ensure table responsive container doesn't block dropdowns */
    .table-responsive {
      overflow: visible;
    }
    
    /* Responsive table for small screens */
    @media (max-width: 768px) {
      #subscriptionPlansTable {
        font-size: 0.85em;
      }
      #subscriptionPlansTable th,
      #subscriptionPlansTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Stack table on small screens */
      #subscriptionPlansTable,
      #subscriptionPlansTable thead,
      #subscriptionPlansTable tbody,
      #subscriptionPlansTable th,
      #subscriptionPlansTable td,
      #subscriptionPlansTable tr {
        display: block;
      }
      
      /* Hide table headers (but not display: none;, for accessibility) */
      #subscriptionPlansTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #subscriptionPlansTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #subscriptionPlansTable tr:last-child {
        margin-bottom: 0;
      }
      
      #subscriptionPlansTable td {
        /* Behave like a "row" */
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #subscriptionPlansTable td:last-child {
        border-bottom: none;
      }
      
      #subscriptionPlansTable td:before {
        /* Now like a table header */
        position: absolute;
        /* Top/left values mimic padding */
        left: 12px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        content: attr(data-label);
        font-weight: bold;
        color: #666;
      }
      
      /* Special handling for actions column */
      #subscriptionPlansTable td:nth-child(5) {
        padding-left: 12px !important;
      }
      
      #subscriptionPlansTable td:nth-child(5):before {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      #subscriptionPlansTable {
        font-size: 0.75em;
      }
      #subscriptionPlansTable th,
      #subscriptionPlansTable td {
        padding: 0.25rem;
      }
    }
    
    /* Inclusions list styling */
    .inclusions-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    
    .inclusions-list li {
      padding: 0.25rem 0;
      display: flex;
      align-items: center;
    }
    
    .inclusions-list li:before {
      content: "✓";
      color: #5d87ff;
      font-weight: bold;
      margin-right: 0.5rem;
      background: rgba(93, 135, 255, 0.1);
      width: 18px;
      height: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 4px;
      font-size: 10px;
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
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                  <div>
                    <h3 class="card-title mb-0">💳 Subscription Plans</h3>
                    <p class="text-muted mb-0">Manage subscription plans and inclusions</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <a href="deleted-subscription-plans.php" class="btn btn-danger">
                      <i class="ti ti-trash me-1"></i> Deleted Plans
                    </a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubscriptionPlanModal">
                      <i class="ti ti-plus me-1"></i> Add Plan
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Subscription Plans Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <div class="table-responsive-sm">
                    <table id="subscriptionPlansTable" class="table table-hover align-middle table-modern" style="width:100%">
                      <thead>
                        <tr>
                          <th>Plan Name</th>
                          <th>Price</th>
                          <th>Description</th>
                          <th>Inclusions</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $plans = getAllSubscriptionPlans();
                        foreach($plans as $plan):
                        ?>
                        <tr>
                          <td><?php echo htmlspecialchars($plan['name']); ?></td>
                          <td>$<?php echo number_format($plan['price'], 2); ?></td>
                          <td><?php echo htmlspecialchars($plan['description']); ?></td>
                          <td>
                            <ul class="inclusions-list">
                              <?php foreach($plan['inclusions'] as $inclusion): ?>
                                <li><?php echo htmlspecialchars($inclusion); ?></li>
                              <?php endforeach; ?>
                            </ul>
                          </td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-action dropdown-toggle shadow-sm" type="button" id="planActions<?php echo $plan['id']; ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-settings fs-5"></i>
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end modern-dropdown" aria-labelledby="planActions<?php echo $plan['id']; ?>">
                                <li><a class="dropdown-item view-plan" href="#" data-id="<?php echo $plan['id']; ?>"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-plan" href="#" data-id="<?php echo $plan['id']; ?>"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-plan" href="#" data-id="<?php echo $plan['id']; ?>"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Footer -->
      <?php include 'components/footer.php'; ?>
    </div>
  </div>

  <!-- Add Subscription Plan Modal -->
  <div class="modal fade" id="addSubscriptionPlanModal" tabindex="-1" aria-labelledby="addSubscriptionPlanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addSubscriptionPlanModalLabel">Add New Subscription Plan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addSubscriptionPlanForm">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="planName" class="form-label">Plan Name</label>
                  <input type="text" class="form-control" id="planName" name="planName" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="planPrice" class="form-label">Price ($)</label>
                  <input type="number" class="form-control" id="planPrice" name="planPrice" step="0.01" min="0" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="mb-3">
                  <label for="planDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="planDescription" name="planDescription" rows="3"></textarea>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="mb-3">
                  <label for="planInclusionInput" class="form-label">Add Inclusion</label>
                  <div class="input-group">
                    <input type="text" class="form-control" id="planInclusionInput" name="planInclusionInput" placeholder="Enter inclusion">
                    <button class="btn btn-outline-primary" type="button" id="addInclusionBtn">Add</button>
                  </div>
                  <div class="form-text">Press Enter or click Add to add inclusions to the plan</div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="mb-3">
                  <label class="form-label">Current Inclusions</label>
                  <ul class="list-group" id="inclusionsList">
                    <!-- Inclusions will be added here dynamically -->
                  </ul>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="saveSubscriptionPlan">Save Plan</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Subscription Plan Modal -->
  <div class="modal fade" id="editSubscriptionPlanModal" tabindex="-1" aria-labelledby="editSubscriptionPlanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title text-white" id="editSubscriptionPlanModalLabel">
            <i class="ti ti-building me-2"></i>Edit Subscription Plan
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editSubscriptionPlanForm">
            <input type="hidden" id="editPlanId" name="editPlanId">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="editPlanName" class="form-label">Plan Name</label>
                  <input type="text" class="form-control" id="editPlanName" name="editPlanName" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="editPlanPrice" class="form-label">Price ($)</label>
                  <input type="number" class="form-control" id="editPlanPrice" name="editPlanPrice" step="0.01" min="0" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="mb-3">
                  <label for="editPlanDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="editPlanDescription" name="editPlanDescription" rows="3"></textarea>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="mb-3">
                  <label for="editPlanInclusionInput" class="form-label">Add Inclusion</label>
                  <div class="input-group">
                    <input type="text" class="form-control" id="editPlanInclusionInput" name="editPlanInclusionInput" placeholder="Enter inclusion">
                    <button class="btn btn-outline-primary" type="button" id="addEditInclusionBtn">Add</button>
                  </div>
                  <div class="form-text">Press Enter or click Add to add inclusions to the plan</div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="mb-3">
                  <label class="form-label">Current Inclusions</label>
                  <ul class="list-group" id="editInclusionsList">
                    <!-- Inclusions will be added here dynamically -->
                  </ul>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="updateSubscriptionPlan">Update Plan</button>
        </div>
      </div>
    </div>
  </div>

  <!-- View Subscription Plan Modal -->
  <div class="modal fade" id="viewSubscriptionPlanModal" tabindex="-1" aria-labelledby="viewSubscriptionPlanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title text-white" id="viewSubscriptionPlanModalLabel">
            <i class="ti ti-building me-2"></i>Subscription Plan Details
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <div class="d-flex align-items-center mb-4">
                <div class="flex-shrink-0 me-3">
                  <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="ti ti-credit-card text-primary fs-2"></i>
                  </div>
                </div>
                <div class="flex-grow-1">
                  <h4 class="mb-1" id="viewPlanName">-</h4>
                  <div class="d-flex align-items-center">
                    <span class="text-muted fs-4" id="viewPlanPrice">-</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-info-circle me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Description</h6>
                  </div>
                  <p class="mb-0" id="viewPlanDescription">-</p>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-checklist me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Inclusions</h6>
                  </div>
                  <ul class="list-group list-group-flush" id="viewPlanInclusions">
                    <!-- Inclusions will be added here dynamically -->
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <?php include('components/scripts.php'); ?>
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      // Initialize DataTable
      var table = $('#subscriptionPlansTable').DataTable({
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, "asc"]],
        "createdRow": function(row, data, dataIndex) {
          // Add data-label attributes for responsive design
          $(row).find('td').each(function(index) {
            let header = $('#subscriptionPlansTable thead th').eq(index).text();
            $(this).attr('data-label', header);
          });
        }
      });

      // Inclusions management for add plan modal
      let newPlanInclusions = [];
      
      $('#planInclusionInput').keypress(function(e) {
        if (e.which === 13) { // Enter key
          e.preventDefault();
          addInclusionToNewPlan();
        }
      });
      
      $('#addInclusionBtn').click(function() {
        addInclusionToNewPlan();
      });
      
      function addInclusionToNewPlan() {
        const inclusion = $('#planInclusionInput').val().trim();
        if (inclusion) {
          if (!newPlanInclusions.includes(inclusion)) {
            newPlanInclusions.push(inclusion);
            updateInclusionsList('#inclusionsList', newPlanInclusions);
            $('#planInclusionInput').val('');
          } else {
            Swal.fire({
              icon: 'warning',
              title: 'Duplicate Inclusion',
              text: 'This inclusion already exists in the list.'
            });
          }
        }
      }
      
      function updateInclusionsList(selector, inclusions) {
        $(selector).empty();
        inclusions.forEach((inclusion, index) => {
          const listItem = `
            <li class="list-group-item d-flex justify-content-between align-items-center">
              ${inclusion}
              <button type="button" class="btn btn-sm btn-danger remove-inclusion" data-index="${index}">
                <i class="ti ti-trash"></i>
              </button>
            </li>
          `;
          $(selector).append(listItem);
        });
        
        // Add event listeners for remove buttons
        $(selector).find('.remove-inclusion').click(function() {
          const index = $(this).data('index');
          newPlanInclusions.splice(index, 1);
          updateInclusionsList(selector, newPlanInclusions);
        });
      }

      // Inclusions management for edit plan modal
      let editPlanInclusions = [];
      
      $('#editPlanInclusionInput').keypress(function(e) {
        if (e.which === 13) { // Enter key
          e.preventDefault();
          addInclusionToEditPlan();
        }
      });
      
      $('#addEditInclusionBtn').click(function() {
        addInclusionToEditPlan();
      });
      
      function addInclusionToEditPlan() {
        const inclusion = $('#editPlanInclusionInput').val().trim();
        if (inclusion) {
          if (!editPlanInclusions.includes(inclusion)) {
            editPlanInclusions.push(inclusion);
            updateEditInclusionsList('#editInclusionsList', editPlanInclusions);
            $('#editPlanInclusionInput').val('');
          } else {
            Swal.fire({
              icon: 'warning',
              title: 'Duplicate Inclusion',
              text: 'This inclusion already exists in the list.'
            });
          }
        }
      }
      
      function updateEditInclusionsList(selector, inclusions) {
        $(selector).empty();
        inclusions.forEach((inclusion, index) => {
          const listItem = `
            <li class="list-group-item d-flex justify-content-between align-items-center">
              ${inclusion}
              <button type="button" class="btn btn-sm btn-danger remove-edit-inclusion" data-index="${index}">
                <i class="ti ti-trash"></i>
              </button>
            </li>
          `;
          $(selector).append(listItem);
        });
        
        // Add event listeners for remove buttons
        $(selector).find('.remove-edit-inclusion').click(function() {
          const index = $(this).data('index');
          editPlanInclusions.splice(index, 1);
          updateEditInclusionsList(selector, editPlanInclusions);
        });
      }

      // Add subscription plan button
      $('#saveSubscriptionPlan').on('click', function() {
        console.log('Save subscription plan button clicked');
        
        // Get form data
        var planName = $('#planName').val();
        var planPrice = $('#planPrice').val();
        var planDescription = $('#planDescription').val();
        
        console.log('Form data:', {
          name: planName,
          price: planPrice,
          description: planDescription,
          inclusions: newPlanInclusions
        });
        
        // Form validation
        if (!planName || !planPrice) {
          console.log('Validation failed: Plan name and price are required');
          alert('Please enter plan name and price');
          return;
        }
        
        // Disable button and show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
        
        console.log('Making AJAX request to create subscription plan');
        
        // Make AJAX call to save subscription plan
        $.ajax({
          url: '../admin/actions/admin_actions.php',
          type: 'POST',
          data: {
            action: 'create_subscription_plan',
            name: planName,
            price: planPrice,
            description: planDescription,
            inclusions: newPlanInclusions
          },
          success: function(response) {
            console.log('AJAX success:', response);
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              console.log('Parsed response:', result);
              if (result.success) {
                // Show success message
                Swal.fire({
                  icon: 'success',
                  title: 'Success!',
                  text: result.message,
                  showConfirmButton: false,
                  timer: 1500
                });
                
                // Reset form and close modal
                $('#addSubscriptionPlanForm')[0].reset();
                newPlanInclusions = [];
                updateInclusionsList('#inclusionsList', newPlanInclusions);
                $('#addSubscriptionPlanModal').modal('hide');
                
                // Reload the page to show the new subscription plan
                setTimeout(function() {
                  location.reload();
                }, 1500);
              } else {
                // Show error message
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: result.message
                });
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'An unexpected error occurred. Please try again.'
              });
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('XHR object:', xhr);
            console.log('Status:', status);
            console.log('Response text:', xhr.responseText);
            
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'An error occurred while saving the subscription plan. Please try again.'
            });
          },
          complete: function() {
            // Re-enable button
            saveBtn.html(originalText).prop('disabled', false);
            console.log('AJAX request completed');
          }
        });
      });

      // Edit subscription plan
      $(document).on('click', '.edit-plan', function(e) {
        e.preventDefault();
        var planId = $(this).data('id');
        
        // Show loading state
        $('#editPlanName').val('Loading...');
        $('#editPlanPrice').val('');
        $('#editPlanDescription').val('');
        
        // Clear inclusions list
        editPlanInclusions = [];
        updateEditInclusionsList('#editInclusionsList', editPlanInclusions);
        
        $('#editSubscriptionPlanModal').modal('show');
        
        // Fetch subscription plan details from server
        $.ajax({
          url: '../admin/actions/admin_actions.php',
          type: 'POST',
          data: {
            action: 'get_subscription_plan',
            id: planId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.plan) {
                var plan = result.plan;
                
                // Populate the edit form
                $('#editPlanId').val(plan.id);
                $('#editPlanName').val(plan.name);
                $('#editPlanPrice').val(plan.price);
                $('#editPlanDescription').val(plan.description);
                
                // Load inclusions
                editPlanInclusions = plan.inclusions ? plan.inclusions : [];
                updateEditInclusionsList('#editInclusionsList', editPlanInclusions);
              } else {
                console.error('Error:', result.message || 'Unknown error');
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: result.message || 'Failed to load subscription plan details'
                });
                $('#editSubscriptionPlanModal').modal('hide');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#editSubscriptionPlanModal').modal('hide');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#editSubscriptionPlanModal').modal('hide');
            
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'An error occurred while loading subscription plan details. Please try again.'
            });
          }
        });
      });

      // Delete subscription plan
      $(document).on('click', '.delete-plan', function(e) {
        e.preventDefault();
        var planId = $(this).data('id');
        var planName = $(this).closest('tr').find('td:first').text();
        
        // Confirm deletion
        Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            // Make AJAX call to delete subscription plan
            $.ajax({
              url: '../admin/actions/admin_actions.php',
              type: 'POST',
              data: {
                action: 'delete_subscription_plan',
                id: planId
              },
              success: function(response) {
                try {
                  // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
                  var result = response;
                  if (result.success) {
                    Swal.fire({
                      icon: 'success',
                      title: 'Deleted!',
                      text: result.message,
                      showConfirmButton: false,
                      timer: 1500
                    });
                    
                    // Reload the page to reflect changes
                    setTimeout(function() {
                      location.reload();
                    }, 1500);
                  } else {
                    Swal.fire({
                      icon: 'error',
                      title: 'Error!',
                      text: result.message
                    });
                  }
                } catch (e) {
                  console.error('Error parsing response:', e);
                  console.log('Raw response:', response);
                  
                  Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An unexpected error occurred. Please try again.'
                  });
                }
              },
              error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.log('Response:', xhr.responseText);
                
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: 'An error occurred while deleting the subscription plan. Please try again.'
                });
              }
            });
          }
        });
      });
      
      // View subscription plan
      $(document).on('click', '.view-plan', function(e) {
        e.preventDefault();
        var planId = $(this).data('id');
        
        // Show loading state
        $('#viewPlanName').html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Loading...');
        $('#viewPlanPrice').text('');
        $('#viewPlanDescription').text('');
        $('#viewPlanInclusions').empty();
        
        $('#viewSubscriptionPlanModal').modal('show');
        
        // Fetch subscription plan details from server
        $.ajax({
          url: '../admin/actions/admin_actions.php',
          type: 'POST',
          data: {
            action: 'get_subscription_plan',
            id: planId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.plan) {
                var plan = result.plan;
                
                $('#viewPlanName').text(plan.name);
                $('#viewPlanPrice').text('$' + parseFloat(plan.price).toFixed(2));
                $('#viewPlanDescription').text(plan.description || 'N/A');
                
                // Add inclusions to the view modal
                const inclusionsList = $('#viewPlanInclusions');
                if (plan.inclusions && plan.inclusions.length > 0) {
                  plan.inclusions.forEach(inclusion => {
                    const listItem = `<li class="list-group-item">${inclusion}</li>`;
                    inclusionsList.append(listItem);
                  });
                } else {
                  inclusionsList.append('<li class="list-group-item">No inclusions added</li>');
                }
              } else {
                $('#viewPlanName').text('Error loading subscription plan');
                console.error('Error:', result.message || 'Unknown error');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#viewPlanName').text('Error loading subscription plan');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#viewPlanName').text('Error loading subscription plan');
          }
        });
      });

      // Update subscription plan
      $('#updateSubscriptionPlan').on('click', function() {
        console.log('Update subscription plan button clicked');
        
        // Get form data
        var planId = $('#editPlanId').val();
        var planName = $('#editPlanName').val();
        var planPrice = $('#editPlanPrice').val();
        var planDescription = $('#editPlanDescription').val();
        
        console.log('Form data:', {
          id: planId,
          name: planName,
          price: planPrice,
          description: planDescription,
          inclusions: editPlanInclusions
        });
        
        // Form validation
        if (!planName || !planPrice) {
          console.log('Validation failed: Plan name and price are required');
          alert('Please enter plan name and price');
          return;
        }
        
        // Disable button and show loading state
        var updateBtn = $(this);
        var originalText = updateBtn.html();
        updateBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Updating...').prop('disabled', true);
        
        console.log('Making AJAX request to update subscription plan');
        
        // Make AJAX call to update subscription plan
        $.ajax({
          url: '../admin/actions/admin_actions.php',
          type: 'POST',
          data: {
            action: 'update_subscription_plan',
            id: planId,
            name: planName,
            price: planPrice,
            description: planDescription,
            inclusions: editPlanInclusions
          },
          success: function(response) {
            console.log('AJAX success:', response);
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              console.log('Parsed response:', result);
              if (result.success) {
                // Show success message
                Swal.fire({
                  icon: 'success',
                  title: 'Success!',
                  text: result.message,
                  showConfirmButton: false,
                  timer: 1500
                });
                
                // Reset form and close modal
                $('#editSubscriptionPlanForm')[0].reset();
                editPlanInclusions = [];
                updateEditInclusionsList('#editInclusionsList', editPlanInclusions);
                $('#editSubscriptionPlanModal').modal('hide');
                
                // Reload the page to show the updated subscription plan
                setTimeout(function() {
                  location.reload();
                }, 1500);
              } else {
                // Show error message
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: result.message
                });
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'An unexpected error occurred. Please try again.'
              });
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('XHR object:', xhr);
            console.log('Status:', status);
            console.log('Response text:', xhr.responseText);
            
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'An error occurred while updating the subscription plan. Please try again.'
            });
          },
          complete: function() {
            // Re-enable button
            updateBtn.html(originalText).prop('disabled', false);
            console.log('AJAX request completed');
          }
        });
      });
    });
  </script>
</body>

</html>