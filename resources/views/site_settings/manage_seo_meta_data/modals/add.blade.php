<!-- Modal -->
<div class="modal fade" id="addSepMetaDataModal" tabindex="-1" aria-labelledby="addSepMetaDataModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="addSepMetaDataModalLabel">Add seo meta data</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/store_seo_meta_data') }}" method="post">
                @csrf
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="mb-3">
                        <label for="">Page title <span class="text-danger">*</span></label>
                        <input type="text" name=" page_title" id="" class="form-control" required title="Page title">
                    </div>
                    <div class="mb-3">
                        <label for="">Meta title <span class="text-danger">*</span></label>
                        <input type="text" name="meta_title" id="" class="form-control" required title="Meta title">
                    </div>
                    <div class="mb-3">
                        <label for="">Meta keywords <span class="text-danger">*</span></label>
                        <textarea name="meta_keywords" title="Meta keywords" class="form-control" style="height: 120px;"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="">Meta description <span class="text-danger">*</span></label>
                        <textarea name="meta_description" title="Meta description" class="form-control" style="height: 120px;"></textarea>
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
