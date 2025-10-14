<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CouponController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Protect routes with Sanctum
Route::middleware(['web', 'auth'])->group(function () {

        // Admin routes
        Route::middleware(['role:Admin'])->prefix('admin')->as('admin.')->group(function () {
      
             Route::resource('category', CategoryController::class);
             Route::get('admin.category/status/change/{id}', [CategoryController::class, 'status_change'])
             ->name('category.status_change');



              Route::resource('customers', CustomerController::class);
              Route::get('customers/{customer}/orders', [CustomerController::class, 'orders'])
              ->name('customers.orders');


        
              Route::resource('product', ProductController::class);
              Route::get('admin.product/status/change/{id}', [ProductController::class, 'status_change'])
              ->name('product.status_change');

      

              Route::resource('orders', OrderController::class);
        //       Route::get('admin.orders/{id}/status-change', [OrderController::class, 'status_change'])
        //      ->name('orders.status_change');
        //      Route::post('admin.orders/update-tracking/{id}', [OrderController::class, 'updateTracking'])
        //         ->name('orders.update_tracking');

                // Route::post('orders/{id}/update-status', [OrderController::class, 'status_change'])
                // ->name('orders.update_status');


              Route::resource('coupons', CouponController::class);
             Route::get('admin.coupons/{id}/status-change', [CouponController::class, 'status_change'])->name('coupons.status_change');

        

        });

        // Employee routes
        Route::middleware(['role:User'])->prefix('user')->as('user.')->group(function () {
            
        });

});
