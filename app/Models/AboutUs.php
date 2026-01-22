<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $table = "about_us";


    protected $fillable = [
        'user_id',
        'icon',
        'title',
        'value',
        'status'
    ];

}
