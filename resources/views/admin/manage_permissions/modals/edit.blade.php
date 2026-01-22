<!-- Add Permission Modal -->
<div class="modal fade" id="editPermissionModal" tabindex="-1" aria-labelledby="editPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPermissionModalLabel"> Permission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/permission_store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" class="editPModalId">
                <div class="modal-body">

                    <!-- Permission Name -->
                    <div class="mb-3">
                        <label>Permission Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control editPModalName" required>
                    </div>

                    <!-- Guard Name -->
                    <div class="mb-3">
                        <label>Guard Name <span class="text-danger">*</span></label>
                        <select name="guard_name" class="form-select editPmodalGuradName" required>
                            <option value="">Select Guard Name</option>
                            <option value="web">Web</option>
                            <option value="api">Api</option>
                            <option value="vendor">Vendor</option>
                            <option value="customer">Customer</option>
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label>Permission Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select editPModalStatus" required>
                            <option value="">Select Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
