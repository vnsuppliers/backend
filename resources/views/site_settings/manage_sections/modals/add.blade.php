<!-- Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1" aria-labelledby="addSectionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="addSectionModalLabel">Add page section</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <form action="{{ url(Request::segment(1) .'/store_section') }}" method="post">
            @csrf
            <div class="modal-body">
                <div class="mb-3">
                    <label for="">Section name <span class="text-danger">*</span></label>
                    <input type="text" name="section_name" title="Section name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="">Section status <span class="text-danger">*</span></label>
                    <select name="status" id="" class="form-select" required>
                        <option value="">Select Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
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
