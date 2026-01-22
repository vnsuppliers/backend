<!-- Modal -->
<div class="modal fade" id="editBlogModal" tabindex="-1" aria-labelledby="editBlogModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content px-2">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="editBlogModalLabel">Add new</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/store_blogs') }}" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" class="editBlogId">
                @csrf
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

                    <div class="mb-3">
                        <label for="">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="" class="form-control editBlogTitle" required title="title">
                    </div>

                    <div class="mb-3">
                        <label for="">Description <span class="text-danger">*</span></label>
                       <textarea name="description" class="form-control editBlogDescription" style="height: 120px;"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Current Image</label>

                        <div id="blogImagePreview" class="position-relative d-inline-block">
                            <!-- image injected via JS -->
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="">Image
                            <span class="text-danger">
                                <small>
                                    (JPG / JPEG / PNG only. Max size 2 MB)
                                </small>
                            </span>
                        </label>
                        <input type="file" name="image" class="form-control" id="blogImagePreviewInput" title="Image">
                    </div>

                    <div class="mb-3">
                        <label for="">Service status <span class="text-danger">*</span></label>
                        <select name="status" id="" class="form-select editBlogStatus" required>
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
