<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Deleted Subscription Plans</title>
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
      #deletedPlansTable {
        font-size: 0.85em;
      }
      #deletedPlansTable th,
      #deletedPlansTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Stack table on small screens */
      #deletedPlansTable,
      #deletedPlansTable thead,
      #deletedPlansTable tbody,
      #deletedPlansTable th,
      #deletedPlansTable td,
      #deletedPlansTable tr {
        display: block;
      }
      
      /* Hide table headers (but not display: none;, for accessibility) */
      #deletedPlansTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #deletedPlansTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #deletedPlansTable tr:last-child {
        margin-bottom: 0;
      }
      
      #deletedPlansTable td {
        /* Behave like a "row" */
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #deletedPlansTable td:last-child {
        border-bottom: none;
      }
      
      #deletedPlansTable td:before {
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
      #deletedPlansTable td:nth-child(6) {
        padding-left: 12px !important;
      }
      
      #deletedPlansTable td:nth-child(6):before {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      #deletedPlansTable {
        font-size: 0.75em;
      }
      #deletedPlansTable th,
      #deletedPlansTable td {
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
      color: #28a745;
      font-weight: bold;
      margin-right: 0.5rem;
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
                    <h3 class="card-title mb-0">💳 Deleted Subscription Plans</h3>
                    <p class="text-muted mb-0">Manage deleted subscription plans</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <a href="subscription-plans.php" class="btn btn-secondary">
                      <i class="ti ti-arrow-left me-1"></i> Back to Plans
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Deleted Subscription Plans Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <div class="table-responsive-sm">
                    <table id="deletedPlansTable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                        <tr>
                          <th>Plan Name</th>
                          <th>Price</th>
                          <th>Description</th>
                          <th>Inclusions</th>
                          <th>Deleted Date</th>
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
      
      <!-- View Deleted Plan Modal -->
      <div class="modal fade" id="viewDeletedPlanModal" tabindex="-1" aria-labelledby="viewDeletedPlanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title text-white" id="viewDeletedPlanModalLabel">
                <i class="ti ti-building me-2"></i>Deleted Plan Details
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
                      <h4 class="mb-1" id="viewDeletedPlanName">-</h4>
                      <div class="d-flex align-items-center">
                        <span class="text-muted fs-4" id="viewDeletedPlanPrice">-</span>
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
                      <p class="mb-0" id="viewDeletedPlanDescription">-</p>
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
                      <ul class="list-group list-group-flush" id="viewDeletedPlanInclusions">
                        <!-- Inclusions will be added here dynamically -->
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="row mt-3">
                <div class="col-md-6">
                  <div class="card">
                    <div class="card-body">
                      <div class="d-flex align-items-center mb-2">
                        <i class="ti ti-calendar me-2 text-primary"></i>
                        <h6 class="card-title mb-0">Created Date</h6>
                      </div>
                      <p class="mb-0" id="viewDeletedPlanCreatedDate">-</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="card">
                    <div class="card-body">
                      <div class="d-flex align-items-center mb-2">
                        <i class="ti ti-trash me-2 text-danger"></i>
                        <h6 class="card-title mb-0">Deleted Date</h6>
                      </div>
                      <p class="mb-0 text-danger" id="viewDeletedPlanDeletedDate">-</p>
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
          var table = $('#deletedPlansTable').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
              "url": "actions/deleted_subscription_plans_datatable.php",
              "type": "POST"
            },
            "columns": [
              { "data": 0, "name": "name", "render": function(data, type, row) { return type === 'display' ? $("<div>").html(data).text() : data; } }, // Plan Name
              { "data": 1, "name": "price" }, // Price
              { "data": 2, "name": "description", "render": function(data, type, row) { return type === 'display' ? $("<div>").html(data).text() : data; } }, // Description
              { "data": 3, "name": "inclusions" }, // Inclusions
              { "data": 4, "name": "deleted_at" }, // Deleted Date
              { "data": 5, "name": "actions", "orderable": false } // Actions
            ],
            "pageLength": 25,
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
            "order": [[4, "desc"]], // Order by deleted date (descending)
            "createdRow": function(row, data, dataIndex) {
              // Add data-label attributes for responsive design
              $(row).find('td').each(function(index) {
                let header = $('#deletedPlansTable thead th').eq(index).text();
                $(this).attr('data-label', header);
              });
            }
          });

          // View deleted plan
          $(document).on('click', '.view-deleted-plan', function(e) {
            e.preventDefault();
            var planId = $(this).data('id');
            
            // Show loading state
            $('#viewDeletedPlanName').html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Loading...');
            $('#viewDeletedPlanPrice').text('');
            $('#viewDeletedPlanDescription').text('');
            $('#viewDeletedPlanInclusions').empty();
            $('#viewDeletedPlanCreatedDate').text('');
            $('#viewDeletedPlanDeletedDate').text('');
            
            $('#viewDeletedPlanModal').modal('show');
            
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
                    
                    $('#viewDeletedPlanName').text(plan.name);
                    $('#viewDeletedPlanPrice').text('$' + parseFloat(plan.price).toFixed(2));
                    $('#viewDeletedPlanDescription').text(plan.description || 'N/A');
                    
                    // Add inclusions to the view modal
                    const inclusionsList = $('#viewDeletedPlanInclusions');
                    if (plan.inclusions && plan.inclusions.length > 0) {
                      plan.inclusions.forEach(inclusion => {
                        const listItem = `<li class="list-group-item">${inclusion}</li>`;
                        inclusionsList.append(listItem);
                      });
                    } else {
                      inclusionsList.append('<li class="list-group-item">No inclusions added</li>');
                    }
                    
                    // Set dates
                    $('#viewDeletedPlanCreatedDate').text(new Date(plan.created_at).toLocaleDateString());
                    $('#viewDeletedPlanDeletedDate').text(new Date(plan.deleted_at).toLocaleDateString());
                  } else {
                    $('#viewDeletedPlanName').text('Error loading subscription plan');
                    console.error('Error:', result.message || 'Unknown error');
                  }
                } catch (e) {
                  console.error('Error parsing response:', e);
                  console.log('Raw response:', response);
                  $('#viewDeletedPlanName').text('Error loading subscription plan');
                }
              },
              error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.log('Response:', xhr.responseText);
                $('#viewDeletedPlanName').text('Error loading subscription plan');
              }
            });
          });

          // Restore plan
          $(document).on('click', '.restore-plan', function(e) {
            e.preventDefault();
            var planId = $(this).data('id');
            var planName = $(this).closest('tr').find('td:first').text();
            
            // Confirm restoration
            Swal.fire({
              title: 'Are you sure?',
              text: "You want to restore this plan!",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#3085d6',
              cancelButtonColor: '#d33',
              confirmButtonText: 'Yes, restore it!'
            }).then((result) => {
              if (result.isConfirmed) {
                // Make AJAX call to restore subscription plan
                $.ajax({
                  url: '../admin/actions/admin_actions.php',
                  type: 'POST',
                  data: {
                    action: 'restore_subscription_plan',
                    id: planId
                  },
                  success: function(response) {
                    try {
                      // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
                      var result = response;
                      if (result.success) {
                        Swal.fire({
                          icon: 'success',
                          title: 'Restored!',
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
                      text: 'An error occurred while restoring the subscription plan. Please try again.'
                    });
                  }
                });
              }
            });
          });
          
          // Delete permanently
          $(document).on('click', '.delete-permanently', function(e) {
            e.preventDefault();
            var planId = $(this).data('id');
            var planName = $(this).closest('tr').find('td:first').text();
            
            // Confirm permanent deletion
            Swal.fire({
              title: 'Are you absolutely sure?',
              text: "This action cannot be undone! This will permanently delete the plan.",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#3085d6',
              confirmButtonText: 'Yes, delete permanently!'
            }).then((result) => {
              if (result.isConfirmed) {
                // Make AJAX call to permanently delete subscription plan
                $.ajax({
                  url: '../admin/actions/admin_actions.php',
                  type: 'POST',
                  data: {
                    action: 'hard_delete_subscription_plan',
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
                      text: 'An error occurred while permanently deleting the subscription plan. Please try again.'
                    });
                  }
                });
              }
            });
          });
        });
      </script>
</body>

</html>