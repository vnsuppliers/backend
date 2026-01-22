<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('post_login', [AuthController::class, 'post_login']);
});

Route::middleware(['auth', 'role.access'])->prefix('staff')->group(function () {

    Route::get('dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard');
    
});

