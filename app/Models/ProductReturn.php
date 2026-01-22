<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductReturn extends Model
{
    protected $table = 'product_returns';

    protected $fillable = [
        'returned_by',          // user_id who requested return
        'order_id',
        'order_item_id',        // IMPORTANT (same order can have many products)

        'seller_id',
        'product_id',
        'sku',
        'quantity',

        'return_reason',
        'return_description',

        'return_type',          // refund | replacement
        'return_status',        // requested | approved | rejected | received | refunded

        'refund_amount',

        'approved_by',          // admin/staff id
        'approved_at',

        'received_at',
        'refunded_at',
    ];
}
