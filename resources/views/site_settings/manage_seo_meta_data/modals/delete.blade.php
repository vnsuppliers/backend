<!-- Modal -->
<div class="modal fade" id="deleteSepMetaDataModal" tabindex="-1" aria-labelledby="deleteSepMetaDataModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="deleteSepMetaDataModalLabel">Edit SEO Meta Data</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/delete_seo_meta') }}" method="post">
                @csrf
                <input type="hidden" name="id" class="deleteMetaId">
                <div class="modal-body text-center" style="max-height: 70vh; overflow-y: auto;">
                    <strong>Are you sure do you want to delete this record?</strong>
                    <span class="deleteMetaPageTitle text-danger"></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
