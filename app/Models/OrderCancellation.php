<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderCancellation extends Model
{
    protected $table = "order_cancellations";

    protected $fillable = [
        'order_id',
        'cancelled_by',
        'quantity',
        'reason',
        'description'
    ];  
}
