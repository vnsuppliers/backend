<!-- Modal -->
<div class="modal fade" id="editOurServicesModal" tabindex="-1" aria-labelledby="editOurServicesModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="editOurServicesModalLabel">Edit service</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/store_service') }}" method="post">
                @csrf
                <input type="hidden" name="id" class="editServiceId" >
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="mb-3">
                        <label for="">Service name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="" class="form-control editServivcename" required title="Service name">
                    </div>
                    <div class="mb-3">
                        <label for="">Service icon <span class="text-danger">*</span></label>
                        <input type="text" name="icon" class="form-control editServiceIcon" required placeholder="e.g. fa-solid fa-circle-question" title="Service icon">
                        <small class="text-muted">Enter Font Awesome class for the icon</small>
                    </div>
                    <div class="mb-3">
                        <label for="">Service description <span class="text-danger">*</span></label>
                        <textarea name="description" title="description" class="form-control editServiceDescription" style="height: 120px;"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="">Service status <span class="text-danger">*</span></label>
                        <select name="status" id="" class="form-select editServiceStatus" required>
                            <option value="">Select status</option>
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
