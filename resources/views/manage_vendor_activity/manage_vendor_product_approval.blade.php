@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Vendor Products Approval Log</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="productApproval" class="table table-striped table-bordered w-100 products-table">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Seller name</th>
                                    <th>Seller email</th>
                                    <th>Status</th>
                                    <th>Submitted On</th>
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

@section('script')
<script>
$(function() {
    let table = $('#productApproval').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url(Request::segment(1) . '/vendor_product_approval') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'seller_name', name: 'seller_name' },
            { data: 'seller_email', name: 'seller_email' },
            { data: 'product_approve_status', name: 'product_approve_status', orderable: false, searchable: false },
            { data: 'latest_uploaded', name: 'latest_uploaded' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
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
