<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSalesPerformance extends Model
{
    protected $table = "product_sales_performance";

    protected $fillable = [
        'product_id',
        'seller_id',
        'total_orders',
        'total_quantity',
        'total_revenue',
        'last_sold_at'
    ];

    public function user(){
        $this->belongsTo(User::class, 'id', 'seller_id');
    }


    public function product(){
        $this->belongsTo(Product::class, 'id', 'product_id');
    }

}
