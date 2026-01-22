<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'order_id',
        'seller_id',
        'payment_method',
        'amount',
        'commission',
        'status',
        'transaction_id',
    ];

    // Relation to Order
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    // Relation to Vendor (User)
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
