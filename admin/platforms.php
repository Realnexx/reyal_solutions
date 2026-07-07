<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Platforms</title>
  <?php 
include('components/links.php'); 
require_once '../core/auth/auth.php';
require_once '../models/platform_model.php';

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
      #platformsTable {
        font-size: 0.85em;
      }
      #platformsTable th,
      #platformsTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Stack table on small screens */
      #platformsTable,
      #platformsTable thead,
      #platformsTable tbody,
      #platformsTable th,
      #platformsTable td,
      #platformsTable tr {
        display: block;
      }
      
      /* Hide table headers (but not display: none;, for accessibility) */
      #platformsTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #platformsTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #platformsTable tr:last-child {
        margin-bottom: 0;
      }
      
      #platformsTable td {
        /* Behave like a "row" */
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #platformsTable td:last-child {
        border-bottom: none;
      }
      
      #platformsTable td:before {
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
      #platformsTable td:nth-child(6) {
        padding-left: 12px !important;
      }
      
      #platformsTable td:nth-child(6):before {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      #platformsTable {
        font-size: 0.75em;
      }
      #platformsTable th,
      #platformsTable td {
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
                    <h3 class="card-title mb-0">🛒 Platforms</h3>
                    <p class="text-muted mb-0">Manage affiliate platforms</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <a href="deleted_platforms.php" class="btn btn-warning">
                      <i class="ti ti-trash me-1"></i> Deleted Platforms
                    </a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPlatformModal">
                      <i class="ti ti-plus me-1"></i> Add Platform
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Platforms Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="platformsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>Platform Name</th>
                        <th>Status</th>
                        <th>Commission Rate</th>
                        <th>Rules & Notes</th>
                        <th>Created Date</th>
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
      
      <!-- Footer -->
      <?php include 'components/footer.php'; ?>
    </div>
  </div>

  <!-- platform modal -->
    <?php include('modals/platform_modals.php'); ?>
 

  <?php include('components/scripts.php'); ?>
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      // Initialize DataTable with server-side processing
      var table = $('#platformsTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/platform_datatable.php",
          "type": "POST"
        },
        "columns": [
          { "data": 0, "name": "name" }, // Platform Name
          { "data": 1, "name": "status" }, // Status
          { "data": 2, "name": "commission_rate" }, // Commission Rate
          { "data": 3, "name": "rules_notes" }, // Rules & Notes
          { "data": 4, "name": "created_at" }, // Created Date
          { "data": 5, "name": "actions", "orderable": false } // Actions
        ],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, "asc"]],
        "createdRow": function(row, data, dataIndex) {
          // Add data-label attributes for responsive design
          $(row).find('td').each(function(index) {
            let header = $('#platformsTable thead th').eq(index).text();
            $(this).attr('data-label', header);
          });
        }
      });

      // Add platform button
      $('#savePlatform').on('click', function() {
        console.log('Save platform button clicked');
        
        // Get form data
        var platformName = $('#platformName').val();
        var platformStatus = $('#platformStatus').val();
        var commissionRate = $('#commissionRate').val();
        var platformRulesNotes = $('#platformRulesNotes').val();
        
        console.log('Form data:', {
          name: platformName,
          status: platformStatus,
          rate: commissionRate,
          notes: platformRulesNotes
        });
        
        // Form validation
        if (!platformName) {
          console.log('Validation failed: Platform name is required');
          alert('Please enter platform name');
          return;
        }
        
        // Disable button and show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
        
        console.log('Making AJAX request to create platform');
        
        // Make AJAX call to save platform
        $.ajax({
          url: '../admin/actions/platform_actions.php',
          type: 'POST',
          data: {
            action: 'create_platform',
            name: platformName,
            status: platformStatus,
            commission_rate: commissionRate,
            rules_notes: platformRulesNotes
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
                $('#addPlatformForm')[0].reset();
                $('#addPlatformModal').modal('hide');
                
                // Reload the page to show the new platform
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
              text: 'An error occurred while saving the platform. Please try again.'
            });
          },
          complete: function() {
            // Re-enable button
            saveBtn.html(originalText).prop('disabled', false);
            console.log('AJAX request completed');
          }
        });
      });

      // Edit platform
      $(document).on('click', '.edit-platform', function(e) {
        e.preventDefault();
        var platformId = $(this).data('id');
        
        // Show loading state
        $('#editPlatformName').val('Loading...');
        $('#editPlatformStatus').val('');
        $('#editCommissionRate').val('');
        $('#editPlatformRulesNotes').val('');
        
        $('#editPlatformModal').modal('show');
        
        // Fetch platform details from server
        $.ajax({
          url: '../admin/actions/platform_actions.php',
          type: 'POST',
          data: {
            action: 'get_platform',
            id: platformId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.platform) {
                var platform = result.platform;
                
                // Populate the edit form
                $('#editPlatformId').val(platform.id);
                $('#editPlatformName').val(platform.name);
                $('#editPlatformStatus').val(platform.status);
                $('#editCommissionRate').val(platform.commission_rate);
                $('#editPlatformRulesNotes').val(platform.rules_notes);
              } else {
                console.error('Error:', result.message || 'Unknown error');
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: result.message || 'Failed to load platform details'
                });
                $('#editPlatformModal').modal('hide');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#editPlatformModal').modal('hide');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#editPlatformModal').modal('hide');
            
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'An error occurred while loading platform details. Please try again.'
            });
          }
        });
      });

      // Delete platform
      $(document).on('click', '.delete-platform', function(e) {
        e.preventDefault();
        var platformId = $(this).data('id');
        var platformName = $(this).closest('tr').find('td:first').text();
        
        // Debugging line
        console.log('Attempting to delete platform with ID: ' + platformId + ' and name: ' + platformName);
        
        // Confirm deletion
        Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this! Platform: " + platformName,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            // Make AJAX call to delete platform
            $.ajax({
              url: '../admin/actions/platform_actions.php',
              type: 'POST',
              data: {
                action: 'delete_platform',
                id: platformId
              },
              success: function(response) {
                // Debugging line to see the response
                console.log('Delete platform response:', response);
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
                
                // Debugging line to see the error response details
                console.log('Full XHR object:', xhr);
                console.log('Status:', status);
                console.log('Error:', error);
                
                // Try to parse the error response
                try {
                  var errorResponse = JSON.parse(xhr.responseText);
                  if (errorResponse.message) {
                    Swal.fire({
                      icon: 'error',
                      title: 'Error!',
                      text: errorResponse.message
                    });
                  } else {
                    Swal.fire({
                      icon: 'error',
                      title: 'Error!',
                      text: 'An error occurred while deleting the platform. Please try again.'
                    });
                  }
                } catch (e) {
                  // If response is not JSON, show general error
                  Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while deleting the platform. Please try again.'
                  });
                }
              }
            });
          }
        });
      });
      
      // View platform
      $(document).on('click', '.view-platform', function(e) {
        e.preventDefault();
        var platformId = $(this).data('id');
        
        // Show loading state
        $('#viewPlatformName').html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Loading...');
        $('#viewPlatformStatus').text('');
        $('#viewPlatformStatusDetail').text('');
        $('#viewCommissionRate').text('');
        $('#viewCommissionRateDetail').text('');
        $('#viewPlatformRulesNotes').text('');
        $('#viewCreatedDate').text('');
        $('#viewUpdatedDate').text('');
        
        $('#viewPlatformModal').modal('show');
        
        // Fetch platform details from server
        $.ajax({
          url: '../admin/actions/platform_actions.php',
          type: 'POST',
          data: {
            action: 'get_platform',
            id: platformId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.platform) {
                var platform = result.platform;
                
                $('#viewPlatformName').text(platform.name);
                $('#viewPlatformStatus').text(platform.status);
                $('#viewPlatformStatusDetail').text(platform.status);
                $('#viewCommissionRate').text(platform.commission_rate + '%');
                $('#viewCommissionRateDetail').text(platform.commission_rate + '%');
                $('#viewPlatformRulesNotes').text(platform.rules_notes || 'N/A');
                $('#viewCreatedDate').text(new Date(platform.created_at).toLocaleDateString());
                $('#viewUpdatedDate').text(new Date(platform.updated_at).toLocaleDateString());
                
                // Set status badge color based on status
                var statusBadge = $('#viewPlatformStatus');
                var statusDetail = $('#viewPlatformStatusDetail');
                statusBadge.removeClass('text-success text-warning text-danger text-muted');
                statusDetail.removeClass('text-success text-warning text-danger text-muted');
                if (platform.status.toLowerCase() === 'connected') {
                  statusBadge.addClass('text-success');
                  statusDetail.addClass('text-success');
                } else {
                  statusBadge.addClass('text-warning');
                  statusDetail.addClass('text-warning');
                }
              } else {
                $('#viewPlatformName').text('Error loading platform');
                console.error('Error:', result.message || 'Unknown error');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#viewPlatformName').text('Error loading platform');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#viewPlatformName').text('Error loading platform');
          }
        });
      });

      // Update platform
      $('#updatePlatform').on('click', function() {
        console.log('Update platform button clicked');
        
        // Get form data
        var platformId = $('#editPlatformId').val();
        var platformName = $('#editPlatformName').val();
        var platformStatus = $('#editPlatformStatus').val();
        var commissionRate = $('#editCommissionRate').val();
        var platformRulesNotes = $('#editPlatformRulesNotes').val();
        
        console.log('Form data:', {
          id: platformId,
          name: platformName,
          status: platformStatus,
          rate: commissionRate,
          notes: platformRulesNotes
        });
        
        // Form validation
        if (!platformName) {
          console.log('Validation failed: Platform name is required');
          alert('Please enter platform name');
          return;
        }
        
        // Disable button and show loading state
        var updateBtn = $(this);
        var originalText = updateBtn.html();
        updateBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Updating...').prop('disabled', true);
        
        console.log('Making AJAX request to update platform');
        
        // Make AJAX call to update platform
        $.ajax({
          url: '../admin/actions/platform_actions.php',
          type: 'POST',
          data: {
            action: 'update_platform',
            id: platformId,
            name: platformName,
            status: platformStatus,
            commission_rate: commissionRate,
            rules_notes: platformRulesNotes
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
                $('#editPlatformForm')[0].reset();
                $('#editPlatformModal').modal('hide');
                
                // Reload the page to show the updated platform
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
              text: 'An error occurred while updating the platform. Please try again.'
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