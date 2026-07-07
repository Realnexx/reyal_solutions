<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Categories</title>
  <?php 
include('components/links.php'); 
require_once '../core/auth/auth.php';

// Check if user is logged in
requireLogin();

// Ensure the user has permission to view this page
if (!hasPermission('categories.view')) {
    header("Location: restricted.php");
    exit;
}

require_once '../models/category_model.php';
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
      #categoriesTable {
        font-size: 0.85em;
      }
      #categoriesTable th,
      #categoriesTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Stack table on small screens */
      #categoriesTable,
      #categoriesTable thead,
      #categoriesTable tbody,
      #categoriesTable th,
      #categoriesTable td,
      #categoriesTable tr {
        display: block;
      }
      
      /* Hide table headers (but not display: none;, for accessibility) */
      #categoriesTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #categoriesTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #categoriesTable tr:last-child {
        margin-bottom: 0;
      }
      
      #categoriesTable td {
        /* Behave like a "row" */
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #categoriesTable td:last-child {
        border-bottom: none;
      }
      
      #categoriesTable td:before {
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
      #categoriesTable td:nth-child(5) {
        padding-left: 12px !important;
      }
      
      #categoriesTable td:nth-child(5):before {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      #categoriesTable {
        font-size: 0.75em;
      }
      #categoriesTable th,
      #categoriesTable td {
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
                    <h3 class="card-title mb-0">Categories</h3>
                    <p class="text-muted mb-0">Manage content categories</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <?php if (hasPermission('categories.print')): ?>
                    <a href="print_categories.php" target="_blank" class="btn btn-outline-primary">
                      <i class="ti ti-printer me-1"></i> Print Report
                    </a>
                    <?php endif; ?>
                    
                    <?php if (hasPermission('categories.view_deleted')): ?>
                    <a href="deleted_categories.php" class="btn btn-warning">
                      <i class="ti ti-trash me-1"></i> Deleted Categories
                    </a>
                    <?php endif; ?>
                    
                    <?php if (hasPermission('categories.create')): ?>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                      <i class="ti ti-plus me-1"></i> Add Category
                    </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Categories Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="categoriesTable" class="table table-hover align-middle table-modern" style="width:100%">
                    <thead>
                      <tr>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Created Date</th>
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

  <!-- Add Category Modal -->
  <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addCategoryForm">
            <div class="mb-3">
              <label for="categoryName" class="form-label">Category Name *</label>
              <input type="text" class="form-control" id="categoryName" name="name" required>
            </div>
            <div class="mb-3">
              <label for="categoryDescription" class="form-label">Description</label>
              <textarea class="form-control" id="categoryDescription" name="description" rows="3"></textarea>
            </div>
            <div class="mb-3">
              <label for="categoryStatus" class="form-label">Status</label>
              <select class="form-select" id="categoryStatus" name="status">
                <option value="active" selected>Active</option>
                <option value="inactive">Inactive</option>
                <option value="pending">Pending</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="saveCategory">Save Category</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Category Modal -->
  <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editCategoryForm">
            <input type="hidden" id="editCategoryId">
            <div class="mb-3">
              <label for="editCategoryName" class="form-label">Category Name *</label>
              <input type="text" class="form-control" id="editCategoryName" name="name" required>
            </div>
            <div class="mb-3">
              <label for="editCategoryDescription" class="form-label">Description</label>
              <textarea class="form-control" id="editCategoryDescription" name="description" rows="3"></textarea>
            </div>
            <div class="mb-3">
              <label for="editCategoryStatus" class="form-label">Status</label>
              <select class="form-select" id="editCategoryStatus" name="status">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="pending">Pending</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="updateCategory">Update Category</button>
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
      var table = $('#categoriesTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/category_datatable.php",
          "type": "POST"
        },
        "columns": [
          { "data": 0, "render": function(data, type, row) { return type === 'display' ? $('<div>').html(data).text() : data; } }, // Category Name
          { "data": 1, "render": function(data, type, row) { return type === 'display' ? $('<div>').html(data).text() : data; } }, // Description
          { "data": 2 }, // Created Date
          { "data": 3 }, // Status
          { "data": 4, "orderable": false } // Actions
        ],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, "asc"]],
        "createdRow": function(row, data, dataIndex) {
          // Add data-label attributes for responsive design
          $(row).find('td').each(function(index) {
            let header = $('#categoriesTable thead th').eq(index).text();
            $(this).attr('data-label', header);
          });
        }
      });

      // Add category button
      $('#saveCategory').on('click', function() {
        console.log('Save category button clicked');
        
        // Get form data
        var categoryName = $('#categoryName').val();
        var categoryDescription = $('#categoryDescription').val();
        var categoryStatus = $('#categoryStatus').val();
        
        console.log('Form data:', {
          name: categoryName,
          description: categoryDescription,
          status: categoryStatus
        });
        
        // Form validation
        if (!categoryName) {
          console.log('Validation failed: Category name is required');
          alert('Please enter category name');
          return;
        }
        
        // Disable button and show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
        
        console.log('Making AJAX request to create category');
        
        // Make AJAX call to save category
        $.ajax({
          url: 'actions/category_actions.php',
          type: 'POST',
          data: {
            action: 'create_category',
            name: categoryName,
            description: categoryDescription,
            status: categoryStatus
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
                $('#addCategoryForm')[0].reset();
                $('#addCategoryModal').modal('hide');
                
                // Reload the page to show the new category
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
              text: 'An error occurred while saving the category. Please try again.'
            });
          },
          complete: function() {
            // Re-enable button
            saveBtn.html(originalText).prop('disabled', false);
            console.log('AJAX request completed');
          }
        });
      });

      // Edit category
      $(document).on('click', '.edit-category', function(e) {
        e.preventDefault();
        var categoryId = $(this).data('id');
        
        // Show loading state
        $('#editCategoryName').val('Loading...');
        $('#editCategoryDescription').val('');
        $('#editCategoryStatus').val('active');
        
        $('#editCategoryModal').modal('show');
        
        // Fetch category details from server
        $.ajax({
          url: 'actions/category_actions.php',
          type: 'POST',
          data: {
            action: 'get_category',
            id: categoryId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.category) {
                var category = result.category;
                
                // Populate the edit form
                $('#editCategoryId').val(category.id);
                $('#editCategoryName').val(category.name);
                $('#editCategoryDescription').val(category.description);
                $('#editCategoryStatus').val(category.status);
              } else {
                console.error('Error:', result.message || 'Unknown error');
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: result.message || 'Failed to load category details'
                });
                $('#editCategoryModal').modal('hide');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#editCategoryModal').modal('hide');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#editCategoryModal').modal('hide');
            
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'An error occurred while loading category details. Please try again.'
            });
          }
        });
      });

      // Update category
      $('#updateCategory').on('click', function() {
        console.log('Update category button clicked');
        
        // Get form data
        var categoryId = $('#editCategoryId').val();
        var categoryName = $('#editCategoryName').val();
        var categoryDescription = $('#editCategoryDescription').val();
        var categoryStatus = $('#editCategoryStatus').val();
        
        console.log('Form data:', {
          id: categoryId,
          name: categoryName,
          description: categoryDescription,
          status: categoryStatus
        });
        
        // Form validation
        if (!categoryId) {
          console.log('Validation failed: Category ID is required');
          alert('Category ID is required');
          return;
        }
        
        if (!categoryName) {
          console.log('Validation failed: Category name is required');
          alert('Please enter category name');
          return;
        }
        
        // Disable button and show loading state
        var updateBtn = $(this);
        var originalText = updateBtn.html();
        updateBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Updating...').prop('disabled', true);
        
        console.log('Making AJAX request to update category');
        
        // Make AJAX call to update category
        $.ajax({
          url: 'actions/category_actions.php',
          type: 'POST',
          data: {
            action: 'update_category',
            id: categoryId,
            name: categoryName,
            description: categoryDescription,
            status: categoryStatus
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
                $('#editCategoryForm')[0].reset();
                $('#editCategoryModal').modal('hide');
                
                // Reload the page to show the updated category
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
              text: 'An error occurred while updating the category. Please try again.'
            });
          },
          complete: function() {
            // Re-enable button
            updateBtn.html(originalText).prop('disabled', false);
            console.log('AJAX request completed');
          }
        });
      });

      // Delete category
      $(document).on('click', '.delete-category', function(e) {
        e.preventDefault();
        var categoryId = $(this).data('id');
        var categoryName = $(this).closest('tr').find('td:first').text();
        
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
            // Make AJAX call to delete category
            $.ajax({
              url: 'actions/category_actions.php',
              type: 'POST',
              data: {
                action: 'delete_category',
                id: categoryId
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
                  text: 'An error occurred while deleting the category. Please try again.'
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