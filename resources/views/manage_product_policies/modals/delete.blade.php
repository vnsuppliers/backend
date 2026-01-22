<!-- Add Product Modal -->
<div class="modal fade" id="deleteProductPoliciesModal" tabindex="-1" aria-labelledby="deleteProductPoliciesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg px-3">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="deleteProductPoliciesModalLabel">Delete product policies</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/delete_policy') }}" method="post">
                @csrf
                <input type="hidden" name="id" class="policyId">
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row">

                        <!-- Policy Title -->
                        <div class="col-md-12 mb-3 text-center">
                            <strong>Are you sure do you want to delete this record?</strong>
                            <br>
                            <span class="text-denger policyTitle " ></span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Policy</button>
                </div>
            </form>
        </div>
    </div>
</div>

