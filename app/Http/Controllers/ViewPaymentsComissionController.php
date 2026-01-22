<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ViewPaymentsComissionController extends Controller
{

    public function payments(Request $request)
    {
        if ($request->ajax()) {
            $payments = DB::table('orders as o')
                ->leftJoin('users as c', 'c.id', '=', 'o.customer_id')
                ->leftJoin('users as v', 'v.id', '=', 'o.seller_id')
                ->select(
                    'o.id as order_id',
                    'c.name as customer_name',
                    'v.name as vendor_name',
                    'o.total_amount as amount_paid',
                    'o.commission_amount as commission',
                    'o.payment_status'
                )
                ->get();

            return DataTables::of($payments)
                ->addIndexColumn()
                ->addColumn('actions', function($row) {
                    return '<a href="'.url(Request::segment(1).'/payment_details/'.$row->order_id).'" class="btn btn-primary btn-sm">View</a>';
                })
                ->editColumn('payment_status', function($row){
                    $class = $row->payment_status == 'paid' ? 'badge bg-success' : 'badge bg-warning';
                    return '<span class="'.$class.'">'.ucfirst($row->payment_status).'</span>';
                })
                ->rawColumns(['actions', 'payment_status'])
                ->make(true);
        }
        return view('view_payments_comission');

    }


}
