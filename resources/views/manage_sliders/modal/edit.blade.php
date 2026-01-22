<!-- Modal -->
<div class="modal fade" id="editSliderModal" tabindex="-1" aria-labelledby="editSliderModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="editSliderModalLabel">Edit Slider</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/store_slider') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" class="editsliderId">
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="mb-3">
                        <label for="">Slider title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="" class="form-control editServivceTitle" required title="Slider title">
                    </div>
                     <div class="mb-3">
                        <label for="">Slider subtitle <span class="text-danger">*</span></label>
                        <input type="text" name="subtitle" id="" class="form-control editServivceSubTitle" required title="Slider subtitle">
                    </div>
                    <div class="mb-3">
                        <label for="">Slider description <span class="text-danger">*</span></label>
                        <textarea name="description" title="description" class="form-control editsliderDescription" style="height: 120px;"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="">Slider status <span class="text-danger">*</span></label>
                        <select name="status" id="" class="form-select editsliderStatus" required>
                            <option value="">Select status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Current Slider Image</label>

                        <div id="sliderImagePreview" class="position-relative d-inline-block">
                            <!-- image injected via JS -->
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="">Slider image
                            <span class="text-danger">
                                <small>
                                    JPG / JPEG / PNG only. Max size 2 MB
                                </small>
                            </span>
                        </label>
                        <input
                            type="file"
                            name="image"
                            id="sliderImageInput"
                            class="form-control"
                            accept=".jpg,.jpeg,.png"
                        />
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
