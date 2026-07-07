<!-- Add Platform Modal -->
<div class="modal fade" id="addPlatformModal" tabindex="-1" aria-labelledby="addPlatformModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addPlatformModalLabel">Add New Platform</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="addPlatformForm">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="platformName" class="form-label">Platform Name</label>
                <input type="text" class="form-control" id="platformName" name="platformName" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="platformStatus" class="form-label">Status</label>
                <select class="form-select" id="platformStatus" name="platformStatus" required>
                  <option value="connected" selected>Connected</option>
                  <option value="manual">Manual</option>
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="commissionRate" class="form-label">Commission Rate (%)</label>
                <input type="number" class="form-control" id="commissionRate" name="commissionRate" step="0.01" min="0" max="100" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="platformRulesNotes" class="form-label">Rules & Notes</label>
                <input type="text" class="form-control" id="platformRulesNotes" name="platformRulesNotes">
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="savePlatform">Save Platform</button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Platform Modal -->
<div class="modal fade" id="editPlatformModal" tabindex="-1" aria-labelledby="editPlatformModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title text-white" id="editPlatformModalLabel">
          <i class="ti ti-building me-2"></i>Edit Platform
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editPlatformForm">
          <input type="hidden" id="editPlatformId" name="editPlatformId">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="editPlatformName" class="form-label">Platform Name</label>
                <input type="text" class="form-control" id="editPlatformName" name="editPlatformName" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="editPlatformStatus" class="form-label">Status</label>
                <select class="form-select" id="editPlatformStatus" name="editPlatformStatus" required>
                  <option value="connected">Connected</option>
                  <option value="manual">Manual</option>
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="editCommissionRate" class="form-label">Commission Rate (%)</label>
                <input type="number" class="form-control" id="editCommissionRate" name="editCommissionRate" step="0.01" min="0" max="100" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="editPlatformRulesNotes" class="form-label">Rules & Notes</label>
                <input type="text" class="form-control" id="editPlatformRulesNotes" name="editPlatformRulesNotes">
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="updatePlatform">Update Platform</button>
      </div>
    </div>
  </div>
</div>

<!-- View Platform Modal -->
<div class="modal fade" id="viewPlatformModal" tabindex="-1" aria-labelledby="viewPlatformModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title text-white" id="viewPlatformModalLabel">
          <i class="ti ti-building me-2"></i>Platform Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <div class="d-flex align-items-center mb-4">
              <div class="flex-shrink-0 me-3">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                  <i class="ti ti-building text-primary fs-2"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <h4 class="mb-1" id="viewPlatformName">-</h4>
                <div class="d-flex align-items-center">
                  <span class="badge bg-light-success text-success fs-6 me-2" id="viewPlatformStatus">-</span>
                  <span class="text-muted" id="viewCommissionRate">-</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="card mb-3">
              <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                  <i class="ti ti-user me-2 text-primary"></i>
                  <h6 class="card-title mb-0">Status</h6>
                </div>
                <p class="mb-0" id="viewPlatformStatusDetail">-</p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card mb-3">
              <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                  <i class="ti ti-calendar me-2 text-primary"></i>
                  <h6 class="card-title mb-0">Created Date</h6>
                </div>
                <p class="mb-0" id="viewCreatedDate">-</p>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="card mb-3">
              <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                  <i class="ti ti-refresh me-2 text-primary"></i>
                  <h6 class="card-title mb-0">Last Updated</h6>
                </div>
                <p class="mb-0" id="viewUpdatedDate">-</p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card mb-3">
              <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                  <i class="ti ti-percentage me-2 text-primary"></i>
                  <h6 class="card-title mb-0">Commission Rate</h6>
                </div>
                <p class="mb-0" id="viewCommissionRateDetail">-</p>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center mb-2">
              <i class="ti ti-info-circle me-2 text-primary"></i>
              <h6 class="card-title mb-0">Rules & Notes</h6>
            </div>
            <p class="mb-0" id="viewPlatformRulesNotes">-</p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>