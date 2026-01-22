@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-12 px-0">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage about us</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAboutUsModal">
                        Add new
                    </button>
                </div>
                <div class="card-body">
                    <table id="about_us" class="table table-bordered table-striped table-hover w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>title</th>
                                <th>Value</th>
                                <th>Status</th>
                                <th>Action</th>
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
@include('manage_about_us.modals.add')
@include('manage_about_us.modals.edit')
@include('manage_about_us.modals.delete')

@endsection

@section('script')

<script>
    $(document).ready(function () {


        $(function() {
            var table = $('#about_us').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url(Request::segment(1) . '/manage_about_us') }}",
                    dataSrc: function(json) {
                        return json.data || [];
                    }
                },
                order: [[0,'desc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'title', name: 'title' },
                    { data: 'value', name: 'value' },
                    {data: 'status', name:"status"},
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                 initComplete: function() {
                    let filterDiv = $('#about_us');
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


        // show edit modal.
        $(document).on('click', '.open-edit', function(){

            let aboutUsId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1) . '/show_about_us_edit_modal') }}/" + aboutUsId,
                success: function (response) {
                    if(response.success){
                        let list = response.data;

                        $('#editAboutUsModal .editAboutUsId').val(list.id || '');
                        $('#editAboutUsModal .editAboutUsTitle').val(list.title || '');
                        $('#editAboutUsModal .editAboutUsValue').val(list.value || '');
                        $('#editAboutUsModal .editAboutUsIcon').val(list.icon || '');
                        $('#editAboutUsModal .editAboutUsStatus').val(list.status || '');

                        $('#editAboutUsModal').modal('show');
                    }
                }
            });
        });


        // Show delete modal.
        $(document).on('click', '.open-delete', function(){
            let deleteId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1). '/show_about_us_delete_modal') }}" + "/" + deleteId,
                success: function (response) {
                    if(response.success){

                        let list = response.data;
                        let aboutUsId = list.id || '';
                        let aboutusTitle = list.title || '';

                        $('#deleteAboutUsModal .deleteAboutUsId').val(aboutUsId);
                        $('#deleteAboutUsModal .deleteAboutUsTitle').text(aboutusTitle);

                        $('#deleteAboutUsModal').modal('show');
                    }
                }
            });

        });



        //  toggle status.
        $(document).on('click', '.toggle-status', function () {
            let id = $(this).data('id');
            let status = $(this).data('status');

            $.ajax({
                url: "{{ url(Request::segment(1).'/toggle_about_us_status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    status: status
                },
                success: function (res) {
                    if (res.success) {
                        $('#about_us').DataTable().ajax.reload(null, false);
                    }
                }
            });
        });


    });
</script>
@endsection
