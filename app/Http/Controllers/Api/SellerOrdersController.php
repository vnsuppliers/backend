<?php

namespace App\Http\Controllers\Api;

use App\Mail\OrderShipped;
use App\Mail\OrderCancelled;
use App\Mail\OrderDelivered;
use Illuminate\Http\Request;
use App\Exports\OrdersExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class SellerOrdersController extends Controller
{
        public function index()
    {
        $seller = Auth::user();

        if (!$seller) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $orders = DB::table('orders as o')
            ->join('order_items as oi', 'o.id', '=', 'oi.order_id')
            ->leftJoin('order_addresses as oa', 'oa.order_id', '=', 'o.id')
            ->where('oi.seller_id', $seller->id)
            ->select(
                'o.id',
                'o.order_id as order_no',
                'o.customer_name',
                'o.customer_email',
                'o.order_status',
                'o.payment_status',
                'o.created_at as order_date',
                'oa.phone',
                'oa.address1',
                'oa.address2',
                'oa.village',
                'oa.mandal',
                'oa.city',
                'oa.state',
                'oa.postal_code',
                'oa.country',
                DB::raw('SUM(oi.total) as total_amount')
            )
            ->groupBy(
                'o.id',
                'o.order_id',
                'o.customer_name',
                'o.customer_email',
                'o.order_status',
                'o.payment_status',
                'o.created_at',
                'oa.phone',
                'oa.address1',
                'oa.address2',
                'oa.village',
                'oa.mandal',
                'oa.city',
                'oa.state',
                'oa.postal_code',
                'oa.country'
            )
            ->orderBy('o.created_at', 'desc')
            ->paginate(10);

        // collect DB order ids
        $orderDbIds = collect($orders->items())->pluck('id');

        // fetch items
        $items = DB::table('order_items as oi')
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->whereIn('oi.order_id', $orderDbIds)
            ->select(
                'oi.order_id',
                'p.name',
                'oi.quantity as qty',
                'oi.price'
            )
            ->get()
            ->groupBy('order_id');

        // attach items
        $orders->getCollection()->transform(function ($order) use ($items) {
            $order->items = $items[$order->id] ?? [];
            return $order;
        });

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }


    public function change_order_status(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
            'order_status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
        ]);

        $seller = auth()->user();
        if (!$seller) return response()->json(['error'=>true,'message'=>'Unauthorized'],401);

        $orders = DB::table('orders')->where('order_id', $request->order_id)->get()->map(function($order){
            $address = DB::table('order_addresses')->where('order_id',$order->id)->first();
            $order->full_name = $address->full_name ?? '';
            $order->phone = $address->phone ?? '';
            $order->address1 = $address->address1 ?? '';
            $order->address2 = $address->address2 ?? '';
            $order->city = $address->city ?? '';
            $order->state = $address->state ?? '';
            $order->postal_code = $address->postal_code ?? '';
            $order->country = $address->country ?? '';
            $order->total = $order->total_amount ?? 0;
            $order->items = DB::table('order_items')->where('order_id',$order->id)->get()->map(fn($i)=>(object)[
                'name'=>$i->product_title,
                'qty'=>$i->quantity,
                'price'=>$i->price,
                'total'=>$i->total
            ]);
            return $order;
        });

        if ($orders->isEmpty()) return response()->json(['error'=>true,'message'=>'Order not found'],404);

        DB::table('orders')->where('order_id',$request->order_id)
            ->update(['order_status'=>$request->order_status,'updated_at'=>now()]);

        if ($request->order_status === 'shipped') {
            foreach ($orders as $order) {

                // Generate tracking number
                if (empty($order->tracking_number)) {
                    $tracking = 'TRK-' . now()->timestamp . rand(1000, 9999);
                    DB::table('orders')->where('id', $order->id)
                        ->update(['tracking_number' => $tracking]);
                    $order->tracking_number = $tracking;
                }

                // Generate PDF invoice
                $pdf = Pdf::loadView('invoices.order_invoice', ['order' => $order]);
                $fileName = 'invoice_' . $order->order_id . '.pdf';
                $dir = public_path('invoices');
                if (!file_exists($dir)) {
                    mkdir($dir, 0755, true);
                }
                $filePath = $dir . '/' . $fileName;
                file_put_contents($filePath, $pdf->output());

                // Store invoice in DB
                DB::table('invoices')->insert([
                    'user_id' => $order->customer_id,
                    'order_id' => $order->id,
                    'invoice_file' => $fileName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $smtpSettings = DB::table('smtp_settings')->where('status', 1)->first();
                set_smtp_config($smtpSettings);

                if ($smtpSettings) {
                    foreach ($orders as $order) {
                        try {
                            Mail::to($order->customer_email)
                                ->send(new OrderShipped($order, $filePath));
                        } catch (\Exception $e) {
                            \Log::error('SMTP shipped mail failed: ' . $e->getMessage());
                        }
                    }
                }

            }
        }


        // Other status emails
        $smtpSettings = DB::table('smtp_settings')->where('status', 1)->first();
        set_smtp_config($smtpSettings);

        if ($smtpSettings) {
            foreach ($orders as $order) {

                try {
                    if ($request->order_status === 'delivered') {
                        Mail::to($order->customer_email)
                            ->send(new OrderDelivered($order));
                    }

                    if ($request->order_status === 'cancelled') {
                        Mail::to($order->customer_email)
                            ->send(new OrderCancelled($order));
                    }

                } catch (\Exception $e) {
                    \Log::error('SMTP status mail failed: ' . $e->getMessage());
                }
            }
        }



        return response()->json(['success'=>true,'message'=>'Order status updated','orders'=>$orders]);
    }


    // excel exports.
    public function export_orders(Request $request)
    {
        $request->validate([
            'order_status' => 'nullable|in:Pending,Confirmed,Processing,Shipped,Delivered,Cancelled'
        ]);

        $seller = auth()->user();
        if (!$seller) {
            return response()->json([
                'error' => true,
                'message' => 'Unauthorized'
            ], 401);
        }

        $orderStatus = $request->order_status;

        $fileName = 'orders';
        if ($orderStatus) {
            $fileName .= '_' . strtolower($orderStatus);
        }
        $fileName .= '.xlsx';

        return Excel::download(
            new OrdersExport($seller->id, $orderStatus),
            $fileName
        );
    }



}
