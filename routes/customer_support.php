<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerSupportManagerController;

Route::get('manage_vendor_support', [CustomerSupportManagerController::class, 'vendor_support_tickets_list']);

Route::get(
    'vendor-support-open-tickets/open/{seller_id}',
    [CustomerSupportManagerController::class, 'vendor_support_tickets_list_by_seller']
);

Route::post(
    'vendor-support-reply',
    [CustomerSupportManagerController::class, 'vendor_support_reply']
);

Route::get(
    'vendor-support-closed-tickets/closed/{seller_id}',
    [CustomerSupportManagerController::class, 'vendor_support_closed_tickets']
);
