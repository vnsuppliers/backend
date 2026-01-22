<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\Services\DataTable;

class ViewOrdersController extends Controller
{

    public function manage_users_orders(Request $request)
    {
        if ($request->ajax()) {

            $data = DB::table('orders as o')
                ->join('users as u', 'u.id', '=', 'o.customer_id')
                ->join('users as seller', 'seller.id', '=', 'o.seller_id')
                ->select(
                    'u.email',
                    'o.seller_id',
                    'seller.email as seller_email',
                    DB::raw("CONCAT(u.first_name,' ',u.last_name) as customer_name"),
                    DB::raw("SUM(o.total_amount) as total_amount"),
                    DB::raw("GROUP_CONCAT(DISTINCT LOWER(o.order_status)) as statuses")
                )
                ->where('u.role_id', 0)
                ->groupBy('u.email', 'u.first_name', 'u.last_name', 'seller.email', 'o.seller_id')
            ->orderByDesc(DB::raw('MAX(o.id)'));

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('actions', function ($row) {

                    $encryptedEmail  =  Crypt::encryptString($row->email);
                    $encryptedSeller = Crypt::encryptString($row->seller_id);

                    $baseUrl = url(
                        request()->segment(1) . '/orders/user/' .
                        urlencode($encryptedEmail) . '/' .
                        urlencode($encryptedSeller)
                    );

                    $buttons = '';

                    foreach (explode(',', $row->statuses) as $status) {
                        $buttons .= '
                            <a href="'.$baseUrl.'?status='.$status.'"
                            class="btn btn-sm status-btn-'.$status.' mb-1 me-1">
                            '.ucfirst($status).'
                            </a>';
                    }

                    return $buttons;
                })

                ->rawColumns(['actions'])
            ->make(true);
        }

        return view('manage_orders.manage_users_orders');
    }



    public function view_users_orders_by_user(Request $request)
    {
        try {
            // encrypted from URL
            $encryptedEmail  = $request->email;
            $encryptedSeller = $request->seller;

            // decrypt for query + display
            $email    = Crypt::decryptString(urldecode($encryptedEmail));
            $sellerId = Crypt::decryptString(urldecode($encryptedSeller));

        } catch (\Exception $e) {
            abort(404);
        }

        if ($request->ajax()) {
            $status = $request->query('status');

            $data = DB::table('orders as o')
                ->join('users as u', 'u.id', '=', 'o.customer_id')
                ->join('users as seller', 'seller.id', '=', 'o.seller_id')
                ->join('order_items as oi', 'oi.order_id', '=', 'o.id')
                ->join('products as p', 'p.id', '=', 'oi.product_id')
                ->leftJoin('order_cancellations as oc', 'o.id', '=', 'oc.order_id')
                ->select(
                    'o.order_id as orderId',
                    'seller.email as seller_email',
                    'p.name as product_name',
                    'oi.quantity',
                    'oi.price',
                    DB::raw('(oi.quantity * oi.price) as total_amount'),
                    'o.order_status as status',
                    DB::raw("
                        CASE
                            WHEN LOWER(o.order_status) = 'cancelled'
                            THEN oc.reason
                            ELSE NULL
                        END as reason
                    "),
                    DB::raw("
                        CASE
                            WHEN LOWER(o.order_status) = 'cancelled'
                            AND LOWER(oc.reason) = 'other'
                            THEN oc.description
                            ELSE NULL
                        END as description
                    ")
                )
                ->where('u.email', $email)
                ->where('o.seller_id', $sellerId);

            if ($status) {
                $data->whereRaw('LOWER(o.order_status) = ?', [strtolower($status)]);
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('description', function ($row) {
                    if (!$row->description) {
                        return '-';
                    }

                    return '<div style="
                        width:280px;
                        white-space:normal;
                        word-break:break-word;
                        line-height:1.4;
                    ">
                        '.e($row->description).'
                    </div>';
                })
                ->editColumn('status', function ($row) {
                    $map = [
                        'pending' => 'bg-warning',
                        'confirmed' => 'bg-success',
                        'shipped' => 'bg-info',
                        'processing' => 'bg-primary',
                        'cancelled' => 'bg-danger',
                        'delivered' => 'badge-delivered'
                    ];

                    $class = $map[strtolower($row->status)] ?? 'bg-secondary';
                    return '<span class="badge '.$class.'">'.ucfirst($row->status).'</span>';
                })
                ->rawColumns(['status', 'description'])
                ->make(true);
        }

        return view(
            'manage_orders.view_users_orders_by_email',
            compact('email', 'encryptedEmail', 'encryptedSeller')
        );
    }




    public function manage_vendor_orders(Request $request)
    {
        if ($request->ajax()) {

            $data = DB::table('orders as o')
                ->join('users as u', 'u.id', '=', 'o.seller_id')
                ->select(
                    'u.email',
                    DB::raw("CONCAT(u.first_name,' ',u.last_name) as vendor_name"),
                    DB::raw("SUM(o.total_amount) as total_amount"),
                    DB::raw("GROUP_CONCAT(DISTINCT LOWER(o.order_status)) as statuses")
                )
                ->where('u.role_id', 12)
                ->groupBy('u.email', 'u.first_name', 'u.last_name')
                ->orderByDesc(DB::raw('MAX(o.id)'));

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('actions', function ($row) {

                    $baseUrl = url(request()->segment(1).'/orders/vendor/'.urlencode($row->email));
                    $buttons = '';

                    foreach (explode(',', $row->statuses) as $status) {
                        $buttons .= '
                            <a href="'.$baseUrl.'?status='.$status.'"
                            class="btn btn-sm status-btn-'.$status.' mb-1 me-1">
                            '.ucfirst($status).'
                            </a>';
                    }

                    return $buttons;
                })

                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('manage_orders.manage_vendor_orders');
    }



    public function view_vendor_orders_by_email(Request $request)
    {
        $email  = urldecode($request->email);
        $status = $request->query('status');

        if ($request->ajax()) {

            $data = DB::table('orders as o')
                    ->join('users as u', 'u.id', '=', 'o.seller_id')
                    ->join('users as customer', 'customer.id', '=', 'o.customer_id')
                    ->join('order_items as oi', 'o.id', '=', 'oi.order_id')
                    ->join('products as p', 'p.id', '=', 'oi.product_id')
                    ->leftJoin('order_cancellations as oc', 'o.id', '=', 'oc.order_id')
                    ->select(
                        'o.order_id',
                        DB::raw("CONCAT(u.first_name,' ',u.last_name) as vendor_name"),
                        'customer.email as customer_email',
                        'p.name as product_name',
                        'oi.quantity',
                        'oi.price',
                        DB::raw('(oi.quantity * oi.price) as total_amount'),
                        'o.order_status as status',
                        'oc.reason',
                        'oc.description'
                    )
                    ->where('u.email', $email);

            if (!empty($status)) {
                $data->whereRaw('LOWER(o.order_status) = ?', [strtolower($status)]);
            }

            $data->orderByDesc('o.order_id');

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('reason', function ($row) {
                    if (strtolower($row->status) === 'cancelled') {
                        return $row->reason ?? '-';
                    }
                    return '-';
                })
                ->editColumn('description', function ($row) {
                    if (strtolower($row->status) === 'cancelled') {

                        if (strtolower($row->reason) === 'other') {
                            return $row->description ?? '-';
                        }

                        return '-';
                    }
                    return '-';
                })
                ->editColumn('status', function ($row) {
                    return '<span class="badge status-badge-'.strtolower($row->status).'">'
                            .$row->status.
                        '</span>';
                })
                ->rawColumns(['status'])
                ->make(true);
        }

        return view('manage_orders.view_vendors_orders_by_email', compact('email'));
    }



    public function purchase_returns(Request $request){

        return view('manage_orders.purchase_return');
    }


}
