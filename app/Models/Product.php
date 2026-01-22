<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $fillable = [
        'category_id',
        'seller_id',
        'name',
        'slug',
        'brand',
        'sku',
        'weight',
        'height',
        'breadth',
        'length',
        'original_price',
        'selling_price',
        'stock_quantity',
        'stock_status',
        'product_status',
        'thumbnail',
        'small_description',
        'description',
        'specifications',
        'video',
        'product_approve_status',
        'comment_to_reject'
    ];


    // --- Relationships ---


    // Product has many images
    public function product_images()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }


    // Product belongs to a seller
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id', 'id');
    }

    // Product belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

}
