<style>
.seller-ticket-table td:nth-child(4),
.seller-ticket-table th:nth-child(4) {
    width: 200px;
    white-space: normal !important;
    word-break: break-word;
}
</style>

@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 col-sm-12 col-md-12 px-0">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-3">Closed Tickets</h3>
                    <strong>Agent name: </strong><span>{{ $agentName?? "" }}</span>
                    <br>
                    <strong>Seller name: </strong><span>{{ $sellerName?? "" }}</span>

                </div>
                <a class="btn btn-secondary" href="{{ url(Request::segment(1). '/manage_vendor_support') }}">Back</a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered seller-ticket-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Ticket ID</th>
                                <th>Seller Name</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Priority </th>
                                <th>Status</th>
                                <th>Created Date</th>
                                <th>attachments</th>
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

@section('script')
<script>
$(document).ready(function() {

    let table = $('.seller-ticket-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url(Request::segment(1).'/vendor-support-closed-tickets/closed/'.encrypt($sellerId)) }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },

            { data: 'id', name: 'id' },

            { data: 'seller_name', name: 'seller_name' },

            { data: 'subject', name: 'subject' },

            { data: 'message', name: 'message' },

            { data: 'priority', name: 'priority' },

            { data: 'status', name: 'status' },

            { data: 'ticket_date', name: 'ticket_date' },

            { data: 'attachments', name: 'attachments' },

            { data: 'action', name: 'action', orderable:false, searchable:false },
        ],

        order: [[8, 'desc']],

        initComplete: function() {
            // YOUR ORIGINAL ALIGNMENT — unchanged
            setTimeout(() => {
                let filterDiv = $('.dataTables_filter');
                filterDiv.addClass('w-100 mb-3');

                filterDiv.find('label')
                    .addClass('d-flex align-items-center justify-content-start justify-content-md-end w-100');

                filterDiv.find('input')
                    .addClass('form-control ms-2')
                    .attr('placeholder', 'Search products...')
                    .css({
                        'width': '200px',
                        'max-width': '100%'
                    });
            }, 100);
        }
    });

});
</script>
@endsection
