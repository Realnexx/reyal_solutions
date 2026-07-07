<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Projects</title>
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
    .project-status-badge {
      font-size: 0.75rem;
    }
    .project-priority-badge {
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
                    <h3 class="card-title mb-0">Projects Management</h3>
                    <p class="text-muted mb-0">Manage all customer projects</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                      <i class="ti ti-plus me-1"></i> Add New Project
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Project Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="Active">Active</option>
                      <option value="Completed">Completed</option>
                      <option value="On Hold">On Hold</option>
                      <option value="Cancelled">Cancelled</option>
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
                  <div class="col-md-3">
                    <label class="form-label">Client</label>
                    <select class="form-select" id="clientFilter">
                      <option value="">All Clients</option>
                      <option value="John Smith">John Smith</option>
                      <option value="Sarah Johnson">Sarah Johnson</option>
                      <option value="Michael Brown">Michael Brown</option>
                      <option value="Emily Davis">Emily Davis</option>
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
        
        <!-- Projects Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="projectsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>Project Name</th>
                        <th>Client</th>
                        <th>Progress</th>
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-1.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">E-commerce Platform</h6>
                              <small class="text-muted">Acme Corp</small>
                            </div>
                          </div>
                        </td>
                        <td>John Smith</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-success" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">65%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-light-success text-success project-status-badge">Active</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="projectActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="projectActions1">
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-2.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Mobile App Development</h6>
                              <small class="text-muted">Globex Inc</small>
                            </div>
                          </div>
                        </td>
                        <td>Sarah Johnson</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-success" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">40%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-light-success text-success project-status-badge">Active</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="projectActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="projectActions2">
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-3.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Brand Identity Design</h6>
                              <small class="text-muted">Wayne Enterprises</small>
                            </div>
                          </div>
                        </td>
                        <td>Michael Brown</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-success" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">80%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-light-success text-success project-status-badge">Active</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="projectActions3" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="projectActions3">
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-4.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">SEO Optimization</h6>
                              <small class="text-muted">Stark Industries</small>
                            </div>
                          </div>
                        </td>
                        <td>Emily Davis</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">100%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-light-success text-success project-status-badge">Completed</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="projectActions4" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="projectActions4">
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-5.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Cloud Migration</h6>
                              <small class="text-muted">Acme Corp</small>
                            </div>
                          </div>
                        </td>
                        <td>Robert Wilson</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-warning" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">20%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-light-warning text-warning project-status-badge">On Hold</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="projectActions5" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="projectActions5">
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-6.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">CRM Implementation</h6>
                              <small class="text-muted">Globex Inc</small>
                            </div>
                          </div>
                        </td>
                        <td>Jennifer Lee</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-success" role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">55%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-light-success text-success project-status-badge">Active</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="projectActions6" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="projectActions6">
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-7.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Website Redesign</h6>
                              <small class="text-muted">Wayne Enterprises</small>
                            </div>
                          </div>
                        </td>
                        <td>David Miller</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-success" role="progressbar" style="width: 30%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">30%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-light-success text-success project-status-badge">Active</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="projectActions7" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="projectActions7">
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-8.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Data Analytics Platform</h6>
                              <small class="text-muted">Stark Industries</small>
                            </div>
                          </div>
                        </td>
                        <td>Amanda Taylor</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-danger" role="progressbar" style="width: 15%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">15%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-light-danger text-danger project-status-badge">Cancelled</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="projectActions8" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="projectActions8">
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
                  <option>Mark as Active</option>
                  <option>Mark as Completed</option>
                  <option>Mark as On Hold</option>
                  <option>Cancel Projects</option>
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
      
      <!-- Create Project Modal -->
      <div class="modal fade" id="createProjectModal" tabindex="-1" aria-labelledby="createProjectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createProjectModalLabel">Add New Project</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="projectName" class="form-label">Project Name</label>
                      <input type="text" class="form-control" id="projectName" placeholder="Enter project name">
                    </div>
                    <div class="mb-3">
                      <label for="projectClient" class="form-label">Client</label>
                      <select class="form-select" id="projectClient">
                        <option selected>Select client</option>
                        <option value="1">John Smith</option>
                        <option value="2">Sarah Johnson</option>
                        <option value="3">Michael Brown</option>
                        <option value="4">Emily Davis</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="projectPriority" class="form-label">Priority</label>
                      <select class="form-select" id="projectPriority">
                        <option value="high">High</option>
                        <option value="medium" selected>Medium</option>
                        <option value="low">Low</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="projectStatus" class="form-label">Status</label>
                      <select class="form-select" id="projectStatus">
                        <option value="active" selected>Active</option>
                        <option value="completed">Completed</option>
                        <option value="on-hold">On Hold</option>
                        <option value="cancelled">Cancelled</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="projectManager" class="form-label">Project Manager</label>
                      <select class="form-select" id="projectManager">
                        <option selected>Select manager</option>
                        <option value="1">John Doe</option>
                        <option value="2">Jane Smith</option>
                        <option value="3">Bob Johnson</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="projectBudget" class="form-label">Budget ($)</label>
                      <input type="number" class="form-control" id="projectBudget" placeholder="Enter budget" step="0.01" min="0">
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="projectDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="projectDescription" rows="3" placeholder="Enter project description"></textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary">Add Project</button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Edit Project Modal -->
      <div class="modal fade" id="editProjectModal" tabindex="-1" aria-labelledby="editProjectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editProjectModalLabel">Edit Project</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editProjectName" class="form-label">Project Name</label>
                      <input type="text" class="form-control" id="editProjectName" value="E-commerce Platform">
                    </div>
                    <div class="mb-3">
                      <label for="editProjectClient" class="form-label">Client</label>
                      <select class="form-select" id="editProjectClient">
                        <option value="1" selected>John Smith</option>
                        <option value="2">Sarah Johnson</option>
                        <option value="3">Michael Brown</option>
                        <option value="4">Emily Davis</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editProjectPriority" class="form-label">Priority</label>
                      <select class="form-select" id="editProjectPriority">
                        <option value="high">High</option>
                        <option value="medium" selected>Medium</option>
                        <option value="low">Low</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editProjectStatus" class="form-label">Status</label>
                      <select class="form-select" id="editProjectStatus">
                        <option value="active" selected>Active</option>
                        <option value="completed">Completed</option>
                        <option value="on-hold">On Hold</option>
                        <option value="cancelled">Cancelled</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editProjectManager" class="form-label">Project Manager</label>
                      <select class="form-select" id="editProjectManager">
                        <option value="1" selected>John Doe</option>
                        <option value="2">Jane Smith</option>
                        <option value="3">Bob Johnson</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editProjectBudget" class="form-label">Budget ($)</label>
                      <input type="number" class="form-control" id="editProjectBudget" value="25000.00" step="0.01" min="0">
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="editProjectDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="editProjectDescription" rows="3">Development of a full-featured e-commerce platform with payment integration and inventory management.</textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success">Update Project</button>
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
     $('#projectsTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[4, "desc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 5] }
       ],
       "language": {
         "search": "Search projects:",
         "lengthMenu": "Show _MENU_ projects per page",
         "info": "Showing _START_ to _END_ of _TOTAL_ projects",
         "infoEmpty": "Showing 0 to 0 of 0 projects",
         "infoFiltered": "(filtered from _MAX_ total projects)",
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
       $('#projectsTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#projectsTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Filter functionality
     $('#statusFilter, #priorityFilter, #clientFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var status = $('#statusFilter').val();
       var priority = $('#priorityFilter').val();
       var client = $('#clientFilter').val();
       
       console.log('Filtering by: Status=' + status + ', Priority=' + priority + ', Client=' + client);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var status = $('#statusFilter').val();
       var priority = $('#priorityFilter').val();
       var client = $('#clientFilter').val();
       
       console.log('Applying filters: Status=' + status + ', Priority=' + priority + ', Client=' + client);
     });
     
     $('#resetFilter').click(function() {
       $('#statusFilter').val('');
       $('#priorityFilter').val('');
       $('#clientFilter').val('');
       
       // Reset the table filters
       console.log('Filters reset');
     });
   });
 </script>
</body>

</html>