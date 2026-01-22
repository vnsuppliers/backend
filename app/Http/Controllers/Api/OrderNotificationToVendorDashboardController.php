<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class OrderNotificationToVendorDashboardController extends Controller
{

    public function order_dashboard_notify()
    {
        $user = Auth::user();

        $notifications = DB::table('order_notifications as n')
            ->join('orders as o', 'o.id', '=', 'n.order_id')
            ->where('n.seller_id', $user->id)
            ->whereNull('n.dismissed_at')
            ->orderBy('n.created_at', 'desc')
            ->select(
                'n.id',
                'n.is_read',
                'n.created_at',
                'o.order_id',
                'o.total_amount'
            )
            ->get();

        return response()->json([
            'success' => true,
            'unread_count' => $notifications->where('is_read', 0)->count(),
            'notifications' => $notifications->map(function ($n) {
                return [
                    'id' => $n->id,
                    'type' => 'order',
                    'title' => 'New Order Received',
                    'message' => "Order #{$n->order_id} - ₹{$n->total_amount}",
                    'created_at' => $n->created_at,
                    'read' => (bool) $n->is_read,
                ];
            })
        ]);
    }


    public function markAsRead(Request $request)
    {
        DB::table('order_notifications')
            ->where('id', $request->id)
            ->where('seller_id', Auth::id())
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        DB::table('order_notifications')
            ->where('seller_id', Auth::id())
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function clearAll()
    {
        DB::table('order_notifications')
            ->where('seller_id', Auth::id())
            ->delete();

        return response()->json(['success' => true]);
    }


    public function dismiss(Request $request)
    {
        DB::table('order_notifications')
            ->where('id', $request->id)
            ->where('seller_id', Auth::id())
            ->update([
                'is_read' => 1,
                'dismissed_at' => now()
            ]);

        return response()->json(['success' => true]);
    }


}
