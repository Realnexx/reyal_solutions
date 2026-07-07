<!-- Add Role Modal -->
<div class="modal fade" id="createRoleModal" tabindex="-1" aria-labelledby="createRoleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createRoleModalLabel">Add New Role</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="addRoleForm">
          <div class="mb-3">
            <label for="roleName" class="form-label">Role Name</label>
            <input type="text" class="form-control" id="roleName" name="name" placeholder="Enter role name" required>
          </div>
          <div class="mb-3">
            <label for="roleDescription" class="form-label">Description</label>
            <textarea class="form-control" id="roleDescription" name="description" rows="3"
              placeholder="Enter role description"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveRole">Add Role</button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Role Modal -->
<div class="modal fade" id="editRoleModal" tabindex="-1" aria-labelledby="editRoleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editRoleModalLabel">Edit Role</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editRoleForm">
          <input type="hidden" id="editRoleId" name="id">
          <div class="mb-3">
            <label for="editRoleName" class="form-label">Role Name</label>
            <input type="text" class="form-control" id="editRoleName" name="name" placeholder="Enter role name"
              required>
          </div>
          <div class="mb-3">
            <label for="editRoleDescription" class="form-label">Description</label>
            <textarea class="form-control" id="editRoleDescription" name="description" rows="3"
              placeholder="Enter role description"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="updateRole">Save Changes</button>
      </div>
    </div>
  </div>
</div>

<!-- Manage Permissions Modal -->
<div class="modal fade" id="managePermissionsModal" tabindex="-1" aria-labelledby="managePermissionsModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="managePermissionsModalLabel">Manage Permissions: <span id="permissionRoleName"
            class="text-primary"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="managePermissionsForm">
          <input type="hidden" id="permissionRoleId" name="role_id">
          
          <!-- Search Row -->
          <div class="mb-3">
            <div class="input-group search-group">
              <span class="input-group-text bg-transparent border-end-0">
                <i class="ti ti-search text-muted"></i>
              </span>
              <input type="text" class="form-control border-start-0 ps-0" id="searchRolePerms" 
                placeholder="Search modules or permissions...">
            </div>
          </div>

          <!-- Permissions Accordion -->
          <div class="accordion accordion-flush custom-perm-accordion" id="rolePermsAccordion">
            <div class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2"></div>
              Loading modules and permissions...
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="me-auto">
          <button type="button" class="btn btn-outline-secondary btn-sm" id="selectAllPermissions">Select All</button>
          <button type="button" class="btn btn-outline-secondary btn-sm" id="deselectAllPermissions">Deselect
            All</button>
        </div>
        <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="savePermissions">Save Permissions</button>
      </div>
    </div>
  </div>
</div>

<!-- System Permissions (Pages) Management Modal -->
<div class="modal fade" id="systemPermissionsModal" tabindex="-1" aria-labelledby="systemPermissionsModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="systemPermissionsModalLabel">
          <i class="ti ti-lock me-2 text-primary"></i>System Permissions
        </h5>
        <div class="ms-auto d-flex gap-2">
          <button type="button" class="btn btn-sm btn-primary" id="openAddPermModal">
            <i class="ti ti-plus me-1"></i>New Permission
          </button>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      </div>
      <div class="modal-body">
        <!-- Search Field -->
        <div class="mb-4">
          <div class="input-group">
            <span class="input-group-text bg-transparent border-end-0">
              <i class="ti ti-search text-muted"></i>
            </span>
            <input type="text" class="form-control border-start-0 ps-0" id="searchSystemPerms" placeholder="Search permissions by name, slug, or category...">
          </div>
        </div>

        <!-- Permissions Table will show here -->

        <!-- Accordion for Grouped Permissions -->
        <div class="accordion accordion-flush" id="systemPermsAccordion">
          <!-- Populated via JavaScript -->
          <div class="text-center text-muted py-5">
            <div class="spinner-border spinner-border-sm me-2"></div>
            Loading permissions...
          </div>
        </div>

        <!-- Inline Edit Row (retired in favor of modal) -->
        <div id="retiredEditPlaceholder" class="d-none"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Permission Modal -->
<div class="modal fade" id="editPermissionModal" tabindex="-1" aria-labelledby="editPermissionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editPermissionModalLabel">
          <i class="ti ti-edit me-2 text-primary"></i>Edit Permission
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editPermId">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold">Permission Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="editPermName">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Slug</label>
            <input type="text" class="form-control" id="editPermSlug">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Category</label>
            <input type="text" class="form-control" id="editPermCategory">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Page <span class="text-danger">*</span></label>
            <select class="form-select" id="editPermPageId">
              <option value="">Select Page...</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Description</label>
            <textarea class="form-control" id="editPermDesc" rows="3"></textarea>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Status</label>
            <select class="form-select" id="editPermStatus">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveEditPermBtn">
          <span id="editPermSpinner" class="spinner-border spinner-border-sm d-none"></span>
          Save Changes
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Add Permission Modal -->
<div class="modal fade" id="addPermissionModal" tabindex="-1" aria-labelledby="addPermissionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addPermissionModalLabel">
          <i class="ti ti-plus me-2 text-primary"></i>Add New Permission
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold">Permission Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="newPermName" placeholder="e.g. View Dashboard">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Slug</label>
            <input type="text" class="form-control" id="newPermSlug" placeholder="e.g. dashboard.view">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Category</label>
            <input type="text" class="form-control" id="newPermCategory" placeholder="e.g. System">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Page <span class="text-danger">*</span></label>
            <select class="form-select" id="newPermPageId">
              <option value="">Select Page...</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Description</label>
            <textarea class="form-control" id="newPermDesc" rows="3" placeholder="Optional description"></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="addPermissionBtn">
          <span id="addPermSpinner" class="spinner-border spinner-border-sm d-none"></span>
          Add Permission
        </button>
      </div>
    </div>
  </div>
</div>