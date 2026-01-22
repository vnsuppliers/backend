<!-- Modal -->
<div class="modal fade" id="addBlogModal" tabindex="-1" aria-labelledby="addBlogModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content px-2">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="addBlogModalLabel">Add new</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/store_blogs') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

                    <div class="mb-3">
                        <label for="">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="" class="form-control" required title="title">
                    </div>

                    <div class="mb-3">
                        <label for="">Description <span class="text-danger">*</span></label>
                       <textarea name="description" class="form-control" style="height: 120px;"></textarea>
                    </div>

                    
                    <div class="mb-3">
                        <label for="">Image <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control" required title="Image">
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
