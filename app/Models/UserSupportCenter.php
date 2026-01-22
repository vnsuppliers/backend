<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSupportCenter extends Model
{
    protected $table = "user_support_center";

    protected $fillable = [
        'user_id',
        'resolved_by',
        'issue',
        'description',
        'resolution_note',
        'status'
    ];


    public function userSupportCenter(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function resolverSupportCenter(){
        return $this->belongsTo(User::class, 'resolved_by');
    }

}
