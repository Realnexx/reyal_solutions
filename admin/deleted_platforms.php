<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Deleted Platforms</title>
  <?php 
include('components/links.php'); 
require_once '../core/auth/auth.php';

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
    
    /* Style for action dropdown buttons */
    .dropdown-toggle {
      transition: all 0.2s ease-in-out;
    }
    
    .dropdown-toggle:hover {
      transform: scale(1.05);
    }
    
    .btn-outline-primary {
      border-color: #435ebe;
      color: #435ebe;
    }
    
    .btn-outline-primary:hover {
      background-color: #435ebe;
      color: white;
      border-color: #435ebe;
    }
    
    .btn-outline-secondary {
      border-color: #6c757d;
      color: #6c757d;
    }
    
    .btn-outline-secondary:hover {
      background-color: #6c757d;
      color: white;
      border-color: #6c757d;
    }
    
    /* Fix dropdown z-index issue */
    .dropdown-menu {
      z-index: 10000 !important;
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
    
    /* Make table responsive on small screens */
    @media (max-width: 768px) {
      #deletedPlatformsTable {
        font-size: 0.85em;
      }
      #deletedPlatformsTable th,
      #deletedPlatformsTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Stack table on small screens */
      #deletedPlatformsTable,
      #deletedPlatformsTable thead,
      #deletedPlatformsTable tbody,
      #deletedPlatformsTable th,
      #deletedPlatformsTable td,
      #deletedPlatformsTable tr {
        display: block;
      }
      
      /* Hide table headers (but not display: none;, for accessibility) */
      #deletedPlatformsTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #deletedPlatformsTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #deletedPlatformsTable tr:last-child {
        margin-bottom: 0;
      }
      
      #deletedPlatformsTable td {
        /* Behave like a "row" */
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #deletedPlatformsTable td:last-child {
        border-bottom: none;
      }
      
      #deletedPlatformsTable td:before {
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
      #deletedPlatformsTable td:nth-child(6) {
        padding-left: 12px !important;
      }
      
      #deletedPlatformsTable td:nth-child(6):before {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      #deletedPlatformsTable {
        font-size: 0.75em;
      }
      #deletedPlatformsTable th,
      #deletedPlatformsTable td {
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
                    <h3 class="card-title mb-0">Deleted Platforms</h3>
                    <p class="text-muted mb-0">Manage soft-deleted platforms</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <a href="platforms.php" class="btn btn-secondary">
                      <i class="ti ti-arrow-left me-1"></i> Back to Platforms
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Deleted Platforms Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="deletedPlatformsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>Platform Name</th>
                        <th>Status</th>
                        <th>Commission Rate</th>
                        <th>Rules & Notes</th>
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
  </div>

  <?php include('components/scripts.php'); ?>
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      // Initialize DataTable with server-side processing for deleted platforms
      var table = $('#deletedPlatformsTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/deleted_platform_datatable.php",
          "type": "POST"
        },
        "columns": [
          { "data": 0, "render": function(data, type, row) { return type === 'display' ? $("<div>").html(data).text() : data; } }, // Platform Name
          { "data": 1 }, // Status
          { "data": 2 }, // Commission Rate
          { "data": 3, "render": function(data, type, row) { return type === 'display' ? $("<div>").html(data).text() : data; } }, // Rules & Notes
          { "data": 4 }, // Deleted Date
          { "data": 5, "orderable": false } // Actions
        ],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[4, "desc"]], // Order by deleted date (most recent first)
        "createdRow": function(row, data, dataIndex) {
          // Add data-label attributes for responsive design
          $(row).find('td').each(function(index) {
            let header = $('#deletedPlatformsTable thead th').eq(index).text();
            $(this).attr('data-label', header);
          });
        }
      });

      // Restore platform
      $(document).on('click', '.restore-platform', function(e) {
        e.preventDefault();
        var platformId = $(this).data('id');
        var platformName = $(this).closest('tr').find('td:first').text();
        
        // Confirm restoration
        Swal.fire({
          title: 'Are you sure?',
          text: "You want to restore the platform: " + platformName,
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, restore it!'
        }).then((result) => {
          if (result.isConfirmed) {
            // Make AJAX call to restore platform
            $.ajax({
              url: 'actions/platform_actions.php',
              type: 'POST',
              data: {
                action: 'restore_platform',
                id: platformId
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
                  text: 'An error occurred while restoring the platform. Please try again.'
                });
              }
            });
          }
        });
      });

      // Hard delete platform (permanent delete)
      $(document).on('click', '.hard-delete-platform', function(e) {
        e.preventDefault();
        var platformId = $(this).data('id');
        var platformName = $(this).closest('tr').find('td:first').text();
        
        // Confirm permanent deletion
        Swal.fire({
          title: 'Are you absolutely sure?',
          text: "You won't be able to revert this! This will permanently delete the platform: " + platformName,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Yes, delete permanently!',
          showLoaderOnConfirm: true,
          preConfirm: () => {
            return $.ajax({
              url: 'actions/platform_actions.php',
              type: 'POST',
              data: {
                action: 'hard_delete_platform',
                id: platformId
              }
            }).then(response => {
              if (!response.success) {
                throw new Error(response.message || 'Failed to permanently delete platform');
              }
              return response;
            }).catch(error => {
              throw new Error(error.statusText || 'An error occurred during deletion');
            });
          }
        }).then((result) => {
          if (result.isConfirmed) {
            if (result.value.success) {
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: result.value.message,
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
                text: result.value.message || 'Failed to permanently delete platform'
              });
            }
          }
        });
      });
    });
  </script>
  
</body>

</html>