@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage seller support center</h3>
                    <a href="{{ url(Request::segment(1).'/manage_user_support_center') }}" class="btn btn-secondary float-right">Back</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="viewUserSupportInfoTable" class="table table-striped table-bordered w-100">
                           <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Seller name</th>
                                    <th>Resolver name</th>
                                    <th>Issue</th>
                                    <th>Description</th>
                                    <th>Resolution note</th>
                                    <th>Attachement</th>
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
@endsection

@section('modal')
    @include('manage_support_center.manage_support_modals.view_user_support_modal');
    @include('manage_support_center.manage_support_modals.edit_user_support_modal');
    @include('manage_support_center.manage_support_modals.user_support_attachement');
@endsection

@section('script')
<script>
    $(function () {

        $('#viewUserSupportInfoTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(Request::segment(1).'/manage_user_support_center/user_support/'. encrypt($userId)) }}",
            columns: [
                { data: 'DT_RowIndex', orderable: false, searchable: false, width: "5%" },
                { data: 'user_name', name: 'user_name' },
                { data: 'resolver_name', name: 'resolver_name' },
                { data: 'issue', name: 'issue' },
                { data: 'description', name: 'description' },
                { data: 'resolution_note', name: 'resolution_note' },
                { data: 'attachment', name: 'attachment' },
                { data: 'status', orderable: false, searchable: false },
                { data: 'action', orderable: false, searchable: false }
            ]
        });

    });

    $(document).ready(function () {

        $(document).on('click', '.view-support-modal', function () {

            let id = $(this).data('id');
            // alert('hi');

            $.ajax({
                type: "GET",
                url: "{{ url(Request::segment(1).'/view_user_support_modal') }}" + "/" + id,
                success: function (response) {

                    if (response.success) {

                        $('#issue').text(response.data.issue);
                        $('#resolutionDescription').html(response.data.description);
                        $('#resolutionNote').text(response.data.resolution_note);

                        $('#viewUserSupportModal').modal('show');
                    }
                }
            });

        });




        $(document).on('click', '.edit-support-modal', function () {

            let id = $(this).data('id');

            $.ajax({
                type: "GET",
                url: "{{ url(Request::segment(1).'/edit_user_support_modal') }}/" + id,
                success: function (response) {

                    if (response.success) {

                        $('.userSupportId').val(response.data.id);
                        $('#issueInput').text(response.data.issue);
                        $('#description').html(response.data.description);


                        $('#edituserSupportModal').modal('show');
                    }
                }
            });
        });



        $(document).on('click', '.view-support-attachement-modal', function () {

            let id = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1).'/view_user_support_attachement') }}/" + id,
                success: function (response) {

                    if (response.success) {

                        let ext = response.extension;
                        let url = response.file_url;

                        if (ext === 'pdf') {
                            $('#attachmentFrame').show().attr('src', url);
                            $('#attachmentImage').hide();
                        } else {
                            $('#attachmentImage').show().attr('src', url);
                            $('#attachmentFrame').hide();
                        }

                        $('#attachmentModal').modal('show');
                    }
                }
            });
        });


    });
</script>

@endsection

