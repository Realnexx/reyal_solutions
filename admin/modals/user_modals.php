<!-- Add User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createUserModalLabel">Add New User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="addUserForm">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="firstName" class="form-label">First Name</label>
              <input type="text" class="form-control" id="firstName" name="first_name" placeholder="Enter first name" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="middleName" class="form-label">Middle Name</label>
              <input type="text" class="form-control" id="middleName" name="middle_name" placeholder="Enter middle name">
            </div>
            <div class="col-md-4 mb-3">
              <label for="lastName" class="form-label">Last Name</label>
              <input type="text" class="form-control" id="lastName" name="last_name" placeholder="Enter last name" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="userEmail" class="form-label">Email Address</label>
              <input type="email" class="form-control" id="userEmail" name="email" placeholder="Enter email" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="userUsername" class="form-label">Username</label>
              <input type="text" class="form-control" id="userUsername" name="username" placeholder="Enter username" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="userPassword" class="form-label">Password</label>
              <input type="password" class="form-control" id="userPassword" name="password" placeholder="Enter password" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="userStatus" class="form-label">Status</label>
              <select class="form-select" id="userStatus" name="status">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="suspended">Suspended</option>
                <option value="archived">Archived</option>
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="userRole" class="form-label">Assign Role</label>
              <select class="form-select" id="userRole" name="role_id" required>
                <option value="">Select a role</option>
                <?php 
                $roles = getAllRolesWithCounts();
                foreach ($roles as $role): 
                ?>
                <option value="<?php echo $role['id']; ?>"><?php echo $role['name']; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label for="userDepartment" class="form-label">Assign Department</label>
              <select class="form-select" id="userDepartment" name="department_id">
                <option value="">Select a department (Optional)</option>
                <?php 
                $conn = getDBConnection();
                $deptResult = $conn->query("SELECT id, name FROM departments WHERE status = 'active' ORDER BY name ASC");
                if ($deptResult && $deptResult->num_rows > 0) {
                  while ($dept = $deptResult->fetch_assoc()) {
                    echo '<option value="' . $dept['id'] . '">' . htmlspecialchars($dept['name']) . '</option>';
                  }
                }
                $conn->close();
                ?>
              </select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveUser">Create User</button>
      </div>
    </div>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editUserForm">
          <input type="hidden" id="editUserId" name="id">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="editFirstName" class="form-label">First Name</label>
              <input type="text" class="form-control" id="editFirstName" name="first_name" placeholder="Enter first name" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="editMiddleName" class="form-label">Middle Name</label>
              <input type="text" class="form-control" id="editMiddleName" name="middle_name" placeholder="Enter middle name">
            </div>
            <div class="col-md-4 mb-3">
              <label for="editLastName" class="form-label">Last Name</label>
              <input type="text" class="form-control" id="editLastName" name="last_name" placeholder="Enter last name" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="editUserEmail" class="form-label">Email Address</label>
              <input type="email" class="form-control" id="editUserEmail" name="email" placeholder="Enter email" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="editUserUsername" class="form-label">Username</label>
              <input type="text" class="form-control" id="editUserUsername" name="username" placeholder="Enter username" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="editUserStatus" class="form-label">Status</label>
              <select class="form-select" id="editUserStatus" name="status">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="suspended">Suspended</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label for="editUserRole" class="form-label">User Role</label>
              <select class="form-select" id="editUserRole" name="role_id" required>
                <option value="">Select a role</option>
                <?php foreach ($roles as $role): ?>
                <option value="<?php echo $role['id']; ?>"><?php echo $role['name']; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label for="editUserDepartment" class="form-label">Department</label>
              <select class="form-select" id="editUserDepartment" name="department_id">
                <option value="">Select a department</option>
                <?php 
                $conn = getDBConnection();
                $deptResult = $conn->query("SELECT id, name FROM departments WHERE status = 'active' ORDER BY name ASC");
                if ($deptResult && $deptResult->num_rows > 0) {
                  while ($dept = $deptResult->fetch_assoc()) {
                    echo '<option value="' . $dept['id'] . '">' . htmlspecialchars($dept['name']) . '</option>';
                  }
                }
                $conn->close();
                ?>
              </select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="updateUser">Update User</button>
      </div>
    </div>
  </div>
</div>

<!-- Change User Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="changePasswordModalLabel">Change User Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="changePasswordForm">
          <input type="hidden" id="passwordUserId" name="id">
          <div class="mb-3">
            <label for="newPassword" class="form-label">New Password</label>
            <input type="password" class="form-control" id="newPassword" name="password" placeholder="Enter new password" required>
          </div>
          <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirm New Password</label>
            <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm new password" required>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveNewPassword">Save Changes</button>
      </div>
    </div>
  </div>
</div>

<!-- View User Modal -->
<div class="modal fade" id="viewUserModal" tabindex="-1" aria-labelledby="viewUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewUserModalLabel">User Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3 pb-3 border-bottom">
          <div class="col-md-4 text-center">
            <div class="mb-3">
              <img id="viewUserAvatar" src="assets/images/profile/user-1.jpg" alt="user" class="rounded-circle img-fluid" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #f0f0f0;">
            </div>
            <h5 id="viewUserFullName" class="mb-1">Name</h5>
            <p id="viewUserUsername" class="text-muted mb-0">@username</p>
            <span id="viewUserStatus" class="badge bg-primary mt-2">Active</span>
          </div>
          <div class="col-md-8">
            <h6 class="fw-bold mb-3">Profile Information</h6>
            <div class="row mb-2">
              <div class="col-sm-4 text-muted">Email</div>
              <div class="col-sm-8" id="viewUserEmail">-</div>
            </div>
            <div class="row mb-2">
              <div class="col-sm-4 text-muted">Phone</div>
              <div class="col-sm-8" id="viewUserPhone">-</div>
            </div>
            <div class="row mb-2">
              <div class="col-sm-4 text-muted">Role</div>
              <div class="col-sm-8 fw-semibold text-primary" id="viewUserRoleName">-</div>
            </div>
            <div class="row mb-2">
              <div class="col-sm-4 text-muted">Department</div>
              <div class="col-sm-8" id="viewUserDepartmentName">-</div>
            </div>
            <div class="row mb-2">
              <div class="col-sm-4 text-muted">User Type</div>
              <div class="col-sm-8" id="viewUserType">-</div>
            </div>
            <div class="row mb-2 mt-4">
              <h6 class="fw-bold mb-3">System Information</h6>
            </div>
             <div class="row mb-2">
              <div class="col-sm-4 text-muted">Created At</div>
              <div class="col-sm-8" id="viewUserCreated">-</div>
            </div>
            <div class="row mb-2">
              <div class="col-sm-4 text-muted">Last Updated</div>
              <div class="col-sm-8" id="viewUserUpdated">-</div>
            </div>
             <div class="row mb-2">
              <div class="col-sm-4 text-muted">Last Login</div>
              <div class="col-sm-8" id="viewUserLastLogin">-</div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
