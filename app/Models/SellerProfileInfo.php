<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerProfileInfo extends Model
{
    protected $table = 'seller_profile_infos';

    protected $fillable = [
        'seller_id',
        'first_name',
        'last_name',
        'email',
        'country',
        'state',
        'pin_code',
        'alternate_mob_1',
        'alternate_mob_2',
        'facebook_link',
        'x_link',
        'linkedin_link',
        'instagram_link',
        'bio',
        'address_line_1',
        'address_line_2',
        'city',
        'complete_address'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
