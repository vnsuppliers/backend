<!-- Modal -->
<div class="modal fade" id="deleteRoleModal" tabindex="-1" aria-labelledby="deleteRoleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="deleteRoleModalLabel">Delete Role</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <form action="{{ url(Request::segment(1) .'/delete_role') }}" method="post">
        @csrf
        <input type="hidden" name="id" class="roleId">
        
        <div class="modal-body text-center">
          <p class="mb-2">Are you sure you want to delete this role?</p>
          <strong class="roleName fs-5 text-danger"></strong>
        </div>
        
        <div class="modal-footer justify-content-center">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Delete</button>
        </div>
      </form>
      
    </div>
  </div>
</div>
