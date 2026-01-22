<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReturn extends Model
{
    protected $table = "order_returns";

    protected $fillable = [
        'order_id',
        'returned_by',
        'quantity',
        'reason',
        'description'
    ]; 
}
