<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OurService extends Model
{
    protected $table = "our_services";

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'icon',
        'status',
    ];

}
