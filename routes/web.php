<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Guest routes (only for not-logged-in users)
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('post_login', [AuthController::class, 'post_login']);
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// global middleare.
Route::middleware(['auth', 'role.access'])
    ->prefix('{role_prefix}')
    ->group(function () {

    Route::get('dashboard', [AuthController::class, 'dashboard']);

    // profile endpoints.
    Route::get('manage_profile', [AuthController::class, 'manage_profile']);
    Route::post('profile/delete-pic', [AuthController::class, 'deleteProfilePic']);
    Route::post('update_profile', [AuthController::class, 'update_profile']);

});

// Authenticated routes
Route::middleware('auth')->group(function () {

});


