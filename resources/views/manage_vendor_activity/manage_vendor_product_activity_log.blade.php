@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Monitor vendor product activity log</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="vendorProdActivityLog" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Product ID</th>
                                    <th>Seller ID</th>
                                    <th>Seller Name</th>
                                    <th>Action</th>
                                    <th>Old Data</th>
                                    <th>New Data</th>
                                    <th>Action Time</th>
                                    <th>Deleted At</th>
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

@section('script')
<script>

    $(function() {
    let table = $('#vendorProdActivityLog').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url(Request::segment(1) . '/manage_vendor_product_activity') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'product_id', name: 'product_id' },
            { data: 'seller_id', name: 'seller_id' },
            { data: 'seller_name', name: 'seller_name' },
            { data: 'action', name: 'action' },
            { data: 'old_data', name: 'old_data' },
            { data: 'new_data', name: 'new_data' },
            { data: 'action_time', name: 'action_time' },
            { data: 'deleted_at', name: 'deleted_at' }
        ],
        order: [[0, 'desc']],
        initComplete: function() {
            // Align and style the search bar dynamically
            setTimeout(() => {
                let filterDiv = $('.dataTables_filter');
                filterDiv.addClass('w-100 mb-3');

                filterDiv.find('label')
                    .addClass('d-flex align-items-center justify-content-start justify-content-md-end w-100');

                filterDiv.find('input')
                    .addClass('form-control ms-2')
                    .attr('placeholder', 'Search vendor...')
                    .css({
                        'width': '220px',
                        'max-width': '100%'
                    });
            }, 100);
        }
    });
});
</script>
@endsection
