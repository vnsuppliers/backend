@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage user help center</h3>
                    <a href="{{ url(Request::segment(1).'/manage_user_help_center') }}" class="btn btn-secondary float-right">Back</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="viewUsersordersTable" class="table table-striped table-bordered w-100">
                           <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Seller name</th>
                                    <th>Resolver name</th>
                                    <th>Issue</th>
                                    <th>Description</th>
                                    <th>Resolution note</th>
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
   @include('manage_help_center.manage_user_help_center.manage_user_help_center_modals.view_user_help_center_modal');
   @include('manage_help_center.manage_user_help_center.manage_user_help_center_modals.update_user_help_center_modal');
@endsection

@section('script')
<script>
    $(function () {

        $('#viewUsersordersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(Request::segment(1).'/user_help_center/user_help/'. encrypt($user)) }}",
            columns: [
                { data: 'DT_RowIndex', orderable: false, searchable: false, width: "5%" },
                { data: 'user_name', name: 'user_name' },
                { data: 'resolver_name', name: 'resolver.first_name' },
                { data: 'issue', name: 'issue' },
                { data: 'description', name: 'description',  },
                { data: 'resolution_note', name: 'resolution_note' },
                { data: 'status', orderable: false, searchable: false },
                { data: 'action', orderable: false, searchable: false }
            ]
        });

    });

    $(document).ready(function () {

         $(document).on('click', '.view-help-modal', function () {

            let id = $(this).data('id');
            // alert('hi');

            $.ajax({
                type: "GET",
                url: "{{ url(Request::segment(1).'/view_user_help_center_modal') }}/" + id,
                success: function (response) {

                    if (response.success) {

                        $('#issue').text(response.data.issue);
                        $('#resolutionDescription').html(response.data.description);
                        $('#resolutionNote').text(response.data.resolution_note);

                        $('#viewUserHelpModal').modal('show');
                    }
                }
            });
        });


        $(document).on('click', '.open-help-modal', function () {

            let id = $(this).data('id');

            // alert('hi');

            $.ajax({
                type: "GET",
                url: "{{ url(Request::segment(1).'/show_user_help_center_modal') }}/" + id,
                success: function (response) {

                    if (response.success) {

                        $('.userHelpId').val(response.data.id);
                        $('#issueInput').text(response.data.issue);
                        $('#description').html(response.data.description);

                        $('#showUserHelpModal').modal('show');
                    }
                }
            });
        });



    });
</script>

@endsection

