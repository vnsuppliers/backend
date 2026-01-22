<div class="modal fade" id="showDeletePermissionModal" tabindex="-1" aria-labelledby="showDeletePermissionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="showDeletePermissionModalLabel">Delete Permission</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="{{ url(Request::segment(1). '/delete_permission') }}" method="post">
        @csrf
        <div class="modal-body text-center">
            <!-- Hidden input for ID -->
            <input type="hidden" name="id" class="deletePermissionId">

            <strong>Are you sure you want to delete this permission?</strong>
            <!-- Span to show permission name -->
            <span class="showPermissionName text-danger d-block mt-2"></span>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-danger">Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>
