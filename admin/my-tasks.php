<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - My Tasks</title>
<?php
require_once '../core/auth/auth.php';
requireLogin(); // This will redirect to login if not logged in
include('components/links.php'); ?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <style>
    .task-card {
      transition: all 0.3s ease;
    }
    .task-card:hover {
      box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
    }
    .task-status {
      display: inline-block;
      padding: 0.25rem 0.5rem;
      border-radius: 0.375rem;
      font-size: 0.75rem;
      font-weight: 500;
    }
    .task-status.completed {
      background-color: rgba(40, 167, 69, 0.1);
      color: #28a745;
    }
    .task-status.in-progress {
      background-color: rgba(0, 123, 255, 0.1);
      color: #007bff;
    }
    .task-status.pending {
      background-color: rgba(255, 193, 7, 0.1);
      color: #ffc107;
    }
    .task-status.overdue {
      background-color: rgba(220, 53, 69, 0.1);
      color: #dc3545;
    }
    .form-control:focus,
    .form-select:focus {
      border-color: #5d87ff;
      box-shadow: 0 0 0 0.2rem rgba(93, 135, 255, 0.25);
    }
    .form-check-input:checked {
      background-color: #5d87ff;
      border-color: #5d87ff;
    }
    .form-check-input:checked[type=checkbox] {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
    }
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
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h3 class="card-title mb-0">My Tasks</h3>
                    <p class="text-muted mb-0">Manage your assigned tasks and projects</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                      <i class="ti ti-plus me-1"></i> Create Task
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Task Summary -->
        <div class="row mt-4">
          <div class="col-md-3">
            <div class="card bg-light-primary border-primary">
              <div class="card-body text-center">
                <i class="ti ti-list-check fs-3 text-primary"></i>
                <h6 class="card-title mt-2">Total Tasks</h6>
                <p class="card-text display-6 fw-semibold">24</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card bg-light-success border-success">
              <div class="card-body text-center">
                <i class="ti ti-check fs-3 text-success"></i>
                <h6 class="card-title mt-2">Completed</h6>
                <p class="card-text display-6 fw-semibold">18</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card bg-light-warning border-warning">
              <div class="card-body text-center">
                <i class="ti ti-clock fs-3 text-warning"></i>
                <h6 class="card-title mt-2">In Progress</h6>
                <p class="card-text display-6 fw-semibold">4</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card bg-light-danger border-danger">
              <div class="card-body text-center">
                <i class="ti ti-alert-circle fs-3 text-danger"></i>
                <h6 class="card-title mt-2">Overdue</h6>
                <p class="card-text display-6 fw-semibold">2</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Task Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="completed">Completed</option>
                      <option value="in-progress">In Progress</option>
                      <option value="pending">Pending</option>
                      <option value="overdue">Overdue</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Priority</label>
                    <select class="form-select" id="priorityFilter">
                      <option value="">All Priorities</option>
                      <option value="high">High</option>
                      <option value="medium">Medium</option>
                      <option value="low">Low</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Date Range</label>
                    <select class="form-select" id="dateFilter">
                      <option value="">All Time</option>
                      <option value="today">Today</option>
                      <option value="week">This Week</option>
                      <option value="month">This Month</option>
                      <option value="overdue">Overdue</option>
                    </select>
                  </div>
                  <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-outline-secondary me-2" id="resetFilter">Reset</button>
                    <button class="btn btn-primary" id="applyFilter">Apply</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Tasks Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="tasksTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAllTasks">
                          </div>
                        </th>
                        <th>Task</th>
                        <th>Project</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Progress</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1">
                          </div>
                        </td>
                        <td>
                          <div>
                            <h6 class="mb-0">Implement new user dashboard</h6>
                            <small class="text-muted">Update UI with new design</small>
                          </div>
                        </td>
                        <td>Dashboard Redesign</td>
                        <td><span class="badge bg-light-danger text-danger">High</span></td>
                        <td><span class="task-status in-progress">In Progress</span></td>
                        <td>Dec 20, 2023</td>
                        <td>
                          <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 65%"></div>
                          </div>
                          <small class="text-muted">65%</small>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="taskActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="taskActions1">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check fs-6 me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="2">
                          </div>
                        </td>
                        <td>
                          <div>
                            <h6 class="mb-0">Review security protocols</h6>
                            <small class="text-muted">Audit system security</small>
                          </div>
                        </td>
                        <td>Security Audit</td>
                        <td><span class="badge bg-light-warning text-warning">Medium</span></td>
                        <td><span class="task-status pending">Pending</span></td>
                        <td>Dec 22, 2023</td>
                        <td>
                          <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 10%"></div>
                          </div>
                          <small class="text-muted">10%</small>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="taskActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="taskActions2">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check fs-6 me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="3">
                          </div>
                        </td>
                        <td>
                          <div>
                            <h6 class="mb-0">Update payment gateway integration</h6>
                            <small class="text-muted">Add support for new payment methods</small>
                          </div>
                        </td>
                        <td>Payment System</td>
                        <td><span class="badge bg-light-danger text-danger">High</span></td>
                        <td><span class="task-status completed">Completed</span></td>
                        <td>Dec 15, 2023</td>
                        <td>
                          <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                          </div>
                          <small class="text-muted">100%</small>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="taskActions3" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="taskActions3">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check fs-6 me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="4">
                          </div>
                        </td>
                        <td>
                          <div>
                            <h6 class="mb-0">Prepare Q4 financial report</h6>
                            <small class="text-muted">Compile financial data for review</small>
                          </div>
                        </td>
                        <td>Financial Reports</td>
                        <td><span class="badge bg-light-success text-success">Low</span></td>
                        <td><span class="task-status pending">Pending</span></td>
                        <td>Jan 5, 2024</td>
                        <td>
                          <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 0%"></div>
                          </div>
                          <small class="text-muted">0%</small>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="taskActions4" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="taskActions4">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check fs-6 me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="5">
                          </div>
                        </td>
                        <td>
                          <div>
                            <h6 class="mb-0">Optimize database queries</h6>
                            <small class="text-muted">Improve performance of slow queries</small>
                          </div>
                        </td>
                        <td>Performance</td>
                        <td><span class="badge bg-light-warning text-warning">Medium</span></td>
                        <td><span class="task-status in-progress">In Progress</span></td>
                        <td>Dec 25, 2023</td>
                        <td>
                          <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 30%"></div>
                          </div>
                          <small class="text-muted">30%</small>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="taskActions5" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="taskActions5">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check fs-6 me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="6">
                          </div>
                        </td>
                        <td>
                          <div>
                            <h6 class="mb-0">Client onboarding process</h6>
                            <small class="text-muted">Update onboarding documentation</small>
                          </div>
                        </td>
                        <td>Client Services</td>
                        <td><span class="badge bg-light-danger text-danger">High</span></td>
                        <td><span class="task-status overdue">Overdue</span></td>
                        <td>Dec 10, 2023</td>
                        <td>
                          <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 25%"></div>
                          </div>
                          <small class="text-muted">25%</small>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="taskActions6" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="taskActions6">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check fs-6 me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="7">
                          </div>
                        </td>
                        <td>
                          <div>
                            <h6 class="mb-0">Implement backup system</h6>
                            <small class="text-muted">Set up automated backup solution</small>
                          </div>
                        </td>
                        <td>Infrastructure</td>
                        <td><span class="badge bg-light-success text-success">Low</span></td>
                        <td><span class="task-status pending">Pending</span></td>
                        <td>Jan 10, 2024</td>
                        <td>
                          <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 0%"></div>
                          </div>
                          <small class="text-muted">0%</small>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="taskActions7" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="taskActions7">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check fs-6 me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="8">
                          </div>
                        </td>
                        <td>
                          <div>
                            <h6 class="mb-0">Update API documentation</h6>
                            <small class="text-muted">Document new API endpoints</small>
                          </div>
                        </td>
                        <td>Documentation</td>
                        <td><span class="badge bg-light-warning text-warning">Medium</span></td>
                        <td><span class="task-status completed">Completed</span></td>
                        <td>Dec 18, 2023</td>
                        <td>
                          <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                          </div>
                          <small class="text-muted">100%</small>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="taskActions8" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="taskActions8">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check fs-6 me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                
                <!-- Bulk Actions for Tasks -->
                <div class="row mt-3">
                  <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                      <div>
                        <select class="form-select d-inline-block w-auto me-2">
                          <option>Bulk Actions</option>
                          <option>Mark as Complete</option>
                          <option>Mark as In Progress</option>
                          <option>Delete Selected</option>
                        </select>
                        <button class="btn btn-primary">Apply</button>
                      </div>
                      <div>
                        <span class="text-muted">Showing 1 to 8 of 24 entries</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Create Task Modal -->
      <div class="modal fade" id="createTaskModal" tabindex="-1" aria-labelledby="createTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createTaskModalLabel">Create New Task</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="taskTitle" class="form-label">Task Title</label>
                      <input type="text" class="form-control" id="taskTitle" placeholder="Enter task title">
                    </div>
                    <div class="mb-3">
                      <label for="taskProject" class="form-label">Project</label>
                      <select class="form-select" id="taskProject">
                        <option value="">Select a project</option>
                        <option value="dashboard">Dashboard Redesign</option>
                        <option value="security">Security Audit</option>
                        <option value="payment">Payment System</option>
                        <option value="financial">Financial Reports</option>
                        <option value="performance">Performance</option>
                        <option value="client">Client Services</option>
                        <option value="infrastructure">Infrastructure</option>
                        <option value="documentation">Documentation</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="taskPriority" class="form-label">Priority</label>
                      <select class="form-select" id="taskPriority">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="taskDescription" class="form-label">Description</label>
                      <textarea class="form-control" id="taskDescription" rows="3" placeholder="Enter task description"></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="taskDueDate" class="form-label">Due Date</label>
                      <input type="date" class="form-control" id="taskDueDate">
                    </div>
                    <div class="mb-3">
                      <label for="taskAssignee" class="form-label">Assignee</label>
                      <select class="form-select" id="taskAssignee">
                        <option value="me" selected>Mathew (Me)</option>
                        <option value="john">John Doe</option>
                        <option value="jane">Jane Smith</option>
                        <option value="bob">Bob Johnson</option>
                      </select>
                    </div>
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="saveTask">Create Task</button>
            </div>
          </div>
        </div>
      </div>
      
     <?php include('components/footer.php'); ?>
      </div>
    </div>
  </div>
 <?php include('components/scripts.php'); ?>
 <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
 <script>
   $(document).ready(function() {
     // Initialize DataTables
     $('#tasksTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[5, "asc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 7] }
       ],
       "language": {
         "search": "Search tasks:",
         "lengthMenu": "Show _MENU_ tasks per page",
         "info": "Showing _START_ to _END_ of _TOTAL_ tasks",
         "infoEmpty": "Showing 0 to 0 of 0 tasks",
         "infoFiltered": "(filtered from _MAX_ total tasks)",
         "paginate": {
           "first": "First",
           "last": "Last",
           "next": "Next",
           "previous": "Previous"
         }
       }
     });
     
     // Select all checkboxes
     $('#selectAllTasks').click(function() {
       var checked = $(this).prop('checked');
       $('#tasksTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#tasksTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAllTasks').prop('checked', false);
       }
     });
     
     // Save task button
     $('#saveTask').on('click', function() {
       // In a real implementation, this would save the task
       // For now, just show a success message and close the modal
       alert('Task created successfully!');
       $('#createTaskModal').modal('hide');
     });
     
     // Filter functionality
     $('#statusFilter, #priorityFilter, #dateFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var status = $('#statusFilter').val();
       var priority = $('#priorityFilter').val();
       var date = $('#dateFilter').val();
       
       console.log('Filtering by: Status=' + status + ', Priority=' + priority + ', Date=' + date);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var status = $('#statusFilter').val();
       var priority = $('#priorityFilter').val();
       var date = $('#dateFilter').val();
       
       console.log('Applying filters: Status=' + status + ', Priority=' + priority + ', Date=' + date);
     });
     
     $('#resetFilter').click(function() {
       $('#statusFilter').val('');
       $('#priorityFilter').val('');
       $('#dateFilter').val('');
       
       // Reset the table filters
       console.log('Filters reset');
     });
   });
 </script>
</body>

</html>