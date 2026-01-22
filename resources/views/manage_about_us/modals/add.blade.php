<!-- Modal -->
<div class="modal fade" id="addAboutUsModal" tabindex="-1" aria-labelledby="addAboutUsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content px-2">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="addAboutUsModalLabel">Add new</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/store_about_us') }}" method="post">
                @csrf
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="mb-3">
                        <label for="">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="" class="form-control" required title="title">
                    </div>
                    <div class="mb-3">
                        <label for="">Value <span class="text-danger">*</span></label>
                        <input type="text" name="value" class="form-control" required placeholder="10K+" title="Value">
                    </div>

                    <div class="mb-3">
                        <label for="">Service icon <span class="text-danger">*</span></label>
                        <input type="text" name="icon" class="form-control" required placeholder="e.g. fa-solid fa-circle-question" title="Service icon">
                    </div>

                    <div class="mb-3">
                        <label for="">Service status <span class="text-danger">*</span></label>
                        <select name="status" id="" class="form-select" required>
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
