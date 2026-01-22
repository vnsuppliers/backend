@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Vendor Violation Logs</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="violationTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Vendor Name</th>
                                    <th>Violation Type</th>
                                    <th>Description</th>
                                    <th>Action Taken</th>
                                    <th>Action Date</th>
                                    <th>Status</th>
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
        $('#violationTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url(Request::segment(1) . '/vendor_violation_logs') }}",
            order: [[0, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'vendor_name', name: 'vendor_name' },
                { data: 'violation_type', name: 'violation_type' },
                { data: 'description', name: 'description' },
                { data: 'action_taken', name: 'action_taken' },
                { data: 'action_date', name: 'action_date' },
                { data: 'status', name: 'status' },
            ]
        });
    });
</script>
@endsection
