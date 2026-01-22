<!-- Delete Category Modal -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable px-3">
        <div class="modal-content">
            <div class="modal-header justify-content-between sticky-top top-0">
                <h5 class="modal-title" id="deleteCategoryModalLabel">Delete Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ url(Request::segment(1) . '/delete-category') }}" method="post">
                @csrf
                <input type="hidden" name="id" id="delete_category_id">

                <div class="modal-body text-center py-4">
                    <p class="mb-2 fw-bold">Are you sure you want to delete this record?</p>
                    <p id="deletCategoryName" class="text-muted"></p>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="confirmDeleteCategory">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
