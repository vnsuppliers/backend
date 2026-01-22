<?php

namespace App\Http\Controllers\Api;

use App\Mail\OrderCancellationMailToSeller;
use App\Mail\OrderCancelled;
use App\Mail\OrderReturned;
use App\Mail\OrderReturnedMailToSeller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserOrdersManageController extends Controller
{

    public function user_order_cancellation(Request $request, $orderId)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => 'Unauthorized'
            ], 401);
        }

        $request->validate([
            'quantity'    => 'required|integer|min:1',
            'reason'      => 'required|string',
            'description' => 'nullable|string',
        ]);

        try {
            // Get order
            $order = DB::table('orders')
                ->where('order_id', $orderId)
                ->where('customer_id', $user->id)
                ->first();

            if (!$order) {
                return response()->json([
                    'error' => true,
                    'message' => 'Order not found'
                ], 404);
            }

            // Store cancellation (ORDER LEVEL ONLY)
            DB::table('order_cancellations')->insert([
                'order_id'     => $order->id,
                'cancelled_by' => $user->id,
                'reason'       => $request->reason,
                'quantity'     => $request->quantity,
                'description'  => $request->description,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            // Cancel order
            DB::table('orders')
                ->where('id', $order->id)
                ->update([
                    'order_status' => 'cancelled',
                    'updated_at'   => now(),
                ]);

            $sellers = DB::table('order_items as oi')
                        ->join('products as p', 'p.id', '=', 'oi.product_id')
                        ->join('users as u', 'u.id', '=', 'p.seller_id')
                        ->where('oi.order_id', $order->id)
                        ->select('u.email', 'u.first_name', 'u.last_name')
                        ->distinct()
                        ->get();

            // Get customer
            $user = DB::table('users as u')
                ->join('orders as o', 'u.id', '=', 'o.customer_id')
                ->where('o.id', $order->id)
                ->select('u.email', 'u.first_name', 'u.last_name')
                ->first();

            //  Get order items
            $orderItems = DB::table('order_items')
                ->where('order_id', $order->id)
                ->select('product_title', 'quantity', 'price')
                ->get();

            //  Build order object EXACTLY as blade expects
            $order = (object) [
                'order_id' => $order->order_id,
                'customer_name' => trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
                'total_amount' => $order->total_amount,
                'items' => $orderItems->map(function ($item) {
                    return (object) [
                        'name' => $item->product_title,
                        'qty' => $item->quantity,
                        'price' => $item->price,
                    ];
                }),
            ];


            $smtp_settings = DB::table('smtp_settings')->where('status',1)->first();

            if ($smtp_settings) {
                set_smtp_config($smtp_settings);

                foreach ($sellers as $seller) {

                    // Mail to sellers.
                    Mail::to($seller->email)->send(
                        new OrderCancellationMailToSeller(
                            $order,
                            $seller,
                            $request->reason,
                            $request->description
                        )
                    );
                }

                sleep(1);

                // send mail to user.
                Mail::to($user->email)->send(new OrderCancelled($order));
            }


            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error($e);

            return response()->json([
                'error' => true,
                'message' => 'Failed to cancel order'
            ], 500);
        }

    }


    public function user_order_return(Request $request){

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => 'Unauthorized'
            ], 401);
        }

        $request->validate([
            'quantity'    => 'required|integer|min:1',
            'reason'      => 'required|string',
            'description' => 'nullable|string',
        ]);


        try {
            // Get order
            $order = DB::table('orders')
                ->where('order_id', $request->order_id)
                ->where('customer_id', $user->id)
                ->first();

            if (!$order) {
                return response()->json([
                    'error' => true,
                    'message' => 'Order not found'
                ], 404);
            }

            // Store cancellation (ORDER LEVEL ONLY)
            DB::table('order_returns')->insert([
                'order_id'     => $order->id,
                'returned_by' => $user->id,
                'reason'       => $request->reason,
                'quantity'     => $request->quantity,
                'description'  => $request->description,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            // Cancel order
            DB::table('orders')
                ->where('id', $order->id)
                ->update([
                    'order_status' => 'returned',
                    'updated_at'   => now(),
                ]);

            $sellers = DB::table('order_items as oi')
                        ->join('products as p', 'p.id', '=', 'oi.product_id')
                        ->join('users as u', 'u.id', '=', 'p.seller_id')
                        ->where('oi.order_id', $order->id)
                        ->select('u.email', 'u.first_name', 'u.last_name')
                        ->distinct()
                        ->get();

            // Get customer
            $user = DB::table('users as u')
                ->join('orders as o', 'u.id', '=', 'o.customer_id')
                ->where('o.id', $order->id)
                ->select('u.email', 'u.first_name', 'u.last_name')
                ->first();

            //  Get order items
            $orderItems = DB::table('order_items')
                ->where('order_id', $order->id)
                ->select('product_title', 'quantity', 'price')
                ->get();

            //  Build order object EXACTLY as blade expects
            $order = (object) [
                'order_id' => $order->order_id,
                'customer_name' => trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
                'total_amount' => $order->total_amount,
                'items' => $orderItems->map(function ($item) {
                    return (object) [
                        'name' => $item->product_title,
                        'qty' => $item->quantity,
                        'price' => $item->price,
                    ];
                }),
            ];


            $smtp_settings = DB::table('smtp_settings')->where('status',0)->first();

            if ($smtp_settings) {
                set_smtp_config($smtp_settings);

                foreach ($sellers as $seller) {

                    // Mail to sellers.
                    Mail::to($seller->email)->send(
                        new OrderReturnedMailToSeller(
                            $order,
                            $seller,
                            $request->reason,
                            $request->description
                        )
                    );
                }

                sleep(1);

                // send mail to user.
                Mail::to($user->email)->send(new OrderReturned($order));
            }


            return response()->json([
                'success' => true,
                'message' => 'Order returned successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error($e);

            return response()->json([
                'error' => true,
                'message' => 'Failed to return order'
            ], 500);
        }

    }


}
