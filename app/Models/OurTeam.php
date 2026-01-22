<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OurTeam extends Model
{
    protected $table = "our_team";

    protected $fillable = [
        'user_id',
        'seller_id',
        'profile',
        'name',
        'designation',
        'description',
        'status'
    ];
}
