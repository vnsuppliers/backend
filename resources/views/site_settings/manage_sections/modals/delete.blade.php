<!-- Modal -->
<div class="modal fade" id="showSectionDeleteModal" tabindex="-1" aria-labelledby="showSectionDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="showSectionDeleteModalLabel">Delete section</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <form action="{{ url(Request::segment(1) .'/section_delete') }}" method="post">
            @csrf
            <input type="hidden" class="editSectionId" name="id">
            <div class="modal-body text-center">
                <strong>Are you sure do you want to delete thei record?</strong>
                <span class="editSectionName text-danger"></span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
        </form>
    </div>
  </div>
</div>
