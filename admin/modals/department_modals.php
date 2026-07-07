 <!-- Add Department Modal -->
 <div class="modal fade" id="addDepartmentModal" tabindex="-1" aria-labelledby="addDepartmentModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
     <div class="modal-content">
       <div class="modal-header">
         <h5 class="modal-title" id="addDepartmentModalLabel">Add New Department</h5>
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
       </div>
       <div class="modal-body">
         <form id="addDepartmentForm">
           <div class="row">
             <div class="col-md-6">
               <div class="mb-3">
                 <label for="departmentName" class="form-label">Department Name</label>
                 <input type="text" class="form-control" id="departmentName" name="departmentName" required>
               </div>
             </div>
             <div class="col-md-6">
               <div class="mb-3">
                 <label for="departmentHead" class="form-label">Department Head</label>
                 <select class="form-select" id="departmentHead" name="departmentHead" required>
                   <option value="">Select Head</option>
                   <?php foreach ($users as $user): ?>
                     <option value="<?php echo $user['id']; ?>">
                       <?php
                        if (!empty($user['first_name']) && !empty($user['last_name'])) {
                          echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);
                        } else {
                          echo htmlspecialchars($user['username']);
                        }
                        ?>
                     </option>
                   <?php endforeach; ?>
                 </select>
               </div>
             </div>
           </div>
           <div class="row">
             <div class="col-md-12">
               <div class="mb-3">
                 <label for="departmentDescription" class="form-label">Description</label>
                 <textarea class="form-control" id="departmentDescription" name="departmentDescription" rows="3"></textarea>
               </div>
             </div>
           </div>
           <div class="row">
             <div class="col-md-6">
               <div class="mb-3">
                 <label for="employeeCount" class="form-label">Employee Count</label>
                 <input type="number" class="form-control" id="employeeCount" name="employeeCount" min="1">
               </div>
             </div>
             <div class="col-md-6">
               <div class="mb-3">
                 <label for="departmentStatus" class="form-label">Status</label>
                 <select class="form-select" id="departmentStatus" name="departmentStatus" required>
                   <option value="active" selected>Active</option>
                   <option value="pending">Pending</option>
                   <option value="inactive">Inactive</option>
                 </select>
               </div>
             </div>
           </div>
         </form>
       </div>
       <div class="modal-footer">
         <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         <button type="button" class="btn btn-primary" id="saveDepartment">Save Department</button>
       </div>
     </div>
   </div>
 </div>


 <!-- Edit Department Modal -->
 <div class="modal fade" id="editDepartmentModal" tabindex="-1" aria-labelledby="editDepartmentModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
     <div class="modal-content">
       <div class="modal-header bg-primary text-white">
         <h5 class="modal-title text-white" id="editDepartmentModalLabel">
           <i class="ti ti-building me-2"></i>Edit Department
         </h5>
         <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
       </div>
       <div class="modal-body">
         <form id="editDepartmentForm">
           <input type="hidden" id="editDepartmentId" name="editDepartmentId">
           <div class="row">
             <div class="col-md-6">
               <div class="mb-3">
                 <label for="editDepartmentName" class="form-label">Department Name</label>
                 <input type="text" class="form-control" id="editDepartmentName" name="editDepartmentName" required>
               </div>
             </div>
             <div class="col-md-6">
               <div class="mb-3">
                 <label for="editDepartmentHead" class="form-label">Department Head</label>
                 <select class="form-select" id="editDepartmentHead" name="editDepartmentHead" required>
                   <option value="">Select Head</option>
                   <?php foreach ($users as $user): ?>
                     <option value="<?php echo $user['id']; ?>">
                       <?php
                        if (!empty($user['first_name']) && !empty($user['last_name'])) {
                          echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);
                        } else {
                          echo htmlspecialchars($user['username']);
                        }
                        ?>
                     </option>
                   <?php endforeach; ?>
                 </select>
               </div>
             </div>
           </div>
           <div class="row">
             <div class="col-md-12">
               <div class="mb-3">
                 <label for="editDepartmentDescription" class="form-label">Description</label>
                 <textarea class="form-control" id="editDepartmentDescription" name="editDepartmentDescription" rows="3"></textarea>
               </div>
             </div>
           </div>
           <div class="row">
             <div class="col-md-6">
               <div class="mb-3">
                 <label for="editEmployeeCount" class="form-label">Employee Count</label>
                 <input type="number" class="form-control" id="editEmployeeCount" name="editEmployeeCount" min="1">
               </div>
             </div>
             <div class="col-md-6">
               <div class="mb-3">
                 <label for="editDepartmentStatus" class="form-label">Status</label>
                 <select class="form-select" id="editDepartmentStatus" name="editDepartmentStatus" required>
                   <option value="active">Active</option>
                   <option value="pending">Pending</option>
                   <option value="inactive">Inactive</option>
                 </select>
               </div>
             </div>
           </div>
         </form>
       </div>
       <div class="modal-footer">
         <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         <button type="button" class="btn btn-primary" id="updateDepartment">Update Department</button>
       </div>
     </div>
   </div>
 </div>
 
 <!-- View Department Modal -->
 <div class="modal fade" id="viewDepartmentModal" tabindex="-1" aria-labelledby="viewDepartmentModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
     <div class="modal-content">
       <div class="modal-header bg-primary text-white">
         <h5 class="modal-title text-white" id="viewDepartmentModalLabel">
           <i class="ti ti-building me-2"></i>Department Details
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
                 <h4 class="mb-1" id="viewDepartmentName">-</h4>
                 <div class="d-flex align-items-center">
                   <span class="badge bg-light-success text-success fs-6 me-2" id="viewDepartmentStatus">-</span>
                   <span class="text-muted" id="viewEmployeeCount">-</span> <span class="text-muted ms-1">employees</span>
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
                   <h6 class="card-title mb-0">Department Head</h6>
                 </div>
                 <p class="mb-0" id="viewDepartmentHead">-</p>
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
                   <i class="ti ti-users me-2 text-primary"></i>
                   <h6 class="card-title mb-0">Employee Count</h6>
                 </div>
                 <p class="mb-0" id="viewEmployeeCountDetail">-</p>
               </div>
             </div>
           </div>
         </div>

         <div class="card">
           <div class="card-body">
             <div class="d-flex align-items-center mb-2">
               <i class="ti ti-info-circle me-2 text-primary"></i>
               <h6 class="card-title mb-0">Description</h6>
             </div>
             <p class="mb-0" id="viewDepartmentDescription">-</p>
           </div>
         </div>
       </div>
       <div class="modal-footer">
         <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
       </div>
     </div>
   </div>
 </div>