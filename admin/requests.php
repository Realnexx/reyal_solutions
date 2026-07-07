<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Requests</title>
<?php include('components/links.php'); ?>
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
    .request-status-badge {
      font-size: 0.75rem;
    }
    .request-type-badge {
      font-size: 0.75rem;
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
                    <h3 class="card-title mb-0">Requests Management</h3>
                    <p class="text-muted mb-0">Manage all user requests and inquiries</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRequestModal">
                      <i class="ti ti-plus me-1"></i> Add New Request
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Request Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="Pending">Pending</option>
                      <option value="In Progress">In Progress</option>
                      <option value="Completed">Completed</option>
                      <option value="Cancelled">Cancelled</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select class="form-select" id="typeFilter">
                      <option value="">All Types</option>
                      <option value="Support">Support</option>
                      <option value="Consultation">Consultation</option>
                      <option value="Quote">Quote</option>
                      <option value="Demo">Demo</option>
                      <option value="Feedback">Feedback</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Priority</label>
                    <select class="form-select" id="priorityFilter">
                      <option value="">All Priorities</option>
                      <option value="High">High</option>
                      <option value="Medium">Medium</option>
                      <option value="Low">Low</option>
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
        
        <!-- Requests Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="requestsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>Request ID</th>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Status</th>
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
                        <td><span class="badge bg-light-primary text-primary">#REQ-001</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-1.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">John Smith</h6>
                              <small class="text-muted">john@company.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="badge bg-light-info text-info request-type-badge">Support</span></td>
                        <td><span class="badge bg-light-warning text-warning request-status-badge">In Progress</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="requestActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="requestActions1">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#REQ-002</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-2.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Sarah Johnson</h6>
                              <small class="text-muted">sarah@business.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="badge bg-light-info text-info request-type-badge">Consultation</span></td>
                        <td><span class="badge bg-light-success text-success request-status-badge">Completed</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="requestActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="requestActions2">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#REQ-003</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-3.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Michael Brown</h6>
                              <small class="text-muted">michael@startup.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="badge bg-light-info text-info request-type-badge">Quote</span></td>
                        <td><span class="badge bg-light-primary text-primary request-status-badge">Pending</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="requestActions3" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="requestActions3">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#REQ-004</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-4.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Emily Davis</h6>
                              <small class="text-muted">emily@agency.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="badge bg-light-info text-info request-type-badge">Demo</span></td>
                        <td><span class="badge bg-light-success text-success request-status-badge">Completed</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="requestActions4" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="requestActions4">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#REQ-005</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-5.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Robert Wilson</h6>
                              <small class="text-muted">robert@enterprise.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="badge bg-light-info text-info request-type-badge">Support</span></td>
                        <td><span class="badge bg-light-warning text-warning request-status-badge">In Progress</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="requestActions5" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="requestActions5">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#REQ-006</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-6.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Jennifer Lee</h6>
                              <small class="text-muted">jennifer@corp.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="badge bg-light-info text-info request-type-badge">Feedback</span></td>
                        <td><span class="badge bg-light-primary text-primary request-status-badge">Pending</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="requestActions6" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="requestActions6">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#REQ-007</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-7.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">David Miller</h6>
                              <small class="text-muted">david@tech.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="badge bg-light-info text-info request-type-badge">Support</span></td>
                        <td><span class="badge bg-light-success text-success request-status-badge">Completed</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="requestActions7" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="requestActions7">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#REQ-008</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-8.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Amanda Taylor</h6>
                              <small class="text-muted">amanda@company.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="badge bg-light-info text-info request-type-badge">Consultation</span></td>
                        <td><span class="badge bg-light-warning text-warning request-status-badge">In Progress</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="requestActions8" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="requestActions8">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Complete</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Bulk Actions -->
        <div class="row mt-3">
          <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <select class="form-select d-inline-block w-auto me-2">
                  <option>Bulk Actions</option>
                  <option>Mark as Completed</option>
                  <option>Mark as In Progress</option>
                  <option>Cancel Requests</option>
                  <option>Delete</option>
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
      
      <!-- Create Request Modal -->
      <div class="modal fade" id="createRequestModal" tabindex="-1" aria-labelledby="createRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createRequestModalLabel">Add New Request</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="requestCustomer" class="form-label">Customer</label>
                      <select class="form-select" id="requestCustomer">
                        <option selected>Select customer</option>
                        <option value="1">John Smith</option>
                        <option value="2">Sarah Johnson</option>
                        <option value="3">Michael Brown</option>
                        <option value="4">Emily Davis</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="requestType" class="form-label">Request Type</label>
                      <select class="form-select" id="requestType">
                        <option selected>Select type</option>
                        <option value="support">Support</option>
                        <option value="consultation">Consultation</option>
                        <option value="quote">Quote</option>
                        <option value="demo">Demo</option>
                        <option value="feedback">Feedback</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="requestPriority" class="form-label">Priority</label>
                      <select class="form-select" id="requestPriority">
                        <option value="high">High</option>
                        <option value="medium" selected>Medium</option>
                        <option value="low">Low</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="requestSubject" class="form-label">Subject</label>
                      <input type="text" class="form-control" id="requestSubject" placeholder="Enter request subject">
                    </div>
                    <div class="mb-3">
                      <label for="requestDescription" class="form-label">Description</label>
                      <textarea class="form-control" id="requestDescription" rows="3" placeholder="Enter request details"></textarea>
                    </div>
                    <div class="mb-3">
                      <label for="requestStatus" class="form-label">Status</label>
                      <select class="form-select" id="requestStatus">
                        <option value="pending" selected>Pending</option>
                        <option value="in-progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                      </select>
                    </div>
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary">Add Request</button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Edit Request Modal -->
      <div class="modal fade" id="editRequestModal" tabindex="-1" aria-labelledby="editRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editRequestModalLabel">Edit Request</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editRequestCustomer" class="form-label">Customer</label>
                      <select class="form-select" id="editRequestCustomer">
                        <option value="1" selected>John Smith</option>
                        <option value="2">Sarah Johnson</option>
                        <option value="3">Michael Brown</option>
                        <option value="4">Emily Davis</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editRequestType" class="form-label">Request Type</label>
                      <select class="form-select" id="editRequestType">
                        <option value="support">Support</option>
                        <option value="consultation">Consultation</option>
                        <option value="quote" selected>Quote</option>
                        <option value="demo">Demo</option>
                        <option value="feedback">Feedback</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editRequestPriority" class="form-label">Priority</label>
                      <select class="form-select" id="editRequestPriority">
                        <option value="high">High</option>
                        <option value="medium" selected>Medium</option>
                        <option value="low">Low</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editRequestSubject" class="form-label">Subject</label>
                      <input type="text" class="form-control" id="editRequestSubject" value="Website Redesign Quote">
                    </div>
                    <div class="mb-3">
                      <label for="editRequestDescription" class="form-label">Description</label>
                      <textarea class="form-control" id="editRequestDescription" rows="3">Customer is looking for a quote to redesign their company website with modern design and responsive functionality.</textarea>
                    </div>
                    <div class="mb-3">
                      <label for="editRequestStatus" class="form-label">Status</label>
                      <select class="form-select" id="editRequestStatus">
                        <option value="pending">Pending</option>
                        <option value="in-progress" selected>In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                      </select>
                    </div>
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success">Update Request</button>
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
     // Initialize DataTable
     $('#requestsTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[4, "desc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 5] }
       ],
       "language": {
         "search": "Search requests:",
         "lengthMenu": "Show _MENU_ requests per page",
         "info": "Showing _START_ to _END_ of _TOTAL_ requests",
         "infoEmpty": "Showing 0 to 0 of 0 requests",
         "infoFiltered": "(filtered from _MAX_ total requests)",
         "paginate": {
           "first": "First",
           "last": "Last",
           "next": "Next",
           "previous": "Previous"
         }
       }
     });
     
     // Select all checkboxes
     $('#selectAll').click(function() {
       var checked = $(this).prop('checked');
       $('#requestsTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#requestsTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Filter functionality
     $('#statusFilter, #typeFilter, #priorityFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var status = $('#statusFilter').val();
       var type = $('#typeFilter').val();
       var priority = $('#priorityFilter').val();
       
       console.log('Filtering by: Status=' + status + ', Type=' + type + ', Priority=' + priority);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var status = $('#statusFilter').val();
       var type = $('#typeFilter').val();
       var priority = $('#priorityFilter').val();
       
       console.log('Applying filters: Status=' + status + ', Type=' + type + ', Priority=' + priority);
     });
     
     $('#resetFilter').click(function() {
       $('#statusFilter').val('');
       $('#typeFilter').val('');
       $('#priorityFilter').val('');
       
       // Reset the table filters
       console.log('Filters reset');
     });
   });
 </script>
</body>

</html>