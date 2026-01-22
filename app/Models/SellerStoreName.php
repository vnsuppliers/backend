<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerStoreName extends Model
{
    protected $table = 'seller_store_names';

    protected $fillable = [
        'seller_id',
        'store_name',
        'description',
        'address_lane_1',
        'address_lane_2',
        'country',
        'state',
        'city',
        'zip_code',
        'alternate_mob_1',
        'alternate_mob_2',
        'store_logo'
    ];
}
