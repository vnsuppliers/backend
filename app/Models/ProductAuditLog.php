<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAuditLog extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel convention)
    protected $table = 'product_audit_logs';

    // Primary key (optional, default is 'id')
    protected $primaryKey = 'id';

    // Disable default timestamps if you are using custom column 'action_time'
    public $timestamps = false;

    // Fillable fields for mass assignment
    protected $fillable = [
        'product_id',
        'seller_id',
        'action',
        'old_data',
        'new_data',
        'action_time',
    ];

    // Cast old_data and new_data as arrays (optional if stored as JSON)
    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
        'action_time' => 'datetime',
    ];

    // Relationships (optional)
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
