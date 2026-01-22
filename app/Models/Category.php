<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'seller_id', 
        'name',
        'slug',
        'category_thumbnail',
        'category_status',
        'meta_description',
        'description',
        'height',
        'breadth',
        'weight'
    ];



    // --- Relationships ---

    // Category belongs to a user (added_by)
    public function creator()
    {
        return $this->belongsTo(User::class, 'seller_id', 'id');
    }

    // Category has many products
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

}
