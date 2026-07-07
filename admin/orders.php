<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Orders</title>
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
    .order-status-badge {
      font-size: 0.75rem;
    }
    .payment-status-badge {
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
                    <h3 class="card-title mb-0">Orders Management</h3>
                    <p class="text-muted mb-0">Manage all customer orders and purchases</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createOrderModal">
                      <i class="ti ti-plus me-1"></i> Add New Order
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Order Filters -->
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
                      <option value="Processing">Processing</option>
                      <option value="Shipped">Shipped</option>
                      <option value="Delivered">Delivered</option>
                      <option value="Cancelled">Cancelled</option>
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
                  <div class="col-md-3">
                    <label class="form-label">Order Type</label>
                    <select class="form-select" id="typeFilter">
                      <option value="">All Types</option>
                      <option value="Ready-Made">Ready-Made System</option>
                      <option value="Custom">Custom Product</option>
                      <option value="Service">Service</option>
                      <option value="Subscription">Subscription</option>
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
        
        <!-- Orders Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="ordersTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Product/Type</th>
                        <th>Qty</th>
                        <th>Total</th>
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
                        <td><span class="badge bg-light-primary text-primary">#ORD-001</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-1.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">John Smith</h6>
                              <small class="text-muted">john@company.com</small>
                            </div>
                          </div>
                        </td>
                        <td>Ready-Made System</td>
                        <td>1</td>
                        <td>$2,499.00</td>
                        <td>
                          <span class="badge bg-light-warning text-warning order-status-badge">Processing</span><br>
                          <span class="badge bg-light-success text-success payment-status-badge">GCash</span>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="orderActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="orderActions1">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-truck me-2"></i>Ship</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#ORD-002</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-2.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Sarah Johnson</h6>
                              <small class="text-muted">sarah@business.com</small>
                            </div>
                          </div>
                        </td>
                        <td>Custom Product</td>
                        <td>2</td>
                        <td>$1,299.00</td>
                        <td>
                          <span class="badge bg-light-success text-success order-status-badge">Delivered</span><br>
                          <span class="badge bg-light-success text-success payment-status-badge">Bank Transfer</span>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="orderActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="orderActions2">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-truck me-2"></i>Ship</a></li>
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
                  <option>Mark as Processing</option>
                  <option>Mark as Shipped</option>
                  <option>Mark as Delivered</option>
                  <option>Cancel Orders</option>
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
      
      <!-- Create Order Modal -->
      <div class="modal fade" id="createOrderModal" tabindex="-1" aria-labelledby="createOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createOrderModalLabel">Add New Order</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="orderNumber" class="form-label">Order Number</label>
                      <input type="text" class="form-control" id="orderNumber" placeholder="e.g. #ORD-1001">
                    </div>
                    <div class="mb-3">
                      <label for="orderCustomer" class="form-label">Customer</label>
                      <select class="form-select" id="orderCustomer">
                        <option selected>Select customer</option>
                        <option value="1">John Smith</option>
                        <option value="2">Sarah Johnson</option>
                        <option value="3">Michael Brown</option>
                        <option value="4">Emily Davis</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="orderType" class="form-label">Order Type</label>
                      <select class="form-select" id="orderType">
                        <option selected>Select type</option>
                        <option value="ready-made">Ready-Made System</option>
                        <option value="custom">Custom Product</option>
                        <option value="service">Service</option>
                        <option value="subscription">Subscription</option>
                      </select>
                    </div>
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="orderQuantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="orderQuantity" value="1" min="1">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label for="orderPaymentMethod" class="form-label">Payment Method</label>
                        <select class="form-select" id="orderPaymentMethod">
                          <option value="gcash">GCash</option>
                          <option value="bank_transfer">Bank Transfer</option>
                          <option value="paypal">PayPal</option>
                          <option value="cash">Cash</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="orderSubtotal" class="form-label">Subtotal ($)</label>
                        <input type="number" class="form-control" id="orderSubtotal" placeholder="0.00" step="0.01">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label for="orderShipping" class="form-label">Shipping ($)</label>
                        <input type="number" class="form-control" id="orderShipping" placeholder="0.00" step="0.01">
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="orderCoupon" class="form-label">Coupon Code</label>
                        <input type="text" class="form-control" id="orderCoupon" placeholder="None">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label for="orderAmount" class="form-label">Total Amount ($)</label>
                        <input type="number" class="form-control" id="orderAmount" placeholder="0.00" step="0.01">
                      </div>
                    </div>
                    <div class="mb-3">
                      <label for="orderStatus" class="form-label">Order Status</label>
                      <select class="form-select" id="orderStatus">
                        <option value="pending" selected>Pending</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="in_transit">In Transit</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="orderNotes" class="form-label">Notes</label>
                      <textarea class="form-control" id="orderNotes" rows="1" placeholder="Enter notes"></textarea>
                    </div>
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary">Add Order</button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Edit Order Modal -->
      <div class="modal fade" id="editOrderModal" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editOrderModalLabel">Edit Order</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editOrderNumber" class="form-label">Order Number</label>
                      <input type="text" class="form-control" id="editOrderNumber" value="#ORD-001">
                    </div>
                    <div class="mb-3">
                      <label for="editOrderCustomer" class="form-label">Customer</label>
                      <select class="form-select" id="editOrderCustomer">
                        <option value="1" selected>John Smith</option>
                        <option value="2">Sarah Johnson</option>
                        <option value="3">Michael Brown</option>
                        <option value="4">Emily Davis</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editOrderType" class="form-label">Order Type</label>
                      <select class="form-select" id="editOrderType">
                        <option value="ready-made">Ready-Made System</option>
                        <option value="custom" selected>Custom Product</option>
                        <option value="service">Service</option>
                        <option value="subscription">Subscription</option>
                      </select>
                    </div>
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="editOrderQuantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="editOrderQuantity" value="1" min="1">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label for="editOrderPaymentMethod" class="form-label">Payment Method</label>
                        <select class="form-select" id="editOrderPaymentMethod">
                          <option value="gcash" selected>GCash</option>
                          <option value="bank_transfer">Bank Transfer</option>
                          <option value="paypal">PayPal</option>
                          <option value="cash">Cash</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="editOrderSubtotal" class="form-label">Subtotal ($)</label>
                        <input type="number" class="form-control" id="editOrderSubtotal" value="2400.00" step="0.01">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label for="editOrderShipping" class="form-label">Shipping ($)</label>
                        <input type="number" class="form-control" id="editOrderShipping" value="99.00" step="0.01">
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="editOrderCoupon" class="form-label">Coupon Code</label>
                        <input type="text" class="form-control" id="editOrderCoupon" value="WELCOME10">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label for="editOrderAmount" class="form-label">Total Amount ($)</label>
                        <input type="number" class="form-control" id="editOrderAmount" value="2499.00" step="0.01">
                      </div>
                    </div>
                    <div class="mb-3">
                      <label for="editOrderStatus" class="form-label">Order Status</label>
                      <select class="form-select" id="editOrderStatus">
                        <option value="pending">Pending</option>
                        <option value="processing" selected>Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="in_transit">In Transit</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editOrderNotes" class="form-label">Notes</label>
                      <textarea class="form-control" id="editOrderNotes" rows="1">Custom e-commerce solution with payment integration.</textarea>
                    </div>
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success">Update Order</button>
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
     $('#ordersTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[4, "desc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 5] }
       ],
       "language": {
         "search": "Search orders:",
         "lengthMenu": "Show _MENU_ orders per page",
         "info": "Showing _START_ to _END_ of _TOTAL_ orders",
         "infoEmpty": "Showing 0 to 0 of 0 orders",
         "infoFiltered": "(filtered from _MAX_ total orders)",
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
       $('#ordersTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#ordersTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Filter functionality
     $('#statusFilter, #paymentFilter, #typeFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var status = $('#statusFilter').val();
       var payment = $('#paymentFilter').val();
       var type = $('#typeFilter').val();
       
       console.log('Filtering by: Status=' + status + ', Payment=' + payment + ', Type=' + type);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var status = $('#statusFilter').val();
       var payment = $('#paymentFilter').val();
       var type = $('#typeFilter').val();
       
       console.log('Applying filters: Status=' + status + ', Payment=' + payment + ', Type=' + type);
     });
     
     $('#resetFilter').click(function() {
       $('#statusFilter').val('');
       $('#paymentFilter').val('');
       $('#typeFilter').val('');
       
       // Reset the table filters
       console.log('Filters reset');
     });
   });
 </script>
</body>

</html>