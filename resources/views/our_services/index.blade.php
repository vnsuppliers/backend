@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage services</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOurServicesModal">
                        Add new service
                    </button>
                </div>
                <div class="card-body">
                    <table id="our_services" class="table table-bordered table-striped table-hover w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Service name</th>
                                <th>Service description</th>
                                <th>Service status</th>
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
@include('our_services.modals.add')
@include('our_services.modals.edit')
@include('our_services.modals.delete')

@endsection

@section('script')

<script>
    $(document).ready(function () {
            
    
        $(function() {
            var table = $('#our_services').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url(Request::segment(1) . '/manage_our_services') }}",
                    dataSrc: function(json) {
                        return json.data || [];
                    }
                },
                order: [[0,'desc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'description', name: 'description' },
                    {data: 'status', name:"status"},
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ]
            });
        });


        // show edit modal.
        $(document).on('click', '.open-edit', function(){
            let seoMetaDataId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1) . '/show_edit_service_data_modal') }}/" + seoMetaDataId,
                success: function (response) {
                    if(response.success){
                        let list = response.data;

                        $('#editOurServicesModal .editServiceId').val(list.id || '');
                        $('#editOurServicesModal .editServivcename').val(list.name || '');
                        $('#editOurServicesModal .editServiceIcon').val(list.icon || '');
                        $('#editOurServicesModal .editServiceDescription').val(list.description || '');
                        $('#editOurServicesModal .editServiceStatus').val(list.status || '');

                        $('#editOurServicesModal').modal('show');
                    }
                }
            });
        });


        // Show delete modal.
        $(document).on('click', '.open-delete', function(){
            let deleteId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1). '/show_delete_service_data_modal') }}" + "/" + deleteId,
                success: function (response) {
                    if(response.success){

                        let list = response.data;
                        let serviceId = list.id || '';
                        let serviceName = list.name || '';

                        $('#deleteOurServicesModal .deleteServiceId').val(serviceId);
                        $('#deleteOurServicesModal .deleteServiceName').text(serviceName);

                        $('#deleteOurServicesModal').modal('show');
                    }
                }
            });

        });



        //  toggle status.
        $(document).on('click', '.toggle-status', function () {
            let id = $(this).data('id');
            let status = $(this).data('status');

            $.ajax({
                url: "{{ url(Request::segment(1).'/toggle_service_status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    status: status
                },
                success: function (res) {
                    if (res.success) {
                        $('#our_services').DataTable().ajax.reload(null, false);
                    }
                }
            });
        });


    });
</script>
@endsection
