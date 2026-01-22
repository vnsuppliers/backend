@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage SEO Meta Data</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSepMetaDataModal">
                        Add new seo meta data
                    </button>
                </div>
                <div class="card-body">
                    <table id="seoTable" class="table table-bordered table-striped table-hover w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Page Title</th>
                                <th>Meta Title</th>
                                <th>Meta Keywords</th>
                                <th>Meta Description</th>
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
@include('site_settings.manage_seo_meta_data.modals.add')
@include('site_settings.manage_seo_meta_data.modals.edit')
@include('site_settings.manage_seo_meta_data.modals.delete')

@endsection

@section('script')

<script>
$(function() {
    var table = $('#seoTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url(Request::segment(1) . '/manage_seo_meta_data') }}",
        order: [[0,'desc']],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'page_title', name: 'page_title' },
            { data: 'meta_title', name: 'meta_title' },
            { data: 'meta_keywords', name: 'meta_keywords' },
            { data: 'meta_description', name: 'meta_description' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });

    // show edit modal.
    $(document).on('click', '.open-edit', function(){
        let seoMetaDataId = $(this).data('id');

        $.ajax({
            method: "GET",
            url: "{{ url(Request::segment(1) . '/show_edit_seo_meta_data_modal') }}/" + seoMetaDataId,
            success: function (response) {
                if(response.success){
                    let list = response.data;

                    $('#editSepMetaDataModal .editMetaId').val(list.id || '');
                    $('#editSepMetaDataModal .editPageTitle').val(list.page_title || '');
                    $('#editSepMetaDataModal .editMetaTitle').val(list.meta_title || '');
                    $('#editSepMetaDataModal .editMetaKeywords').val(list.meta_keywords || '');
                    $('#editSepMetaDataModal .editMetaDescription').val(list.meta_description || '');

                    $('#editSepMetaDataModal').modal('show');
                }
            }
        });
    });


    // Show delete modal.
    $(document).on('click', '.open-delete', function(){
        let deleteId = $(this).data('id');

        $.ajax({
            method: "GET",
            url: "{{ url(Request::segment(1). '/show_delete_seo_meta_data_modal') }}" + "/" + deleteId,
            success: function (response) {
                if(response.success){

                    let list = response.data;
                    let seoMetaId = list.id || '';
                    let seoMetaPageTitle = list.page_title || '';

                     $('#deleteSepMetaDataModal .deleteMetaId').val(seoMetaId);
                     $('#deleteSepMetaDataModal .deleteMetaPageTitle').text(seoMetaPageTitle);

                    $('#deleteSepMetaDataModal').modal('show');
                }
            }
        });

    });


});
</script>
@endsection
