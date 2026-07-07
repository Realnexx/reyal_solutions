<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header bg-primary text-white border-0 py-3">
        <div class="d-flex align-items-center">
          <div class="bg-white bg-opacity-25 p-2 rounded-3 me-3">
            <i class="ti ti-package fs-7 text-white"></i>
          </div>
          <div>
            <h5 class="modal-title mb-0 text-white" id="addProductModalLabel">Add New Product</h5>
            <small class="text-white-50">Log a new product transaction and commission</small>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 bg-light">
        <form id="addProductForm">
          <div class="row g-4">
            <!-- Left Column: Product & Order Details -->
            <div class="col-md-7">
              <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                  <h6 class="fw-bold mb-3 d-flex align-items-center">
                    <i class="ti ti-info-circle text-primary me-2"></i> Product Information
                  </h6>
                  <div class="mb-3">
                    <label for="productName" class="form-label text-muted small text-uppercase">Product Name</label>
                    <input type="text" class="form-control bg-light border-0" id="productName"
                      placeholder="Enter product name" list="productSuggestions" required>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="platform" class="form-label text-muted small text-uppercase">Platform</label>
                      <select class="form-select bg-light border-0" id="platform" required>
                        <option value="">Select Platform</option>
                        <?php foreach ($platforms as $platform): ?>
                          <option value="<?php echo $platform['id']; ?>">
                            <?php echo htmlspecialchars($platform['name']); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="category" class="form-label text-muted small text-uppercase">Category</label>
                      <select class="form-select bg-light border-0" id="category" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                          <option value="<?php echo $category['id']; ?>">
                            <?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                  <h6 class="fw-bold mb-3 d-flex align-items-center">
                    <i class="ti ti-shopping-cart text-primary me-2"></i> Order Details
                  </h6>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="orderNumber" class="form-label text-muted small text-uppercase">Order Number</label>
                      <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="ti ti-hash"></i></span>
                        <input type="text" class="form-control bg-light border-0" id="orderNumber" name="order_number"
                          placeholder="ORD-1001">
                      </div>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="productQuantity" class="form-label text-muted small text-uppercase">Quantity</label>
                      <input type="number" class="form-control bg-light border-0" id="productQuantity" name="quantity"
                        value="1" min="1">
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="paymentType" class="form-label text-muted small text-uppercase">Payment Type</label>
                      <select class="form-select bg-light border-0" id="paymentType" name="payment_type">
                        <option value="GCash">GCash</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="PayPal">PayPal</option>
                        <option value="Cash">Cash</option>
                      </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="orderStatus" class="form-label text-muted small text-uppercase">Order Status</label>
                      <select class="form-select bg-light border-0" id="orderStatus" name="order_status">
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
                </div>
              </div>
            </div>

            <!-- Right Column: Pricing & Commission -->
            <div class="col-md-5">
              <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-4">
                  <h6 class="fw-bold mb-4 d-flex align-items-center">
                    <i class="ti ti-receipt text-primary me-2"></i> Pricing & Commission
                  </h6>

                  <div class="mb-4">
                    <label for="productPrice" class="form-label text-muted small text-uppercase">Actual Price</label>
                    <div class="input-group">
                      <span class="input-group-text bg-primary text-white border-0">&#8369;</span>
                      <input type="number" class="form-control bg-light border-0" id="productPrice" name="price"
                        placeholder="0.00" step="0.01" required>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-12 mb-3">
                      <label for="commissionRate" class="form-label text-muted small text-uppercase">Commission Rate
                        (%)</label>
                      <input type="number" class="form-control bg-light border-0" id="commissionRate"
                        name="commission_rate" placeholder="0.00" step="0.01" required>
                    </div>
                    <div class="col-md-12 mb-4">
                      <label for="commissionAmount"
                        class="form-label text-muted small text-uppercase text-primary fw-bold">Calculated
                        Commission</label>
                      <div class="input-group">
                        <span class="input-group-text bg-primary-subtle text-primary border-0">&#8369;</span>
                        <input type="number" class="form-control bg-primary-subtle text-primary border-0 fw-bold"
                          id="commissionAmount" name="total_commission" placeholder="0.00" step="0.01" required>
                      </div>
                    </div>
                  </div>

                  <div class="bg-light rounded-3 p-3 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                      <span class="text-muted">Subtotal:</span>
                      <span class="fw-semibold"><input type="number"
                          class="form-control-plaintext text-end p-0 fw-semibold" id="subtotal" name="subtotal"
                          value="0.00" readonly></span>
                    </div>
                    <div class="row mb-2">
                      <div class="col-6 text-muted">Shipping:</div>
                      <div class="col-6"><input type="number"
                          class="form-control form-control-sm text-end bg-white border-0 shadow-sm" id="shipping"
                          name="shipping" placeholder="0.00" step="0.01"></div>
                    </div>
                    <div class="row mb-2">
                      <div class="col-6 text-muted">Coupon:</div>
                      <div class="col-6"><input type="number"
                          class="form-control form-control-sm text-end bg-white border-0 shadow-sm" id="coupon"
                          name="coupon" placeholder="0.00" step="0.01"></div>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                      <span class="fw-bold text-dark fs-4">Total:</span>
                      <div class="text-end">
                        <input type="number" class="form-control-plaintext text-end p-0 fs-4 fw-bold text-primary"
                          id="totalAmount" name="total_amount" value="0.00" readonly>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer bg-light border-0 px-4 py-3">
        <button type="button" class="btn btn-link text-muted text-decoration-none"
          data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" id="saveProduct">
          <i class="ti ti-check me-1"></i> Save Product
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header bg-warning text-white border-0 py-3">
        <div class="d-flex align-items-center">
          <div class="bg-white bg-opacity-25 p-2 rounded-3 me-3">
            <i class="ti ti-edit fs-7 text-white"></i>
          </div>
          <div>
            <h5 class="modal-title mb-0 text-white" id="editProductModalLabel">Edit Product</h5>
            <small class="text-white-50">Update product details and transaction info</small>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 bg-light">
        <form id="editProductForm">
          <input type="hidden" id="editProductId">
          <div class="row g-4">
            <!-- Left Column: Product & Order Details -->
            <div class="col-md-7">
              <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                  <h6 class="fw-bold mb-3 d-flex align-items-center">
                    <i class="ti ti-info-circle text-warning me-2"></i> Product Information
                  </h6>
                  <div class="mb-3">
                    <label for="editProductName" class="form-label text-muted small text-uppercase">Product Name</label>
                    <input type="text" class="form-control bg-light border-0" id="editProductName"
                      list="productSuggestions" required>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="editPlatform" class="form-label text-muted small text-uppercase">Platform</label>
                      <select class="form-select bg-light border-0" id="editPlatform" required>
                        <option value="">Select Platform</option>
                        <?php foreach ($platforms as $platform): ?>
                          <option value="<?php echo $platform['id']; ?>">
                            <?php echo htmlspecialchars($platform['name']); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="editCategory" class="form-label text-muted small text-uppercase">Category</label>
                      <select class="form-select bg-light border-0" id="editCategory" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                          <option value="<?php echo $category['id']; ?>">
                            <?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                  <h6 class="fw-bold mb-3 d-flex align-items-center">
                    <i class="ti ti-shopping-cart text-warning me-2"></i> Order Details
                  </h6>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="editOrderNumber" class="form-label text-muted small text-uppercase">Order
                        Number</label>
                      <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="ti ti-hash"></i></span>
                        <input type="text" class="form-control bg-light border-0" id="editOrderNumber"
                          name="order_number">
                      </div>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="editProductQuantity"
                        class="form-label text-muted small text-uppercase">Quantity</label>
                      <input type="number" class="form-control bg-light border-0" id="editProductQuantity"
                        name="quantity" min="1">
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="editPaymentType" class="form-label text-muted small text-uppercase">Payment
                        Type</label>
                      <select class="form-select bg-light border-0" id="editPaymentType" name="payment_type">
                        <option value="GCash">GCash</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="PayPal">PayPal</option>
                        <option value="Cash">Cash</option>
                      </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="editOrderStatus" class="form-label text-muted small text-uppercase">Order
                        Status</label>
                      <select class="form-select bg-light border-0" id="editOrderStatus" name="order_status">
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
                </div>
              </div>
            </div>

            <!-- Right Column: Pricing & Commission -->
            <div class="col-md-5">
              <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-4">
                  <h6 class="fw-bold mb-4 d-flex align-items-center">
                    <i class="ti ti-receipt text-warning me-2"></i> Pricing & Commission
                  </h6>

                  <div class="mb-4">
                    <label for="editPrice" class="form-label text-muted small text-uppercase">Actual Price</label>
                    <div class="input-group">
                      <span class="input-group-text bg-warning text-white border-0">&#8369;</span>
                      <input type="number" class="form-control bg-light border-0" id="editPrice" name="price"
                        step="0.01" required>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-12 mb-3">
                      <label for="editCommissionRate" class="form-label text-muted small text-uppercase">Commission Rate
                        (%)</label>
                      <input type="number" class="form-control bg-light border-0" id="editCommissionRate"
                        name="commission_rate" step="0.01" required>
                    </div>
                    <div class="col-md-12 mb-4">
                      <label for="editCommissionAmount"
                        class="form-label text-muted small text-uppercase text-warning fw-bold">Calculated
                        Commission</label>
                      <div class="input-group">
                        <span class="input-group-text bg-warning-subtle text-warning border-0">&#8369;</span>
                        <input type="number" class="form-control bg-warning-subtle text-warning border-0 fw-bold"
                          id="editCommissionAmount" name="total_commission" step="0.01" required>
                      </div>
                    </div>
                  </div>

                  <div class="bg-light rounded-3 p-3 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                      <span class="text-muted">Subtotal:</span>
                      <span class="fw-semibold"><input type="number"
                          class="form-control-plaintext text-end p-0 fw-semibold" id="editSubtotal" name="subtotal"
                          value="0.00" readonly></span>
                    </div>
                    <div class="row mb-2">
                      <div class="col-6 text-muted">Shipping:</div>
                      <div class="col-6"><input type="number"
                          class="form-control form-control-sm text-end bg-white border-0 shadow-sm" id="editShipping"
                          name="shipping" step="0.01"></div>
                    </div>
                    <div class="row mb-2">
                      <div class="col-6 text-muted">Coupon:</div>
                      <div class="col-6"><input type="number"
                          class="form-control form-control-sm text-end bg-white border-0 shadow-sm" id="editCoupon"
                          name="coupon" step="0.01"></div>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                      <span class="fw-bold text-dark fs-4">Total:</span>
                      <div class="text-end">
                        <input type="number" class="form-control-plaintext text-end p-0 fs-4 fw-bold text-warning"
                          id="editTotalAmount" name="total_amount" value="0.00" readonly>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer bg-light border-0 px-4 py-3">
        <button type="button" class="btn btn-link text-muted text-decoration-none"
          data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-warning text-white px-4 py-2 rounded-3 shadow-sm" id="updateProduct">
          <i class="ti ti-check me-1"></i> Update Product
        </button>
      </div>
    </div>
  </div>
</div>

<!-- View Product Modal - Modern Design -->
<div class="modal fade" id="viewProductModal" tabindex="-1" aria-labelledby="viewProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header bg-primary text-white border-0">
        <div>
          <h5 class="modal-title mb-0 d-flex align-items-center gap-2" id="viewProductModalLabel">
            <i class="ti ti-package"></i>
            <span class="text-white">Product Overview</span>
          </h5>
          <small class="text-white-50">Detailed performance and commission breakdown</small>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body bg-light">
        <div class="card border-0 shadow-sm mb-3">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
              <div>
                <h4 class="mb-1" id="viewProductName">-</h4>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                  <span id="viewPlatform" class="badge bg-primary-subtle text-primary fw-semibold">-</span>
                  <span id="viewCategory" class="badge bg-secondary-subtle text-secondary">-</span>
                </div>
              </div>
              <div class="text-end">
                <div class="small text-muted mb-1">Performance</div>
                <div id="viewPerformance" class="fs-6 fw-semibold">-</div>
              </div>
            </div>

            <div class="row g-3">
              <div class="col-md-4">
                <div class="p-3 rounded-3 bg-body-secondary h-100">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-muted small">Actual Price</span>
                    <i class="ti ti-cash text-primary"></i>
                  </div>
                  <div class="fs-5 fw-semibold" id="viewPrice">-</div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="p-3 rounded-3 bg-body-secondary h-100">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-muted small">Commission Rate</span>
                    <i class="ti ti-percentage text-success"></i>
                  </div>
                  <div class="fs-5 fw-semibold" id="viewCommissionRate">-</div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="p-3 rounded-3 bg-body-secondary h-100">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-muted small">Total Orders</span>
                    <i class="ti ti-shopping-cart text-info"></i>
                  </div>
                  <div class="fs-5 fw-semibold" id="viewTotalOrders">-</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
          <div class="card-body">
            <h6 class="card-title text-muted small text-uppercase fw-semibold mb-3 d-flex align-items-center gap-2">
              <i class="ti ti-shopping-cart text-primary"></i> Order Details
            </h6>
            <div class="row g-3">
              <div class="col-md-3 col-6">
                <div class="small text-muted mb-1">Order #</div>
                <div class="fw-semibold" id="viewOrderNumber">-</div>
              </div>
              <div class="col-md-3 col-6">
                <div class="small text-muted mb-1">Quantity</div>
                <div class="fw-semibold" id="viewQuantity">-</div>
              </div>
              <div class="col-md-3 col-6">
                <div class="small text-muted mb-1">Payment Method</div>
                <div class="fw-semibold" id="viewPaymentType">-</div>
              </div>
              <div class="col-md-3 col-6">
                <div class="small text-muted mb-1">Status</div>
                <div class="fw-semibold" id="viewOrderStatus">-</div>
              </div>
            </div>
            <hr class="my-3 opacity-25">
            <div class="row g-3">
              <div class="col-md-3 col-6">
                <div class="small text-muted mb-1">Subtotal</div>
                <div class="fw-semibold" id="viewSubtotal">-</div>
              </div>
              <div class="col-md-3 col-6">
                <div class="small text-muted mb-1">Shipping</div>
                <div class="fw-semibold" id="viewShipping">-</div>
              </div>
              <div class="col-md-3 col-6">
                <div class="small text-muted mb-1">Coupon</div>
                <div class="fw-semibold" id="viewCoupon">-</div>
              </div>
              <div class="col-md-3 col-6">
                <div class="small text-muted mb-1 text-primary">Total Amount</div>
                <div class="fw-bold text-primary" id="viewTotalAmount">-</div>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-3 mt-3">
          <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="text-muted small text-uppercase fw-semibold">Total Commission</span>
                  <i class="ti ti-chart-bar text-success"></i>
                </div>
                <div class="fs-4 fw-bold text-success mb-1" id="viewTotalCommission">-</div>
                <p class="text-muted small mb-0" id="viewPerformanceDetail">
                  Commission earned based on all completed orders for this product.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <span class="text-muted small text-uppercase fw-semibold d-block mb-2">Timeline</span>
                <div class="d-flex flex-column gap-1">
                  <div class="d-flex align-items-center gap-2">
                    <i class="ti ti-calendar-plus text-primary"></i>
                    <span class="small text-muted">Created</span>
                    <span class="ms-auto fw-semibold small" id="viewCreatedDate">-</span>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <i class="ti ti-calendar-stats text-warning"></i>
                    <span class="small text-muted">Last Updated</span>
                    <span class="ms-auto fw-semibold small" id="viewUpdatedDate">-</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer border-0 bg-light">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
          <i class="ti ti-x me-1"></i> Close
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Product Suggestions Datalist -->
<datalist id="productSuggestions"></datalist>