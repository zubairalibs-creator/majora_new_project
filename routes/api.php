<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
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
        Route::middleware(['role:Admin'])->group(function () {
          Route::resource('category', CategoryController::class);
        Route::get('category/status/change/{id}', [CategoryController::class, 'status_change'])->name('category.status_change');
        
        

        
      Route::resource('product', ProductController::class);

Route::get('product/status/change/{id}', [ProductController::class, 'status_change'])
     ->name('product.status_change');

        });

        // Employee routes
        Route::middleware(['role:User'])->group(function () {
            
        });

});
