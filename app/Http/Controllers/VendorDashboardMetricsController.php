<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class VendorDashboardMetricsController extends Controller
{
 public function dashboard_metrics() {
    $sellerId = auth()->id();

    // Check if seller is logged in
    if (!$sellerId) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized. Please login first.'
        ], 401);
    }

    // Metrics for this seller
    $totalRevenue = Order::where('seller_id', $sellerId)->sum('total_amount');
    $totalOrders = Order::where('seller_id', $sellerId)->count();
    $productsCount = Product::where('seller_id', $sellerId)->count();
    $lowStockCount = Product::where('seller_id', $sellerId)->where('stock_quantity', '<=', 10)->count();

    $conversionRate = 3.24; // optional

    // Recent orders with order_id
    $recentOrders = Order::where('seller_id', $sellerId)
    ->latest()
    ->take(5)
    ->get([
        'order_id',
        'customer_name',
        'total_amount',
        'order_status'
    ]);

    // Low stock products
    $lowStockProducts = Product::where('seller_id', $sellerId)
        ->where('stock_quantity', '<=', 10)
        ->take(5)
        ->get(['name', 'stock_quantity']);

    return response()->json([
        'success' => true,
        'metrics' => [
            'total_revenue' => $totalRevenue,
            'total_orders' => $totalOrders,
            'products_count' => $productsCount,
            'low_stock_count' => $lowStockCount,
            'conversion_rate' => $conversionRate
        ],
        'recentOrders' => $recentOrders,
        'lowStockProducts' => $lowStockProducts
    ]);
}


}
