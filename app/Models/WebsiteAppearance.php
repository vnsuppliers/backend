<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteAppearance extends Model
{
    protected $table = 'website_appearances';

    protected $fillable = [
        'user_id',
        'website_name',
        'favicon_icon',
        'website_logo'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

}
