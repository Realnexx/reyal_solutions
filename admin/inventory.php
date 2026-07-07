<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Inventory Management</title>
  <?php 
  include('components/links.php'); 
  require_once '../core/auth/auth.php';
  require_once '../models/inventory_model.php';

  // Check if user is logged in
  requireLogin();
  
  // Check permission
  if (!hasPermission('inventory.view')) {
      header('Location: index.php');
      exit;
  }
  
  $stats = getInventoryStats();
  ?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <style>
    .btn-action {
      background: #f8f9fa;
      border: 1px solid #dee2e6;
      color: #5d87ff;
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
    }
    .btn-action:hover {
      background: #5d87ff;
      color: white;
    }
    .modern-dropdown {
      border-radius: 8px;
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
      border: none;
    }
    .badge-status {
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
    }
    .inventory-img-thumbnail {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 4px;
      border: 1px solid #eee;
    }
    .image-preview-container {
      position: relative;
      width: 100px;
      height: 100px;
    }
    .image-preview-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 8px;
    }
    .image-delete-btn {
      position: absolute;
      top: -5px;
      right: -5px;
      background: #ff4545;
      color: white;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 10px;
      border: 2px solid white;
    }
    .image-primary-badge {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      background: rgba(93, 135, 255, 0.8);
      color: white;
      font-size: 9px;
      text-align: center;
      padding: 2px 0;
      border-bottom-left-radius: 8px;
      border-bottom-right-radius: 8px;
    }
    .carousel-item img {
        height: 350px;
        object-fit: contain;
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
  </style>
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar -->
    <?php include 'components/sidebar.php'; ?>
    <div class="body-wrapper">
      <!-- Header -->
      <?php include 'components/header.php'; ?>
      
      <div class="container-fluid">
        <!-- Page Header -->
        <div class="card bg-light-primary shadow-none position-relative overflow-hidden mb-4">
          <div class="card-body px-4 py-3">
            <div class="row align-items-center">
              <div class="col-9">
                <h4 class="fw-semibold mb-8">📦 Inventory & Sales</h4>
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="index.php">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page">Inventory</li>
                  </ol>
                </nav>
              </div>
              <div class="col-3">
                <div class="text-center mb-n5">
                  <img src="assets/images/breadcrumb/ChatBc.png" alt="" class="img-fluid mb-n4">
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Stats Section -->
        <div class="row mb-4">
          <div class="col-sm-6 col-xl-3">
            <div class="card bg-light-primary shadow-none border-0">
              <div class="card-body p-4">
                <div class="d-flex align-items-center">
                  <div class="round-40 rounded-circle bg-primary d-flex align-items-center justify-content-center text-white me-3">
                    <i class="ti ti-package fs-6"></i>
                  </div>
                  <div>
                    <h4 id="statTotalItems" class="fw-semibold mb-0"><?= number_format($stats['total_items']) ?></h4>
                    <p class="mb-0 fs-2 text-muted">Active Products</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-3">
            <div class="card bg-light-success shadow-none border-0">
              <div class="card-body p-4">
                <div class="d-flex align-items-center">
                  <div class="round-40 rounded-circle bg-success d-flex align-items-center justify-content-center text-white me-3">
                    <i class="ti ti-report-money fs-6"></i>
                  </div>
                  <div>
                    <h4 id="statTotalValue" class="fw-semibold mb-0">&#8369;<?= number_format($stats['total_value'], 2) ?></h4>
                    <p class="mb-0 fs-2 text-muted">Inventory Value (Cost)</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-3">
            <div class="card bg-light-warning shadow-none border-0">
              <div class="card-body p-4">
                <div class="d-flex align-items-center">
                  <div class="round-40 rounded-circle bg-warning d-flex align-items-center justify-content-center text-white me-3">
                    <i class="ti ti-alert-triangle fs-6"></i>
                  </div>
                  <div>
                    <h4 id="statLowStock" class="fw-semibold mb-0"><?= number_format($stats['low_stock']) ?></h4>
                    <p class="mb-0 fs-2 text-muted">Low Stock Items</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-3">
            <div class="card bg-light-danger shadow-none border-0">
              <div class="card-body p-4">
                <div class="d-flex align-items-center">
                  <div class="round-40 rounded-circle bg-danger d-flex align-items-center justify-content-center text-white me-3">
                    <i class="ti ti-x fs-6"></i>
                  </div>
                  <div>
                    <h4 id="statOutOfStock" class="fw-semibold mb-0"><?= number_format($stats['out_of_stock']) ?></h4>
                    <p class="mb-0 fs-2 text-muted">Out of Stock</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Filter and Table Section -->
        <div class="card">
          <div class="card-body">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
              <div class="d-flex align-items-center gap-2">
                <h5 class="card-title fw-semibold mb-0">Inventory List</h5>
              </div>
              <div class="d-flex flex-column flex-md-row gap-2">
                <select id="filterCategory" class="form-select form-select-sm" style="width: auto;">
                  <option value="">All Categories</option>
                  <?php 
                    $conn = getDBConnection();
                    $cats = $conn->query("SELECT id, name FROM categories WHERE is_deleted = 0");
                    while($cat = $cats->fetch_assoc()) {
                        echo "<option value='{$cat['id']}'>".htmlspecialchars($cat['name'])."</option>";
                    }
                    $conn->close();
                  ?>
                </select>
                <select id="filterStatus" class="form-select form-select-sm" style="width: auto;">
                  <option value="">All Status</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                  <option value="low_stock">Low Stock</option>
                  <option value="out_of_stock">Out of Stock</option>
                </select>
                <?php if (hasPermission('inventory.create')): ?>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addInventoryModal">
                  <i class="ti ti-plus me-1"></i> Add Product
                </button>
                <?php endif; ?>
              </div>
            </div>

            <div class="table-responsive">
              <table id="inventoryTable" class="table table-hover table-bordered display nowrap" style="width:100%">
                <thead>
                  <tr>
                    <th>Product Name</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Cost</th>
                    <th>Selling</th>
                    <th>Stock Level</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <?php include 'components/footer.php'; ?>
    </div>
  </div>

  <?php include 'modals/inventory_modals.php'; ?>
  <?php include 'components/scripts.php'; ?>
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    $(document).ready(function() {
      // Initialize DataTable
      var table = $('#inventoryTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: 'actions/inventory_datatable.php',
          type: 'POST',
          data: function(d) {
            d.category = $('#filterCategory').val();
            d.status = $('#filterStatus').val();
          }
        },
        columns: [
          { data: 0 }, { data: 1 }, { data: 2 }, { data: 3 },
          { data: 4 }, { data: 5 }, { data: 6 }, { data: 7, orderable: false }
        ],
        order: [[0, 'asc']],
        language: { searchPlaceholder: "Search products..." }
      });

      // Reload on filter change
      $('#filterCategory, #filterStatus').on('change', function() { table.ajax.reload(); });

      $(document).on('click', '[data-bs-target="#addInventoryModal"]', function() {
        $.get('actions/inventory_actions.php', { action: 'get_next_sku' }, function(res) {
          if (res.success) {
            $('#addInventoryForm input[name="sku"]').val(res.sku);
            $('#addBatchNumber').val(res.batch);
          }
        });
      });

      // Refresh Stats
      function refreshStats() {
        $.get('actions/inventory_actions.php?action=get_stats', function(res) {
          if (res.success) {
            $('#statTotalItems').text(parseInt(res.stats.total_items).toLocaleString());
            $('#statTotalValue').html('&#8369;' + parseFloat(res.stats.total_value).toLocaleString(undefined, {minimumFractionDigits: 2}));
            $('#statLowStock').text(parseInt(res.stats.low_stock).toLocaleString());
            $('#statOutOfStock').text(parseInt(res.stats.out_of_stock).toLocaleString());
          }
        });
      }

      // Add Modal Image Selection
      var addModalSelectedFiles = [];
      $('#addInventoryForm input[name="images[]"]').on('change', function() {
        var files = this.files;
        if (files) {
            Array.from(files).forEach(file => {
                addModalSelectedFiles.push(file);
            });
            renderAddPreviews(); // Call once after adding all new files
        }
        $(this).val('');
      });

      function renderAddPreviews() {
        var previewContainer = $('#addImagePreview').html('');
        addModalSelectedFiles.forEach((file, index) => {
            var reader = new FileReader();
            reader.onload = function(e) {
                var html = `<div class="col-3 mb-3">
                             <div class="image-preview-container border rounded overflow-hidden position-relative">
                               <img src="${e.target.result}" style="width:100%; height:80px; object-fit:cover;">
                               <div class="image-delete-btn remove-selected-file" data-index="${index}" style="position:absolute; top:2px; right:2px; background:rgba(255,0,0,0.8); color:white; border-radius:50%; width:18px; height:18px; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:10px;">
                                 <i class="ti ti-x"></i>
                               </div>
                             </div>
                           </div>`;
                previewContainer.append(html);
            }
            reader.readAsDataURL(file);
        });
      }

      $(document).on('click', '.remove-selected-file', function() {
        var index = $(this).data('index');
        addModalSelectedFiles.splice(index, 1);
        renderAddPreviews();
      });

      // Add Product Submission
      $('#addInventoryForm').on('submit', function(e) {
        e.preventDefault();
        console.log("Submitting Add Product form...");
        
        var formData = new FormData(this);
        formData.delete('images[]');
        addModalSelectedFiles.forEach(file => { formData.append('images[]', file); });

        // Debug: Log all form data
        console.log("Form Data to be sent:");
        for (var pair of formData.entries()) {
            console.log(pair[0] + ': ' + (pair[1] instanceof File ? 'File: ' + pair[1].name : pair[1]));
        }

        var btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $.ajax({
          url: 'actions/inventory_actions.php',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(res) {
            console.log("Server Response:", res);
            if (res.success) {
              Swal.fire('Success', res.message, 'success');
              $('#addInventoryModal').modal('hide');
              $('#addInventoryForm')[0].reset();
              $('#addImagePreview').html(''); 
              addModalSelectedFiles = [];
              table.ajax.reload();
              refreshStats();
            } else {
              console.error("Server Logic Error:", res.message);
              Swal.fire('Error', res.message, 'error');
            }
          },
          error: function(xhr, status, error) {
            console.error("AJAX Fatal Error:", status, error);
            console.log("Full Server Response:", xhr.responseText);
            Swal.fire('Error', 'An unexpected server error occurred. Check console.', 'error');
          },
          complete: function() {
            btn.prop('disabled', false).html('Create Product');
          }
        });
      });

      // View Product
      $(document).on('click', '.view-inventory', function() {
        var id = $(this).data('id');
        $.get('actions/inventory_actions.php?action=get_product&id=' + id, function(res) {
          if (res.success) {
            var p = res.product;
            $('#viewName').text(p.name);
            $('#viewSku').text('SKU: ' + p.sku);
            $('#viewSellingPrice').html('&#8369;' + parseFloat(p.selling_price).toLocaleString());
            $('#viewCostPrice').html('&#8369;' + parseFloat(p.cost_price).toLocaleString());
            $('#viewCategory').text(p.category_name || 'Uncategorized');
            $('#viewDescription').text(p.description || 'No description provided.');
            $('#viewStock').text(p.stock_quantity);
            $('#viewBatch').text(p.latest_batch || 'N/A');
            
            var margin = p.selling_price - p.cost_price;
            var marginPct = (p.selling_price > 0) ? (margin / p.selling_price * 100).toFixed(1) : 0;
            $('#viewMargin').html('&#8369;' + margin.toLocaleString() + ' <small class="text-muted fs-7">(' + marginPct + '%)</small>');

            var statusHtml = (p.stock_quantity == 0) ? '<span class="badge bg-danger">Out of Stock</span>' : 
                            (p.stock_quantity <= p.min_stock_level) ? '<span class="badge bg-warning text-dark">Low Stock</span>' : 
                            '<span class="badge bg-success">Available</span>';
            $('#viewBadgeStatus').html(statusHtml);

            var imgHtml = '';
            if (p.images.length > 0) {
              p.images.forEach(img => {
                imgHtml += `<div class="carousel-item ${img.is_primary ? 'active' : ''}"><img src="../${img.image_path}" class="d-block w-100" alt="Product"></div>`;
              });
            } else {
              imgHtml = '<div class="carousel-item active"><img src="assets/images/products/default.jpg" class="d-block w-100"></div>';
            }
            $('#viewImageGallery').html(imgHtml);
            $('#viewInventoryModal').modal('show');
          }
        });
      });

      // Edit Product
      $(document).on('click', '.edit-inventory', function() {
        var id = $(this).data('id');
        $.get('actions/inventory_actions.php?action=get_product&id=' + id, function(res) {
          if (res.success) {
            var p = res.product;
            $('#editProductId').val(p.id); $('#editName').val(p.name); $('#editSku').val(p.sku);
            $('#editCategoryId').val(p.category_id); $('#editDescription').val(p.description);
            $('#editCostPrice').val(p.cost_price); $('#editSellingPrice').val(p.selling_price);
            $('#editStockQuantity').val(p.stock_quantity); $('#editMinStockLevel').val(p.min_stock_level);
            $('#editIsActive').prop('checked', p.is_active == 1);

            var galleryHtml = '';
            p.images.forEach(img => {
              galleryHtml += `<div class="col-auto"><div class="image-preview-container">
                               <img src="../${img.image_path}" alt="Product">
                               <div class="image-delete-btn" data-id="${img.id}"><i class="ti ti-x"></i></div>
                               ${img.is_primary ? '<div class="image-primary-badge">Primary</div>' : `<div class="image-primary-badge bg-secondary cursor-pointer set-primary" data-id="${img.id}" data-product="${p.id}">Set Primary</div>`}
                             </div></div>`;
            });
            $('#editImageGallery').html(galleryHtml);
            $('#editInventoryModal').modal('show');
          }
        });
      });

      // Update Product
      $('#editInventoryForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        var btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Updating...');
        $.ajax({
          url: 'actions/inventory_actions.php',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(res) {
            if (res.success) {
              Swal.fire('Updated', res.message, 'success');
              $('#editInventoryModal').modal('hide');
              table.ajax.reload(); refreshStats();
            } else {
              Swal.fire('Error', res.message, 'error');
            }
          },
          complete: function() { btn.prop('disabled', false).html('Update Product'); }
        });
      });

      // Delete Product
      $(document).on('click', '.delete-inventory', function() {
        var id = $(this).data('id');
        Swal.fire({
          title: 'Are you sure?', text: "You won't be able to revert this!", icon: 'warning',
          showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            $.post('actions/inventory_actions.php', {action: 'delete_product', id: id}, function(res) {
              if (res.success) { Swal.fire('Deleted!', res.message, 'success'); table.ajax.reload(); refreshStats(); }
            });
          }
        });
      });

      // Image Actions
      $(document).on('click', '.image-delete-btn:not(.remove-selected-file)', function() {
        var id = $(this).data('id');
        var container = $(this).parent().parent();
        $.post('actions/inventory_actions.php', {action: 'delete_image', image_id: id}, function(res) {
          if (res.success) container.fadeOut();
        });
      });

      $(document).on('click', '.set-primary', function() {
        var imgId = $(this).data('id');
        var productId = $(this).data('product');
        $.post('actions/inventory_actions.php', {action: 'set_primary_image', image_id: imgId, product_id: productId}, function(res) {
          if (res.success) $('.edit-inventory[data-id="' + productId + '"]').click();
        });
      });
      // View Stock History
      $(document).on('click', '.view-history', function() {
        var id = $(this).data('id');
        $('#historyList').html('<tr><td colspan="7" class="text-center"><div class="spinner-border spinner-border-sm"></div> Loading...</td></tr>');
        $('#historyModal').modal('show');
        
        $.get('actions/inventory_actions.php', { action: 'get_stock_history', id: id }, function(res) {
          if (res.success) {
            var html = '';
            if (res.logs.length === 0) {
              html = '<tr><td colspan="7" class="text-center">No stock movement found</td></tr>';
            } else {
              res.logs.forEach(log => {
                html += `<tr>
                  <td class="ps-4">${log.date}</td>
                  <td>${log.type}</td>
                  <td class="fw-bold">${log.change}</td>
                  <td>${log.new_total}</td>
                  <td><code class="small">${log.batch}</code></td>
                  <td>${log.user}</td>
                  <td class="pe-4 small">${log.remarks}</td>
                </tr>`;
              });
            }
            $('#historyList').html(html);
          }
        });
      });

      // Restock Trigger
      $(document).on('click', '.restock-product', function() {
        var id = $(this).data('id');
        $('#restockProductId').val(id);
        $('#restockForm')[0].reset();
        
        $.get('actions/inventory_actions.php', { action: 'get_next_sku', id: id }, function(res) {
          if (res.success) {
            $('#restockBatchNumber').val(res.batch);
          }
        });
        
        $('#restockModal').modal('show');
      });

      // Restock Submission
      $('#restockForm').on('submit', function(e) {
        e.preventDefault();
        var btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Updating...');
        
        $.post('actions/inventory_actions.php', $(this).serialize(), function(res) {
          if (res.success) {
            Swal.fire('Restocked', res.message, 'success');
            $('#restockModal').modal('hide');
            table.ajax.reload();
            refreshStats();
          } else {
            Swal.fire('Error', res.message, 'error');
          }
        }, 'json').always(function() {
          btn.prop('disabled', false).html('Update Stock');
        });
      });

      // Adjust Trigger
      $(document).on('click', '.adjust-stock', function() {
        var id = $(this).data('id');
        $('#adjustProductId').val(id);
        $('#adjustForm')[0].reset();
        
        // Fetch batches
        $('#adjustBatchId').html('<option value="">Loading batches...</option>');
        $.get('actions/inventory_actions.php', { action: 'get_batches', id: id }, function(res) {
          if (res.success) {
            var html = '<option value="">General Adjustment (No specific batch)</option>';
            res.batches.forEach(batch => {
              html += `<option value="${batch.id}">${batch.batch_number} (Rem: ${batch.quantity_remaining})</option>`;
            });
            $('#adjustBatchId').html(html);
          }
        });
        
        $('#adjustModal').modal('show');
      });

      // Adjust Submission
      $('#adjustForm').on('submit', function(e) {
        e.preventDefault();
        var btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Applying...');
        
        $.post('actions/inventory_actions.php', $(this).serialize(), function(res) {
          if (res.success) {
            Swal.fire('Adjusted', res.message, 'success');
            $('#adjustModal').modal('hide');
            table.ajax.reload();
            refreshStats();
          } else {
            Swal.fire('Error', res.message, 'error');
          }
        }, 'json').always(function() {
          btn.prop('disabled', false).html('Apply Adjustment');
        });
      });
    });
  </script>
</body>
</html>
