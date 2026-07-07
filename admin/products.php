<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Products</title>
  <?php 
include('components/links.php'); 
require_once '../core/auth/auth.php';
require_once '../models/product_model.php';

// Check if user is logged in
requireLogin();

// Get platforms and categories for product form
$platforms = getAllPlatformsForProduct();
$categories = getAllCategoriesForProduct();
$uniqueProducts = getUniqueProductNames();
$stats = getProductStats();
?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
      #productsTable {
        font-size: 0.85em;
      }
      #productsTable th,
      #productsTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Stack table on small screens */
      #productsTable,
      #productsTable thead,
      #productsTable tbody,
      #productsTable th,
      #productsTable td,
      #productsTable tr {
        display: block;
      }
      
      /* Hide table headers (but not display: none;, for accessibility) */
      #productsTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #productsTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #productsTable tr:last-child {
        margin-bottom: 0;
      }
      
      #productsTable td {
        /* Behave like a "row" */
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #productsTable td:last-child {
        border-bottom: none;
      }
      
      #productsTable td:before {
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
      #productsTable td:nth-child(6) {
        padding-left: 12px !important;
      }
      
      #productsTable td:nth-child(6):before {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      #productsTable {
        font-size: 0.75em;
      }
      #productsTable th,
      #productsTable td {
        padding: 0.25rem;
      }
    }
    .select2-container--default .select2-selection--multiple {
      border: 1px solid #dee2e6;
      border-radius: 4px;
      min-height: 31px;
    }
    .select2-container .select2-search--inline .select2-search__field {
      margin-top: 3px;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple {
      border-color: #5d87ff;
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
                    <h3 class="card-title mb-0">📦 Products</h3>
                    <p class="text-muted mb-0">Track products that generate commissions</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <a href="deleted_products.php" class="btn btn-warning">
                      <i class="ti ti-trash me-1"></i> Deleted Products
                    </a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                      <i class="ti ti-plus me-1"></i> Add Product
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="row mt-4">
          <div class="col-sm-6 col-xl-3 mb-3">
            <div class="card bg-primary-subtle shadow-none h-100">
              <div class="card-body p-4 text-center">
                <div class="d-flex align-items-center justify-content-center bg-primary text-white rounded-circle mx-auto mb-3" style="width: 50px; height: 50px;">
                  <i class="ti ti-package fs-6"></i>
                </div>
                <h3 id="statTotalProducts" class="fw-semibold text-primary mb-1"><?= number_format($stats['total_products'] ?? 0) ?></h3>
                <p class="mb-0 fs-3 text-muted">Total Products</p>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-3 mb-3">
            <div class="card bg-success-subtle shadow-none h-100">
              <div class="card-body p-4 text-center">
                <div class="d-flex align-items-center justify-content-center bg-success text-white rounded-circle mx-auto mb-3" style="width: 50px; height: 50px;">
                  <i class="ti ti-wallet fs-6"></i>
                </div>
                <h3 id="statTotalAmount" class="fw-semibold text-success mb-1">&#8369;<?= number_format($stats['total_revenue'] ?? 0, 2) ?></h3>
                <p class="mb-0 fs-3 text-muted">Total Amount</p>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-3 mb-3">
            <div class="card bg-warning-subtle shadow-none h-100">
              <div class="card-body p-4 text-center">
                <div class="d-flex align-items-center justify-content-center bg-warning text-white rounded-circle mx-auto mb-3" style="width: 50px; height: 50px;">
                  <i class="ti ti-chart-pie fs-6"></i>
                </div>
                <h3 id="statTotalCommission" class="fw-semibold text-warning mb-1">&#8369;<?= number_format($stats['total_commission'] ?? 0, 2) ?></h3>
                <p class="mb-0 fs-3 text-muted">Total Commission</p>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-3 mb-3">
            <div class="card bg-info-subtle shadow-none h-100">
              <div class="card-body p-4 text-center">
                <div class="d-flex align-items-center justify-content-center bg-info text-white rounded-circle mx-auto mb-3" style="width: 50px; height: 50px;">
                  <i class="ti ti-shopping-cart fs-6"></i>
                </div>
                <h3 id="statTotalOrders" class="fw-semibold text-info mb-1"><?= number_format($stats['total_orders'] ?? 0) ?></h3>
                <p class="mb-0 fs-3 text-muted">Total Orders</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Products Data Table -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h5 class="card-title fw-semibold mb-0">Product List</h5>
                  <div class="d-flex align-items-center gap-2 flex-wrap">
                    <label for="productFilter" class="form-label mb-0 whitespace-nowrap text-nowrap">Products:</label>
                    <div style="min-width: 250px;">
                      <select id="productFilter" class="form-control form-control-sm select2-multiple" multiple="multiple">
                        <?php foreach ($uniqueProducts as $productName): ?>
                          <option value="<?= htmlspecialchars($productName) ?>"><?= htmlspecialchars(strlen($productName) > 40 ? substr($productName, 0, 40) . '...' : $productName) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <label for="platformFilter" class="form-label mb-0 whitespace-nowrap text-nowrap ms-2">Platform:</label>
                    <select id="platformFilter" class="form-select form-select-sm" style="width: auto;">
                      <option value="">All Platforms</option>
                      <?php foreach ($platforms as $platform): ?>
                        <option value="<?= htmlspecialchars($platform['name']) ?>"><?= htmlspecialchars($platform['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <label for="orderStatusFilter" class="form-label mb-0 whitespace-nowrap text-nowrap ms-2">Order Status:</label>
                    <select id="orderStatusFilter" class="form-select form-select-sm" style="width: auto;">
                      <option value="">All Statuses</option>
                      <option value="Pending">Pending</option>
                      <option value="Processing">Processing</option>
                      <option value="In Transit">In Transit</option>
                      <option value="Out for delivery">Out for delivery</option>
                      <option value="Waiting for courier">Waiting for courier</option>
                      <option value="Delivered">Delivered</option>
                      <option value="Cancelled">Cancelled</option>
                    </select>
                  </div>
                </div>
                <div class="table-responsive">
                  <table id="productsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>Product Name</th>
                        <th>Platform</th>
                        <th>Category</th>
                        <th>Actual Price</th>
                        <th>Total Orders</th>
                        <th>Total Commission</th>
                        <th>Performance</th>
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
      
      <!-- Footer -->
      <?php include 'components/footer.php'; ?>
    </div>
  </div>

  <!-- Product Modals -->
  <?php include('modals/product_modals.php'); ?>

  <?php include('components/scripts.php'); ?>
  <!-- Select2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      // Initialize DataTable with server-side processing
      // Initialize Select2
      $('#productFilter').select2({
        placeholder: "Select Products (All)",
        allowClear: true,
        width: '100%'
      });

      var table = $('#productsTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/products_datatable.php",
          "type": "POST",
          "data": function(d) {
            d.platform = $('#platformFilter').val();
            d.order_status = $('#orderStatusFilter').val();
            d.product_name = $('#productFilter').val();
          },
          "dataSrc": function(json) {
            console.log('DataTable AJAX Response:', json);
            if (json.error) {
              console.error('DataTable Error:', json.error);
            }
            return json.data;
          },
          "error": function(xhr, error, thrown) {
            console.error('DataTable AJAX Error Details:');
            console.error('Status:', xhr.status);
            console.error('Status Text:', xhr.statusText);
            console.error('Response Text:', xhr.responseText);
            console.error('Error:', error);
            console.error('Thrown:', thrown);
          }
        },
        "columns": [
          { "data": 0 }, // Product Name
          { "data": 1 }, // Platform
          { "data": 2 }, // Category
          { "data": 3 }, // Price
          { "data": 4 }, // Total Orders
          { "data": 5 }, // Total Commission
          { "data": 6 }, // Performance
          { "data": 7, "orderable": false } // Actions
        ],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, "asc"]],
        "createdRow": function(row, data, dataIndex) {
          // Add data-label attributes for responsive design
          $(row).find('td').each(function(index) {
            let header = $('#productsTable thead th').eq(index).text();
            $(this).attr('data-label', header);
          });
        }
      });

      // Reload DataTable and Stats when filters change
      $('#platformFilter, #orderStatusFilter, #productFilter').on('change', function() {
        console.log('Filter changed. Products:', $('#productFilter').val());
        // Reload datatable
        table.ajax.reload();
        
        // Fetch updated stats
        $.ajax({
          url: 'actions/products_actions.php',
          type: 'POST',
          data: {
            action: 'get_filtered_stats',
            platform: $('#platformFilter').val(),
            order_status: $('#orderStatusFilter').val(),
            product_name: $('#productFilter').val()
          },
          success: function(response) {
            try {
              const res = typeof response === 'string' ? JSON.parse(response) : response;
              if (res.success && res.stats) {
                // Update stat cards
                $('#statTotalProducts').text(new Intl.NumberFormat().format(res.stats.total_products || 0));
                $('#statTotalAmount').html('&#8369;' + new Intl.NumberFormat('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}).format(res.stats.total_revenue || 0));
                $('#statTotalCommission').html('&#8369;' + new Intl.NumberFormat('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}).format(res.stats.total_commission || 0));
                $('#statTotalOrders').text(new Intl.NumberFormat().format(res.stats.total_orders || 0));
              }
            } catch (e) {
              console.error('Failed to parse stats response', e);
            }
          }
        });
      });

      // Commission Auto-calculation Logic
      function calculateCommission(baseId, rateId, amountId) {
        $(`#${rateId}, #${amountId}, #${baseId}`).on('input', function() {
          const price = parseFloat($(`#${baseId}`).val()) || 0;
          const rate = parseFloat($(`#${rateId}`).val()) || 0;
          const amount = parseFloat($(`#${amountId}`).val()) || 0;

          if ($(this).attr('id') === rateId) {
            if (price > 0) {
              const a = (price * (rate / 100)).toFixed(2);
              $(`#${amountId}`).val(a);
            }
          } else if ($(this).attr('id') === amountId) {
            if (price > 0) {
              const r = ((amount / price) * 100).toFixed(2);
              $(`#${rateId}`).val(r);
            }
          } else if ($(this).attr('id') === baseId) {
            if (price > 0) {
              const a = (price * (rate / 100)).toFixed(2);
              $(`#${amountId}`).val(a);
            }
          }
        });
      }

      // Order Totals Auto-calculation Logic
      function calculateOrderTotals(prefix) {
        const qtyId = prefix ? 'editProductQuantity' : 'productQuantity';
        const priceId = prefix ? 'editPrice' : 'productPrice';
        const subtotalId = prefix ? 'editSubtotal' : 'subtotal';
        const shippingId = prefix ? 'editShipping' : 'shipping';
        const couponId = prefix ? 'editCoupon' : 'coupon';
        const totalId = prefix ? 'editTotalAmount' : 'totalAmount';

        $(`#${qtyId}, #${priceId}, #${shippingId}, #${couponId}`).on('input', function() {
          const qty = parseFloat($(`#${qtyId}`).val()) || 0;
          const price = parseFloat($(`#${priceId}`).val()) || 0;
          const shipping = parseFloat($(`#${shippingId}`).val()) || 0;
          const coupon = parseFloat($(`#${couponId}`).val()) || 0;

          const subtotal = (qty * price).toFixed(2);
          $(`#${subtotalId}`).val(subtotal);

          const total = (parseFloat(subtotal) + shipping - coupon).toFixed(2);
          $(`#${totalId}`).val(total);
        });
      }

      // Initialize calculations for Add modal
      calculateCommission('productPrice', 'commissionRate', 'commissionAmount');
      calculateOrderTotals('');
      
      // Initialize calculations for Edit modal
      calculateCommission('editPrice', 'editCommissionRate', 'editCommissionAmount');
      calculateOrderTotals('edit');

      // TikTok Product Suggestions
      let suggestionTimeout;
      $('#productName, #editProductName').on('input', function() {
          const keyword = $(this).val();
          const platformId = ($(this).attr('id') === 'productName') ? $('#platform').val() : $('#editPlatform').val();
          
          // Only fetch if platform is TikTok (Platform ID 1) and keyword has at least 3 chars
          if (platformId == 1 && keyword.length >= 3) {
              clearTimeout(suggestionTimeout);
              suggestionTimeout = setTimeout(() => {
                  $.ajax({
                      url: 'actions/products_actions.php',
                      type: 'POST',
                      data: {
                          action: 'get_tiktok_suggestions',
                          keyword: keyword
                      },
                      success: function(response) {
                          try {
                              const suggestions = typeof response === 'string' ? JSON.parse(response) : response;
                              let options = '';
                              if (Array.isArray(suggestions)) {
                                  suggestions.forEach(item => {
                                      options += `<option value="${item.name}" data-price="${item.price}">`;
                                  });
                              }
                              $('#productSuggestions').html(options);
                          } catch (e) {
                              console.error('Error parsing suggestions:', e);
                          }
                      }
                  });
              }, 500);
          }
      });

      // Auto-fill price when suggestion is selected from datalist
      $('#productName, #editProductName').on('change', function() {
          const val = $(this).val();
          const option = $(`#productSuggestions option`).filter(function() {
              return $(this).val() === val;
          });
          
          if (option.length) {
              const price = option.data('price');
              const isEdit = ($(this).attr('id') === 'editProductName');
              const priceId = isEdit ? 'editPrice' : 'productPrice';
              
              if (price > 0) {
                  $(`#${priceId}`).val(price).trigger('input');
              }
          }
      });

      // Add product button
      $('#saveProduct').on('click', function() {
        console.log('Save product button clicked');
        
        // Get form data
        var productName = $('#productName').val();
        var platform = $('#platform').val();
        var category = $('#category').val();
        var price = $('#productPrice').val();
        var commissionRate = $('#commissionRate').val();
        var quantity = $('#productQuantity').val();
        var orderNumber = $('#orderNumber').val();
        var paymentType = $('#paymentType').val();
        var orderStatus = $('#orderStatus').val();
        var shipping = $('#shipping').val();
        var coupon = $('#coupon').val();
        var totalAmount = $('#totalAmount').val();
        
        console.log('Form data:', {
          name: productName,
          platform: platform,
          category: category,
          price: price,
          rate: commissionRate,
          quantity: quantity,
          order_number: orderNumber,
          payment_type: paymentType,
          status: orderStatus,
          shipping: shipping,
          coupon: coupon,
          total: totalAmount
        });
        
        // Form validation
        if (!productName) {
          console.log('Validation failed: Product name is required');
          alert('Please enter product name');
          return;
        }
        
        // Disable button and show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
        
        console.log('Making AJAX request to create product');
        
        // Make AJAX call to save product
        $.ajax({
          url: 'actions/products_actions.php',
          type: 'POST',
          data: {
            action: 'create_product',
            name: productName,
            platform_id: platform,
            category_id: category,
            price: price,
            commission_rate: commissionRate,
            quantity: quantity,
            order_number: orderNumber,
            payment_type: paymentType,
            order_status: orderStatus,
            shipping: shipping,
            coupon: coupon,
            total_amount: totalAmount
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
                $('#addProductForm')[0].reset();
                $('#addProductModal').modal('hide');
                
                // Reload the page to show the new product
                setTimeout(function() {
                  location.reload();
                }, 1500);
              } else {
                // Extra debugging in console
                console.error('Create product failed. Full response:', result);
                if (result.error_details) {
                  console.error('Create product server error_details:', result.error_details);
                }

                // Show error message
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: result.message || 'Failed to create product. Please try again.'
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
              text: 'An error occurred while saving the product. Please try again.'
            });
          },
          complete: function() {
            // Re-enable button
            saveBtn.html(originalText).prop('disabled', false);
            console.log('AJAX request completed');
          }
        });
      });

      // Edit product
      $(document).on('click', '.edit-product', function(e) {
        e.preventDefault();
        var productId = $(this).data('id');
        
        // Show loading state
        $('#editProductName').val('Loading...');
        $('#editPlatform').val('');
        $('#editCategory').val('');
        $('#editPrice').val('');
        $('#editCommissionRate').val('');
        $('#editCommissionAmount').val('');
        
        $('#editProductModal').modal('show');
        
        // Fetch product details from server
        $.ajax({
          url: 'actions/products_actions.php',
          type: 'POST',
          data: {
            action: 'get_product',
            id: productId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.product) {
                var product = result.product;
                
                // Populate the edit form
                $('#editProductId').val(product.id);
                $('#editProductName').val(product.name);
                $('#editPlatform').val(product.platform_id);
                $('#editCategory').val(product.category);  // Changed to category
                $('#editPrice').val(product.price);
                $('#editCommissionRate').val(product.commission_rate);
                
                // New fields
                $('#editProductQuantity').val(product.quantity || 1);
                $('#editOrderNumber').val(product.order_number || '');
                $('#editPaymentType').val(product.payment_type || 'GCash');
                $('#editOrderStatus').val(product.order_status || 'Pending');
                $('#editShipping').val(product.shipping || 0);
                $('#editCoupon').val(product.coupon || 0);
                
                // Calculations
                var price = parseFloat(product.price) || 0;
                var rate = parseFloat(product.commission_rate) || 0;
                var qty = parseFloat(product.quantity) || 1;
                var shipping = parseFloat(product.shipping) || 0;
                var coupon = parseFloat(product.coupon) || 0;
                
                var commAmount = (price * (rate / 100)).toFixed(2);
                var subtotal = (price * qty).toFixed(2);
                var total = (parseFloat(subtotal) + shipping - coupon).toFixed(2);
                
                $('#editCommissionAmount').val(commAmount);
                $('#editSubtotal').val(subtotal);
                $('#editTotalAmount').val(total);
              } else {
                console.error('Error:', result.message || 'Unknown error');
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: result.message || 'Failed to load product details'
                });
                $('#editProductModal').modal('hide');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#editProductModal').modal('hide');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#editProductModal').modal('hide');
            
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'An error occurred while loading product details. Please try again.'
            });
          }
        });
      });

      // Delete product
      $(document).on('click', '.delete-product', function(e) {
        e.preventDefault();
        var productId = $(this).data('id');
        var productName = $(this).closest('tr').find('td:first').text();
        
        // Confirm deletion
        Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this! Product: " + productName,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            // Make AJAX call to delete product
            $.ajax({
              url: 'actions/products_actions.php',
              type: 'POST',
              data: {
                action: 'delete_product',
                id: productId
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
                  text: 'An error occurred while deleting the product. Please try again.'
                });
              }
            });
          }
        });
      });
      
      // View product
      $(document).on('click', '.view-product', function(e) {
        e.preventDefault();
        var productId = $(this).data('id');
        
        // Show loading state
        $('#viewProductName').html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Loading...');
        $('#viewPlatform').html('');
        $('#viewPlatformDetail').html('');
        $('#viewCategory').text('');
        $('#viewPrice').text('');
        $('#viewCommissionRate').text('');
        $('#viewTotalOrders').text('');
        $('#viewTotalCommission').text('');
        $('#viewPerformance').html('');
        $('#viewPerformanceDetail').html('');
        $('#viewCreatedDate').text('');
        $('#viewUpdatedDate').text('');
        
        $('#viewProductModal').modal('show');
        
        // Fetch product details from server
        $.ajax({
          url: 'actions/products_actions.php',
          type: 'POST',
          data: {
            action: 'get_product',
            id: productId
          },
          success: function(response) {
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.product) {
                var product = result.product;
                
                $('#viewProductName').text(product.name);
                $('#viewPlatform').html('<span class="badge bg-primary">' + product.platform_name + '</span>');
                $('#viewPlatformDetail').html('<span class="badge bg-primary">' + product.platform_name + '</span>');
                $('#viewCategory').text(product.category_name || 'N/A');  // Display category name
                // Basic fields
                var price = parseFloat(product.price) || 0;
                var commissionRate = parseFloat(product.commission_rate) || 0;
                var totalOrders = parseInt(product.total_orders, 10) || 0;

                $('#viewPrice').text('₱' + price.toFixed(2));
                $('#viewCommissionRate').text(commissionRate + '%');
                $('#viewTotalOrders').text(totalOrders);

                // Compute total commission dynamically based on total_orders, price and commission rate
                // total_commission = total_orders * price * (commission_rate / 100)
                var computedTotalCommission = totalOrders * price * (commissionRate / 100);
                $('#viewTotalCommission').text('₱' + computedTotalCommission.toFixed(2));
                
                // Populate order details
                $('#viewOrderNumber').text(product.order_number || 'N/A');
                $('#viewQuantity').text(product.quantity || 1);
                $('#viewPaymentType').text(product.payment_type || 'N/A');
                $('#viewOrderStatus').text(product.order_status || 'N/A');
                
                var subtotal = (price * (product.quantity || 1));
                var shipping = parseFloat(product.shipping) || 0;
                var coupon = parseFloat(product.coupon) || 0;
                var totalAmount = parseFloat(product.total_amount) || (subtotal + shipping - coupon);

                $('#viewSubtotal').text('₱' + subtotal.toFixed(2));
                $('#viewShipping').text('₱' + shipping.toFixed(2));
                $('#viewCoupon').text('₱' + coupon.toFixed(2));
                $('#viewTotalAmount').text('₱' + totalAmount.toFixed(2));
                
                // Format performance badge
                var performanceClass = product.performance === 'high' || product.performance === 'excellent' ? 'text-success' : 
                               (product.performance === 'good' ? 'text-info' : 
                               (product.performance === 'average' ? 'text-warning' : 'text-danger'));
                var performanceBadge = '<span class="' + performanceClass + '">' + product.performance.charAt(0).toUpperCase() + product.performance.slice(1) + '</span>';
                $('#viewPerformance').html(performanceBadge);
                $('#viewPerformanceDetail').html(performanceBadge);
                
                $('#viewCreatedDate').text(new Date(product.created_at).toLocaleDateString());
                $('#viewUpdatedDate').text(new Date(product.updated_at).toLocaleDateString());
              } else {
                $('#viewProductName').text('Error loading product');
                console.error('Error:', result.message || 'Unknown error');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#viewProductName').text('Error loading product');
            }
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            $('#viewProductName').text('Error loading product');
          }
        });
      });

      // Update product
      $('#updateProduct').on('click', function() {
        console.log('Update product button clicked');
        
        // Get form data
        var productId = $('#editProductId').val();
        var productName = $('#editProductName').val();
        var platform = $('#editPlatform').val();
        var category = $('#editCategory').val();
        var price = $('#editPrice').val();
        var commissionRate = $('#editCommissionRate').val();
        var quantity = $('#editProductQuantity').val();
        var orderNumber = $('#editOrderNumber').val();
        var paymentType = $('#editPaymentType').val();
        var orderStatus = $('#editOrderStatus').val();
        var shipping = $('#editShipping').val();
        var coupon = $('#editCoupon').val();
        var totalAmount = $('#editTotalAmount').val();
        
        console.log('Form data:', {
          id: productId,
          name: productName,
          platform: platform,
          category: category,
          price: price,
          rate: commissionRate,
          quantity: quantity,
          order_number: orderNumber,
          payment_type: paymentType,
          status: orderStatus,
          shipping: shipping,
          coupon: coupon,
          total: totalAmount
        });
        
        // Form validation
        if (!productName) {
          console.log('Validation failed: Product name is required');
          alert('Please enter product name');
          return;
        }
        
        // Disable button and show loading state
        var updateBtn = $(this);
        var originalText = updateBtn.html();
        updateBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Updating...').prop('disabled', true);
        
        console.log('Making AJAX request to update product');
        
        // Make AJAX call to update product
        $.ajax({
          url: 'actions/products_actions.php',
          type: 'POST',
          data: {
            action: 'update_product',
            id: productId,
            name: productName,
            platform_id: platform,
            category_id: category,
            price: price,
            commission_rate: commissionRate,
            quantity: quantity,
            order_number: orderNumber,
            payment_type: paymentType,
            order_status: orderStatus,
            shipping: shipping,
            coupon: coupon,
            total_amount: totalAmount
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
                $('#editProductForm')[0].reset();
                $('#editProductModal').modal('hide');
                
                // Reload the page to show the updated product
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
              text: 'An error occurred while updating the product. Please try again.'
            });
          },
          complete: function() {
            // Re-enable button
            updateBtn.html(originalText).prop('disabled', false);
            console.log('AJAX request completed');
          }
        });
      });
    });
  </script>
</body>

</html>