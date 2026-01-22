<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductApprovalLog extends Model
{
    use HasFactory;

    protected $table = 'product_approval_logs';

    protected $fillable = [
        'product_id',
        'admin_id',
        'action',
        'notes',
        'action_date',
    ];

    /**
     * Relation to Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Relation to Admin
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
