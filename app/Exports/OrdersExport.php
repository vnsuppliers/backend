<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersExport implements FromCollection, WithHeadings
{
    protected $sellerId;
    protected $orderStatus;

    public function __construct($sellerId, $orderStatus = null)
    {
        $this->sellerId = $sellerId;
        $this->orderStatus = $orderStatus;
    }

    public function collection()
    {
        $query = DB::table('orders as o')
            ->join('order_items as oi', 'o.id', '=', 'oi.order_id')
            ->leftJoin('order_addresses as oa', 'oa.order_id', '=', 'o.id')
            ->leftJoin('users as u', 'u.id', '=', 'o.customer_id')
            ->where('oi.seller_id', $this->sellerId);

        // Optional order status filter
        if (!empty($this->orderStatus)) {
            $query->where('o.order_status', $this->orderStatus);
        }

        return $query
            ->select(
                DB::raw("CONCAT(u.first_name, ' ', u.last_name) as customer_name"),
                'o.order_id',
                'o.customer_email',
                'oa.phone as customer_phone',
                'o.created_at as order_date',
                'o.order_status',
                'o.payment_status',
                'o.payment_method',
                DB::raw('SUM(oi.total) as total_amount'),
                'o.currency',
                // 'o.shipping_method',
                // 'o.shipping_amount',
                'o.tracking_number',
                'o.subtotal',
                // 'o.tax_amount'
            )
            ->groupBy(
                'u.first_name',
                'u.last_name',
                'o.order_id',
                'o.customer_email',
                'oa.phone',
                'o.created_at',
                'o.order_status',
                'o.payment_status',
                'o.payment_method',
                'o.currency',
                // 'o.shipping_method',
                // 'o.shipping_amount',
                'o.tracking_number',
                'o.subtotal',
                // 'o.tax_amount'
            )
            ->orderBy('o.created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Customer Name',
            'Order ID',
            'Customer Email',
            'Customer Phone',
            'Order Date',
            'Order Status',
            'Payment Status',
            'Payment Method',
            'Total Amount',
            'Currency',
            // 'Shipping Method',
            // 'Shipping Amount',
            'Tracking Number',
            'Subtotal',
            // 'Tax Amount',
        ];
    }
}
