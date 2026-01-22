<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPolicy extends Model
{
    use HasFactory;

    protected $fillable = [
        'policy_title',
        'policy_type',
        'description',
        'applicable_categories',
        'is_mandatory',
        'visible_to_vendor',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'applicable_categories' => 'array',
    ];

}

