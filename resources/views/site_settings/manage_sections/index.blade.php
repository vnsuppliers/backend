@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage page sections</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
                        Add new section
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="pageSetting" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Section Name</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('modal')

@include('site_settings.manage_sections.modals.add')
@include('site_settings.manage_sections.modals.edit')
@include('site_settings.manage_sections.modals.delete')

@endsection

@section('script')
<script>
    $(document).ready(function () {

        $(function() {
            let table = $('#pageSetting').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ url(Request::segment(1) . '/manage_sections') }}",
                order: [[0, 'desc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'section_name', name: 'section_name' },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });
        });

        $(document).on('click', '.open-edit', function(){
            let sectionId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1). '/show_section_edit_modal') }}/" + sectionId,
                success: function (response) {
                    if(response.success){
                        let sectionData = response.data;

                        $('#editSectionModal .editSectionId').val(sectionData.id);
                        $('#editSectionModal .editSectionName').val(sectionData.section_name);
                        $('#editSectionModal .editSectionStatus').val(sectionData.status);

                        $('#editSectionModal').modal('show');
                    }
                }
            });

        });


        $(document).on('click', '.open-delete', function(){
            let sectionId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1). '/show_section_delete_modal') }}/" + sectionId,
                success: function (response) {
                    if(response.success){
                        $('#showSectionDeleteModal .editSectionId').val(response.data.id);
                        $('#showSectionDeleteModal .editSectionName').text(response.data.section_name);
                        $('#showSectionDeleteModal').modal('show');
                    }
                }
            });
        });


        // toggle page section status
        $(document).on('click', '.page_toggleStatus', function(e){
            e.preventDefault();

            let button = $(this);
            let sectionId = button.data('id');

            $.ajax({
                method: "POST",
                url: "{{ url(Request::segment(1) . '/page_status_change') }}/" + sectionId,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response){
                    if(response.success){
                        // Reload the DataTable row
                        $('#pageSetting').DataTable().ajax.reload(null, false);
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
