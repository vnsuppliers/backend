<!-- Modal -->
<div class="modal fade" id="addSlidersModal" tabindex="-1" aria-labelledby="addSlidersModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="addSlidersModalLabel">Add Slider</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/store_slider') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="mb-3">
                        <label for="">Slider title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="" class="form-control" required title="Slider title">
                    </div>
                     <div class="mb-3">
                        <label for="">Slider subtitle <span class="text-danger">*</span></label>
                        <input type="text" name="subtitle" id="" class="form-control" required title="Slider subtitle">
                    </div>
                    <div class="mb-3">
                        <label for="">Slider description <span class="text-danger">*</span></label>
                        <textarea name="description" title="description" class="form-control" style="height: 120px;"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="">Slider status <span class="text-danger">*</span></label>
                        <select name="status" id="" class="form-select" required>
                            <option value="">Select status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="">Slider image
                            <span class="text-danger">
                                <small>
                                    (JPG / JPEG / PNG only. Max size 2 MB)
                                </small>*
                            </span>
                        </label>
                        <input type="file" name="image" class="form-control" required>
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
