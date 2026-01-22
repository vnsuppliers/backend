@extends('layouts.app')

@section('content')
<div class="container px-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Manage Roles</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRolesModal">
                        Add Role
                    </button>
                </div>
                <div class="card-body">
                    <table id="rolesTable" class="table table-bordered table-striped text-center w-100">
                        <thead>
                            <tr>
                                <th class="text-center">S.no</th>
                                <th class="text-center">Role Name</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
@include('manage_roles.modals.add')
@include('manage_roles.modals.edit')
@include('manage_roles.modals.delete')
@endsection


@section('script')
<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {

    let table = $('#rolesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url(Request::segment(1) . '/manage_roles') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
        initComplete: function () {
            // Align and style search box cleanly using Bootstrap
            setTimeout(() => {
                let filterDiv = $('#rolesTable_filter');
                filterDiv.addClass('w-100 mb-3');
                
                filterDiv.find('label')
                    .addClass('d-flex align-items-center justify-content-start justify-content-md-end w-100');

                filterDiv.find('input')
                    .addClass('form-control ms-2')
                    .attr('placeholder', 'Search roles...')
                    .css({
                        'width': '200px',
                        'max-width': '100%'
                    });
            }, 100);
        }
    });




    // open edit modal
    $(document).on('click', '.open-edit', function(){
        let roleId = $(this).data('id');

        // alert(roleId);

        $.ajax({
            method: "GET",
            url: "{{ url(Request::segment(1) . '/show_role_edit_modal') }}/" + roleId,
            success: function(response) {
                if(response.success){
                    let data = response.data;

                    $('#editRoleModal input[name="id"]').val(data.id);
                    $('#editRoleModal input[name="name"]').val(data.name);
                    $('#editRoleModal select[name="status"]').val(data.status);

                    $('#editRoleModal').modal('show');
                }
            },
            error: function(xhr) {
                toastr.error('Failed to fetch role data');
            }
        });
    });



    // delete modal.
    $(document).on('click', '.open-delete', function(){
        let roleId = $(this).data('id');

        $.ajax({
            method: "GET",
            url: "{{ url(Request::segment(1) . '/show_delete_role_modal') }}/" + roleId,
            success: function(response) {
                if(response.success){
                    let data = response.data;

                    $('#deleteRoleModal input[name="id"]').val(data.id);
                    $('.roleName').text(data.name);

                    $('#deleteRoleModal').modal('show');
                }
            },
            error: function(xhr) {
                toastr.error('Failed to fetch role data');
            }
        });
    });



    // Toggle role status
    $(document).on('click', '.roles_toggleStatus', function(e){
        e.preventDefault();

        let button = $(this);
        let roleId = button.data('id');

        $.ajax({
            method: "POST",
            url: "{{ url(Request::segment(1). '/role_status_change') }}/" + roleId,
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response){
                if(response.success){
                    // Find the row of the clicked button
                    let row = button.closest('tr');
                    let statusCell = row.find('td').eq(2); // Status column is 3rd (0-indexed)

                    if(response.new_status == 1){
                        statusCell.html('<span class="badge bg-success">Active</span>');
                        button.text('Make Inactive');
                    } else {
                        statusCell.html('<span class="badge bg-danger">Inactive</span>');
                        button.text('Make Active');
                    }
                } else {
                    alert('Failed to change status.');
                }
            },
            error: function(err){
                console.error("Status change failed:", err);
                alert('Failed to change status.');
            }
        });
    });






});
</script>
@endsection
