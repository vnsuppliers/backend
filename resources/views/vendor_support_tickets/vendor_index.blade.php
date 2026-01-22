@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12 col-sm-12 col-md-12 px-0">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Manage Vendor Support Tickets</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered support-tickets-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Seller Name</th>
                                    <th>Total Tickets</th>
                                    <th>Latest Ticket</th>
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

    let table = $('.support-tickets-table').DataTable({

        processing: true,
        serverSide: true,
        ajax: "{{ url(Request::segment(1) .'/manage_vendor_support') }}",

        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'seller_name', name: 'seller_name' },
            { data: 'total_tickets', name: 'total_tickets' },
            { data: 'latest_ticket', name: 'latest_ticket' },
            { data: 'action', name: 'action', orderable:false, searchable:false },
        ],

        order: [[3, 'desc']],
    });

});
</script>
@endsection
