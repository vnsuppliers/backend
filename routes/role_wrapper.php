<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role.access'])
    ->prefix('{role_prefix}')
    ->group(function () {

        require __DIR__.'/admin.php';
        require __DIR__.'/staff.php';
        require __DIR__.'/product_manager.php';
        require __DIR__.'/logistic_manager.php';
        require __DIR__.'/account_manager.php';
        require __DIR__.'/marketing_manager.php';
        require __DIR__.'/order_manager.php';
        require __DIR__.'/customer_support.php';
        require __DIR__.'/inventory_manager.php';
        require __DIR__.'/report_manager.php';
        require __DIR__.'/supervisor.php';
        require __DIR__.'/delivery_agent.php';
    });
