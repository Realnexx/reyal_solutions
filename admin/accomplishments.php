<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Accomplishment Reports</title>
  <?php
  include('components/links.php');
  require_once '../core/auth/auth.php';
  require_once '../core/helpers/functions.php';

  // Check if user is logged in
  requireLogin();

  // Ensure the user has permission to view this page
  if (!hasPermission('accomplishments.view')) {
    header("Location: restricted.php");
    exit;
  }

  require_once '../models/accomplishment_model.php';
  require_once '../models/project_model.php';
  $projects = getAllProjects();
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
      #accomplishmentsTable {
        font-size: 0.85em;
      }

      #accomplishmentsTable th,
      #accomplishmentsTable td {
        padding: 0.5rem 0.25rem;
      }

      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }

      #accomplishmentsTable,
      #accomplishmentsTable thead,
      #accomplishmentsTable tbody,
      #accomplishmentsTable th,
      #accomplishmentsTable td,
      #accomplishmentsTable tr {
        display: block;
      }

      #accomplishmentsTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }

      #accomplishmentsTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      }

      #accomplishmentsTable td {
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }

      #accomplishmentsTable td:last-child {
        border-bottom: none;
      }

      #accomplishmentsTable td:before {
        position: absolute;
        left: 12px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        content: attr(data-label);
        font-weight: bold;
        color: #666;
      }

      #accomplishmentsTable td:nth-child(5) {
        padding-left: 12px !important;
      }

      #accomplishmentsTable td:nth-child(5):before {
        display: none;
      }
    }

    /* Task Suggestions Styling */
    #taskSuggestions {
      background: #fff;
      border: 1px solid #dfe1e6;
      border-radius: 4px;
      max-height: 250px;
      overflow-y: auto;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      margin-top: 2px;
    }

    .suggestion-item {
      padding: 10px 15px;
      cursor: pointer;
      border-bottom: 1px solid #f0f0f0;
      transition: background 0.2s;
    }

    .suggestion-item:last-child {
      border-bottom: none;
    }

    .suggestion-item:hover {
      background-color: #f5f6f8;
    }

    .suggestion-item.bg-light {
      background-color: #f9fbfd !important;
      border-left: 4px solid #00abff;
    }

    .suggestion-item.bg-light:hover {
      background-color: #f0f7ff !important;
    }

    .suggestion-item.bg-light .task-title {
      color: #0085db;
    }

    .suggestion-item .task-title {
      font-weight: 600;
      color: #323338;
      display: block;
    }

    .suggestion-item .task-meta {
      font-size: 11px;
      color: #676879;
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 2px;
    }

    .task-date-badge {
      background: #e6e9ef;
      padding: 2px 6px;
      border-radius: 10px;
      font-weight: 500;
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
                    <h3 class="card-title mb-0">Accomplishment Reports</h3>
                    <p class="text-muted mb-0">Manage system accomplishment reports</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <?php if (hasPermission('accomplishments.print')): ?>
                      <a href="print_accomplishments.php" target="_blank" class="btn btn-outline-primary">
                        <i class="ti ti-printer me-1"></i> Print Report
                      </a>
                    <?php endif; ?>

                    <?php if (hasPermission('accomplishments.view_deleted')): ?>
                      <a href="deleted_accomplishments.php" class="btn btn-warning">
                        <i class="ti ti-trash me-1"></i> Deleted Reports
                      </a>
                    <?php endif; ?>

                    <?php if (hasPermission('accomplishments.create')): ?>
                      <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#manageSolutionsModal">
                        <i class="ti ti-settings me-1"></i> Manage Solutions
                      </button>
                      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAccomplishmentModal">
                        <i class="ti ti-plus me-1"></i> Add Report
                      </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Filters Section -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card mb-0">
              <div class="card-body py-3">
                <form id="filterForm" class="row g-3 align-items-end">
                  <div class="col-md-4">
                    <label for="filterProject" class="form-label">Project Filter</label>
                    <select class="form-select" id="filterProject" name="filterProject">
                      <option value="">All Projects</option>
                      <?php foreach ($projects as $project): ?>
                        <option value="<?php echo $project['id']; ?>"><?php echo htmlspecialchars($project['name']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label for="filterStartDate" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="filterStartDate" name="filterStartDate">
                  </div>
                  <div class="col-md-4">
                    <label for="filterEndDate" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="filterEndDate" name="filterEndDate">
                  </div>
                  <div class="col-12 mt-3 d-flex gap-2 justify-content-between">
                    <div>
                      <button type="button" class="btn btn-primary" id="applyFilters">
                        <i class="ti ti-filter me-1"></i> Filter
                      </button>
                      <button type="button" class="btn btn-outline-secondary" id="clearFilters">
                        Clear
                      </button>
                    </div>
                    <div>
                      <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                        data-bs-target="#manageHolidaysModal">
                        <i class="ti ti-calendar-event me-1"></i> Manage Holidays
                      </button>
                      <button type="button" class="btn btn-info text-white" id="viewSummaryBtn">
                        <i class="ti ti-chart-pie me-1"></i> View Summary
                      </button>
                      <button type="button" class="btn btn-success" id="viewReportBtn">
                        <i class="ti ti-file-report me-1"></i> View Report
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Accomplishments Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="accomplishmentsTable" class="table table-hover align-middle table-modern"
                    style="width:100%">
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

  <!-- Special Report View Modal -->
  <div class="modal fade" id="reportViewModal" tabindex="-1" aria-labelledby="reportViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="reportViewModalLabel">Accomplishment Report View</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="table-responsive">
            <!-- Custom CSS for the DTR-style table -->
            <style>
              .dtr-table {
                width: 100%;
                border-collapse: collapse;
                border: 2px solid #000;
              }

              .dtr-table th,
              .dtr-table td {
                border: 1px solid #000;
                padding: 5px 8px;
                vertical-align: top;
                color: #000;
              }

              .dtr-table th {
                background-color: #acc8eb;
                /* Light blue header */
                text-align: center;
                font-weight: bold;
              }

              .dtr-table .text-center {
                text-align: center;
              }

              .dtr-table .bg-weekend {
                background-color: #f6b297;
                /* Orange-ish for weekends */
                font-weight: bold;
                text-align: center;
                letter-spacing: 1px;
              }

              .dtr-table .bg-holiday {
                background-color: #ffe699;
                /* Yellow for holidays */
                font-weight: bold;
                text-align: center;
                letter-spacing: 1px;
              }

              .dtr-list {
                margin: 0;
                padding-left: 0;
                list-style-type: none;
                /* We will use explicit a. b. c. formatting from server */
              }

              .dtr-list li {
                margin-bottom: 4px;
              }
            </style>

            <div id="reportViewContent" class="w-100">
              <!-- Table will be injected here via AJAX -->
              <div class="text-center">
                <div class="spinner-border text-primary my-5" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-info text-white" id="createAiSummaryBtn">
            <i class="ti ti-sparkles me-1"></i> Create Summary
          </button>
          <button type="button" class="btn btn-primary" onclick="printReportModal()">Print Form</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Summary View Modal -->
  <div class="modal fade" id="summaryViewModal" tabindex="-1" aria-labelledby="summaryViewModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-info text-white">
          <h5 class="modal-title text-white" id="summaryViewModalLabel"><i class="ti ti-chart-pie me-1"></i>
            Accomplishment Summary</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4" id="summaryContent">
          <!-- Handled by JS -->
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Window</button>
          <button type="button" class="btn btn-primary" onclick="printAccomplishmentSummary()">
            <i class="ti ti-printer me-1"></i> Print Summary
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Manage Holidays Modal -->
  <div class="modal fade" id="manageHolidaysModal" tabindex="-1" aria-labelledby="manageHolidaysModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="manageHolidaysModalLabel">Manage Holidays</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <div class="col-md-5">
              <input type="date" class="form-control" id="newHolidayDate" placeholder="Holiday Date">
            </div>
            <div class="col-md-5">
              <input type="text" class="form-control" id="newHolidayName" placeholder="Holiday Name (e.g. Good Friday)">
            </div>
            <div class="col-md-2">
              <button type="button" class="btn btn-primary w-100" id="addHolidayBtn">Add</button>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="holidaysTable">
              <thead class="bg-light">
                <tr>
                  <th>Date</th>
                  <th>Holiday Name</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="holidaysList">
                <tr>
                  <td colspan="3" class="text-center">Loading...</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Accomplishment Modal -->
  <div class="modal fade" id="addAccomplishmentModal" tabindex="-1" aria-labelledby="addAccomplishmentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addAccomplishmentModalLabel">Add New Accomplishment Report</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addAccomplishmentForm">
            <div class="row">
              <div class="col-md-9 mb-3">
                <label for="accomplishmentTitle" class="form-label">Report Title *</label>
                <div class="position-relative">
                  <input type="text" class="form-control" id="accomplishmentTitle" name="title"
                    placeholder="Type to search tasks..." autocomplete="off" required>
                  <div id="taskSuggestions" class="position-absolute w-100" style="display: none; z-index: 1050;"></div>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <label for="accomplishmentDate" class="form-label">Report Date *</label>
                <input type="date" class="form-control" id="accomplishmentDate" name="report_date"
                  value="<?php echo date('Y-m-d'); ?>" required>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12 mb-3">
                <label for="accomplishmentProject" class="form-label">Linked Project</label>
                <select class="form-select" id="accomplishmentProject" name="project_id">
                  <option value="0">General / No Project</option>
                  <?php foreach ($projects as $project): ?>
                    <option value="<?php echo $project['id']; ?>"><?php echo htmlspecialchars($project['name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="mb-3">
              <label for="accomplishmentDescription" class="form-label">Description *</label>
              <textarea class="form-control" id="accomplishmentDescription" name="description" rows="3"
                required></textarea>
            </div>
            <div class="mb-3">
              <label for="accomplishmentSolution" class="form-label">Solution *</label>
              <textarea class="form-control" id="accomplishmentSolution" name="solution" rows="4" required></textarea>
            </div>
            <div class="mb-3">
              <label for="accomplishmentStatus" class="form-label">Status</label>
              <select class="form-select" id="accomplishmentStatus" name="status">
                <option value="Done" selected>Done (100%)</option>
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="25%">25% Complete</option>
                <option value="50%">50% Complete</option>
                <option value="75%">75% Complete</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="saveAccomplishment">Save Report</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Manage Solutions Modal -->
  <div class="modal fade" id="manageSolutionsModal" tabindex="-1" aria-labelledby="manageSolutionsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="manageSolutionsModalLabel">Manage Default Solutions</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addSolutionForm" class="mb-4">
            <div class="input-group">
              <input type="text" class="form-control" id="newSolutionText" placeholder="Add a new default solution..."
                required>
              <button class="btn btn-outline-primary" type="submit">Add</button>
            </div>
          </form>

          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle">
              <thead>
                <tr>
                  <th style="width: 50px;">Active</th>
                  <th>Solution Text</th>
                  <th style="width: 50px;">Action</th>
                </tr>
              </thead>
              <tbody id="solutionsListBody">
                <!-- Solutions injected here -->
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Accomplishment Modal -->
  <div class="modal fade" id="editAccomplishmentModal" tabindex="-1" aria-labelledby="editAccomplishmentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editAccomplishmentModalLabel">Edit Accomplishment Report</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editAccomplishmentForm">
            <input type="hidden" id="editAccomplishmentId">
            <div class="row">
              <div class="col-md-9 mb-3">
                <label for="editAccomplishmentTitle" class="form-label">Report Title *</label>
                <input type="text" class="form-control" id="editAccomplishmentTitle" name="title" required>
              </div>
              <div class="col-md-3 mb-3">
                <label for="editAccomplishmentDate" class="form-label">Report Date *</label>
                <input type="date" class="form-control" id="editAccomplishmentDate" name="report_date" required>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12 mb-3">
                <label for="editAccomplishmentProject" class="form-label">Linked Project</label>
                <select class="form-select" id="editAccomplishmentProject" name="project_id">
                  <option value="0">General / No Project</option>
                  <?php foreach ($projects as $project): ?>
                    <option value="<?php echo $project['id']; ?>"><?php echo htmlspecialchars($project['name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="mb-3">
              <label for="editAccomplishmentDescription" class="form-label">Description *</label>
              <textarea class="form-control" id="editAccomplishmentDescription" name="description" rows="3"
                required></textarea>
            </div>
            <div class="mb-3">
              <label for="editAccomplishmentSolution" class="form-label">Solution *</label>
              <textarea class="form-control" id="editAccomplishmentSolution" name="solution" rows="4"
                required></textarea>
            </div>
            <div class="mb-3">
              <label for="editAccomplishmentStatus" class="form-label">Status</label>
              <select class="form-select" id="editAccomplishmentStatus" name="status">
                <option value="Done">Done (100%)</option>
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="25%">25% Complete</option>
                <option value="50%">50% Complete</option>
                <option value="75%">75% Complete</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="updateAccomplishment">Update Report</button>
        </div>
      </div>
    </div>
  </div>



  <!-- AI Summary Modal -->
  <div class="modal fade" id="aiSummaryModal" tabindex="-1" aria-labelledby="aiSummaryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);">
          <h5 class="modal-title text-white" id="aiSummaryModalLabel">
            <i class="ti ti-sparkles me-2"></i>AI-Generated Report Summary
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4" id="aiSummaryContent">
          <!-- Output injected here -->
        </div>
        <div class="modal-footer justify-content-between">
          <div class="text-muted small" id="aiSummaryMeta"></div>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-outline-primary" id="copyAiSummaryBtn">
              <i class="ti ti-copy me-1"></i> Copy Text
            </button>
            <button type="button" class="btn btn-primary" id="printAiSummaryBtn">
              <i class="ti ti-printer me-1"></i> Print
            </button>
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
    $(document).ready(function () {
      // Task Suggestions Logic
      function fetchTaskSuggestions() {
        let query = $('#accomplishmentTitle').val();
        let selectedDate = $('#accomplishmentDate').val();

        // Show suggestions if they've typed something or if there's a date selected
        if (query.length < 2 && !selectedDate) {
          $('#taskSuggestions').hide();
          return;
        }

        $.ajax({
          url: 'actions/tasks_datatable.php',
          type: 'POST',
          data: {
            draw: 1,
            start: 0,
            length: 10,
            search: { value: query },
            date_filter: selectedDate
          },
          success: function (response) {
            let html = '';
            if (response.aaData && response.aaData.length > 0) {
              response.aaData.forEach(task => {
                let dateStr = 'N/A';
                if (task.created_at) {
                  try {
                    let safeDateStr = task.created_at.replace(' ', 'T');
                    dateStr = new Date(safeDateStr).toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
                  } catch (e) {
                    dateStr = task.created_at.split(' ')[0];
                  }
                }
                let accomplishedBadge = task.is_accomplished ? '<span class="badge bg-success-subtle text-success ms-2" style="font-size: 10px; border: 1px solid rgba(25, 135, 84, 0.2);"><i class="ti ti-check me-1"></i>Already Reported</span>' : '';
                let statusColor = task.status === 'Done' ? 'text-success' : 'text-primary';

                html += `
                  <div class="suggestion-item ${task.is_accomplished ? 'bg-light' : ''}" 
                       data-title="${task.title.replace(/"/g, '&quot;')}" 
                       data-desc="${(task.description || '').replace(/"/g, '&quot;')}" 
                       data-project="${task.project_id || 0}"
                       data-accomplished="${task.is_accomplished}">
                    <div class="d-flex justify-content-between align-items-start">
                      <span class="task-title">${task.title} ${accomplishedBadge}</span>
                    </div>
                    <div class="task-meta">
                      <span class="task-date-badge">${dateStr}</span>
                      <span><i class="ti ti-briefcase me-1"></i>${task.project || 'No Project'}</span>
                      <span class="ms-auto ${statusColor} fw-bold">${task.status}</span>
                    </div>
                  </div>
                `;
              });
              $('#taskSuggestions').html(html).show().css('z-index', 2000);
            } else {
              $('#taskSuggestions').hide();
            }
          },
          error: function (xhr, status, error) {
            console.error("Task search error:", error);
          }
        });
      }

      // Bind events to trigger suggestions
      $('#accomplishmentTitle').on('keyup focus', fetchTaskSuggestions);
      $('#accomplishmentDate').on('change', fetchTaskSuggestions);

      $(document).on('click', '.suggestion-item', function () {
        let fullTitle = $(this).data('title');
        let taskDesc = $(this).data('desc');
        let project = $(this).data('project');

        // Create a short summary for the Report Title (max 60 chars)
        let summaryTitle = fullTitle.length > 60 ? fullTitle.substring(0, 57) + '...' : fullTitle;

        // Combine full title and description for the Description field
        let finalDesc = fullTitle;
        if (taskDesc && taskDesc.trim() !== '') {
          finalDesc += "\n\n" + taskDesc;
        }

        $('#accomplishmentTitle').val(summaryTitle);
        $('#accomplishmentDescription').val(finalDesc);
        $('#accomplishmentProject').val(project);
        $('#taskSuggestions').hide();
      });

      $(document).on('click', function (e) {
        if (!$(e.target).closest('#accomplishmentTitle, #taskSuggestions').length) {
          $('#taskSuggestions').hide();
        }
      });

      // Initialize DataTable with server-side processing
      var table = $('#accomplishmentsTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/accomplishment_datatable.php",
          "type": "POST",
          "data": function (d) {
            d.project_filter = $('#filterProject').val();
            d.start_date = $('#filterStartDate').val();
            d.end_date = $('#filterEndDate').val();
          }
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
        "order": [[0, "desc"]], // Sort by Date (index 0) DESC
        "createdRow": function (row, data, dataIndex) {
          // Add data-label attributes for responsive design
          $(row).find('td').each(function (index) {
            let header = $('#accomplishmentsTable thead th').eq(index).text();
            $(this).attr('data-label', header);
          });
        }
      });

      // Solutions Management Logic
      function loadSolutions() {
        $.post('actions/solutions_actions.php', { action: 'get_solutions' }, function (res) {
          if (res.success) {
            let html = '';
            res.solutions.forEach(sol => {
              let checked = sol.is_active == 1 ? 'checked' : '';
              html += `
                <tr>
                  <td><input type="radio" name="active_solution" class="form-check-input active-solution-radio" data-id="${sol.id}" ${checked}></td>
                  <td>${$('<div>').text(sol.solution_text).html()}</td>
                  <td><button class="btn btn-sm btn-danger delete-solution" data-id="${sol.id}"><i class="ti ti-trash"></i></button></td>
                </tr>
              `;
            });
            $('#solutionsListBody').html(html);
          }
        }, 'json');
      }

      $('#manageSolutionsModal').on('show.bs.modal', function () {
        loadSolutions();
      });

      $('#addSolutionForm').on('submit', function (e) {
        e.preventDefault();
        let text = $('#newSolutionText').val();
        $.post('actions/solutions_actions.php', { action: 'add_solution', solution_text: text }, function (res) {
          if (res.success) {
            $('#newSolutionText').val('');
            loadSolutions();
          } else {
            Swal.fire('Error', res.message, 'error');
          }
        }, 'json');
      });

      $(document).on('click', '.delete-solution', function () {
        let id = $(this).data('id');
        Swal.fire({
          title: 'Delete Solution?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, delete it'
        }).then((result) => {
          if (result.isConfirmed) {
            $.post('actions/solutions_actions.php', { action: 'delete_solution', id: id }, function (res) {
              if (res.success) loadSolutions();
            }, 'json');
          }
        });
      });

      $(document).on('change', '.active-solution-radio', function () {
        let id = $(this).data('id');
        $.post('actions/solutions_actions.php', { action: 'set_active', id: id }, function (res) {
          if (!res.success) {
            Swal.fire('Error', res.message, 'error');
            loadSolutions();
          }
        }, 'json');
      });

      // Auto-populate active solution on Add Report modal open
      $('#addAccomplishmentModal').on('show.bs.modal', function () {
        $.post('actions/solutions_actions.php', { action: 'get_active' }, function (res) {
          if (res.success && res.text) {
            $('#accomplishmentSolution').val(res.text);
          }
        }, 'json');
      });

      // Save accomplishment
      $('#saveAccomplishment').on('click', function () {
        var formData = {
          action: 'create_accomplishment',
          title: $('#accomplishmentTitle').val(),
          project_id: $('#accomplishmentProject').val(),
          description: $('#accomplishmentDescription').val(),
          solution: $('#accomplishmentSolution').val(),
          report_date: $('#accomplishmentDate').val(),
          status: $('#accomplishmentStatus').val()
        };

        if (!formData.title || !formData.report_date || !formData.description || !formData.solution) {
          Swal.fire('Error', 'Title, date, description, and solution are required', 'error');
          return;
        }

        $.ajax({
          url: 'actions/accomplishment_actions.php',
          type: 'POST',
          data: formData,
          success: function (response) {
            if (response.success) {
              Swal.fire('Success', response.message, 'success');
              $('#addAccomplishmentModal').modal('hide');
              $('#addAccomplishmentForm')[0].reset();
              table.ajax.reload();
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          }
        });
      });

      // Edit accomplishment
      $(document).on('click', '.edit-accomplishment', function (e) {
        e.preventDefault();
        var id = $(this).data('id');

        $.ajax({
          url: 'actions/accomplishment_actions.php',
          type: 'POST',
          data: { action: 'get_accomplishment', id: id },
          success: function (response) {
            if (response.success) {
              var acc = response.accomplishment;
              $('#editAccomplishmentId').val(acc.id);
              $('#editAccomplishmentTitle').val(acc.title);
              $('#editAccomplishmentProject').val(acc.project_id || 0);
              $('#editAccomplishmentDescription').val(acc.description);
              $('#editAccomplishmentSolution').val(acc.solution);
              $('#editAccomplishmentDate').val(acc.report_date);
              $('#editAccomplishmentStatus').val(acc.status);

              $('#editAccomplishmentModal').modal('show');
            }
          }
        });
      });

      // Update accomplishment
      $('#updateAccomplishment').on('click', function () {
        var formData = {
          action: 'update_accomplishment',
          id: $('#editAccomplishmentId').val(),
          title: $('#editAccomplishmentTitle').val(),
          project_id: $('#editAccomplishmentProject').val(),
          description: $('#editAccomplishmentDescription').val(),
          solution: $('#editAccomplishmentSolution').val(),
          report_date: $('#editAccomplishmentDate').val(),
          status: $('#editAccomplishmentStatus').val()
        };

        $.ajax({
          url: 'actions/accomplishment_actions.php',
          type: 'POST',
          data: formData,
          success: function (response) {
            if (response.success) {
              Swal.fire('Success', response.message, 'success');
              $('#editAccomplishmentModal').modal('hide');
              table.ajax.reload();
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          }
        });
      });

      // Delete accomplishment
      $(document).on('click', '.delete-accomplishment', function (e) {
        e.preventDefault();
        var id = $(this).data('id');

        Swal.fire({
          title: 'Are you sure?',
          text: "Move this report to trash?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: 'actions/accomplishment_actions.php',
              type: 'POST',
              data: { action: 'delete_accomplishment', id: id },
              success: function (response) {
                if (response.success) {
                  Swal.fire('Deleted!', response.message, 'success');
                  table.ajax.reload();
                }
              }
            });
          }
        });
      });
      // Filters actions
      $('#applyFilters').on('click', function () {
        table.ajax.reload();
      });

      $('#clearFilters').on('click', function () {
        $('#filterForm')[0].reset();
        table.ajax.reload();
      });

      // View Report Button Logic
      $('#viewReportBtn').on('click', function () {
        let sDate = $('#filterStartDate').val();
        let eDate = $('#filterEndDate').val();
        let pFilter = $('#filterProject').val();

        if (!sDate || !eDate) {
          Swal.fire('Notice', 'Please select both Start Date and End Date to generate the view format.', 'info');
          return;
        }

        $('#summaryViewModal').modal('hide');
        $('#reportViewModal').modal('show');
        $('#reportViewContent').html('<div class="spinner-border text-primary my-5" role="status"><span class="visually-hidden">Loading...</span></div>');

        $.ajax({
          url: 'actions/accomplishment_actions.php',
          type: 'POST',
          data: {
            action: 'preview_report',
            project_id: $('#filterProject').val(),
            start_date: sDate,
            end_date: eDate
          },
          success: function (response) {
            if (response.success) {
              $('#reportViewContent').html(response.html);
            } else {
              $('#reportViewContent').html('<div class="alert alert-danger w-100">' + response.message + '</div>');
            }
          },
          error: function () {
            $('#reportViewContent').html('<div class="alert alert-danger w-100">An error occurred while generating the report.</div>');
          }
        });
      });

      // Holiday Management Logic
      $('#manageHolidaysModal').on('show.bs.modal', function () {
        loadHolidays();
      });

      $('#addHolidayBtn').on('click', function () {
        let hDate = $('#newHolidayDate').val();
        let hName = $('#newHolidayName').val();

        if (!hDate || !hName) {
          Swal.fire('Error', 'Please provide both Date and Name', 'error');
          return;
        }

        $.ajax({
          url: 'actions/holiday_actions.php',
          type: 'POST',
          data: { action: 'add', holiday_date: hDate, holiday_name: hName },
          success: function (res) {
            if (res.success) {
              $('#newHolidayDate').val('');
              $('#newHolidayName').val('');
              loadHolidays();
            } else {
              Swal.fire('Error', res.message, 'error');
            }
          }
        });
      });

      $(document).on('click', '.delete-holiday', function () {
        let id = $(this).data('id');
        Swal.fire({
          title: 'Delete Holiday?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, delete'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: 'actions/holiday_actions.php',
              type: 'POST',
              data: { action: 'delete', id: id },
              success: function (res) {
                if (res.success) {
                  loadHolidays();
                }
              }
            });
          }
        });
      });

      function loadHolidays() {
        $.ajax({
          url: 'actions/holiday_actions.php',
          type: 'POST',
          data: { action: 'get_all' },
          success: function (res) {
            if (res.success) {
              $('#holidaysList').html(res.html);
            }
          }
        });
      }

      // View Summary Logic (Statistics)
      $('#viewSummaryBtn').on('click', function () {
        let sDate = $('#filterStartDate').val();
        let eDate = $('#filterEndDate').val();
        let pId = $('#filterProject').val();

        if (!sDate || !eDate) {
          Swal.fire({ icon: 'warning', title: 'Missing Dates', text: 'Please select both a Start Date and an End Date' });
          return;
        }

        $('#reportViewModal').modal('hide');
        $('#summaryViewModal').modal('show');
        $('#summaryContent').html('<div class="text-center my-5"><div class="spinner-border text-info" role="status"></div><p class="mt-2 text-muted">Calculating statistics...</p></div>');

        $.ajax({
          url: 'actions/accomplishment_actions.php',
          type: 'POST',
          data: {
            action: 'preview_summary',
            start_date: sDate,
            end_date: eDate,
            project_id: pId
          },
          success: function (res) {
            let parsed = typeof res === 'string' ? JSON.parse(res) : res;
            if (parsed.success) {
              $('#summaryContent').html(parsed.html);
            } else {
              $('#summaryContent').html('<div class="alert alert-danger">' + parsed.message + '</div>');
            }
          },
          error: function () {
            $('#summaryContent').html('<div class="alert alert-danger">An error occurred while fetching the summary.</div>');
          }
        });
      });

      // AI Summary Button Logic
      $('#createAiSummaryBtn').on('click', function () {
        let sDate = $('#filterStartDate').val();
        let eDate = $('#filterEndDate').val();
        let pId = $('#filterProject').val();

        if (!sDate || !eDate) {
          Swal.fire({ icon: 'warning', title: 'Missing Dates', text: 'Please select both a Start Date and End Date before generating a summary.' });
          return;
        }

        // Show AI modal with loading state
        $('#reportViewModal').modal('hide');
        $('#aiSummaryModal').modal('show');
        $('#aiSummaryMeta').text('');

        // -- Premium AI Loading Animation --
        $('#aiSummaryContent').html(`
          <style>
            @keyframes ai-orbit {
              0%   { transform: rotate(0deg) translateX(54px) rotate(0deg); }
              100% { transform: rotate(360deg) translateX(54px) rotate(-360deg); }
            }
            @keyframes ai-orbit2 {
              0%   { transform: rotate(120deg) translateX(54px) rotate(-120deg); }
              100% { transform: rotate(480deg) translateX(54px) rotate(-480deg); }
            }
            @keyframes ai-orbit3 {
              0%   { transform: rotate(240deg) translateX(54px) rotate(-240deg); }
              100% { transform: rotate(600deg) translateX(54px) rotate(-600deg); }
            }
            @keyframes ai-pulse-ring {
              0%, 100% { transform: scale(1);   opacity: 0.4; }
              50%       { transform: scale(1.15); opacity: 0.15; }
            }
            @keyframes ai-brain-glow {
              0%, 100% { filter: drop-shadow(0 0 6px #8b5cf6);  }
              50%       { filter: drop-shadow(0 0 18px #6366f1); }
            }
            @keyframes ai-dot-blink {
              0%, 80%, 100% { opacity: 0.15; transform: scaleY(0.7); }
              40%            { opacity: 1;    transform: scaleY(1.2); }
            }
            @keyframes ai-status-fade {
              0%   { opacity: 0; transform: translateY(6px); }
              15%  { opacity: 1; transform: translateY(0); }
              85%  { opacity: 1; transform: translateY(0); }
              100% { opacity: 0; transform: translateY(-6px); }
            }
            .ai-loader-wrap    { position: relative; width: 140px; height: 140px; margin: 0 auto 28px; }
            .ai-pulse-ring     { position: absolute; inset: 0; border-radius: 50%; border: 2.5px solid rgba(139,92,246,0.25); animation: ai-pulse-ring 2s ease-in-out infinite; }
            .ai-pulse-ring-2   { animation-delay: 0.7s; border-color: rgba(99,102,241,0.18); }
            .ai-orbit-dot      { position: absolute; top: 50%; left: 50%; width: 12px; height: 12px; border-radius: 50%; background: linear-gradient(135deg,#8b5cf6,#6366f1); box-shadow: 0 0 8px rgba(139,92,246,0.7); margin: -6px 0 0 -6px; animation: ai-orbit 2.4s linear infinite; }
            .ai-orbit-dot-2    { background: linear-gradient(135deg,#a78bfa,#818cf8); animation: ai-orbit2 2.4s linear infinite; }
            .ai-orbit-dot-3    { background: linear-gradient(135deg,#c4b5fd,#a5b4fc); animation: ai-orbit3 2.4s linear infinite; }
            .ai-center-icon    { position: absolute; inset: 25px; border-radius: 50%; background: linear-gradient(135deg,#1e1b4b 0%,#312e81 100%); display: flex; align-items: center; justify-content: center; animation: ai-brain-glow 2s ease-in-out infinite; }
            .ai-dots span      { display: inline-block; width: 7px; height: 7px; border-radius: 50%; background: #8b5cf6; margin: 0 3px; animation: ai-dot-blink 1.4s ease-in-out infinite; }
            .ai-dots span:nth-child(2) { animation-delay: 0.2s; background: #6366f1; }
            .ai-dots span:nth-child(3) { animation-delay: 0.4s; background: #a78bfa; }
            #ai-status-msg { animation: ai-status-fade 3.5s ease-in-out infinite; min-height: 22px; }
          </style>

          <div class="d-flex flex-column align-items-center justify-content-center" style="padding: 48px 20px 36px;">

            <div class="ai-loader-wrap">
              <div class="ai-pulse-ring"></div>
              <div class="ai-pulse-ring ai-pulse-ring-2"></div>
              <div class="ai-orbit-dot"></div>
              <div class="ai-orbit-dot ai-orbit-dot-2"></div>
              <div class="ai-orbit-dot ai-orbit-dot-3"></div>
              <div class="ai-center-icon">
                <i class="ti ti-brain" style="font-size: 2rem; color: #c4b5fd;"></i>
              </div>
            </div>

            <h6 class="fw-bold mb-1" style="color: #4c1d95; letter-spacing: 0.5px;">Generating AI Summary</h6>
            <div class="ai-dots mb-3"><span></span><span></span><span></span></div>

            <p id="ai-status-msg" class="text-muted small text-center mb-3" style="max-width: 280px;">Reading your accomplishment data...</p>

            <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.72rem;">
              <span class="badge rounded-pill" style="background: #ede9fe; color: #6d28d9; font-weight: 600;">OpenAI GPT-OSS 120B</span>
              &bull;
              <span id="ai-elapsed">0s elapsed</span>
            </div>
          </div>
        `);

        // Cycle status messages
        let aiMessages = [
          'Reading your accomplishment data...',
          'Analyzing tasks and projects...',
          'Drafting executive narrative...',
          'Polishing formal language...',
          'Finalizing the summary...'
        ];
        let aiMsgIdx = 0;
        let aiMsgInterval = setInterval(function () {
          aiMsgIdx = (aiMsgIdx + 1) % aiMessages.length;
          $('#ai-status-msg').text(aiMessages[aiMsgIdx]);
        }, 3500);

        // Elapsed timer
        let aiStartTime = Date.now();
        let aiTimerInterval = setInterval(function () {
          let elapsed = Math.floor((Date.now() - aiStartTime) / 1000);
          $('#ai-elapsed').text(elapsed + 's elapsed');
        }, 1000);

        function clearAiIntervals() {
          clearInterval(aiMsgInterval);
          clearInterval(aiTimerInterval);
        }

        $.ajax({
          url: 'actions/ai_summary.php',
          type: 'POST',
          dataType: 'json',
          timeout: 120000,
          data: {
            start_date: sDate,
            end_date: eDate,
            project_id: pId
          },
          success: function (res) {
            clearAiIntervals();
            if (res.success) {
              let raw = res.summary.trim();

              // --- Parse structured report into styled HTML ---
              function esc(t) { return $('<div>').text(t).html(); }

              // Extract header lines (before first NAME:)
              let nameIdx = raw.indexOf('\nNAME:');
              if (nameIdx === -1) nameIdx = raw.indexOf('NAME:');
              let headerText = nameIdx > 0 ? raw.substring(0, nameIdx).trim() : '';
              let bodyText = nameIdx >= 0 ? raw.substring(nameIdx).trim() : raw;

              // Build header HTML
              let lines = headerText.split('\n').map(l => l.trim()).filter(l => l);
              let headerHtml = '';
              lines.forEach(function (line) {
                if (line.match(/^ACCOMPLISHMENT SUMMARY REPORT/i)) {
                  headerHtml += `<h5 class="fw-black text-center text-uppercase mb-1" style="letter-spacing:2px;color:#1e1b4b;">${esc(line)}</h5>`;
                } else if (line.match(/^REPORTING PERIOD/i)) {
                  headerHtml += `<p class="text-center fw-semibold mb-0" style="color:#4c1d95;font-size:0.85rem;">${esc(line)}</p>`;
                }
              });

              // Parse project blocks — split on lines starting with NAME:
              let blocks = bodyText.split(/(?=^NAME:)/mi).map(b => b.trim()).filter(b => b);
              let blocksHtml = '';

              blocks.forEach(function (block) {
                let get = function (label) {
                  let re = new RegExp('^' + label + ':?\\s*(.+?)(?=\\n[A-Z ]+:|$)', 'im');
                  let m = block.match(re);
                  if (!m) return '';
                  // grab continuation lines (indented or no label prefix)
                  let val = m[1];
                  // gather subsequent non-label lines
                  let afterIdx = block.indexOf(m[0]) + m[0].length;
                  let rest = block.substring(afterIdx).split('\n');
                  for (let r of rest) {
                    if (!r.trim()) break;
                    if (r.match(/^[A-Z ]+:/)) break;
                    val += ' ' + r.trim();
                  }
                  return val.trim();
                };

                let name = get('NAME');
                let desc = get('DESCRIPTION');
                let dStart = get('DATE STARTED');
                let dEnd = get('DATE COMPLETED');
                let status = get('STATUS');

                if (!name) return;

                let statusColor = '#6c757d';
                let statusBg = '#f8f9fa';
                let sl = status.toLowerCase();
                if (sl.includes('complet')) { statusColor = '#166534'; statusBg = '#dcfce7'; }
                else if (sl.includes('active')) { statusColor = '#1d4ed8'; statusBg = '#dbeafe'; }
                else if (sl.includes('pending')) { statusColor = '#92400e'; statusBg = '#fef3c7'; }
                else if (sl.includes('progress')) { statusColor = '#0e7490'; statusBg = '#cffafe'; }

                blocksHtml += `
                  <div class="mb-3 p-3" style="border-left:3px solid #8b5cf6;background:#faf5ff;border-radius:0 6px 6px 0;">
                    <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-1">
                      <strong class="text-uppercase" style="color:#1e1b4b;font-size:0.8rem;letter-spacing:0.5px;">
                        <i class="ti ti-folder me-1" style="color:#8b5cf6;"></i>${esc(name)}
                      </strong>
                      <span class="badge rounded-pill" style="background:${statusBg};color:${statusColor};font-weight:600;font-size:0.7rem;">
                        ${esc(status || '—')}
                      </span>
                    </div>
                    <table style="width:100%;font-size:0.8rem;border-collapse:collapse;">
                      <tr>
                        <td style="width:130px;font-weight:700;color:#6b7280;padding:2px 8px 2px 0;vertical-align:top;">DESCRIPTION</td>
                        <td style="color:#111;padding:2px 0;vertical-align:top;">${esc(desc || '—')}</td>
                      </tr>
                      <tr>
                        <td style="font-weight:700;color:#6b7280;padding:2px 8px 2px 0;">DATE STARTED</td>
                        <td style="color:#111;padding:2px 0;">${esc(dStart || '—')}</td>
                      </tr>
                      <tr>
                        <td style="font-weight:700;color:#6b7280;padding:2px 8px 2px 0;">DATE COMPLETED</td>
                        <td style="color:#111;padding:2px 0;">${esc(dEnd || '—')}</td>
                      </tr>
                    </table>
                  </div>`;
              });

              $('#aiSummaryContent').html(`
                <div class="alert border-0 mb-3" style="background:linear-gradient(135deg,#ede9fe 0%,#ddd6fe 100%);border-left:4px solid #8b5cf6 !important;padding:10px 14px;">
                  <div class="d-flex align-items-center gap-2">
                    <i class="ti ti-sparkles" style="color:#7c3aed;font-size:1.1rem;"></i>
                    <span class="fw-semibold" style="color:#5b21b6;font-size:0.85rem;">AI-Generated Accomplishment Summary Report</span>
                  </div>
                  <small class="text-muted d-block mt-1">Review before use. Generated by AI.</small>
                </div>
                <div id="aiSummaryText">
                  <div class="text-center mb-3 pb-3" style="border-bottom:2px solid #1e1b4b;">
                    ${headerHtml}
                  </div>
                  ${blocksHtml || `<pre class="small" style="white-space:pre-wrap;">${esc(raw)}</pre>`}
                </div>
              `);

              if (res.meta) {
                $('#aiSummaryMeta').html(`
                  <i class="ti ti-robot me-1"></i>
                  Model: <span class="text-muted">${res.meta.model}</span> &bull;
                  ${res.meta.tasks} tasks &bull;
                  ${res.meta.period}
                `);
              }
            } else {
              $('#aiSummaryContent').html(`
                <div class="alert alert-danger">
                  <i class="ti ti-alert-circle me-2"></i>
                  <strong>Error:</strong> ${$('<div>').text(res.message).html()}
                </div>
              `);
            }
          },
          error: function (xhr, status) {
            clearAiIntervals();
            let msg = status === 'timeout'
              ? 'The AI model took too long to respond. The free-tier model may be under high load — please try again in a moment.'
              : 'Could not reach the AI service. Please check your internet connection and try again.';
            let icon = status === 'timeout' ? 'ti-clock-exclamation' : 'ti-wifi-off';
            $('#aiSummaryContent').html(`
              <div class="alert alert-warning border-0" style="background: #fef9c3;">
                <div class="d-flex align-items-start gap-2">
                  <i class="ti ${icon} fs-5 mt-1" style="color: #b45309;"></i>
                  <div>
                    <strong style="color: #92400e;">Request Timed Out</strong>
                    <p class="mb-2 mt-1 small" style="color: #78350f;">${msg}</p>
                    <button class="btn btn-sm btn-warning" onclick="$('#createAiSummaryBtn').click()">
                      <i class="ti ti-refresh me-1"></i> Try Again
                    </button>
                  </div>
                </div>
              </div>
            `);
          }
        });
      });

      // Copy AI Summary to Clipboard
      $('#copyAiSummaryBtn').on('click', function () {
        // Extract text from structured blocks
        let textContent = '';
        let header = $('#aiSummaryText h5, #aiSummaryText p').map(function(){ return $(this).text().trim(); }).get().join('\n');
        if (header) textContent += header + '\n\n';
        $('#aiSummaryText [style*="border-left"]').each(function() {
          let name   = $(this).find('strong').text().trim();
          let rows   = $(this).find('table tr');
          let desc   = rows.eq(0).find('td').eq(1).text().trim();
          let dStart = rows.eq(1).find('td').eq(1).text().trim();
          let dEnd   = rows.eq(2).find('td').eq(1).text().trim();
          let status = $(this).find('.badge').text().trim();
          textContent += `NAME: ${name}\nDESCRIPTION: ${desc}\nDATE STARTED: ${dStart}\nDATE COMPLETED: ${dEnd}\nSTATUS: ${status}\n\n`;
        });
        if (!textContent.trim()) textContent = $('#aiSummaryText').text().trim();
        if (!textContent.trim()) {
          Swal.fire({ icon: 'warning', title: 'Nothing to copy', text: 'Generate a summary first.' });
          return;
        }
        navigator.clipboard.writeText(textContent.trim()).then(function () {
          let btn = $('#copyAiSummaryBtn');
          btn.html('<i class="ti ti-check me-1"></i> Copied!');
          setTimeout(() => btn.html('<i class="ti ti-copy me-1"></i> Copy Text'), 2000);
        }).catch(function () {
          Swal.fire({ icon: 'error', title: 'Copy failed', text: 'Your browser may not support clipboard access. Please select and copy the text manually.' });
        });
      });

      // Print AI Summary
      $('#printAiSummaryBtn').on('click', function () {
        let summaryHtml = $('#aiSummaryText').html();
        let metaText = $('#aiSummaryMeta').text();
        let sDate = $('#filterStartDate').val();
        let eDate = $('#filterEndDate').val();
        let periodStr = '';
        if (sDate && eDate) {
          let opts = { year: 'numeric', month: 'long', day: 'numeric' };
          periodStr = new Date(sDate).toLocaleDateString(undefined, opts) + ' &ndash; ' + new Date(eDate).toLocaleDateString(undefined, opts);
        }
        let pw = window.open('', '', 'height=900,width=900');
        pw.document.write(`
          <html><head><title>AI Accomplishment Summary</title>
          <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
             body { font-family: 'Inter', Arial, sans-serif; color: #111; padding: 50px; line-height: 1.6; }
             h1 { font-size: 16pt; font-weight: 900; text-align: center; text-transform: uppercase; letter-spacing: 2px; margin: 0 0 4px; }
             .period { text-align: center; font-size: 10pt; font-weight: 700; color: #4c1d95; margin: 0 0 20px; }
             .divider { border: none; border-top: 2.5px solid #000; margin-bottom: 24px; }
             .block { margin-bottom: 20px; padding: 12px 14px; border-left: 3px solid #8b5cf6; background: #faf5ff; page-break-inside: avoid; }
             .block-name { font-weight: 900; text-transform: uppercase; font-size: 9pt; letter-spacing: 0.5px; color: #1e1b4b; margin-bottom: 8px; }
             .field { display: flex; gap: 8px; font-size: 9.5pt; margin-bottom: 3px; }
             .field-label { font-weight: 700; color: #6b7280; min-width: 120px; text-transform: uppercase; font-size: 8.5pt; }
             .field-value { color: #111; flex: 1; }
             .footer { margin-top: 50px; font-size: 7.5pt; color: #777; text-align: center; border-top: 1px dashed #ccc; padding-top: 10px; }
             @media print { body { padding: 40px; } .block { -webkit-print-color-adjust: exact; background: #faf5ff !important; } }
          </style></head><body>
          ${summaryHtml}
          <div class="footer">${metaText} &bull; Generated: ${new Date().toLocaleString()}</div>
          </body></html>
        `);
        pw.document.close();
        pw.onload = function () { pw.focus(); pw.print(); };
      });

    });

    function printReportModal() {
      let content = document.getElementById('reportViewContent').innerHTML;
      let printWindow = window.open('', '', 'height=800,width=1000');
      printWindow.document.write('<html><head><title>Accomplishment Report</title>');
      printWindow.document.write('<style>');
      printWindow.document.write(`
            body { font-family: Arial, sans-serif; }
            table { width: 100%; border-collapse: collapse; border: 2px solid #000; }
            th, td { border: 1px solid #000; padding: 5px 8px; vertical-align: top; }
            th { background-color: #acc8eb !important; -webkit-print-color-adjust: exact; text-align: center; }
            .bg-weekend { background-color: #f6b297 !important; -webkit-print-color-adjust: exact; font-weight: bold; text-align: center; letter-spacing: 1px;}
            .bg-holiday { background-color: #ffe699 !important; -webkit-print-color-adjust: exact; font-weight: bold; text-align: center; letter-spacing: 1px;}
            .text-center { text-align: center; }
            ul { margin: 0; padding-left: 0; list-style-type: none; }
            li { margin-bottom: 4px; }
        `);
      printWindow.document.write('</style></head><body>');
      printWindow.document.write(content);
      printWindow.document.write('</body></html>');
      printWindow.document.close();
      printWindow.onload = function () {
        printWindow.focus();
        printWindow.print();
      };
    }

    function printAccomplishmentSummary() {
      let content = document.getElementById('summaryContent').innerHTML;
      let startDateStr = $('#filterStartDate').val();
      let endDateStr = $('#filterEndDate').val();

      let options = { year: 'numeric', month: 'long', day: 'numeric' };
      let startD = new Date(startDateStr);
      let endD = new Date(endDateStr);
      let formattedRange = startD.toLocaleDateString(undefined, options) + ' - ' + endD.toLocaleDateString(undefined, options);

      let printWindow = window.open('', '', 'height=900,width=1100');
      printWindow.document.write('<html><head><title>Accomplishment Summary Report</title>');

      // [INDUSTRIAL STANDARD] Print Styling
      printWindow.document.write(`
        <style>
          @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
          
          :root {
            --primary: #000;
            --accent: #2563eb;
            --slate-50: #f8fafc;
            --slate-200: #e2e8f0;
            --slate-600: #475569;
            --slate-900: #0f172a;
          }

          body { 
            font-family: 'Inter', sans-serif; 
            color: #000; 
            line-height: 1.5; 
            padding: 40px; 
            background: #fff;
          }

          /* Industrial Header Layout */
          .industrial-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 30px;
            margin-bottom: 20px;
            border-bottom: 4px solid var(--primary);
            position: relative;
          }
          .industrial-header::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--primary);
          }

          .branding-block {
             text-align: left;
             width: 30%;
          }
          .branding-block h2 {
             margin: 0;
             font-size: 14pt;
             font-weight: 800;
             letter-spacing: 1px;
             text-transform: uppercase;
          }
          .branding-block p {
             margin: 2px 0 0;
             font-size: 8pt;
             color: var(--slate-600);
             font-weight: 600;
             text-transform: uppercase;
          }

          .document-title-block {
             text-align: center;
             width: 40%;
          }
          .document-title-block h1 {
             margin: 0;
             font-size: 18pt;
             font-weight: 800;
             text-transform: uppercase;
             letter-spacing: 2px;
             line-height: 1.2;
          }

          .metadata-block {
             text-align: right;
             width: 30%;
             font-size: 8pt;
             line-height: 1.4;
          }
          .meta-row {
             display: flex;
             justify-content: flex-end;
             gap: 10px;
             margin-bottom: 2px;
          }
          .meta-label { font-weight: 800; color: var(--slate-600); }
          .meta-value { font-weight: 600; text-transform: uppercase; }

          .global-range-info {
             text-align: center;
             background: #000;
             color: #fff;
             padding: 5px;
             font-size: 9pt;
             font-weight: 700;
             text-transform: uppercase;
             letter-spacing: 1px;
             margin-bottom: 50px;
             border-radius: 2px;
          }

          .summary-section {
            margin-bottom: 50px;
            page-break-inside: avoid;
          }
          
          .section-header {
            margin-bottom: 20px;
          }
          .section-title {
            font-size: 15pt;
            font-weight: 800;
            text-transform: uppercase;
            margin: 0;
          }
          .section-subtitle {
            font-size: 7.5pt;
            text-transform: uppercase;
            color: var(--slate-600);
            font-weight: 700;
            letter-spacing: 1px;
          }

          .field-row {
            display: flex;
            align-items: flex-start;
            margin-bottom: 12px;
          }
          .label { 
            font-weight: 800; 
            color: var(--slate-600);
            min-width: 220px;
            font-size: 9pt;
            text-transform: uppercase;
          }
          .value { 
            flex: 1;
            font-size: 10.5pt;
            font-weight: 500;
          }
          .project-name {
             font-size: 13pt;
             font-weight: 800;
          }

          .document-body {
            max-width: 950px;
            margin: 0 auto;
          }

          @media print {
            body { padding: 40px; }
            .summary-section { -webkit-print-color-adjust: exact; }
            .global-range-info { background-color: #000 !important; color: #fff !important; }
          }

          .signature-area {
            margin-top: 100px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 120px;
            max-width: 950px;
            margin-left: auto;
            margin-right: auto;
          }
          .sig-box { text-align: center; }
          .sig-line {
            border-top: 2.5px solid var(--primary);
            margin-top: 60px;
            padding-top: 10px;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 9pt;
          }
          .sig-desc { font-size: 8pt; color: var(--slate-600); margin-top: 4px; font-weight: 600; }

          .document-footer {
            margin-top: 60px;
            padding-top: 20px;
            border-top: 1px dashed var(--slate-200);
            display: flex;
            justify-content: space-between;
            font-size: 7.5pt;
            color: var(--slate-600);
            max-width: 950px;
            margin: 60px auto 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
          }
          .classification-tag {
             font-weight: 800;
             color: var(--primary);
          }
        </style>
      `);

      printWindow.document.write('</head><body>');

      let now = new Date();
      let nowStr = now.toLocaleDateString(undefined, options);
      let refNo = 'RS-ARB-' + now.getFullYear() + '-' + Math.floor(1000 + Math.random() * 9000);

      printWindow.document.write(`
        <div class="document-body">
          <div class="industrial-header" style="justify-content: center; text-align: center; border: none; padding-bottom: 0; margin-bottom: 5px;">
            <div class="document-title-block" style="width: 100%;">
              <h1 style="font-size: 18pt; font-weight: 900; letter-spacing: 1px; margin: 0;">ACCOMPLISHMENT SUMMARY REPORT</h1>
              <p style="font-size: 11pt; margin: 8px 0 0; font-weight: 700; color: #000; text-transform: uppercase; letter-spacing: 1px;">REPORTING PERIOD: ${formattedRange}</p>
            </div>
          </div>
          <div style="border-bottom: 5px solid #000; margin-bottom: 40px;"></div>
      `);

      // Industrial Content Processing - Enhanced Overview
      let processedContent = content
        .replace(/<div class="project-summary-box [^>]*">/g, '<div class="summary-section">')
        .replace(/<div class="mb-2 d-flex justify-content-between align-items-center">[\s\S]*?<\/div>/g, '')
        .replace(/<div class="summary-details mt-2">/g, '<div class="section-header"></div>')
        .replace(/<div class="col-12 py-1 d-flex flex-row align-items-start">/g, '<div class="field-row">')
        .replace(/<div class="col-12 py-1 d-flex flex-row align-items-start border-top-0">/g, '<div class="field-row">')
        .replace(/<span class="fw-bold text-dark x-small me-2" [^>]*>(NAME|DESCRIPTION|DATE STARTED|DATE COMPLETED|STATUS):<\/span>/g, '<span class="label">$1:</span>')
        .replace(/<span class="text-dark text-uppercase" style="font-size: 0.95rem;">([^<]+)<\/span>/g, '<span class="value project-name" style="color: #000;">$1</span>')
        .replace(/<span class="text-dark-emphasis" [^>]*>/g, '<span class="value">')
        .replace(/<span class="text-dark" [^>]*>/g, '<span class="value">')
        .replace(/<span class="(text-success|text-info) text-capitalize" [^>]*>([^<]+)<\/span>/g, '<span class="value fw-bold" style="color: #000;">$2</span>')
        .replace(/<span class="badge [^>]*>[^<]*<\/span>/g, '')
        .replace(/<\/div><\/div><\/div><\/div>/g, '</div></div>');

      let summarySplit = processedContent.split('<div class="col-md-4">');
      let textualBody = summarySplit[0];

      printWindow.document.write(textualBody);

      let fullNowStr = now.toLocaleDateString(undefined, options) + ' ' + now.toLocaleTimeString();

      printWindow.document.write(`
          <div class="signature-area">
            <div class="sig-box">
              <div class="sig-line">Prepared By</div>
              <div class="sig-desc">Project Lead / Industrial Systems</div>
            </div>
            <div class="sig-box">
              <div class="sig-line">Verified & Approved By</div>
              <div class="sig-desc">Director of Operations</div>
            </div>
          </div>

          <div class="document-footer">
             <div>REYAL SOLUTIONS INDUSTRIAL PORTAL • SYSTEM ID: ARB-042026</div>
             <div><span class="classification-tag">CONFIDENTIAL</span> • GENERATED ON: ${fullNowStr}</div>
          </div>
        </div>
      `);

      printWindow.document.write('</body></html>');
      printWindow.document.close();

      setTimeout(function () {
        printWindow.focus();
        printWindow.print();
        printWindow.close();
      }, 500);
    }
  </script>
</body>

</html>