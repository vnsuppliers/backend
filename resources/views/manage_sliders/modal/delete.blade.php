<!-- Modal -->
<div class="modal fade" id="deleteOurSlidersModal" tabindex="-1" aria-labelledby="deleteOurSlidersModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h1 class="modal-title fs-5" id="deleteOurSlidersModalLabel">Delete slider</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url(Request::segment(1) . '/delete_slider') }}" method="post">
                @csrf
                <input type="hidden" name="id" class="deleteSliderId">
                <div class="modal-body text-center" style="max-height: 70vh; overflow-y: auto;">
                    <div class="mb-3">
                        <strong class="text-center">Are you sure want to delete this slider? </strong><span class="text-danger deleteSliderName"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
