<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerSupportTicket extends Model
{
    protected $table = 'seller_support_tickets';

    protected $fillable = [
        'seller_id',
        'subject',
        'message',
        'priority',
        'status',
        'assigned_to',
        'response',
        'attachments',
    ];

    protected $casts = [
        'attachments' => 'array',
    ];

    /**
     * Relationship: Ticket belongs to Seller
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Relationship: Ticket is assigned to Support Agent
     */
    public function agent()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

}
