<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMetaData extends Model
{
    protected $table = 'seo_meta_data';

    protected $fillable = [
        'user_id',
        'page_title',
        'meta_title',
        'meta_keywords',
        'meta_description'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
