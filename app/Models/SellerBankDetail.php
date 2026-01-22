<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerBankDetail extends Model
{
    protected $table = "seller_bank_details";

    protected $fillable = [
        'seller_id',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'bank_name',
        'branch_name',
        'upi_id',
        'bank_document',
    ];
}
