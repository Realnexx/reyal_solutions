<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Deleted Accomplishments</title>
  <?php 
include('components/links.php'); 
require_once '../core/auth/auth.php';
require_once '../core/helpers/functions.php';
require_once '../models/accomplishment_model.php';
require_once '../models/project_model.php';

// Check if user is logged in
requireLogin();

// Ensure the user has permission to view this page
if (!hasPermission('accomplishments.view_deleted')) {
    header("Location: restricted.php");
    exit;
}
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
    .status-badge {
      font-size: 0.75rem;
      padding: 0.5em 0.75em;
    }
    
    /* Fix dropdown z-index issue */
    .dropdown-menu {
      z-index: 99999 !important;
    }
    .card-body {
      overflow: visible;
    }
    .dataTables_wrapper {
      overflow: visible;
      z-index: 1;
    }
    .table-responsive {
      overflow: visible;
    }
    
    @media (max-width: 768px) {
      #deletedAccomplishmentsTable {
        font-size: 0.85em;
      }
      #deletedAccomplishmentsTable th,
      #deletedAccomplishmentsTable td {
        padding: 0.5rem 0.25rem;
      }
      
      #deletedAccomplishmentsTable,
      #deletedAccomplishmentsTable thead,
      #deletedAccomplishmentsTable tbody,
      #deletedAccomplishmentsTable th,
      #deletedAccomplishmentsTable td,
      #deletedAccomplishmentsTable tr {
        display: block;
      }
      
      #deletedAccomplishmentsTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #deletedAccomplishmentsTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #deletedAccomplishmentsTable td {
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #deletedAccomplishmentsTable td:last-child {
        border-bottom: none;
      }
      
      #deletedAccomplishmentsTable td:before {
        position: absolute;
        left: 12px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        content: attr(data-label);
        font-weight: bold;
        color: #666;
      }
      
      #deletedAccomplishmentsTable td:nth-child(5) {
        padding-left: 12px !important;
      }
      
      #deletedAccomplishmentsTable td:nth-child(5):before {
        display: none;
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
                    <h3 class="card-title mb-0">Deleted Accomplishments</h3>
                    <p class="text-muted mb-0">Manage deleted accomplishment reports</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <a href="accomplishments.php" class="btn btn-primary">
                      <i class="ti ti-arrow-left me-1"></i> Back to Reports
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Deleted Accomplishments Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="deletedAccomplishmentsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>Date</th>
                        <th>Project</th>
                        <th>Description</th>
                        <th>Solution</th>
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

  <?php include('components/scripts.php'); ?>
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      // Suppress alert and use console for errors
      $.fn.dataTable.ext.errMode = 'none';

      // Initialize DataTable with server-side processing for deleted accomplishments
      var table = $('#deletedAccomplishmentsTable').on('error.dt', function(e, settings, techNote, message) {
          console.error('DataTables Error:', message);
          console.log('Server Response:', settings.jqXHR.responseText);
      }).DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/deleted_accomplishment_datatable.php",
          "type": "POST"
        },
        "columns": [
          { "data": 0 }, // Date
          { "data": 1 }, // Project
          { "data": 2 }, // Description
          { "data": 3 }, // Solution
          { "data": 4 }, // Status
          { "data": 5, "orderable": false } // Actions
        ],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[4, "desc"]], // Order by deleted date
        "createdRow": function(row, data, dataIndex) {
          $(row).find('td').each(function(index) {
            let header = $('#deletedAccomplishmentsTable thead th').eq(index).text();
            $(this).attr('data-label', header);
          });
        }
      });

      // Restore accomplishment
      $(document).on('click', '.restore-accomplishment', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        
        Swal.fire({
          title: 'Restore report?',
          text: "This will move the report back to the active list.",
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Yes, restore it!'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: 'actions/accomplishment_actions.php',
              type: 'POST',
              data: { action: 'restore_accomplishment', id: id },
              success: function(response) {
                if (response.success) {
                  Swal.fire('Restored!', response.message, 'success');
                  table.ajax.reload();
                }
              }
            });
          }
        });
      });

      // Hard delete accomplishment
      $(document).on('click', '.hard-delete-accomplishment', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        
        Swal.fire({
          title: 'Delete permanently?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          confirmButtonText: 'Yes, delete forever!'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: 'actions/accomplishment_actions.php',
              type: 'POST',
              data: { action: 'hard_delete_accomplishment', id: id },
              success: function(response) {
                if (response.success) {
                  Swal.fire('Deleted!', response.message, 'success');
                  table.ajax.reload();
                } else {
                  Swal.fire('Error!', response.message, 'error');
                }
              }
            });
          }
        });
      });
    });
  </script>
</body>
</html>
