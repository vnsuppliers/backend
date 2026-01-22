<?php

use App\Http\Controllers\Api\SellerProductPoliciesController;
use App\Http\Controllers\Api\SellerReturnedProductsController;
use App\Http\Controllers\Api\SellerSupportRequestsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SellerOrdersController;
use App\Http\Controllers\Api\SellerAuthApiController;
use App\Http\Controllers\Api\SellerAnalyticsController;
use App\Http\Controllers\Api\SellerStoreNameController;
use App\Http\Controllers\Api\WebsiteAppreanceController;
use App\Http\Controllers\Api\SellerBankDetailsController;
use App\Http\Controllers\Api\SellerProfileInfoController;
use App\Http\Controllers\Api\SellerHelpRequestsController;
use App\Http\Controllers\ManageSellerHelpCenterController;
use App\Http\Controllers\VendorDashboardMetricsController;
use App\Http\Controllers\Api\SellerManageProductController;
use App\Http\Controllers\Api\SellerSupproServiceController;
use App\Http\Controllers\Api\SellerHelpCenterServiceController;
use App\Http\Controllers\Api\OrderNotificationToVendorDashboardController;


// PUBLIC routes
Route::get('/vendor', function () {
    return response()->json([
        'success' => true,
        'message' => 'Invalid request'
    ]);
});



Route::prefix('vendor')->group(function () {
    Route::post('registration', [SellerAuthApiController::class, 'registration']);
    Route::post('login', [SellerAuthApiController::class, 'login'])
    ->name('vendor.login');

});

Route::get('vendor/website-info', [WebsiteAppreanceController::class, 'getWebsiteInfo']);

Route::get('/api/seo/{page}', function ($page) {
    return response()->json(get_seo_meta($page));
});


// PROTECTED routes
Route::prefix('vendor')->middleware('auth:sanctum')->group(function () {

    Route::post('sign_out', [SellerAuthApiController::class, 'sign_out']);

    // Profile
    Route::get('profile', [SellerProfileInfoController::class, 'profile']);
    Route::post('profile/update-profile-info', [SellerProfileInfoController::class, 'update_profile_info']);
    Route::post('remove_profile_picture', [SellerProfileInfoController::class, 'remove_profile_picture']);

    // Products
    Route::get('categories', [SellerManageProductController::class, 'get_categories']);
    Route::get('products', [SellerManageProductController::class, 'get_approved_products']);
    Route::get('un_approved_products', [SellerManageProductController::class, 'get_un_approved_products']);
    Route::get('me/returned_prducts', [SellerReturnedProductsController::class, 'returned_prducts_list']);
    Route::post('products/update_create_products', [SellerManageProductController::class, 'update_create_products']);
    Route::get('products/edit_product/{id}', [SellerManageProductController::class, 'edit_product']);
    Route::post('products/remove_product_media/{id}', [SellerManageProductController::class, 'remove_product_media']);
    Route::post('products/delete_product/{id}', [SellerManageProductController::class, 'delete_product']);
    Route::post('/toggle-product-status', [SellerManageProductController::class, 'toggle_product_status']);



    // Vendor store name endpoints.
    Route::post('post_store_name', [SellerStoreNameController::class, 'store_name']);
    Route::get('get_store_data', [SellerStoreNameController::class, 'get_store_data']);
    Route::post('remove_store_logo', [SellerStoreNameController::class, 'remove_store_logo']);


    // Vendor Bank endpoints.
    Route::post('add_update_bank_details', [SellerBankDetailsController::class, 'addUpdateBankDetails']);
    Route::get('get_bank_details', [SellerBankDetailsController::class, 'getBankDetails']);
    Route::post('remove_bank_document', [SellerBankDetailsController::class, 'removeBankDocument']);


    // orders endpoints.
    Route::get('me/orders', [SellerOrdersController::class, 'index']);
    Route::post('me/change_order_status', [SellerOrdersController::class, 'change_order_status']);


    // Analytics metrics endpoints.
    Route::get('get_analytics', [SellerAnalyticsController::class, 'analytics']);

    // Dashboard mertice endpoints.
    Route::get('dashboard', [VendorDashboardMetricsController::class, 'dashboard_metrics']);

    // order notofication in dashboard endpoints.
    Route::get('/me/order-notification-dashboard', [OrderNotificationToVendorDashboardController::class, 'order_dashboard_notify']);
    Route::post('/me/order-notification/{id}/read', [OrderNotificationToVendorDashboardController::class, 'markAsRead']);
    Route::post('/me/order-notification/read-all', [OrderNotificationToVendorDashboardController::class, 'markAllAsRead']);
    Route::delete('/me/order-notification/clear-all', [OrderNotificationToVendorDashboardController::class, 'clearAll']);
    Route::post('/me/order-notification/{id}/dismiss', [OrderNotificationToVendorDashboardController::class, 'dismiss']);


    // help center service endpoints.
    Route::post('me/help/issue', [SellerHelpCenterServiceController::class, 'helpService']);

    // Support center service endpoints.
    Route::post('me/support/issue', [SellerSupproServiceController::class, 'sellerSupportCenter']);

    // help requests endpoints.
    Route::get('/me/help-requests/list', [SellerHelpRequestsController::class, 'help_request_list']);

    //support requests endpoints.
    Route::get('me/suport-requests/list', [SellerSupportRequestsController::class, 'support_request_list']);

    Route::get('me/products-policies/list', [SellerProductPoliciesController::class, 'products_policies']);


    // excel import/export endpoints.
    Route::get('me/orders/export', [SellerOrdersController::class, 'export_orders']);
    Route::get('me/help-request/export', [SellerHelpRequestsController::class, 'help_service_export']);
    Route::get('me/support-request/export', [SellerSupportRequestsController::class, 'support_request_export']);


});
