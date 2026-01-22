<div class="modal fade" id="editSellerSupportModal" tabindex="-1" aria-labelledby="editSellerSupportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg px-3">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="editSellerSupportModalLabel">Resolution note</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/seller-support/resolve') }}" method="post">
                @csrf
                <input type="hidden" name="id" class="sellerSupportId">

                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <strong>Issue: </strong>
                            <span id="issueInput"></span>
                        </div>

                        <div class="col-md-12 mb-3">
                            <strong>Description: </strong>
                            <span id="description"></span>
                        </div>


                        <div class="col-md-12 mb-3">
                            <label>Resolution Note <span class="text-danger">*</span></label>
                            <textarea id="resolutionNote" class="form-control" style="height: 120px;" name="resolution_note" required></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
