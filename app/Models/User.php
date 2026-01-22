<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role_id',
        'profile_pic',
        'mobile_number'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // --- Relationships ---

    // If user is a seller, get their products
    public function products()
    {
        return $this->hasMany(Product::class, 'seller_id', 'id');
    }

    // If user adds categories
    public function categories()
    {
        return $this->hasMany(Category::class, 'seller_id', 'id');
    }

    public function seller()
    {
        return $this->hasOne(SellerProfileInfo::class, 'seller_id');
    }



    // seller supprot & help center relationships.
    public function sellerHelpCenter(){
        return $this->hasmany(SellerHelpCenter::class, 'seller_id', 'id');
    }

    public function sellerResolverHelpCenter(){
        return $this->hasmany(SellerHelpCenter::class, 'resolved_by', 'id');
    }

    public function sellerSupportCenter(){
        return $this->hasmany(SellerSupportCenter::class, 'seller_id', 'id');
    }

    public function sellerResolverSupportCenter(){
        return $this->hasmany(SellerSupportCenter::class, 'resolved_by', 'id');
    }




    // user help center relationship.
    public function userHelpCenter(){
        $this->hasMany(UserHelpCenter::class, 'user_id', 'id');
    }

    public function userResolverHelpCenter(){
        $this->hasMany(UserHelpCenter::class, 'resolved_by', 'id');
    }


    // public function userSupportCenter(){
    //     $this->hasmany(UserHelpCenter::class, 'seller_id', 'id');
    // }


    // public function userResolverSupportCenter(){
    //     $this->hasmany(User::class, 'resolved_by', 'id');
    // }




}
