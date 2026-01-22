<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ManageVendorActivity;
use App\Http\Controllers\ProductManagerController;


// All manager routes with /manager prefix


// profile endpoints.
Route::get('manage_profile', [AuthController::class, 'manage_profile']);
Route::post('profile/delete-pic', [AuthController::class, 'deleteProfilePic']);
Route::post('update_profile', [AuthController::class, 'update_profile']);




// category endpoints.
Route::get('category_list', [CategoryController::class, 'category_list']);
Route::post('store_category', [CategoryController::class, 'saveCategory']);
Route::get('show_edit_category_modal/{id}', [CategoryController::class, 'show_edit_category_modal']);
Route::get('view_category/{id}', [CategoryController::class, 'view_category']);
Route::post('remove_catgory_image/{id}', [CategoryController::class, 'remove_catgory_image']);
Route::post('delete-category', [CategoryController::class, 'delete_category']);
Route::post('change_category_status/{id}', [CategoryController::class, 'change_category_status']);


// products endpoints.
Route::get('products_list', [ProductController::class, 'products_list']);
Route::post('store_product', [ProductController::class, 'store_product']);
Route::get('view_product_modal/{id}', [ProductController::class, 'view_product_modal']);
Route::get('show_product_edit_modal/{id}', [ProductController::class, 'show_product_edit_modal']);
Route::post('/remove_product_thumbnail/{id}', [ProductController::class, 'remove_product_thumbnail']);
Route::post('/remove_product_image/{id}', [ProductController::class, 'remove_product_image']);
Route::post('delete-product', [ProductController::class, 'delete_product']);
Route::post('change_product_status/{id}', [ProductController::class, 'change_product_status']);
Route::post('remove_product_video/{id}', [ProductController::class, 'remove_product_video']);


// manage vendor activity log endpoints.
Route::get('manage_vendor_registrations', [ManageVendorActivity::class, 'manage_vendor_registrations']);
Route::get('manage_vendor_product_activity', [ManageVendorActivity::class, 'manage_vendor_product_activity']);
Route::get('vendor_sales_performance', [ManageVendorActivity::class, 'vendor_sales_performance']);
Route::get('vendor_violation_logs', [ManageVendorActivity::class, 'vendor_violation_logs']);
Route::get('vendor_product_approval', [ManageVendorActivity::class, 'vendor_product_approval']);
Route::get('view_products/{seller_id}', [ManageVendorActivity::class, 'view_products']);




