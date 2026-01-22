<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserShippingAddress extends Model
{
    protected $table = 'user_shippind_addresses';

    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'address1',
        'address2',
        'postal_code',
        'village',
        'mandal',
        'city',
        'state',
        'country'

    ];
}
