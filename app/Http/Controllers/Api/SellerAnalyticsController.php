<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SellerAnalyticsController extends Controller
{
    public function analytics()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'error' => true,
                'message' => "Unauthorized, please login first"
            ]);
        }

        // Metrics for the vendor
        $metrics = DB::table('orders')
            ->where('seller_id', $user->id)
            ->select(
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('COALESCE(SUM(total_amount), 0) as total_revenue'),
                DB::raw('CASE WHEN COUNT(*) > 0 THEN SUM(total_amount)/COUNT(*) ELSE 0 END as avg_order_value'),
                DB::raw('(SELECT COUNT(*) FROM users) as total_users')
            )
            ->first();

        // Top selling products
        $topProducts = DB::table('order_items as oi')
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->where('o.seller_id', $user->id)
            ->select(
                'p.name',
                DB::raw('SUM(oi.quantity) as sales'),
                DB::raw('SUM(oi.price * oi.quantity) as revenue')
            )
            ->groupBy('p.id', 'p.name')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        // Revenue by month
        $revenueData = DB::table('orders')
            ->where('seller_id', $user->id)
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%b") as month'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('month')
            ->orderByRaw('MONTH(created_at)')
            ->get();

        // Sales by category
        $categoryData = DB::table('order_items as oi')
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->join('categories as c', 'c.id', '=', 'p.category_id')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->where('o.seller_id', $user->id)
            ->select(
                'c.name',
                DB::raw('SUM(oi.price * oi.quantity) as value')
            )
            ->groupBy('c.id', 'c.name')
            ->get();

            // Daily sales for the week
            $dailySalesData = DB::table('orders')
                ->where('seller_id', $user->id)
                ->select(
                    DB::raw('DAYNAME(created_at) as day'),
                    DB::raw('COUNT(*) as sales')
                )
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->groupBy('day')
                ->orderByRaw('FIELD(day, "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday")')
                ->get();


        return response()->json([
            'success' => true,
            'metrics' => $metrics,
            'topProducts' => $topProducts,
            'revenueData' => $revenueData,
            'categoryData' => $categoryData,
            'dailySalesData' => $dailySalesData
        ]);
    }
}
