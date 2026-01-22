@extends('layouts.app')

@section('content')
    <div class="container-fluid px-0">
        <div class="row">
            <div class="col-12 col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h3>Asign permissions</h3>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAssignPermissionModal">
                            Asign new permission
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped permission-table" id="asignPermissionTable">
                                <thead>
                                    <tr>
                                        <th class="">S.no</th>
                                        <th class="" style="width: 350px;">Permission name</th>
                                        <th class="">Assined to</th>
                                        <th class="">Actions</th>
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
@endsection
@section('modal')
    @include('manage_assign_role_permissions.modals.add')
    @include('manage_assign_role_permissions.modals.edit')
    @include('manage_assign_role_permissions.modals.delete')
@endsection

@section('script')
    <script>
        $(function() {
            let table = $('#asignPermissionTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ url(Request::segment(1) . '/assign_permissions') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'permission_name', name: 'permission_name' },
                    { data: 'user_name', name: 'user_name', orderable: false, searchable: false },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false },
                ],
                initComplete: function() {
                    let filterDiv = $('#asignPermissionTable_filter');
                    filterDiv.addClass('w-100 mb-3'); // full width row
                    filterDiv.find('label')
                        .addClass('d-flex align-items-center justify-content-start justify-content-md-end w-100');
                        // left on small, right on md+

                    filterDiv.find('input')
                        .addClass('form-control ms-2')
                        .attr('placeholder', 'Search...')
                        .css('width', '200px');
                }
            });

        });



        // Toggle permission status
        $(document).on('click', '.editPermissionBtn', function() {
            const userId = $(this).data('id');
            // alert(userId);

            $.ajax({
                url: "{{ url(Request::segment(1).'/show_asign_permission_modal') }}/" + userId,
                method: "GET",
                success: function(response) {
                    if (response.success) {
                        let data = response.success;

                        // Set hidden input for selected user
                        $('#editPermissionModal #userId').val(data.user_id);

                        // Uncheck all permission checkboxes first
                        $('#editPermissionModal input[name="permission_id[]"]').prop('checked', false);

                        // Check only assigned permissions for this user
                        if (data.permission_ids.length) {
                            data.permission_ids.forEach(function(id) {
                                $('#editPermissionModal input[name="permission_id[]"][value="'+id+'"]').prop('checked', true);
                            });
                        }

                        // Uncheck all user checkboxes first
                        $('#editPermissionModal input[name="model_id[]"]').prop('checked', false);

                        // Check only the selected user
                        $('#editPermissionModal input[name="model_id[]"][value="'+data.user_id+'"]').prop('checked', true);

                        // Show the modal
                        $('#editPermissionModal').modal('show');
                    } else if (response.error) {
                        alert(response.message);
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });

        });





    </script>
@endsection


