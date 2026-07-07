<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Invoices</title>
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
    .invoice-status-badge {
      font-size: 0.75rem;
    }
    .payment-status-badge {
      font-size: 0.75rem;
    }
    .invoice-amount {
      font-weight: 600;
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
                    <h3 class="card-title mb-0">Invoices Management</h3>
                    <p class="text-muted mb-0">Manage all customer invoices and payments</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createInvoiceModal">
                      <i class="ti ti-plus me-1"></i> Add New Invoice
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Invoice Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="Paid">Paid</option>
                      <option value="Pending">Pending</option>
                      <option value="Overdue">Overdue</option>
                      <option value="Cancelled">Cancelled</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Customer</label>
                    <select class="form-select" id="customerFilter">
                      <option value="">All Customers</option>
                      <option value="John Smith">John Smith</option>
                      <option value="Sarah Johnson">Sarah Johnson</option>
                      <option value="Michael Brown">Michael Brown</option>
                      <option value="Emily Davis">Emily Davis</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Payment Status</label>
                    <select class="form-select" id="paymentFilter">
                      <option value="">All Payments</option>
                      <option value="Paid">Paid</option>
                      <option value="Pending">Pending</option>
                      <option value="Failed">Failed</option>
                      <option value="Refunded">Refunded</option>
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
        
        <!-- Invoices Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="invoicesTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>Invoice ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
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
                        <td><span class="badge bg-light-primary text-primary">#INV-001</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-1.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">John Smith</h6>
                              <small class="text-muted">john@company.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="invoice-amount">$2,499.00</span></td>
                        <td>
                          <span class="badge bg-light-success text-success invoice-status-badge">Paid</span><br>
                          <span class="badge bg-light-success text-success payment-status-badge">Paid</span>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="invoiceActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="invoiceActions1">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Download</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#INV-002</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-2.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Sarah Johnson</h6>
                              <small class="text-muted">sarah@business.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="invoice-amount">$1,299.00</span></td>
                        <td>
                          <span class="badge bg-light-success text-success invoice-status-badge">Paid</span><br>
                          <span class="badge bg-light-success text-success payment-status-badge">Paid</span>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="invoiceActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="invoiceActions2">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Download</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#INV-003</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-3.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Michael Brown</h6>
                              <small class="text-muted">michael@startup.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="invoice-amount">$4,999.00</span></td>
                        <td>
                          <span class="badge bg-light-warning text-warning invoice-status-badge">Pending</span><br>
                          <span class="badge bg-light-warning text-warning payment-status-badge">Pending</span>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="invoiceActions3" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="invoiceActions3">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Download</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#INV-004</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-4.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Emily Davis</h6>
                              <small class="text-muted">emily@agency.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="invoice-amount">$899.00</span></td>
                        <td>
                          <span class="badge bg-light-success text-success invoice-status-badge">Paid</span><br>
                          <span class="badge bg-light-success text-success payment-status-badge">Paid</span>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="invoiceActions4" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="invoiceActions4">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Download</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#INV-005</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-5.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Robert Wilson</h6>
                              <small class="text-muted">robert@enterprise.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="invoice-amount">$3,599.00</span></td>
                        <td>
                          <span class="badge bg-light-danger text-danger invoice-status-badge">Overdue</span><br>
                          <span class="badge bg-light-danger text-danger payment-status-badge">Failed</span>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="invoiceActions5" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="invoiceActions5">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Download</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#INV-006</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-6.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Jennifer Lee</h6>
                              <small class="text-muted">jennifer@corp.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="invoice-amount">$1,799.00</span></td>
                        <td>
                          <span class="badge bg-light-success text-success invoice-status-badge">Paid</span><br>
                          <span class="badge bg-light-success text-success payment-status-badge">Paid</span>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="invoiceActions6" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="invoiceActions6">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Download</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#INV-007</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-7.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">David Miller</h6>
                              <small class="text-muted">david@tech.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="invoice-amount">$2,299.00</span></td>
                        <td>
                          <span class="badge bg-light-warning text-warning invoice-status-badge">Pending</span><br>
                          <span class="badge bg-light-warning text-warning payment-status-badge">Pending</span>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="invoiceActions7" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="invoiceActions7">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Download</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#INV-008</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-8.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Amanda Taylor</h6>
                              <small class="text-muted">amanda@company.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="invoice-amount">$5,999.00</span></td>
                        <td>
                          <span class="badge bg-light-danger text-danger invoice-status-badge">Cancelled</span><br>
                          <span class="badge bg-light-danger text-danger payment-status-badge">Refunded</span>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="invoiceActions8" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="invoiceActions8">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Download</a></li>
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
                  <option>Mark as Paid</option>
                  <option>Mark as Pending</option>
                  <option>Send Reminder</option>
                  <option>Cancel Invoice</option>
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
      
      <!-- Create Invoice Modal -->
      <div class="modal fade" id="createInvoiceModal" tabindex="-1" aria-labelledby="createInvoiceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createInvoiceModalLabel">Add New Invoice</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="invoiceCustomer" class="form-label">Customer</label>
                      <select class="form-select" id="invoiceCustomer">
                        <option selected>Select customer</option>
                        <option value="1">John Smith</option>
                        <option value="2">Sarah Johnson</option>
                        <option value="3">Michael Brown</option>
                        <option value="4">Emily Davis</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="invoiceStatus" class="form-label">Status</label>
                      <select class="form-select" id="invoiceStatus">
                        <option value="pending" selected>Pending</option>
                        <option value="paid">Paid</option>
                        <option value="overdue">Overdue</option>
                        <option value="cancelled">Cancelled</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="invoicePaymentStatus" class="form-label">Payment Status</label>
                      <select class="form-select" id="invoicePaymentStatus">
                        <option value="pending" selected>Pending</option>
                        <option value="paid">Paid</option>
                        <option value="failed">Failed</option>
                        <option value="refunded">Refunded</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="invoiceAmount" class="form-label">Amount ($)</label>
                      <input type="number" class="form-control" id="invoiceAmount" placeholder="Enter amount" step="0.01" min="0">
                    </div>
                    <div class="mb-3">
                      <label for="invoiceDate" class="form-label">Invoice Date</label>
                      <input type="date" class="form-control" id="invoiceDate">
                    </div>
                    <div class="mb-3">
                      <label for="invoiceDueDate" class="form-label">Due Date</label>
                      <input type="date" class="form-control" id="invoiceDueDate">
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="invoiceDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="invoiceDescription" rows="3" placeholder="Enter invoice description"></textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary">Add Invoice</button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Edit Invoice Modal -->
      <div class="modal fade" id="editInvoiceModal" tabindex="-1" aria-labelledby="editInvoiceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editInvoiceModalLabel">Edit Invoice</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editInvoiceCustomer" class="form-label">Customer</label>
                      <select class="form-select" id="editInvoiceCustomer">
                        <option value="1" selected>John Smith</option>
                        <option value="2">Sarah Johnson</option>
                        <option value="3">Michael Brown</option>
                        <option value="4">Emily Davis</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editInvoiceStatus" class="form-label">Status</label>
                      <select class="form-select" id="editInvoiceStatus">
                        <option value="pending">Pending</option>
                        <option value="paid" selected>Paid</option>
                        <option value="overdue">Overdue</option>
                        <option value="cancelled">Cancelled</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editInvoicePaymentStatus" class="form-label">Payment Status</label>
                      <select class="form-select" id="editInvoicePaymentStatus">
                        <option value="pending">Pending</option>
                        <option value="paid" selected>Paid</option>
                        <option value="failed">Failed</option>
                        <option value="refunded">Refunded</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editInvoiceAmount" class="form-label">Amount ($)</label>
                      <input type="number" class="form-control" id="editInvoiceAmount" value="2499.00" step="0.01" min="0">
                    </div>
                    <div class="mb-3">
                      <label for="editInvoiceDate" class="form-label">Invoice Date</label>
                      <input type="date" class="form-control" id="editInvoiceDate" value="2025-01-10">
                    </div>
                    <div class="mb-3">
                      <label for="editInvoiceDueDate" class="form-label">Due Date</label>
                      <input type="date" class="form-control" id="editInvoiceDueDate" value="2025-02-10">
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="editInvoiceDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="editInvoiceDescription" rows="3">Web development services for e-commerce platform with responsive design and payment integration.</textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success">Update Invoice</button>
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
     $('#invoicesTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[4, "desc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 5] }
       ],
       "language": {
         "search": "Search invoices:",
         "lengthMenu": "Show _MENU_ invoices per page",
         "info": "Showing _START_ to _END_ of _TOTAL_ invoices",
         "infoEmpty": "Showing 0 to 0 of 0 invoices",
         "infoFiltered": "(filtered from _MAX_ total invoices)",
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
       $('#invoicesTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#invoicesTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Filter functionality
     $('#statusFilter, #customerFilter, #paymentFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var status = $('#statusFilter').val();
       var customer = $('#customerFilter').val();
       var payment = $('#paymentFilter').val();
       
       console.log('Filtering by: Status=' + status + ', Customer=' + customer + ', Payment=' + payment);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var status = $('#statusFilter').val();
       var customer = $('#customerFilter').val();
       var payment = $('#paymentFilter').val();
       
       console.log('Applying filters: Status=' + status + ', Customer=' + customer + ', Payment=' + payment);
     });
     
     $('#resetFilter').click(function() {
       $('#statusFilter').val('');
       $('#customerFilter').val('');
       $('#paymentFilter').val('');
       
       // Reset the table filters
       console.log('Filters reset');
     });
   });
 </script>
</body>

</html>