<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerSupportCenter extends Model
{
     protected $table = "seller_support_center";

    protected $fillable = [
        'seller_id',
        'resolved_by',
        'mobile_number',
        'email',
        'attachment',
        'issue',
        'description',
        'status',
        'resolution_note'
    ];


    // Seller who raised ticket
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // Admin who resolved ticket
    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

}
