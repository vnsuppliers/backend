@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage our team</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOutTeamModal">
                        Add new
                    </button>
                </div>
                <div class="card-body">
                    <table id="ourTeam" class="table table-bordered table-striped table-hover w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Profile</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Description</th>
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
@include('manage_our_team.modals.add')
@include('manage_our_team.modals.edit')
@include('manage_our_team.modals.delete')

@endsection

@section('script')

<script>
    $(document).ready(function () {


        $(function() {
            var table = $('#ourTeam').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url(Request::segment(1) . '/manage_our_team') }}",
                    dataSrc: function(json) {
                        return json.data || [];
                    }
                },
                order: [[0,'desc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'profile', name: 'profile' },
                    { data: 'name', name: 'name' },
                    { data: 'designation', name: 'designation' },
                    { data: 'description', name: 'description' },
                    {data: 'status', name:"status"},
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                 initComplete: function() {
                    let filterDiv = $('#ourTeam');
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
            let ourTeam = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1) . '/show_our_team_edit_modal') }}/" + ourTeam,
                success: function (response) {
                    if(response.success){
                        let list = response.data;

                        $('#editOurTeamModal .editOurTeamId').val(list.id || '');
                        $('#editOurTeamModal .editServivcename').val(list.name || '');
                        $('#editOurTeamModal .editOurTeamDesignation').val(list.designation || '');
                        $('#editOurTeamModal .editOurTeamDescription').val(list.description || '');
                        $('#editOurTeamModal .editOurTeamStatus').val(list.status || '');

                        // IMAGE PREVIEW
                        if (list.profile) {
                            let imageHtml = `
                                <div class="position-relative">
                                    <img src="{{ asset('assets/images/aboutus_team') }}/${list.profile}"
                                        class=""
                                        style="width:160px;height:90px;object-fit:cover;border-radius:6px;">
                                   <button type="button"
                                    class="remove-profile d-flex align-items-center justify-content-center position-absolute top-0 end-0" data-id="${list.id}"
                                    style="
                                        width: 28px;
                                        height: 28px;
                                        background: linear-gradient(135deg, #ff4d4f, #d9363e);
                                        color: #fff;
                                        border: none;
                                        border-radius: 50%;
                                        font-size: 16px;
                                        font-weight: bold;
                                        cursor: pointer;
                                        box-shadow: 0 4px 10px rgba(255, 77, 79, 0.45);
                                        transform: translate(35%, -35%);
                                        transition: all 0.2s ease;
                                    "
                                    title="Remove image"
                                >
                                    ✕
                                </button>
                                </div>
                            `;
                            $('#ourTeamProfilePreview').html(imageHtml);
                        } else {
                            $('#ourTeamProfilePreview').html('');
                        }

                        $('#editOurTeamModal').modal('show');
                    }
                }
            });
        });


        $(document).on('click', '.remove-profile', function(){
            $('#ourTeamProfilePreview').html('');
            $('#ourTeamProfileInput').prop('required', true);
        });



        // remove slider image.
        $(document).on('click', '.remove-profile', function () {

            let ourTeamId = $(this).data('id');

            if (!ourTeamId) {
                alert('No slider image exists');
                return;
            }

            if (!confirm('Are you sure you want to remove this image?')) {
                return;
            }

            $.ajax({
                url: "{{ url(Request::segment(1).'/remove_team_profile') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: ourTeamId
                },
                success: function (response) {
                    if (response.success) {
                        // Remove image from UI
                        $('#ourTeamProfilePreview').html('');

                        // Make file input required again
                        $('#editOurTeamModal input[name="profile"]').prop('required', true);

                        alert('Profile image removed successfully');
                    }
                },
                error: function () {
                    alert('Something went wrong');
                }
            });
        });



        // Show delete modal.
        $(document).on('click', '.open-delete', function(){

            let deleteId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1). '/show_our_team_delete_modal') }}" + "/" + deleteId,
                success: function (response) {
                    if(response.success){

                        let list = response.data;
                        let ourTeamId = list.id || '';
                        let ourTeamName = list.name || '';

                        $('#deleteOurTeamModal .deleteOurTeamId').val(ourTeamId);
                        $('#deleteOurTeamModal .deleteOurTeamName').text(ourTeamName);

                        $('#deleteOurTeamModal').modal('show');
                    }
                }
            });

        });



        //  toggle status.
        $(document).on('click', '.toggle-status', function () {
            let id = $(this).data('id');
            let status = $(this).data('status');

            $.ajax({
                url: "{{ url(Request::segment(1).'/toggle_our_team_status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    status: status
                },
                success: function (res) {
                    if (res.success) {
                        $('#ourTeam').DataTable().ajax.reload(null, false);
                    }
                }
            });
        });


    });
</script>
@endsection
