<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerViolationLog extends Model
{
    protected $table = 'seller_violation_logs';

    protected $fillable = [
        'seller_id',
        'violation_type',
        'description',
        'action_taken',
        'action_date',
        'status'
    ];

    /**
     * Seller relation
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
