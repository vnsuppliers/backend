@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage sliders</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSlidersModal">
                        Add new slider
                    </button>
                </div>
                <div class="card-body">
                    <table id="sliders" class="table table-bordered table-striped table-hover w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Slider title</th>
                                <th>Slider subtitle</th>
                                <th>Slider description</th>
                                <th>Slider status</th>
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
@include('manage_sliders.modal.add')
@include('manage_sliders.modal.edit')
@include('manage_sliders.modal.delete')

@endsection

@section('script')

<script>
    $(document).ready(function () {


        $(function() {
            var table = $('#sliders').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url(Request::segment(1) . '/manage_sliders') }}",
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'image', name: 'image' },
                    { data: 'title', name: 'title' },
                    { data: 'subtitle', name: 'subtitle' },
                    { data: 'description', name: 'description' },
                    {data: 'status', name:"status"},
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                 initComplete: function() {
                    let filterDiv = $('#sliders');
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
        $(document).on('click', '.open-edit', function () {
            let sliderId = $(this).data('id');

            $.ajax({
                method: "GET",
                url: "{{ url(Request::segment(1) . '/show_edit_slider_data_modal') }}/" + sliderId,
                success: function (response) {
                    if (response.success) {
                        let list = response.data;

                        // Fill fields
                        $('#editSliderModal .editsliderId').val(list.id || '');
                        $('#editSliderModal .editServivceTitle').val(list.title || '');
                        $('#editSliderModal .editServivceSubTitle').val(list.subtitle || '');
                        $('#editSliderModal .editsliderDescription').val(list.description || '');
                        $('#editSliderModal .editsliderStatus').val(list.status || '');

                        // IMAGE PREVIEW
                        if (list.image) {
                            let imageHtml = `
                                <div class="position-relative">
                                    <img src="{{ asset('assets/images/slider_images') }}/${list.image}"
                                        class="img-thumbnail"
                                        style="width:160px;height:90px;object-fit:cover;border-radius:6px;">
                                   <button type="button"
                                    class="remove-slider-image d-flex align-items-center justify-content-center position-absolute top-0 end-0" data-id="${list.id}"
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
                            $('#sliderImagePreview').html(imageHtml);
                        } else {
                            $('#sliderImagePreview').html('');
                        }

                        $('#editSliderModal').modal('show');
                    }
                }
            });
        });


        // if no image exists then make required.
        $(document).on('click', '.remove-slider-image', function () {
            $('#sliderImagePreview').html('');
            $('#sliderImageInput').prop('required', true);
        });



        // remove slider image.
        $(document).on('click', '.remove-slider-image', function () {

            let sliderId = $(this).data('id');

            if (!sliderId) {
                alert('No slider image exists');
                return;
            }

            if (!confirm('Are you sure you want to remove this image?')) {
                return;
            }

            $.ajax({
                url: "{{ url(Request::segment(1).'/remove_slider_image') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: sliderId
                },
                success: function (response) {
                    if (response.success) {
                        // Remove image from UI
                        $('#sliderImagePreview').html('');

                        // Make file input required again
                        $('#editSliderModal input[name="image"]').prop('required', true);

                        alert('Slider image removed successfully');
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
                url: "{{ url(Request::segment(1). '/show_delete_slider_data_modal') }}" + "/" + deleteId,
                success: function (response) {
                    if(response.success){

                        let list = response.data;
                        let sliderId = list.id || '';
                        let sliderName = list.title || '';

                        $('#deleteOurSlidersModal .deleteSliderId').val(sliderId);
                        $('#deleteOurSlidersModal .deleteSliderName').text(sliderName);

                        $('#deleteOurSlidersModal').modal('show');
                    }
                }
            });

        });



        //  toggle status.
        $(document).on('click', '.toggle-status', function () {
            let id = $(this).data('id');
            let status = $(this).data('status');

            $.ajax({
                url: "{{ url(Request::segment(1).'/toggle_slider_status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    status: status
                },
                success: function (res) {
                    if (res.success) {
                        $('#sliders').DataTable().ajax.reload(null, false);
                    }
                }
            });
        });


    });
</script>
@endsection
