<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Pages</title>
<?php 
include('components/links.php'); 
require_once '../models/pages_model.php';
require_once '../core/auth/auth.php';
require_once '../core/helpers/functions.php';

// Check if user is logged in
requireLogin();

// Check if user has permission to view pages
if (!hasPermission('pages.view')) {
    header("Location: index.php");
    exit();
}

// Get users for page author selection
$users = getAllUsersForPageAuthor();
?>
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
      #pagesTable {
        font-size: 0.85em;
      }
      #pagesTable th,
      #pagesTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Stack table on small screens */
      #pagesTable,
      #pagesTable thead,
      #pagesTable tbody,
      #pagesTable th,
      #pagesTable td,
      #pagesTable tr {
        display: block;
      }
      
      /* Hide table headers (but not display: none;, for accessibility) */
      #pagesTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #pagesTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #pagesTable tr:last-child {
        margin-bottom: 0;
      }
      
      #pagesTable td {
        /* Behave like a "row" */
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #pagesTable td:last-child {
        border-bottom: none;
      }
      
      #pagesTable td:before {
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
      #pagesTable td:nth-child(6) {
        padding-left: 12px !important;
      }
      
      #pagesTable td:nth-child(6):before {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      #pagesTable {
        font-size: 0.75em;
      }
      #pagesTable th,
      #pagesTable td {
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
                    <h3 class="card-title mb-0">Pages Management</h3>
                    <p class="text-muted mb-0">Manage your website pages and content</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <?php if (hasPermission('pages.view_deleted')): ?>
                    <a href="deleted_pages.php" class="btn btn-outline-secondary">
                      <i class="ti ti-trash me-1"></i> View Deleted Pages
                    </a>
                    <?php endif; ?>
                    <?php if (hasPermission('pages.print')): ?>
                    <a href="print_pages.php" target="_blank" class="btn btn-outline-primary">
                      <i class="ti ti-printer me-1"></i> Print
                    </a>
                    <?php endif; ?>
                    <?php if (hasPermission('pages.create')): ?>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPageModal">
                      <i class="ti ti-plus me-1"></i> Create New Page
                    </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Pages Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="pagesTable" class="table table-hover align-middle table-modern" style="width:100%">
                    <thead>
                      <tr>
                        <th>Page Name</th>
                        <th>Description</th>
                        <th>Author</th>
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
      
      <!-- Create Page Modal -->
      <div class="modal fade" id="createPageModal" tabindex="-1" aria-labelledby="createPageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createPageModalLabel">Create New Page</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form id="createPageForm">
                <div class="row">
                  <div class="col-md-12">
                    <div class="mb-3">
                      <label for="pageName" class="form-label">Page Name</label>
                      <input type="text" class="form-control" id="pageName" placeholder="Enter page name">
                    </div>
                    <div class="mb-3">
                      <label for="pageDescription" class="form-label">Description</label>
                      <textarea class="form-control" id="pageDescription" rows="4" placeholder="Enter page description"></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="pageAuthor" class="form-label">Author</label>
                      <select class="form-select" id="pageAuthor">
                        <option value="">Select author</option>
                        <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Status</label>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="pageStatus" id="statusActive" value="active" checked>
                        <label class="form-check-label" for="statusActive">Active</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="pageStatus" id="statusInactive" value="inactive">
                        <label class="form-check-label" for="statusInactive">Inactive</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="pageStatus" id="statusPending" value="pending">
                        <label class="form-check-label" for="statusPending">Pending</label>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="savePage">Create Page</button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Edit Page Modal -->
      <div class="modal fade" id="editPageModal" tabindex="-1" aria-labelledby="editPageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editPageModalLabel">Edit Page</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form id="editPageForm">
                <div class="row">
                  <div class="col-md-12">
                    <div class="mb-3">
                      <label for="editPageName" class="form-label">Page Name</label>
                      <input type="text" class="form-control" id="editPageName">
                    </div>
                    <div class="mb-3">
                      <label for="editPageDescription" class="form-label">Description</label>
                      <textarea class="form-control" id="editPageDescription" rows="4"></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="editPageAuthor" class="form-label">Author</label>
                      <select class="form-select" id="editPageAuthor">
                        <option value="">Select author</option>
                        <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Status</label>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="editPageStatus" id="editStatusActive" value="active">
                        <label class="form-check-label" for="editStatusActive">Active</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="editPageStatus" id="editStatusInactive" value="inactive">
                        <label class="form-check-label" for="editStatusInactive">Inactive</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="editPageStatus" id="editStatusPending" value="pending">
                        <label class="form-check-label" for="editStatusPending">Pending</label>
                      </div>
                    </div>
                    <input type="hidden" id="editPageId">
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success" id="updatePage">Update Page</button>
            </div>
          </div>
        </div>
      </div>
      
     <?php include('components/footer.php'); ?>
      </div>
    </div>
  </div>
 <?php include('components/scripts.php'); ?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
 <script>
   $(document).ready(function() {
     // Initialize DataTable with server-side processing
     var table = $('#pagesTable').DataTable({
       "processing": true,
       "serverSide": true,
       "ajax": {
         "url": "actions/pages_datatable.php",
         "type": "POST"
       },
       "columns": [
         { "data": 0, "render": function(data, type, row) { return type === 'display' ? $("<div>").html(data).text() : data; } }, // Page Name
         { "data": 1, "render": function(data, type, row) { return type === 'display' ? $("<div>").html(data).text() : data; } }, // Description
         { "data": 2 }, // Author
         { "data": 3 }, // Created Date
         { "data": 4 }, // Status
         { "data": 5, "orderable": false } // Actions
       ],
       "pageLength": 25,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[0, "asc"]],
       "createdRow": function(row, data, dataIndex) {
         // Add data-label attributes for responsive design
         $(row).find('td').each(function(index) {
           let header = $('#pagesTable thead th').eq(index).text();
           $(this).attr('data-label', header);
         });
       }
     });

     // Add page button
     $('#savePage').on('click', function() {
       console.log('Save page button clicked');
       
       // Get form data
       var pageName = $('#pageName').val();
       var pageDescription = $('#pageDescription').val();
       var pageAuthor = $('#pageAuthor').val();
       var pageStatus = $('input[name="pageStatus"]:checked').val();
       
       console.log('Form data:', {
         name: pageName,
         description: pageDescription,
         author: pageAuthor,
         status: pageStatus
       });
       
       // Form validation
       if (!pageName) {
         console.log('Validation failed: Page name is required');
         alert('Please enter page name');
         return;
       }
       
       // Disable button and show loading state
       var saveBtn = $(this);
       var originalText = saveBtn.html();
       saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
       
       console.log('Making AJAX request to create page');
       
       // Make AJAX call to save page
       $.ajax({
         url: 'actions/pages_actions.php',
         type: 'POST',
         data: {
           action: 'create_page',
           name: pageName,
           description: pageDescription,
           user_id: pageAuthor,
           status: pageStatus
         },
         success: function(response) {
           console.log('AJAX success:', response);
           
           // Check if response is already an object or a string
           var result = typeof response === 'string' ? JSON.parse(response) : response;
           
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
             $('#createPageForm')[0].reset();
             $('#createPageModal').modal('hide');
             
             // Reload the page to show the new page
             table.ajax.reload();
           } else {
             // Show error message
             Swal.fire({
               icon: 'error',
               title: 'Error!',
               text: result.message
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
             text: 'An error occurred while saving the page. Please try again.'
           });
         },
         complete: function() {
           // Re-enable button
           saveBtn.html(originalText).prop('disabled', false);
           console.log('AJAX request completed');
         }
       });
     });

     // Edit page
     $(document).on('click', '.edit-page', function(e) {
       e.preventDefault();
       var pageId = $(this).data('id');
       
       // Show loading state
       $('#editPageName').val('Loading...');
       $('#editPageDescription').val('');
       $('#editPageAuthor').val('');
       $('input[name="editPageStatus"]').prop('checked', false);
       
       $('#editPageModal').modal('show');
       
       // Fetch page details from server
       $.ajax({
         url: 'actions/pages_actions.php',
         type: 'POST',
         data: {
           action: 'get_page',
           id: pageId
         },
         success: function(response) {
           console.log('AJAX success:', response);
           
           // Check if response is already an object or a string
           var result = typeof response === 'string' ? JSON.parse(response) : response;
           
           console.log('Parsed response:', result);
           if (result.success && result.page) {
             var page = result.page;
             
             // Populate the edit form
             $('#editPageId').val(page.id);
             $('#editPageName').val(page.name);
             $('#editPageDescription').val(page.description);
             $('#editPageAuthor').val(page.user_id);
             $('input[name="editPageStatus"][value="' + page.status + '"]').prop('checked', true);
           } else {
             console.error('Error:', result.message || 'Unknown error');
             Swal.fire({
               icon: 'error',
               title: 'Error!',
               text: result.message || 'Failed to load page details'
             });
             $('#editPageModal').modal('hide');
           }
         },
         error: function(xhr, status, error) {
           console.error('AJAX Error:', error);
           console.log('Response:', xhr.responseText);
           $('#editPageModal').modal('hide');
           
           Swal.fire({
             icon: 'error',
             title: 'Error!',
             text: 'An error occurred while loading page details. Please try again.'
           });
         }
       });
     });

     // Update page
     $('#updatePage').on('click', function() {
       console.log('Update page button clicked');
       
       // Get form data
       var pageId = $('#editPageId').val();
       var pageName = $('#editPageName').val();
       var pageDescription = $('#editPageDescription').val();
       var pageAuthor = $('#editPageAuthor').val();
       var pageStatus = $('input[name="editPageStatus"]:checked').val();
       
       console.log('Form data:', {
         id: pageId,
         name: pageName,
         description: pageDescription,
         author: pageAuthor,
         status: pageStatus
       });
       
       // Form validation
       if (!pageId) {
         console.log('Validation failed: Page ID is required');
         alert('Page ID is required');
         return;
       }
       
       if (!pageName) {
         console.log('Validation failed: Page name is required');
         alert('Please enter page name');
         return;
       }
       
       // Disable button and show loading state
       var updateBtn = $(this);
       var originalText = updateBtn.html();
       updateBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Updating...').prop('disabled', true);
       
       console.log('Making AJAX request to update page');
       
       // Make AJAX call to update page
       $.ajax({
         url: 'actions/pages_actions.php',
         type: 'POST',
         data: {
           action: 'update_page',
           id: pageId,
           name: pageName,
           description: pageDescription,
           user_id: pageAuthor,
           status: pageStatus
         },
         success: function(response) {
           console.log('AJAX success:', response);
           
           // Check if response is already an object or a string
           var result = typeof response === 'string' ? JSON.parse(response) : response;
           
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
             $('#editPageForm')[0].reset();
             $('#editPageModal').modal('hide');
             
             // Reload the page to show the updated page
             table.ajax.reload();
           } else {
             // Show error message
             Swal.fire({
               icon: 'error',
               title: 'Error!',
               text: result.message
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
             text: 'An error occurred while updating the page. Please try again.'
           });
         },
         complete: function() {
           // Re-enable button
           updateBtn.html(originalText).prop('disabled', false);
           console.log('AJAX request completed');
         }
       });
     });

     // Delete page
     $(document).on('click', '.delete-page', function(e) {
       e.preventDefault();
       var pageId = $(this).data('id');
       var pageName = $(this).closest('tr').find('td:first').text();
       
       console.log('Delete page clicked:', { id: pageId, name: pageName });
       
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
           console.log('Confirming deletion for page:', { id: pageId, name: pageName });
           
           // Make AJAX call to delete page
           $.ajax({
             url: 'actions/pages_actions.php',
             type: 'POST',
             data: {
               action: 'delete_page',
               id: pageId
             },
             success: function(response) {
               console.log('Delete page response:', response);
               
               try {
                 // Check if response is a string and parse it, otherwise use as-is
                 var result = typeof response === 'string' ? JSON.parse(response) : response;
                 console.log('Parsed result:', result);
                 
                 if (result.success) {
                   Swal.fire({
                     icon: 'success',
                     title: 'Deleted!',
                     text: result.message || 'Page deleted successfully',
                     showConfirmButton: false,
                     timer: 1500
                   });
                   
                   // Reload the page to reflect changes
                   table.ajax.reload();
                 } else {
                   Swal.fire({
                     icon: 'error',
                     title: 'Error!',
                     text: result.message || 'Failed to delete page'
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
                 text: 'An error occurred while deleting the page. Please try again.'
               });
             }
           });
         } else {
           console.log('Page deletion cancelled for page:', { id: pageId, name: pageName });
         }
       });
     });
   });
 </script>
</body>

</html>