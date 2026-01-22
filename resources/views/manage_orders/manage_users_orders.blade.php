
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
                    <h3>Manage customer orders</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="viewUsersordersTable" class="table table-striped table-bordered">
                           <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Customer email</th>
                                <th>Customer Name</th>
                                <th>seller Email</th>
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
@endsection

@section('script')
<script>
    $(function() {
        $('#viewUsersordersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(Request::segment(1) . '/manage_users_orders') }}",
            order: [[0, 'desc']],
            columns: [
                { data: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'email', name: 'u.email' },
                { data: 'customer_name', name: 'customer_name' },
                { data: 'seller_email', name: 'seller_email' },
                { data: 'total_amount', name: 'total_amount' },
                { data: 'actions', orderable: false, searchable: false },
            ]
        });
    });
</script>
@endsection
