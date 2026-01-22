<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserHelpCenter extends Model
{
    protected $table = 'user_help_center';

    protected $fillable = ['user_id', 'resolved_by', 'issue', 'description', 'status', 'resolution_note'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function resolver(){
        return $this->belongsTo(User::class, 'resolved_by');
    }

}
