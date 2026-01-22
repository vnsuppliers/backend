<?php

use App\Http\Controllers\Api\UserOrdersManageController;
use App\Http\Controllers\Api\UserSupportRequestsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserAuthApiController;
use App\Http\Controllers\Api\UserCartApiController;
use App\Http\Controllers\Api\UserInvoiceController;
use App\Http\Controllers\Api\UserProfileController;
use App\Http\Controllers\Api\UserApiBlogsController;
use App\Http\Controllers\Api\UserApiAboutUsController;
use App\Http\Controllers\Api\UserWhilistApiController;
use App\Http\Controllers\Api\UserCheckoutApiController;
use App\Http\Controllers\Api\UserHomePageApiController;
use App\Http\Controllers\Api\UserHelpRequestsController;
use App\Http\Controllers\Api\UserApiHelpCenterController;
use App\Http\Controllers\Api\UserApiSupportCenterController;
use App\Http\Controllers\Api\UserWebsiteAppreanceController;

// Public OTP endpoints
Route::get('/user', function () {
    return response()->json([
        'success' => true,
        'message' => 'Invalid request'
    ]);
});



Route::prefix('user')->group(function () {
    Route::post('send-otp', [UserAuthApiController::class, 'sendOtp']);
    Route::post('verify-otp', [UserAuthApiController::class, 'verifyOtp']);
    Route::get('website-appearance', [UserWebsiteAppreanceController::class, 'getAppearance']);
    Route::get('experience/home', [UserHomePageApiController::class, 'index']);
    Route::get('get_categories', [UserHomePageApiController::class, 'get_categories']);
    Route::get('get_products_by_category/{slug}', [UserHomePageApiController::class, 'getProductsByCategory']);
    Route::get('get_products', [UserHomePageApiController::class, 'get_products']);
    Route::get('get_single_product/{id}', [UserHomePageApiController::class, 'getSingleProduct']);
    Route::get('get_services',[UserHomePageApiController::class, 'get_services']);

    // About us end points.
    Route::get('experience/about-us', [UserApiAboutUsController::class, 'about_us']);

    // Blogs endpoints.
    Route::get('experience/blogs', [UserApiBlogsController::class, 'get_blogs']);

});



Route::prefix('user')->middleware('auth:sanctum')->group(function () {


    // Add to cart & Cart endpoints.
    Route::post('add-to-cart', [UserCartApiController::class, 'add_to_cart']);
    Route::get('get_cart_items', [UserCartApiController::class, 'get_cart_items']);
    Route::post('remove-cart-items', [UserCartApiController::class, 'remove_cart_items']);
    Route::post('add-to-cart-from-single-product', [UserCartApiController::class, 'addFromSingleProductToCart']);
    Route::post('remove-item-from-cart', [UserWhilistApiController::class, 'removeItemFromCart']);


    // Add to whilist & whilist endpoints.
    Route::post('add-to-wishlist', [UserWhilistApiController::class, 'addToWishlist']);
    Route::post('add-to-whilist-from-cart', [UserCartApiController::class, 'add_to_whilist_from_cart']);
    Route::get('get-whilist-items', [UserWhilistApiController::class, 'get_whilist_items']);
    Route::get('get-active-whilist-items', [UserWhilistApiController::class, 'get_active_whilist_items']);
    Route::post('add-item-from-whilist-to-cart', [UserWhilistApiController::class, 'add_item_from_whilist_to_cart']);
    Route::post('add-to-wishlist-from-single-product', [UserWhilistApiController::class, 'addFromSingleProductToWishlist']);
    Route::post('add-remove-item-wishlist', [UserWhilistApiController::class, 'addRemoveItemWishlist']);
    Route::post('remove-item-from-wishlist', [UserWhilistApiController::class, 'remove_whislist_item']);



    // Add to checkout endpoints.
    Route::post('place-order', [UserCheckoutApiController::class, 'place_order']);
    Route::get('my-orders', [UserCheckoutApiController::class, 'get_my_orders']);
    Route::get('get-order/{order_id}', [UserCheckoutApiController::class, 'get_order']);
    Route::post('orders/{orderId}/user/cancel', [UserOrdersManageController::class, 'user_order_cancellation']);
    Route::post('me/user/orders/return', [UserOrdersManageController::class, 'user_order_return']);
    

    // inovice endpoints.
    Route::get('/download-invoice/{order_id}', [UserInvoiceController::class, 'downloadInvoice']);


    // profile endpoints.
    Route::post('me/user/profile-contact/update-name', [UserProfileController::class, 'update_name']);
    Route::post('me/user/profile-contact/send-otp', [UserProfileController::class, 'sendOtp']);
    Route::post('me/user/profile-contact/verify-otp', [UserProfileController::class, 'verifyOtp']);


    Route::post('/logout', [UserAuthApiController::class, 'logout']);
    Route::get('/profile', function (Request $request) {
        return response()->json(['status' => true, 'data' => $request->user()]);
    });


    // help center endpoints.
    Route::post('me/help-center/contact', [UserApiHelpCenterController::class, 'help_center_contact']);
    Route::post('me/support/contact', [UserApiSupportCenterController::class, 'support_center_contact']);

    // help requests list endpoints.
    Route::get('me/help-requests/list', [UserHelpRequestsController::class, 'help_requests_list']);


    //
    Route::get('me/support-requests/list', [UserSupportRequestsController::class, 'support_requests_list']);

});

