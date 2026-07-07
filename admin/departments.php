<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Departments</title>
  <?php 
include('components/links.php'); 
//require_once '../core/config/database.php';
require_once '../core/auth/auth.php';

// Check if user is logged in
requireLogin();

// Get users for department head selection
require_once '../models/department_model.php';
$users = getAllUsersForDepartmentHead();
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
    
    /* Make table responsive on small screens */
    @media (max-width: 768px) {
      #departmentsTable {
        font-size: 0.85em;
      }
      #departmentsTable th,
      #departmentsTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Stack table on small screens */
      #departmentsTable,
      #departmentsTable thead,
      #departmentsTable tbody,
      #departmentsTable th,
      #departmentsTable td,
      #departmentsTable tr {
        display: block;
      }
      
      /* Hide table headers (but not display: none;, for accessibility) */
      #departmentsTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #departmentsTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #departmentsTable tr:last-child {
        margin-bottom: 0;
      }
      
      #departmentsTable td {
        /* Behave like a "row" */
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #departmentsTable td:last-child {
        border-bottom: none;
      }
      
      #departmentsTable td:before {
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
      #departmentsTable td:nth-child(6) {
        padding-left: 12px !important;
      }
      
      #departmentsTable td:nth-child(6):before {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      #departmentsTable {
        font-size: 0.75em;
      }
      #departmentsTable th,
      #departmentsTable td {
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
                    <h3 class="card-title mb-0">Departments</h3>
                    <p class="text-muted mb-0">Manage organizational departments</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <a href="deleted_departments.php" class="btn btn-warning">
                      <i class="ti ti-trash me-1"></i> Deleted Departments
                    </a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
                      <i class="ti ti-plus me-1"></i> Add Department
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Departments Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <div class="table-responsive-sm">
                    <table id="departmentsTable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                        <tr>
                          <th>Department Name</th>
                          <th>Description</th>
                          <th>Head</th>
                          <th>Employee Count</th>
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
    </div>
  </div>

  <!-- deparment modal -->
    <?php include('modals/department_modals.php'); ?>
 

  <?php include('components/scripts.php'); ?>
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      // Initialize DataTable with server-side processing
      var table = $('#departmentsTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/department_datatable.php",
          "type": "POST"
        },
        "columns": [
          { "data": 0, "render": function(data, type, row) { return type === 'display' ? $('<textarea />').html(data).text() : data; } }, // Department Name
          { "data": 1, "render": function(data, type, row) { return type === 'display' ? $('<textarea />').html(data).text() : data; } }, // Description
          { "data": 2 }, // Head
          { "data": 3 }, // Employee Count
          { "data": 4 }, // Status
          { "data": 5, "orderable": false } // Actions
        ],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, "asc"]],
        "createdRow": function(row, data, dataIndex) {
          // Add data-label attributes for responsive design
          $(row).find('td').each(function(index) {
            let header = $('#departmentsTable thead th').eq(index).text();
            $(this).attr('data-label', header);
          });
        }
      });

      // Add department button
      $('#saveDepartment').on('click', function() {
        console.log('Save department button clicked');
        
        // Get form data
        var departmentName = $('#departmentName').val();
        var departmentHead = $('#departmentHead').val();
        var departmentDescription = $('#departmentDescription').val();
        var employeeCount = $('#employeeCount').val() || 0;
        var departmentStatus = $('#departmentStatus').val();
        
        console.log('Form data:', {
          name: departmentName,
          head: departmentHead,
          description: departmentDescription,
          count: employeeCount,
          status: departmentStatus
        });
        
        // Form validation
        if (!departmentName) {
          console.log('Validation failed: Department name is required');
          alert('Please enter department name');
          return;
        }
        
        // Disable button and show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
        
        console.log('Making AJAX request to create department');
        
        // Make AJAX call to save department
        $.ajax({
          url: '../admin/actions/admin_actions.php',
          type: 'POST',
          data: {
            action: 'create_department',
            name: departmentName,
            description: departmentDescription,
            head_user_id: departmentHead,
            employee_count: employeeCount,
            status: departmentStatus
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
                $('#addDepartmentForm')[0].reset();
                $('#addDepartmentModal').modal('hide');
                
                // Reload the page to show the new department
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
              text: 'An error occurred while saving the department. Please try again.'
            });
          },
          complete: function() {
            // Re-enable button
            saveBtn.html(originalText).prop('disabled', false);
            console.log('AJAX request completed');
          }
        });
      });

      // Edit department
      $(document).on('click', '.edit-department', function(e) {
        e.preventDefault();
        var departmentId = $(this).data('id');
        
        // Show loading state
        $('#editDepartmentName').val('Loading...');
        $('#editDepartmentHead').val('');
        $('#editDepartmentDescription').val('');
        $('#editEmployeeCount').val('');
        $('#editDepartmentStatus').val('active');
        
        $('#editDepartmentModal').modal('show');
        
        // Fetch department details from server
        $.ajax({
          url: '../admin/actions/admin_actions.php',
          type: 'POST',
          data: {
            action: 'get_department',
            id: departmentId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.department) {
                var dept = result.department;
                
                // Populate the edit form
                $('#editDepartmentId').val(dept.id);
                $('#editDepartmentName').val(dept.name);
                $('#editDepartmentDescription').val(dept.description);
                $('#editEmployeeCount').val(dept.employee_count);
                $('#editDepartmentStatus').val(dept.status);
                
                // Set department head
                if (dept.head_user_id) {
                  $('#editDepartmentHead').val(dept.head_user_id);
                } else {
                  $('#editDepartmentHead').val('');
                }
              } else {
                console.error('Error:', result.message || 'Unknown error');
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: result.message || 'Failed to load department details'
                });
                $('#editDepartmentModal').modal('hide');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#editDepartmentModal').modal('hide');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#editDepartmentModal').modal('hide');
            
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'An error occurred while loading department details. Please try again.'
            });
          }
        });
      });

      // Delete department
      $('.delete-department').on('click', function() {
        var departmentId = $(this).data('id');
        // In a real application, you would make an AJAX call to delete the department
        if (confirm('Are you sure you want to delete this department?')) {
          console.log('Deleting department:', departmentId);
          alert('Department deleted successfully!');
          // In a real app, you would remove the row from the table after successful deletion
        }
      });
      
      // View department
      $(document).on('click', '.view-department', function(e) {
        e.preventDefault();
        var departmentId = $(this).data('id');
        
        // Show loading state
        $('#viewDepartmentName').html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Loading...');
        $('#viewDepartmentHead').text('');
        $('#viewDepartmentDescription').text('');
        $('#viewEmployeeCount').text('');
        $('#viewEmployeeCountDetail').text('');
        $('#viewDepartmentStatus').text('');
        $('#viewCreatedDate').text('');
        $('#viewUpdatedDate').text('');
        
        $('#viewDepartmentModal').modal('show');
        
        // Fetch department details from server
        $.ajax({
          url: '../admin/actions/admin_actions.php',
          type: 'POST',
          data: {
            action: 'get_department',
            id: departmentId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.department) {
                var dept = result.department;
                
                // Format department head name
                var headName = 'N/A';
                if (dept.first_name && dept.last_name) {
                  headName = dept.first_name + ' ' + dept.last_name;
                } else if (dept.username) {
                  headName = dept.username;
                }
                
                $('#viewDepartmentName').text(dept.name);
                $('#viewDepartmentHead').text(headName);
                $('#viewDepartmentDescription').text(dept.description);
                $('#viewEmployeeCount').text(dept.employee_count);
                $('#viewEmployeeCountDetail').text(dept.employee_count + ' employees');
                $('#viewDepartmentStatus').text(dept.status);
                $('#viewCreatedDate').text(new Date(dept.created_at).toLocaleDateString());
                $('#viewUpdatedDate').text(new Date(dept.updated_at).toLocaleDateString());
                
                // Set status badge color based on status
                var statusBadge = $('#viewDepartmentStatus');
                statusBadge.removeClass('text-success text-warning text-danger text-muted');
                if (dept.status.toLowerCase() === 'active') {
                  statusBadge.addClass('text-success');
                } else if (dept.status.toLowerCase() === 'pending') {
                  statusBadge.addClass('text-warning');
                } else {
                  statusBadge.addClass('text-danger');
                }
              } else {
                $('#viewDepartmentName').text('Error loading department');
                console.error('Error:', result.message || 'Unknown error');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#viewDepartmentName').text('Error loading department');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#viewDepartmentName').text('Error loading department');
          }
        });
      });

      // Update department
      $('#updateDepartment').on('click', function() {
        console.log('Update department button clicked');
        
        // Get form data
        var departmentId = $('#editDepartmentId').val();
        var departmentName = $('#editDepartmentName').val();
        var departmentHead = $('#editDepartmentHead').val();
        var departmentDescription = $('#editDepartmentDescription').val();
        var employeeCount = $('#editEmployeeCount').val() || 0;
        var departmentStatus = $('#editDepartmentStatus').val();
        
        console.log('Form data:', {
          id: departmentId,
          name: departmentName,
          head: departmentHead,
          description: departmentDescription,
          count: employeeCount,
          status: departmentStatus
        });
        
        // Form validation
        if (!departmentName) {
          console.log('Validation failed: Department name is required');
          alert('Please enter department name');
          return;
        }
        
        // Disable button and show loading state
        var updateBtn = $(this);
        var originalText = updateBtn.html();
        updateBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Updating...').prop('disabled', true);
        
        console.log('Making AJAX request to update department');
        
        // Make AJAX call to update department
        $.ajax({
          url: '../admin/actions/admin_actions.php',
          type: 'POST',
          data: {
            action: 'update_department',
            id: departmentId,
            name: departmentName,
            description: departmentDescription,
            head_user_id: departmentHead,
            employee_count: employeeCount,
            status: departmentStatus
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
                $('#editDepartmentForm')[0].reset();
                $('#editDepartmentModal').modal('hide');
                
                // Reload the page to show the updated department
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
              text: 'An error occurred while updating the department. Please try again.'
            });
          },
          complete: function() {
            // Re-enable button
            updateBtn.html(originalText).prop('disabled', false);
            console.log('AJAX request completed');
          }
        });
      });

      // Delete department
      $(document).on('click', '.delete-department', function(e) {
        e.preventDefault();
        var departmentId = $(this).data('id');
        var departmentName = $(this).closest('tr').find('td:first').text();
        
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
            // Make AJAX call to delete department
            $.ajax({
              url: '../admin/actions/admin_actions.php',
              type: 'POST',
              data: {
                action: 'delete_department',
                id: departmentId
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
                  text: 'An error occurred while deleting the department. Please try again.'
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