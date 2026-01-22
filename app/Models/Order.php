<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'order_id',
        'seller_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'order_date',
        'order_status',
        'payment_status',
        'payment_method',
        'total_amount',
        'currency',
        'shipping_method',
        'shipping_amount',
        'tracking_number',
        'subtotal',
        'tax_amount'
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
}
