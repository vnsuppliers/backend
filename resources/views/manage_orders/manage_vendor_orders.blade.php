@extends('layouts.app')
<style>
    .status-btn-confirmed { background-color:#28a745 !important; color:#fff !important; }
    .status-btn-pending { background-color:#ffc107 !important; color:#000 !important; }
    .status-btn-cancelled { background-color:#dc3545 !important; color:#fff !important; }
    .status-btn-shipped { background-color:#17a2b8 !important; color:#fff !important; }
    .status-btn-delivered { background-color:#6f42c1 !important; color:#fff !important; }
    .status-btn-processing { background-color:#0d6efd !important; color:#fff !important; }
</style>
@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Manage seller orders</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="vendorOrdersTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Seller Email</th>
                                    <th>Seller Name</th>
                                    <th>Total Amount</th>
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
        $('#vendorOrdersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(Request::segment(1) . '/manage_vendor_orders') }}",
            order: [[0, 'desc']],
            columns: [
                { data: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'email' },
                { data: 'vendor_name', orderable: false, searchable: false },
                { data: 'total_amount' },
                { data: 'actions', orderable: false, searchable: false }
            ]
        });

    });
</script>
@endsection
