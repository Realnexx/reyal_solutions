<!-- Add Product Modal -->
<div class="modal fade" id="addInventoryModal" tabindex="-1" aria-labelledby="addInventoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addInventoryModalLabel">Add New Inventory Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addInventoryForm" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_product">
        <div class="modal-body bg-light">
          
          <!-- General Information Section -->
          <div class="card border-0 shadow-none mb-3">
            <div class="card-body p-3">
              <h6 class="fw-bold text-primary mb-3"><i class="ti ti-info-circle me-1"></i> General Information</h6>
              <div class="row g-3">
                <div class="col-md-8">
                  <label class="form-label fw-semibold">Product Name</label>
                  <input type="text" class="form-control border-2" name="name" required placeholder="e.g. Red Rose Bouquet">
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-semibold">SKU / Code <small class="text-primary">(Auto)</small></label>
                  <input type="text" class="form-control border-2" name="sku" id="addSku" readonly placeholder="Generating...">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Category</label>
                  <select class="form-select border-2" name="category_id">
                    <option value="">Select Category</option>
                    <?php 
                    $conn = getDBConnection();
                    $cats = $conn->query("SELECT id, name FROM categories WHERE is_deleted = 0");
                    while($cat = $cats->fetch_assoc()) {
                        echo "<option value='{$cat['id']}'>".htmlspecialchars($cat['name'])."</option>";
                    }
                    $conn->close();
                    ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Display Status</label>
                  <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="is_active" checked id="isActiveAdd">
                    <label class="form-check-label" for="isActiveAdd">Show in Store</label>
                  </div>
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold">Description</label>
                  <textarea class="form-control border-2" name="description" rows="3" placeholder="Describe your product..."></textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- Pricing & Inventory Section -->
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
              <h6 class="fw-bold mb-3">Pricing & Inventory</h6>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Cost Price</label>
                  <div class="input-group">
                    <span class="input-group-text">&#8369;</span>
                    <input type="number" step="0.01" class="form-control" name="cost_price" placeholder="0.00" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Selling Price</label>
                  <div class="input-group">
                    <span class="input-group-text">&#8369;</span>
                    <input type="number" step="0.01" class="form-control" name="selling_price" placeholder="0.00" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Initial Stock</label>
                  <input type="number" class="form-control" name="stock_quantity" value="0" required>
                </div>
                <div class="col-md-8">
                  <label class="form-label">Initial Batch Number</label>
                  <input type="text" class="form-control" name="batch_number" id="addBatchNumber" readonly placeholder="Generating...">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Min Stock Level</label>
                  <input type="number" class="form-control" name="min_stock_level" value="5" required>
                </div>
              </div>
            </div>
          </div>

          <!-- Media Section -->
          <div class="card border-0 shadow-none mb-0">
            <div class="card-body p-3">
              <h6 class="fw-bold text-warning mb-3"><i class="ti ti-photo me-1"></i> Product Images</h6>
              <div class="mb-3">
                <input type="file" class="form-control border-2" name="images[]" multiple accept="image/*">
                <small class="text-muted mt-1 d-block">You can select multiple images at once.</small>
              </div>
              <div id="addImagePreview" class="row g-2 mt-2">
                <!-- Previews will appear here -->
              </div>
            </div>
          </div>

        </div>
        <div class="modal-footer bg-white">
          <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary px-4">Create Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editInventoryModal" tabindex="-1" aria-labelledby="editInventoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editInventoryModalLabel">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editInventoryForm" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update_product">
        <input type="hidden" name="id" id="editProductId">
        <div class="modal-body">
          <!-- Similar fields as Add Modal -->
          <div class="row mb-3">
            <div class="col-md-8">
              <label class="form-label">Product Name</label>
              <input type="text" class="form-control" name="name" id="editName" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">SKU / Code</label>
              <input type="text" class="form-control" name="sku" id="editSku" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Category</label>
              <select class="form-select" name="category_id" id="editCategoryId">
                <option value="">Select Category</option>
                <?php 
                $conn = getDBConnection();
                $cats = $conn->query("SELECT id, name FROM categories WHERE is_deleted = 0");
                while($cat = $cats->fetch_assoc()) {
                    echo "<option value='{$cat['id']}'>".htmlspecialchars($cat['name'])."</option>";
                }
                $conn->close();
                ?>
              </select>
            </div>
             <div class="col-md-6">
                <label class="form-label">Status</label>
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="is_active" id="editIsActive">
                    <label class="form-check-label" for="editIsActive">Active / Visible</label>
                </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" id="editDescription" rows="3"></textarea>
          </div>
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Cost Price</label>
              <div class="input-group">
                <span class="input-group-text">&#8369;</span>
                <input type="number" step="0.01" class="form-control" name="cost_price" id="editCostPrice" required>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Selling Price</label>
              <div class="input-group">
                <span class="input-group-text">&#8369;</span>
                <input type="number" step="0.01" class="form-control" name="selling_price" id="editSellingPrice" required>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Stock Quantity</label>
              <input type="number" class="form-control" name="stock_quantity" id="editStockQuantity" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Min Stock Level</label>
                <input type="number" class="form-control" name="min_stock_level" id="editMinStockLevel" required>
            </div>
            <div class="col-md-8">
              <label class="form-label">Add New Images</label>
              <input type="file" class="form-control" name="new_images[]" multiple accept="image/*">
            </div>
          </div>
          <div id="editImageGallery" class="row mt-3 g-2">
            <!-- Current images will be loaded here -->
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- View Product Modal -->
<div class="modal fade" id="viewInventoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <h5 class="modal-title fw-bold">Product Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-0">
        <div class="row">
          <div class="col-md-5">
             <div id="viewProductCarousel" class="carousel slide bg-light rounded" data-bs-ride="carousel">
                <div class="carousel-inner" id="viewImageGallery">
                    <!-- Images loaded here -->
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#viewProductCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#viewProductCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
             </div>
          </div>
          <div class="col-md-7">
            <div class="ps-md-3">
              <div id="viewBadgeStatus" class="mb-2"></div>
              <h2 id="viewName" class="fw-bold mb-1"></h2>
              <p id="viewSku" class="text-muted mb-3"></p>
              
              <div class="row mb-4">
                <div class="col-6">
                  <small class="text-muted d-block">Selling Price</small>
                  <h3 id="viewSellingPrice" class="text-primary fw-bold mb-0"></h3>
                </div>
                <div class="col-6 border-start">
                  <small class="text-muted d-block">Profit Margin</small>
                  <h4 id="viewMargin" class="text-success mb-0"></h4>
                </div>
              </div>

              <div class="mb-4">
                <h6 class="fw-bold">Description</h6>
                <p id="viewDescription" class="text-muted"></p>
              </div>

              <div class="row g-2 mb-2">
                <div class="col-sm-6">
                    <div class="p-2 border rounded text-center">
                        <small class="text-muted d-block">Quantity on Hand</small>
                        <span id="viewStock" class="fw-semibold"></span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-2 border rounded text-center">
                        <small class="text-muted d-block">Latest Batch</small>
                        <span id="viewBatch" class="fw-semibold"></span>
                    </div>
                </div>
              </div>

              <div class="row g-2">
                <div class="col-sm-6">
                    <div class="p-2 border rounded text-center">
                        <small class="text-muted d-block">Category</small>
                        <span id="viewCategory" class="fw-semibold"></span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-2 border rounded text-center">
                        <small class="text-muted d-block">Cost Price</small>
                        <span id="viewCostPrice" class="fw-semibold"></span>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Restock Product Modal -->
<div class="modal fade" id="restockModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title text-white"><i class="ti ti-plus me-2"></i>Restock Product</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="restockForm">
        <div class="modal-body">
          <input type="hidden" name="action" value="restock">
          <input type="hidden" name="product_id" id="restockProductId">
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Batch Number</label>
            <input type="text" name="batch_number" id="restockBatchNumber" class="form-control" readonly placeholder="Generating...">
          </div>
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Quantity to Add</label>
              <input type="number" name="quantity" class="form-control" min="1" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Cost Price (Per Item)</label>
              <div class="input-group">
                <span class="input-group-text">&#8369;</span>
                <input type="number" step="0.01" name="cost_price" class="form-control" required>
              </div>
            </div>
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Expiry Date (Optional)</label>
            <input type="date" name="expiry_date" class="form-control">
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Supplier Info</label>
            <input type="text" name="supplier" class="form-control" placeholder="Supplier name or contact">
          </div>
          
          <div class="mb-0">
            <label class="form-label fw-semibold">Remarks</label>
            <textarea name="remarks" class="form-control" rows="2" placeholder="e.g. Regular monthly restock"></textarea>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary px-4">Update Stock</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Adjust Stock Modal -->
<div class="modal fade" id="adjustModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-warning">
        <h5 class="modal-title"><i class="ti ti-adjustments me-2"></i>Stock Adjustment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="adjustForm">
        <div class="modal-body">
          <input type="hidden" name="action" value="adjust">
          <input type="hidden" name="product_id" id="adjustProductId">
          
          <div class="alert alert-warning small">
            <i class="ti ti-info-circle me-1"></i> Use negative numbers (e.g. -5) to subtract stock for damages or loss.
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Target Batch</label>
            <select name="batch_id" id="adjustBatchId" class="form-select">
                <option value="">General Adjustment (No specific batch)</option>
            </select>
            <small class="text-muted">If subtraction, quantity will be deducted from this batch.</small>
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Adjustment Quantity</label>
            <input type="number" name="quantity" class="form-control" required placeholder="e.g. 10 or -5">
          </div>
          
          <div class="mb-0">
            <label class="form-label fw-semibold">Reason for Adjustment</label>
            <textarea name="remarks" class="form-control" rows="3" placeholder="e.g. Damage during transport, manual count correction" required></textarea>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-warning px-4">Apply Adjustment</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Stock History Modal -->
<div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title text-white"><i class="ti ti-history me-2"></i>Stock Movement History</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
          <table class="table table-hover align-middle mb-0" id="historyTable">
            <thead class="bg-light sticky-top">
              <tr>
                <th class="ps-4">Date & Time</th>
                <th>Type</th>
                <th>Change</th>
                <th>New Total</th>
                <th>Batch/Ref</th>
                <th>By</th>
                <th class="pe-4">Remarks</th>
              </tr>
            </thead>
            <tbody id="historyList">
              <!-- Content loaded via AJAX -->
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
