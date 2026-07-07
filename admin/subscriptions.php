<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Subscriptions</title>
  <?php 
include('components/links.php'); 
require_once '../core/auth/auth.php';
require_once '../models/subscription_plan_model.php';
require_once '../models/user_subscription_model.php';


// Check if user is logged in
requireLogin();

// Get all users for user selection
$users = getAllUsers();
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
      #subscriptionsTable {
        font-size: 0.85em;
      }
      #subscriptionsTable th,
      #subscriptionsTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Stack table on small screens */
      #subscriptionsTable,
      #subscriptionsTable thead,
      #subscriptionsTable tbody,
      #subscriptionsTable th,
      #subscriptionsTable td,
      #subscriptionsTable tr {
        display: block;
      }
      
      /* Hide table headers (but not display: none;, for accessibility) */
      #subscriptionsTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #subscriptionsTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #subscriptionsTable tr:last-child {
        margin-bottom: 0;
      }
      
      #subscriptionsTable td {
        /* Behave like a "row" */
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #subscriptionsTable td:last-child {
        border-bottom: none;
      }
      
      #subscriptionsTable td:before {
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
      #subscriptionsTable td:nth-child(6) {
        padding-left: 12px !important;
      }
      
      #subscriptionsTable td:nth-child(6):before {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      #subscriptionsTable {
        font-size: 0.75em;
      }
      #subscriptionsTable th,
      #subscriptionsTable td {
        padding: 0.25rem;
      }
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
                    <h3 class="card-title mb-0">💳 Subscriptions</h3>
                    <p class="text-muted mb-0">Manage active subscriptions</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <a href="deleted-subscriptions.php" class="btn btn-outline-secondary">
                      <i class="ti ti-trash me-1"></i> View Deleted
                    </a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubscriptionModal">
                      <i class="ti ti-plus me-1"></i> Add Subscription
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Subscriptions Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <div class="table-responsive-sm">
                    <table id="subscriptionsTable" class="table table-hover align-middle table-modern" style="width:100%">
                      <thead>
                        <tr>
                          <th>Customer</th>
                          <th>Plan</th>
                          <th>Start Date</th>
                          <th>End Date</th>
                          <th>Status</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <!-- Data will be loaded via AJAX -->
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

  <!-- Add Subscription Modal -->
  <div class="modal fade" id="addSubscriptionModal" tabindex="-1" aria-labelledby="addSubscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addSubscriptionModalLabel">Add New Subscription</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addSubscriptionForm">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="customerName" class="form-label">Customer Name</label>
                  <input type="text" class="form-control" id="customerName" name="customerName" list="customers" required>
                  <input type="hidden" id="customerId" name="customerId" value="">
                  <datalist id="customers">
                    <?php foreach($users as $user): ?>
                    <option data-user-id="<?php echo $user['id']; ?>" value="<?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>">
                    <?php endforeach; ?>
                  </datalist>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="subscriptionPlan" class="form-label">Subscription Plan</label>
                  <select class="form-select" id="subscriptionPlan" name="subscriptionPlan" required>
                    <option value="">Select a plan</option>
                    <?php
                    $plans = getAllSubscriptionPlans();
                    foreach($plans as $plan):
                    ?>
                    <option value="<?php echo $plan['id']; ?>"><?php echo htmlspecialchars($plan['name']); ?> - $<?php echo number_format($plan['price'], 2); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="startDate" class="form-label">Start Date</label>
                  <input type="date" class="form-control" id="startDate" name="startDate" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="endDate" class="form-label">End Date</label>
                  <input type="date" class="form-control" id="endDate" name="endDate" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="mb-3">
                  <label for="subscriptionStatus" class="form-label">Status</label>
                  <select class="form-control" id="subscriptionStatus" name="subscriptionStatus" required>
                    <option value="active" selected >Active</option>
                    <option value="pending">Pending</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="expired">Expired</option>
                  </select>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="saveSubscription">Save Subscription</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Subscription Modal -->
  <div class="modal fade" id="editSubscriptionModal" tabindex="-1" aria-labelledby="editSubscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title text-white" id="editSubscriptionModalLabel">
            <i class="ti ti-building me-2"></i>Edit Subscription
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editSubscriptionForm">
            <input type="hidden" id="editSubscriptionId" name="editSubscriptionId">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="editCustomerName" class="form-label">Customer Name</label>
                  <input type="text" class="form-control" id="editCustomerName" name="editCustomerName" list="customers" required>
                  <input type="hidden" id="editCustomerId" name="editCustomerId" value="">
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="editSubscriptionPlan" class="form-label">Subscription Plan</label>
                  <select class="form-control" id="editSubscriptionPlan" name="editSubscriptionPlan" required>
                    <option value="">Select a plan</option>
                    <?php
                    foreach($plans as $plan):
                    ?>
                    <option value="<?php echo $plan['id']; ?>"><?php echo htmlspecialchars($plan['name']); ?> - $<?php echo number_format($plan['price'], 2); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="editStartDate" class="form-label">Start Date</label>
                  <input type="date" class="form-control" id="editStartDate" name="editStartDate" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="editEndDate" class="form-label">End Date</label>
                  <input type="date" class="form-control" id="editEndDate" name="editEndDate" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="mb-3">
                  <label for="editSubscriptionStatus" class="form-label">Status</label>
                  <select class="form-control" id="editSubscriptionStatus" name="editSubscriptionStatus" required>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="expired">Expired</option>
                  </select>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="updateSubscription">Update Subscription</button>
        </div>
      </div>
    </div>
  </div>

  <!-- View Subscription Modal -->
  <div class="modal fade" id="viewSubscriptionModal" tabindex="-1" aria-labelledby="viewSubscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title text-white" id="viewSubscriptionModalLabel">
            <i class="ti ti-building me-2"></i>Subscription Details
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
                  <h4 class="mb-1" id="viewCustomerName">-</h4>
                  <div class="d-flex align-items-center">
                    <span class="text-muted fs-4" id="viewPlanName">-</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-calendar me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Start Date</h6>
                  </div>
                  <p class="mb-0" id="viewStartDate">-</p>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-calendar-x me-2 text-primary"></i>
                    <h6 class="card-title mb-0">End Date</h6>
                  </div>
                  <p class="mb-0" id="viewEndDate">-</p>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-info-circle me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Status</h6>
                  </div>
                  <p class="mb-0" id="viewStatus">-</p>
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
      // Initialize DataTable with server-side processing
      var table = $('#subscriptionsTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/subscription_datatable.php",
          "type": "POST"
        },
        "columns": [
          { "data": 0, "name": "customer_name", "render": function(data, type, row) { return type === 'display' ? $("<div>").html(data).text() : data; } }, // Customer
          { "data": 1, "name": "plan_name" }, // Plan
          { "data": 2, "name": "start_date" }, // Start Date
          { "data": 3, "name": "end_date" }, // End Date
          { "data": 4, "name": "status" }, // Status
          { "data": 5, "name": "actions", "orderable": false } // Actions
        ],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, "asc"]],
        "createdRow": function(row, data, dataIndex) {
          // Add data-label attributes for responsive design
          $(row).find('td').each(function(index) {
            let header = $('#subscriptionsTable thead th').eq(index).text();
            $(this).attr('data-label', header);
          });
        }
      });

      // Add subscription button
      // Handle customer selection from datalist
      $('#customerName').on('input', function() {
        var selectedName = $(this).val();
        var customerId = '';
        
        // Find matching customer in datalist
        $('#customers option').each(function() {
          if ($(this).val() === selectedName) {
            customerId = $(this).data('user-id');
            return false; // Break the loop
          }
        });
        
        // Set the hidden customer ID field
        $('#customerId').val(customerId);
        
        // If no match found, clear the customer ID
        if (!customerId) {
          $('#customerId').val('');
        }
      });
      
      // Handle customer selection from datalist for edit form
      $('#editCustomerName').on('input', function() {
        var selectedName = $(this).val();
        var customerId = '';
        
        // Find matching customer in datalist
        $('#customers option').each(function() {
          if ($(this).val() === selectedName) {
            customerId = $(this).data('user-id');
            return false; // Break the loop
          }
        });
        
        // Set the hidden customer ID field
        $('#editCustomerId').val(customerId);
        
        // If no match found, clear the customer ID
        if (!customerId) {
          $('#editCustomerId').val('');
        }
      });
      
      $('#saveSubscription').on('click', function() {
        console.log('Save subscription button clicked');
        
        // Get form data
        var customerName = $('#customerName').val();
        var customerId = $('#customerId').val();
        var subscriptionPlan = $('#subscriptionPlan').val();
        var startDate = $('#startDate').val();
        var endDate = $('#endDate').val();
        var subscriptionStatus = $('#subscriptionStatus').val();
        
        console.log('Form data:', {
          customer: customerName,
          customerId: customerId,
          plan: subscriptionPlan,
          start: startDate,
          end: endDate,
          status: subscriptionStatus
        });
        
        // Form validation - ensure a valid customer is selected
        if (!customerId || !customerName || !subscriptionPlan || !startDate || !endDate) {
          console.log('Validation failed: Required fields are missing or invalid customer');
          if (!customerId) {
            Swal.fire({
              icon: 'error',
              title: 'Invalid Customer',
              text: 'Please select a valid customer from the list',
              showConfirmButton: true
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Missing Fields',
              text: 'Please fill in all required fields',
              showConfirmButton: true
            });
          }
          return;
        }
        
        // Disable button and show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
        
        console.log('Making AJAX request to create subscription');
        
        // Make AJAX call to save subscription
        $.ajax({
          url: '../admin/actions/subscription_actions.php',
          type: 'POST',
          data: {
            action: 'create_subscription',
            customer_name: customerName,
            customer_id: customerId, // Send the actual customer ID
            plan_id: subscriptionPlan,
            start_date: startDate,
            end_date: endDate,
            status: subscriptionStatus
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
                $('#addSubscriptionForm')[0].reset();
                $('#addSubscriptionModal').modal('hide');
                
                // Reload the page to show the new subscription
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
              text: 'An error occurred while saving the subscription. Please try again.'
            });
          },
          complete: function() {
            // Re-enable button
            saveBtn.html(originalText).prop('disabled', false);
            console.log('AJAX request completed');
          }
        });
      });

      // Edit subscription
      $(document).on('click', '.edit-subscription', function(e) {
        e.preventDefault();
        var subscriptionId = $(this).data('id');
        
        // Show loading state
        $('#editCustomerName').val('Loading...');
        $('#editSubscriptionPlan').val('');
        $('#editStartDate').val('');
        $('#editEndDate').val('');
        $('#editSubscriptionStatus').val('');
        
        $('#editSubscriptionModal').modal('show');
        
        // Fetch subscription details from server
        $.ajax({
          url: '../admin/actions/subscription_actions.php',
          type: 'POST',
          data: {
            action: 'get_subscription',
            id: subscriptionId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.subscription) {
                var subscription = result.subscription;
                
                // Populate the edit form
                $('#editSubscriptionId').val(subscription.id);
                $('#editCustomerName').val(subscription.customer_name);
                // Set the customer ID for the edit form
                var customerId = '';
                $('#customers option').each(function() {
                  if ($(this).val() === subscription.customer_name) {
                    customerId = $(this).data('user-id');
                    return false;
                  }
                });
                $('#editCustomerId').val(customerId);
                
                $('#editSubscriptionPlan').val(subscription.plan_id);
                $('#editStartDate').val(subscription.start_date);
                $('#editEndDate').val(subscription.end_date);
                $('#editSubscriptionStatus').val(subscription.status);
              } else {
                console.error('Error:', result.message || 'Unknown error');
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: result.message || 'Failed to load subscription details'
                });
                $('#editSubscriptionModal').modal('hide');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#editSubscriptionModal').modal('hide');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#editSubscriptionModal').modal('hide');
            
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'An error occurred while loading subscription details. Please try again.'
            });
          }
        });
      });

      // Delete subscription (soft delete)
      $(document).on('click', '.delete-subscription', function(e) {
        e.preventDefault();
        var subscriptionId = $(this).data('id');
        var customerName = $(this).closest('tr').find('td:first').text();
        
        // Confirm deletion
        Swal.fire({
          title: 'Are you sure?',
          text: "The subscription will be moved to deleted subscriptions and can be restored later!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, soft delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            // Make AJAX call to soft delete subscription
            $.ajax({
              url: '../admin/actions/subscription_actions.php',
              type: 'POST',
              data: {
                action: 'delete_subscription',
                id: subscriptionId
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
                  text: 'An error occurred while deleting the subscription. Please try again.'
                });
              }
            });
          }
        });
      });
      
      // View subscription
      $(document).on('click', '.view-subscription', function(e) {
        e.preventDefault();
        var subscriptionId = $(this).data('id');
        
        // Show loading state
        $('#viewCustomerName').html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Loading...');
        $('#viewPlanName').text('');
        $('#viewStartDate').text('');
        $('#viewEndDate').text('');
        $('#viewStatus').text('');
        
        $('#viewSubscriptionModal').modal('show');
        
        // Fetch subscription details from server
        $.ajax({
          url: '../admin/actions/subscription_actions.php',
          type: 'POST',
          data: {
            action: 'get_subscription',
            id: subscriptionId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.subscription) {
                var subscription = result.subscription;
                
                $('#viewCustomerName').text(subscription.customer_name);
                $('#viewPlanName').text(subscription.plan_name + ' - $' + parseFloat(subscription.plan_price).toFixed(2));
                $('#viewStartDate').text(subscription.start_date);
                $('#viewEndDate').text(subscription.end_date);
                $('#viewStatus').text(subscription.status);
                
                // Set status badge color based on status
                var statusBadge = $('#viewStatus');
                statusBadge.removeClass('text-success text-warning text-danger text-muted');
                if (subscription.status.toLowerCase() === 'active') {
                  statusBadge.addClass('text-success');
                } else if (subscription.status.toLowerCase() === 'pending') {
                  statusBadge.addClass('text-warning');
                } else if (subscription.status.toLowerCase() === 'cancelled' || subscription.status.toLowerCase() === 'expired') {
                  statusBadge.addClass('text-danger');
                } else {
                  statusBadge.addClass('text-muted');
                }
              } else {
                $('#viewCustomerName').text('Error loading subscription');
                console.error('Error:', result.message || 'Unknown error');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#viewCustomerName').text('Error loading subscription');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#viewCustomerName').text('Error loading subscription');
          }
        });
      });

      // Update subscription
      $('#updateSubscription').on('click', function() {
        console.log('Update subscription button clicked');
        
        // Get form data
        var subscriptionId = $('#editSubscriptionId').val();
        var customerName = $('#editCustomerName').val();
        var customerId = $('#editCustomerId').val();
        var subscriptionPlan = $('#editSubscriptionPlan').val();
        var startDate = $('#editStartDate').val();
        var endDate = $('#editEndDate').val();
        var subscriptionStatus = $('#editSubscriptionStatus').val();
        
        console.log('Form data:', {
          id: subscriptionId,
          customer: customerName,
          customerId: customerId,
          plan: subscriptionPlan,
          start: startDate,
          end: endDate,
          status: subscriptionStatus
        });
        
        // Form validation - ensure a valid customer is selected
        if (!customerId || !customerName || !subscriptionPlan || !startDate || !endDate) {
          console.log('Validation failed: Required fields are missing or invalid customer');
          if (!customerId) {
            Swal.fire({
              icon: 'error',
              title: 'Invalid Customer',
              text: 'Please select a valid customer from the list',
              showConfirmButton: true
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Missing Fields',
              text: 'Please fill in all required fields',
              showConfirmButton: true
            });
          }
          return;
        }
        
        // Disable button and show loading state
        var updateBtn = $(this);
        var originalText = updateBtn.html();
        updateBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Updating...').prop('disabled', true);
        
        console.log('Making AJAX request to update subscription');
        
        // Make AJAX call to update subscription
        $.ajax({
          url: '../admin/actions/subscription_actions.php',
          type: 'POST',
          data: {
            action: 'update_subscription',
            id: subscriptionId,
            customer_name: customerName,  
            customer_id: customerId, // Send the actual customer ID
            plan_id: subscriptionPlan,
            start_date: startDate,
            end_date: endDate,
            status: subscriptionStatus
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
                $('#editSubscriptionForm')[0].reset();
                $('#editSubscriptionModal').modal('hide');
                
                // Reload the page to show the updated subscription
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
              text: 'An error occurred while updating the subscription. Please try again.'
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