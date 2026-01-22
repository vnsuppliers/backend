@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage permissions</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPermissionModal">
                        Add new permission
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center" id="permissionTable">
                            <thead>
                                <tr>
                                    <th class="text-center">S.no</th>
                                    <th class="text-center">Permission name</th>
                                    <th class="text-center">Guard name</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.manage_permissions.modals.add')
@include('admin.manage_permissions.modals.edit')
@include('admin.manage_permissions.modals.delete')
@endsection

@section('script')

<script>
    $(document).ready(function() {

        // check multiple role
        $('.role-checkbox').on('change', function() {
            let selected = [];
            $('.role-checkbox:checked').each(function() {
                selected.push($(this).next('label').text());
            });

            if(selected.length > 0){
                $('#rolesDropdownBtn').text(selected.join(', '));
            } else {
                $('#rolesDropdownBtn').text('Select Roles');
            }
        });

        // yajra datatable
        let table = $('#permissionTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(Request::segment(1) . '/manage_permissions') }}",
            order: [[0, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'guard_name', name: 'guard_name' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ],
            initComplete: function () {
                // align search bar similar to other tables
                setTimeout(() => {
                    let filterDiv = $('#permissionTable_filter');
                    filterDiv.addClass('w-100 mb-3');

                    filterDiv.find('label')
                        .addClass('d-flex align-items-center justify-content-start justify-content-md-end w-100');

                    filterDiv.find('input')
                        .addClass('form-control ms-2')
                        .attr('placeholder', 'Search permissions...')
                        .css({
                            'width': '200px',
                            'max-width': '100%'
                        });
                }, 100);
            }
        });


        // open edit modal.
        $(document).on('click', '.open-edit', function() {
            let permissionId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1) . '/show_permission_edit_modal') }}/" + permissionId,
                success: function(response) {
                    if(response.success){
                        let data = response.permission;

                        // Fill basic fields
                        $('#editPermissionModal .editPModalId').val(data.id || '');
                        $('#editPermissionModal .editPModalName').val(data.name || '');
                        $('#editPermissionModal .editPmodalGuradName').val(data.guard_name || '');
                        $('#editPermissionModal .editPModalStatus').val(data.status);

                        // Uncheck all first
                        $('#editPermissionModal .role-checkbox').prop('checked', false);
                        $('#editPermissionModal .user-checkbox').prop('checked', false);

                        $('#editPermissionModal').modal('show');
                    }
                }
            });

        });



        // oprn delete modal.
        $(document).on('click', '.open-delete', function() {
            let deleteId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1) . '/show_delete_modal') }}/" + deleteId,
                success: function (response) {
                    if(response.success){
                        let data = response.delete_permission;
                        let permissionId = data.id || '';
                        let permissionName = data.name || '';

                        $('#showDeletePermissionModal .deletePermissionId').val(permissionId);
                        $('#showDeletePermissionModal .showPermissionName').text(permissionName);
                        $('#showDeletePermissionModal').modal('show');
                    }
                }
            });
        });

        // toggle permission status
        $(document).on('click', '.permission_toggleStatus', function(e){
            e.preventDefault();

            let button = $(this);
            let permissionId = button.data('id');
            // alert(permissionId);

            $.ajax({
                method: "POST",
                url: "{{ url(Request::segment(1). '/permission_status_change') }}/" + permissionId,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response){
                    if(response.success){
                        // Find the row of the clicked button
                        let row = button.closest('tr');
                        let statusCell = row.find('td').eq(3);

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
