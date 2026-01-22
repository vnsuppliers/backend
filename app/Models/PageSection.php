<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $table = 'page_sections';

    protected $fillable = [
        'user_id',
        'section_name',
        'status'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

}
